@extends('adminlte::page')

@section('title', 'Service Schedules')

@section('adminlte_css')
    <link rel="stylesheet"
        href="{{ asset('css/backend/service_page/service_schedule/index_page/service_schedule_base.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/service_page/service_schedule/index_page/service_schedule_header.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/service_page/service_schedule/index_page/service_schedule_cards.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/service_page/service_schedule/index_page/service_schedule_actions.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/service_page/service_schedule/index_page/service_schedule_resp.css') }}">
@stop

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="font-weight-bold mb-1">
                <i class="fas fa-calendar-check text-primary"></i>
                Service Schedules
            </h1>

            <p class="text-muted mb-0">
                Manage all service schedules in grouped view
            </p>
        </div>

        <a href="{{ route('service-schedules.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus-circle"></i>
            Add Schedule
        </a>
    </div>
@stop

@section('content')
    <div class="row service-schedule-page">
        @forelse($groupedSchedules as $serviceId => $serviceData)
            <div class="col-12 mb-4">
                <div class="card">

                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">

                            <div class="service-schedule-info">
                                <img src="{{ asset($serviceData['service']->image) }}"
                                    alt="{{ $serviceData['service']->title ?? 'Service' }}" class="service-schedule-image">

                                <div>
                                    <h4 class="service-schedule-title">
                                        {{ $serviceData['service']->title ?? 'N/A' }}
                                    </h4>

                                    <div class="service-schedule-summary">
                                        <span class="badge badge-success">
                                            <i class="fas fa-check-circle"></i>
                                            {{ $serviceData['availableCount'] }} Available
                                        </span>

                                        <span class="badge badge-danger">
                                            <i class="fas fa-calendar-times"></i>
                                            {{ $serviceData['bookedCount'] }} Booked
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <button class="service-schedule-toggle" data-toggle="collapse"
                                data-target="#serviceSchedule{{ $serviceId }}" aria-expanded="true"
                                aria-controls="serviceSchedule{{ $serviceId }}">
                                <i class="fas fa-calendar-alt"></i>
                                View Schedule
                                <i class="fas fa-chevron-down"></i>
                            </button>

                        </div>
                    </div>

                    <div id="serviceSchedule{{ $serviceId }}" class="collapse show">
                        <div class="card-body">
                            <div class="row">

                                @foreach ($serviceData['schedules'] as $schedule)
                                    <div class="col-xl-3 col-lg-4 col-md-6 mb-3">

                                        <div
                                            class="service-schedule-item {{ $schedule->is_booked ? 'is-booked' : 'is-available' }}">

                                            <div class="d-flex justify-content-between align-items-start">

                                                <div>
                                                    <h6 class="service-schedule-date">
                                                        <i class="fas fa-calendar-day"></i>
                                                        {{ $schedule->formatted_date }}
                                                    </h6>

                                                    <p class="service-schedule-time">
                                                        <i class="fas fa-clock"></i>
                                                        {{ $schedule->formatted_time }}
                                                    </p>
                                                </div>

                                                @if ($schedule->is_booked)
                                                    <span class="service-schedule-status booked">
                                                        <i class="fas fa-lock"></i>
                                                        Booked
                                                    </span>
                                                @else
                                                    <span class="service-schedule-status available">
                                                        <i class="fas fa-check-circle"></i>
                                                        Available
                                                    </span>
                                                @endif

                                            </div>

                                            <hr>

                                            <div class="service-schedule-actions">

                                                <a href="{{ route('service-schedules.show', $schedule->id) }}"
                                                    class="btn service-schedule-action-btn btn-info" title="View Schedule">
                                                    View
                                                </a>

                                                <a href="{{ route('service-schedules.edit', $schedule->id) }}"
                                                    class="btn service-schedule-action-btn btn-warning"
                                                    title="Edit Schedule">
                                                    Edit
                                                </a>

                                                <form action="{{ route('service-schedules.destroy', $schedule->id) }}"
                                                    method="POST" class="service-schedule-action-form">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="btn service-schedule-action-btn btn-danger"
                                                        title="Delete Schedule"
                                                        onclick="return confirm('Delete schedule?')">
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>

                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light shadow-sm text-center">
                    <i class="fas fa-calendar-times text-muted mr-2"></i>
                    No Service Schedule Found
                </div>
            </div>
        @endforelse
    </div>
@stop
