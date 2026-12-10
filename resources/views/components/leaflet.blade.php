{{--
    Loads Leaflet (and optionally the marker-cluster plugin) from the unpkg CDN,
    plus BantuNet's map.css and map.js — only on pages that show a map.
    Put it anywhere inside @section('content'):  <x-leaflet cluster />
    The integrity hashes make the browser refuse a CDN file that has been changed.
--}}
@props(['cluster' => false])

@once
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="" defer></script>
        <link rel="stylesheet" href="{{ asset('css/map.css') }}?v={{ filemtime(public_path('css/map.css')) }}">
        <script src="{{ asset('js/map.js') }}?v={{ filemtime(public_path('js/map.js')) }}" defer></script>
    @endpush
@endonce

@if ($cluster)
    @once
        @push('styles')
            <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"
                  integrity="sha256-YU3qCpj/P06tdPBJGPax0bm6Q1wltfwjsho5TR4+TYc=" crossorigin="">
            <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"
                    integrity="sha256-Hk4dIpcqOSb0hZjgyvFOP+cEmDXUKKNE/tT542ZbNQg=" crossorigin="" defer></script>
        @endpush
    @endonce
@endif