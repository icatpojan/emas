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
                            <label class="col-sm-3 text-success col-form-label">Nota :</label>
                            <div class="col-sm-9">
                                <input type="file" class="form-control mt-2" name="images[]" multiple>
                            </div>
                        </div>
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            <div class="accordion-item border-bottom-0 bg-transparent">
                                <h2 class="accordion-header" id="flush-headingOne">
                                    <button class="accordion-button collapsed border rounded mt-2" style="height:38px"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne"
                                        aria-expanded="false" aria-controls="flush-collapseOne">
                                        Gaji
                                    </button>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        @foreach ($User as $value)
                                            <label>{{ $value->username }} :</label>
                                            <input required type="text" type="number"
                                                name="gaji[{{ $value->username }}]" value="0"
                                                class="form-control">
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item border-bottom-0 bg-transparent">
                                <h2 class="accordion-header" id="flush-headingThree">
                                    <button class="accordion-button collapsed border rounded mt-2" style="height:38px"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive"
                                        aria-expanded="false" aria-controls="flush-collapseFive">
                                        Bonus
                                    </button>
                                </h2>
                                <div id="flush-collapseFive" class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        @foreach ($User as $value)
                                            <label>{{ $value->username }} :</label>
                                            <input required type="text" type="number"
                                                name="bonus[{{ $value->username }}]" value="0"
                                                class="form-control">
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item border-bottom-0 bg-transparent">
                                <h2 class="accordion-header" id="flush-headingThree">
                                    <button class="accordion-button collapsed border rounded mt-2" style="height:38px"
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseThree" aria-expanded="false"
                                        aria-controls="flush-collapseThree">
                                        Komisi
                                    </button>
                                </h2>
                                <div id="flush-collapseThree" class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        @foreach ($User as $value)
                                            <label>{{ $value->username }} :</label>
                                            <input required type="text" type="number"
                                                name="komisi[{{ $value->username }}]" value="0"
                                                class="form-control">
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item border-bottom-0 bg-transparent">
                                <h2 class="accordion-header" id="flush-headingSixTeen">
                                    <button class="accordion-button collapsed border rounded mt-2" style="height:38px"
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseSixTeen" aria-expanded="false"
                                        aria-controls="flush-collapseSixTeen">
                                        Sembako
                                    </button>
                                </h2>
                                <div id="flush-collapseSixTeen" class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingSixTeen" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <button type="button" onclick="addSembako()"
                                            class="w-100 btn btn-primary btn-sm"><i class="fa fa-plus"></i></button>
                                        <div id="rowSembako">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item border-bottom-0 bg-transparent">
                                <h2 class="accordion-header" id="flush-headingTwo">
                                    <button class="accordion-button collapsed border rounded mt-2" style="height:38px"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo"
                                        aria-expanded="false" aria-controls="flush-collapseTwo">
                                        Produk Tunai
                                    </button>
                                </h2>
                                <div id="flush-collapseTwo" class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <button type="button" onclick="addTunai()"
                                            class="w-100 btn btn-primary btn-sm"><i class="fa fa-plus"></i></button>
                                        <div id="rowTunai">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item border-bottom-0 bg-transparent">
                                <h2 class="accordion-header" id="flush-headingThree">
                                    <button class="accordion-button collapsed border rounded mt-2" style="height:38px"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour"
                                        aria-expanded="false" aria-controls="flush-collapseFour">
                                        Bayar Suplier
                                    </button>
                                </h2>
                                <div id="flush-collapseFour" class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <button type="button" onclick="addSupplier()"
                                            class="btn btn-primary btn-sm w-100"><i class="fa fa-plus"></i></button>
                                        <div id="rowSupplier">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 mt-2">SUBMIT</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
