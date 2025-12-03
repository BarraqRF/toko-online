@extends('template.app')

@section('navbar')
    <div class="container mt-5">
        <h5>Grafik Pembelian</h5>
        <div class="row">
            <div class="col-3 text-center text-black" style="background-color:aliceblue; border-radius:10px; border-style:solid; margin-top:5%">
                <h2>Total Kategori</h2>
                <p>{{ $data['jmlKategori'] }}</p>
            </div>

            <div class="col-3 text-center text-black" style="background-color:aliceblue; border-radius:10px; border-style:solid; margin-top:5%">
                <h2>Total Product</h2>
                <p>{{ $data['jmlProduct'] }}</p>
            </div>
            <section>
                <canvas id="grafikProduct"></canvas>
            </section>
        </div>
    </div>
@endsection

@push('script')
        <script>
    const ctx = document.getElementById('grafikProduct');

    new Chart(ctx, {
        type: 'bar',
        data: {
        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
            label: '# of Votes',
            data: [12, 19, 3, 5, 2, 3],
            borderWidth: 1
        }]
        },
        options: {
        scales: {
            y: {
            beginAtZero: true
            }
        }
        }
    });
    </script>

@endpush
