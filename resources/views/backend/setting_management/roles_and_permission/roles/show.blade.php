@extends('adminlte::page')

@section('title', 'View Role')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/show_page/content_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/show_page/role_information.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/show_page/permission_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/show_page/permission_groups.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/show_page/permission_cards.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/show_page/permission_empty.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/show_page/permission_actions.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.roles_and_permission.roles.partial_layout.show_page.header_part')
@stop

@section('content')
    {{-- ERROR / SUCCESS ALERT --}}
    @include('backend.setting_management.roles_and_permission.roles.partial_layout.error_message')

    {{-- ROLE INFORMATION --}}
    @include('backend.setting_management.roles_and_permission.roles.partial_layout.show_page.part_1')
    {{-- PERMISSION SECTION --}}
    <div class="permission-manager-card">
        {{-- HEADER --}}
        @include('backend.setting_management.roles_and_permission.roles.partial_layout.show_page.part_2_a')
        {{-- PERMISSION BODY --}}
        @include('backend.setting_management.roles_and_permission.roles.partial_layout.show_page.part_2_b')
    </div>

    {{-- ROLE ACTIONS --}}
    @include('backend.setting_management.roles_and_permission.roles.partial_layout.show_page.part_3')
@stop
