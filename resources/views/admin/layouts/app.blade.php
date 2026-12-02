
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Tableau de bord') | RESIDENCE PRO</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        
* {
    box-sizing: border-box;
}

html,
body {
    width: 100%;
    min-height: 100%;
    margin: 0;
    overflow-x: hidden;
}

body {
    font-family: 'Inter', sans-serif;
}

.sidebar-link {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 11px 14px;
    border-radius: 10px;
    color: #64748b;
    font-size: 13px;
    font-weight: 500;
    transition: all .2s ease;
    text-decoration: none;
}

.sidebar-link:hover {
    background: #f1f5f9;
    color: #0f172a;
}

.sidebar-link.active {
    background: #eff6ff;
    color: #2563eb;
    font-weight: 600;
}

.sidebar-link i {
    flex-shrink: 0;
    width: 18px;
    text-align: center;
    font-size: 15px;
}

.sidebar-section {
    margin: 24px 0 10px;
    padding: 0 14px;
    color: #94a3b8;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.sidebar {
    width: 260px;
    min-width: 260px;
    flex: 0 0 260px;
    transition: transform .3s ease;
}

.main-content {
    flex: 1 1 0%;
    width: 0;
    min-width: 0;
    max-width: 100%;
}

.main-content main {
    width: 100%;
    min-width: 0;
    max-width: 100%;
}

@media (max-width: 1023px) {
    .sidebar {
        position: fixed;
        z-index: 50;
        top: 0;
        bottom: 0;
        left: 0;
        width: 280px;
        min-width: 280px;
        max-width: 85vw;
        flex: none;
        transform: translateX(-100%);
    }

    .sidebar.sidebar-open {
        transform: translateX(0);
    }
}

@media (min-width: 1024px) {
    .sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        transform: none;
    }
}

    </style>

    @stack('styles')
</head>

<body class="min-h-full bg-slate-50 text-slate-800">

<div class="flex min-h-screen w-full overflow-x-hidden">

    <!-- Overlay mobile -->
    <div id="sidebarOverlay"
         class="fixed inset-0 z-40 hidden bg-slate-950/50 lg:hidden"
         onclick="toggleSidebar()"></div>

    <!-- SIDEBAR -->
    {{-- <aside id="sidebar"
           class="sidebar fixed inset-y-0 left-0 z-50 flex flex-col border-r border-slate-200 bg-white lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"> --}}

    <aside id="sidebar"
       class="sidebar z-50 flex shrink-0 flex-col border-r border-slate-200 bg-white">       
        <!-- Logo -->
        <div class="flex h-20 items-center gap-3 border-b border-slate-100 px-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                <i class="fas fa-building text-lg"></i>
            </div>

            <div>
                <h1 class="text-lg font-extrabold tracking-tight text-slate-900">
                    RESIDENCE<span class="text-blue-600">PRO</span>
                </h1>
                <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                    Management System
                </p>
            </div>

            <button onclick="toggleSidebar()"
                    class="ml-auto text-slate-400 lg:hidden">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-4 py-5">

            <p class="sidebar-section">Général</p>

            <a href="{{ url('/admin') }}"
               class="sidebar-link {{ request()->is('admin') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Tableau de bord</span>
            </a>

            <p class="sidebar-section">Gestion hôtelière</p>

            <a href="#" class="sidebar-link">
                <i class="fas fa-hotel"></i>
                <span>Mes établissements</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="fas fa-city"></i>
                <span>Bâtiments</span>
            </a>

          
            <a href="{{ request()->route('residence')
                    ? route('residences.buildings.index', request()->route('residence'))
                    : '#' }}"
                class="sidebar-link {{ request()->routeIs('residences.buildings.floors.*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i>
                <span>Étages</span>
            </a>

            <a href="{{ request()->route('residence')
                    ? route('residences.rooms.index', request()->route('residence'))
                    : '#' }}"
                     class="sidebar-link {{ request()->routeIs('residences.rooms.*') ? 'active' : '' }}">
                <i class="fas fa-bed"></i>
                <span>Chambres</span>
            </a>

            <a href="{{ request()->route('residence')
                    ? route('residences.room-types.index', request()->route('residence'))
                    : '#' }}"
                     class="sidebar-link {{ request()->routeIs('residences.room-types.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i>
                <span>Types de chambres</span>
            </a>

            <a href="{{ request()->route('residence')
                    ? route('residences.amenities.index', request()->route('residence'))
                    : '#' }}"
                 class="sidebar-link {{ request()->routeIs('residences.amenities.*') ? 'active' : '' }}">
                <i class="fas fa-concierge-bell"></i>
                <span>Équipements</span>
            </a>

            <p class="sidebar-section">Réservations</p>

            <a href="#" class="sidebar-link">
                <i class="fas fa-calendar-alt"></i>
                <span>Calendrier</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="fas fa-book-open"></i>
                <span>Réservations</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="fas fa-users"></i>
                <span>Clients</span>
            </a>

            <p class="sidebar-section">Finance</p>

            <a href="#" class="sidebar-link">
                <i class="fas fa-money-bill-wave"></i>
                <span>Paiements</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="fas fa-file-invoice"></i>
                <span>Factures</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="fas fa-wallet"></i>
                <span>Dépenses et caisse</span>
            </a>

            <p class="sidebar-section">Administration</p>

            <a href="#" class="sidebar-link">
                <i class="fas fa-user-shield"></i>
                <span>Collaborateurs</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="fas fa-chart-line"></i>
                <span>Rapports</span>
            </a>

            <a href="#" class="sidebar-link">
                <i class="fas fa-cog"></i>
                <span>Paramètres</span>
            </a>

        </nav>

        <!-- Profil bas de sidebar -->
        <div class="border-t border-slate-100 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-slate-800">
                        {{ auth()->user()->name ?? 'Utilisateur' }}
                    </p>
                    <p class="truncate text-xs text-slate-500">
                        {{ auth()->user()->email ?? '' }}
                    </p>
                </div>
            </div>
        </div>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    
    <div class="main-content flex min-h-screen min-w-0 flex-1 flex-col">

        <!-- HEADER -->
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">

            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()"
                        class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden">
                    <i class="fas fa-bars"></i>
                </button>

                <div>
                    <h2 class="text-base font-bold text-slate-900 sm:text-lg">
                        @yield('page-title', 'Tableau de bord')
                    </h2>
                    <p class="hidden text-xs text-slate-500 sm:block">
                        Bienvenue sur votre espace de gestion.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">

                <div class="hidden text-right sm:block">
                    <p class="text-xs font-semibold text-slate-700">
                        {{ now()->translatedFormat('l d F Y') }}
                    </p>
                    <p class="text-[11px] text-slate-400">
                        Espace professionnel
                    </p>
                </div>

                <div class="relative">
                    <button onclick="toggleProfileMenu()"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                        <i class="fas fa-user"></i>
                    </button>

                    <div id="profileMenu"
                         class="absolute right-0 mt-3 hidden w-52 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">

                        <div class="border-b border-slate-100 px-4 py-3">
                            <p class="text-sm font-semibold text-slate-800">
                                {{ auth()->user()->name ?? 'Utilisateur' }}
                            </p>
                            <p class="text-xs text-slate-500">
                                {{ auth()->user()->email ?? '' }}
                            </p>
                        </div>

                        <a href="#"
                           class="flex items-center gap-3 px-4 py-3 text-sm text-slate-600 hover:bg-slate-50">
                            <i class="fas fa-user-cog"></i>
                            Mon profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex w-full items-center gap-3 px-4 py-3 text-left text-sm text-red-600 hover:bg-red-50">
                                <i class="fas fa-sign-out-alt"></i>
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- FLASH MESSAGES -->
        <main class="min-w-0 w-full flex-1 overflow-x-hidden p-4 sm:p-6 lg:p-8">

            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

        <!-- FOOTER -->
        <footer class="border-t border-slate-200 bg-white px-6 py-4">
            <div class="flex flex-col justify-between gap-2 text-xs text-slate-400 sm:flex-row">
                <p>© {{ date('Y') }} RESIDENCE PRO. Tous droits réservés.</p>
                <p>Solution de gestion hôtelière et de réservation.</p>
            </div>
        </footer>

    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('sidebar-open');
        overlay.classList.toggle('hidden');
    }

    function toggleProfileMenu() {
        document.getElementById('profileMenu').classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const menu = document.getElementById('profileMenu');

        if (menu && !menu.parentElement.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });
</script>

@stack('scripts')

</body>
</html>
