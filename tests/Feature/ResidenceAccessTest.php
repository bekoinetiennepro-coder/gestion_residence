<?php

namespace Tests\Feature;

use App\Models\Residence;
use App\Models\User;
use App\Services\ResidenceAccessService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResidenceAccessTest extends TestCase
{
    use RefreshDatabase;

    private function createResidence(User $owner, string $code): Residence
    {
        return Residence::create([
            'owner_id' => $owner->id,
            'name' => 'Résidence ' . $code,
            'code' => $code,
            'type' => 'residence',
            'city' => 'Abidjan',
        ]);
    }

    public function test_owner_can_access_his_residence(): void
    {
        $owner = User::factory()->create();

        $residence = $this->createResidence($owner, 'RES001');

        $service = app(ResidenceAccessService::class);
        // dump([
        //     'user_id' => $owner->id,
        //     'user_status' => $owner->status,
        //     'residence_id' => $residence->id,
        //     'residence_owner_id' => $residence->owner_id,
        //     'owned_residences' => $owner->ownedResidences()->pluck('id')->toArray(),
        // ]);

        $this->assertTrue(
            $service->canAccess($owner, $residence)
        );
    }

    public function test_active_collaborator_can_access_residence(): void
    {
        $owner = User::factory()->create();
        $collaborator = User::factory()->create();

        $residence = $this->createResidence($owner, 'RES002');

        $residence->users()->attach($collaborator->id, [
            'status' => 'active',
            'joined_at' => now(),
        ]);

        $service = app(ResidenceAccessService::class);

        // dump([
        //     'collaborator_id' => $collaborator->id,
        //     'collaborator_status' => $collaborator->status,
        //     'residence_id' => $residence->id,
        //     'collaborator_residences' => $collaborator->residences()->get()->toArray(),
        // ]);

        $this->assertTrue(
            $service->canAccess($collaborator, $residence)
        );
    }

    public function test_inactive_collaborator_cannot_access_residence(): void
    {
        $owner = User::factory()->create();
        $collaborator = User::factory()->create();

        $residence = $this->createResidence($owner, 'RES003');

        $residence->users()->attach($collaborator->id, [
            'status' => 'inactive',
        ]);

        $service = app(ResidenceAccessService::class);

        $this->assertFalse(
            $service->canAccess($collaborator, $residence)
        );
    }

    public function test_external_user_cannot_access_residence(): void
    {
        $owner = User::factory()->create();
        $externalUser = User::factory()->create();

        $residence = $this->createResidence($owner, 'RES004');

        $service = app(ResidenceAccessService::class);

        $this->assertFalse(
            $service->canAccess($externalUser, $residence)
        );
    }

    public function test_unauthorized_access_throws_exception(): void
    {
        $owner = User::factory()->create();
        $externalUser = User::factory()->create();

        $residence = $this->createResidence($owner, 'RES005');

        $this->expectException(AuthorizationException::class);

        app(ResidenceAccessService::class)
            ->authorizeAccess($externalUser, $residence);
    }
}
