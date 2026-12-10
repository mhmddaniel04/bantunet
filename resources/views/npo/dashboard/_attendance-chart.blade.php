{{-- Attendance rate per recent past initiative. Data: NpoDashboardService::attendance() --}}
<section class="card chart-card" aria-labelledby="attendance-title">
    <div class="chart-card__head">
        <div>
            <h2 class="card__title" id="attendance-title">Attendance rate</h2>
            <p class="chart-card__sub">Approved volunteers who turned up, per past initiative</p>
        </div>

        @if ($attendance['rate'] !== null)
            <p class="chart-card__figure">
                <span class="chart-card__number">{{ $attendance['rate'] }}%</span>
                <span class="chart-card__caption">
                    {{ $attendance['attended'] }} of {{ $attendance['approved'] }} volunteers
                    · {{ $attendance['counted'] }} {{ Str::plural('initiative', $attendance['counted']) }}
                </span>
            </p>
        @endif
    </div>

    @if ($attendance['rate'] === null)
        <p class="chart-card__empty">
            Attendance appears after one of your initiatives has taken place.
            Mark who came on its volunteer roster.
        </p>
    @else
        @php $rows = $attendance['events']; @endphp

        {{-- One row = 40px, plus room for the % axis --}}
        <div class="chart-box" data-chart="attendance" data-chart-data="{{ json_encode($rows) }}"
             style="height: {{ count($rows) * 40 + 40 }}px">
            <canvas role="img"
                    aria-label="Bar chart of attendance rate for your {{ count($rows) }} most recent past initiatives. Overall {{ $attendance['rate'] }} percent. The table below has every number."></canvas>
        </div>

        @if ($attendance['counted'] > count($rows))
            <p class="chart-card__note">Showing your {{ count($rows) }} most recent past initiatives. The overall rate counts all {{ $attendance['counted'] }}.</p>
        @endif

        <details class="chart-table">
            <summary>View as table</summary>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Initiative</th>
                            <th scope="col" class="num">Attended</th>
                            <th scope="col" class="num">Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <th scope="row">
                                    {{ $row['title'] }}
                                    <span class="chart-table__sub">{{ $row['date'] }}</span>
                                </th>
                                <td class="num">{{ $row['attended'] }} / {{ $row['approved'] }}</td>
                                <td class="num">{{ $row['rate'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @endif
</section>