@extends('adminlte::page')

@section('title', 'Newsletter Subscribers')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/index_page/newsletter_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/index_page/newsletter_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/index_page/newsletter_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/index_page/newsletter_resp.css') }}">
@endsection

@section('content_header')
    @include('backend.newsletters.partials.index_page.header_part')
@endsection

@section('content')
    <div class="newsletter-page">
        {{-- Overview Section --}}
        @include('backend.newsletters.partials.index_page.part_1')

        {{-- Subscriber Table --}}
        <div class="newsletter-table-card">
            @include('backend.newsletters.partials.index_page.table_header')
            @include('backend.newsletters.partials.index_page.table_content')

            {{-- Pagination --}}
            @if ($newsletters->hasPages())
                @include('backend.newsletters.partials.index_page.pagination_part')
            @endif
        </div>
    </div>
@endsection
