@extends('adminlte::page')

@section('title', 'Appointment Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/show_page/show_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/show_page/show_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/show_page/show_patient.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/show_page/show_provider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/show_page/show_payment.css') }}">
@stop

@section('content_header')
    @include('backend.appointment_section.show_page.header_part')
@stop

@section('content')
    <div class="appointment-show-page">
        {{-- Appointment Overview --}}
        @include('backend.appointment_section.show_page.part_1')
        {{-- Patient Information --}}
        @include('backend.appointment_section.show_page.part_2')
        {{-- Doctor / Service Information --}}
        @include('backend.appointment_section.show_page.part_3')
        {{-- Appointment & Payment Information --}}
        @include('backend.appointment_section.show_page.part_4')
    </div>
@stop