@extends('adminlte::page')

@section('title', 'Edit Permission')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/edit_page/permission_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/edit_page/permission_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/edit_page/permission_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/edit_page/permission_resp.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.roles_and_permission.permission.partials.edit_page.header_part')
@stop

@section('content')
    <div class="container-fluid permission-edit-container">
        @if ($errors->any())
            <div class="alert alert-danger permission-edit-error">
                <div class="permission-edit-error-title">
                    <i class="fas fa-exclamation-circle"></i>
                    <strong>Please check the following errors.</strong>
                </div>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="permission-edit-card">
            {{-- Table Card Header --}}
            @include('backend.setting_management.roles_and_permission.permission.partials.edit_page.part_1')

            <form method="POST" action="{{ route('permissions.update', $permission->id) }}">
                @method('PUT')
                @csrf
                {{-- Form Field Part --}}
                @include('backend.setting_management.roles_and_permission.permission.partials.edit_page.part_2')
                {{-- Footer Part --}}
                @include('backend.setting_management.roles_and_permission.permission.partials.edit_page.part_3')
            </form>
        </div>
    </div>
@stop
