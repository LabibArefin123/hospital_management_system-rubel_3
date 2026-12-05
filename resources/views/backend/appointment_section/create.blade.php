@extends('adminlte::page')

@section('title', 'Create Appointment')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/create_page/create_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/create_page/create_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/create_page/create_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/create_page/create_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/create_page/create_responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/create_page/create_appointment_section.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/create_page/appointment_select_form.css') }}">
@stop

@section('content_header')
    @include('backend.appointment_section.create_page.header_part')
@stop

@section('content')
    <div class="appointment-create-container">
        @if ($errors->any())
            <div class="alert alert-danger appointment-create-alert">
                <strong>Please check the form information.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('appointments.store') }}" method="POST" id="appointmentCreateForm">
            @csrf
            <div class="row">
                <div class="col-xl-8 col-lg-8">
                    @include('backend.appointment_section.create_page.patient_part')
                    @include('backend.appointment_section.create_page.appointment_part')
                    @include('backend.appointment_section.create_page.patient_details_part')
                    @include('backend.appointment_section.create_page.schedule_part')

                    <div class="appointment-create-actions">
                        <a href="{{ route('appointments.index') }}" class="appointment-cancel-btn">
                            <i class="fas fa-arrow-left"></i>
                            Back to Appointments
                        </a>

                        <button type="submit" class="appointment-submit-btn">
                            <i class="fas fa-calendar-check"></i>
                            Create Appointment
                        </button>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4">

                    @include('backend.appointment_section.create_page.summary_part')
                </div>
            </div>
        </form>
    </div>
@stop

@section('js')
    {{-- ==========================================
    PATIENT SELECT - DEPENDENCIES
========================================== --}}

    <script src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_select_config.js') }}">
    </script>

    <script src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_select_elements.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_method_part/patient_select_helpers.js') }}">
    </script>

    <script
        src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_method_part/patient_select_dropdown.js') }}">
    </script>

    <script
        src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_method_part/patient_select_render.js') }}">
    </script>

    <script
        src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_method_part/patient_select_search.js') }}">
    </script>

    <script src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_select_methods.js') }}">
    </script>


    {{-- ==========================================
    PATIENT SELECT - EVENT MODULES
========================================== --}}

    <script src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_select_dropdown.js') }}">
    </script>

    <script src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_select_display.js') }}">
    </script>

    <script src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_select_options.js') }}">
    </script>

    <script src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_select_events.js') }}">
    </script>


    {{-- ==========================================
    PATIENT SELECT - INITIALIZER
========================================== --}}

    <script src="{{ asset('js/custom_backend/appointment_menu/create_page/patient_select/patient_select_init.js') }}">
    </script>


    {{-- ==========================================
    APPOINTMENT CREATE
========================================== --}}

    <script
        src="{{ asset('js/custom_backend/appointment_menu/create_page/appointment_create/appointment_create_schedule.js') }}">
    </script>

    <script
        src="{{ asset('js/custom_backend/appointment_menu/create_page/appointment_create/appointment_create_summary.js') }}">
    </script>

    <script src="{{ asset('js/custom_backend/appointment_menu/create_page/appointment_create/appointment_create.js') }}">
    </script>
@stop
