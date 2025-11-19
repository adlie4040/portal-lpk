<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

    {{-- Chart Line --}}
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow">
        <h3 class="font-semibold mb-3">Pendaftaran 12 Bulan</h3>

        <canvas id="chartLine"></canvas>
    </div>

    {{-- Chart Donut --}}
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow">
        <h3 class="font-semibold mb-3">Status Pendaftar</h3>

        <canvas id="chartDonut"></canvas>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const ctx1 = document.getElementById("chartLine");
        new Chart(ctx1, {
            type: "line",
            data: {
                labels: @json($chartMonths),
                datasets: [{
                    label: "Pendaftaran",
                    data: @json($chartSeries),
                }]
            }
        });

        const ctx2 = document.getElementById("chartDonut");
        new Chart(ctx2, {
            type: "doughnut",
            data: {
                labels: @json(array_keys($donutData)),
                datasets: [{
                    data: @json(array_values($donutData)),
                }]
            }
        });

    });
</script>
