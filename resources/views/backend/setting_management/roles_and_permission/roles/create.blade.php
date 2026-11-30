@extends('adminlte::page')

@section('title', 'Create Role')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/create_page/role_content_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/create_page/role_information.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/create_page/permission_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/create_page/permission_manager.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/create_page/permission_body.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/role/create_page/permission_actions.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.roles_and_permission.roles.partial_layout.create_page.header_part')
@stop

@section('content')
    {{-- ERROR ALERT --}}
    @include('backend.setting_management.roles_and_permission.roles.partial_layout.error_message')
    <form method="POST" action="{{ route('roles.store') }}" data-confirm="create">
        @csrf
        {{-- ROLE INFO --}}
        @include('backend.setting_management.roles_and_permission.roles.partial_layout.create_page.part_1')
        {{-- GLOBAL ACTION CARD --}}
        @include('backend.setting_management.roles_and_permission.roles.partial_layout.create_page.part_2')
        {{-- PERMISSION SECTION --}}
        <div class="permission-manager-card">
            {{-- HEADER --}}
            @include('backend.setting_management.roles_and_permission.roles.partial_layout.create_page.part_3')

            {{-- SCROLLABLE BODY --}}
            @include('backend.setting_management.roles_and_permission.roles.partial_layout.create_page.part_4')
        </div>
        {{-- SUBMIT --}}
        <div class="role-submit-wrapper">
            <button type="submit" class="role-submit-btn">
                <i class="fas fa-save"></i>
                <span>Create Role</span>
            </button>
        </div>
    </form>
@stop

@section('js')
    <script
        src="{{ asset('js/custom_backend/setting_management/roles_and_permission/roles/create_page/role-global-select.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/roles_and_permission/roles/create_page/role-global-unselect.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/roles_and_permission/roles/create_page/role-group-select.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/roles_and_permission/roles/create_page/role-group-unselect.js') }}">
    </script>
@stop
