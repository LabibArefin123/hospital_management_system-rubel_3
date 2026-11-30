<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Doctor;
use App\Models\Appointment;

class FrontendDoctorController extends Controller
{
    public function doctor(Request $request)
    {
        $search = $request->query('search');

        $doctors = Doctor::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('speciality', 'like', "%{$search}%");
            });
        })->get();

        return view(
            'frontend.doctor_page.doctor',
            compact('doctors', 'search')
        );
    }

    public function doctor_show($id)
    {
        $userAppointment = null;

        if (Auth::check() && Auth::user()->hasRole('user')) {
            $userAppointment = Appointment::where('user_id', Auth::id())
                ->latest('id')
                ->first();
        }

        $doctor = Doctor::with([
            'schedules' => function ($query) {
                $query->orderBy('date')->orderBy('time');
            }
        ])->findOrFail($id);

        $bookedSlots = Appointment::where('doctor_id', $doctor->id)
            ->get(['appointment_date', 'appointment_time'])
            ->mapWithKeys(function ($appointment) {
                $date = \Carbon\Carbon::parse(
                    $appointment->appointment_date
                )->format('Y-m-d');

                $time = \Carbon\Carbon::parse(
                    $appointment->appointment_time
                )->format('H:i');

                return [$date . '|' . $time => true];
            })
            ->toArray();

        $oldDate = old('appointment_date');
        $oldTime = old('appointment_time');

        $hasAppointmentTimeError = session()->has('errors')
            && session('errors')->has('appointment_time');

        $groupedSchedules = $doctor->schedules
            ->groupBy(function ($schedule) {
                return \Carbon\Carbon::parse($schedule->date)->format('Y-m-d');
            })
            ->map(function ($schedules, $date) use (
                $bookedSlots,
                $oldDate,
                $oldTime,
                $hasAppointmentTimeError
            ) {
                return [
                    'date' => $date,
                    'day' => \Carbon\Carbon::parse($date)->format('l'),
                    'formatted_date' => \Carbon\Carbon::parse($date)->format('d M Y'),

                    'schedules' => $schedules->map(function ($schedule) use (
                        $bookedSlots,
                        $oldDate,
                        $oldTime,
                        $hasAppointmentTimeError
                    ) {
                        $slotDate = \Carbon\Carbon::parse($schedule->date)
                            ->format('Y-m-d');

                        $slotTime = \Carbon\Carbon::parse($schedule->time)
                            ->format('H:i');

                        $slotKey = $slotDate . '|' . $slotTime;

                        $isOccupied = isset($bookedSlots[$slotKey]);

                        if (
                            $hasAppointmentTimeError
                            && $oldDate === $slotDate
                            && $oldTime === $slotTime
                        ) {
                            $isOccupied = true;
                        }

                        return [
                            'id' => $schedule->id,
                            'date' => $slotDate,
                            'time' => $slotTime,
                            'formatted_time' => \Carbon\Carbon::parse(
                                $slotTime
                            )->format('h:i A'),
                            'slot_key' => $slotKey,
                            'is_occupied' => $isOccupied,
                        ];
                    }),
                ];
            });

        $schedulePages = $groupedSchedules->chunk(3);

        return view(
            'frontend.doctor_page.doctor_information.show',
            compact(
                'doctor',
                'groupedSchedules',
                'schedulePages',
                'bookedSlots',
                'userAppointment'
            )
        );
    }
}
