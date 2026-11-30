@extends('adminlte::page')

@section('title', 'User Profile')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/profile_page/show_page/profile_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/profile_page/show_page/profile_main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/profile_page/show_page/profile_role.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/profile_page/show_page/profile_sections.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/profile_page/show_page/profile_info.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/profile_page/show_page/profile_details.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.user_management.profile.partials.show_page.header_part')
@stop

@section('content')
    <div class="profile-page">
        @include('backend.setting_management.user_management.profile.partials.show_page.profile_header')
        @include('backend.setting_management.user_management.profile.partials.show_page.profile_professional')
        @include('backend.setting_management.user_management.profile.partials.show_page.profile_account')
    </div>
@endsection

@section('js')
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/profile_page/show_page/edit_confirmation.js') }}">
    </script>
@endsection
