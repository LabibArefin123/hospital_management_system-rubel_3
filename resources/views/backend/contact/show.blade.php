@extends('adminlte::page')

@section('title', 'Contact Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/contact_page/show_page/contact_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_page/show_page/contact_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_page/show_page/contact_info.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/contact_page/show_page/contact_message.css') }}">
@stop

@section('content_header')
    @include('backend.contact.partial_layout.show_page.header_part')
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card contact-show-card">
                {{-- Card Header Part --}}
                @include('backend.contact.partial_layout.show_page.part_1')
                {{-- Card Content Part --}}
                @include('backend.contact.partial_layout.show_page.part_2')
                {{-- Card Footer Part --}}
                @include('backend.contact.partial_layout.show_page.part_3')
            </div>
        </div>
    </div>
@stop
