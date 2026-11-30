@extends('adminlte::page')

@section('title', 'Edit System User')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/edit_page/system_user_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/edit_page/system_user_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/edit_page/system_user_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/edit_page/system_user_password.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/edit_page/system_user_responsive.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.user_management.system_user.partials.edit_page.header_part')
@stop

@section('content')
    @if ($errors->any())
        <div class="system-user-alert system-user-alert-danger">
            <div class="system-user-alert-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <strong>Please check the form.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="system-user-create-card">
        <form action="{{ route('system_users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            {{-- ACCOUNT & ACCESS --}}
            @include('backend.setting_management.user_management.system_user.partials.edit_page.part_1')
            {{-- PERSONAL INFORMATION --}}
            @include('backend.setting_management.user_management.system_user.partials.edit_page.part_2')
            {{-- CONTACT INFORMATION --}}
            @include('backend.setting_management.user_management.system_user.partials.edit_page.part_3')
            {{-- SECURITY --}}
            @include('backend.setting_management.user_management.system_user.partials.edit_page.part_4')
            {{-- FORM FOOTER --}}
            @include('backend.setting_management.user_management.system_user.partials.edit_page.part_5')
        </form>
    </div>
@stop
