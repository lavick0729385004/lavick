@php
    $chartId = 'pieChart_' . uniqid();
@endphp

<div>
    <h3 class="text-lg font-bold mb-4">{{ $title ?? 'Pie Chart' }}</h3>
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
                series: @json($data ?? []),
                chart: {
                    type: 'pie',
                    height: 300
                },
                labels: @json($labels ?? []),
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
                    type: 'pie',
                    data: {
                        labels: @json($labels ?? []),
                        datasets: [{
                            data: @json($data ?? []),
                            backgroundColor: [
                                '#FF6384',
                                '#36A2EB',
                                '#FFCE56',
                                '#4BC0C0',
                                '#9966FF',
                                '#FF9F40',
                                '#FF6384'
                            ],
                            borderColor: '#fff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'right',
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
