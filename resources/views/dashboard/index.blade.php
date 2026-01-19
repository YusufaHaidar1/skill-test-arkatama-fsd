@extends('layout.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Dashboard PetCare+</h3>

    <div class="row">
        <!-- Owners -->
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5>Total Pemilik</h5>
                    <h2>{{ $totalOwners }}</h2>
                </div>
            </div>
        </div>

        <!-- Pets -->
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5>Total Hewan</h5>
                    <h2>{{ $totalPets }}</h2>
                </div>
            </div>
        </div>

        <!-- Checkups -->
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5>Total Pemeriksaan</h5>
                    <h2>{{ $totalCheckups }}</h2>
                </div>
            </div>
        </div>
        

        <!-- Today -->
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5>Pemeriksaan Hari Ini</h5>
                    <h2>{{ $todayCheckups }}</h2>
                </div>
            </div>
        </div>
    </div>
    <canvas id="checkupChart"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('checkupChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($checkupsByMonth->keys()) !!},
                datasets: [{
                    label: 'Jumlah Pemeriksaan',
                    data: {!! json_encode($checkupsByMonth->values()) !!},
                }]
            }
        });
    </script>
</div>
@endsection
