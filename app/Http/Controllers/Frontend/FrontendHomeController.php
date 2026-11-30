<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Contact;

class FrontendHomeController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();

        return view('frontend.welcome', compact('doctors'));
    }

    public function profile()
    {
        $user = auth()->user();

        $role = $user->getRoleNames()->first() ?? 'user';
        $isDoctor = $user->hasRole('doctor');
        $isAdmin = $user->hasRole('admin');

        $profileImage = 'uploads/images/default.jpg';

        if ($isDoctor && $user->doctor && $user->doctor->image) {
            $profileImage = $user->doctor->image;
        } elseif ($user->profile_picture) {
            $profileImage = $user->profile_picture;
        }

        return view(
            'frontend.profile',
            compact('user', 'role', 'isDoctor', 'isAdmin', 'profileImage')
        );
    }

    public function searchData(Request $request)
    {
        $search = trim($request->query('search', ''));

        if ($search === '') {
            if ($request->ajax()) {
                return response()->json([
                    'status' => true,
                    'appointments' => [],
                    'doctors' => [],
                    'contacts' => [],
                    'count' => 0,
                ]);
            }

            return view('frontend.search', ['search' => '']);
        }

        $appointments = Appointment::with('user')
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest('id')
            ->limit(20)
            ->get();

        $doctors = Doctor::where(function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('speciality', 'like', "%{$search}%")
                ->orWhere('qualification', 'like', "%{$search}%");
        })
            ->latest('id')
            ->limit(20)
            ->get();

        $contacts = Contact::where(function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('department', 'like', "%{$search}%")
                ->orWhere('service', 'like', "%{$search}%")
                ->orWhere('message', 'like', "%{$search}%");
        })
            ->latest('id')
            ->limit(20)
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'status' => true,

                'appointments' => $appointments->map(function ($appointment) {
                    $profilePicture = optional($appointment->user)->profile_picture;

                    return [
                        'id' => $appointment->id,
                        'name' => $appointment->name ?? '-',
                        'phone' => $appointment->phone ?? '',
                        'email' => $appointment->email ?? '',
                        'status' => $appointment->status ?? 'pending',

                        'date' => $appointment->appointment_date
                            ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')
                            : '-',

                        'time' => $appointment->appointment_time
                            ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                            : '-',

                        'image' => !empty($profilePicture)
                            ? asset('uploads/images/users/' . $profilePicture)
                            : asset('uploads/images/default.jpg'),
                    ];
                })->values(),

                'doctors' => $doctors->map(function ($doctor) {
                    return [
                        'id' => $doctor->id,
                        'name' => $doctor->name ?? '-',
                        'email' => $doctor->email ?? '',
                        'speciality' => $doctor->speciality ?? '',
                        'image' => !empty($doctor->image)
                            ? asset($doctor->image)
                            : asset('uploads/images/default.jpg'),
                        'success_rate' => $doctor->success_rate ?? null,
                        'experience_years' => $doctor->experience_years ?? null,
                        'total_patients' => $doctor->total_patients ?? null,
                        'qualification' => $doctor->qualification ?? '',
                        'location' => $doctor->location ?? '',
                        'consultation_fee' => $doctor->consultation_fee ?? null,
                        'availability' => $doctor->availability ?? '',
                        'about' => $doctor->about ?? '',
                        'url' => route('doctor.show', $doctor->id),
                    ];
                })->values(),

                'contacts' => $contacts->map(function ($contact) {
                    return [
                        'id' => $contact->id,
                        'name' => $contact->name ?? '-',
                        'email' => $contact->email ?? '',
                        'phone' => $contact->phone ?? '',
                        'department' => $contact->department ?? '',
                        'service' => $contact->service ?? '',
                        'message' => $contact->message ?? '',
                        'date' => $contact->created_at
                            ? $contact->created_at->format('d M Y')
                            : '-',
                    ];
                })->values(),

                'count' => $appointments->count()
                    + $doctors->count()
                    + $contacts->count(),
            ]);
        }

        return view('frontend.search', compact('search'));
    }
}
