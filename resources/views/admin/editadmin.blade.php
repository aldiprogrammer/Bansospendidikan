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
                                <form action="{{ route('update.admin', $data['admin']->id) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" name="username" class="form-control"
                                            value="{{ $data['admin']->username }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Level</label>
                                        <select name="level" id="" class="form-control" required>
                                            <option value="{{ $data['admin']->id_level }}">
                                                {{ $data['admin']->level->level }}</option>
                                            @foreach ($data['level'] as $lv)
                                                <option value="{{ $lv->id }}">{{ $lv->level }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" name="password" class="form-control">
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
