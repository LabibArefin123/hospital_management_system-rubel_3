<div class="card-body">

    {{-- TABLE TOOLBAR --}}
    <div class="system-user-table-toolbar">

        <div class="system-user-table-search">
            <label for="systemUserSearch">
                <i class="fas fa-search mr-1"></i>
                Search Users
            </label>

            <input type="search" id="systemUserSearch" class="form-control"
                placeholder="Search name, email, phone, username..." autocomplete="off">
        </div>

        <div class="system-user-table-length">
            <label for="systemUserPageLength">Show Entries</label>

            <select id="systemUserPageLength" class="form-control">
                <option value="10">10</option>
                <option value="25" selected>25</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="all">All</option>
            </select>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="table-responsive">

        <table class="table system-user-table" id="systemUserTable">

            <thead>
                <tr>
                    <th data-sortable="false">#</th>
                    <th data-sortable="false">Picture</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Primary Phone</th>
                    <th>Alt. Phone</th>
                    <th>Username</th>
                    <th data-sortable="false">Actions</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($users as $user)
                    @php
                        $userRoles = $user->roles->pluck('name');

                        $userRoleNames = $userRoles->map(fn($role) => strtolower($role))->values();

                        $userRoleLabels = $userRoles
                            ->map(fn($role) => ucwords(str_replace(['-', '_'], ' ', $role)))
                            ->implode(', ');

                        $userPicture =
                            $user->hasRole('doctor') && $user->doctor && $user->doctor->image
                                ? asset($user->doctor->image)
                                : ($user->profile_picture
                                    ? asset($user->profile_picture)
                                    : asset('uploads/images/default.jpg'));

                        $searchableText = collect([
                            $user->name,
                            $userRoleLabels,
                            $user->email,
                            $user->phone,
                            $user->phone_2,
                            $user->username,
                        ])
                            ->filter()
                            ->implode(' ');
                    @endphp

                    <tr data-role-names="{{ $userRoleNames->toJson() }}" data-search-text="{{ $searchableText }}">

                        {{-- SERIAL NUMBER --}}
                        <td>{{ $loop->iteration }}</td>

                        {{-- PROFILE PICTURE --}}
                        <td class="system-user-picture-cell">

                            @if ($user->hasRole('doctor') && $user->doctor)
                                @php
                                    $doctor = $user->doctor;
                                @endphp

                                <button type="button" class="border-0 bg-transparent p-0" data-bs-toggle="modal"
                                    data-bs-target="#doctorModal" data-name="{{ $doctor->name ?: $user->name }}"
                                    data-email="{{ $doctor->email ?: $user->email }}"
                                    data-speciality="{{ $doctor->speciality }}" data-image="{{ $userPicture }}"
                                    data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                    data-experience="{{ $doctor->experience_years ?? 0 }}"
                                    data-patients="{{ $doctor->total_patients ?? 0 }}"
                                    data-success-rate="{{ $doctor->success_rate ?? 0 }}"
                                    data-fee="{{ $doctor->consultation_fee ?? 0 }}"
                                    data-qualification="{{ $doctor->qualification }}"
                                    data-location="{{ $doctor->location }}"
                                    data-availability="{{ $doctor->availability }}" data-about="{{ $doctor->about }}"
                                    aria-label="View doctor details">

                                    <img class="system-user-table-picture" src="{{ $userPicture }}"
                                        alt="{{ $user->name }}">
                                </button>
                            @else
                                <img class="system-user-table-picture" src="{{ $userPicture }}"
                                    alt="{{ $user->name }}">
                            @endif

                        </td>

                        {{-- NAME --}}
                        <td>{{ $user->name }}</td>

                        {{-- ROLE --}}
                        <td>
                            {{ $userRoleLabels ?: 'No Role Assigned' }}
                        </td>

                        {{-- EMAIL --}}
                        <td>{{ $user->email ?: 'Not Provided' }}</td>

                        {{-- PRIMARY PHONE --}}
                        <td>{{ $user->phone ?: 'Not Provided' }}</td>

                        {{-- ALTERNATIVE PHONE --}}
                        <td>{{ $user->phone_2 ?: 'Not Provided' }}</td>

                        {{-- USERNAME --}}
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
                                        data-user-role="{{ $userRoleLabels }}" data-user-picture="{{ $userPicture }}"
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
                                        data-user-role="{{ $userRoleLabels }}" data-user-picture="{{ $userPicture }}"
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

    {{-- TABLE FOOTER --}}
    <div class="system-user-table-footer">
        <div id="systemUserTableInfo" class="system-user-table-info" aria-live="polite"></div>

        <div class="system-user-table-pagination">

            <button type="button" id="systemUserPrevious" class="btn btn-light">
                <i class="fas fa-chevron-left"></i>
                Previous
            </button>

            <span id="systemUserPageNumbers" class="system-user-page-numbers"></span>

            <button type="button" id="systemUserNext" class="btn btn-light">
                Next
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</div>
