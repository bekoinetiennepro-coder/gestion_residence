
<x-app-layout>
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">

            {{-- EN-TÊTE --}}
            <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-slate-950 via-indigo-950 to-indigo-800 shadow-xl">
                <div class="flex flex-col gap-6 px-7 py-8 sm:px-10 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            ESPACE ADMINISTRATION
                        </div>

                        <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                            Tableau de bord
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-indigo-100 sm:text-base">
                            Pilotez RESIDENCE PRO, suivez les établissements inscrits et contrôlez les demandes de validation.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('admin.residences.index') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-950 shadow-lg transition hover:bg-indigo-50">
                            Gérer les établissements
                            <span class="ml-2">→</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- INDICATEURS --}}
            <section>
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Vue d'ensemble</h2>
                        <p class="mt-1 text-sm text-slate-500">Les principaux indicateurs de la plateforme</p>
                    </div>
                    <span class="text-xs font-medium text-slate-400">
                        {{ now()->locale('fr')->translatedFormat('d F Y') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

                    {{-- Total établissements --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Établissements</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-xl">🏨</span>
                        </div>
                        <p class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">
                            {{ number_format($stats['total_residences'], 0, ',', ' ') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Total enregistré</p>
                    </div>

                    {{-- En attente --}}
                    <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">En attente</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-xl">⏳</span>
                        </div>
                        <p class="mt-5 text-3xl font-extrabold tracking-tight text-amber-600">
                            {{ number_format($stats['pending_residences'], 0, ',', ' ') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">À examiner</p>
                    </div>

                    {{-- Approuvés --}}
                    <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Approuvés</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-xl">✓</span>
                        </div>
                        <p class="mt-5 text-3xl font-extrabold tracking-tight text-emerald-600">
                            {{ number_format($stats['approved_residences'], 0, ',', ' ') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Établissements actifs</p>
                    </div>

                    {{-- Refusés --}}
                    <div class="rounded-2xl border border-rose-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Refusés</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-xl">✕</span>
                        </div>
                        <p class="mt-5 text-3xl font-extrabold tracking-tight text-rose-600">
                            {{ number_format($stats['rejected_residences'], 0, ',', ' ') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Demandes refusées</p>
                    </div>

                    {{-- Utilisateurs --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Utilisateurs</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-xl">👥</span>
                        </div>
                        <p class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">
                            {{ number_format($stats['total_users'], 0, ',', ' ') }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Comptes enregistrés</p>
                    </div>

                </div>
            </section>

          
            {{-- DONNÉES POUR CHART.JS --}}
            @php
                $chartDataJson = json_encode([
                    'labels' => $chartLabels,
                    'registrations' => $chartRegistrations,
                    'statuses' => $chartStatuses,
                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
            @endphp

            <script type="application/json" id="admin-dashboard-chart-data">{!! $chartDataJson !!}</script>

            {{-- GRAPHIQUES --}}
            <section>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Analyse de la plateforme</h2>
                    <p class="mt-1 text-sm text-slate-500">Suivi des inscriptions et répartition des établissements</p>
                </div>

                <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                    {{-- Évolution des inscriptions --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
                        <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-slate-900">Évolution des inscriptions</h3>
                                <p class="mt-1 text-sm text-slate-500">Nombre d'établissements créés sur les 12 derniers mois</p>
                            </div>
                            <span class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700">
                                12 derniers mois
                            </span>
                        </div>

                        <div class="relative h-[300px] w-full">
                            <canvas id="registrationsChart"></canvas>
                        </div>
                    </div>

                    {{-- Répartition des statuts --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="mb-5">
                            <h3 class="font-bold text-slate-900">Statut des établissements</h3>
                            <p class="mt-1 text-sm text-slate-500">Répartition des demandes</p>
                        </div>

                        <div class="relative mx-auto h-[220px] max-w-[260px]">
                            <canvas id="statusesChart"></canvas>
                            <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-3xl font-extrabold text-slate-900">
                                    {{ $stats['total_residences'] }}
                                </span>
                                <span class="mt-1 text-xs font-medium text-slate-400">Établissements</span>
                            </div>
                        </div>

                        <div class="mt-6 space-y-3">
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded-full bg-emerald-500"></span>
                                    <span class="text-slate-600">Approuvés</span>
                                </div>
                                <span class="font-bold text-slate-900">{{ $stats['approved_residences'] }}</span>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded-full bg-amber-500"></span>
                                    <span class="text-slate-600">En attente</span>
                                </div>
                                <span class="font-bold text-slate-900">{{ $stats['pending_residences'] }}</span>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded-full bg-rose-500"></span>
                                    <span class="text-slate-600">Refusés</span>
                                </div>
                                <span class="font-bold text-slate-900">{{ $stats['rejected_residences'] }}</span>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            {{-- DERNIÈRES INSCRIPTIONS --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-bold text-slate-900">Derniers établissements inscrits</h2>
                        <p class="mt-1 text-sm text-slate-500">Les cinq inscriptions les plus récentes</p>
                    </div>

                    <a href="{{ route('admin.residences.index') }}"
                       class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                        Voir tous les établissements →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Établissement</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Propriétaire</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Ville</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Inscription</th>
                                <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentResidences as $residence)
                                <tr class="transition hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="font-semibold text-slate-900">{{ $residence->name }}</div>
                                        <div class="mt-1 text-xs text-slate-400">{{ $residence->code }}</div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm font-medium text-slate-700">{{ $residence->owner?->name ?? 'Non renseigné' }}</div>
                                        <div class="mt-1 text-xs text-slate-400">{{ $residence->owner?->email ?? '' }}</div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                        {{ $residence->city }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if($residence->status === 'approved')
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Approuvé</span>
                                        @elseif($residence->status === 'rejected')
                                            <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">Refusé</span>
                                        @else
                                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">En attente</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                        {{ $residence->created_at?->format('d/m/Y') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a href="{{ route('admin.residences.show', $residence) }}"
                                           class="inline-flex rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100">
                                            Consulter
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                        Aucun établissement enregistré pour le moment.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- HISTORIQUE DES DÉCISIONS --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="font-bold text-slate-900">Activité administrative récente</h2>
                    <p class="mt-1 text-sm text-slate-500">Historique des dernières décisions prises sur la plateforme</p>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($recentDecisions as $decision)
                        <div class="flex items-start gap-4 px-6 py-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full
                                {{ $decision->new_status === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $decision->new_status === 'approved' ? '✓' : '✕' }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900">
                                    {{ $decision->residence?->name ?? 'Établissement supprimé' }}
                                    <span class="font-normal text-slate-500">
                                        — {{ $decision->new_status === 'approved' ? 'a été approuvé' : 'a été refusé' }}
                                    </span>
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Par {{ $decision->admin?->name ?? 'Administrateur inconnu' }}
                                    · {{ $decision->decided_at?->format('d/m/Y à H:i') }}
                                </p>

                                @if($decision->reason)
                                    <p class="mt-2 text-sm text-slate-600">{{ $decision->reason }}</p>
                                @endif
                            </div>

                            <a href="{{ route('admin.residences.show', $decision->residence_id) }}"
                               class="shrink-0 text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                Dossier →
                            </a>
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center text-sm text-slate-500">
                            Aucune décision administrative enregistrée.
                        </div>
                    @endforelse
                </div>
            </section>

            <div class="pb-4 text-center text-xs text-slate-400">
                RESIDENCE PRO · Administration de la plateforme
            </div>

        </div>
    </div>
</x-app-layout>
