@extends('adminlte::page')

@section('title', 'Contact Messages')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/contact_page/index_page/contact_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_page/index_page/contact_filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_page/index_page/contact_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_page/index_page/contact_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_page/index_page/contact_actions.css') }}">
@stop

@section('content_header')
    @include('backend.contact.partial_layout.index_page.header_part')
@stop

@section('content')
    {{--  FILTER SECTION --}}
    @include('backend.contact.partial_layout.index_page.part_1')
    {{--  TABLE SECTION --}}
    @include('backend.contact.partial_layout.index_page.part_2')
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/contact_section/contact_filter_toggle.js') }}"></script>
    <script src="{{ asset('js/custom_backend/contact_section/contact_filter_core.js') }}"></script>
    <script src="{{ asset('js/custom_backend/contact_section/contact_filter_events.js') }}"></script>
    <script src="{{ asset('js/custom_backend/contact_section/contact_filter_init.js') }}"></script>
@stop
