<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                        Réserver un Rendez-vous
                    </h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Choisissez votre créneau préféré</p>
                </div>
            </div>
            
            <!-- Light/Dark Mode Toggle -->
            <button id="theme-toggle" class="relative inline-flex items-center justify-center w-12 h-12 bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 border border-gray-200 dark:border-gray-700 group">
                <!-- Sun Icon (Light Mode) -->
                <svg id="sun-icon" class="w-5 h-5 text-yellow-500 transition-all duration-200 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <!-- Moon Icon (Dark Mode) -->
                <svg id="moon-icon" class="w-5 h-5 text-indigo-500 transition-all duration-200 group-hover:scale-110 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                </svg>
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Lawyer Info Card -->
            <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 rounded-2xl p-6 mb-8 text-white shadow-xl">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">{{ $lawyer->name }}</h3>
                        <p class="text-white/80">Avocat spécialisé • Disponible pour consultation</p>
                        <div class="flex items-center mt-2 space-x-4">
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-sm">Horaires: 9h-16h</span>
                            </div>
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-sm">Réservation instantanée</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($availabilitiesByDate->isEmpty())
                <!-- Empty State -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Aucun créneau disponible</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">Les créneaux de consultation ne sont pas encore ouverts.</p>
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 max-w-md mx-auto">
                        <p class="text-sm text-blue-600 dark:text-blue-400">
                            <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Les créneaux par défaut (9h-16h avec pause 12h-13h) sont automatiquement générés pour les jours ouvrables.
                        </p>
                    </div>
                </div>
            @else
                <!-- Calendar View -->
                <div class="space-y-6">
                    @foreach ($availabilitiesByDate as $date => $slots)
                        @php
                            $carbonDate = \Carbon\Carbon::parse($date);
                            $isToday = $carbonDate->isToday();
                            $isTomorrow = $carbonDate->isTomorrow();
                        @endphp
                        
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            <!-- Date Header -->
                            <div class="bg-gradient-to-r {{ $isToday ? 'from-green-500 to-emerald-600' : ($isTomorrow ? 'from-blue-500 to-indigo-600' : 'from-gray-500 to-gray-600') }} p-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3">
                                            <div class="text-center">
                                                <div class="text-2xl font-bold text-white">{{ $carbonDate->format('d') }}</div>
                                                <div class="text-xs text-white/80 uppercase tracking-wide">{{ $carbonDate->locale('fr')->format('M') }}</div>
                                            </div>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-bold text-white">
                                                @if($isToday)
                                                    Aujourd'hui
                                                @elseif($isTomorrow)
                                                    Demain
                                                @else
                                                    {{ $carbonDate->locale('fr')->isoFormat('dddd') }}
                                                @endif
                                            </h3>
                                            <p class="text-white/80">{{ $carbonDate->locale('fr')->isoFormat('D MMMM YYYY') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1">
                                            <span class="text-white text-sm font-medium">{{ $slots->count() }} créneaux</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Time Slots -->
                            <div class="p-6">
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                                    @foreach ($slots->sortBy('start_time') as $slot)
                                        @php
                                            $startTime = \Carbon\Carbon::parse($slot->start_time);
                                            $endTime = \Carbon\Carbon::parse($slot->end_time);
                                            $isMorning = $startTime->hour < 12;
                                            $isAfternoon = $startTime->hour >= 13;
                                        @endphp
                                        
                                        <a href="{{ route('appointments.create', $slot->id) }}" 
                                           class="group relative bg-gradient-to-br {{ $isMorning ? 'from-blue-50 to-indigo-100 hover:from-blue-100 hover:to-indigo-200 border-blue-200' : 'from-purple-50 to-pink-100 hover:from-purple-100 hover:to-pink-200 border-purple-200' }} dark:from-gray-700 dark:to-gray-600 dark:hover:from-gray-600 dark:hover:to-gray-500 border-2 rounded-xl p-4 text-center transition-all duration-300 hover:scale-105 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-indigo-500/25">
                                            
                                            <!-- Time Badge -->
                                            <div class="absolute -top-2 left-1/2 transform -translate-x-1/2">
                                                <span class="bg-white dark:bg-gray-800 {{ $isMorning ? 'text-blue-600' : 'text-purple-600' }} text-xs font-semibold px-2 py-1 rounded-full border-2 {{ $isMorning ? 'border-blue-200' : 'border-purple-200' }} dark:border-gray-600">
                                                    {{ $isMorning ? 'Matin' : 'Après-midi' }}
                                                </span>
                                            </div>
                                            
                                            <!-- Time Display -->
                                            <div class="mt-2">
                                                <div class="text-lg font-bold {{ $isMorning ? 'text-blue-700' : 'text-purple-700' }} dark:text-gray-100">
                                                    {{ $startTime->format('H:i') }}
                                                </div>
                                                <div class="text-xs {{ $isMorning ? 'text-blue-500' : 'text-purple-500' }} dark:text-gray-300 font-medium">
                                                    {{ $endTime->format('H:i') }}
                                                </div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                    {{ $startTime->diffInMinutes($endTime) }}min
                                                </div>
                                            </div>
                                            
                                            <!-- Hover Effect -->
                                            <div class="absolute inset-0 bg-gradient-to-br from-white/0 to-white/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                            
                                            <!-- Available Badge -->
                                            <div class="absolute -bottom-1 -right-1">
                                                <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                                
                                <!-- Day Summary -->
                                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                                        <div class="flex items-center space-x-4">
                                            <div class="flex items-center space-x-1">
                                                <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
                                                <span>Matin: {{ $slots->filter(fn($s) => \Carbon\Carbon::parse($s->start_time)->hour < 12)->count() }} créneaux</span>
                                            </div>
                                            <div class="flex items-center space-x-1">
                                                <div class="w-2 h-2 bg-purple-400 rounded-full"></div>
                                                <span>Après-midi: {{ $slots->filter(fn($s) => \Carbon\Carbon::parse($s->start_time)->hour >= 13)->count() }} créneaux</span>
                                            </div>
                                        </div>
                                        <div class="text-green-600 dark:text-green-400 font-medium">
                                            Tous disponibles
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Legend -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 mt-8">
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Guide de réservation</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-50 to-indigo-100 border-2 border-blue-200 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Créneaux Matin</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">9h00 - 12h00</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-50 to-pink-100 border-2 border-purple-200 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Créneaux Après-midi</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">13h00 - 16h00</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Disponible</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Cliquez pour réserver</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

<script>
    // Theme toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const themeToggle = document.getElementById('theme-toggle');
        const sunIcon = document.getElementById('sun-icon');
        const moonIcon = document.getElementById('moon-icon');
        const html = document.documentElement;
        
        // Check for saved theme preference or default to 'light' mode
        const currentTheme = localStorage.getItem('theme') || 'light';
        
        // Apply the current theme
        if (currentTheme === 'dark') {
            html.classList.add('dark');
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
        } else {
            html.classList.remove('dark');
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
        }
        
        // Theme toggle click handler
        themeToggle.addEventListener('click', function() {
            const isDark = html.classList.contains('dark');
            
            if (isDark) {
                // Switch to light mode
                html.classList.remove('dark');
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
                localStorage.setItem('theme', 'light');
            } else {
                // Switch to dark mode
                html.classList.add('dark');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
                localStorage.setItem('theme', 'dark');
            }
        });
    });
</script>
