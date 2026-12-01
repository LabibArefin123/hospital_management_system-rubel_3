@extends('adminlte::page')

@section('title', 'System Users')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_total.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_responsive.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/backend/system_user/index_page/delete_modal_part/system_delete_modal.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/system_user/index_page/delete_modal_part/system_delete_modal_content.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/system_user/index_page/delete_modal_part/system_delete_modal_button.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/system_user/index_page/delete_modal_part/system_delete_modal_responsive.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.user_management.system_user.partials.index_page.header_part')
@stop

@section('content')
    {{-- USER STATISTICS --}}
    @include('backend.setting_management.user_management.system_user.partials.index_page.card_box')

    {{-- USERS TABLE --}}
    <div class="card system-user-card">
        {{-- Table Header Part --}}
        @include('backend.setting_management.user_management.system_user.partials.index_page.table_header')
        {{-- FILTER --}}
        @include('backend.setting_management.user_management.system_user.modal.filter_part')
        {{-- Table Content Part --}}
        @include('backend.setting_management.user_management.system_user.partials.index_page.table_content')
    </div>

    {{-- MODALS --}}
    @include('backend.setting_management.user_management.system_user.modal.appointment_user')
    @include('backend.setting_management.user_management.system_user.modal.change_password')
    @include('backend.setting_management.user_management.system_user.modal.delete_modal')
@stop

@section('js')
    {{-- PATIENT USER AUTO FILL --}}
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_core.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_fields.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_reset.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_events.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_init.js') }}">
    </script>

    {{-- PASSWORD MANAGEMENT --}}
    <script src="{{ asset('js/custom_backend/setting_management/system_user/index_page/system_user_password.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/system_user_password_toggle.js') }}">
    </script>

    {{-- DELETE MODAL --}}
    <script src="{{ asset('js/custom_backend/setting_management/system_user/index_page/system_delete_modal.js') }}">
    </script>

    <script src="{{ asset('js/custom_backend/setting_management/system_user/index_page/system_user_table.js') }}"></script>
    {{-- FILTER MANAGEMENT --}}

    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/filter_part/system_user_filter_toggle.js') }}">
    </script>
@stop
