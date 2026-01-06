<div class="w-full h-96">
    <div wire:ignore>
        <canvas id="sparkline-{{ $chartId = \Illuminate\Support\Str::random() }}"></canvas>
    </div>

    <script>
        document.addEventListener('livewire:navigated', () => {
            const ctx = document.getElementById('sparkline-{{ $chartId }}').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($labels ?? []),
                    datasets: [{
                        label: '{{ $label }}',
                        data: @json($data),
                        borderColor: '{{ $color ?? "#3B82F6" }}',
                        backgroundColor: 'rgba(59, 130, 246, 0.05)',
                        borderWidth: 1,
                        fill: true,
                        pointRadius: 0,
                        pointHoverRadius: 0,
                        tension: 0.4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                        },
                    },
                    scales: {
                        x: {
                            display: false,
                        },
                        y: {
                            display: false,
                        }
                    }
                }
            });
        });
    </script>
</div>
