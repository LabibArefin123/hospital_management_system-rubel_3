<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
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
        $doctorSchedules = $this->getDoctorSchedules();
        $statistics = $this->getScheduleStatistics($doctorSchedules);
        $weekData = $this->getWeekNavigation();
        $pagination = $this->getDoctorPagination($doctorSchedules);
        $calendarRows = $this->getCalendarRows(
            $pagination['visibleDoctors'],
            $weekData['weekDays']
        );

        return view(
            'backend.doctor_schedule_section.index',
            array_merge(
                [
                    'doctorSchedules' => $doctorSchedules,
                    'calendarRows' => $calendarRows,
                ],
                $statistics,
                $weekData,
                $pagination
            )
        );
    }

    /* Get Doctor Schedules*/
    private function getDoctorSchedules()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            $schedules = DoctorSchedule::with('doctor')->get();
        } elseif ($user->hasRole('doctor')) {
            $doctor = Doctor::where('user_id', $user->id)->first();

            if (!$doctor) {
                abort(403, 'Doctor profile not found.');
            }

            $schedules = DoctorSchedule::with('doctor')
                ->where('doctor_id', $doctor->id)
                ->get();
        } else {
            abort(403, 'Unauthorized access.');
        }

        return $schedules
            ->groupBy('doctor_id')
            ->map(function ($schedules, $doctorId) {
                return [
                    'doctor_id' => $doctorId,
                    'doctor' => $schedules->first()->doctor,

                    'available_count' => $schedules
                        ->where('is_booked', 0)
                        ->count(),

                    'booked_count' => $schedules
                        ->where('is_booked', 1)
                        ->count(),

                    'schedules' => $schedules,
                ];
            });
    }

    /*Schedule Statistics*/
    private function getScheduleStatistics($doctorSchedules)
    {
        $totalAvailable = $doctorSchedules->sum('available_count');
        $totalBooked = $doctorSchedules->sum('booked_count');

        return [
            'doctorCount' => $doctorSchedules->count(),
            'totalAvailable' => $totalAvailable,
            'totalBooked' => $totalBooked,
            'totalSchedules' => $totalAvailable + $totalBooked,
        ];
    }

    /* Week Navigation*/
    private function getWeekNavigation()
    {
        $selectedDate = request('week')
            ? Carbon::parse(request('week'))
            : Carbon::today();

        $weekStart = $selectedDate->copy()->startOfWeek(Carbon::SUNDAY);
        $weekEnd = $weekStart->copy()->addDays(6);

        $weekDays = collect(range(0, 6))
            ->map(function ($day) use ($weekStart) {
                $date = $weekStart->copy()->addDays($day);

                return [
                    'date' => $date,
                    'is_friday' => $date->dayOfWeek === Carbon::FRIDAY,
                    'is_today' => $date->isToday(),
                ];
            });

        return [
            'selectedDate' => $selectedDate,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,

            'previousWeek' => $weekStart->copy()
                ->subWeek()
                ->format('Y-m-d'),

            'nextWeek' => $weekStart->copy()
                ->addWeek()
                ->format('Y-m-d'),

            'todayDate' => Carbon::today()->format('Y-m-d'),

            'weekDays' => $weekDays,

            'weekQuery' => request()->except([
                'week',
                'doctor_page',
            ]),
        ];
    }

    /*
|--------------------------------------------------------------------------
| Doctor Pagination
|--------------------------------------------------------------------------
*/

    private function getDoctorPagination($doctorSchedules)
    {
        $perPage = 4;

        $totalDoctors = $doctorSchedules->count();

        $totalDoctorPages = max(
            1,
            (int) ceil($totalDoctors / $perPage)
        );

        $doctorPage = max(
            1,
            min(
                (int) request('doctor_page', 1),
                $totalDoctorPages
            )
        );

        $visibleDoctors = $doctorSchedules->forPage(
            $doctorPage,
            $perPage
        );

        return [
            'perPage' => $perPage,
            'totalDoctors' => $totalDoctors,
            'totalDoctorPages' => $totalDoctorPages,
            'doctorPage' => $doctorPage,
            'visibleDoctors' => $visibleDoctors,
        ];
    }

    /*
|--------------------------------------------------------------------------
| Prepare Calendar Rows
|--------------------------------------------------------------------------
*/

    private function getCalendarRows($visibleDoctors, $weekDays)
    {
        return $visibleDoctors->map(function ($doctorGroup) use ($weekDays) {

            $days = $weekDays->map(function ($dayData) use ($doctorGroup) {

                $day = $dayData['date'];

                $daySchedules = $doctorGroup['schedules']
                    ->filter(function ($schedule) use ($day) {
                        return $schedule->date &&
                            Carbon::parse($schedule->date)->isSameDay($day);
                    })
                    ->sortBy('time')
                    ->values();

                return [
                    'date' => $day,
                    'is_friday' => $dayData['is_friday'],
                    'is_today' => $dayData['is_today'],
                    'schedules' => $daySchedules,
                ];
            });

            return [
                'doctor_id' => $doctorGroup['doctor_id'],
                'doctor' => $doctorGroup['doctor'],
                'available_count' => $doctorGroup['available_count'],
                'booked_count' => $doctorGroup['booked_count'],
                'days' => $days,
            ];
        })->values();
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
