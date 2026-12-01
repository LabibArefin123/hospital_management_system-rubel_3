@extends('adminlte::page')
@section('title', 'Service Schedule Details')

@section('content_header')
     @include('backend.service_schedule_section.partial_layout.show_page.header_part')
@stop

@section('content')
    @include('backend.service_schedule_section.partial_layout.show_page.part_1')
    @include('backend.service_schedule_section.partial_layout.show_page.part_2')
@stop
