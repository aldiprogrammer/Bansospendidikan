@extends('template/layout');
@section('content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h4>{{$data['title']}}</h4>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                 {{$data['title']}}
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Nama</th>
                                            <th scope="col">Nisn</th>
                                            <th scope="col">Nik</th>
                                            <th scope="col">JK</th>
                                            <th scope="col">Tempat lahir</th>
                                            <th scope="col">Tgl lahir</th>
                                            <th scope="col">Alamat</th>
                                            <th scope="col">Sekolah</th>
                                            <th scope="col">Alamat sekolah</th>
                                            <th scope="col">Kategori bansos</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Nominal</th>
                                            <th scope="col">Opsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $no = 1;
                                        @endphp
                                        @foreach ($data['bb'] as $item)
                                            <tr>
                                                <th scope="row">{{ $no++ }}</th>
                                                <td>{{ $item->nama }}</td>
                                                <td>{{ $item->nisn}}</td>
                                                <td>{{ $item->nik}}</td>
                                                <td>{{ $item->jenis_kelamin}}</td>

                                                <td>{{ $item->tempat_lahir}}</td>
                                                <td>{{ $item->tgl_lahir}}</td>
                                                <td>{{ $item->alamat}}</td>
                                                <td>{{ $item->nama_sekolah}}</td>
                                                <td>{{ $item->alamat_sekolah}}</td>
                                                <td>{{ $item->kategori->kategori}}</td>
                                               
                                                <td>
                                                    @if ($item->status == 1)
                                                        <span class="text-success">Disetujui</span>
                                                    @else
                                                          <span class="text-warning">Menunggu</span>
                                                    @endif
                                                </td>
                                                 <td>{{number_format($item->kategori->nominal, 0, ',', '.')}}</td>
                                                <td>
                                                    <a href="/detailpengajuan/{{ $item->id }}" class="btn btn-info"><i
                                                            class="fas fa-pen"></i></a>
                                                    {{-- <a href="/hapuspengajuan/{{ $item->id }}" class="btn btn-danger"><i
                                                            class="fas fa-trash"></i></a> --}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                </div>
                            </div>
                            
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>

    
    </div>
@endsection
