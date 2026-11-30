<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Service;
use App\Models\Appointment;

class FrontendServiceController extends Controller
{
    public function service()
    {
        $services = Service::latest()->get();

        return view(
            'frontend.service_page.service',
            compact('services')
        );
    }

    public function service_show($id)
    {
        $userAppointment = null;

        if (Auth::check() && Auth::user()->hasRole('user')) {
            $userAppointment = Appointment::where('user_id', Auth::id())
                ->latest('id')
                ->first();
        }

        $service = Service::with([
            'schedules' => function ($query) {
                $query->whereDate(
                    'date',
                    '>=',
                    now('Asia/Dhaka')->toDateString()
                )
                    ->whereRaw('DAYOFWEEK(date) != ?', [6])
                    ->orderBy('date')
                    ->orderBy('time');
            }
        ])->findOrFail($id);

        $oldDate = old('appointment_date');
        $oldTime = old('appointment_time');

        $preparedSchedules = $service->schedules
            ->groupBy(function ($schedule) {
                return $schedule->date->format('Y-m-d');
            })
            ->map(function ($schedules, $date) use ($oldDate, $oldTime) {
                $firstSchedule = $schedules->first();

                return [
                    'date' => $date,
                    'day_name' => $firstSchedule->date->format('l'),
                    'formatted_date' => $firstSchedule->date->format('d M Y'),

                    'schedules' => $schedules->map(function ($schedule) use (
                        $oldDate,
                        $oldTime
                    ) {
                        $slotDate = $schedule->date->format('Y-m-d');

                        $slotTime = \Carbon\Carbon::parse(
                            $schedule->time
                        )->format('H:i:s');

                        $isOccupied = (bool) $schedule->is_booked;

                        if (
                            $oldDate === $slotDate
                            && $oldTime === $slotTime
                            && session()->has('errors')
                            && session('errors')->has('appointment_time')
                        ) {
                            $isOccupied = true;
                        }

                        $isSelected = !$isOccupied
                            && $oldDate === $slotDate
                            && $oldTime === $slotTime;

                        return [
                            'id' => $schedule->id,
                            'date' => $slotDate,
                            'time' => $slotTime,
                            'formatted_time' => \Carbon\Carbon::parse(
                                $schedule->time
                            )->format('h:i A'),
                            'is_occupied' => $isOccupied,
                            'is_selected' => $isSelected,
                        ];
                    })->values(),
                ];
            })->values();

        $schedulePages = $preparedSchedules->chunk(3)->values();

        return view(
            'frontend.service_page.service_information.show',
            compact(
                'service',
                'schedulePages',
                'userAppointment'
            )
        );
    }
}
