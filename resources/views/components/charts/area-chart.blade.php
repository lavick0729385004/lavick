@php
    $chartId = 'areaChart_' . uniqid();
@endphp

<div>
    <h3 class="text-lg font-bold mb-4">{{ $title ?? 'Area Chart' }}</h3>
    <div wire:ignore>
        <canvas id="{{ $chartId }}"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chartContainer = document.getElementById('{{ $chartId }}');
        
        @if(config('charts.chart_library') === 'apexcharts')
            var options = {
                series: @json($datasets ?? []),
                chart: {
                    type: 'area',
                    height: 300,
                    stacked: {{ $stacked ?? 'false' }}
                },
                xaxis: {
                    categories: @json($labels ?? [])
                },
                stroke: {
                    curve: 'smooth'
                },
                fill: {
                    type: 'gradient'
                },
                responsive: [{
                    breakpoint: 1024,
                    options: {
                        chart: {
                            height: 200
                        }
                    }
                }]
            };

            if (chartContainer) {
                var chart = new ApexCharts(chartContainer, options);
                chart.render();
            }
        @else
            if (chartContainer && chartContainer.getContext) {
                var ctx = chartContainer.getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: @json($labels ?? []),
                        datasets: @json($datasets ?? [])
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        fill: true,
                        plugins: {
                            filler: {
                                propagate: true
                            },
                            legend: {
                                position: 'top',
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        @endif
    });
</script>
@endpush
    });
</script>
