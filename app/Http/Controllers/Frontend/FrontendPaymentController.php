<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Appointment;
use App\Models\Payment;

class FrontendPaymentController extends Controller
{
    public function payment_page($id)
    {
        $appointment = Appointment::with(['doctor', 'service'])
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($appointment->payment_method !== 'Online') {
            return back()->with(
                'error',
                'This appointment does not require online payment.'
            );
        }

        $existingPayment = Payment::where(
            'appointment_id',
            $appointment->id
        )->first();

        if ($existingPayment) {
            return back()->with(
                'error',
                'Payment has already been submitted for this appointment.'
            );
        }

        $transactionId = 'TXN' . strtoupper(Str::random(12));

        return view(
            'frontend.payment_page.payment',
            compact('appointment', 'transactionId')
        );
    }

    public function payment_store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:bkash,nagad,rocket',
            'transaction_id' => 'required|string|max:255',
            'payment_reference' => 'required|string|max:255',
        ], [
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'Invalid payment method selected.',
            'transaction_id.required' => 'Transaction ID is required.',
            'payment_reference.required' => 'Please enter your payment reference.',
        ]);

        try {
            $appointment = DB::transaction(function () use ($request) {

                $appointment = Appointment::with([
                    'doctor',
                    'service',
                ])
                    ->where('id', $request->appointment_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($appointment->user_id !== auth()->id()) {
                    throw new \RuntimeException(
                        'You are not authorized to make payment for this appointment.'
                    );
                }

                if ($appointment->payment_method !== 'Online') {
                    throw new \RuntimeException(
                        'This appointment does not require online payment.'
                    );
                }

                if ((float) $request->amount !== (float) $appointment->amount) {
                    throw new \RuntimeException(
                        'Please pay the full amount!'
                    );
                }

                if (Payment::where('appointment_id', $appointment->id)->exists()) {
                    throw new \RuntimeException(
                        'Payment has already been submitted for this appointment.'
                    );
                }

                $transactionId = trim($request->transaction_id);
                $paymentReference = trim($request->payment_reference);

                if (Payment::where('transaction_id', $transactionId)->exists()) {
                    throw new \RuntimeException(
                        'This transaction ID has already been used.'
                    );
                }

                Payment::create([
                    'user_id' => auth()->id(),
                    'appointment_id' => $appointment->id,
                    'payment_method' => strtolower($request->payment_method),
                    'transaction_id' => $transactionId,
                    'payment_reference' => $paymentReference,
                    'amount' => $appointment->amount,
                    'status' => 'paid',
                ]);

                $appointment->update([
                    'status' => 'confirmed',
                ]);

                return $appointment;
            });

            $successMessage = $appointment->type === 'doctor'
                ? 'Payment successful! Your doctor appointment has been confirmed.'
                : 'Payment successful! Your service appointment has been confirmed.';

            if ($appointment->type === 'doctor') {
                return redirect()
                    ->route('doctor.show', $appointment->doctor_id)
                    ->with('success', $successMessage);
            }

            return redirect()
                ->route('service.show', $appointment->service_id)
                ->with('success', $successMessage);
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Payment could not be processed. Please try again.');
        }
    }
}
