<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Service;
use App\Models\ServiceSchedule;

class FrontendAppointmentController extends Controller
{
    public function appointment()
    {
        $user = auth()->user();
        $doctorAppointments = Appointment::with('doctor')->whereNotNull('doctor_id');
        $serviceAppointments = Appointment::with('service')->whereNotNull('service_id');

        if ($user && $user->hasRole('doctor')) {
            $doctor = $user->doctor;

            if ($doctor) {
                $doctorAppointments->where('doctor_id', $doctor->id);
            } else {
                $doctorAppointments->whereRaw('1 = 0');
            }

            $serviceAppointments->whereRaw('1 = 0');
        } elseif ($user && $user->hasRole('user')) {
            $doctorAppointments->where('user_id', $user->id);
            $serviceAppointments->where('user_id', $user->id);
        }

        $doctorAppointments = $doctorAppointments->latest()->get();
        $serviceAppointments = $serviceAppointments->latest()->get();

        $doctors = Doctor::orderBy('name')->get();
        $services = Service::orderBy('title')->get();

        return view(
            'frontend.appointment_page.appointment',
            compact(
                'doctorAppointments',
                'serviceAppointments',
                'doctors',
                'services'
            )
        );
    }

    public function doctor_appointment_filter(Request $request)
    {
        $user = auth()->user();
        $query = Appointment::with('doctor')->whereNotNull('doctor_id');

        if ($user && $user->hasRole('doctor')) {
            $doctor = $user->doctor;

            if ($doctor) {
                $query->where('doctor_id', $doctor->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user && $user->hasRole('user')) {
            $query->where('user_id', $user->id);
        } elseif ($user && !$user->hasRole('admin')) {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('doctor_id') && $user && $user->hasRole('admin')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('appointment_date')) {
            $query->whereDate(
                'appointment_date',
                $request->appointment_date
            );
        }

        $doctorAppointments = $query->latest()->get();

        return response()->json([
            'html' => view(
                'frontend.appointment_page.partials.doctor_appointment_cards',
                compact('doctorAppointments')
            )->render(),
            'count' => $doctorAppointments->count(),
        ]);
    }

    public function service_appointment_filter(Request $request)
    {
        $user = auth()->user();
        $query = Appointment::with('service')->whereNotNull('service_id');

        if ($user && $user->hasRole('admin')) {
            if ($request->filled('service_id')) {
                $query->where('service_id', $request->service_id);
            }
        } elseif ($user && $user->hasRole('user')) {
            $query->where('user_id', $user->id);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('appointment_date')) {
            $query->whereDate(
                'appointment_date',
                $request->appointment_date
            );
        }

        $serviceAppointments = $query->latest()->get();

        return response()->json([
            'html' => view(
                'frontend.appointment_page.partials.service_appointment_cards',
                compact('serviceAppointments')
            )->render(),
            'count' => $serviceAppointments->count(),
        ]);
    }

    public function appointment_store(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->hasAnyRole(['admin', 'doctor'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'error' => 'Admin and doctor users are not allowed to book appointments.',
                    ]);
            }
        }

        $request->validate([
            'type' => 'required|in:doctor,service',
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'phone' => 'required|string|max:50',
            'gender' => 'required|in:Male,Female',
            'payment_method' => 'required|in:Online,Cash',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',

            'email' => $request->payment_method === 'Online'
                ? 'required|email'
                : 'nullable|email',

            'doctor_id' => $request->type === 'doctor'
                ? 'required|exists:doctors,id'
                : 'nullable',

            'service_id' => $request->type === 'service'
                ? 'required|exists:services,id'
                : 'nullable',

        ], [
            'email.required' => 'Email is required for online payment.',
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'Invalid payment method selected.',
            'doctor_id.required' => 'Doctor is required.',
            'doctor_id.exists' => 'Selected doctor was not found.',
            'service_id.required' => 'Service is required.',
            'service_id.exists' => 'Selected service was not found.',
        ]);

        try {
            $appointment = DB::transaction(function () use ($request) {

                $doctor = null;
                $service = null;

                if ($request->type === 'doctor') {
                    $doctor = Doctor::findOrFail($request->doctor_id);
                    $schedule = DoctorSchedule::where('doctor_id', $doctor->id)
                        ->whereDate('date', $request->appointment_date)
                        ->whereTime('time', $request->appointment_time)
                        ->where('is_booked', false)
                        ->lockForUpdate()
                        ->first();
                } else {
                    $service = Service::findOrFail($request->service_id);
                    $schedule = ServiceSchedule::where('service_id', $service->id)
                        ->whereDate('date', $request->appointment_date)
                        ->whereTime('time', $request->appointment_time)
                        ->where('is_booked', false)
                        ->lockForUpdate()
                        ->first();
                }

                if (!$schedule) {
                    throw new \RuntimeException(
                        'This appointment time slot is not available or has already been booked.'
                    );
                }

                $appointment = Appointment::create([
                    'user_id' => Auth::id(),
                    'type' => $request->type,
                    'doctor_id' => $doctor?->id,
                    'service_id' => $service?->id,
                    'name' => $request->name,
                    'age' => $request->age,
                    'phone' => $request->phone,
                    'gender' => $request->gender,
                    'email' => $request->email,
                    'appointment_date' => $request->appointment_date,
                    'appointment_time' => $request->appointment_time,
                    'payment_method' => $request->payment_method,
                    'amount' => $doctor
                        ? $doctor->consultation_fee
                        : $service->price,
                    'status' => 'pending',
                ]);

                $schedule->update(['is_booked' => true]);

                return $appointment;
            });

            if ($request->payment_method === 'Online') {
                return redirect()->route('payment.page', [
                    'id' => $appointment->id,
                ]);
            }

            if ($appointment->type === 'doctor') {
                return redirect()
                    ->route('doctor.show', $appointment->doctor_id)
                    ->with('success', 'Doctor appointment booked successfully.');
            }

            return redirect()
                ->route('service.show', $appointment->service_id)
                ->with('success', 'Service appointment booked successfully.');
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'appointment_time' => $e->getMessage(),
                ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'Unable to create appointment. Please try again.',
                ]);
        }
    }
}
