@extends('template/layout');
@section('content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h4> {{ $data['title'] }}</h4>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                {{ $data['title'] }}
                            </div>
                            <div class="card-body">
                                <form action="{{ route('update.syarat', $data['sy']->id) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <label>Syarat</label>
                                        <input type="text" name="syarat" class="form-control"
                                            value="{{ $data['sy']->syarat }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Kerangan</label>
                                        <textarea name="keterangan" id="" cols="30" rows="10" class="form-control" required>{{ $data['sy']->keterangan }}</textarea>
                                    </div>

                                    <button class="btn btn-primary">Edit</button>
                                </form>
                            </div>
                            <div class="card-footer">

                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection
