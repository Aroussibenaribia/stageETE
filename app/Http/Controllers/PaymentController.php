<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\User;
use App\Models\LawyerAvailability;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function process(Appointment $appointment)
    {
        // Make sure the appointment has a lawyer and availability
        if (!$appointment->lawyer || !$appointment->availability) {
            return back()->with('error', 'Impossible de traiter le paiement: rendez-vous invalide.');
        }

        // Make sure the lawyer has a price set
        if (!isset($appointment->lawyer->price) || $appointment->lawyer->price <= 0) {
            return back()->with('error', 'Le prix de la consultation n\'est pas défini.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $checkout_session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => 'Rendez-vous avec ' . $appointment->lawyer->name,
                            'description' => 'Rendez-vous le ' . \Carbon\Carbon::parse($appointment->availability->date)->format('d/m/Y') . 
                                           ' à ' . \Carbon\Carbon::parse($appointment->availability->start_time)->format('H:i'),
                        ],
                        'unit_amount' => (int)$appointment->lawyer->price, // Price is already stored in cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('payment.success', $appointment) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('appointments.show', $appointment),
                'client_reference_id' => (string)$appointment->id,
                'metadata' => [
                    'appointment_id' => $appointment->id,
                ],
            ]);

            return redirect($checkout_session->url);

        } catch (\Exception $e) {
            Log::error('Stripe error: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors du traitement du paiement: ' . $e->getMessage());
        }
    }

    public function success(Request $request, Appointment $appointment)
    {
        $sessionId = $request->get('session_id');
        
        if (!$sessionId) {
            return redirect()->route('appointments.show', $appointment)
                ->with('error', 'Session de paiement invalide.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));
        
        try {
            $session = Session::retrieve($sessionId);
            
            if ($session->payment_status === 'paid') {
                // Create or update payment record
                $payment = Payment::updateOrCreate(
                    ['appointment_id' => $appointment->id],
                    [
                        'amount' => $session->amount_total / 100, // Convert back to euros
                        'status' => 'payé',
                        'payment_method' => 'stripe',
                        'transaction_id' => $session->payment_intent,
                    ]
                );

                // Optional: Update appointment status if needed
                // $appointment->update(['status' => 'confirmed']);

                return redirect()->route('appointments.show', $appointment)
                    ->with('success', 'Paiement effectué avec succès !');
            }

            return redirect()->route('appointments.show', $appointment)
                ->with('error', 'Le paiement n\'a pas pu être validé. Statut: ' . ($session->payment_status ?? 'inconnu'));

        } catch (\Exception $e) {
            Log::error('Stripe success error: ' . $e->getMessage());
            return redirect()->route('appointments.show', $appointment)
                ->with('error', 'Une erreur est survenue lors de la validation du paiement: ' . $e->getMessage());
        }
    }
}
