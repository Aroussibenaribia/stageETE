<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Confirmer votre rendez-vous
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">

                    <!-- Appointment Details -->
                    <div class="mb-6 p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-700/50">
                        <h3 class="text-lg font-semibold text-indigo-800 dark:text-indigo-300">Détails du créneau</h3>
                        <p class="mt-2"><strong>Avocat :</strong> {{ $availability->lawyer->name }}</p>
                        <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($availability->date)->translatedFormat('l j F Y') }}</p>
                        <p><strong>Heure :</strong> {{ \Carbon\Carbon::parse($availability->start_time)->format('H:i') }}</p>
                    </div>

                    <!-- Booking Form -->
                    <form action="{{ route('appointments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="availability_id" value="{{ $availability->id }}">

                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Vos informations</h3>

                        @auth
                            <!-- Show authenticated user information -->
                            <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-blue-50 dark:bg-blue-900/20">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ auth()->user()->name }}</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                                <p class="mt-3 text-xs text-blue-600 dark:text-blue-400">
                                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Ce rendez-vous sera associé à votre compte.
                                </p>
                            </div>
                        @else
                            <!-- Show guest form fields (fallback, though this shouldn't be reached due to auth middleware) -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Guest Name -->
                                <div>
                                    <x-input-label for="guest_name" :value="__('Nom complet')" />
                                    <x-text-input id="guest_name" class="block mt-1 w-full" type="text" name="guest_name" :value="old('guest_name')" required autofocus />
                                    <x-input-error :messages="$errors->get('guest_name')" class="mt-2" />
                                </div>

                                <!-- Guest Email -->
                                <div>
                                    <x-input-label for="guest_email" :value="__('Adresse e-mail')" />
                                    <x-text-input id="guest_email" class="block mt-1 w-full" type="email" name="guest_email" :value="old('guest_email')" required />
                                    <x-input-error :messages="$errors->get('guest_email')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Guest Phone -->
                            <div class="mt-4">
                                <x-input-label for="guest_phone" :value="__('Numéro de téléphone (Optionnel)')" />
                                <x-text-input id="guest_phone" class="block mt-1 w-full" type="tel" name="guest_phone" :value="old('guest_phone')" />
                                <x-input-error :messages="$errors->get('guest_phone')" class="mt-2" />
                            </div>
                        @endauth

                        <div class="flex items-center justify-end mt-8">
                            <a href="{{ route('appointments.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                                Annuler
                            </a>

                            <x-primary-button class="ml-4 bg-teal-500 hover:bg-teal-600">
                                {{ __('Réserver le créneau') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
