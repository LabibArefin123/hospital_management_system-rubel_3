@extends('adminlte::page')

@section('title', 'Doctors')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_profile.css') }}">
    {{-- Main Layout --}}
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_index.css') }}">
    {{-- Toolbar and View Controls --}}
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_toolbar.css') }}">
    {{-- Empty State and Table Header --}}
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_empty_state.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_grid.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_responsive.css') }}">
@stop

@section('content_header')
    @include('backend.doctor_page.partial_layout.index_page.header_part')
@stop

@section('content')

    <div class="doctor-index-container">

        <div class="doctor-index-toolbar">

            <div class="doctor-index-toolbar-info">
                <h3>
                    <i class="fas fa-user-md"></i>
                    All Doctors
                </h3>
                <p>Browse and manage registered healthcare professionals.</p>
            </div>

            <div class="doctor-index-toolbar-right">

                <div class="doctor-index-search">
                    <i class="fas fa-search"></i>
                    <input type="search" id="doctorSearch" placeholder="Search doctors...">
                </div>

                <div class="doctor-index-view-toggle">

                    <button type="button" class="doctor-view-btn active" data-view="grid">
                        <i class="fas fa-th-large"></i>
                        <span>Cards</span>
                    </button>

                    <button type="button" class="doctor-view-btn" data-view="table">
                        <i class="fas fa-list"></i>
                        <span>Table</span>
                    </button>

                </div>

            </div>
        </div>

        <div class="doctor-index-summary">

            <div>
                <span class="doctor-summary-label">Total Doctors</span>
                <strong>{{ $doctors->count() }}</strong>
            </div>

            <div class="doctor-summary-icon">
                <i class="fas fa-user-md"></i>
            </div>

        </div>

        {{-- DOCTOR CARD VIEW --}}
        <div class="doctor-grid-view" id="doctorGridView">

            <div class="doctor-grid">

                @forelse($doctors as $doctor)
                    @include('backend.doctor_page.partial_layout.index_page.doctor_card', [
                        'doctor' => $doctor,
                    ])

                @empty

                    <div class="doctor-empty-state">
                        <div class="doctor-empty-icon">
                            <i class="fas fa-user-md"></i>
                        </div>

                        <strong>No Doctors Found</strong>

                        <span>There are currently no doctors to display.</span>

                        <a href="{{ route('doctors.create') }}" class="doctor-empty-btn">
                            <i class="fas fa-plus"></i>
                            Add Doctor
                        </a>
                    </div>
                @endforelse

            </div>
        </div>

        {{-- DOCTOR TABLE VIEW --}}
        <div class="doctor-table-view d-none" id="doctorTableView">

            <div class="doctor-table-card">

                @include('backend.doctor_page.partial_layout.index_page.table_header')

                <div class="table-responsive">

                    @include('backend.doctor_page.partial_layout.index_page.table_content')

                </div>

            </div>

        </div>

    </div>

@stop

@section('js')
    <script src="{{ asset('js/custom_backend/doctor_management/index_page/doctor_index.js') }}"></script>
@stop
