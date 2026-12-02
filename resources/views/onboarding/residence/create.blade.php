
<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Configurer votre établissement
        </h1>

        <p class="mt-2 text-sm text-gray-600">
            Renseignez les informations de votre hôtel ou résidence.
            Votre établissement sera soumis à validation par notre équipe.
        </p>
    </div>

    <form method="POST" action="{{ route('onboarding.residence.store') }}">
        @csrf

        <div>
            <x-input-label for="name" value="Nom de l'établissement" />
            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full"
                :value="old('name')"
                required
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="type" value="Type d'établissement" />

            <select
                id="type"
                name="type"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="">Sélectionnez un type</option>
                <option value="hotel" @selected(old('type') === 'hotel')>Hôtel</option>
                <option value="residence" @selected(old('type') === 'residence')>Résidence</option>
                <option value="appartement_meuble" @selected(old('type') === 'appartement_meuble')>Appartement meublé</option>
                <option value="studio" @selected(old('type') === 'studio')>Studio</option>
                <option value="autre" @selected(old('type') === 'autre')>Autre</option>
            </select>

            <x-input-error :messages="$errors->get('type')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="city" value="Ville" />
            <x-text-input
                id="city"
                name="city"
                type="text"
                class="mt-1 block w-full"
                :value="old('city')"
                required
            />
            <x-input-error :messages="$errors->get('city')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="district" value="Commune / Quartier" />
            <x-text-input
                id="district"
                name="district"
                type="text"
                class="mt-1 block w-full"
                :value="old('district')"
            />
            <x-input-error :messages="$errors->get('district')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="address" value="Adresse détaillée" />
            <textarea
                id="address"
                name="address"
                rows="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >{{ old('address') }}</textarea>
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" value="Téléphone de l'établissement" />
            <x-text-input
                id="phone"
                name="phone"
                type="text"
                class="mt-1 block w-full"
                :value="old('phone')"
            />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="E-mail de l'établissement" />
            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full"
                :value="old('email')"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="description" value="Description" />
            <textarea
                id="description"
                name="description"
                rows="4"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >{{ old('description') }}</textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        <div class="mt-6 rounded-md bg-blue-50 p-4 text-sm text-blue-800">
            Votre établissement sera enregistré en attente de validation.
            Il ne sera pas encore publié sur la plateforme.
        </div>

        <div class="mt-6 flex justify-end">
            <x-primary-button>
                Enregistrer mon établissement
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
