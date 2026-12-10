/* ==========================================================================
   BantuNet: NPO dashboard charts (Chart.js 4)
   Every chart is a <div class="chart-box" data-chart="name" data-chart-data='[...]'>
   with a <canvas> inside. Colours come from CSS variables in charts.css.
   ========================================================================== */
(function () {
    'use strict';

    function start() {
        var boxes = document.querySelectorAll('[data-chart]');
        if (!boxes.length) return;

        // CDN blocked or offline: show the data tables instead of empty space.
        if (typeof window.Chart === 'undefined') {
            boxes.forEach(function (box) {
                var card = box.closest('.chart-card');
                if (!card) return;
                card.classList.add('is-chart-failed');
                var table = card.querySelector('.chart-table');
                if (table) table.open = true;
            });
            return;
        }

        setDefaults();

        boxes.forEach(function (box) {
            var data;
            try {
                data = JSON.parse(box.dataset.chartData || '[]');
            } catch (e) {
                return;
            }
            var build = builders[box.dataset.chart];
            if (build) build(box, data);
        });
    }

    /* ---------------- Shared look ---------------- */

    function cssVar(el, name, fallback) {
        var value = getComputedStyle(el).getPropertyValue(name).trim();
        return value || fallback;
    }

    var INK = '#1A1A1A';
    var INK_50 = 'rgba(26, 26, 26, 0.55)';
    var GRID = 'rgba(26, 26, 26, 0.08)';

    function setDefaults() {
        var Chart = window.Chart;
        var root = document.documentElement;
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        INK = cssVar(root, '--ink', INK);

        Chart.defaults.font.family = cssVar(root, '--font-sans', 'Inter, system-ui, sans-serif');
        Chart.defaults.font.size = 12;
        Chart.defaults.color = INK_50;
        Chart.defaults.maintainAspectRatio = false;
        // Change single properties only: replacing the whole object breaks tooltip fades.
        Chart.defaults.animation.duration = reduceMotion ? 0 : 500;
        Chart.defaults.animation.easing = 'easeOutQuart';
        Chart.defaults.plugins.legend.display = false;   // HTML legend in the page instead

        var tip = Chart.defaults.plugins.tooltip;
        tip.backgroundColor = INK;
        tip.titleColor = '#FFFFFF';
        tip.bodyColor = '#FFFFFF';
        tip.footerColor = '#FFFFFF';
        tip.padding = 10;
        tip.cornerRadius = 8;
        tip.boxPadding = 4;
        tip.usePointStyle = true;
        tip.titleFont = { weight: '600' };
        tip.footerFont = { weight: '600' };
    }

    function valueAxis(extra) {
        var axis = {
            beginAtZero: true,
            border: { display: false },
            grid: { color: GRID, lineWidth: 1, drawTicks: false },
            ticks: { padding: 8 }
        };
        return Object.assign(axis, extra || {});
    }

    function categoryAxis(extra) {
        var axis = {
            border: { color: GRID },
            grid: { display: false },
            ticks: { padding: 6 }
        };
        return Object.assign(axis, extra || {});
    }

    /* ---------------- Charts ---------------- */

    var builders = {

        // Applications per month: columns stacked Smart Match (bottom) + Browse (top)
        monthly: function (box, months) {
            var smartColor = cssVar(box, '--series-smart', '#C41E2E');
            var browseColor = cssVar(box, '--series-browse', '#257DE0');
            var surface = cssVar(box.closest('.card') || box, 'background-color', '#FFFFFF');

            var smart = months.map(function (m) { return m.smart_match; });
            var browse = months.map(function (m) { return m.browse; });

            // Only the top segment of each column gets the 4px rounded end.
            function topRadius(ctx) {
                var top = browse[ctx.dataIndex] > 0 ? 1 : 0;
                return ctx.datasetIndex === top
                    ? { topLeft: 4, topRight: 4, bottomLeft: 0, bottomRight: 0 }
                    : 0;
            }

            var common = {
                maxBarThickness: 24,
                borderSkipped: false,
                borderRadius: topRadius,
                borderColor: surface
            };

            new window.Chart(box.querySelector('canvas'), {
                type: 'bar',
                data: {
                    labels: months.map(function (m) { return m.label; }),
                    datasets: [
                        Object.assign({}, common, {
                            label: 'Smart Match',
                            data: smart,
                            backgroundColor: smartColor,
                            borderWidth: 0
                        }),
                        Object.assign({}, common, {
                            label: 'Browse',
                            data: browse,
                            backgroundColor: browseColor,
                            // 2px surface gap between the two stacked segments
                            borderWidth: function (ctx) {
                                return smart[ctx.dataIndex] > 0 ? { bottom: 2, top: 0, left: 0, right: 0 } : 0;
                            }
                        })
                    ]
                },
                options: {
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        x: categoryAxis({ stacked: true, ticks: { padding: 6, maxRotation: 0, autoSkipPadding: 8 } }),
                        y: valueAxis({ stacked: true, ticks: { padding: 8, precision: 0 } })
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                title: function (items) {
                                    return months[items[0].dataIndex].full;
                                },
                                label: function (item) {
                                    return ' ' + item.dataset.label + ': ' + item.parsed.y;
                                },
                                footer: function (items) {
                                    var m = months[items[0].dataIndex];
                                    return 'Total: ' + (m.smart_match + m.browse);
                                }
                            }
                        }
                    }
                }
            });
        },

        // Attendance rate per past initiative: horizontal bars, 0–100%
        attendance: function (box, rows) {
            var color = cssVar(box, '--series-single', '#C41E2E');

            new window.Chart(box.querySelector('canvas'), {
                type: 'bar',
                data: {
                    labels: rows.map(function (r) { return r.title; }),
                    datasets: [{
                        label: 'Attendance rate',
                        data: rows.map(function (r) { return r.rate; }),
                        backgroundColor: color,
                        maxBarThickness: 20,
                        borderRadius: 4,
                        borderSkipped: 'start'
                    }]
                },
                options: {
                    indexAxis: 'y',
                    scales: {
                        x: valueAxis({
                            max: 100,
                            ticks: {
                                padding: 8,
                                stepSize: 25,
                                maxRotation: 0,
                                callback: function (v) { return v + '%'; }
                            }
                        }),
                        y: categoryAxis({
                            ticks: {
                                padding: 8,
                                color: INK,
                                autoSkip: false,
                                // Shorter names on a phone so the bars keep their room
                                callback: function (index) {
                                    return shorten(rows[index].title, this.chart.width < 400 ? 16 : 26);
                                }
                            }
                        })
                    },
                    plugins: {
                        tooltip: {
                            displayColors: false,
                            callbacks: {
                                title: function (items) {
                                    var r = rows[items[0].dataIndex];
                                    return r.title;
                                },
                                label: function (item) {
                                    var r = rows[item.dataIndex];
                                    return r.attended + ' of ' + r.approved + ' approved volunteers came (' + r.rate + '%)';
                                },
                                footer: function (items) {
                                    return rows[items[0].dataIndex].date;
                                }
                            }
                        }
                    }
                }
            });
        }
    };

    function shorten(text, max) {
        return text.length > max ? text.slice(0, max - 1).trim() + '…' : text;
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();