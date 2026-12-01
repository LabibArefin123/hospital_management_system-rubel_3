<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /*  INDEX PAGE*/


    public function index(Request $request)
    {
        $payments = Payment::with([
            'user',
            'appointment',
            'appointment.doctor',
            'appointment.service',
        ])
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->payment_method, function ($query, $method) {
                $query->where('payment_method', $method);
            })
            ->when($request->type, function ($query, $type) {
                $query->whereHas('appointment', function ($query) use ($type) {
                    $query->where('type', $type);
                });
            })
            ->when($request->date, function ($query, $date) {
                $query->whereDate('created_at', $date);
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        foreach ($payments as $payment) {

            $appointment = $payment->appointment;

            $type = strtolower($appointment?->type ?? '');
            $method = strtolower($payment->payment_method ?? '');
            $status = strtolower($payment->status ?? '');

            $doctor = $appointment?->doctor;
            $service = $appointment?->service;
            $user = $payment->user;

            // ==========================================
            // PATIENT INFORMATION
            // ==========================================

            $payment->patient_name = $appointment?->name ?? 'Guest User';
            $payment->patient_phone = $appointment?->phone ?? null;

            $payment->appointment_number = $appointment
                ? '#' . $appointment->id
                : 'N/A';

            $payment->patient_image_url =
                $user && !empty($user->profile_picture)
                ? asset($user->profile_picture)
                : asset('uploads/images/default.jpg');

            // ==========================================
            // USER MODAL DATA
            // ==========================================

            $payment->user_modal_data = [];

            if ($user) {
                $payment->user_modal_data = [
                    'name' => $user->name ?? '',
                    'email' => $user->email ?? '',
                    'username' => $user->username ?? '',
                    'phone' => $user->phone ?? '',
                    'phone_2' => $user->phone_2 ?? '',

                    'image' => $user->profile_picture
                        ? asset($user->profile_picture)
                        : asset('uploads/images/default.jpg'),
                ];
            }

            // ==========================================
            // NON-USER / GUEST PATIENT MODAL DATA
            // ==========================================

            $payment->non_user_modal_data = [];

            if (!$user && $appointment) {

                $payment->non_user_modal_data = [
                    'name' => $appointment->name ?? 'Guest Patient',
                    'phone' => $appointment->phone ?? '',
                    'appointment' => '#' . $appointment->id,
                    'image' => asset('uploads/images/default.jpg'),
                ];
            }

            // ==========================================
            // PROVIDER INFORMATION
            // ==========================================

            $payment->provider_name = match ($type) {
                'doctor' => $doctor?->name ?? 'N/A',
                'service' => $service?->title ?? 'N/A',
                default => 'N/A',
            };

            $payment->provider_type = match ($type) {
                'doctor' => 'Doctor',
                'service' => 'Service',
                default => 'N/A',
            };

            $payment->provider_image = match ($type) {
                'doctor' => $doctor?->image ?? null,
                'service' => $service?->image ?? null,
                default => null,
            };

            $payment->provider_image_url = $payment->provider_image
                ? asset($payment->provider_image)
                : asset('images/default-avatar.png');

            // ==========================================
            // PROVIDER MODAL DATA
            // ==========================================

            $payment->provider_modal_data = [];

            if ($type === 'doctor' && $doctor) {

                $payment->provider_modal_data = [
                    'name' => $doctor->name ?? '',
                    'email' => $doctor->user->email ?? '',
                    'speciality' => $doctor->speciality ?? '',
                    'image' => $payment->provider_image_url,

                    'experience' => $doctor->experience_years ?? 0,
                    'patients' => $doctor->total_patients ?? 0,
                    'success_rate' => $doctor->success_rate ?? 0,
                    'fee' => $doctor->consultation_fee ?? 0,

                    'qualification' => $doctor->qualification ?? '',
                    'location' => $doctor->location ?? '',
                    'availability' => $doctor->availability ?? '',
                    'about' => $doctor->about ?? '',
                ];
            } elseif ($type === 'service' && $service) {

                $payment->provider_modal_data = [
                    'title' => $service->title ?? '',
                    'price' => number_format(
                        (float) ($service->price ?? 0),
                        2,
                        '.',
                        ''
                    ),
                    'image' => $payment->provider_image_url,

                    'description' => $service->description ?? '',

                    'instructions' => json_encode(
                        $service->instructions ?? [],
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                    ),
                ];
            }

            // ==========================================
            // TRANSACTION INFORMATION
            // ==========================================

            $payment->transaction_display = $payment->transaction_id ?? 'N/A';
            $payment->reference_display = $payment->payment_reference ?? 'N/A';

            $payment->formatted_amount = number_format(
                (float) $payment->amount,
                2
            );

            // ==========================================
            // PAYMENT METHOD
            // ==========================================

            $payment->method_label = match ($method) {
                'bkash' => 'bKash',
                'nagad' => 'Nagad',
                'rocket' => 'Rocket',
                default => ucfirst($payment->payment_method ?? 'N/A'),
            };

            $payment->method_badge = match ($method) {
                'bkash' => 'primary',
                'nagad' => 'warning',
                'rocket' => 'info',
                default => 'secondary',
            };

            // ==========================================
            // PAYMENT STATUS
            // ==========================================

            $payment->status_label = match ($status) {
                'paid' => 'Paid',
                'failed' => 'Failed',
                default => 'Pending',
            };

            $payment->status_badge = match ($status) {
                'paid' => 'success',
                'failed' => 'danger',
                default => 'warning',
            };

            // ==========================================
            // DATE AND TIME
            // ==========================================

            $payment->formatted_date = $payment->created_at?->format('d M Y') ?? 'N/A';
            $payment->formatted_time = $payment->created_at?->format('h:i A') ?? 'N/A';
        }

        return view('backend.payment.index', compact('payments'));
    }


    /* =========================================================
        SHOW PAGE
    ========================================================= */
    public function show($id)
    {
        $payment = Payment::with([
            'user',
            'appointment.doctor',
            'appointment.service',
        ])->findOrFail($id);

        $appointment = $payment->appointment;
        $method = strtolower($payment->payment_method ?? '');
        $type = strtolower($appointment->type ?? '');
        $appointmentStatus = strtolower($appointment->status ?? '');
        $paymentStatus = strtolower($payment->status ?? '');

        $appointment->type_label = ucfirst($appointment->type ?? 'N/A');
        $appointment->provider_name = match ($type) {
            'doctor' => $appointment->doctor->name ?? 'N/A',
            'service' => $appointment->service->title ?? 'N/A',
            default => 'N/A',
        };

        $appointment->formatted_date = $appointment->appointment_date
            ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')
            : 'N/A';

        $appointment->formatted_time = $appointment->appointment_time
            ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
            : 'N/A';

        $appointment->status_label = match ($appointmentStatus) {
            'confirmed' => 'Confirmed',
            'pending' => 'Pending',
            default => ucfirst($appointment->status ?? 'N/A'),
        };

        $appointment->status_badge = match ($appointmentStatus) {
            'confirmed' => 'success',
            'pending' => 'warning',
            default => 'secondary',
        };

        $payment->formatted_amount = number_format($payment->amount, 2);
        $payment->formatted_created_at = $payment->created_at?->format('d M Y, h:i A');

        $payment->method_label = match ($method) {
            'bkash' => 'bKash',
            'nagad' => 'Nagad',
            'rocket' => 'Rocket',
            default => ucfirst($payment->payment_method ?? 'N/A'),
        };

        $payment->method_badge = match ($method) {
            'bkash' => 'primary',
            'nagad' => 'warning',
            'rocket' => 'info',
            default => 'secondary',
        };

        $payment->status_label = match ($paymentStatus) {
            'paid' => 'Paid',
            'failed' => 'Failed',
            default => 'Pending',
        };

        $payment->status_badge = match ($paymentStatus) {
            'paid' => 'success',
            'failed' => 'danger',
            default => 'warning',
        };

        return view('backend.payment.show', compact('payment'));
    }

    /* =========================================================
        DELETE
    ========================================================= */
    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);

        $payment->delete();

        return back()->with('success', 'Payment deleted successfully!');
    }
}
