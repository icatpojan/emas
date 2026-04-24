@extends('layouts.app')
@section('content')
    <div class="container-fluid" style="margin-top: 100px">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow p-3">
                    <div class="card-header border-bottom-0 bg-white text-success d-flex justify-content-between p-2">
                        <b>Form Pinjaman</b>
                    </div>
                    <form action="{{ route('loan.create') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <input type="hidden" class="form-control" name="user_id" value="{{ Auth::user()->id }}">
                                <div class="col">
                                    <label class="text-success">Jumlah Pinjam</label>
                                    <input required type="number" name="value" class="form-control"
                                        value="silakan isi...">
                                </div>
                                <div class="col">
                                    <label class="text-success">Jumlah Angsuran</label>
                                    <select required name="installment" class="form-control">
                                        <option value="">silakan pilih...</option>
                                        <option value="1">1 Kali</option>
                                        <option value="2">2 Kali</option>
                                        <option value="3">3 Kali</option>
                                    </select>
                                </div>
                            </div>
                            <button class="btn btn-success w-100 mt-2">Ajukan Pinjaman</button>
                        </div>
                    </form>
                </div>
                <div class="card shadow p-0 mt-2" style="background:transparent">
                    <div class="card-header bg-white text-success d-flex justify-content-between">
                        <b>Daftar Struk</b>
                    </div>
                    <div class="table-responsive text-center text-success">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Gambar</th>
                                    <th>Tipe</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($Struk as $value)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $value->date->format('d M Y') }}</td>
                                        <td>
                                            <button class="btn" data-bs-toggle="modal"
                                                data-bs-target="#imageModal{{ $value->id }}">
                                                <img src="{{ 'img/' . $value->url }}" style="width:50px">
                                            </button>
                                        </td>
                                        <td>{{ $value->type }}</td>
                                    </tr>
                                    <div class="modal fade" id="imageModal{{ $value->id }}" tabindex="-1"
                                        aria-labelledby="imageModal{{ $value->id }}Label" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-body">
                                                    <img src="{{ 'img/' . $value->url }}" style="width:100%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="p-3">{{ $Struk->links() }}</div>
            </div>
            <div class="col-md-8">
                <div class="card shadow p-0" style="background:transparent">
                    <div class="card-header bg-white text-success d-flex justify-content-between p-2">
                        <b>Daftar Angsuran</b>
                    </div>
                    <div class="table-responsive text-center text-success">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>username</th>
                                    <th>Jumlah Pinjaman</th>
                                    <th>Jumlah Angsuran</th>
                                    <th>Disetujui</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($Loan as $value)
                                    <tr class="{{ $value->verifikasi == 'yes' ? 'table-success' : 'table-primary' }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $value->user->username }}</td>
                                        <td>{{ number_format($value->value) }}</td>
                                        <td>{{ $value->installment }}</td>
                                        <td>{{ $value->verifikasi }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
