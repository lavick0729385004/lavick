<div wire:ignore>
    <canvas id="chart-{{ $chartId = \Illuminate\Support\Str::random() }}"></canvas>
</div>

<script>
    document.addEventListener('livewire:navigated', () => {
        const ctx = document.getElementById('chart-{{ $chartId }}').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: @json($labels),
                datasets: [{
                    data: @json($data),
                    backgroundColor: [
                        '#3B82F6',
                        '#10B981',
                        '#F59E0B',
                        '#EF4444',
                        '#8B5CF6',
                        '#EC4899',
                    ],
                    borderColor: '#fff',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                },
            }
        });
    });
</script>
