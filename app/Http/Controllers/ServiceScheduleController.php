<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\ServiceSchedule;
use Illuminate\Http\Request;

class ServiceScheduleController extends Controller
{
    /**
     * Schedule List
     */

    public function index()
    {
        $schedules = ServiceSchedule::with('service')
            ->latest()
            ->get();

        // Format schedule date and time
        $schedules->each(function ($schedule) {
            $schedule->formatted_date = $schedule->date
                ? Carbon::parse($schedule->date)->format('d M Y')
                : 'N/A';

            $schedule->formatted_time = $schedule->time
                ? Carbon::parse($schedule->time)->format('h:i A')
                : 'N/A';
        });

        $groupedSchedules = $schedules->groupBy('service_id')->map(function ($serviceSchedules) {
            return [
                'service' => $serviceSchedules->first()->service,
                'schedules' => $serviceSchedules,
                'availableCount' => $serviceSchedules->where('is_booked', 0)->count(),
                'bookedCount' => $serviceSchedules->where('is_booked', 1)->count(),
            ];
        });

        return view('backend.service_schedule_section.index', compact('groupedSchedules'));
    }

    /**
     * Create Page
     */
    public function create()
    {
        $services = Service::orderBy('title')->get();

        return view(
            'backend.service_schedule_section.create',
            compact('services')
        );
    }

    /**
     * Store Schedule
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'date'       => 'required|date',
            'time'       => 'required',
        ]);

        ServiceSchedule::create([
            'service_id' => $request->service_id,
            'date'       => $request->date,
            'time'       => $request->time,
            'is_booked'  => $request->is_booked ?? 0,
        ]);

        return redirect()
            ->route('service-schedules.index')
            ->with('success', 'Service Schedule Created Successfully');
    }

    /**
     * Show Schedule
     */

    /**
     * Show Schedule Details
     */
    public function show($id)
    {
        $schedule = ServiceSchedule::with('service')
            ->findOrFail($id);

        $appointments = collect();

        if ($schedule->is_booked) {
            $scheduleDate = Carbon::parse($schedule->date)->format('Y-m-d');
            $scheduleTime = Carbon::parse($schedule->time)->format('H:i:s');

            $appointments = Appointment::with('user')
                ->where('service_id', $schedule->service_id)
                ->whereDate('appointment_date', $scheduleDate)
                ->whereTime('appointment_time', $scheduleTime)
                ->latest()
                ->get();
        }

        return view(
            'backend.service_schedule_section.show',
            compact('schedule', 'appointments')
        );
    }


    /**
     * Edit Page
     */
    public function edit($id)
    {
        $schedule = ServiceSchedule::findOrFail($id);
        $services = Service::orderBy('title')->get();

        return view(
            'backend.service_schedule_section.edit',
            compact('schedule', 'services')
        );
    }

    /**
     * Update Schedule
     */
    public function update(Request $request, $id)
    {
        $schedule = ServiceSchedule::findOrFail($id);

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'date'       => 'required|date',
            'time'       => 'required',
        ]);

        $schedule->update([
            'service_id' => $request->service_id,
            'date'       => $request->date,
            'time'       => $request->time,
            'is_booked'  => $request->is_booked ?? 0,
        ]);

        return redirect()
            ->route('service-schedules.index')
            ->with('success', 'Service Schedule Updated Successfully');
    }

    /**
     * Delete Schedule
     */
    public function destroy($id)
    {
        $schedule = ServiceSchedule::findOrFail($id);

        $schedule->delete();

        return redirect()
            ->route('service-schedules.index')
            ->with('success', 'Service Schedule Deleted Successfully');
    }
}
