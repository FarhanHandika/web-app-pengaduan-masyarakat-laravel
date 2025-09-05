@extends('layouts.admin')
@section('main')
<section class="section dashboard">
    <div class="row">
        {{-- <div>
            {!! $charttahun->container() !!}
        </div>

        <!-- Script LarapexChart -->
        {!! $charttahun->script() !!} --}}

      <!-- Left side columns -->
      <div class="col-lg-20">
        <div class="row">

          <!-- Sales Card -->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card sales-card">

              <div class="filter">

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                  <li class="dropdown-header text-start">

                  </li>

                </ul>
              </div>

              <div class="card-body">
                <h5 class="card-title">Pengaduan Yang Belum Di Proses</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{$farhan0}}</h6>


                  </div>
                </div>
              </div>

            </div>
          </div><!-- End Sales Card -->

          <!-- Revenue Card -->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card revenue-card">

              <div class="filter">

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                  <li class="dropdown-header text-start">

                  </li>


                </ul>
              </div>

              <div class="card-body">
                <h5 class="card-title">Pengaduan Yang Sedang Di Proses</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{$farhanproses}}</h6>


                  </div>
                </div>
              </div>

            </div>
          </div><!-- End Revenue Card -->

          <!-- Customers Card -->
          <div class="col-xxl-4 col-xl-12">

            <div class="card info-card customers-card">

              <div class="filter">

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                  <li class="dropdown-header text-start">

                  </li>


                </ul>
              </div>

              <div class="card-body">
                <h5 class="card-title">Pengaduan Yang Sudah Selesai</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{$farhanselesai}}</h6>


                  </div>
                </div>

              </div>
            </div>

          </div><!-- End Customers Card -->


          <div class="container">
            <h3>Grafik Pengaduan Per Bulan</h3>
            <canvas id="pengaduanChart" width="400" height="200"></canvas>
        </div>

        @if(isset($data) && $data->isNotEmpty())
            <script>
                const ctx = document.getElementById('pengaduanChart').getContext('2d');
                const pengaduanChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($data->map(function($item) {
                            return DateTime::createFromFormat('!m', $item->bulan)->format('F');
                        })) !!},
                        datasets: [
                            {
                                label: 'Belum Diproses',
                                data: {!! json_encode($data->pluck('belum_diproses')) !!},
                                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                                borderColor: 'rgba(255, 99, 132, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'Proses',
                                data: {!! json_encode($data->pluck('proses')) !!},
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'Selesai',
                                data: {!! json_encode($data->pluck('selesai')) !!},
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            title: {
                                display: true,
                                text: 'Grafik Pengaduan Per Bulan'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            </script>
        @else
            <p>Data pengaduan belum tersedia.</p>
        @endif
        <script src="{{('https://cdn.jsdelivr.net/npm/chart.js')}}"></script>
  @endsection
