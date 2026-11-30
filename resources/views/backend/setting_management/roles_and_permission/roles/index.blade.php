@extends('adminlte::page')

@section('title', 'Role List')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/index_page/content_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/index_page/role_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/index_page/role_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/index_page/role_actions.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.roles_and_permission.roles.partial_layout.index_page.header_part')
@stop

@section('content')
    {{-- ERROR / SUCCESS ALERT --}}
    @include('backend.setting_management.roles_and_permission.roles.partial_layout.error_message')

    {{-- ROLE SUMMARY --}}
    @include('backend.setting_management.roles_and_permission.roles.partial_layout.index_page.part_1')
    {{-- ROLE TABLE --}}
    <div class="role-table-card">
        {{-- TABLE HEADER PART --}}
        @include('backend.setting_management.roles_and_permission.roles.partial_layout.index_page.part_2_a')
        {{-- TABLE CONTENT PART --}}
        @include('backend.setting_management.roles_and_permission.roles.partial_layout.index_page.part_2_b')
    </div>
@stop
