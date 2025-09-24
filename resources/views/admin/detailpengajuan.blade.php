@extends('template/layout');
@section('content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h4>{{$data['title']}}</h4>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="card">
                            <div class="card-header">
                               Data Siswa
                            </div>
                            <div class="card-body">

                                @if ($data['pp'] == false)
                                     <p class="text-center text-danger">Data siswa belum tersedia</p>
                                @else
                                     <div>
                                    <div style="font-weight: bold">Nama</div>
                                    {{$data['pp']->nama}}
                                    <hr>
                               </div>

                                <div>
                                    <div style="font-weight: bold">NIK</div>
                                    {{$data['pp']->nik}}
                                    <hr>
                               </div>
                                <div>
                                    <div style="font-weight: bold">Nisn</div>
                                    {{$data['pp']->nisn}}
                                    <hr>
                               </div>
                                <div>
                                    <div style="font-weight: bold">Jenis Kelamin</div>
                                    {{$data['pp']->jenis_kelamin}}
                                    <hr>
                               </div>
                                <div>
                                    <div style="font-weight: bold">Tempat Lahir</div>
                                    {{$data['pp']->tempat_lahir}}
                                    <hr>
                               </div>
                                <div>
                                    <div style="font-weight: bold">Tgl Lahir</div>
                                    {{$data['pp']->tgl_lahir}}
                                    <hr>
                               </div>
                                <div>
                                    <div style="font-weight: bold">Alamat</div>
                                    {{$data['pp']->alamat}}
                                    <hr>
                               </div>

                                 <div>
                                    <div style="font-weight: bold">Nama Sekolah</div>
                                    {{$data['pp']->nama_sekolah}}
                                    <hr>
                               </div>

                                <div>
                                    <div style="font-weight: bold">Alamat Sekolah</div>
                                    {{$data['pp']->alamat_sekolah}}
                                    <hr>
                               </div>

                                <div>
                                    <div style="font-weight: bold">Kategori Bansos</div>
                                    {{$data['pp']->kategori->kategori}}
                                    <hr>
                               </div>
                                @endif
                              
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="card">
                            <div class="card-header">
                              Data Orangtua
                            </div>
                            <div class="card-body">
                                @if ($data['ot'] == false)
                                     <p class="text-center text-danger">Data orangtua belum tersedia</p>
                                @else
                                    <div>
                                    <div style="font-weight: bold">Nama Ayah</div>
                                    {{$data['ot']->nama_ayah}}
                                    <hr>
                                </div>

                               <div>
                                    <div style="font-weight: bold">Pekerjaan Ayah</div>
                                    {{$data['ot']->pekerjaan_ayah}}
                                    <hr>
                               </div>

                               <div>
                                    <div style="font-weight: bold">Nama Ibu</div>
                                    {{$data['ot']->nama_ibu}}
                                    <hr>
                               </div>

                               <div>
                                    <div style="font-weight: bold">Pekerjaan Ibu</div>
                                    {{$data['ot']->pekerjaan_ibu}}
                                    <hr>
                               </div>

                               <div>
                                    <div style="font-weight: bold">Penghasilan</div>
                                    {{number_format($data['ot']->penghasilan, 0, ',', '.')}}
                                    <hr>
                               </div>
                                @endif
                                
                            </div>
                            
                        </div>

                        <div class="card">
                            <div class="card-header">
                                Data Rekening
                            </div>
                            <div class="card-body">
                                @if ($data['rk'] == false)
                                    <p class="text-center text-danger">Data Rekening belum tersedia</p>
                                @else
                                 <div>
                                    <div style="font-weight: bold">Nama Bank</div>
                                      <div>{{$data['rk']->nama_bank}}</div>
                                    <hr>
                                </div>

                                <div>
                                    <div style="font-weight: bold">Nomor Rekening</div>
                                      <div>{{$data['rk']->nomor_rekening}}</div>
                                    <hr>
                                </div>

                                <div>
                                    <div style="font-weight: bold">Atas Nama</div>
                                      <div>{{$data['rk']->atas_nama}}</div>
                                    <hr>
                                </div>

                                @endif
                            </div>
                        </div>

                    </div>

                    <div class="col-6 col-md-6 col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                Data Berkas
                            </div>
                            <div class="card-body">
                                @if ($data['berkas'] == false)
                                    <p class="text-center text-danger">Data berkas belum tersedia</p>
                                @else
                                    <div>
                                    <div style="font-weight: bold">KTP Ayah</div>
                                        <a target="_blank" href="{{ asset('storage/' . $data['berkas']->ktp_ayah) }}">Tersedia</a>
                                    <hr>
                               </div>

                                <div>
                                    <div style="font-weight: bold">KTP Ibu</div>
                                        <a target="_blank" href="{{ asset('storage/' . $data['berkas']->ktp_ibu) }}">Tersedia</a>
                                    <hr>
                               </div>

                                <div>
                                    <div style="font-weight: bold">KK</div>
                                        <a target="_blank" href="{{ asset('storage/' . $data['berkas']->kk) }}">Tersedia</a>
                                    <hr>
                               </div>

                                <div>
                                    <div style="font-weight: bold">Foto Rumah</div>
                                        <a target="_blank" href="{{ asset('storage/' . $data['berkas']->foto_rumah) }}">Tersedia</a>
                                    <hr>
                               </div>
                                @endif
                                 
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-6 col-md-6 col-lg-6">
                        
                    </div> --}}


                  

                </div>

                  <form action="" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{$data['pp']->id}}">
                        @if ($data['pp']->status == 0)
                              <button class="btn btn-primary btn-block">Setujui Pengajuan</button>
                        @else
                              <button class="btn btn-primary btn-block">Update Status</button>
                        @endif
                      
                    </form>
            </div>
        </section>
    </div>

    
    </div>
@endsection
