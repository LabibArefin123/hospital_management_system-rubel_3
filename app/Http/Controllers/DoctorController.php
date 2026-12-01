<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class DoctorController extends Controller
{
    /**
     * Display all doctors
     */
    public function index()
    {
        // ==========================================
        // DOCTOR LIST
        // ==========================================

        if (auth()->user()->hasRole('admin')) {

            // Admin can see all doctors
            $doctors = Doctor::with('user')
                ->latest()
                ->get();
        } elseif (auth()->user()->hasRole('doctor')) {

            // Doctor can see only their own profile
            $doctors = Doctor::with('user')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        } else {

            // Other users cannot see doctors
            $doctors = collect();
        }

        // ==========================================
        // DOCTOR INFORMATION
        // ==========================================

        foreach ($doctors as $doctor) {

            $doctor->doctor_name = $doctor->name ?? 'N/A';

            $doctor->doctor_image = $doctor->image ?? null;

            $doctor->doctor_image_url = $doctor->doctor_image
                ? asset($doctor->doctor_image)
                : asset('uploads/images/default.jpg');

            $doctor->doctor_modal_data = [
                'name' => $doctor->name ?? '',
                'email' => $doctor->user?->email ?? '',
                'speciality' => $doctor->speciality ?? '',
                'image' => $doctor->doctor_image_url,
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

        // ==========================================
        // RETURN VIEW
        // ==========================================

        return view(
            'backend.doctor_page.index',
            compact('doctors')
        );
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view(
            'backend.doctor_page.create'
        );
    }

    /**
     * Store new doctor
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'username'           => 'required|string|max:255|unique:users,username',
            'email'              => 'required|email|unique:users,email',
            'password'           => 'nullable|string|min:6',
            'speciality'         => 'required|string|max:255',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'success_rate'       => 'nullable|numeric',
            'experience_years'   => 'nullable|numeric',
            'total_patients'     => 'nullable|string',
            'qualification'      => 'nullable|string|max:255',
            'location'           => 'nullable|string|max:255',
            'consultation_fee'   => 'nullable|numeric',
            'availability'       => 'nullable|string|max:255',
            'about'              => 'nullable|string',
        ]);

        /* CREATE DOCTOR FIRST  */
        $doctor = new Doctor();
        $doctor->name               = $request->name;
        $doctor->speciality         = $request->speciality;
        $doctor->success_rate       = $request->success_rate;
        $doctor->experience_years   = $request->experience_years;
        $doctor->total_patients     = $request->total_patients;
        $doctor->qualification      = $request->qualification;
        $doctor->location           = $request->location;
        $doctor->consultation_fee   = $request->consultation_fee;
        $doctor->availability       = $request->availability;
        $doctor->about              = $request->about;

        /* IMAGE UPLOAD */
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $destinationPath = public_path('uploads/images/doctor');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }

            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageName);
            $doctor->image = 'uploads/images/doctor/' . $imageName;
        }

        /*SAVE DOCTOR */
        $doctor->save();

        /* CREATE USER ACCOUNT*/
        $user = User::create([
            'name'      => $request->name,
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => Hash::make(
                $request->password ?? 'Admin123'
            ),
        ]);

        /*ASSIGN SPATIE ROLE*/
        $user->assignRole('doctor');
        /*UPDATE DOCTOR USER ID */
        $doctor->user_id = $user->id;
        $doctor->save();

        /* REDIRECT */
        return redirect()
            ->route('doctors.index')
            ->with(
                'success',
                'Doctor Added Successfully. Login Password: ' .
                    ($request->password ?? 'Admin123')
            );
    }
    /**
     * Show doctor details
     */
    public function show($id)
    {
        /* ADMIN CAN VIEW ANY DOCTOR */
        if (auth()->user()->hasRole('admin')) {
            $doctor = Doctor::findOrFail($id);
        }

        /*DOCTOR CAN VIEW ONLY OWN PROFILE */ elseif (auth()->user()->hasRole('doctor')) {
            $doctor = Doctor::where('id', $id)
                ->where('user_id', auth()->id())
                ->firstOrFail();
        }

        /* OTHER USERS */ else {
            abort(403, 'Unauthorized Access');
        }

        return view(
            'backend.doctor_page.show',
            compact('doctor')
        );
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view(
            'backend.doctor_page.edit',
            compact('doctor')
        );
    }

    /**
     * Update doctor
     */
    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        $user = User::find($doctor->user_id);
        // Form Validation 
        $request->validate([
            'name'               => 'required|string|max:255',
            'username'           => 'required|string|max:255|unique:users,username,' . $user->id,
            'email'              => 'required|email|unique:users,email,' . $user->id,
            'password'           => 'nullable|string|min:6',
            'speciality'         => 'required|string|max:255',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'success_rate'       => 'nullable|numeric',
            'experience_years'   => 'nullable|string|max:255',
            'total_patients'     => 'nullable|string|max:255',
            'qualification'      => 'nullable|string|max:255',
            'location'           => 'nullable|string|max:255',
            'consultation_fee'   => 'nullable|numeric',
            'availability'       => 'nullable|string|max:255',
            'about'              => 'nullable|string',
        ]);

        $doctor->name               = $request->name;
        $doctor->speciality         = $request->speciality;
        $doctor->success_rate       = $request->success_rate;
        $doctor->experience_years   = $request->experience_years;
        $doctor->total_patients     = $request->total_patients;
        $doctor->qualification      = $request->qualification;
        $doctor->location           = $request->location;
        $doctor->consultation_fee   = $request->consultation_fee;
        $doctor->availability       = $request->availability;
        $doctor->about              = $request->about;

        /* UPDATE IMAGE  */
        if ($request->hasFile('image')) {
            /*Delete Old Image */
            if (
                $doctor->image &&
                File::exists(public_path($doctor->image))
            ) {
                File::delete(public_path($doctor->image));
            }

            /*Create Directory */
            $destinationPath = public_path('uploads/images/doctor');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }

            /*Upload Image */
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            $image->move($destinationPath, $imageName);
            $doctor->image = 'uploads/images/doctor/' . $imageName;
        }

        $doctor->save();
        //Update User Account Information
        if ($user) {
            $user->name       = $request->name;
            $user->username   = $request->username;
            $user->email      = $request->email;

            /*Update Password If Provided */
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();
            /* Sync Spatie Role */
            $user->syncRoles(['doctor']);
        }

        return redirect()
            ->route('doctors.index')
            ->with(
                'success',
                'Doctor Updated Successfully'
            );
    }
    /**
     * Delete doctor
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $doctor = Doctor::findOrFail($id);
            $user = User::find($doctor->user_id);

            $appointmentCount = Appointment::where(
                'doctor_id',
                $doctor->id
            )->count();

            $scheduleCount = DoctorSchedule::where(
                'doctor_id',
                $doctor->id
            )->count();

            if (
                $doctor->image &&
                File::exists(public_path($doctor->image))
            ) {
                File::delete(public_path($doctor->image));
            }

            Appointment::where(
                'doctor_id',
                $doctor->id
            )->delete();

            DoctorSchedule::where(
                'doctor_id',
                $doctor->id
            )->delete();

            $doctor->delete();

            if ($user) {
                $user->delete();
            }

            DB::commit();

            if ($appointmentCount > 0 && $scheduleCount > 0) {
                $message = 'Doctor, User appointments and schedules removed successfully.';
            } elseif ($appointmentCount > 0) {
                $message = 'Doctor, User and appointments removed successfully.';
            } elseif ($scheduleCount > 0) {
                $message = 'Doctor, User and schedules removed successfully.';
            } else {
                $message = 'Doctor and User removed successfully.';
            }

            return redirect()
                ->route('doctors.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Unable to delete doctor: ' . $e->getMessage()
                );
        }
    }
}
