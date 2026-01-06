@php
    $chartId = 'gaugeChart_' . uniqid();
    $percentage = min(max(($value ?? 0) / ($max ?? 100) * 100, 0), 100);
@endphp

<div>
    <h3 class="text-lg font-bold mb-4">{{ $title ?? 'Gauge Chart' }}</h3>
    <div wire:ignore>
        <div id="{{ $chartId }}" class="flex justify-center"></div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chartContainer = document.getElementById('{{ $chartId }}');
        
        @if(config('charts.chart_library') === 'apexcharts')
            var options = {
                series: [{{ $percentage }}],
                chart: {
                    type: 'radialBar',
                    height: 300,
                    sparkline: {
                        enabled: false
                    }
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -135,
                        endAngle: 135,
                        track: {
                            background: "#e7e7e7",
                            strokeWidth: '97%',
                            margin: 5,
                            dropShadow: {
                                enabled: true,
                                top: 2,
                                left: 0,
                                color: '#999',
                                opacity: 1,
                                blur: 2
                            }
                        },
                        dataLabels: {
                            name: {
                                offsetY: -10,
                                color: '#87CEEB',
                                fontSize: '16px'
                            },
                            value: {
                                offsetY: 16,
                                color: '#111',
                                fontSize: '32px',
                                show: true
                            }
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        shadeIntensity: 0.15,
                        inverseColors: false,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [20, 100]
                    }
                },
                stroke: {
                    dashArray: 4
                },
                labels: ['{{ $label ?? "Target" }}'],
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
            if (chartContainer) {
                chartContainer.innerHTML = `
                    <div class="w-full flex flex-col items-center justify-center">
                        <div class="relative w-32 h-32 rounded-full border-8 border-gray-200 flex items-center justify-center">
                            <div class="absolute w-full h-full rounded-full border-8 border-transparent" style="border-top-color: #3b82f6; border-right-color: #3b82f6; transform: rotate(-45deg);"></div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-800">{{ $value ?? 0 }}%</div>
                                <div class="text-sm text-gray-600">{{ $label ?? "Target" }}</div>
                            </div>
                        </div>
                    </div>
                `;
            }
        @endif
    });
</script>
@endpush
