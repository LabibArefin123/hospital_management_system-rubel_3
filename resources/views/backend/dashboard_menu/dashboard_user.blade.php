@extends('adminlte::page')

@section('title', 'User Dashboard')

@section('content_header')
    @include('backend.dashboard_menu.custom_header.user')
@stop

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/user_part/header_part/dashboard_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/user_part/payment_part/payment_box.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/appointment_empty.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/latest_appointment_part/latest_appointment_base.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/latest_appointment_part/latest_appointment_provider.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/latest_appointment_part/latest_appointment_status.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/latest_appointment_part/latest_appointment_empty.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/latest_appointment_part/latest_appointment_responsive.css') }}">

    {{-- All Appointments --}}
    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/all_appointment_part/all_appointment_base.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/all_appointment_part/all_appointment_table.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/all_appointment_part/all_appointment_actions.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/backend/dashboard_page/user_part/appointment_part/all_appointment_part/all_appointment_responsive.css') }}">
@stop

@section('content')
    {{-- ================= STATS CARD PART ================= --}}
    @include('backend.dashboard_menu.partials.user_part.card_box')
    {{-- ================= PAYMENT PART================= --}}
    @include('backend.dashboard_menu.partials.user_part.payment_box')
    {{-- ================= LATEST APPOINTMENTS ================= --}}
    @include('backend.dashboard_menu.partials.user_part.latest_appointment')
    {{-- ================= ALL APPOINTMENTS ================= --}}
    @include('backend.dashboard_menu.partials.user_part.all_appointment')
@endsection

@section('js')
    <script src="{{ asset('js/custom_backend/dashboard_page/user/appointment_empty.js') }}"></script>
@endsection
