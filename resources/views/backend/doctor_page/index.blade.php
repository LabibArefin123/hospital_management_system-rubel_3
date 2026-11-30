@extends('adminlte::page')

@section('title', 'Doctors')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/doctor_page/index_page/doctor_actions.css') }}">
@endsection

@section('content_header')
    @include('backend.doctor_page.partial_layout.index_page.header_part')
@stop

@section('content')
    {{-- This is for doctor management --}}
    <div class="row">
        <div class="col-12">
            <div class="doctor-table-card">
                @include('backend.doctor_page.partial_layout.index_page.table_header')
                <div class="table-responsive">
                    @include('backend.doctor_page.partial_layout.index_page.table_content')
                </div>
            </div>
        </div>
    </div>
@stop
