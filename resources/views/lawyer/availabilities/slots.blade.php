<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mes créneaux disponibles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if($availableSlots->isEmpty())
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400">Aucun créneau disponible pour les 30 prochains jours.</p>
                            <p class="text-sm text-gray-400 dark:text-gray-500 mt-2">
                                Les créneaux par défaut (9h-16h avec pause 12h-13h) sont automatiquement générés pour les jours ouvrables.
                            </p>
                        </div>
                    @else
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Affichage des créneaux disponibles pour les 30 prochains jours ({{ $availableSlots->count() }} créneaux)
                            </p>
                        </div>

                        <div class="grid gap-6">
                            @php
                                $groupedSlots = $availableSlots->groupBy(function($slot) {
                                    return \Carbon\Carbon::parse($slot->date)->format('Y-m-d');
                                });
                            @endphp

                            @foreach($groupedSlots as $date => $daySlots)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                    <h3 class="font-semibold text-lg mb-3">
                                        {{ \Carbon\Carbon::parse($date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                                    </h3>
                                    
                                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-2">
                                        @foreach($daySlots->sortBy('start_time') as $slot)
                                            <div class="bg-green-100 dark:bg-green-900 border border-green-300 dark:border-green-700 rounded-md p-2 text-center">
                                                <span class="text-sm font-medium text-green-800 dark:text-green-200">
                                                    {{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} - 
                                                    {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 text-center">
                            <div class="flex justify-center space-x-4">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-green-100 dark:bg-green-900 border border-green-300 dark:border-green-700 rounded mr-2"></div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Créneaux disponibles</span>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
