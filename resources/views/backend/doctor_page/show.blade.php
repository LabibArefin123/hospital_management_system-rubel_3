@extends('adminlte::page')

@section('title', 'Doctor Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/show_page/doctor_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/show_page/doctor_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/show_page/doctor_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/show_page/doctor_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/show_page/doctor_professional.css') }}">
@stop

@section('content_header')
     @include('backend.doctor_page.partial_layout.show_page.header_part')
@stop

@section('content')
    <div class="container-fluid doctor-show-page">
        <div class="doctor-show-overview">
            {{-- LEFT SIDE --}}
            @include('backend.doctor_page.partial_layout.show_page.part_1')
            {{-- RIGHT SIDE --}}
            @include('backend.doctor_page.partial_layout.show_page.part_2')
            {{-- PROFESSIONAL INFO --}}
        </div>
        <div class="doctor-show-section">
            @include('backend.doctor_page.partial_layout.show_page.part_3')
        </div>
    </div>
@stop
