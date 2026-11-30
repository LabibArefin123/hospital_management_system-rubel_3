@extends('adminlte::page')

@section('title', 'Permissions List')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_total.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_resp.css') }}">
@stop

@section('content_header')
    @include('backend.setting_management.roles_and_permission.permission.partials.index_page.header_part')
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger permission-error-alert">
            <div class="permission-error-title">
                <i class="fas fa-exclamation-circle"></i>
                <strong>There were some problems with your input.</strong>
            </div>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="permission-page-wrapper">
        {{-- TOTAL / SELECTION SUMMARY --}}
        @include('backend.setting_management.roles_and_permission.permission.partials.index_page.part_1')
        {{-- ADD PERMISSION --}}
        @include('backend.setting_management.roles_and_permission.permission.partials.index_page.part_2')
        {{-- PERMISSIONS TABLE --}}
        @include('backend.setting_management.roles_and_permission.permission.partials.index_page.part_3')
    </div>
@stop

@section('js')
    <script>
        const permissionsDeleteUrl = "{{ route('permissions.deleteSelected') }}";
        const csrfToken = "{{ csrf_token() }}";
    </script>

    <script
        src="{{ asset('js/custom_backend/setting_management/roles_and_permission/permission/permission_selection.js') }}">
    </script>
    <script src="{{ asset('js/custom_backend/setting_management/roles_and_permission/permission/permission_counter.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/roles_and_permission/permission/permission_bulk_delete.js') }}">
    </script>
    <script src="{{ asset('js/custom_backend/setting_management/roles_and_permission/permission/index.js') }}"></script>
@endsection
