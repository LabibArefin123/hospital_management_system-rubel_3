@extends('adminlte::page')

@section('title', 'Doctor Schedules')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/doctor_schedule/doctor_schedule_action.css') }}">
@stop

@section('content_header')
    @include('backend.doctor_schedule_section.partial_layout.index_page.header_part')
@stop

@section('content')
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
@stop
