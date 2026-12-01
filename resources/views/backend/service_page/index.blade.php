@extends('adminlte::page')

@section('title', 'Services')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/service_page/index_page/content_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/service_page/index_page/content_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/service_page/index_page/content_action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/service_page/index_page/content_responsive.css') }}">
@stop

@section('content_header')
    @include('backend.service_page.partial_layout.index_page.header_part')
@stop

@section('content')
    <div class="card service-index-card">
        <div class="card-body">
            <div class="service-index-table-wrapper">
                <table class="table service-index-table" id="dataTables">
                    @include('backend.service_page.partial_layout.index_page.part_1a')
                    @include('backend.service_page.partial_layout.index_page.part_1b')
                </table>
            </div>
        </div>
    </div>
@stop
