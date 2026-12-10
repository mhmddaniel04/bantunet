{{-- Applications per month, stacked by source. Data: NpoDashboardService::monthlyApplications() --}}
<section class="card chart-card chart-card--wide" aria-labelledby="monthly-title">
    <div class="chart-card__head">
        <div>
            <h2 class="card__title" id="monthly-title">Applications per month</h2>
            <p class="chart-card__sub">Last {{ count($monthly['months']) }} months, by how volunteers found your initiative</p>
        </div>

        @if ($monthly['total'] > 0)
            <p class="chart-card__figure">
                <span class="chart-card__number">{{ number_format($monthly['total']) }}</span>
                <span class="chart-card__caption">
                    applications
                    @if ($monthly['smart_share'] !== null) · {{ $monthly['smart_share'] }}% via Smart Match @endif
                </span>
            </p>
        @endif
    </div>

    @if ($monthly['total'] === 0)
        <p class="chart-card__empty">
            No applications in the last {{ count($monthly['months']) }} months yet.
            They will appear here as soon as volunteers apply.
        </p>
    @else
        <ul class="chart-legend" aria-hidden="true">
            <li><span class="chart-legend__swatch chart-legend__swatch--smart"></span>Smart Match</li>
            <li><span class="chart-legend__swatch chart-legend__swatch--browse"></span>Browse</li>
        </ul>

        <div class="chart-box" data-chart="monthly" data-chart-data="{{ json_encode($monthly['months']) }}">
            <canvas role="img"
                    aria-label="Column chart of applications per month for the last {{ count($monthly['months']) }} months, {{ $monthly['total'] }} in total. The table below has every number."></canvas>
        </div>

        <details class="chart-table">
            <summary>View as table</summary>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Month</th>
                            <th scope="col" class="num">Smart Match</th>
                            <th scope="col" class="num">Browse</th>
                            <th scope="col" class="num">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($monthly['months'] as $month)
                            <tr>
                                <th scope="row">{{ $month['full'] }}</th>
                                <td class="num">{{ $month['smart_match'] }}</td>
                                <td class="num">{{ $month['browse'] }}</td>
                                <td class="num">{{ $month['smart_match'] + $month['browse'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @endif
</section>