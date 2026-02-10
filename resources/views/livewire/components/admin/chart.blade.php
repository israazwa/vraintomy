<div>
   <div class="p-6 bg-gray-800 rounded-lg shadow text-gray-100">
        <h2 class="text-lg font-semibold mb-4">Dashboard Chart</h2>

        {{-- Desktop: kiri-kanan, Mobile: atas-bawah --}}
        <div class="flex flex-col md:flex-row gap-6">

            {{-- Chart Nilai Pretest & Posttest --}}
            <div class="w-full md:w-1/2 bg-gray-900 p-4 rounded-lg">
                <h3 class="text-md font-semibold mb-3">Nilai Pretest & Posttest</h3>
                <canvas id="userChart" style="max-height:300px;"></canvas>
            </div>

            {{-- Chart Aktivitas User per Bulan --}}
            <div class="w-full md:w-1/2 bg-gray-900 p-4 rounded-lg">
                <h3 class="text-md font-semibold mb-3">Aktivitas User per Bulan</h3>
                <canvas id="activityChart" style="max-height:300px;"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Chart nilai pretest/posttest
            const ctx1 = document.getElementById('userChart').getContext('2d');
            new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [
                        { label: 'Pretest', data: @json($pretest), backgroundColor: 'rgba(54, 162, 235, 0.7)' },
                        { label: 'Posttest', data: @json($posttest), backgroundColor: 'rgba(75, 192, 192, 0.7)' }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: '#fff' } } },
                    scales: {
                        x: { ticks: { color: '#fff' } },
                        y: { ticks: { color: '#fff' }, beginAtZero: true }
                    }
                }
            });

            // Chart aktivitas per bulan
            const ctx2 = document.getElementById('activityChart').getContext('2d');
            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: @json($bulanLabels),
                    datasets: [
                        { label: 'User Aktif', data: @json($bulanData), borderColor: 'rgba(255, 99, 132, 0.9)', backgroundColor: 'rgba(255, 99, 132, 0.3)', fill: true, tension: 0.3 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: '#fff' } } },
                    scales: {
                        x: { ticks: { color: '#fff' } },
                        y: { ticks: { color: '#fff' }, beginAtZero: true }
                    }
                }
            });
        });
    </script>
</div>
