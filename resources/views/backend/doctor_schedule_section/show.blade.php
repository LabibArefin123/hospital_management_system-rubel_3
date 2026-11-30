@extends('adminlte::page')

@section('title', 'Schedule Details')

@section('content_header')
    @include('backend.doctor_schedule_section.partial_layout.show_page.header_part')
@stop

@section('content')
    {{-- DOCTOR PROFILE SECTION --}}
    @include('backend.doctor_schedule_section.partial_layout.show_page.part_1')
    {{-- SCHEDULE INFORMATION SECTION --}}
    @include('backend.doctor_schedule_section.partial_layout.show_page.part_2')
@stop
