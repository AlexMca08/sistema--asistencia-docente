<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate>
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    @if(auth()->user()->rol === 'administrador' || auth()->user()->rol === 'coordinador')
                    <x-nav-link :href="route('docentes')" :active="request()->routeIs('docentes')" wire:navigate>
                        {{ __('Docentes') }}
                    </x-nav-link>
                    <x-nav-link :href="route('horarios')" :active="request()->routeIs('horarios')" wire:navigate>
                        {{ __('Horarios') }}
                    </x-nav-link>
                    @endif
                    
                    <x-nav-link :href="route('asistencia')" :active="request()->routeIs('asistencia')" wire:navigate>
                        {{ __('Asistencia') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('reportes')" :active="request()->routeIs('reportes')" wire:navigate>
                        {{ __('Reportes') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="relative inline-block">
                    <button onclick="toggleDropdown()" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                        <span>{{ auth()->user()->name }}</span>
                        <svg class="fill-current h-4 w-4 ms-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div id="userDropdown" style="display: none; position: absolute; right: 0; top: 100%; margin-top: 0.5rem; width: 140px; z-index: 50; transform: translateX(0);" class="origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 whitespace-nowrap">
                            Perfil
                        </a>
                        <button wire:click="logout" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 whitespace-nowrap">
                            Cerrar Sesión
                        </button>
                    </div>
                </div>
            </div>

            <script>
                function toggleDropdown() {
                    const dropdown = document.getElementById('userDropdown');
                    if (dropdown.style.display === 'none') {
                        dropdown.style.display = 'block';
                    } else {
                        dropdown.style.display = 'none';
                    }
                }

                // Cerrar dropdown al hacer clic fuera
                document.addEventListener('click', function(event) {
                    const dropdown = document.getElementById('userDropdown');
                    const button = event.target.closest('button');
                    
                    if (!button || button.getAttribute('onclick') !== 'toggleDropdown()') {
                        dropdown.style.display = 'none';
                    }
                });
            </script>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            @if(auth()->user()->rol === 'administrador' || auth()->user()->rol === 'coordinador')
            <x-responsive-nav-link :href="route('docentes')" :active="request()->routeIs('docentes')" wire:navigate>
                {{ __('Docentes') }}
            </x-responsive-nav-link>
            @endif
            
            <x-responsive-nav-link :href="route('asistencia')" :active="request()->routeIs('asistencia')" wire:navigate>
                {{ __('Asistencia') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link :href="route('reportes')" :active="request()->routeIs('reportes')" wire:navigate>
                {{ __('Reportes') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ auth()->user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile') }}" class="block px-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                    Perfil
                </a>
                <button wire:click="logout" class="block w-full text-left px-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                    Cerrar Sesión
                </button>
            </div>
        </div>
    </div>
</nav>
