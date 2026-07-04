<!-- FILTER BUKU BESAR -->
<div class="modal fade" id="filter_pembelian" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Filter Laporan Pembelian</h4>
      </div>
      <div class="modal-body">
        <div class="nav-tabs-custom col-md-12">
          <ul class="nav nav-tabs">
            <li><a href="#bmtab1" data-toggle="tab" aria-expanded="false"> Tanggal</a></li>
            <li><a href="#bmtab2" data-toggle="tab" aria-expanded="false"> Status BL</a></li>
            <li><a href="#bmtab3" data-toggle="tab" aria-expanded="false"> Kategori</a></li>
            <li><a href="#bmtab4" data-toggle="tab" aria-expanded="false"> Jenis</a></li>
            <li><a href="#bmtab5" data-toggle="tab" aria-expanded="false"> Merk</a></li>
            <li><a href="#bmtab6" data-toggle="tab" aria-expanded="false"> Produk</a></li>
            <li><a href="#bmtab7" data-toggle="tab" aria-expanded="false"> Gudang</a></li>
            <li><a href="#bmtab8" data-toggle="tab" aria-expanded="false"> Supplier</a></li>
            <li><a href="#bmtab9" data-toggle="tab" aria-expanded="false"> Tipe Pembayaran</a></li>
            <li><a href="#bmtab10" data-toggle="tab" aria-expanded="false"> Detail Ref KB</a></li>
            <li><a href="#bmtab11" data-toggle="tab" aria-expanded="false"> Status KB</a></li>
            <li><a href="#bmtab12" data-toggle="tab" aria-expanded="false"> Status Bayar KB</a></li>
            <li><a href="#bmtab13" data-toggle="tab" aria-expanded="false"> Pembelian</a></li>
            <li><a href="#bmtab14" data-toggle="tab" aria-expanded="false"> Retur Beli</a></li>
            <li><a href="#bmtab15" data-toggle="tab" aria-expanded="false"> Tipe Supplier</a></li>
	    <li><a href="#bmtab16" data-toggle="tab" aria-expanded="false"> Status Retur</a></li>

          </ul>
          <div class="tab-content bg">
            <div class="tab-pane" id="bmtab1">
              <div class="form-group">
                <label>Tanggal</label>
                <div class="input-group">
                  <input type="text" name="bm_tgl1" id="bm_tgl1" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                  <div class="input-group-btn">
                    <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                  </div>
                  <div class="input-group-addon"> s.d. </div>
                  <input type="text" name="bm_tgl2" id="bm_tgl2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                  <div class="input-group-btn">
                    <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                  </div>
                </div>
              </div>
            </div><!-- tab 1 -->
            <!-- tab 2 -->
            <div class="tab-pane" id="bmtab2">
              <!-- filter BL -->
              <div class="panel panel-default filter_pembayaran_per_transaksi filter filter_pembayaran_rekap_harian filter_rekap_kasir filter_transaksi_jurnal_kas filter_jenis_penerimaan_pembayaran">
                <div class="panel-heading"><h3 class="panel-title">Status BL/ Pengakuan Pembelian</h3></div>
                <div class="panel-body">
                  <div class="form-group">
                    <div class="radio" style="margin: 0;">
                      <label><input type="radio" name="pm_bl" checked value="ALL"> All </label><br>
                      <label><input type="radio" name="pm_bl" value="BELUM BL"> Belum BL </label><br>
                      <label><input type="radio" name="pm_bl" value="SUDAH BL"> Sudah BL </label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- end tab 2 -->
            <!-- tab 3 -->
            <div class="tab-pane" id="bmtab3">
              <!-- filter kategori -->
              <div class="panel panel-default filter_kategori">
                <div class="panel-heading"><h3 class="panel-title">Kategori</h3></div>
                <div class="panel-body">
                  <div class="form-group">
                    <div class="radio" style="margin: 0;">
                      <label><input type="radio" id="pm_kategori_all" name="pm_kategori" checked value="ALL"> All </label><br>
                      <label><input type="radio" id="pm_kategori_hanya" name="pm_kategori" value=""> Hanya Kategori : </label>
                      <div class="input-group" style="width: 100%">
                        <div class="input-group-btn">
                          <button type="button" class="btn btn-default btn-sm" onclick="cari_kategori()" title="Cari Kategori"><i class="fa fa-search"></i></button>
                        </div>
                        <input type="text" name="pm_ktgano" id="pm_ktgano" class="form-control input-sm" readonly>
                        <div class="input-group-btn" style="width: 70%">
                          <input type="text" name="pm_ktgnm" id="pm_ktgnm" class="form-control input-sm" readonly>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="panel panel-default cari_kategori" id="cari_kategori" style="display: none;">
                <div class="panel-heading"><h3 class="panel-title">
                  <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_kategori()"><i class="fa fa-times"></i></button> Daftar Kategori</h3></div>
                  <div class="panel-body">
                    <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                      <div class="form-group">
                        <div class="col-sm-6"> 
                          <select class="form-control input-sm" name="kolom_kategori" id="kolom_kategori">
                            <option value=ktgano>Kode Kategori</option>
                            <option value=ktgnm>Kategori</option>
                            <option value=ktglock>Lock</option>
                          </select>
                        </div>
                        <div class="col-sm-6">
                          <div class="input-group input-group-sm">
                            <input type="text" placeholder="Search" name="filter_kategori" id="filter_kategori" class="form-control input-sm" onkeyup="refresh_kategori()"> 
                            <div class="input-group-btn">
                              <button class="btn btn-danger" type="button" onclick="refresh_kategori()"><i class="fa fa-refresh"></i></button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="table-responsive">
                      <table class="table table-bordered" id="tabel_kategori">
                        <thead>
                          <tr>
                            <th class="text-center">Kode Kategori</th>
                            <th class="text-center">Nama Kategori</th>
                            <th class="text-center">Locked</th>
                          </tr>
                        </thead>
                        <tbody>

                        </tbody>
                      </table>
                    </div>

                  </div>
                </div>
              </div>
              <!-- end tab 3 -->
              <!-- tab 4 -->
              <div class="tab-pane" id="bmtab4">
                <!-- filter Jenis -->
                <div class="panel panel-default filter_jenis">
                  <div class="panel-heading"><h3 class="panel-title">Jenis</h3></div>
                  <div class="panel-body">
                    <div class="form-group">
                      <div class="radio" style="margin: 0;">
                        <label><input type="radio" id="pm_jenis_all" name="pm_jenis" checked value="ALL"> All </label><br>
                        <label><input type="radio" id="pm_jenis_hanya" name="pm_jenis" value="jenis"> Hanya Jenis : </label>
                        <div class="input-group" style="width: 100%">
                          <div class="input-group-btn">
                            <button type="button" class="btn btn-default btn-sm" onclick="cari_jenis()" title="Cari jenis"><i class="fa fa-search"></i></button>
                          </div>
                          <input type="text" name="pm_JnsANo" id="pm_JnsANo" class="form-control input-sm" readonly>
                          <div class="input-group-btn" style="width: 70%">
                            <input type="text" name="pm_JnsNm" id="pm_JnsNm" class="form-control input-sm" readonly>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="panel panel-default cari_jenis" id="cari_jenis" style="display: none;">
                  <div class="panel-heading"><h3 class="panel-title">
                    <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_jenis()"><i class="fa fa-times"></i></button> Daftar Jenis</h3></div>
                    <div class="panel-body">
                      <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                        <div class="form-group">
                          <div class="col-sm-6"> 
                            <select class="form-control input-sm" name="kolom_jenis" id="kolom_jenis">
                              <option value=a.JnsANo>Kode Jenis</option>
                              <option value=a.JnsNm>Jenis</option>
                              <option value=a.JnsLock>Lock</option>
                            </select>
                          </div>
                          <div class="col-sm-6">
                            <div class="input-group input-group-sm">
                              <input type="text" placeholder="Search" name="filter_jenis" id="filter_jenis" class="form-control input-sm" onkeyup="refresh_jenis()"> 
                              <div class="input-group-btn">
                                <button class="btn btn-danger" type="button" onclick="refresh_jenis()"><i class="fa fa-refresh"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-bordered" id="tabel_jenis">
                          <thead>
                            <tr>
                              <th class="text-center">Kode Jenis</th>
                              <th class="text-center">Nama Jenis</th>
                              <th class="text-center">Locked</th>
                            </tr>
                          </thead>
                          <tbody>

                          </tbody>
                        </table>
                      </div>

                    </div>
                  </div>
                </div>
                <!-- end tab 4 -->
                <!-- tab 5 -->
                <div class="tab-pane" id="bmtab5">
                  <!-- filter Merk -->
                  <div class="panel panel-default filter_merk">
                    <div class="panel-heading"><h3 class="panel-title">Merk</h3></div>
                    <div class="panel-body">
                      <div class="form-group">
                        <div class="radio" style="margin: 0;">
                          <label><input type="radio" id="pm_merk_all" name="pm_merk" checked value="ALL"> All </label><br>
                          <label><input type="radio" id="pm_merk_hanya" name="pm_merk" value="merk"> Hanya Merk : </label>
                          <div class="input-group" style="width: 100%">
                            <div class="input-group-btn">
                              <button type="button" class="btn btn-default btn-sm" onclick="cari_merk()" title="Cari Merk"><i class="fa fa-search"></i></button>
                            </div>
                            <input type="text" name="pm_merkid" id="pm_merkid" class="form-control input-sm" readonly>
                            <input type="hidden" name="pm_MrANo" id="pm_MrANo">
                            <div class="input-group-btn" style="width: 70%">
                              <input type="text" name="pm_MrNm" id="pm_MrNm" class="form-control input-sm" readonly>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel panel-default cari_merk" id="cari_merk" style="display: none;">
                    <div class="panel-heading"><h3 class="panel-title">
                      <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_merk()"><i class="fa fa-times"></i></button> Daftar Merk</h3></div>
                      <div class="panel-body">
                        <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                          <div class="form-group">
                            <div class="col-sm-6"> 
                              <select class="form-control input-sm" name="kolom_merk" id="kolom_merk">
                                <option value="a.MrANo">Kode Merk</option>
                                <option value="a.MrNm">Merk</option>
                                <option value="a.MrLock">Lock</option>
                              </select>
                            </div>
                            <div class="col-sm-6">
                              <div class="input-group input-group-sm">
                                <input type="text" placeholder="Search" name="filter_merk" id="filter_merk" class="form-control input-sm" onkeyup="refresh_merk()"> 
                                <div class="input-group-btn">
                                  <button class="btn btn-danger" type="button" onclick="refresh_merk()"><i class="fa fa-refresh"></i></button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="table-responsive">
                          <table class="table table-bordered" id="tabel_merk">
                            <thead>
                              <tr>
                                <th class="text-center">Kode Merk</th>
                                <th class="text-center">Nama Merk</th>
                                <th class="text-center">Locked</th>
                              </tr>
                            </thead>
                            <tbody>

                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- end tab 5 -->
                  <div class="tab-pane" id="bmtab6">
                    <!-- filter Produk -->
                    <div class="panel panel-default filter_produk">
                      <div class="panel-heading"><h3 class="panel-title">Produk</h3></div>
                      <div class="panel-body">
                        <div class="form-group">
                          <div class="radio" style="margin: 0;">
                            <label><input type="radio" id="pm_produk_all" name="pm_produk" checked value="ALL"> All </label><br>
                            <label><input type="radio" id="pm_produk_hanya" name="pm_produk" value=""> Hanya Produk : </label>
                            <div class="input-group" style="width: 100%">
                              <div class="input-group-btn">
                                <button type="button" class="btn btn-default btn-sm" onclick="cari_produk()" title="Cari Produk"><i class="fa fa-search"></i></button>
                              </div>
                              <input type="text" name="pm_produkid" id="pm_produkid" class="form-control input-sm" readonly>
                              <input type="hidden" name="pm_pdano" id="pm_pdano">
                              <div class="input-group-btn" style="width: 70%">
                                <input type="text" name="pm_pdnm" id="pm_pdnm" class="form-control input-sm" readonly>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="panel panel-default cari_produk" id="cari_produk" style="display: none;">
                      <div class="panel-heading"><h3 class="panel-title">
                        <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_produk()"><i class="fa fa-times"></i></button> Daftar Produk</h3></div>
                        <div class="panel-body">
                          <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                            <div class="form-group">
                              <div class="col-sm-6"> 
                                <select class="form-control input-sm" name="kolom_produk" id="kolom_produk">
                                  <option value="p.PdANo">Kode produk</option>
                                  <option value="p.PdNm">produk</option>
                                  <option value="p.PdFormula">Formula</option>
                                  <option value="p.PdSat">Satuan</option>
                                  <option value="p.PdLock">Lock</option>
                                </select>
                              </div>
                              <div class="col-sm-6">
                                <div class="input-group input-group-sm">
                                  <input type="text" placeholder="Search" name="filter_produk" id="filter_produk" class="form-control input-sm" onkeyup="refresh_produk()"> 
                                  <div class="input-group-btn">
                                    <button class="btn btn-danger" type="button" onclick="refresh_produk()"><i class="fa fa-refresh"></i></button>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="table-responsive">
                            <table class="table table-bordered" id="tabel_produk">
                              <thead>
                                <tr>
                                  <th class="text-center">Kode produk</th>
                                  <th class="text-center">Nama produk</th>
                                  <th class="text-center">Satuan</th>
                                  <th class="text-center">Formula</th>
                                  <th class="text-center">Locked</th>
                                </tr>
                              </thead>
                              <tbody>

                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="tab-pane" id="bmtab7">
                      <!-- filter Gudang -->
                      <div class="panel panel-default filter_gudang">
                        <div class="panel-heading"><h3 class="panel-title">Gudang</h3></div>
                        <div class="panel-body">
                          <div class="form-group">
                            <div class="radio" style="margin: 0;">
                              <label><input type="radio" id="pm_gudang_all" name="pm_gudang" checked value="ALL"> All </label><br>
                              <label><input type="radio" id="pm_gudang_hanya" name="pm_gudang" value=""> Hanya Gudang : </label>
                              <div class="input-group" style="width: 100%">
                                <div class="input-group-btn">
                                  <button type="button" class="btn btn-default btn-sm" onclick="cari_gudang()" title="Cari gudang"><i class="fa fa-search"></i></button>
                                </div>
                                <input type="text" name="pm_gudangid" id="pm_gudangid" class="form-control input-sm" readonly>
                                <input type="hidden" name="pm_gdid" id="pm_gdid">
                                <div class="input-group-btn" style="width: 70%">
                                  <input type="text" name="pm_gdnm" id="pm_gdnm" class="form-control input-sm" readonly>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="panel panel-default cari_gudang" id="cari_gudang" style="display: none;">
                        <div class="panel-heading"><h3 class="panel-title">
                          <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_gudang()"><i class="fa fa-times"></i></button> Daftar Gudang</h3></div>
                          <div class="panel-body">
                            <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                              <div class="form-group">
                                <div class="col-sm-6"> 
                                  <select class="form-control input-sm" name="kolom_gudang" id="kolom_gudang">
                                    <option value="a.GdKd">Kode Gudang</option>
                                    <option value="a.GdNm">Gudang</option>
                                    <option value="a.GdLock">Lock</option>
                                  </select>
                                </div>
                                <div class="col-sm-6">
                                  <div class="input-group input-group-sm">
                                    <input type="text" placeholder="Search" name="filter_gudang" id="filter_gudang" class="form-control input-sm" onkeyup="refresh_gudang()"> 
                                    <div class="input-group-btn">
                                      <button class="btn btn-danger" type="button" onclick="refresh_gudang()"><i class="fa fa-refresh"></i></button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="table-responsive">
                              <table class="table table-bordered" id="tabel_gudang">
                                <thead>
                                  <tr>
                                    <th class="text-center">Kode gudang</th>
                                    <th class="text-center">Nama gudang</th>
                                    <th class="text-center">Locked</th>
                                  </tr>
                                </thead>
                                <tbody>

                                </tbody>
                              </table>
                            </div>

                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="bmtab8">
                        <!-- filter Supplier -->
                        <div class="panel panel-default filter_supplier">
                          <div class="panel-heading"><h3 class="panel-title">Supplier</h3></div>
                          <div class="panel-body">
                            <div class="form-group">
                              <div class="radio" style="margin: 0;">
                                <label><input type="radio" id="pm_supplier_all" name="pm_supplier" checked value="ALL"> All </label><br>
                                <label><input type="radio" id="pm_supplier_hanya" name="pm_supplier" value=""> Hanya Supplier : </label>
                                <div class="input-group" style="width: 100%">
                                  <div class="input-group-btn">
                                    <button type="button" class="btn btn-default btn-sm" onclick="cari_supplier()" title="Cari supplier"><i class="fa fa-search"></i></button>
                                  </div>
                                  <input type="text" name="pm_supplierid" id="pm_supplierid" class="form-control input-sm" readonly>
                                  <div class="input-group-btn" style="width: 70%">
                                    <input type="text" name="pm_spnm" id="pm_spnm" class="form-control input-sm" readonly>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="panel panel-default cari_supplier" id="cari_supplier" style="display: none;">
                          <div class="panel-heading"><h3 class="panel-title">
                            <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_supplier()"><i class="fa fa-times"></i></button> Daftar Supplier</h3></div>
                            <div class="panel-body">
                              <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                                <div class="form-group">
                                  <div class="col-sm-6"> 
                                    <select class="form-control input-sm" name="kolom_supplier" id="kolom_supplier">
                                      <option value=a.SpNm>Supplier</option>
                                      <option value=a.SpANo>Kode Supplier</option>
                                      <option value=a.SpAlmt>Alamat</option>
                                      <option value=a.SpLock>Lock</option>
                                    </select>
                                  </div>
                                  <div class="col-sm-6">
                                    <div class="input-group input-group-sm">
                                      <input type="text" placeholder="Search" name="filter_supplier" id="filter_supplier" class="form-control input-sm" onkeyup="refresh_supplier()"> 
                                      <div class="input-group-btn">
                                        <button class="btn btn-danger" type="button" onclick="refresh_supplier()"><i class="fa fa-refresh"></i></button>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="table-responsive">
                                <table class="table table-bordered" id="tabel_supplier">
                                  <thead>
                                    <tr>
                                      <th class="text-center">Kode Supplier</th>
                                      <th class="text-center">Nama Supplier</th>
                                      <th class="text-center">.</th>
                                      <th class="text-center">Alamat</th>
                                      <th class="text-center">Locked</th>
                                    </tr>
                                  </thead>
                                  <tbody>

                                  </tbody>
                                </table>
                              </div>

                            </div>
                          </div>
                        </div>
                        <!-- end supplier -->
                        <!-- tab 9 -->
                        <div class="tab-pane" id="bmtab9">
                          <!-- filter Tipe Bayar -->
                          <div class="panel panel-default filter_tipe">
                            <div class="panel-heading"><h3 class="panel-title">Tipe Bayar</h3></div>
                            <div class="panel-body">
                              <div class="form-group">
                                <div class="radio" style="margin: 0;">
                                  <label><input type="radio" id="pm_tbyr_all" name="pm_tbyr" checked value="ALL"> All </label><br>
                                  <label><input type="radio" id="pm_tbyr_hanya" name="pm_tbyr" value=""> Hanya Tipe Bayar : </label>
                                  <div class="input-group" style="width: 100%">
                                    <div class="input-group-btn">
                                      <button type="button" class="btn btn-default btn-sm" onclick="pmcari_tipe()" title="Cari Tipe"><i class="fa fa-search"></i></button>
                                    </div>
                                    <input type="text" name="pm_tipe" id="pm_tipe" class="form-control input-sm" readonly>
                                    <div class="input-group-btn" style="width: 70%">
                                      <input type="text" name="pm_tipenm" id="pm_tipenm" class="form-control input-sm" readonly>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="panel panel-default cari_tipe" id="cari_tipe" style="display: none;">
                            <div class="panel-heading"><h3 class="panel-title">
                              <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="pmclose_tipe()"><i class="fa fa-times"></i></button> Daftar Tipe Bayar</h3></div>
                              <div class="panel-body">
                                <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                                  <div class="form-group">
                                    <div class="col-sm-6"> 
                                      <select class="form-control input-sm" name="kolom_tipe" id="kolom_tipe" onchange="pmrefresh_tipe()">
                                        <option value=a.TBANo>Kode Tipe Bayar</option>
                                        <option selected value=a.TBKd>Tipe Bayar</option>
                                        <option value=a.TBKet>Keterangan</option>
                                        <option value=a.TBLock>Lock</option>
                                      </select>
                                    </div>
                                    <div class="col-sm-6">
                                      <div class="input-group input-group-sm">
                                        <input type="text" placeholder="Search" name="filter_tipe" id="filter_tipe" class="form-control input-sm" onkeyup="pmrefresh_tipe()"> 
                                        <div class="input-group-btn">
                                          <button class="btn btn-danger" type="button" onclick="pmrefresh_tipe()"><i class="fa fa-refresh"></i></button>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="table-responsive">
                                  <table class="table table-bordered" id="tabel_tipe">
                                    <thead>
                                      <tr>
                                        <th class="text-center">Kode Tipe Bayar</th>
                                        <th class="text-center">Tipe Bayar</th>
                                        <th class="text-center">Keterangan</th>
                                        <th class="text-center">Locked</th>
                                      </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                  </table>
                                </div>

                              </div>
                            </div>
                          </div>
                          <!-- end tab 9 -->
                          <div class="tab-pane" id="bmtab10">
                            <div class="panel panel-default">
                              <div class="panel-heading"><h3 class="panel-title">Detail Ref KB</h3></div>
                              <div class="panel-body">
                                <div class="form-group">
                                  <label>TGL Keseluruhan</label>
                                  <div class="input-group">
                                    <input onchange="set_tglpem1(this.value)" type="text" name="bm_tglall" id="bm_tglall" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                                    <div class="input-group-btn">
                                      <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                                    </div>
                                    <div class="input-group-addon"> s.d. </div>
                                    <input onchange="set_tglpem2(this.value)" type="text" name="bm_tglall2" id="bm_tglall2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                                    <div class="input-group-btn">
                                      <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="control-label col-sm-4 text-left"> <input checked type="checkbox" id="pm_refbm" name="pm_refbm" value="ok"> BL ref BM (PO Putus)</label>
                                  <div class="col-md-8">
                                    <div class="input-group">
                                      <input type="text" name="pm_tglblbm1" id="pm_tglblbm1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                      <div class="input-group-btn">
                                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                      </div>
                                      <div class="input-group-addon"> s.d. </div>
                                      <input type="text" name="pm_tglblbm2" id="pm_tglblbm2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                      <div class="input-group-btn">
                                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="control-label col-sm-4 text-left"><input checked type="checkbox" id="pm_refso" name="pm_refso" value="ok">  BL ref SO</label>
                                  <div class="col-md-8">
                                    <div class="input-group">
                                      <input type="text" name="pm_tgl_refso1" id="pm_tgl_refso1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                      <div class="input-group-btn">
                                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                      </div>
                                      <div class="input-group-addon"> s.d. </div>
                                      <input type="text" name="pm_tgl_refso2" id="pm_tgl_refso2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                      <div class="input-group-btn">
                                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="control-label col-sm-4 text-left"><input checked type="checkbox" id="pm_blkon" name="pm_blkon" value="ok">  BL .</label>
                                  <div class="col-md-8">
                                    <div class="input-group">
                                      <input type="text" name="pm_tgl_blkon1" id="pm_tgl_blkon1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                      <div class="input-group-btn">
                                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                      </div>
                                      <div class="input-group-addon"> s.d. </div>
                                      <input type="text" name="pm_tgl_blkon2" id="pm_tgl_blkon2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                      <div class="input-group-btn">
                                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="control-label col-sm-4 text-left"><input checked type="checkbox" id="pm_retb" name="pm_retb" value="ok"> Retur Beli (SDH BK)</label>
                                  <div class="col-md-8">
                                    <div class="input-group">
                                      <input type="text" name="pm_tgl_retb1" id="pm_tgl_retb1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                      <div class="input-group-btn">
                                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                      </div>
                                      <div class="input-group-addon"> s.d. </div>
                                      <input type="text" name="pm_tgl_retb2" id="pm_tgl_retb2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                      <div class="input-group-btn">
                                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                              </div>
                            </div>
                          </div>
                          <!-- tab 10 -->
                          <div class="tab-pane" id="bmtab11">
                            <div class="panel panel-default">
                              <div class="panel-heading"><h3 class="panel-title">Status Kontrabon</h3></div>
                              <div class="panel-body form-horizontal">
                                <div class="form-group">
                                  <div class="radio" style="margin: 0;">
                                    <label><input type="radio" name="pm_kb" checked value="ALL"> All </label><br>
                                    <label><input type="radio" name="pm_kb" value="BELUM"> Belum Kontrabon </label><br>
                                    <label><input type="radio" name="pm_kb" value="SUDAH"> Sudah Kontrabon </label>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label class="control-label col-sm-2 text-left">
                                    <input type="checkbox" name="cek_tglkb" value="Y">Tanggal KB
                                  </label>
                                  <div class="col-sm-5">
                                    <div class="input-group">
                                      <input type="text" name="pm_tglkb1" id="pm_tglkb1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                      <div class="input-group-addon" style="border: 1px solid"> s.d. </div>
                                      <input type="text" name="pm_tglkb2" id="pm_tglkb2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- tab 11 -->
                          <div class="tab-pane" id="bmtab12">
                            <div class="panel panel-default">
                              <div class="panel-heading"><h3 class="panel-title">Status Bayar Kontrabon</h3></div>
                              <div class="panel-body">
                                <div class="form-group">
                                  <div class="radio" style="margin: 0;">
                                    <label><input type="radio" name="pm_byr_kb" checked value="ALL"> All </label><br>
                                    <label><input type="radio" name="pm_byr_kb" value="BELUM LUNAS"> Belum Lunas </label><br>
                                    <label><input type="radio" name="pm_byr_kb" value="SUDAH LUNAS"> Sudah Lunas </label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- tab 12 -->
                          <div class="tab-pane" id="bmtab13">
                            <div class="panel panel-default sumber">
                              <div class="panel-heading"><h3 class="panel-title">Sumber Data</h3></div>
                              <div class="panel-body">
                                <div class="form-group">
                                  <div class="radio" style="margin: 0;">
                                    <label><input checked type="checkbox" name="pm_bm" id="pm_bm" value="B"> BM dari PO </label><br>
                                    <label><input type="checkbox" name="pm_so" id="pm_so" value="P"> BL dari PO ref SO </label>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel panel-default bl">
                              <div class="panel-heading"><h3 class="panel-title">Pembelian</h3></div>
                              <div class="panel-body">
                                <div class="form-group">
                                  <div class="radio" style="margin: 0;">
                                    <label><input type="radio" name="pm_stbl" checked value="ALL"> All </label><br>
                                    <label><input type="radio" name="pm_stbl" value="BELUM"> Belum BL </label><br>
                                    <label><input type="radio" name="pm_stbl" value="SUDAH"> Sudah BL </label>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label>Status .</label>
                                  <select class="form-control" name="pm_stkonsi" id="pm_stkonsi">
                                    <option value="ALL">Semua</option>
                                    <option value="Y">Ya</option>
                                    <option value="N">Tidak</option>
                                  </select>
                                </div>
                              </div>
                            </div>
                            <div class="panel panel-default bm">
                              <div class="panel-heading"><h3 class="panel-title">Status BM</h3></div>
                              <div class="panel-body">
                                <div class="form-group">
                                  <div class="radio" style="margin: 0;">
                                    <label><input type="radio" name="pm_stbm" checked value="ALL"> All </label><br>
                                    <label><input type="radio" name="pm_stbm" value="BELUM"> Belum BM </label><br>
                                    <label><input type="radio" name="pm_stbm" value="SUDAH"> Sudah BM </label>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="panel panel-default bm">
                              <div class="panel-heading"><h3 class="panel-title">Status APROVED</h3></div>
                              <div class="panel-body">
                                <div class="form-group">
                                  <div class="radio" style="margin: 0;">
                                    <label><input type="radio" name="pm_stapp" checked value="ALL"> All </label><br>
                                    <label><input type="radio" name="pm_stapp" value="APROVE"> Status Aproved </label><br>
                                    <label><input type="radio" name="pm_stapp" value="BELUMAPPROVE"> Status Belum Aproved </label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- tab 13 -->
                          <div class="tab-pane" id="bmtab14">
                            <div class="panel panel-default">
                              <div class="panel-heading"><h3 class="panel-title">Status BK Retur Beli</h3></div>
                              <div class="panel-body">
                                <div class="form-group">
                                  <div class="radio" style="margin: 0;">
                                    <label><input type="radio" name="pm_bk" checked value="ALL"> All </label><br>
                                    <label><input type="radio" name="pm_bk" value="BELUM"> Belum BK </label><br>
                                    <label><input type="radio" name="pm_bk" value="SUDAH"> Sudah BK </label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- tab 14 retur -->
                          <div class="tab-pane" id="bmtab15">
                            <div class="panel panel-default">
                              <div class="panel-heading"><h3 class="panel-title">Tipe Supplier</h3></div>
                              <div class="panel-body">
                                <div class="form-group">
                                  <div class="radio" style="margin: 0;">
                                    <label><input type="radio" name="tipe_supplier" checked value="ALL"> All </label><br>
                                    <label><input type="radio" name="tipe_supplier" value="N"> Putus </label><br>
                                    <label><input type="radio" name="tipe_supplier" value="Y"> . </label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- tab 15 putus . -->
			<div class="tab-pane" id="bmtab16">
                            <div class="panel panel-default">
                              <div class="panel-heading"><h3 class="panel-title">Status Retur</h3></div>
                              <div class="panel-body form-horizontal">
                                <div class="form-group">
                                  <div class="radio" style="margin: 0;">
                                    <label><input type="radio" name="pm_bk_retur" checked value="ALL"> All </label><br>
                                    <label><input type="radio" name="pm_bk_retur" value="RETUR"> Retur </label><br>
                                    <label><input type="radio" name="pm_bk_retur" value="RETUR."> Retur .</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>


                        </div>
                      </div><!-- tab -->

                    </div><!-- modal body-->
                    <div class="modal-footer">
                      <button onclick="pembelian()" type="button" class="btn btn-danger" data-dismiss="modal"> Tampilkan</button>
                    </div>
                  </div>
                </div>
              </div>

              <script type="text/javascript">
    // filter kategori
    function cari_kategori() {
      $('#filter_pembelian .filter_kategori').hide();
      $('#filter_pembelian .cari_kategori').show();
    }
    function close_kategori() {
      $('#filter_pembelian .filter_kategori').show();
      $('#filter_pembelian .cari_kategori').hide();
    }
    function refresh_kategori() {
      $.ajax({
        url: site+"kategori/cari_kategori",
        type: "post",
        data: {'q':$('#filter_pembelian #filter_kategori').val(), 'kolom':$('#filter_pembelian #kolom_kategori').val()}
      })
      .done(function (data){
        $("#filter_pembelian #tabel_kategori tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function pilih_kategori(a) {
      $('#pm_ktgnm').val($($(a).find('td')[1]).text());
      $('#pm_ktgano').val($($(a).find('td')[0]).text());
      $('#pm_kategori_hanya').prop('checked',true);
      $('#pm_kategori_hanya').val($($(a).find('td')[1]).text());
      close_kategori();
    }
    // filter jenis
    function cari_jenis() {
      $('#filter_pembelian .filter_jenis').hide();
      $('#filter_pembelian .cari_jenis').show();
    }
    function close_jenis() {
      $('#filter_pembelian .filter_jenis').show();
      $('#filter_pembelian .cari_jenis').hide();
    }
    function refresh_jenis() {
      $.ajax({
        url: site+"jenis/cari_jenis",
        type: "post",
        data: {'q':$('#filter_pembelian #filter_jenis').val(), 'kolom':$('#filter_pembelian #kolom_jenis').val()}
      })
      .done(function (data){
        $("#filter_pembelian #tabel_jenis tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function pilih_jenis(a) {
      $('#pm_JnsNm').val($($(a).find('td')[1]).text());
      $('#pm_JnsANo').val($($(a).find('td')[0]).text());
      $('#pm_jenis_hanya').prop('checked',true);
      $('#pm_jenis_hanya').val($($(a).find('td')[1]).text());
      close_jenis();
    }
      // filter merk
      function cari_merk() {
        $('#filter_pembelian .filter_merk').hide();
        $('#filter_pembelian .cari_merk').show();
      }
      function close_merk() {
        $('#filter_pembelian .filter_merk').show();
        $('#filter_pembelian .cari_merk').hide();
      }
      function refresh_merk() {
        $.ajax({
          url: site+"merek/cari_merk",
          type: "post",
          data: {'q':$('#filter_pembelian #filter_merk').val(), 'kolom':$('#filter_pembelian #kolom_merk').val()}
        })
        .done(function (data){
          $("#filter_pembelian #tabel_merk tbody").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
      function pilih_merk(a) {
        $('#pm_MrNm').val($($(a).find('td')[1]).text());
        $('#pm_merkid').val($($(a).find('td')[0]).text());
        $('#pm_merk_hanya').prop('checked',true);
        $('#pm_merk_hanya').val($($(a).find('td')[1]).text());
        close_merk();
      }
        // filter gudang
        function cari_gudang() {
          $('#filter_pembelian .filter_gudang').hide();
          $('#filter_pembelian .cari_gudang').show();
        }
        function close_gudang() {
          $('#filter_pembelian .filter_gudang').show();
          $('#filter_pembelian .cari_gudang').hide();
        }
        function refresh_gudang() {
          $.ajax({
            url: site+"gudang/cari_gudang",
            type: "post",
            data: {'q':$('#filter_pembelian #filter_gudang').val(), 'kolom':$('#filter_pembelian #kolom_gudang').val()}
          })
          .done(function (data){
            $("#filter_pembelian #tabel_gudang tbody").html(data);
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }
        function pilih_gudang(a) {
          $('#pm_gdid').val($(a).find('td>.gdid').text());
          $('#pm_gdnm').val($($(a).find('td')[1]).text());
          $('#pm_gudangid').val($($(a).find('td')[0]).text());
          $('#pm_gudang_hanya').prop('checked',true);
          $('#pm_gudang_hanya').val($($(a).find('td')[1]).text());
          close_gudang();
        }
        // filter supplier
        function cari_supplier() {
          $('#filter_pembelian .filter_supplier').hide();
          $('#filter_pembelian .cari_supplier').show();
        }
        function close_supplier() {
          $('#filter_pembelian .filter_supplier').show();
          $('#filter_pembelian .cari_supplier').hide();
        }
        function refresh_supplier() {
          $.ajax({
            url: site+"suplier/cari_supplier",
            type: "post",
            data: {'q':$('#filter_pembelian #filter_supplier').val(), 'kolom':$('#filter_pembelian #kolom_supplier').val()}
          })
          .done(function (data){
            $("#filter_pembelian #tabel_supplier tbody").html(data);
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }

        function pilih_supplier(a) {
          $('#pm_spnm').val($($(a).find('td')[1]).text());
          $('#pm_supplierid').val($($(a).find('td')[0]).text());
          $('#pm_supplier_hanya').prop('checked',true);
          $('#pm_supplier_hanya').val($($(a).find('td')[1]).text());
          close_supplier();
        }
        // filter produk
        function cari_produk() {
          $('#filter_pembelian .filter_produk').hide();
          $('#filter_pembelian .cari_produk').show();
        }
        function close_produk() {
          $('#filter_pembelian .filter_produk').show();
          $('#filter_pembelian .cari_produk').hide();
        }
        function refresh_produk() {
          $.ajax({
            url: site+"produk/cari_filter_produk",
            type: "post",
            data: {'q':$('#filter_pembelian #filter_produk').val(), 'kolom':$('#filter_pembelian #kolom_produk').val()}
          })
          .done(function (data){
            $("#filter_pembelian #tabel_produk tbody").html(data);
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }
        function pilih_produk(a) {
          $('#pm_pdnm').val($($(a).find('td')[1]).text());
          $('#pm_produkid').val($($(a).find('td')[0]).text());
          $('#pm_produk_hanya').val($($(a).find('td')[1]).text());
          $('#pm_produk_hanya').prop('checked',true);
          close_produk();
        }
        // filter produk
        function pmcari_tipe() {
          $('#filter_pembelian .filter_tipe').hide();
          $('#filter_pembelian .cari_tipe').show();
        }
        function pmclose_tipe() {
          $('#filter_pembelian .filter_tipe').show();
          $('#filter_pembelian .cari_tipe').hide();
        }
        function pmrefresh_tipe() {
          $.ajax({
            url: site+"pembayaran/pmcari_filter_tipe",
            type: "post",
            data: {'q':$('#filter_pembelian #filter_tipe').val(), 'kolom':$('#filter_pembelian #kolom_tipe').val()}
          })
          .done(function (data){
            $("#filter_pembelian #tabel_tipe tbody").html(data);
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }
        function pmpilih_tipe(a) {
          $('#pm_tipenm').val($($(a).find('td')[1]).text());
          $('#pm_tipe').val($($(a).find('td')[0]).text());
          $('#pm_tbyr_hanya').val($($(a).find('td')[1]).text());
          $('#pm_tbyr_hanya').prop('checked',true);
          pmclose_tipe();
        }
      </script>
