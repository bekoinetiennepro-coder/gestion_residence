
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Dossier de la résidence
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Vérification et décision administrative
                </p>
            </div>

            <a href="{{ route('admin.residences.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                ← Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Messages --}}
            @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- En-tête résidence --}}
            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="flex flex-col gap-4 border-b border-gray-100 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Établissement</p>
                        <h3 class="mt-1 text-2xl font-bold text-gray-900">
                            {{ $residence->name }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Référence : {{ $residence->code }}
                        </p>
                    </div>

                    <div>
                        @if ($residence->status === 'draft')
                            <span class="inline-flex rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-800">
                                En attente de validation
                            </span>
                        @elseif ($residence->status === 'approved')
                            <span class="inline-flex rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-800">
                                Résidence approuvée
                            </span>
                        @elseif ($residence->status === 'rejected')
                            <span class="inline-flex rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-800">
                                Résidence refusée
                            </span>
                        @else
                            <span class="rounded-full bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700">
                                {{ $residence->status }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-500">Type</p>
                        <p class="mt-2 font-semibold text-gray-900">
                            {{ ucfirst(str_replace('_', ' ', $residence->type)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase text-gray-500">Pays</p>
                        <p class="mt-2 font-semibold text-gray-900">
                            {{ $residence->country ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase text-gray-500">Ville</p>
                        <p class="mt-2 font-semibold text-gray-900">
                            {{ $residence->city }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase text-gray-500">Quartier</p>
                        <p class="mt-2 font-semibold text-gray-900">
                            {{ $residence->district ?? '—' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Informations générales --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <h3 class="mb-5 text-lg font-semibold text-gray-900">
                        Informations de l'établissement
                    </h3>

                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm text-gray-500">Adresse complète</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">
                                {{ $residence->address ?? 'Non renseignée' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">Email professionnel</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">
                                {{ $residence->email ?? 'Non renseigné' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">Téléphone</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">
                                {{ $residence->phone ?? 'Non renseigné' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">Devise</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">
                                {{ $residence->currency ?? 'XOF' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">Description</dt>
                            <dd class="mt-1 whitespace-pre-line text-sm text-gray-700">
                                {{ $residence->description ?? 'Aucune description fournie.' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                {{-- Propriétaire --}}
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <h3 class="mb-5 text-lg font-semibold text-gray-900">
                        Informations du propriétaire
                    </h3>

                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm text-gray-500">Nom complet</dt>
                            <dd class="mt-1 font-semibold text-gray-900">
                                {{ $residence->owner?->name ?? 'Non renseigné' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">Email du compte</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">
                                {{ $residence->owner?->email ?? 'Non renseigné' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">Téléphone du compte</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">
                                {{ $residence->owner?->phone ?? 'Non renseigné' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm text-gray-500">Date d'inscription</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">
                                {{ $residence->created_at?->format('d/m/Y à H:i') ?? '—' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

           
            {{-- Décision administrative --}}
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Décision administrative
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Vérifiez les informations avant de prendre une décision.
                </p>

                @if ($residence->status !== 'approved')
                    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">

                        {{-- Approuver --}}
                        <div class="rounded-lg border border-green-200 bg-green-50 p-5">
                            <h4 class="font-semibold text-green-900">
                                Approuver cette résidence
                            </h4>

                            <p class="mt-2 text-sm text-green-800">
                                Le propriétaire pourra accéder aux modules de gestion de son établissement.
                            </p>

                            <form method="POST"
                                action="{{ route('admin.residences.approve', $residence) }}"
                                class="mt-5"
                                onsubmit="return confirm('Confirmez-vous l’approbation de cette résidence ?');">
                                @csrf

                                <button type="submit"
                                        class="w-full rounded-lg !bg-green-700 px-4 py-3 text-sm font-bold !text-white shadow-md transition hover:!bg-green-800 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-green-300">
                                    ✓ Approuver la résidence
                                </button>
                            </form>
                        </div>

                        {{-- Refuser --}}
                        <div class="rounded-lg border border-red-200 bg-red-50 p-5">
                            <h4 class="font-semibold text-red-900">
                                Refuser cette résidence
                            </h4>

                            <p class="mt-2 text-sm text-red-800">
                                Un motif précis est obligatoire pour justifier le refus.
                            </p>

                            <form method="POST"
                                action="{{ route('admin.residences.reject', $residence) }}"
                                class="mt-5"
                                onsubmit="return confirm('Confirmez-vous le refus de cette résidence ?');">
                                @csrf

                                <label for="reason" class="mb-2 block text-sm font-medium text-red-900">
                                    Motif du refus
                                </label>

                                <textarea
                                    name="reason"
                                    id="reason"
                                    rows="5"
                                    minlength="10"
                                    maxlength="3000"
                                    required
                                    placeholder="Expliquez précisément les éléments à corriger..."
                                    class="w-full rounded-lg border-red-300 text-sm shadow-sm focus:border-red-500 focus:ring-red-500"
                                >{{ old('reason') }}</textarea>

                                <p class="mt-1 text-xs text-red-700">
                                    Minimum 10 caractères, maximum 3000.
                                </p>

                                <button type="submit"
                                        class="mt-4 w-full rounded-lg !bg-red-700 px-4 py-3 text-sm font-bold !text-white shadow-md transition hover:!bg-red-800 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-red-300">
                                    ✕ Refuser la résidence
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="mt-5 rounded-lg bg-green-50 p-4 text-sm text-green-800">
                        Cette résidence est déjà approuvée.

                        @if ($residence->validated_at)
                            Date de validation :
                            <strong>{{ $residence->validated_at->format('d/m/Y à H:i') }}</strong>.
                        @endif
                    </div>
                @endif
            </div>


            {{-- Historique des décisions --}}
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    Historique des décisions
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Toutes les validations et les décisions de refus enregistrées.
                </p>

                <div class="mt-6 space-y-5">
                    @forelse ($residence->statusHistories as $history)
                        <div class="relative border-l-2 border-gray-200 pl-5">
                            <div class="absolute -left-[7px] top-1 h-3 w-3 rounded-full
                                {{ $history->new_status === 'approved' ? 'bg-green-500' : 'bg-red-500' }}">
                            </div>

                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    @if ($history->new_status === 'approved')
                                        <span class="font-semibold text-green-700">
                                            Résidence approuvée
                                        </span>
                                    @else
                                        <span class="font-semibold text-red-700">
                                            Résidence refusée
                                        </span>
                                    @endif

                                    <p class="mt-1 text-sm text-gray-600">
                                        Administrateur :
                                        <strong>{{ $history->admin?->name ?? 'Compte administrateur indisponible' }}</strong>
                                    </p>
                                </div>

                                <span class="text-xs text-gray-500">
                                    {{ $history->decided_at?->format('d/m/Y à H:i') }}
                                </span>
                            </div>

                            @if ($history->reason)
                                <div class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-800">
                                    <strong>Motif :</strong>
                                    <p class="mt-1 whitespace-pre-line">{{ $history->reason }}</p>
                                </div>
                            @endif

                            <p class="mt-2 text-xs text-gray-500">
                                Statut précédent :
                                {{ $history->old_status ?? 'Aucun' }}
                            </p>
                        </div>
                    @empty
                        <div class="rounded-lg bg-gray-50 p-5 text-center text-sm text-gray-500">
                            Aucune décision administrative n'a encore été enregistrée.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
