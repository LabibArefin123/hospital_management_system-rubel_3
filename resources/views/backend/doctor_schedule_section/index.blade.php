@extends('adminlte::page')

@section('title', 'Doctor Schedules')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/doctor_schedule/doctor_schedule_action.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/doctor_schedule/index_page/doctor_schedule_index.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/doctor_schedule/index_page/calender_layout.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/doctor_schedule/index_page/calender_grid.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/doctor_schedule/index_page/calender_sidebar.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/doctor_schedule/index_page/calender_resp.css') }}">
@stop

@section('content_header')
    @include('backend.doctor_schedule_section.partial_layout.index_page.header_part')
@stop

@section('content')
    <div id="doctorSchedulePage" data-view="calendar">

        {{-- Overview --}}
        <div class="ds-overview">
            <div class="ds-overview-card">
                <div class="ds-overview-icon ds-icon-blue">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="ds-overview-info">
                    <span>Total Doctors</span>
                    <strong>{{ $doctorCount }}</strong>
                    <small>Doctors with schedules</small>
                </div>
            </div>

            <div class="ds-overview-card">
                <div class="ds-overview-icon ds-icon-purple">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="ds-overview-info">
                    <span>Total Schedules</span>
                    <strong>{{ $totalSchedules }}</strong>
                    <small>All registered time slots</small>
                </div>
            </div>

            <div class="ds-overview-card">
                <div class="ds-overview-icon ds-icon-green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="ds-overview-info">
                    <span>Available</span>
                    <strong>{{ $totalAvailable }}</strong>
                    <small>Open appointment slots</small>
                </div>
            </div>

            <div class="ds-overview-card">
                <div class="ds-overview-icon ds-icon-red">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="ds-overview-info">
                    <span>Booked</span>
                    <strong>{{ $totalBooked }}</strong>
                    <small>Reserved appointment slots</small>
                </div>
            </div>
        </div>

        {{-- Toolbar --}}
        <div class="ds-toolbar">
            <div class="ds-toolbar-info">
                <h3>Schedule Management</h3>
                <p>Browse schedules by doctor and switch your preferred view.</p>
            </div>

            <div class="ds-view-switch" role="group" aria-label="Schedule display mode">
                <button type="button"
                    class="ds-view-btn active"
                    data-view-target="calendar"
                    aria-pressed="true">
                    <i class="fas fa-calendar-week"></i>
                    <span>Calendar</span>
                </button>

                <button type="button"
                    class="ds-view-btn"
                    data-view-target="cards"
                    aria-pressed="false">
                    <i class="fas fa-th-large"></i>
                    <span>Cards</span>
                </button>
            </div>
        </div>

        {{-- Cards View --}}
        <div data-view-panel="cards" class="ds-cards-view">
            <div class="row">
                @forelse($doctorSchedules as $doctorSchedule)
                    <div class="col-12 mb-4">
                        <div class="card shadow border-0">
                            @include('backend.doctor_schedule_section.partial_layout.index_page.part_1')

                            <div id="doctorSchedule{{ $doctorSchedule['doctor_id'] }}" class="collapse show">
                                <div class="card-body">
                                    <div class="row">
                                        @foreach ($doctorSchedule['schedules'] as $schedule)
                                            @include('backend.doctor_schedule_section.partial_layout.index_page.part_2')
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    @include('backend.doctor_schedule_section.partial_layout.index_page.empty')
                @endforelse
            </div>
        </div>

        {{-- Compact Weekly Calendar --}}
        <div data-view-panel="calendar" class="ds-calendar-view">

            {{-- Calendar Header --}}
            <div class="calendar-toolbar">
                <div class="calendar-toolbar-left">
                    <div class="calendar-month-title">
                        <span>{{ $weekStart->format('F Y') }}</span>
                        <small>
                            {{ $weekStart->format('d M') }} -
                            {{ $weekEnd->format('d M, Y') }}
                        </small>
                    </div>

                    <div class="calendar-navigation">
                        <a href="{{ request()->fullUrlWithQuery(array_merge($weekQuery, ['week' => $previousWeek])) }}"
                            class="calendar-nav-btn"
                            aria-label="Previous week">
                            <i class="fas fa-chevron-left"></i>
                        </a>

                        <a href="{{ request()->fullUrlWithQuery(array_merge($weekQuery, ['week' => $todayDate])) }}"
                            class="calendar-today-btn">
                            Today
                        </a>

                        <a href="{{ request()->fullUrlWithQuery(array_merge($weekQuery, ['week' => $nextWeek])) }}"
                            class="calendar-nav-btn"
                            aria-label="Next week">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>

                <div class="calendar-view-label">
                    <i class="far fa-calendar-alt"></i>
                    Weekly View
                </div>
            </div>

            {{-- Calendar Content --}}
            <div class="calendar-main">

                {{-- Left: Doctor List --}}
                <aside class="calendar-doctor-sidebar">

                    <div class="doctor-sidebar-heading">
                        <div>
                            <h3>Doctors</h3>
                            <span>{{ $totalDoctors }} doctors</span>
                        </div>
                        <i class="fas fa-user-md"></i>
                    </div>

                    <div class="doctor-sidebar-list">
                        @forelse ($visibleDoctors as $doctorGroup)
                            @php
                                $doctor = $doctorGroup['doctor'];
                            @endphp

                            <div class="doctor-sidebar-item">
                                <div class="doctor-sidebar-avatar">
                                    <img src="{{ !empty($doctor->image) ? asset($doctor->image) : asset('uploads/images/default.jpg') }}"
                                        alt="{{ $doctor->name }}"
                                        onerror="this.src='{{ asset('uploads/images/default.jpg') }}'">
                                </div>

                                <div class="doctor-sidebar-info">
                                    <strong>{{ $doctor->name }}</strong>
                                    <span>{{ $doctorGroup['available_count'] }} available</span>
                                    <small>{{ $doctorGroup['booked_count'] }} booked</small>
                                </div>
                            </div>
                        @empty
                            <div class="doctor-sidebar-empty">
                                <i class="fas fa-user-md"></i>
                                <p>No doctors found.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Doctor Pagination --}}
                    @if ($totalDoctorPages > 1)
                        <div class="doctor-sidebar-pagination">
                            <a href="{{ request()->fullUrlWithQuery(array_merge($weekQuery, [
                                'week' => $weekStart->format('Y-m-d'),
                                'doctor_page' => max(1, $doctorPage - 1)
                            ])) }}"
                                class="{{ $doctorPage <= 1 ? 'disabled' : '' }}"
                                aria-label="Previous doctors">
                                <i class="fas fa-chevron-left"></i>
                            </a>

                            <span>{{ $doctorPage }} / {{ $totalDoctorPages }}</span>

                            <a href="{{ request()->fullUrlWithQuery(array_merge($weekQuery, [
                                'week' => $weekStart->format('Y-m-d'),
                                'doctor_page' => min($totalDoctorPages, $doctorPage + 1)
                            ])) }}"
                                class="{{ $doctorPage >= $totalDoctorPages ? 'disabled' : '' }}"
                                aria-label="Next doctors">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    @endif

                </aside>

                {{-- Right: Weekly Schedule --}}
                <section class="calendar-week-section">
                    <div class="calendar-week-scroll">
                        <table class="calendar-week-table">
                            <thead>
                                <tr>
                                    @foreach ($weekDays as $dayData)
                                        <th class="{{ $dayData['is_friday'] ? 'friday-column' : '' }} {{ $dayData['is_today'] ? 'today-column' : '' }}">
                                            <span class="calendar-day-name">
                                                {{ $dayData['date']->format('D') }}
                                            </span>

                                            <strong class="calendar-day-number">
                                                {{ $dayData['date']->format('d') }}
                                            </strong>

                                            @if ($dayData['is_friday'])
                                                <small class="calendar-off-label">Day Off</small>
                                            @elseif ($dayData['is_today'])
                                                <small class="calendar-today-label">Today</small>
                                            @endif
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($calendarRows as $doctorGroup)
                                    <tr>
                                        @foreach ($doctorGroup['days'] as $dayData)
                                            <td class="{{ $dayData['is_friday'] ? 'friday-column' : '' }}">

                                                @if ($dayData['is_friday'])
                                                    <div class="calendar-day-off">
                                                        <i class="fas fa-moon"></i>
                                                        <span>Off Day</span>
                                                    </div>

                                                @elseif ($dayData['schedules']->isNotEmpty())
                                                    <div class="calendar-schedule-list">
                                                        @foreach ($dayData['schedules'] as $schedule)
                                                            <div class="calendar-schedule-item {{ $schedule->is_booked ? 'is-booked' : 'is-available' }}">
                                                                <div class="schedule-time">
                                                                    <i class="far fa-clock"></i>
                                                                    {{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}
                                                                </div>

                                                                <span class="schedule-status">
                                                                    {{ $schedule->is_booked ? 'Booked' : 'Available' }}
                                                                </span>

                                                                @if (Route::has('doctor-schedules.edit'))
                                                                    <a href="{{ route('doctor-schedules.edit', $schedule->id) }}"
                                                                        class="schedule-item-link"
                                                                        title="Edit schedule">
                                                                        <i class="fas fa-pen"></i>
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                @else
                                                    <div class="calendar-empty-slot">—</div>
                                                @endif

                                            </td>
                                        @endforeach
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="calendar-no-data">
                                            No doctor schedules available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Calendar Footer --}}
                    <div class="calendar-footer">
                        <div class="calendar-legend">
                            <span><i class="legend-dot available"></i> Available</span>
                            <span><i class="legend-dot booked"></i> Booked</span>
                            <span><i class="legend-dot off"></i> Day Off</span>
                        </div>

                        <span class="calendar-footer-note">
                            Showing {{ $visibleDoctors->count() }} of {{ $totalDoctors }} doctors
                        </span>
                    </div>
                </section>

            </div>
        </div>
    </div>
@stop


@section('js')
    <script src="{{ asset('js/custom_backend/doctor_schedule/index_page/button_switch.js') }}"></script>
@stop
