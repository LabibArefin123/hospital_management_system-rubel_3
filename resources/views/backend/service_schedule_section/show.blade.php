
@extends('adminlte::page')

@section('title', 'Service Schedule Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/service_schedule/show_page/show_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/service_schedule/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/service_schedule/show_page/show_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/service_schedule/show_page/show_appointment.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/service_schedule/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/schedule_management/service_schedule/show_page/show_resp.css') }}">
@stop

@section('content_header')
    @include('backend.service_schedule_section.partial_layout.show_page.header_part')
@stop

@section('content')
    <div class="service-show-page">
        {{-- Service Overview --}}
        @include('backend.service_schedule_section.partial_layout.show_page.service_overview')

        {{-- Appointment Information --}}
        @if($schedule->is_booked)
            @include('backend.service_schedule_section.partial_layout.show_page.appointment_information')
        @endif

        {{-- Schedule Information --}}
        @include('backend.service_schedule_section.partial_layout.show_page.schedule_information')
    </div>
@stop
