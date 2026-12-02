
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @forelse ($residences as $residence)

                @php
                    $status = match ($residence->status) {
                        'draft' => [
                            'label' => 'En attente de validation',
                            'color' => 'bg-amber-100 text-amber-800',
                            'message' => 'Votre établissement a bien été enregistré. Notre équipe doit examiner votre dossier avant de vous donner accès aux modules de gestion.',
                        ],
                        'approved' => [
                            'label' => 'Établissement approuvé',
                            'color' => 'bg-green-100 text-green-800',
                            'message' => 'Votre établissement est validé. Vous pouvez maintenant accéder aux modules de gestion.',
                        ],
                        'rejected' => [
                            'label' => 'Établissement refusé',
                            'color' => 'bg-red-100 text-red-800',
                            'message' => 'Votre établissement a été refusé. Veuillez consulter votre dossier et contacter l’administration pour connaître les corrections nécessaires.',
                        ],
                        default => [
                            'label' => 'Statut : ' . $residence->status,
                            'color' => 'bg-gray-100 text-gray-800',
                            'message' => 'Le statut de votre établissement ne permet pas encore l’accès aux modules de gestion.',
                        ],
                    };
                @endphp

                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                    <div class="p-6 text-gray-900">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <h3 class="text-2xl font-bold">
                                    {{ $residence->name }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $residence->city }}
                                    @if ($residence->district)
                                        — {{ $residence->district }}
                                    @endif
                                </p>
                            </div>

                            <span class="inline-flex px-4 py-2 rounded-full text-sm font-semibold {{ $status['color'] }}">
                                {{ $status['label'] }}
                            </span>
                        </div>

                        <div class="mt-6 rounded-lg bg-gray-50 p-5">
                            <p class="text-gray-700">
                                {{ $status['message'] }}
                            </p>
                        </div>

                        @if ($residence->status === 'approved')
                            <div class="mt-6">
                                <a href="{{ route('residences.buildings.index', $residence) }}"
                                   class="inline-flex items-center px-5 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                    Gérer les bâtiments
                                </a>
                            </div>
                        @elseif ($residence->status === 'draft')
                            <p class="mt-5 text-sm text-amber-700">
                                Les modules de gestion seront disponibles après validation.
                            </p>
                        @elseif ($residence->status === 'rejected')
                            <p class="mt-5 text-sm text-red-700">
                                L'accès aux modules de gestion est suspendu.
                            </p>
                        @endif

                    </div>
                </div>

            @empty

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800">
                        Bienvenue sur RESIDENCE PRO !
                    </h3>

                    <p class="mt-3 text-gray-600">
                        Vous n'avez pas encore enregistré d'établissement.
                    </p>

                    <a href="{{ route('onboarding.residence.create') }}"
                       class="inline-flex mt-5 px-5 py-3 bg-indigo-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-indigo-700">
                        Enregistrer mon établissement
                    </a>
                </div>

            @endforelse

        </div>
    </div>
</x-app-layout>
