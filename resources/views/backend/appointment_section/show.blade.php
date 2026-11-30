@extends('adminlte::page')

@section('title', 'Appointment Details')

@section('content_header')
    @include('backend.appointment_section.show_page.header_part')
@stop

@section('content')
    @include('backend.appointment_section.show_page.part_1')
    @include('backend.appointment_section.show_page.part_2')
    @include('backend.appointment_section.show_page.part_3')
    @include('backend.appointment_section.show_page.part_4')
@stop
