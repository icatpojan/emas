@extends('layouts.app')
@section('content')
    <div class="container-fluid">
        <form action="{{ route('finance.create') }}" method="post">
            @csrf
            <div class="card mb-2 shadow p-2">
                <div class="input-group">
                    <input type="text" placeholder="input keterangan" name="keterangan" class="form-control" required>
                    <input type="number" placeholder="input jumlah" name="value" class="form-control" required>
                    <select id="typeSelect" name="type" class="form-control" required>
                        <option value="">Pilih</option>
                        <option value="in">Pemasukan</option>
                        <option value="out">Pengeluaran</option>
                    </select>
                   <input type="file" name="image" id="imageInput" class="form-control">
                    <button class="btn btn-primary" type="submit">SUBMIT</button>
                </div>
            </div>
        </form>
        <div class="card shadow">
            <div class="table-responsive text-center text-warning">
                <table class="table">
                    <thead class="table-warning">
                        <tr>
                            <th>No</th>
                            <th>Keterangan</th>
                            <th>Uang masuk</th>
                            <th>Uang keluar</th>
                            <th>Gambar</th>
                            <th>Saldo</th>
                            <th>Tanggal</th>
                            {{-- <th>Action</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Finance as $value)
                            @if ($value->type == 'in')
                                <tr class="table-primary">
                                @else
                                <tr class="table-danger">
                            @endif
                            <td>{{ $value->id }}</td>
                            <td>{{ $value->keterangan }}</td>
                            @if ($value->type == 'in')
                                <td>{{ number_format($value->value) }}</td>
                                <td>{{ '-' }}</td>
                            @else
                                <td>{{ '-' }}</td>
                                <td>{{ number_format($value->value) }}</td>
                            @endif
                            <td><img width="70" src="{{ asset('/img/finance'. $value->image) }}" alt=""></td>
                            <td>{{ number_format($value->saldo) }}</td>
                            <td>{{ $value->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-between p-2">
                    {{ $Finance->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    $(document).ready(function() {
        // Sembunyikan input file awalnya
        $('#imageInput').hide();

        // Tangkap perubahan pada dropdown
        $('#typeSelect').change(function() {
            // Jika jenis adalah 'Pengeluaran', tampilkan input file
            if ($(this).val() === 'out') {
                $('#imageInput').show();
            } else {
                // Jika bukan, sembunyikan dan kosongkan input file
                $('#imageInput').hide();
                $('#imageInput').val('');
            }
        });
    });
</script>
@endsection
