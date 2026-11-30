@extends('adminlte::page')

@section('title', 'System Users')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_total.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/system_user/index_page/system_user_responsive.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/backend/system_user/index_page/delete_modal_part/system_delete_modal.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/system_user/index_page/delete_modal_part/system_delete_modal_content.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/system_user/index_page/delete_modal_part/system_delete_modal_button.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/system_user/index_page/delete_modal_part/system_delete_modal_responsive.css') }}">
@stop

@section('content_header')
    <div class="system-user-header">
        <div class="system-user-header-content">
            <div class="system-user-title-wrapper">
                <div class="system-user-icon">
                    <i class="fas fa-users-cog"></i>
                </div>

                <div>
                    <h1 class="system-user-title">System Users</h1>
                    <p class="system-user-subtitle">
                        Manage system accounts, doctors and patient users.
                    </p>
                </div>
            </div>

            <div class="system-user-header-actions">

                <button type="button" class="btn btn-primary system-user-action-btn" data-bs-toggle="modal"
                    data-bs-target="#patientUserModal">

                    <i class="fas fa-user-plus"></i>
                    <span>Add Patient User</span>
                </button>

                <a href="{{ route('system_users.create') }}" class="btn btn-success system-user-action-btn">

                    <i class="fas fa-user-cog"></i>
                    <span>Add System User</span>
                </a>
            </div>
        </div>
    </div>
@stop

@section('content')
    {{-- USER STATISTICS --}}
    @include('backend.setting_management.user_management.system_user.partials.index_page.card_box')

    {{-- USERS TABLE --}}
    <div class="card system-user-card">
        <div class="card-header system-user-table-header">
            <div>
                <h5 class="mb-0 font-weight-bold">
                    <i class="fas fa-users mr-2"></i>
                    All Users
                </h5>

                <small class="text-muted">
                    Manage system users and patient accounts.
                </small>
            </div>

            <button type="button" class="btn btn-outline-primary" id="toggleSystemUserFilter" aria-expanded="false"
                aria-controls="systemUserFilterSection">

                <i class="fas fa-filter mr-1"></i>
                <span id="systemUserFilterButtonText">Filter Users</span>
            </button>
        </div>

        {{-- FILTER --}}
        @include('backend.setting_management.user_management.system_user.modal.filter_part')
        <div class="card-body">
            <div class="table-responsive">
                <table class="table system-user-table" id="dataTables">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Picture</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>Primary Phone</th>
                            <th>Alt. Phone</th>
                            <th>Username</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                            @php
                                $userRoles = $user->roles->pluck('name')->join(', ');
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                {{-- PROFILE PICTURE --}}
                                <td class="system-user-picture-cell">
                                    @if ($user->hasRole('doctor') && $user->doctor && $user->doctor->image)
                                        <img class="system-user-table-picture" src="{{ asset($user->doctor->image) }}"
                                            alt="{{ $user->name }}">
                                    @elseif ($user->profile_picture)
                                        <img class="system-user-table-picture" src="{{ asset($user->profile_picture) }}"
                                            alt="{{ $user->name }}">
                                    @else
                                        <img class="system-user-table-picture"
                                            src="{{ asset('uploads/images/default.jpg') }}" alt="{{ $user->name }}">
                                    @endif
                                </td>

                                {{-- USER INFORMATION --}}
                                <td>{{ $user->name }}</td>

                                <td data-search="{{ strtolower($userRoles) }}">
                                    {{ $userRoles ?: 'No Role Assigned' }}
                                </td>

                                <td>{{ $user->email ?: 'Not Provided' }}</td>
                                <td>{{ $user->phone ?: 'Not Provided' }}</td>
                                <td>{{ $user->phone_2 ?: 'Not Provided' }}</td>
                                <td>{{ $user->username ?: 'Not Provided' }}</td>

                                {{-- ACTIONS --}}
                                <td class="system-user-action-cell">
                                    <div class="system-user-actions">

                                        {{-- VIEW --}}
                                        <a href="{{ route('system_users.show', $user->id) }}"
                                            class="btn btn-info btn-sm custom-action-btn">
                                            <i class="fas fa-eye"></i>
                                            <span>View</span>
                                        </a>

                                        {{-- EDIT --}}
                                        <a href="{{ route('system_users.edit', $user->id) }}"
                                            class="btn btn-warning btn-sm custom-action-btn">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </a>

                                        @if (auth()->user()->hasRole('admin'))
                                            {{-- CHANGE PASSWORD --}}
                                            <button type="button"
                                                class="btn btn-danger btn-sm change-password-btn custom-action-btn"
                                                data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}"
                                                data-user-email="{{ $user->email ?? '' }}"
                                                data-user-role="{{ $userRoles }}"
                                                data-user-picture="{{ $user->hasRole('doctor') && $user->doctor && $user->doctor->image ? asset($user->doctor->image) : ($user->profile_picture ? asset($user->profile_picture) : asset('uploads/images/default.jpg')) }}"
                                                data-password-url="{{ url('system_users/' . $user->id . '/change-password') }}"
                                                data-default-picture="{{ asset('uploads/images/default.jpg') }}"
                                                data-bs-toggle="modal" data-bs-target="#changePasswordModal">

                                                <i class="fas fa-key"></i>
                                                <span>Change Password</span>
                                            </button>

                                            {{-- DELETE --}}
                                            <button type="button"
                                                class="btn btn-secondary btn-sm custom-action-btn system-user-delete-btn"
                                                data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}"
                                                data-user-email="{{ $user->email ?? '' }}"
                                                data-user-role="{{ $userRoles }}"
                                                data-user-picture="{{ $user->hasRole('doctor') && $user->doctor && $user->doctor->image ? asset($user->doctor->image) : ($user->profile_picture ? asset($user->profile_picture) : asset('uploads/images/default.jpg')) }}"
                                                data-delete-url="{{ route('system_users.destroy', $user->id) }}"
                                                data-default-picture="{{ asset('uploads/images/default.jpg') }}">

                                                <i class="fas fa-trash"></i>
                                                <span>Delete</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODALS --}}
    @include('backend.setting_management.user_management.system_user.modal.appointment_user')
    @include('backend.setting_management.user_management.system_user.modal.change_password')
    @include('backend.setting_management.user_management.system_user.modal.delete_modal')
@stop

@section('js')
    {{-- PATIENT USER AUTO FILL --}}
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_core.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_fields.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_reset.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_events.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/patient_autofill/patient_autofill_init.js') }}">
    </script>

    {{-- PASSWORD MANAGEMENT --}}
    <script src="{{ asset('js/custom_backend/setting_management/system_user/index_page/system_user_password.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/system_user_password_toggle.js') }}">
    </script>

    {{-- DELETE MODAL --}}
    <script src="{{ asset('js/custom_backend/setting_management/system_user/index_page/system_delete_modal.js') }}">
    </script>

    {{-- FILTER MANAGEMENT --}}
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/filter_part/system_user_filter_state.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/filter_part/system_user_filter_toggle.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/filter_part/system_user_filter_apply.js') }}">
    </script>
    <script
        src="{{ asset('js/custom_backend/setting_management/system_user/index_page/filter_part/system_user_filter_clear.js') }}">
    </script>
@stop
