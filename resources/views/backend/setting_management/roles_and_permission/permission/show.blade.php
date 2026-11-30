@extends('adminlte::page')

@section('title', 'Permission Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/permission_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/permission_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/permission_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/permission_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/permission_action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/permission_resp.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.roles_and_permission.permission.partials.show_page.header_part')
@stop

@section('content')
    <div class="container-fluid permission-show-container">
        {{-- Overview Part --}}
        @include('backend.setting_management.roles_and_permission.permission.partials.show_page.part_1')
        {{-- Main Information Part (Permission Information + Assigned Roles) --}}
        @include('backend.setting_management.roles_and_permission.permission.partials.show_page.part_2')
        {{-- Footer Action Part --}}
        @include('backend.setting_management.roles_and_permission.permission.partials.show_page.part_3')
    </div>
@stop
