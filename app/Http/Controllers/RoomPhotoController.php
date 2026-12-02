<?php

namespace App\Http\Controllers;

use App\Models\Residence;
use App\Models\Room;
use App\Models\RoomPhoto;
use App\Services\ResidenceAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class RoomPhotoController extends Controller
{
    public function __construct(
        private ResidenceAccessService $accessService
    ) {}

    private function getRoom(
        Request $request,
        Residence $residence,
        int $roomId
    ): Room {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Vous devez être connecté.');
        }

        $this->accessService->authorizeAccess($user, $residence);

        return $residence->rooms()->findOrFail($roomId);
    }

    public function store(
        Request $request,
        Residence $residence,
        int $room
    ) {
        $room = $this->getRoom($request, $residence, $room);

        $validated = $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:10'],
            'photos.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'captions' => ['nullable', 'array', 'max:10'],
            'captions.*' => ['nullable', 'string', 'max:180'],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $room,
                $residence,
                &$storedPaths
            ) {
                $lastPosition = (int) $room->photos()->max('position');
                $hasCover = $room->photos()
                    ->where('is_cover', true)
                    ->exists();

                foreach ($validated['photos'] as $index => $file) {
                    $path = $file->store(
                        'rooms/' . $room->id,
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Impossible d\'enregistrer une photo.'
                        );
                    }

                    $storedPaths[] = $path;

                    RoomPhoto::create([
                        'residence_id' => $residence->id,
                        'room_id' => $room->id,
                        'path' => $path,
                        'caption' => $validated['captions'][$index] ?? null,
                        'is_cover' => !$hasCover && $index === 0,
                        'position' => $lastPosition + $index + 1,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('residences.rooms.show', [$residence, $room])
            ->with('success', 'Photos ajoutées avec succès.');
    }

    public function cover(
        Request $request,
        Residence $residence,
        int $room,
        int $photo
    ) {
        $room = $this->getRoom($request, $residence, $room);

        $selectedPhoto = $room->photos()
            ->where('residence_id', $residence->id)
            ->findOrFail($photo);

        DB::transaction(function () use ($room, $selectedPhoto) {
            $room->photos()->update(['is_cover' => false]);

            $selectedPhoto->update(['is_cover' => true]);
        });

        return redirect()
            ->route('residences.rooms.show', [$residence, $room])
            ->with('success', 'Photo principale mise à jour.');
    }

    public function reorder(
        Request $request,
        Residence $residence,
        int $room
    ) {
        $room = $this->getRoom($request, $residence, $room);

        $validated = $request->validate([
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['required', 'integer', 'distinct'],
        ]);

        $photoIds = $validated['photos'];

        $photos = $room->photos()
            ->where('residence_id', $residence->id)
            ->whereIn('id', $photoIds)
            ->get()
            ->keyBy('id');

        if ($photos->count() !== count($photoIds)) {
            throw ValidationException::withMessages([
                'photos' => 'Une ou plusieurs photos ne sont pas valides pour cette chambre.',
            ]);
        }

        DB::transaction(function () use ($photoIds, $photos) {
            foreach ($photoIds as $position => $photoId) {
                $photos->get($photoId)->update([
                    'position' => $position,
                ]);
            }
        });

        return redirect()
            ->route('residences.rooms.show', [$residence, $room])
            ->with('success', 'Ordre des photos mis à jour.');
    }

    public function destroy(
        Request $request,
        Residence $residence,
        int $room,
        int $photo
    ) {
        $room = $this->getRoom($request, $residence, $room);

        $selectedPhoto = $room->photos()
            ->where('residence_id', $residence->id)
            ->findOrFail($photo);

        $wasCover = $selectedPhoto->is_cover;
        $path = $selectedPhoto->path;

        DB::transaction(function () use (
            $selectedPhoto,
            $room,
            $wasCover
        ) {
            $selectedPhoto->delete();

            if ($wasCover) {
                $nextPhoto = $room->photos()
                    ->orderBy('position')
                    ->orderBy('id')
                    ->first();

                if ($nextPhoto) {
                    $nextPhoto->update(['is_cover' => true]);
                }
            }
        });

        Storage::disk('public')->delete($path);

        return redirect()
            ->route('residences.rooms.show', [$residence, $room])
            ->with('success', 'Photo supprimée avec succès.');
    }
}