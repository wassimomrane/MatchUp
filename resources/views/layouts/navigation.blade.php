<nav x-data="{ open: false }" class="bg-gray-900 border-b border-gray-800 sticky top-0 z-50 shadow-md">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo & Marque -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('client.complexes.index') }}" class="flex items-center group">
                        <!-- Reproduction fidèle vectorielle du logo MatchUp -->
                        <svg class="h-10 w-auto group-hover:scale-105 transition-transform duration-200" viewBox="0 0 530 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                

                                <!-- Dégradé Vert Lime / Émeraude Néon -->
                                <linearGradient id="neonGreenGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#2EF565" />
                                    <stop offset="100%" stop-color="#00D06C" />
                                </linearGradient>

                                <!-- Dégradé d'interconnexion Cyan-Vert pour la crosse du U -->
                                <linearGradient id="blendGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#00C4FF" />
                                    <stop offset="50%" stop-color="#00F5A0" />
                                    <stop offset="100%" stop-color="#2EF565" />
                                </linearGradient>
                            </defs>
                            <!-- ================= TYPOGRAPHIE TEXTUELLE ================= -->
                            <!-- 'Match' en blanc ultra-gras conforme à l'image -->
                            <text x="88" y="96" 
                                fill="#FFFFFF" 
                                font-family="'Montserrat', 'Arial Black', sans-serif" 
                                font-size="76" 
                                font-weight="900" 
                                letter-spacing="-2.5">Match</text>

                            <!-- 'Up' dans la même police, en vert néon coordonné -->
                            <text x="320" y="96" 
                                fill="url(#neonGreenGrad)" 
                                font-family="'Montserrat', 'Arial Black', sans-serif" 
                                font-size="76" 
                                font-weight="900" 
                                letter-spacing="-2.5">Up</text>
                        </svg>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <!-- Liens pour les Clients / Visiteurs -->
                    @if(!Auth::check() || Auth::user()->isClient())
                        <x-nav-link :href="route('client.complexes.index')" :active="request()->routeIs('client.complexes.*', 'complexes.show', 'fields.show')" class="text-gray-300 hover:text-white flex items-center gap-2">
                            <i class="fa-solid fa-table-tennis-paddle-ball text-emerald-400"></i>
                            <span>Terrains & Complexes</span>
                        </x-nav-link>

                        @auth
                            <x-nav-link :href="route('client.bookings.index')" :active="request()->routeIs('client.bookings.*')" class="text-gray-300 hover:text-white flex items-center gap-2">
                                <i class="fa-solid fa-calendar-check text-indigo-400"></i>
                                <span>Mes Réservations</span>
                            </x-nav-link>
                        @endauth

                        <x-nav-link :href="route('client.matches.index')" :active="request()->routeIs('client.matches.*')" class="text-gray-300 hover:text-white flex items-center gap-2">
                            <i class="fa-solid fa-users text-amber-400"></i>
                            <span>Matchs Ouverts</span>
                        </x-nav-link>
                    @endif

                    <!-- Liens pour les Gérants -->
                    @auth
                        @if(Auth::user()->isManager())
                            <x-nav-link :href="route('manager.dashboard')" :active="request()->routeIs('manager.dashboard')" class="text-gray-300 hover:text-white flex items-center gap-2">
                                <i class="fa-solid fa-chart-line text-blue-400"></i>
                                <span>Tableau de Bord Gérant</span>
                            </x-nav-link>
                            <x-nav-link :href="route('manager.complexes.index')" :active="request()->routeIs('manager.complexes.*', 'manager.fields.*')" class="text-gray-300 hover:text-white flex items-center gap-2">
                                <i class="fa-solid fa-building text-emerald-400"></i>
                                <span>Mes Complexes</span>
                            </x-nav-link>
                        @endif

                        <!-- Liens pour les Administrateurs -->
                        @if(Auth::user()->isAdmin())
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-gray-300 hover:text-white flex items-center gap-2">
                                <i class="fa-solid fa-shield-halved text-purple-400"></i>
                                <span>Administration</span>
                            </x-nav-link>
                            <x-nav-link :href="route('admin.complexes.index')" :active="request()->routeIs('admin.complexes.*')" class="text-gray-300 hover:text-white flex items-center gap-2">
                                <i class="fa-solid fa-building-circle-check text-amber-400"></i>
                                <span>Complexes</span>
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings / Profil Dropdown (Desktop) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-2 border border-gray-700 text-sm leading-4 font-semibold rounded-xl text-gray-200 bg-gray-800 hover:bg-gray-700 hover:text-white focus:outline-none transition ease-in-out duration-150 gap-2">
                                <i class="fa-solid fa-circle-user text-emerald-400 text-base"></i>
                                <div>{{ Auth::user()->name }}</div>

                                <!-- Badge de rôle -->
                                <span class="ms-1 px-2 py-0.5 text-[10px] font-bold rounded-full uppercase
                                    @if(Auth::user()->isAdmin()) bg-purple-900/50 text-purple-300 border border-purple-700
                                    @elseif(Auth::user()->isManager()) bg-blue-900/50 text-blue-300 border border-blue-700
                                    @else bg-emerald-900/50 text-emerald-300 border border-emerald-700 @endif">
                                    {{ Auth::user()->role }}
                                </span>

                                <i class="fa-solid fa-chevron-down text-xs text-gray-400 ms-1"></i>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                                <i class="fa-regular fa-id-badge text-gray-400"></i>
                                <span>Mon Profil</span>
                            </x-dropdown-link>

                            <!-- Authentification : Déconnexion -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="flex items-center gap-2 text-red-600 hover:text-red-700">
                                    <i class="fa-solid fa-power-off"></i>
                                    <span>Se déconnecter</span>
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-300 hover:text-white flex items-center gap-1.5 transition">
                            <i class="fa-solid fa-arrow-right-to-bracket text-emerald-400"></i>
                            <span>Connexion</span>
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-sm font-bold shadow transition flex items-center gap-1.5">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Créer un compte</span>
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger Responsive (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 focus:outline-none transition duration-150 ease-in-out">
                    <i class="fa-solid fa-bars text-xl" x-show="!open"></i>
                    <i class="fa-solid fa-xmark text-xl" x-show="open" style="display: none;"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gray-900 border-t border-gray-800">
        <div class="pt-2 pb-3 space-y-1">
            @if(!Auth::check() || Auth::user()->isClient())
                <x-responsive-nav-link :href="route('client.complexes.index')" :active="request()->routeIs('client.complexes.*', 'complexes.show', 'fields.show')" class="text-gray-300">
                    <i class="fa-solid fa-table-tennis-paddle-ball me-2 text-emerald-400"></i> Terrains & Complexes
                </x-responsive-nav-link>

                @auth
                    <x-responsive-nav-link :href="route('client.bookings.index')" :active="request()->routeIs('client.bookings.*')" class="text-gray-300">
                        <i class="fa-solid fa-calendar-check me-2 text-indigo-400"></i> Mes Réservations
                    </x-responsive-nav-link>
                @endauth

                <x-responsive-nav-link :href="route('client.matches.index')" :active="request()->routeIs('client.matches.*')" class="text-gray-300">
                    <i class="fa-solid fa-users me-2 text-amber-400"></i> Matchs Ouverts
                </x-responsive-nav-link>
            @endif

            @auth
                @if(Auth::user()->isManager())
                    <x-responsive-nav-link :href="route('manager.dashboard')" :active="request()->routeIs('manager.dashboard')" class="text-gray-300">
                        <i class="fa-solid fa-chart-line me-2 text-blue-400"></i> Tableau de Bord Gérant
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('manager.complexes.index')" :active="request()->routeIs('manager.complexes.*', 'manager.fields.*')" class="text-gray-300">
                        <i class="fa-solid fa-building me-2 text-emerald-400"></i> Mes Complexes
                    </x-responsive-nav-link>
                @endif

                @if(Auth::user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-gray-300">
                        <i class="fa-solid fa-shield-halved me-2 text-purple-400"></i> Administration
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.complexes.index')" :active="request()->routeIs('admin.complexes.*')" class="text-gray-300">
                        <i class="fa-solid fa-building-circle-check me-2 text-amber-400"></i> Complexes
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options (Mobile) -->
        <div class="pt-4 pb-3 border-t border-gray-800">
            @auth
                <div class="px-4">
                    <div class="font-bold text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-xs text-gray-400">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="text-gray-300">
                        <i class="fa-regular fa-id-badge me-2 text-gray-400"></i> Mon Profil
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="text-red-400">
                            <i class="fa-solid fa-power-off me-2"></i> Se déconnecter
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4 py-2 space-y-2">
                    <a href="{{ route('login') }}" class="block w-full text-center py-2 text-sm font-semibold text-white bg-gray-800 rounded-xl">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}" class="block w-full text-center py-2 text-sm font-bold text-white bg-emerald-500 rounded-xl">
                        Créer un compte
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>