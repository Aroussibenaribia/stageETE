<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Confirmation de votre rendez-vous
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-100 dark:bg-green-900 border-l-4 border-green-500 dark:border-green-600 text-green-700 dark:text-green-200 p-4 mb-6 rounded-md shadow-sm" role="alert">
                    <p class="font-bold">Succès !</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Error Message -->
            @if (session('error'))
                <div class="bg-red-100 dark:bg-red-900 border-l-4 border-red-500 dark:border-red-600 text-red-700 dark:text-red-200 p-4 mb-6 rounded-md shadow-sm" role="alert">
                    <p class="font-bold">Erreur !</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Récapitulatif de votre rendez-vous</h3>

                    <div class="mt-4 space-y-2">
                        <p><strong>Client :</strong> {{ $appointment->guest_name }}</p>
                        <p><strong>Email :</strong> {{ $appointment->guest_email }}</p>
                        @if($appointment->guest_phone)
                            <p><strong>Téléphone :</strong> {{ $appointment->guest_phone }}</p>
                        @endif
                        <hr class="my-2 border-gray-200 dark:border-gray-700">
                        <p><strong>Avocat :</strong> {{ $appointment->lawyer->name }}</p>
                        <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($appointment->availability->date)->translatedFormat('l j F Y') }}</p>
                        <p><strong>Heure :</strong> {{ \Carbon\Carbon::parse($appointment->availability->start_time)->format('H:i') }}</p>
                        <p><strong>Statut :</strong> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-100">Confirmé</span></p>
                        @if($appointment->payment && $appointment->payment->status === 'payé')
                            <p><strong>Paiement :</strong> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 dark:bg-blue-800 text-blue-800 dark:text-blue-100">Payé ({{ number_format($appointment->payment->amount, 2) }} €)</span></p>
                        @else
                            <p><strong>Paiement :</strong> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 dark:bg-yellow-800 text-yellow-800 dark:text-yellow-100">En attente</span></p>
                        @endif
                    </div>

                    @php
                        $showPaymentButton = false;
                        $showPriceNotSet = false;
                        
                        // Only show payment button if there's no payment or it's not paid
                        if (!$appointment->payment || $appointment->payment->status !== 'payé') {
                            // Check if lawyer has a valid price
                            if (isset($appointment->lawyer->price) && $appointment->lawyer->price > 0) {
                                $showPaymentButton = true;
                            } else {
                                $showPriceNotSet = true;
                            }
                        }
                    @endphp

                    <div class="mt-8 text-center">
                        <div class="flex flex-wrap justify-center gap-4">
                            <a href="{{ route('appointments.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Prendre un autre rendez-vous
                            </a>
                            
                            @if($showPaymentButton)
                                <form action="{{ route('payment.process', $appointment) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                        </svg>
                                        Payer ({{ number_format($appointment->lawyer->price / 100, 2) }} €)
                                    </button>
                                </form>
                            @elseif($appointment->payment && $appointment->payment->status === 'payé')
                                <span class="inline-flex items-center px-4 py-2 bg-green-100 border border-green-200 rounded-md font-semibold text-xs text-green-800 uppercase tracking-widest">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Payé
                                </span>
                            @elseif($showPriceNotSet)
                                <span class="inline-flex items-center px-4 py-2 bg-yellow-100 border border-yellow-200 rounded-md font-semibold text-xs text-yellow-800 uppercase tracking-widest">
                                    Prix non défini
                                </span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
