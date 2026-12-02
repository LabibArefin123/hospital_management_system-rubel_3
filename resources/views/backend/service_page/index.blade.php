@extends('adminlte::page')

@section('title', 'Services')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/service_page/index_page/content_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/service_page/index_page/content_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/service_page/index_page/content_action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/service_page/index_page/service_grid.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/service_page/index_page/content_responsive.css') }}">
@stop

@section('content_header')
    @include('backend.service_page.partial_layout.index_page.header_part')
@stop

@section('content')
    <div class="service-index-container">

        <div class="service-index-toolbar">
            <div class="service-index-toolbar-info">
                <h3>
                    <i class="fas fa-notes-medical"></i>
                    All Services
                </h3>
                <p>Browse and manage your healthcare services.</p>
            </div>

            <div class="service-index-toolbar-right">
                <div class="service-index-search">
                    <i class="fas fa-search"></i>
                    <input type="search" id="serviceSearch" placeholder="Search services...">
                </div>

                <div class="service-index-view-toggle">
                    <button type="button" class="service-view-btn active" data-view="grid" title="Card View">
                        <i class="fas fa-th-large"></i>
                        <span>Cards</span>
                    </button>

                    <button type="button" class="service-view-btn" data-view="table" title="Table View">
                        <i class="fas fa-list"></i>
                        <span>Table</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="service-index-summary">
            <div>
                <span class="service-index-summary-label">Total Services</span>
                <strong>{{ $services->count() }}</strong>
            </div>
            <div class="service-index-summary-icon">
                <i class="fas fa-briefcase-medical"></i>
            </div>
        </div>

        {{-- CARD VIEW --}}
        <div class="service-grid-view" id="serviceGridView">
            <div class="service-grid">
                @forelse($services as $service)
                    @include('backend.service_page.partial_layout.index_page.service_card', [
                        'service' => $service,
                    ])
                @empty
                    <div class="service-empty-state">
                        <i class="fas fa-notes-medical"></i>
                        <h4>No Services Found</h4>
                        <p>Start by adding your first healthcare service.</p>
                        <a href="{{ route('services.create') }}">
                            <i class="fas fa-plus"></i> Add Service
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TABLE VIEW --}}
        <div class="service-table-view d-none" id="serviceTableView">
            <div class="service-index-card">
                <div class="service-index-table-wrapper">
                    <table class="table service-index-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Service Title</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($services as $service)
                                @include(
                                    'backend.service_page.partial_layout.index_page.service_table_row',
                                    [
                                        'service' => $service,
                                    ]
                                )
                            @empty
                                <tr>
                                    <td colspan="6" class="service-index-empty">
                                        No services found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/service_section/index_page/service_index.js') }}"></script>
@stop
