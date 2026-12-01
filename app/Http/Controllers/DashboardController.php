<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Payment;
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->hasRole('doctor')) {
            return redirect()->route('dashboard.doctor');
        }

        if ($user->hasRole('user')) {
            return redirect()->route('dashboard.user');
        }

        abort(403, 'Unauthorized dashboard access.');
    }

    public function admin_dashboard()
    {
        $user = Auth::user();

        // ==========================================
        // TOTAL APPOINTMENTS
        // ==========================================

        $totalAppointments = Appointment::count();

        // ==========================================
        // TOTAL EARNINGS
        // ==========================================

        $totalEarnings = Appointment::where('status', 'confirmed')
            ->sum('amount');

        // ==========================================
        // CONFIRMED APPOINTMENTS
        // ==========================================

        $completedAppointments = Appointment::where('status', 'confirmed')
            ->count();

        // ==========================================
        // PENDING APPOINTMENTS
        // ==========================================

        $pendingAppointments = Appointment::where('status', 'pending')
            ->count();

        // ==========================================
        // CANCELLED APPOINTMENTS
        // ==========================================

        $cancelledAppointments = Appointment::where('status', 'cancelled')
            ->count();

        // ==========================================
        // LATEST APPOINTMENTS
        // ==========================================

        $latestAppointments = Appointment::with([
            'user',
            'doctor',
            'service'
        ])
            ->latest()
            ->get();

        // ==========================================
        // PATIENT AND PROVIDER INFORMATION
        // ==========================================

        foreach ($latestAppointments as $appointment) {

            // ==========================================
            // PATIENT INFORMATION
            // ==========================================

            $appointment->patient_name = $appointment->user
                ? $appointment->user->name
                : ($appointment->name ?? 'Guest Patient');

            $appointment->patient_phone = $appointment->user
                ? ($appointment->user->phone ?? '')
                : ($appointment->phone ?? '');

            // ==========================================
            // PATIENT IMAGE
            // ==========================================

            $appointment->patient_image_url = $appointment->user
                && !empty($appointment->user->profile_picture)
                ? asset($appointment->user->profile_picture)
                : asset('uploads/images/default.jpg');

            // ==========================================
            // REGISTERED USER MODAL DATA
            // ==========================================

            $appointment->user_modal_data = [];

            if ($appointment->user) {

                $patient = $appointment->user;

                $appointment->user_modal_data = [
                    'name' => $patient->name ?? '',
                    'email' => $patient->email ?? '',
                    'username' => $patient->username ?? '',
                    'phone' => $patient->phone ?? '',
                    'phone_2' => $patient->phone_2 ?? '',

                    'image' => !empty($patient->profile_picture)
                        ? asset($patient->profile_picture)
                        : asset('uploads/images/default.jpg'),
                ];
            }

            // ==========================================
            // GUEST PATIENT MODAL DATA
            // ==========================================

            $appointment->non_user_modal_data = [];

            if (!$appointment->user) {

                $appointment->non_user_modal_data = [
                    'name' => $appointment->name ?? 'Guest Patient',
                    'phone' => $appointment->phone ?? '',
                    'appointment' => '#' . $appointment->id,
                    'image' => asset('uploads/images/default.jpg'),
                ];
            }

            // ==========================================
            // DEFAULT PROVIDER INFORMATION
            // ==========================================

            $appointment->provider_name = 'N/A';

            $appointment->provider_type = ucfirst(
                $appointment->type ?? 'Provider'
            );

            $appointment->provider_image_url = asset(
                'uploads/images/default.jpg'
            );

            $appointment->provider_modal_data = [];

            // ==========================================
            // DOCTOR PROVIDER INFORMATION
            // ==========================================

            if ($appointment->type === 'doctor' && $appointment->doctor) {

                $doctor = $appointment->doctor;

                $appointment->provider_name = $doctor->name ?? 'N/A';

                $appointment->provider_type = 'Doctor';

                $appointment->provider_image_url = !empty($doctor->image)
                    ? asset($doctor->image)
                    : asset('uploads/images/default.jpg');

                $appointment->provider_modal_data = [
                    'name' => $doctor->name ?? '',
                    'email' => $doctor->email ?? '',
                    'speciality' => $doctor->speciality ?? '',

                    'image' => $appointment->provider_image_url,

                    'experience' => $doctor->experience ?? 0,
                    'patients' => $doctor->patients ?? 0,
                    'success_rate' => $doctor->success_rate ?? 0,
                    'fee' => $doctor->fee ?? 0,

                    'qualification' => $doctor->qualification ?? '',
                    'location' => $doctor->location ?? '',
                    'availability' => $doctor->availability ?? '',
                    'about' => $doctor->about ?? '',
                ];
            }

            // ==========================================
            // SERVICE PROVIDER INFORMATION
            // ==========================================

            elseif ($appointment->type === 'service' && $appointment->service) {

                $service = $appointment->service;

                $appointment->provider_name = $service->title ?? 'N/A';

                $appointment->provider_type = 'Service';

                $appointment->provider_image_url = !empty($service->image)
                    ? asset($service->image)
                    : asset('uploads/images/default.jpg');

                $appointment->provider_modal_data = [
                    'title' => $service->title ?? '',

                    'price' => number_format(
                        (float) ($service->price ?? 0),
                        2,
                        '.',
                        ''
                    ),

                    'image' => $appointment->provider_image_url,

                    'description' => $service->description ?? '',

                    'instructions' => is_array($service->instructions)
                        ? json_encode(
                            $service->instructions,
                            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                        )
                        : ($service->instructions ?? ''),
                ];
            }
        }

        // ==========================================
        // DOCTOR APPOINTMENTS
        // ==========================================

        $doctorAppointments = Appointment::with([
            'doctor'
        ])
            ->whereNotNull('doctor_id')
            ->latest()
            ->paginate(8, ['*'], 'doctor_page');

        // ==========================================
        // SERVICE APPOINTMENTS
        // ==========================================

        $serviceAppointments = Appointment::with([
            'service'
        ])
            ->whereNotNull('service_id')
            ->whereNull('doctor_id')
            ->latest()
            ->paginate(8, ['*'], 'service_page');

        // ==========================================
        // PATIENT AND PROVIDER INFORMATION
        // ==========================================

        foreach ($latestAppointments as $appointment) {

            // ==========================================
            // PATIENT INFORMATION
            // ==========================================

            $appointment->patient_name = $appointment->user
                ? $appointment->user->name
                : ($appointment->name ?? 'Guest Patient');

            $appointment->patient_phone = $appointment->user
                ? ($appointment->user->phone ?? '')
                : ($appointment->phone ?? '');

            // ==========================================
            // PATIENT IMAGE
            // ==========================================

            $appointment->patient_image_url = $appointment->user
                && !empty($appointment->user->profile_picture)
                ? asset($appointment->user->profile_picture)
                : asset('uploads/images/default.jpg');

            // ==========================================
            // REGISTERED USER MODAL DATA
            // ==========================================

            $appointment->user_modal_data = [];

            if ($appointment->user) {

                $patient = $appointment->user;

                $appointment->user_modal_data = [
                    'name' => $patient->name ?? '',
                    'email' => $patient->email ?? '',
                    'username' => $patient->username ?? '',
                    'phone' => $patient->phone ?? '',
                    'phone_2' => $patient->phone_2 ?? '',

                    'image' => !empty($patient->profile_picture)
                        ? asset($patient->profile_picture)
                        : asset('uploads/images/default.jpg'),
                ];
            }

            // ==========================================
            // GUEST PATIENT MODAL DATA
            // ==========================================

            $appointment->non_user_modal_data = [];

            if (!$appointment->user) {

                $appointment->non_user_modal_data = [
                    'name' => $appointment->name ?? 'Guest Patient',
                    'phone' => $appointment->phone ?? '',
                    'appointment' => '#' . $appointment->id,
                    'image' => asset('uploads/images/default.jpg'),
                ];
            }

            // ==========================================
            // DEFAULT PROVIDER INFORMATION
            // ==========================================

            $appointment->provider_name = 'N/A';

            $appointment->provider_type = ucfirst(
                $appointment->type ?? 'Provider'
            );

            $appointment->provider_image_url = asset(
                'uploads/images/default.jpg'
            );

            $appointment->provider_modal_data = [];

            // ==========================================
            // DOCTOR PROVIDER INFORMATION
            // ==========================================

            if ($appointment->type === 'doctor' && $appointment->doctor) {

                $doctor = $appointment->doctor;

                $appointment->provider_name = $doctor->name ?? 'N/A';

                $appointment->provider_type = 'Doctor';

                $appointment->provider_image_url = !empty($doctor->image)
                    ? asset($doctor->image)
                    : asset('uploads/images/default.jpg');

                $appointment->provider_modal_data = [
                    'name' => $doctor->name ?? '',
                    'email' => $doctor->email ?? '',
                    'speciality' => $doctor->speciality ?? '',

                    'image' => $appointment->provider_image_url,

                    'experience' => $doctor->experience ?? 0,
                    'patients' => $doctor->patients ?? 0,
                    'success_rate' => $doctor->success_rate ?? 0,
                    'fee' => $doctor->fee ?? 0,

                    'qualification' => $doctor->qualification ?? '',
                    'location' => $doctor->location ?? '',
                    'availability' => $doctor->availability ?? '',
                    'about' => $doctor->about ?? '',
                ];
            }

            // ==========================================
            // SERVICE PROVIDER INFORMATION
            // ==========================================

            elseif ($appointment->type === 'service' && $appointment->service) {

                $service = $appointment->service;

                $appointment->provider_name = $service->title ?? 'N/A';

                $appointment->provider_type = 'Service';

                $appointment->provider_image_url = !empty($service->image)
                    ? asset($service->image)
                    : asset('uploads/images/default.jpg');

                $appointment->provider_modal_data = [
                    'title' => $service->title ?? '',

                    'price' => number_format(
                        (float) ($service->price ?? 0),
                        2,
                        '.',
                        ''
                    ),

                    'image' => $appointment->provider_image_url,

                    'description' => $service->description ?? '',

                    'instructions' => is_array($service->instructions)
                        ? json_encode(
                            $service->instructions,
                            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                        )
                        : ($service->instructions ?? ''),
                ];
            }
        }
        // ==========================================
        // DASHBOARD VIEW
        // ==========================================

        return view('backend.dashboard_menu.dashboard_admin', compact(
            'user',
            'totalAppointments',
            'totalEarnings',
            'completedAppointments',
            'cancelledAppointments',
            'pendingAppointments',
            'latestAppointments',
            'doctorAppointments',
            'serviceAppointments'
        ));
    }


    public function doctor_dashboard()
    {
        $user = Auth::user();

        /* FIND DOCTOR USING LOGGED-IN USER ID */
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (!$doctor) {
            abort(403, 'Doctor profile not found.');
        }

        $doctorId = $doctor->id;

        /* ==========================================
       APPOINTMENT STATISTICS
    ========================================== */

        $totalAppointments = Appointment::where('doctor_id', $doctorId)
            ->count();

        $totalEarnings = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'confirmed')
            ->sum('amount');

        $completedAppointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'confirmed')
            ->count();

        $pendingAppointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->count();

        $cancelledAppointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'cancelled')
            ->count();


        /* ==========================================
       LATEST APPOINTMENTS
       Include patient and doctor relationships
    ========================================== */

        $latestAppointments = Appointment::with([
            'user',
            'doctor',
        ])
            ->where('doctor_id', $doctorId)
            ->latest()
            ->get();


        /* ==========================================
       PREPARE PATIENT AND DOCTOR MODAL DATA
    ========================================== */

        $latestAppointments->each(function ($appointment) use ($doctor) {

            /* ------------------------------------------
           PATIENT INFORMATION
        ------------------------------------------ */

            $patient = $appointment->user;

            $appointment->patient_name = $patient->name
                ?? $appointment->name
                ?? 'Guest Patient';

            $appointment->patient_phone = $patient->phone
                ?? $appointment->phone
                ?? '';

            $appointment->patient_image_url = $patient
                && !empty($patient->profile_picture)
                ? asset($patient->profile_picture)
                : asset('uploads/images/default.jpg');


            /* REGISTERED PATIENT MODAL DATA */

            $appointment->user_modal_data = [];

            if ($patient) {
                $appointment->user_modal_data = [
                    'name' => $patient->name ?? '',
                    'email' => $patient->email ?? '',
                    'username' => $patient->username ?? '',
                    'phone' => $patient->phone ?? '',
                    'phone_2' => $patient->phone_2 ?? '',
                    'image' => $appointment->patient_image_url,
                ];
            }


            /* GUEST PATIENT MODAL DATA */

            $appointment->non_user_modal_data = [];

            if (!$patient) {
                $appointment->non_user_modal_data = [
                    'name' => $appointment->name ?? 'Guest Patient',
                    'phone' => $appointment->phone ?? '',
                    'appointment' => '#' . $appointment->id,
                    'image' => asset('uploads/images/default.jpg'),
                ];
            }


            /* ------------------------------------------
           DOCTOR / PROVIDER INFORMATION
        ------------------------------------------ */

            $appointmentDoctor = $appointment->doctor ?? $doctor;

            $appointment->provider_name = $appointmentDoctor->name
                ?? 'N/A';

            $appointment->provider_type = 'Doctor';

            $appointment->provider_image_url = !empty($appointmentDoctor->image)
                ? asset($appointmentDoctor->image)
                : asset('uploads/images/default.jpg');


            /* DOCTOR MODAL DATA */

            $appointment->provider_modal_data = [
                'name' => $appointmentDoctor->name ?? '',
                'email' => $appointmentDoctor->email ?? '',
                'speciality' => $appointmentDoctor->speciality ?? '',
                'image' => $appointment->provider_image_url,
                'experience' => $appointmentDoctor->experience ?? 0,
                'patients' => $appointmentDoctor->patients ?? 0,
                'success_rate' => $appointmentDoctor->success_rate ?? 0,
                'fee' => $appointmentDoctor->fee ?? 0,
                'qualification' => $appointmentDoctor->qualification ?? '',
                'location' => $appointmentDoctor->location ?? '',
                'availability' => $appointmentDoctor->availability ?? '',
                'about' => $appointmentDoctor->about ?? '',
            ];
        });


        /* ==========================================
       ALL APPOINTMENTS
       Reuse the prepared collection
    ========================================== */

        $appointments = $latestAppointments;


        /* ==========================================
       PAGINATED DOCTOR APPOINTMENTS
    ========================================== */

        $doctorAppointments = Appointment::with([
            'user',
            'doctor',
        ])
            ->where('doctor_id', $doctorId)
            ->latest()
            ->paginate(8, ['*'], 'doctor_page');


        /* ==========================================
       RETURN DOCTOR DASHBOARD
    ========================================== */

        return view('backend.dashboard_menu.dashboard_doctor', compact(
            'doctor',
            'totalAppointments',
            'totalEarnings',
            'completedAppointments',
            'pendingAppointments',
            'cancelledAppointments',
            'latestAppointments',
            'appointments',
            'doctorAppointments'
        ));
    }


    public function user_dashboard()
    {
        $user = Auth::user();

        /* ==========================================
       APPOINTMENT COUNTS
    ========================================== */

        $userAppointments = Appointment::where('user_id', $user->id);

        $totalAppointments = (clone $userAppointments)->count();

        $confirmedAppointments = (clone $userAppointments)
            ->where('status', 'confirmed')
            ->count();

        $pendingAppointments = (clone $userAppointments)
            ->where('status', 'pending')
            ->count();

        $cancelledAppointments = (clone $userAppointments)
            ->where('status', 'cancelled')
            ->count();


        /* ==========================================
       PAYMENT INFORMATION
    ========================================== */

        $totalPaid = Payment::where('user_id', $user->id)
            ->where('status', 'paid')
            ->sum('amount');


        /* PAID APPOINTMENT IDS */

        $paidAppointmentIds = Payment::where('user_id', $user->id)
            ->where('status', 'paid')
            ->whereNotNull('appointment_id')
            ->pluck('appointment_id')
            ->unique()
            ->values();


        /* CASH RECEIVED */

        $cashReceived = Appointment::where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->whereNotIn('id', $paidAppointmentIds->all())
            ->sum('amount');


        /* CASH PENDING */

        $cashPending = Appointment::where('user_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');


        /* ==========================================
       PREPARE PROVIDER MODAL DATA
    ========================================== */

        $prepareAppointmentData = function ($appointment) {

            /* DEFAULT PROVIDER INFORMATION */

            $appointment->provider_name = 'N/A';

            $appointment->provider_type = ucfirst(
                $appointment->type ?? 'Provider'
            );

            $appointment->provider_image_url = asset(
                'uploads/images/default.jpg'
            );

            $appointment->provider_modal_data = [];


            /* ------------------------------------------
           DOCTOR INFORMATION
        ------------------------------------------ */

            if (
                $appointment->type === 'doctor' &&
                $appointment->doctor
            ) {
                $doctor = $appointment->doctor;

                $appointment->provider_name = $doctor->name ?? 'N/A';

                $appointment->provider_type = 'Doctor';

                $appointment->provider_image_url = !empty($doctor->image)
                    ? asset($doctor->image)
                    : asset('uploads/images/default.jpg');


                $appointment->provider_modal_data = [
                    'name' => $doctor->name ?? '',
                    'email' => $doctor->email ?? '',
                    'speciality' => $doctor->speciality ?? '',
                    'image' => $appointment->provider_image_url,
                    'experience' => $doctor->experience_years ?? 0,
                    'patients' => $doctor->total_patients ?? 0,
                    'success_rate' => $doctor->success_rate ?? 0,
                    'fee' => $doctor->consultation_fee ?? 0,
                    'qualification' => $doctor->qualification ?? '',
                    'location' => $doctor->location ?? '',
                    'availability' => $doctor->availability ?? '',
                    'about' => $doctor->about ?? '',
                ];
            }


            /* ------------------------------------------
           SERVICE INFORMATION
        ------------------------------------------ */ elseif (
                $appointment->type === 'service' &&
                $appointment->service
            ) {
                $service = $appointment->service;

                $appointment->provider_name = $service->title ?? 'N/A';

                $appointment->provider_type = 'Service';

                $appointment->provider_image_url = !empty($service->image)
                    ? asset($service->image)
                    : asset('uploads/images/default.jpg');


                $instructions = $service->instructions ?? '';

                $appointment->provider_modal_data = [
                    'title' => $service->title ?? '',
                    'price' => number_format(
                        (float) ($service->price ?? 0),
                        2,
                        '.',
                        ''
                    ),
                    'image' => $appointment->provider_image_url,
                    'description' => $service->description ?? '',
                    'instructions' => is_array($instructions)
                        ? json_encode(
                            $instructions,
                            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                        )
                        : $instructions,
                ];
            }

            return $appointment;
        };


        /* ==========================================
       LATEST APPOINTMENTS
    ========================================== */

        $latestAppointments = Appointment::with([
            'doctor',
            'service',
        ])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map($prepareAppointmentData);


        /* ==========================================
       ALL APPOINTMENTS - PAGINATED
    ========================================== */

        $appointments = Appointment::with([
            'doctor',
            'service',
        ])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(8)
            ->through($prepareAppointmentData);


        /* ==========================================
       RETURN USER DASHBOARD
    ========================================== */

        return view('backend.dashboard_menu.dashboard_user', compact(
            'user',
            'totalAppointments',
            'confirmedAppointments',
            'pendingAppointments',
            'cancelledAppointments',
            'totalPaid',
            'cashReceived',
            'cashPending',
            'paidAppointmentIds',
            'latestAppointments',
            'appointments'
        ));
    }
}
