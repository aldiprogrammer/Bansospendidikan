
@extends('template.layout')
@section('content')
    <div class="main-content">
        <section class="section">
          <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-12">
              <div class="card card-statistic-2">
                <div class="card-icon shadow-primary bg-primary">
                  <i class="fas fa-archive"></i>
                </div>
                <div class="card-wrap">
                  <div class="card-header">
                    <h4>Total Pengguna </h4>
                  </div>
                  <div class="card-body">
                    {{$data['pg']}}
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-12">
              <div class="card card-statistic-2">
                <div class="card-icon shadow-primary bg-primary">
                  <i class="fas fa-archive"></i>
                </div>
                <div class="card-wrap">
                  <div class="card-header">
                    <h4>Total Pengajuan</h4>
                  </div>
                  <div class="card-body">
                    {{$data['pj']}}
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-12">
              <div class="card card-statistic-2">
                <div class="card-icon shadow-primary bg-primary">
                  <i class="fas fa-archive"></i>
                </div>
                <div class="card-wrap">
                  <div class="card-header">
                    <h4>Total Admin</h4>
                  </div>
                  <div class="card-body">
                    {{$data['admin']}}
                  </div>
                </div>
              </div>
            </div>

          </div>
         
         
          <div class="row">
            <div class="col-md-8">
              <div class="card">
                <div class="card-header">
                  <h4>Pengguna</h4>
                  <div class="card-header-action">
                    <a href="/pengguna" class="btn btn-danger">View More <i class="fas fa-chevron-right"></i></a>
                  </div>
                </div>
                <div class="card-body p-0">
                  <div class="table-responsive table-invoice">
                    <table class="table table-striped">
                      <tr>
                        <th>Nama</th>
                        <th>Nik</th>
                        <th>Email</th>
                      </tr>

                      @foreach ($pengguna as $item )
                      <tr>
                        <td><a href="#">{{$item->nama}}</a></td>
                        <td class="font-weight-600">{{$item->nik}}</td>
                        <td>{{$item->email}}</td>
                      </tr>
                       @endforeach
        
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card card-hero">
                <div class="card-header">
                  <div class="card-icon">
                    <i class="far fa-question-circle"></i>
                  </div>
                  <h4>{{$data['pj']}}</h4>
                  <div class="card-description">Pengajuan Bansos</div>
                </div>
                <div class="card-body p-0">
                  <div class="tickets-list">

                    @foreach ($pengajuan  as $item)
                      
                  
                    <a href="#" class="ticket-item">
                      <div class="ticket-title">
                        <h4>{{$item->nama}}</h4>
                      </div>
                      <div class="ticket-info">
                        <div>Nisn : {{$item->nisn}}</div>
                        <div class="bullet"></div>
                      </div>
                    </a>

                      @endforeach
                   
                    <a href="/pengajuan" class="ticket-item ticket-more">
                      View All <i class="fas fa-chevron-right"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
@endsection