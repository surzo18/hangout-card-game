@extends('layouts.admin')

@section('page-title', $presenter->headline())

@section('admin-content')
    <div class="row mb-4">
        @component('components.admin.small-box', [
            'color' => 'info',
            'value' => $presenter->getViewModel()->totalVisits(),
            'label' => 'Total Visits',
            'icon' => 'eye'
        ]) @endcomponent

        @component('components.admin.small-box', [
            'color' => 'success',
            'value' => $presenter->getViewModel()->uniqueVisits(),
            'label' => 'Unique Visits',
            'icon' => 'user-check'
        ]) @endcomponent

        @component('components.admin.small-box', [
            'color' => 'warning',
            'value' => $presenter->getViewModel()->visitsLastWeek(),
            'label' => 'Visits in Last Week',
            'icon' => 'calendar-week'
        ]) @endcomponent

        @component('components.admin.small-box', [
            'color' => 'primary',
            'value' => $presenter->conversionRate(),
            'label' => 'Conversion Rate',
            'icon' => 'chart-line'
        ]) @endcomponent
    </div>

    <div class="row mb-4 d-flex justify-content-center">
        @component('components.admin.chart', ['title' => 'Visits by Source', 'id' => 'sourceChart']) @endcomponent
        @component('components.admin.chart', ['title' => 'Visits by Device Type', 'id' => 'deviceChart']) @endcomponent
    </div>

    <div class="row mt-5 text-center">
        <div class="col">
            <h4>Socials</h4>
            <a href="https://example.com/" target="_blank" class="btn btn-outline-danger mx-2">
                <i class="fab fa-instagram"></i> Instagram
            </a>
            <a href="https://example.com/" target="_blank" class="btn btn-outline-danger mx-2">
                <i class="fab fa-youtube"></i> YouTube
            </a>
            <a href="https://example.com/" target="_blank" class="btn btn-outline-dark mx-2">
                <i class="fab fa-tiktok"></i> TikTok
            </a>
        </div>
    </div>
@endsection
