<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <!-- IZQUIERDA -->
            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}"
                       class="text-2xl font-black text-[#ff6b00] tracking-tight">
                        UNAB<span class="text-gray-800">Plus</span>
                    </a>
                </div>

                <!-- Navegación -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link
                        :href="route('courses.index')"
                        :active="request()->routeIs('courses.index')">
                        Marketplace
                    </x-nav-link>

                    <x-nav-link
                        :href="route('courses.my_courses')"
                        :active="request()->routeIs('courses.my_courses')">
                        Mis Cursos
                    </x-nav-link>

                    @if(Auth::user()->role == 'professor')

                        <x-nav-link
                            :href="route('courses.create')"
                            :active="request()->routeIs('courses.create')"
                            class="text-[#ff6b00] font-bold">

                            + Publicar Curso

                        </x-nav-link>

                    @endif

                </div>

            </div>

            <!-- DERECHA -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">

                <!-- Créditos -->
                <div class="text-sm font-medium text-gray-500 mr-4">
                    Créditos:
                    <span class="text-[#ff6b00] font-bold">
                        ${{ number_format(Auth::user()->wallet->balance ?? 0, 0) }}
                    </span>
                </div>

                <!-- Dropdown perfil -->
                <x-dropdown align="right" width="56">

                    <x-slot name="trigger">

                        <button
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-50 border border-gray-100 text-sm font-medium text-gray-700 hover:bg-gray-100 transition">

                            <!-- Avatar -->
                            <div class="w-8 h-8 rounded-full bg-[#ff6b00] text-white flex items-center justify-center font-black text-xs">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <!-- Nombre -->
                            <div class="text-left leading-tight">
                                <div class="font-bold text-gray-800">
                                    {{ Auth::user()->name }}
                                </div>

                                <div class="text-xs text-gray-500">
                                    {{ ucfirst(Auth::user()->type) }}
                                </div>
                            </div>

                            <!-- Flecha -->
                            <div>
                                <svg class="fill-current h-4 w-4 text-gray-400"
                                     xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd" />
                                </svg>
                            </div>

                        </button>

                    </x-slot>

                    <!-- Menú -->
                    <x-slot name="content">

                        <div class="px-4 py-3 border-b border-gray-100">

                            <p class="font-bold text-gray-900">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ Auth::user()->email }}
                            </p>

                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            Mi Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">

                                Cerrar Sesión

                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

        </div>

    </div>

</nav>