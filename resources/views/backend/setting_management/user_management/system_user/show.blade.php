@extends('adminlte::page')

@section('title', 'User Details Information')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/show_page/system_user_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/show_page/system_user_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/show_page/system_user_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/show_page/system_user_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/show_page/system_user_security.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/show_page/system_user_responsive.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.user_management.system_user.partials.show_page.header_part')
@stop

@section('content')
    <div class="system-user-show-card">
        {{-- PROFILE HEADER --}}
        @include('backend.setting_management.user_management.system_user.partials.show_page.part_1')
        {{-- ACCOUNT INFORMATION --}}
        @include('backend.setting_management.user_management.system_user.partials.show_page.part_2')
        {{-- PERSONAL INFORMATION --}}
        @include('backend.setting_management.user_management.system_user.partials.show_page.part_3')
        {{-- CONTACT INFORMATION --}}
        @include('backend.setting_management.user_management.system_user.partials.show_page.part_4')
        {{-- SECURITY INFORMATION --}}
        @include('backend.setting_management.user_management.system_user.partials.show_page.part_5')
        {{-- FOOTER --}}
        @include('backend.setting_management.user_management.system_user.partials.show_page.part_6')
    </div>

    @if (auth()->user()->hasRole('admin'))
        @include('backend.setting_management.user_management.system_user.modal.change_password')
    @endif
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/setting_management/system_user/show_page/system_user_password.js') }}"></script>
@stop
