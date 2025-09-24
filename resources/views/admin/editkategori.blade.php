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
                                <form action="{{ route('update.kategori', $data['kt']->id) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <label>Kategori</label>
                                        <input type="text" name="kategori" class="form-control"
                                            value="{{ $data['kt']->kategori }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Nominal</label>
                                        <input type="number" name="nominal" class="form-control"
                                            value="{{ $data['kt']->nominal }}">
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
