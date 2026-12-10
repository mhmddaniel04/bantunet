{{--
    Loads Chart.js from the unpkg CDN, plus BantuNet's charts.css and charts.js,
    only on pages that show a chart. Put it anywhere inside @section('content'):  <x-chartjs />
    The integrity hash makes the browser refuse a CDN file that has been changed.
    If the CDN cannot be reached (offline laptop), charts.js opens the data tables instead.
--}}
@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/charts.css') }}?v={{ filemtime(public_path('css/charts.css')) }}">
        <script src="https://unpkg.com/chart.js@4.4.7/dist/chart.umd.js"
                integrity="sha384-zYPBGXwO4633CABX/5Spf6emCKUJCfoOkhOMYyxMsatqQZPnDblmmOewfjsIVWCM"
                crossorigin="anonymous" defer></script>
        <script src="{{ asset('js/charts.js') }}?v={{ filemtime(public_path('js/charts.js')) }}" defer></script>
    @endpush
@endonce