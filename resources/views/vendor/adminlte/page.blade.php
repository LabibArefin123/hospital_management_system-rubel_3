@extends('adminlte::master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')
<link rel="icon" type="image/png" href="{{ asset('uploads/images/logo.png') }}">
{{-- DATATABLE CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/3.0.3/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.5/css/responsive.bootstrap5.min.css">

{{-- Global  CSS Start  --}}
<link rel="stylesheet" href="{{ asset('css/backend/backend.css') }}">
{{-- Dashboard Paginator CSS Start  --}}
{{-- Doctor Paginator CSS Start  --}}
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/doctor_part/doctor_paginator_base.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/doctor_part/doctor_paginator_info.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/doctor_part/doctor_paginator_navigation.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/doctor_part/doctor_paginator_states.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/doctor_part/doctor_paginator_icons.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/doctor_part/doctor_paginator_resp.css') }}">
{{-- Doctor Paginator CSS End  --}}
{{-- Service Paginator CSS Start  --}}
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/service_part/service_paginator_base.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/service_part/service_paginator_info.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/service_part/service_paginator_navigation.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/service_part/service_paginator_states.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/service_part/service_paginator_icons.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/dashboard_page/pagination_part/service_part/service_paginator_resp.css') }}">
{{-- Service Paginator CSS End  --}}
<link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/service_paginator.css') }}">
{{-- Dashboard Paginator CSS End  --}}
{{-- Validation Modal CSS Start  --}}
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/validation_part/validation_modal.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/validation_part/validation_modal_icon.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/validation_part/validation_modal_actions.css') }}">
{{-- Validation Modal CSS End  --}}
{{-- Off Date Modal CSS Start  --}}
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/off_date_modal/offday_modal_base.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/off_date_modal/offday_modal_content.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/off_date_modal/offday_modal_dialog.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/off_date_modal/offday_modal_actions.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/off_date_modal/offday_modal_resp.css') }}">
{{--  Off Date Modal CSS End  --}}
{{-- Off Time Modal CSS Start  --}}
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/schedule_time_modal/time_modal_base.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/schedule_time_modal/time_modal_content.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/schedule_time_modal/time_modal_dialog.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/schedule_time_modal/time_modal_actions.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/schedule_time_modal/time_modal_resp.css') }}">
{{--  Off Time Modal CSS End  --}}
{{-- Appointment Status Start  --}}
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/appointment_status/status_modal.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/appointment_status/status_modal_header.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/appointment_status/status_modal_patient.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/appointment_status/status_modal_actions.css') }}">
{{-- Appointment Status End  --}}
{{-- Global Modal CSS Start --}}
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/user_modal/user_modal.css') }}">
<link rel="stylesheet" href="{{ asset('css/backend/custom_components/global_modal/doctor_modal/doctor_modal.css') }}">
<link rel="stylesheet"
    href="{{ asset('css/backend/custom_components/global_modal/service_modal/service_modal.css') }}">
{{-- Global Modal CSS End --}}
@section('classes_body', $layoutHelper->makeBodyClasses())

@section('body_data', $layoutHelper->makeBodyData())

@section('body')
    <div class="wrapper">
        @include('backend.global_modals.schedule_time_modal')
        @include('backend.global_modals.off_date_modal')
        @include('backend.global_modals.validation_modal')
        @include('backend.global_modals.non_user_modal')
        @include('backend.global_modals.user_modal')
        @include('backend.global_modals.doctor_modal')
        @include('backend.global_modals.service_modal')
        {{-- PRELOADER --}}
        @if ($preloaderHelper->isPreloaderEnabled())
            @include('adminlte::partials.common.preloader')
        @endif

        {{-- TOP NAVBAR --}}
        @if ($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.navbar.navbar-layout-topnav')
        @else
            @include('adminlte::partials.navbar.navbar')
        @endif

        {{-- SIDEBAR --}}
        @unless ($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.sidebar.left-sidebar')
        @endunless

        {{-- CONTENT --}}
        @empty($iFrameEnabled)
            @include('adminlte::partials.cwrapper.cwrapper-default')
        @else
            @include('adminlte::partials.cwrapper.cwrapper-iframe')
        @endempty

        {{-- FOOTER --}}
        @hasSection('footer')
            @yield('footer')
        @endif

        {{-- RIGHT SIDEBAR --}}
        @if ($layoutHelper->isRightSidebarEnabled())
            @include('adminlte::partials.sidebar.right-sidebar')
        @endif

    </div>
@stop
@section('plugins.Datatables', true)

{{-- ADMINLTE JS --}}
@section('adminlte_js')
    @stack('js')
    @yield('js')
    @include('backend.layouts.custom_page_js')
@stop
