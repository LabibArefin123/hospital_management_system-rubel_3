@extends('adminlte::page')

@section('title', 'Newsletter Subscriber Detail')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/show_page/newsletter_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/show_page/newsletter_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/show_page/details_part/details_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/show_page/details_part/details_item.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/show_page/details_part/details_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/show_page/details_part/details_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/show_page/details_part/details_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/newsletter_page/show_page/newsletter_resp.css') }}">
@endsection

@section('content_header')
    @include('backend.newsletters.partials.show_page.header_part')
@endsection

@section('content')
    <div class="newsletter-show-page">
        {{-- Subscriber Overview --}}
        @include('backend.newsletters.partials.show_page.part_1')
        {{-- Main Subscriber Information --}}
        <div class="newsletter-show-content">
            {{-- Subscription Summary (Left Side Part) --}}
            @include('backend.newsletters.partials.show_page.part_2_a')
            {{-- Message (Right Side Part) --}}
            @include('backend.newsletters.partials.show_page.part_2_b')
        </div>
        {{-- Bottom Actions --}}
        @include('backend.newsletters.partials.show_page.part_3')
    </div>
@endsection
