<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorScheduleController extends Controller
{
    /** Schedule List*/
    public function index()
    {
        $user = Auth::user();
        if ($user->hasRole('admin')) {
            $schedules = DoctorSchedule::with('doctor')->latest()->get();
        } elseif ($user->hasRole('doctor')) {
            $doctor = Doctor::where('user_id', $user->id)->first();
            if (!$doctor) {
                abort(403, 'Doctor profile not found.');
            }
            $schedules = DoctorSchedule::with('doctor')
                ->where('doctor_id', $doctor->id)
                ->latest()
                ->get();
        } else {
            abort(403, 'Unauthorized access.');
        }

        $doctorSchedules = $schedules->groupBy('doctor_id')->map(function ($schedules, $doctorId) {
            return [
                'doctor_id' => $doctorId,
                'doctor' => $schedules->first()->doctor,
                'available_count' => $schedules->where('is_booked', 0)->count(),
                'booked_count' => $schedules->where('is_booked', 1)->count(),
                'schedules' => $schedules,
            ];
        });

        return view('backend.doctor_schedule_section.index', compact('doctorSchedules'));
    }

    /**Create Page */
    public function create()
    {
        $doctors = Doctor::orderBy('name')->get();

        return view(
            'backend.doctor_schedule_section.create',
            compact('doctors')
        );
    }

    /** Store Schedule*/
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required',
            'date'      => 'required|date',
            'time'      => 'required',
        ]);

        DoctorSchedule::create([
            'doctor_id' => $request->doctor_id,
            'date'      => $request->date,
            'time'      => $request->time,
            'is_booked' => $request->is_booked ?? 0,
        ]);

        return redirect()
            ->route('doctor-schedules.index')
            ->with('success', 'Doctor Schedule Created Successfully');
    }

    /**
     * Show Schedule
     */

    /**
     * Show Doctor Schedule Details
     */
    public function show($id)
    {
        $schedule = DoctorSchedule::with([
            'doctor.user'
        ])->findOrFail($id);

        $appointments = collect();

        if ($schedule->is_booked) {
            $scheduleDate = \Carbon\Carbon::parse($schedule->date)
                ->format('Y-m-d');

            $scheduleTime = \Carbon\Carbon::parse($schedule->time)
                ->format('H:i:s');

            $appointments = Appointment::with('user')
                ->where('doctor_id', $schedule->doctor_id)
                ->whereDate('appointment_date', $scheduleDate)
                ->whereTime('appointment_time', $scheduleTime)
                ->latest()
                ->get();
        }

        return view(
            'backend.doctor_schedule_section.show',
            compact('schedule', 'appointments')
        );
    }


    /**
     * Edit Page
     */
    public function edit($id)
    {
        $schedule = DoctorSchedule::findOrFail($id);

        $doctors = Doctor::orderBy('name')->get();

        return view(
            'backend.doctor_schedule_section.edit',
            compact('schedule', 'doctors')
        );
    }

    /**
     * Update Schedule
     */
    public function update(Request $request, $id)
    {
        $schedule = DoctorSchedule::findOrFail($id);

        $request->validate([
            'doctor_id' => 'required',
            'date'      => 'required|date',
            'time'      => 'required',
        ]);

        $schedule->update([
            'doctor_id' => $request->doctor_id,
            'date'      => $request->date,
            'time'      => $request->time,
            'is_booked' => $request->is_booked ?? 0,
        ]);

        return redirect()
            ->route('doctor-schedules.index')
            ->with('success', 'Doctor Schedule Updated Successfully');
    }

    /**
     * Delete Schedule
     */
    public function destroy($id)
    {
        $schedule = DoctorSchedule::findOrFail($id);

        $schedule->delete();

        return redirect()
            ->route('doctor-schedules.index')
            ->with('success', 'Doctor Schedule Deleted Successfully');
    }
}
