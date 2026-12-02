@extends('adminlte::page')

@section('title', 'Edit Appointment')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/edit_page/edit_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/edit_page/edit_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/edit_page/edit_responsive.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/backend/appointment_page/edit_page/appointment_select_form.css') }}"> --}}
@stop

@section('content_header')
    @include('backend.appointment_section.edit_page.header_part')
@stop

@section('content')
    <form action="{{ route('appointments.update', $appointment->id) }}" method="POST" id="appointmentEditForm"
        class="appointment-create-form">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-xl-8">
                @include('backend.appointment_section.edit_page.patient_part')
                @include('backend.appointment_section.edit_page.appointment_part')
                @include('backend.appointment_section.edit_page.patient_details_part')
                @include('backend.appointment_section.edit_page.schedule_part')

                <div class="appointment-create-actions">
                    <a href="{{ route('appointments.index') }}" class="appointment-create-cancel-btn">
                        Cancel
                    </a>
                    <button type="submit" class="appointment-create-submit-btn">
                        <i class="fas fa-save"></i>
                        Update Appointment
                    </button>
                </div>
            </div>

            @include('backend.appointment_section.edit_page.summary_part')
        </div>
    </form>
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/appointment_edit.js') }}"></script>
    {{-- <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/appointment_patient_select.js') }}"></script> --}}
    {{-- Patient Selector: Elements --}}
    <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/patient_select/patient_select_elements.js') }}">
    </script>
    {{-- Patient Selector: Configuration --}}
    <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/patient_select/patient_select_config.js') }}">
    </script>
    {{-- Patient Selector: Methods --}}
    <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/patient_select/patient_select_methods.js') }}">
    </script>
    {{-- Patient Selector: Initialization --}}
    <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/patient_select/patient_select_init.js') }}">
    </script>
    {{-- Patient Selector: Dropdown --}}
    <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/patient_select/patient_select_dropdown.js') }}">
    </script>
    {{-- Patient Selector: Display --}}
    <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/patient_select/patient_select_display.js') }}">
    </script>
    {{-- Patient Selector: Options --}}
    <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/patient_select/patient_select_options.js') }}">
    </script>
    {{-- Patient Selector: Events --}}
    <script src="{{ asset('js/custom_backend/appointment_menu/edit_page/patient_select/patient_select_events.js') }}">
    </script>
@stop
