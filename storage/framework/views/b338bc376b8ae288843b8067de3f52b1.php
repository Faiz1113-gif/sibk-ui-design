

<?php $__env->startSection('title','Dashboard SIBK'); ?>
<?php $__env->startSection('page-title','Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="cards">

    <div class="card">
        <p>Total Siswa</p>
        <h3>333</h3>
    </div>

    <div class="card">
        <p>Pelanggaran</p>
        <h3>45</h3>
    </div>

    <div class="card">
        <p>Jadwal Konseling</p>
        <h3>18</h3>
    </div>

    <div class="card">
        <p>Catatan Kasus</p>
        <h3>22</h3>
    </div>

</div>

<div class="charts-wrapper">

    <div class="graph-box">
        <h3>Statistik Pelanggaran Bulanan</h3>
        <canvas id="chart"></canvas>
    </div>

    <div class="graph-box">
        <h3>Statistik Kasus</h3>
        <canvas id="donutChart"></canvas>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<script>

document.addEventListener("DOMContentLoaded", function(){

    const donut = document.getElementById('donutChart');
    const bar = document.getElementById('chart');

    if(donut){
        new Chart(donut, {
            type: 'doughnut',
            data: {
                labels: ['Ringan','Sedang','Berat'],
                datasets: [{
                    data: [19, 25, 13],
                    backgroundColor: ['#2ecc71','#f1c40f','#e74c3c'],
                    borderWidth:0
                }]
            },
            options:{
                cutout:'70%',
                plugins:{ legend:{ labels:{ color:'#fff' }}}
            }
        });
    }

    if(bar){
        new Chart(bar, {
            type: 'bar',
            data: {
                labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
                datasets: [{
                    label: 'Jumlah Pelanggaran',
                    data: [20,29,60,41,57,39,38,67,30,23,37,25],
                    backgroundColor:'#00c6ff',
                    borderRadius:8
                }]
            },
            options:{
                plugins:{ legend:{ labels:{ color:'#fff' }}},
                scales:{
                    x:{ ticks:{ color:'#fff' }},
                    y:{ ticks:{ color:'#fff' }}
                }
            }
        });
    }

});

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-bk\resources\views/dashboard/index.blade.php ENDPATH**/ ?>