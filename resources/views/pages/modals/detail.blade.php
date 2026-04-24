<div class="modal fade" id="financeDetailModal" tabindex="-1" aria-labelledby="financeDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <form action="{{ route('finance.create.detail') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="" style="background:transparent">
                        <div
                            class="card-header mb-5 bg-white text-success d-flex justify-content-between border-bottom-0">
                            <b>Input Detail Keuangan</b>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Tanggal :</label>
                            <div class="col-sm-9">
                                <input class="form-control" required type="date" name="date">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Pemasukan :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="pemasukan.."
                                    class="form-control mt-2" name="debit">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Pam :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="pam..."
                                    class="form-control mt-2" name="pam">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Listrik :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="listrik..."
                                    class="form-control mt-2" name="listrik">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Laundry :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="laudry..."
                                    class="form-control mt-2" name="laudry">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">IndiHome :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="indihome..."
                                    class="form-control mt-2" name="indihome">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Pulsa :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="pulsa..."
                                    class="form-control mt-2" name="pulsa">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Iuran RW :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="rw..."
                                    class="form-control mt-2" name="rw">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Minum :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="minum..."
                                    class="form-control mt-2" name="minum">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Gaji Total :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="gaji..."
                                    class="form-control mt-2" name="gaji">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Bonus :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="bonus..."
                                    class="form-control mt-2" name="bonus">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Komisi :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="komisi..."
                                    class="form-control mt-2" name="komisi">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Sembako :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="sembako..."
                                    class="form-control mt-2" name="sembako">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Produk :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="produk..."
                                    class="form-control mt-2" name="produk">
                            </div>
                        </div>
                        <div class="mb-2 row">
                            <label class="col-sm-3 text-success col-form-label">Supplier :</label>
                            <div class="col-sm-9">
                                <input required type="number" value="0" placeholder="supplier..."
                                    class="form-control mt-2" name="supplier">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 text-success col-form-label">Nota :</label>
                            <div class="col-sm-9">
                                <input type="file" class="form-control mt-2" name="images[]" multiple>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100">SUBMIT</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
