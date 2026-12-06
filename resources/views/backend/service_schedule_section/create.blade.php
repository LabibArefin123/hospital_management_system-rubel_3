@extends('adminlte::page')

@section('title', 'Create Service Schedule')

@section('adminlte_css')
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/service_schedule/shared_layout/service_header.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/service_schedule/shared_layout/service_preview.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/service_schedule/shared_layout/service_form.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/service_schedule/shared_layout/service_actions.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/schedule_management/service_schedule/shared_layout/service_resp.css') }}">
@stop

@section('content_header')
    @include('backend.service_schedule_section.partial_layout.create_page.header_part')
@stop

@section('content')
    @include('backend.service_schedule_section.partial_layout.create_page.part_1')
    @include('backend.service_schedule_section.partial_layout.create_page.part_2')
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/service_schedule/create_page/service-schedule.js') }}"></script>
    <script src="{{ asset('js/custom_backend/service_schedule/create_page/service-preview.js') }}"></script>
@stop
