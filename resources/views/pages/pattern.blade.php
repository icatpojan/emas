<div class="modal fade" id="addPatternModal" tabindex="-1" aria-labelledby="addPatternModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('pattern.create') }}" method="POST">
            @csrf
            <div class="modal-content text-warning">
                <div class="modal-header border-bottom-0">
                    <h1 class="modal-title fs-5" id="addPatternModalLabel">Tambah Pattern</h1>
                </div>
                <div class="modal-body border-bottom-0">
                    <label>Nama</label>
                    <input required type="text" name="name" placeholder="name..." class="form-control">
                    <label>Kadar</label>
                    <input required type="text" name="kadar" placeholder="kadar..." class="form-control">
                    <label>Harga</label>
                    <input required type="number" name="price" placeholder="harga..." class="form-control">
                    <label>Persen</label>
                    <input required type="number" name="percent" placeholder="persen..." class="form-control">
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">CLOSE</button>
                    <button type="submit" class="btn btn-warning">SIMPAN</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow p-0 mb-3" style="background:transparent">
    <div class="card-header bg-white text-warning d-flex justify-content-between">
        <b class="text-success">Daftar Harga Emas Hari Ini Emas Biasa (DA)</b>
        <div>
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                data-bs-target="#addPatternModal">
                <i class="fa fa-plus"></i>
            </button>
        </div>
    </div>
    <div class="table-responsive text-center text-warning d-flex text-nowrap">
        <table class="table">
            <thead class="table-warning">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kadar</th>
                    @if (Auth::user()->role == 'admin')
                        <th>Harga</th>
                    @endif
                    <th>Harga Jual Pergram</th>
                    @if (Auth::user()->role == 'admin')
                        <th>Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($Pattern as $value)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $value->name }}</td>
                        <td>{{ $value->kadar }}</td>
                        @if (Auth::user()->role == 'admin')
                            <td>{{ $value->price }}</td>
                        @endif
                        <td>{{ ($value->price * $value->percent) / 100 }}</td>
                        @if (Auth::user()->role == 'admin')
                            <td>
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editPatternModal-{{ $value->id }}">
                                    <i class="fa fa-edit"></i>
                                </button>
                                <div class="modal fade" id="editPatternModal-{{ $value->id }}" tabindex="-1"
                                    aria-labelledby="editPatternModal-{{ $value->id }}Label" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('pattern.update', $value->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-content text-warning">
                                                <div class="modal-header border-bottom-0">
                                                    <h1 class="modal-title fs-5" id="addPatternModalLabel">
                                                        Update
                                                        Pattern</h1>
                                                </div>
                                                <div style="text-align: left" class="modal-body border-bottom-0">
                                                    <label>Nama</label>
                                                    <input required type="text" name="name" placeholder="Name..."
                                                        class="form-control" value="{{ $value->name }}">
                                                    <label>Kadar</label>
                                                    <input required type="text" name="kadar" placeholder="kadar..."
                                                        class="form-control" value="{{ $value->kadar }}">
                                                    <label>Harga</label>
                                                    <input required type="number" name="price" placeholder="Harga..."
                                                        class="form-control" value="{{ $value->price }}">
                                                    <label>Persen</label>
                                                    <input required type="number" name="percent"
                                                        placeholder="Persen..." class="form-control"
                                                        value="{{ $value->percent }}">
                                                </div>
                                                <div class="modal-footer border-top-0">
                                                    <button type="button" class="btn btn-success"
                                                        data-bs-dismiss="modal">CLOSE</button>
                                                    <button type="submit" class="btn btn-warning">SIMPAN</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- <div class="card shadow p-0 mb-3" style="background:transparent">
    <div class="card-header bg-white text-warning d-flex justify-content-between">
        <b class="text-success">Daftar Harga Emas Hari Ini Emas Italy (ITY)</b>
        <div>
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                data-bs-target="#addPatternModal">
                <i class="fa fa-plus"></i>
            </button>
        </div>
    </div>
    <div class="table-responsive text-center text-warning d-flex text-nowrap">
        <table class="table">
            <thead class="table-warning">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kadar</th>
                    @if (Auth::user()->role == 'admin')
                        <th>Harga</th>
                    @endif
                    <th>Harga Jual Pergram</th>
                    @if (Auth::user()->role == 'admin')
                        <th>Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($Pattern as $value)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $value->name }}</td>
                        <td>{{ $value->kadar }}</td>
                        @if (Auth::user()->role == 'admin')
                            <td>{{ $value->price }}</td>
                        @endif
                        <td>{{ ($value->price * $value->percent) / 100 }}</td>
                        @if (Auth::user()->role == 'admin')
                            <td>
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editPatternModal-{{ $value->id }}">
                                    <i class="fa fa-edit"></i>
                                </button>
                                <div class="modal fade" id="editPatternModal-{{ $value->id }}" tabindex="-1"
                                    aria-labelledby="editPatternModal-{{ $value->id }}Label" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('pattern.update', $value->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-content text-warning">
                                                <div class="modal-header border-bottom-0">
                                                    <h1 class="modal-title fs-5" id="addPatternModalLabel">
                                                        Update
                                                        Pattern</h1>
                                                </div>
                                                <div style="text-align: left" class="modal-body border-bottom-0">
                                                    <label>Nama</label>
                                                    <input required type="text" name="name" placeholder="Name..."
                                                        class="form-control" value="{{ $value->name }}">
                                                    <label>Kadar</label>
                                                    <input required type="text" name="kadar" placeholder="kadar..."
                                                        class="form-control" value="{{ $value->kadar }}">
                                                    <label>Harga</label>
                                                    <input required type="number" name="price" placeholder="Harga..."
                                                        class="form-control" value="{{ $value->price }}">
                                                    <label>Persen</label>
                                                    <input required type="number" name="percent"
                                                        placeholder="Persen..." class="form-control"
                                                        value="{{ $value->percent }}">
                                                </div>
                                                <div class="modal-footer border-top-0">
                                                    <button type="button" class="btn btn-success"
                                                        data-bs-dismiss="modal">CLOSE</button>
                                                    <button type="submit" class="btn btn-warning">SIMPAN</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div> --}}

{{-- <div class="card shadow p-0 mb-3" style="background:transparent">
    <div class="card-header bg-white text-warning d-flex justify-content-between">
        <b class="text-success">Daftar Harga Emas Hari Ini Emas Premium (BAA)</b>
        <div>
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                data-bs-target="#addPatternModal">
                <i class="fa fa-plus"></i>
            </button>
        </div>
    </div>
    <div class="table-responsive text-center text-warning d-flex text-nowrap">
        <table class="table">
            <thead class="table-warning">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kadar</th>
                    @if (Auth::user()->role == 'admin')
                        <!-- <th>Persen</th> -->
                        <th>Harga</th>
                    @endif
                    <th>Harga Jual Pergram</th>
                    @if (Auth::user()->role == 'admin')
                        <th>Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($Pattern as $value)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $value->name }}</td>
                        <td>{{ $value->kadar }}</td>
                        @if (Auth::user()->role == 'admin')
                            <td>{{ $value->price }}</td>
                        @endif
                        <td>{{ ($value->price * $value->percent) / 100 }}</td>
                        @if (Auth::user()->role == 'admin')
                            <td>
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editPatternModal-{{ $value->id }}">
                                    <i class="fa fa-edit"></i>
                                </button>
                                <div class="modal fade" id="editPatternModal-{{ $value->id }}" tabindex="-1"
                                    aria-labelledby="editPatternModal-{{ $value->id }}Label" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('pattern.update', $value->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-content text-warning">
                                                <div class="modal-header border-bottom-0">
                                                    <h1 class="modal-title fs-5" id="addPatternModalLabel">
                                                        Update
                                                        Pattern</h1>
                                                </div>
                                                <div style="text-align: left" class="modal-body border-bottom-0">
                                                    <label>Nama</label>
                                                    <input required type="text" name="name" placeholder="Name..."
                                                        class="form-control" value="{{ $value->name }}">
                                                    <label>Kadar</label>
                                                    <input required type="text" name="kadar" placeholder="kadar..."
                                                        class="form-control" value="{{ $value->kadar }}">
                                                    <label>Harga</label>
                                                    <input required type="number" name="price" placeholder="Harga..."
                                                        class="form-control" value="{{ $value->price }}">
                                                    <label>Persen</label>
                                                    <input required type="number" name="percent"
                                                        placeholder="Persen..." class="form-control"
                                                        value="{{ $value->percent }}">
                                                </div>
                                                <div class="modal-footer border-top-0">
                                                    <button type="button" class="btn btn-success"
                                                        data-bs-dismiss="modal">CLOSE</button>
                                                    <button type="submit" class="btn btn-warning">SIMPAN</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div> --}}
