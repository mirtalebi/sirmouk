<div class="w-full min-w-0">
    <script src="/assets/js/chart.js"></script>
    <div class="relative h-64 w-full min-w-0 sm:h-72">
        <canvas id="invoiceChart" class="block h-full w-full"></canvas>
    </div>
    <script>
        const ctx = document.getElementById('invoiceChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    label: 'تعداد فاکتور',
                    data: @json($chartData['data']),
                    backgroundColor: '#125412',
                    borderColor: '#125412',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: {
                            autoSkip: true,
                            maxTicksLimit: 7,
                            maxRotation: 0,
                            minRotation: 0,
                        }
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</div>
