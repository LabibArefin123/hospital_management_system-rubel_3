@extends('adminlte::page')

@section('title', 'Doctor Schedule Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/doctor_schedule/show_page/show_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/doctor_schedule/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/doctor_schedule/show_page/show_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/doctor_schedule/show_page/show_appointment.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/doctor_schedule/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/doctor_schedule/show_page/show_resp.css') }}">
@stop
@section('content_header')
    @include('backend.doctor_schedule_section.partial_layout.show_page.header_part')
@stop

@section('content')
    <div class="doctor-show-page">
        {{-- Doctor Overview --}}
        @include('backend.doctor_schedule_section.partial_layout.show_page.doctor_overview')

        {{-- Appointment Information --}}
        @if ($schedule->is_booked)
            @include('backend.doctor_schedule_section.partial_layout.show_page.appointment_information')
        @endif

        {{-- Schedule Information --}}
        @include('backend.doctor_schedule_section.partial_layout.show_page.schedule_information')
    </div>
@stop
