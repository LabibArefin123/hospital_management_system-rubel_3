<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Service;
use App\Models\DoctorSchedule;
use App\Models\ServiceSchedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Appointment List
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->hasRole('admin')) {
            $doctorAppointments = Appointment::with(['doctor', 'service', 'user'])
                ->where('type', 'doctor')
                ->latest()
                ->paginate(8, ['*'], 'doctor_page');
            $serviceAppointments = Appointment::with(['doctor', 'service', 'user'])
                ->where('type', 'service')
                ->latest()
                ->paginate(8, ['*'], 'service_page');
        } elseif ($user->hasRole('doctor')) {
            $doctor = Doctor::where('user_id', $user->id)->first();
            if (!$doctor) {
                abort(403, 'Doctor profile not found.');
            }
            $doctorAppointments = Appointment::with(['doctor', 'service', 'user'])
                ->where('type', 'doctor')
                ->where('doctor_id', $doctor->id)
                ->latest()
                ->paginate(8, ['*'], 'doctor_page');
            $serviceAppointments = null;
        } else {
            abort(403);
        }

        $formatAppointments = function ($appointments) {
            if (!$appointments) {
                return null;
            }
            $appointments->getCollection()->transform(function ($appointment) {
                $appointment->formatted_date = $appointment->appointment_date
                    ? Carbon::parse($appointment->appointment_date)->format('d M Y')
                    : 'N/A';
                $appointment->formatted_time = $appointment->appointment_time
                    ? Carbon::parse($appointment->appointment_time)->format('h:i A')
                    : 'N/A';
                $appointment->patient_image = ($appointment->user && $appointment->user->profile_picture)
                    ? asset($appointment->user->profile_picture)
                    : asset('uploads/images/default.jpg');
                $appointment->doctor_image = ($appointment->doctor && $appointment->doctor->image)
                    ? asset($appointment->doctor->image)
                    : asset('uploads/images/default.jpg');
                $appointment->service_image = ($appointment->service && $appointment->service->image)
                    ? asset($appointment->service->image)
                    : asset('uploads/images/default.jpg');
                $appointment->patient_age = $appointment->age ?? 'N/A';
                $appointment->patient_gender = $appointment->gender ?? 'N/A';
                $appointment->patient_phone = $appointment->phone ?? ($appointment->user->phone ?? 'N/A');
                $appointment->patient_email = $appointment->email ?? ($appointment->user->email ?? 'N/A');
                $appointment->doctor_name = $appointment->doctor->name ?? 'N/A';
                $appointment->doctor_speciality = $appointment->doctor->speciality ?? 'N/A';
                $appointment->service_title = $appointment->service->title ?? 'N/A';
                $appointment->amount_formatted = number_format($appointment->amount ?? 0, 2);
                $appointment->search_text = strtolower(
                    ($appointment->name ?? '') . ' ' .
                        ($appointment->phone ?? '') . ' ' .
                        ($appointment->doctor->name ?? '') . ' ' .
                        ($appointment->doctor->speciality ?? '') . ' ' .
                        ($appointment->service->title ?? '')
                );
                return $appointment;
            });
            return $appointments;
        };

        $doctorAppointments = $formatAppointments($doctorAppointments);
        $serviceAppointments = $formatAppointments($serviceAppointments);
        return view('backend.appointment_section.index', compact('doctorAppointments', 'serviceAppointments'));
    }


    /**
     * Create Appointment - Admin Only
     */
    public function create()
    {
        $user = auth()->user();

        abort_unless($user->hasAnyRole(['admin', 'user']), 403);

        $patients = collect();
        $guestPatients = collect();

        if ($user->hasRole('admin')) {
            $patients = User::whereHas('roles', function ($query) {
                $query->where('name', 'user');
            })
                ->orderBy('name')
                ->get();

            $guestPatients = Appointment::query()
                ->whereNull('user_id')
                ->where(function ($query) {
                    $query->whereNotNull('phone')
                        ->orWhereNotNull('email');
                })
                ->latest('id')
                ->get()
                ->filter(function ($guest) {
                    $phone = trim((string) $guest->phone);
                    $email = trim((string) $guest->email);

                    if ($phone === '' && $email === '') {
                        return false;
                    }

                    return !User::query()
                        ->where(function ($query) use ($phone, $email) {
                            if ($phone !== '') {
                                $query->orWhere('phone', $phone);
                            }

                            if ($email !== '') {
                                $query->orWhere('email', $email);
                            }
                        })
                        ->exists();
                })
                ->unique(function ($guest) {
                    return trim((string) $guest->phone)
                        ?: trim((string) $guest->email);
                })
                ->values();
        }

        $defaultPatientImage = asset('uploads/images/default.jpg');

        $doctors = Doctor::orderBy('name')->get();

        $services = Service::orderBy('title')->get();

        $doctorSchedules = DoctorSchedule::with('doctor')
            ->where('is_booked', false)
            ->whereDate('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        $serviceSchedules = ServiceSchedule::with('service')
            ->where('is_booked', false)
            ->whereDate('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        return view('backend.appointment_section.create', compact(
            'patients',
            'guestPatients',
            'defaultPatientImage',
            'doctors',
            'services',
            'doctorSchedules',
            'serviceSchedules'
        ));
    }


    /**
     * Store Appointment - Admin Only
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'type' => 'required|in:doctor,service',
            'doctor_id' => 'required_if:type,doctor|nullable|exists:doctors,id',
            'service_id' => 'required_if:type,service|nullable|exists:services,id',
            'schedule_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'phone' => 'required|string|max:50',
            'gender' => 'required|in:Male,Female',
            'email' => 'nullable|email|max:255',
        ]);

        // Make sure the selected account is a patient, not a doctor/admin.
        $patient = User::whereHas('roles', function ($query) {
            $query->where('name', 'user');
        })->findOrFail($validated['patient_id']);

        try {
            $appointment = DB::transaction(function () use ($validated, $patient) {

                $doctor = null;
                $service = null;
                $schedule = null;

                if ($validated['type'] === 'doctor') {

                    $doctor = Doctor::findOrFail($validated['doctor_id']);

                    $schedule = DoctorSchedule::where('id', $validated['schedule_id'])
                        ->where('doctor_id', $doctor->id)
                        ->where('is_booked', false)
                        ->whereDate('date', '>=', now()->toDateString())
                        ->lockForUpdate()
                        ->first();

                    if (!$schedule) {
                        throw ValidationException::withMessages([
                            'schedule_id' => 'The selected doctor schedule is unavailable. Please choose another slot.',
                        ]);
                    }

                    $amount = $doctor->consultation_fee;
                } else {

                    $service = Service::findOrFail($validated['service_id']);

                    $schedule = ServiceSchedule::where('id', $validated['schedule_id'])
                        ->where('service_id', $service->id)
                        ->where('is_booked', false)
                        ->whereDate('date', '>=', now()->toDateString())
                        ->lockForUpdate()
                        ->first();

                    if (!$schedule) {
                        throw ValidationException::withMessages([
                            'schedule_id' => 'The selected service schedule is unavailable. Please choose another slot.',
                        ]);
                    }

                    $amount = $service->price;
                }

                $appointment = Appointment::create([
                    'user_id' => $patient->id,
                    'type' => $validated['type'],
                    'doctor_id' => $doctor?->id,
                    'service_id' => $service?->id,

                    'name' => $validated['name'],
                    'age' => $validated['age'],
                    'phone' => $validated['phone'],
                    'gender' => $validated['gender'],
                    'email' => $validated['email'] ?? null,

                    'appointment_date' => $schedule->date,
                    'appointment_time' => $schedule->time,

                    // Admin-created appointments are recorded as cash payments.
                    'payment_method' => 'Cash',
                    'amount' => $amount,
                    'status' => 'pending',
                ]);

                $schedule->update([
                    'is_booked' => true,
                ]);

                return $appointment;
            });

            return redirect()
                ->route('appointments.show', $appointment->id)
                ->with('success', 'Appointment created successfully.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to create appointment. Please try again.');
        }
    }

    public function show($id)
    {
        $user = Auth::user();

        $appointment = Appointment::with([
            'doctor',
            'service',
            'user'
        ])->findOrFail($id);

        $payment = Payment::where(
            'appointment_id',
            $appointment->id
        )->first();

        $doctor = $appointment->doctor;
        $service = $appointment->service;

        $instructions = [];

        if ($service && !empty($service->instructions)) {
            $instructions = is_array($service->instructions)
                ? $service->instructions
                : [$service->instructions];
        }

        if ($user->hasRole('admin')) {
            return view(
                'backend.appointment_section.show',
                compact(
                    'appointment',
                    'payment',
                    'doctor',
                    'service',
                    'instructions'
                )
            );
        }

        if ($user->hasRole('doctor')) {
            $doctorUser = Doctor::where(
                'user_id',
                $user->id
            )->first();

            if (!$doctorUser) {
                abort(403, 'Doctor profile not found.');
            }

            if (
                $appointment->type !== 'doctor' ||
                $appointment->doctor_id !== $doctorUser->id
            ) {
                abort(
                    403,
                    'You are not authorized to view this appointment.'
                );
            }

            return view(
                'backend.appointment_section.show',
                compact(
                    'appointment',
                    'payment',
                    'doctor',
                    'service',
                    'instructions'
                )
            );
        }

        if ($user->hasRole('user')) {
            if ($appointment->user_id !== $user->id) {
                abort(
                    403,
                    'You are not authorized to view this appointment.'
                );
            }

            return view(
                'backend.appointment_section.show',
                compact(
                    'appointment',
                    'payment',
                    'doctor',
                    'service',
                    'instructions'
                )
            );
        }

        abort(403, 'Unauthorized access.');
    }

    /**
     * Show appointment edit page.
     * Only admin users can edit appointments.
     */



    public function edit($id)
    {
        $appointment = Appointment::with([
            'user',
            'doctor.user',
            'service',
        ])->findOrFail($id);

        $selectedPatient = old(
            'patient_id',
            $appointment->user_id
                ? 'user:' . $appointment->user_id
                : 'appointment:' . $appointment->id
        );

        $defaultPatientImage = asset('uploads/images/default.jpg');

        /*
    |--------------------------------------------------------------------------
    | Registered Patients
    |--------------------------------------------------------------------------
    */

        $patients = User::query()
            ->with('roles')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->each(function ($patient) {
                $patient->patient_sort_timestamp =
                    $patient->created_at?->timestamp ?? 0;
            });

        /*
    |--------------------------------------------------------------------------
    | Guest Patients
    |--------------------------------------------------------------------------
    */

        $guestPatients = Appointment::query()
            ->whereNull('user_id')
            ->where(function ($query) {
                $query->whereNotNull('phone')
                    ->orWhereNotNull('email');
            })
            ->get()
            ->filter(function ($guest) use ($appointment) {

                // Always retain the current guest appointment.
                if (
                    !$appointment->user_id &&
                    $guest->id === $appointment->id
                ) {
                    return true;
                }

                $phone = trim((string) $guest->phone);
                $email = trim((string) $guest->email);

                // Ignore records without usable contact information.
                if ($phone === '' && $email === '') {
                    return false;
                }

                return !User::query()
                    ->where(function ($query) use ($phone, $email) {
                        if ($phone !== '') {
                            $query->orWhere('phone', $phone);
                        }

                        if ($email !== '') {
                            $query->orWhere('email', $email);
                        }
                    })
                    ->exists();
            })
            ->each(function ($guest) {

                $date = $guest->appointment_date
                    ? \Carbon\Carbon::parse(
                        $guest->appointment_date
                    )->format('Y-m-d')
                    : null;

                $time = $guest->appointment_time
                    ? \Carbon\Carbon::parse(
                        $guest->appointment_time
                    )->format('H:i:s')
                    : '00:00:00';

                $guest->patient_sort_timestamp = $date
                    ? \Carbon\Carbon::parse("$date $time")->timestamp
                    : 0;
            })
            ->sortByDesc('patient_sort_timestamp')
            ->values();

        /*
    |--------------------------------------------------------------------------
    | Doctors and Services
    |--------------------------------------------------------------------------
    */

        $doctors = Doctor::query()
            ->with('user')
            ->orderBy('name')
            ->get();

        $services = Service::query()
            ->orderBy('title')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Doctor Schedules
    | Available future schedules + current appointment schedule
    |--------------------------------------------------------------------------
    */

        $doctorSchedules = DoctorSchedule::with('doctor')
            ->where(function ($query) use ($appointment) {

                $query->where(function ($available) {
                    $available->where('is_booked', false)
                        ->whereDate('date', '>=', now()->toDateString());
                });

                if ($appointment->type === 'doctor') {
                    $query->orWhere(function ($current) use ($appointment) {
                        $current->where(
                            'doctor_id',
                            $appointment->doctor_id
                        )
                            ->whereDate(
                                'date',
                                $appointment->appointment_date
                            )
                            ->whereTime(
                                'time',
                                $appointment->appointment_time
                            );
                    });
                }
            })
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Service Schedules
    | Available future schedules + current appointment schedule
    |--------------------------------------------------------------------------
    */

        $serviceSchedules = ServiceSchedule::with('service')
            ->where(function ($query) use ($appointment) {

                $query->where(function ($available) {
                    $available->where('is_booked', false)
                        ->whereDate('date', '>=', now()->toDateString());
                });

                if ($appointment->type === 'service') {
                    $query->orWhere(function ($current) use ($appointment) {
                        $current->where(
                            'service_id',
                            $appointment->service_id
                        )
                            ->whereDate(
                                'date',
                                $appointment->appointment_date
                            )
                            ->whereTime(
                                'time',
                                $appointment->appointment_time
                            );
                    });
                }
            })
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        return view(
            'backend.appointment_section.edit',
            compact(
                'appointment',
                'patients',
                'guestPatients',
                'doctors',
                'services',
                'doctorSchedules',
                'serviceSchedules',
                'selectedPatient',
                'defaultPatientImage'
            )
        );
    }


    /**
     * Update an existing appointment.
     * Schedule changes are handled transactionally.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'patient_id' => [
                'required',
                'string',
                'regex:/^(user|appointment):\d+$/',
            ],

            'type' => 'required|in:doctor,service',

            'doctor_id' => [
                'nullable',
                'required_if:type,doctor',
                'exists:doctors,id',
            ],

            'service_id' => [
                'nullable',
                'required_if:type,service',
                'exists:services,id',
            ],

            'schedule_id' => 'required|integer',

            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'phone' => 'required|string|max:50',
            'gender' => 'required|in:Male,Female',
            'email' => 'nullable|email|max:255',
        ]);

        /* Validate Patient Selection */
        $patientSelection = $validated['patient_id'];
        $patientId = null;
        $patientName = null;
        $patientEmail = null;
        $patientPhone = null;

        if (preg_match('/^user:(\d+)$/', $patientSelection, $matches)) {

            // Registered user account.
            $patient = User::find($matches[1]);

            if (!$patient) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'patient_id' => 'The selected patient account does not exist.',
                    ]);
            }

            $patientId = $patient->id;
            $patientName = $patient->name;
            $patientEmail = $patient->email;
            $patientPhone = $patient->phone;
        } elseif (preg_match('/^appointment:(\d+)$/', $patientSelection, $matches)) {

            // Guest patient from an appointment without a user account.
            $guestPatient = Appointment::query()
                ->whereNull('user_id')
                ->find($matches[1]);

            if (!$guestPatient) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'patient_id' => 'The selected guest patient does not exist.',
                    ]);
            }

            $patientId = null;
            $patientName = $guestPatient->name;
            $patientEmail = $guestPatient->email;
            $patientPhone = $guestPatient->phone;
        } else {
            return back()
                ->withInput()
                ->withErrors([
                    'patient_id' => 'Please select a valid patient.',
                ]);
        }

        /*Update Appointment   */
        try {
            DB::transaction(function () use (
                $validated,
                $id,
                $patientId,
                $patientName,
                $patientEmail,
                $patientPhone
            ) {
                $appointment = Appointment::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                /* Old Schedule Information  */
                $oldType = $appointment->type;

                $oldProviderId = $oldType === 'doctor'
                    ? $appointment->doctor_id
                    : $appointment->service_id;

                $oldDate = $appointment->appointment_date;
                $oldTime = $appointment->appointment_time;

                $oldSchedule = null;

                if ($oldType === 'doctor') {

                    $oldSchedule = DoctorSchedule::where('doctor_id', $oldProviderId)
                        ->whereDate('date', $oldDate)
                        ->whereTime('time', $oldTime)
                        ->lockForUpdate()
                        ->first();
                } else {

                    $oldSchedule = ServiceSchedule::where('service_id', $oldProviderId)
                        ->whereDate('date', $oldDate)
                        ->whereTime('time', $oldTime)
                        ->lockForUpdate()
                        ->first();
                }

                /*Find New Provider and Schedule */
                $doctor = null;
                $service = null;
                $newSchedule = null;
                $amount = 0;

                if ($validated['type'] === 'doctor') {

                    $doctor = Doctor::findOrFail($validated['doctor_id']);

                    $newSchedule = DoctorSchedule::whereKey(
                        $validated['schedule_id']
                    )
                        ->where('doctor_id', $doctor->id)
                        ->where(function ($query) use ($oldSchedule, $oldType) {
                            $query->where('is_booked', false);
                            if ($oldType === 'doctor' && $oldSchedule) {
                                $query->orWhere('id', $oldSchedule->id);
                            }
                        })
                        ->lockForUpdate()
                        ->first();

                    $amount = $doctor->consultation_fee;
                } else {

                    $service = Service::findOrFail($validated['service_id']);

                    $newSchedule = ServiceSchedule::whereKey(
                        $validated['schedule_id']
                    )
                        ->where('service_id', $service->id)
                        ->where(function ($query) use ($oldSchedule, $oldType) {

                            $query->where('is_booked', false);

                            if ($oldType === 'service' && $oldSchedule) {
                                $query->orWhere('id', $oldSchedule->id);
                            }
                        })
                        ->lockForUpdate()
                        ->first();

                    $amount = $service->price;
                }

                /* Check Schedule Availability*/
                if (!$newSchedule) {
                    throw ValidationException::withMessages([
                        'schedule_id' => 'This appointment slot is no longer available. Please select another slot.',
                    ]);
                }

                /*Update Schedule Booking Status */
                $sameSchedule = $oldSchedule
                    && $oldType === $validated['type']
                    && (int) $oldSchedule->id === (int) $newSchedule->id;

                if (!$sameSchedule) {

                    // Release previous schedule.
                    if ($oldSchedule) {
                        $oldSchedule->update([
                            'is_booked' => false,
                        ]);
                    }

                    // Book new schedule.
                    $newSchedule->update([
                        'is_booked' => true,
                    ]);
                }

                /*Update Appointment Information */
                $appointment->update([
                    // Registered user ID or null for guest patient.
                    'user_id' => $patientId,

                    'type' => $validated['type'],

                    'doctor_id' => $doctor?->id,
                    'service_id' => $service?->id,

                    // Selected patient information.
                    'name' => $patientName,
                    'email' => $patientEmail,
                    'phone' => $patientPhone,

                    // Additional appointment information.
                    'age' => $validated['age'],
                    'gender' => $validated['gender'],

                    // New schedule.
                    'appointment_date' => $newSchedule->date,
                    'appointment_time' => $newSchedule->time,

                    // Updated provider amount.
                    'amount' => $amount,
                ]);
            });

            return redirect()
                ->route('appointments.index')
                ->with('success', 'Appointment updated successfully.');
        } catch (ValidationException $e) {

            throw $e;
        } catch (\Throwable $e) {

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Unable to update appointment. Please try again.');
        }
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);

        $appointment->delete();

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment Deleted Successfully');
    }

    /**
     * Cancel Appointment
     */
    public function appointment_cancel($id)
    {
        $appointment = Appointment::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrFail();

        $appointment->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->back()
            ->with('success', 'Appointment cancelled successfully.');
    }

    public function appointment_change(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        /* ROLE CHECK */
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('doctor')) {
            abort(403);
        }

        /* DOCTOR SECURITY */
        if (auth()->user()->hasRole('doctor')) {
            $doctorProfile = Doctor::where('user_id', auth()->id())->first();

            if (!$doctorProfile) {
                abort(403);
            }

            if ($appointment->doctor_id != $doctorProfile->id) {
                abort(403);
            }
        }

        /* VALIDATION */
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        /* UPDATE */
        $appointment->status = $request->status;
        $appointment->save();
        return back()->with('success', 'Appointment status updated successfully.');
    }
}
