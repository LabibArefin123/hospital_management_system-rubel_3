<div id="systemUserFilterSection" class="system-user-filter-section d-none">

    <div class="system-user-filter-content">

        <div class="system-user-filter-fields">

            {{-- SPATIE ROLE FILTER --}}
            <div class="system-user-filter-item system-user-role-field">

                <label for="systemUserRoleFilter">
                    <i class="fas fa-user-tag mr-1"></i>
                    User Role
                </label>

                <select id="systemUserRoleFilter" class="form-control">

                    <option value="">All Users</option>

                    @foreach ($availableRoles as $role)
                        <option value="{{ strtolower($role) }}">
                            {{ ucwords(str_replace(['-', '_'], ' ', $role)) }}
                        </option>
                    @endforeach

                </select>

                <small class="system-user-filter-hint">
                    Select a role to filter users automatically.
                </small>

            </div>

        </div>

        {{-- FILTER ACTIONS --}}
        <div class="system-user-filter-actions">

            <button type="button" class="btn btn-light" id="clearSystemUserFilter">
                <i class="fas fa-undo mr-1"></i>
                Clear Filter
            </button>

        </div>

    </div>

</div>
