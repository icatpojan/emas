@extends('layouts.app')
@section('content')
    <style>
        .image-modal {
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .image-modal img {
            max-width: 80%;
            max-height: 80%;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        .table-wrapper {
            max-height: 500px;
            overflow: auto;
        }

        .table-wrapper thead {
            position: sticky;
            top: 0;
            background-color: #f5f5f5;
            z-index: 1;
        }
    </style>
    <div class="container-fluid">
        <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('category.create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-body border-bottom-0">
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label class="mb-2">Nama :</label>
                                </div>
                                <div class="col-md-9">
                                    <input required type="text" name="name" placeholder="" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label class="mb-2">Berat :</label>
                                </div>
                                <div class="col-md-9">
                                    <input required type="text" name="berat" placeholder="" class="form-control"
                                        value="0">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label class="mb-2">Tipe :</label>
                                </div>
                                <div class="col-md-9">
                                    <select name="type_id" class="form-control" required>
                                        <option value="">Pilih Tipe</option>
                                        @foreach ($Type as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label class="mb-2">Kategori :</label>
                                </div>
                                <div class="col-md-9">
                                    <select name="pattern_id" class="form-control" required>
                                        <option value="">Pilih Tipe</option>
                                        @foreach ($Pattern as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label class="mb-2">Kadar :</label>
                                </div>
                                <div class="col-md-9">
                                    <input required type="text" name="karat" placeholder="" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label class="mb-2">Barcode :</label>
                                </div>
                                <div class="col-md-9">
                                    <input type="text" name="code" placeholder="" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label class="mb-2">Pabrik :</label>
                                </div>
                                <div class="col-md-9">
                                    <input type="text" name="vendor" placeholder="" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label class="mb-2">gambar :</label>
                                </div>
                                <div class="col-md-9">
                                    <input type="file" name="image" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">CLOSE</button>
                            <button type="submit" class="btn btn-warning">SIMPAN</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col mt-2">
                <div class="input-group">
                    <input class="form-control shadow mb-2" type="text" id="searchInput" onkeyup="getData()"
                        placeholder="Cari barcode lama">
                    <input class="form-control shadow mb-2" type="text" id="searchInput2" onkeyup="getData()"
                        placeholder="Cari barcode baru">
                    <input class="form-control shadow mb-2" type="text" id="searchLevel" onkeyup="getData()"
                        placeholder="Cari level...">
                    <input class="form-control shadow mb-2" type="text" id="searchBerat" onkeyup="getData()"
                        placeholder="Cari berat...">
                    <input class="form-control shadow mb-2" type="text" id="searchName" onkeyup="getData()"
                        placeholder="Cari jenis...">
                </div>
                <div class="table-responsive">
                    <table class="table text-nowrap">
                        <thead style="border-bottom: none">
                            <tr style="border-bottom: none">
                                <th style="border-bottom: none">
                                    <div class="card p-2 shadow text-center">
                                        <div class="card-header bg-white bold text-success border-bottom-0">
                                            <b>ada</b>
                                            <br>
                                            <div id="adaaja" style="font-size:30px"></div>
                                        </div>
                                    </div>
                                </th>
                                <th style="border-bottom: none">
                                    <div class="card p-2 shadow text-center">
                                        <div class="card-header bg-white bold text-warning border-bottom-0">
                                            <b>disimpan</b>
                                            <br>
                                            <div id="disimpan" style="font-size:30px"></div>
                                        </div>
                                    </div>
                                </th>
                                <th style="border-bottom: none">
                                    <div class="card p-2 shadow text-center">
                                        <div class="card-header bg-white bold text-danger border-bottom-0">
                                            <b>terjual</b>
                                            <br>
                                            <div id="terjual" style="font-size:30px"></div>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="card shadow p-0" style="background:transparent">
                    <div class="table-responsive text-center text-warning table-wrapper">
                        <table class="table scrollable">
                            <thead class="table-warning">
                                <tr>
                                    <th>No</th>
                                    <th>Jenis</th>
                                    {{-- <th>Tipe</th>
                                <th>Category</th> --}}
                                    <th>Berat</th>
                                    <th>Kadar</th>
                                    <th>Level</th>
                                    <th>Persen</th>
                                    <th>Produk</th>
                                    <th>Pabrik</th>
                                    <th>Kode Lama</th>
                                    <th>Kode Baru</th>
                                    <th>Gambar</th>
                                    <th><small>Warna</small></th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="categoryTableBody">
                                <tr>
                                    <td colspan="15">
                                        <h5>.......</h5>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function enlargeImage(imageUrl) {
            var imageModal = document.createElement('div');
            imageModal.className = 'image-modal';

            var enlargedImg = document.createElement('img');
            enlargedImg.src = '/img/' + imageUrl;

            imageModal.appendChild(enlargedImg);
            document.body.appendChild(imageModal);

            imageModal.addEventListener('click', function() {
                imageModal.remove();
            });
        }
    </script>
    <script>
        // $(document).ready(function() {
        $(document).on('click', '.update-button', function() {
            var row = $(this).closest('tr');
            var id = $(this).data('id');

            // Mengubah setiap kolom input menjadi input field yang dapat diedit
            // row.find('.edit-field').each(function() {
            //     var value = $(this).val();
            //     $(this).replaceWith('<input class="form-control edit-field" name="' + $(this)
            //         .attr('name') +
            //         '" value="' + value + '">');
            // });

            // Mengirim permintaan AJAX untuk memperbarui data
            var searchValue = $(this).val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '/update3/' +
                    id, // Ganti dengan URL yang sesuai untuk pembaruan data di Laravel
                method: 'POST',
                data: row.find('input.edit-field').serialize(),
                success: function(response) {
                    // Tindakan setelah pembaruan berhasil, jika diperlukan
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        timerProgressBar: true,
                        icon: 'success',
                        title: 'Data berhasil diperbarui',
                        showConfirmButton: false,
                        timer: 1000
                    })
                    console.log('Data berhasil diperbarui');
                },
                error: function(xhr, status, error) {
                    // Tindakan jika terjadi kesalahan saat pembaruan
                    console.log('Terjadi kesalahan saat memperbarui data');
                }
            });
        });

        getData();

        function getData() {
            Swal.fire({
                toast: true,
                position: 'top-end',
                timerProgressBar: true,
                icon: 'warning',
                title: 'mengambil data',
                showConfirmButton: false,
                timer: 5000
            })

            var searchValue = $('#searchInput').val();
            var searchValue2 = $('#searchName').val();
            var searchValue3 = $('#searchBerat').val();
            var searchValue4 = $('#searchInput2').val();
            var searchValue5 = $('#searchLevel').val();
            // Mendapatkan CSRF token dari meta tag
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    search: searchValue,
                    name: searchValue2,
                    berat: searchValue3,
                    level: searchValue5,
                    search2: searchValue4
                },
                url: '/get-data-emas',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    var tbody = '';
                    $('#adaaja').html(response.ada)
                    $('#disimpan').html(response.disimpan)
                    $('#terjual').html(response.terjual)
                    $.each(response.categories, function(index, value) {
                        var statusClass = '';
                        if (value.status == 'ADA') {
                            statusClass = 'table-success'
                        } else if (value.status == 'DISIMPAN') {
                            statusClass = 'table-warning'
                        } else if (value.status == 'TIDAK ADA') {
                            statusClass = 'table-white'
                        } else {
                            statusClass = 'table-danger';
                        }

                        tbody += '<tr class="' + statusClass + '">' +
                            '<td>' + (index + 1) + '</td>' +
                            '<td><input class="form-control edit-field border-collapse: collapse;" name="name" value="' +
                            (value.name ? value.name : '0') + '"></td>' +
                            // '<td>' + (value.type ? value.type.name : '0') + '</td>' +
                            // '<td>' + (value.pattern ? value.pattern.name : '0') + '</td>' +
                            '<td><input class="form-control edit-field" name="berat" value="' +
                            (value.berat ? value.berat : '0') + '"></td>' +
                            '<td><input class="form-control edit-field" name="karat" value="' +
                            (value.karat ? value.karat : '0') + '"></td>' +
                            '<td><input class="form-control edit-field" name="level" value="' +
                            (value.level ? value.level : '0') + '"></td>' +
                            '<td><input class="form-control edit-field" name="persen" value="' +
                            (value.persen ? value.persen : '0') + '"></td>' +
                            '<td><input class="form-control edit-field" name="produk" value="' +
                            (value.produk ? value.produk : '0') + '"></td>' +
                            '<td><input class="form-control edit-field" name="vendor" value="' +
                            (value.vendor ? value.vendor : '0') + '"></td>' +
                            '<td><input class="form-control edit-field" name="code" value="' +
                            (value.code ? value.code : '0') + '"></td>' +
                            '<td><input type="text" class="form-control edit-field" name="codebaru" value="' +
                            (value.codebaru ? value.codebaru : '0') + '"></td>' +
                            '<td>' +
                            `<a href="#" onclick="enlargeImage('${value.image}')">` +
                            '<img id="myImage" src="img/' + value.image + '" alt="" width="100">' +
                            '</a>' +
                            '</td>' +
                            '<td><input class="form-control edit-field" name="warna" value="' +
                            (value.warna ? value.warna : '0') + '"></td>' +
                            '<td><button class="form-control btn btn-primary update-button" data-id="' +
                            value.id + '">Update</button></td>' +
                            '</tr>';
                    });

                    // Memasukkan tbody yang dibangun ke dalam elemen dengan ID "categoryTableBody"
                    $('#categoryTableBody').html(tbody);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }
        // });
    </script>
@endsection
