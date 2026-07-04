<!-- FILTER BUKU BESAR -->
<div class="modal fade" id="filter_pen" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Filter Laporan Penjualan</h4>
      </div>
      <div class="modal-body">
        <!-- Filter tanggal jam -->
        <div class="panel panel-default filter filter_rekap_kasir">
          <div class="panel-heading">
            <h3 class="panel-title">Tanggal dan Jam</h3>
          </div>
          <div class="panel-body">
            <div class="form-group col-sm-6">
              <label>Tanggal :</label>
              <div class="input-group ">
                <input type="text" name="pj_tgl" id="pj_tgl" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                <div class="input-group-btn">
                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-sm-6">
              <label>Jam :</label>
              <div class="input-group" style="max-width: 300px">
                <input type="text" min="0" max="24" name="pj_jam_start_1" id="pj_jam_start_1" class="form-control input-sm jam" style="padding: 6px" value="00:00">
                <span class="input-group-addon">s.d</span>
                <input type="text" min="0" max="24" name="pj_jam_start_2" id="pj_jam_start_2" class="form-control input-sm jam" style="padding: 6px" value="23:59">
              </div>
            </div>
          </div>
        </div>

        <!-- filter tanggal dari sampai -->
        <div class="panel panel-default filter_pembayaran_per_transaksi filter_pembayaran_rekap_harian filter filter_transaksi_jurnal_kas filter_transaksi_so filter_jenis_penerimaan_pembayaran">
          <div class="panel-heading">
            <h3 class="panel-title">Tanggal</h3>
          </div>
          <div class="panel-body">
            <div class="form-group col-sm-6">
              <label>Tanggal :</label>
              <div class="input-group ">
                <input type="text" name="pj_tgl_dari" id="pj_tgl_dari" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                <div class="input-group-btn">
                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-sm-6">
              <label>Sampai dengan :</label>
              <div class="input-group ">
                <input type="text" name="pj_tgl_sampai" id="pj_tgl_sampai" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                <div class="input-group-btn">
                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- filter user -->
        <div class="panel panel-default filter_pembayaran_per_transaksi filter filter_pembayaran_rekap_harian filter_rekap_kasir filter_transaksi_jurnal_kas filter_jenis_penerimaan_pembayaran">
          <div class="panel-heading">
            <h3 class="panel-title">User</h3>
          </div>
          <div class="panel-body">
            <div class="form-group">
              <div class="radio" style="margin: 0;">
                <label><input type="radio" id="pj_user_all" name="user" checked value="all"> All </label><br>
                <label><input type="radio" id="pj_user_hanya" name="user" value="user"> Hanya User : </label>
                <div class="input-group" style="width: 100%">
                  <div class="input-group-btn">
                    <button type="button" class="btn btn-default btn-sm" onclick="cari_user()" title="Cari User"><i class="fa fa-search"></i></button>
                  </div>
                  <input type="text" name="pj_usrid" id="pj_usrid" class="form-control input-sm" readonly>
                  <input type="hidden" name="pj_usrano" id="pj_usrano">
                  <div class="input-group-btn" style="width: 70%">
                    <input type="text" name="pj_usrnm" id="pj_usrnm" class="form-control input-sm" readonly>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="panel panel-default" id="cari_user" style="display: none;">
          <div class="panel-heading">
            <h3 class="panel-title">
              <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_user()"><i class="fa fa-times"></i></button> Daftar User ID
            </h3>
          </div>
          <div class="panel-body">
            <div class="col-sm-9 col-sm-offset-3 form-horizontal">
              <div class="form-group">
                <label class="control-label col-sm-5">Filter :</label>
                <div class="col-sm-7">
                  <div class="input-group">
                    <input type="text" name="filter_user" id="filter_user" class="form-control input-sm" onkeyup="refresh_user()">
                    <div class="input-group-btn"><button type="button" class="btn btn-success btn-sm" onclick="refresh_user()"><i class="fa fa-refresh"></i></button></div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-5">Locked :</label>
                <div class="col-sm-7">
                  <select class="form-control input-sm" name="lock_user" id="lock_user" onchange="refresh_user()">
                    <option value=""></option>
                    <option value="Y">Ya</option>
                    <option value="N">Tidak</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered" id="tabel_user">
                <thead>
                  <tr>
                    <th class="text-center">Kode User</th>
                    <th class="text-center">Nama User</th>
                    <th class="text-center">Kode Group</th>
                    <th class="text-center">Nama Group</th>
                    <th class="text-center">Locked</th>
                  </tr>
                </thead>
                <tbody>

                </tbody>
              </table>
            </div>

          </div>
        </div>

        <!-- filter sales -->
        <div class="panel panel-default filter_pembayaran_per_transaksi filter filter_pembayaran_rekap_harian filter_jenis_penerimaan_pembayaran filter_transaksi_so">
          <div class="panel-heading">
            <h3 class="panel-title">Sales</h3>
          </div>
          <div class="panel-body">
            <div class="form-group">
              <div class="radio" style="margin: 0;">
                <label><input type="radio" id="pj_sales_all" name="sales" checked value="all"> All </label><br>
                <label><input type="radio" id="pj_sales_hanya" name="sales" value="sales"> Hanya Sales : </label>
                <div class="input-group" style="width: 100%">
                  <div class="input-group-btn">
                    <button type="button" class="btn btn-default btn-sm" onclick="cari_sales()" title="Cari Sales"><i class="fa fa-search"></i></button>
                  </div>
                  <input type="text" name="pj_salesid" id="pj_salesid" class="form-control input-sm" readonly>
                  <input type="hidden" name="pj_saano" id="pj_saano">
                  <div class="input-group-btn" style="width: 70%">
                    <input type="text" name="pj_sanm" id="pj_sanm" class="form-control input-sm" readonly>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="panel panel-default" id="cari_sales" style="display: none;">
          <div class="panel-heading">
            <h3 class="panel-title">
              <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_sales()"><i class="fa fa-times"></i></button> Daftar Sales ID
            </h3>
          </div>
          <div class="panel-body">
            <div class="col-sm-9 col-sm-offset-3 form-horizontal">
              <div class="form-group">
                <label class="control-label col-sm-5">Filter :</label>
                <div class="col-sm-7">
                  <div class="input-group">
                    <input type="text" name="filter_sales" id="filter_sales" class="form-control input-sm" onkeyup="refresh_sales()">
                    <div class="input-group-btn"><button type="button" class="btn btn-success btn-sm" onclick="refresh_sales()"><i class="fa fa-refresh"></i></button></div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-5">Locked :</label>
                <div class="col-sm-7">
                  <select class="form-control input-sm" name="lock_sales" id="lock_sales" onchange="refresh_sales()">
                    <option value=""></option>
                    <option value="Y">Ya</option>
                    <option value="N">Tidak</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered" id="tabel_sales">
                <thead>
                  <tr>
                    <th class="text-center">Kode Sales</th>
                    <th class="text-center">Nama Sales</th>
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

        <!-- filter customer -->
        <div class="panel panel-default filter filter_transaksi_so filter_pembayaran_so_customer">
          <div class="panel-heading">
            <h3 class="panel-title">Customer</h3>
          </div>
          <div class="panel-body">
            <div class="form-group">
              <div class="radio" style="margin: 0;">
                <label><input type="radio" id="pj_customer_all" name="customer" checked value="all"> All </label><br>
                <label><input type="radio" id="pj_customer_hanya" name="customer" value="customer"> Hanya Customer : </label>
                <div class="input-group" style="width: 100%">
                  <div class="input-group-btn">
                    <button type="button" class="btn btn-default btn-sm" onclick="cari_customer()" title="Cari customer"><i class="fa fa-search"></i></button>
                  </div>
                  <input type="text" name="pj_customerid" id="pj_customerid" class="form-control input-sm" readonly>
                  <input type="hidden" name="pj_csano" id="pj_csano">
                  <div class="input-group-btn" style="width: 70%">
                    <input type="text" name="pj_csnm" id="pj_csnm" class="form-control input-sm" readonly>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="panel panel-default" id="cari_customer" style="display: none;">
          <div class="panel-heading">
            <h3 class="panel-title">
              <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_customer()"><i class="fa fa-times"></i></button> Daftar Customer ID
            </h3>
          </div>
          <div class="panel-body">
            <div class="col-sm-9 col-sm-offset-3 form-horizontal">
              <div class="form-group">
                <label class="control-label col-sm-5">Filter :</label>
                <div class="col-sm-7">
                  <div class="input-group">
                    <input type="text" name="filter_customer" id="filter_customer" class="form-control input-sm" onkeyup="refresh_customer()">
                    <div class="input-group-btn"><button type="button" class="btn btn-success btn-sm" onclick="refresh_customer()"><i class="fa fa-refresh"></i></button></div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-5">Locked :</label>
                <div class="col-sm-7">
                  <select class="form-control input-sm" name="lock_customer" id="lock_customer" onchange="refresh_customer()">
                    <option value=""></option>
                    <option value="Y">Ya</option>
                    <option value="N">Tidak</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered" id="tabel_customer">
                <thead>
                  <tr>
                    <th class="text-center">Kode Customer</th>
                    <th class="text-center">Nama Customer</th>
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

        <!-- filter statur kirim so -->
        <div class="panel panel-default filter  filter_pembayaran_so_customer filter_pembayaran_so_tanggal">
          <div class="panel-heading">
            <h3 class="panel-title">Status Kirim SO</h3>
          </div>
          <div class="panel-body">
            <div class="form-group col-sm-6">
              <label>Tanggal SO:</label>
              <div class="input-group ">
                <input type="text" name="pj_tgl1" id="pj_tgl1" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                <div class="input-group-btn">
                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-sm-6">
              <label>Sampai dengan :</label>
              <div class="input-group ">
                <input type="text" name="pj_tgl2" id="pj_tgl2" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                <div class="input-group-btn">
                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                </div>
              </div>
            </div>
            <div class="form-horizontal">
              <div class="form-group">
                <div class="col-md-3">
                  <label>Status kirim</label>
                </div>
                <div class="col-md-9">
                  <select class="form-control input-sm" name="pj_st_kirim" id="pj_st_kirim">
                    <option value="all">semua kondisi</option>
                    <option value="Belum ada Pengiriman sama sekali">Belum ada Pengiriman sama sekali</option>
                    <option value="Pengiriman belum lengkap">Pengiriman belum lengkap</option>
                    <option value="Pengiriman Sudah Lengkap">Pengiriman Sudah Lengkap</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="form-horizontal">
              <div class="form-group">
                <div class="col-md-3">
                  <label>Status Lunas</label>
                </div>
                <div class="col-md-9">
                  <select class="form-control input-sm" name="pj_st_lns" id="pj_st_lns">
                    <option value="semua">semua</option>
                    <option value="Ya">Ya</option>
                    <option value="Tidak">Tidak</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="form-horizontal">
              <div class="form-group">
                <div class="col-md-3">
                  <label>Status Finalize</label>
                </div>
                <div class="col-md-9">
                  <select class="form-control input-sm" name="pj_st_fln" id="pj_st_fln">
                    <option value="semua">semua</option>
                    <option value="Ya">Ya</option>
                    <option value="Tidak">Tidak</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="row">
                <div class="col-md-3">
                  <label><input type="checkbox" id="pj_cek_tglfnl" name="pj_cek_tglfnl"> Tanggal Finalize </label>
                </div>
                <div class="col-md-9">
                  <div class="form-group col-sm-6">
                    <label>Tanggal Finalize:</label>
                    <div class="input-group ">
                      <input type="text" name="pj_fnltgl1" id="pj_fnltgl1" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                    </div>
                  </div>
                  <div class="form-group col-sm-6">
                    <label>Sampai dengan :</label>
                    <div class="input-group ">
                      <input type="text" name="pj_fnltgl2" id="pj_fnltgl2" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- filter tpbayar -->
        <div class="panel panel-default filter filter_transaksi_so">
          <div class="panel-heading">
            <h3 class="panel-title">Tipe Bayar</h3>
          </div>
          <div class="panel-body">
            <div class="form-group">
              <div class="radio" style="margin: 0;">
                <label><input type="radio" id="pj_tpbayar_all" name="tpbayar" checked value="all"> All </label><br>
                <label><input type="radio" id="pj_tpbayar_hanya" name="tpbayar" value="tpbayar"> Hanya Tipe Bayar : </label>
                <div class="input-group" style="width: 100%">
                  <div class="input-group-btn">
                    <button type="button" class="btn btn-default btn-sm" onclick="cari_tpbayar()" title="Cari Tipe Bayar"><i class="fa fa-search"></i></button>
                  </div>
                  <input type="text" name="pj_tpbayarid" id="pj_tpbayarid" class="form-control input-sm" readonly>
                  <input type="hidden" name="pj_tbano" id="pj_tbano">
                  <div class="input-group-btn" style="width: 70%">
                    <input type="text" name="pj_tbnm" id="pj_tbnm" class="form-control input-sm" readonly>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="panel panel-default" id="cari_tpbayar" style="display: none;">
          <div class="panel-heading">
            <h3 class="panel-title">
              <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_tpbayar()"><i class="fa fa-times"></i></button> Daftar Tipe Bayar ID
            </h3>
          </div>
          <div class="panel-body">
            <div class="col-sm-9 col-sm-offset-3 form-horizontal">
              <div class="form-group">
                <label class="control-label col-sm-5">Filter :</label>
                <div class="col-sm-7">
                  <div class="input-group">
                    <input type="text" name="filter_tpbayar" id="filter_tpbayar" class="form-control input-sm" onkeyup="refresh_tpbayar()">
                    <div class="input-group-btn"><button type="button" class="btn btn-success btn-sm" onclick="refresh_tpbayar()"><i class="fa fa-refresh"></i></button></div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-5">Locked :</label>
                <div class="col-sm-7">
                  <select class="form-control input-sm" name="lock_tpbayar" id="lock_tpbayar" onchange="refresh_tpbayar()">
                    <option value=""></option>
                    <option value="Y">Ya</option>
                    <option value="N">Tidak</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered" id="tabel_tpbayar">
                <thead>
                  <tr>
                    <th class="text-center">Nomor</th>
                    <th class="text-center">Kode</th>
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

        <!-- filter jenis transaksi -->
        <div class="panel panel-default filter_pembayaran_per_transaksi filter filter_rekap_kasir filter_jenis_penerimaan_pembayaran filter_transaksi_so filter_pembayaran_rekap_harian">
          <div class="panel-heading">
            <h3 class="panel-title">Jenis Transaksi</h3>
          </div>
          <div class="panel-body">
            <div class="form-group">
              <div class="radio" style="margin: 0;">
                <label><input type="radio" name="pj_jnstr" value="ALL" checked> All </label><br>
                <label><input type="radio" name="pj_jnstr" value="POS"> Hanya Transaksi POS</label><br>
                <label><input type="radio" name="pj_jnstr" value="SO"> Hanya Transaksi SO</label>
              </div>
            </div>
          </div>
        </div>

        <!-- filter jenis SO -->
        <div class="panel panel-default filter_pembayaran_per_transaksi filter filter_rekap_kasir filter_jenis_penerimaan_pembayaran filter_transaksi_so filter_pembayaran_rekap_harian filter_pembayaran_so_customer filter_pembayaran_so_tanggal">
          <div class="panel-heading">
            <h3 class="panel-title">Jenis Transaksi</h3>
          </div>
          <div class="panel-body">
            <div class="form-group">
              <div class="radio" style="margin: 0;">
                <label><input type="radio" name="pj_jnso" value="ALL" checked> All </label><br>
                <label><input type="radio" name="pj_jnso" value="K"> Konsumen</label><br>
                <label><input type="radio" name="pj_jnso" value="D"> Distributor</label>
                <label><input type="radio" name="pj_jnso" value="C"> Toko</label>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button onclick="penjualan()" type="button" class="btn btn-danger"> Tampilkan</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $('input.jam').inputmask("hh:mm", {
    "placeholder": "hh:mm"
  });
  $('input.jam').click(function() {
    $(this).select();
  });
  var site = "<?php echo base_url() ?>";

  // filter user
  function cari_user() {
    $('#filter_pen .panel').hide();
    $('#filter_pen .panel#cari_user').show();
  }

  function close_user() {
    inp = $('input[name=pilih]:checked').val();
    $('.filter').hide();
    inp = inp.trim().toLowerCase();
    inp = inp.replace(/ /g, "_");
    $('#filter_pen .filter.filter_' + inp).show();
    $('#filter_pen .panel#cari_user').hide();
  }

  function refresh_user() {
    $.ajax({
        url: site + "user/cari_user",
        type: "post",
        data: {
          'q': $('#filter_pen #filter_user').val(),
          'lock': $('#lock_user').val()
        }
      })
      .done(function(data) {
        $("#filter_pen #tabel_user tbody").html(data);
      })
      .fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: " + textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
  }

  function pilih_user(a) {
    $('#pj_usrano').val($(a).find('td>.usrid').text());
    $('#pj_usrnm').val($($(a).find('td')[1]).text());
    $('#pj_usrid').val($($(a).find('td')[0]).text());
    $('#pj_user_hanya').prop('checked', true);
    $('#pj_user_hanya').val($($(a).find('td')[1]).text());
    close_user();
  }

  // filter sales
  function cari_sales() {
    $('#filter_pen .panel').hide();
    $('#filter_pen .panel#cari_sales').show();
  }

  function close_sales() {
    inp = $('input[name=pilih]:checked').val();
    $('.filter').hide();
    inp = inp.trim().toLowerCase();
    inp = inp.replace(/ /g, "_");
    $('#filter_pen .filter.filter_' + inp).show();
    $('#filter_pen .panel#cari_sales').hide();
  }

  function refresh_sales() {
    $.ajax({
        url: site + "sales/cari_filtersales",
        type: "post",
        data: {
          'q': $('#filter_pen #filter_sales').val(),
          'lock': $('#lock_sales').val()
        }
      })
      .done(function(data) {
        $("#filter_pen #tabel_sales tbody").html(data);
      })
      .fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: " + textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
  }

  function pilih_sales(a) {
    $('#pj_sanm').val($($(a).find('td')[1]).text());
    $('#pj_salesid').val($($(a).find('td')[0]).text());
    $('#pj_saano').val($($(a).find('td')[0]).text());
    $('#pj_sales_hanya').prop('checked', true);
    close_sales();
  }

  // filter customer
  function cari_customer() {
    $('#filter_pen .panel').hide();
    $('#filter_pen .panel#cari_customer').show();
  }

  function close_customer() {
    inp = $('input[name=pilih]:checked').val();
    $('.filter').hide();
    inp = inp.trim().toLowerCase();
    inp = inp.replace(/ /g, "_");
    $('#filter_pen .filter.filter_' + inp).show();
    $('#filter_pen .panel#cari_customer').hide();
  }

  function refresh_customer() {
    $.ajax({
        url: site + "konsumen/cari_customer",
        type: "post",
        data: {
          'q': $('#filter_pen #filter_customer').val(),
          'lock': $('#lock_customer').val()
        }
      })
      .done(function(data) {
        $("#filter_pen #tabel_customer tbody").html(data);
      })
      .fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: " + textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
  }

  function pilih_customer(a) {
    $('#pj_csnm').val($($(a).find('td')[1]).text());
    $('#pj_customerid').val($($(a).find('td')[0]).text());
    $('#pj_csano').val($($(a).find('td')[0]).text());
    $('#pj_customer_hanya').prop('checked', true);
    close_customer();
  }

  // filter tpbayar
  function cari_tpbayar() {
    $('#filter_pen .panel').hide();
    $('#filter_pen .panel#cari_tpbayar').show();
  }

  function close_tpbayar() {
    inp = $('input[name=pilih]:checked').val();
    $('.filter').hide();
    inp = inp.trim().toLowerCase();
    inp = inp.replace(/ /g, "_");
    $('#filter_pen .filter.filter_' + inp).show();
    $('#filter_pen .panel#cari_tpbayar').hide();
  }

  function refresh_tpbayar() {
    $.ajax({
        url: site + "pembayaran/cari_filter_tipe",
        type: "post",
        data: {
          'q': $('#filter_pen #filter_tpbayar').val(),
          'lock': $('#lock_tpbayar').val()
        }
      })
      .done(function(data) {
        $("#filter_pen #tabel_tpbayar tbody").html(data);
      })
      .fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: " + textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
  }

  function pilih_tipe(a) {
    $('#pj_tbnm').val($($(a).find('td')[1]).text());
    $('#pj_tpbayarid').val($($(a).find('td')[0]).text());
    $('#pj_tbano').val($($(a).find('td')[0]).text());
    $('#pj_tpbayar_hanya').prop('checked', true);
    close_tpbayar();
  }

  $('#filter_pen').on('shown.bs.modal', function() {
    refresh_user();
    refresh_sales();
    refresh_customer();
    refresh_tpbayar();
  });

  function penjualan(start = 0) {
    perpage = $('#perpage').val();
    tgl = $('#pj_tgl').val();
    tgl_dari = $('#pj_tgl_dari').val();
    tgl_sampai = $('#pj_tgl_sampai').val();
    tgl1 = $('#pj_tgl1').val();
    tgl2 = $('#pj_tgl2').val();
    radio_user = $('input[name=user]:checked').val();
    cekuser = $('#pj_user_all').is(":checked") ? "true" : "false";
    ceksales = $('#pj_sales_all').is(":checked") ? "true" : "false";
    cekcust = $('#pj_customer_all').is(":checked") ? "true" : "false";
    cektb = $('#pj_tpbayar_all').is(":checked") ? "true" : "false";
    usrano = $('#pj_usrano').val();
    nmuser = $('#pj_usrnm').val();
    usrkd = $('#pj_usrid').val();
    saano = $('#pj_saano').val();
    sanm = $('#pj_sanm').val();
    csano = $('#pj_csano').val();
    csnm = $('#pj_csnm').val();
    tbano = $('#pj_tbano').val();
    tbnm = $('#pj_tbnm').val();
    jam1 = $('#pj_jam_start_1').val();
    jam2 = $('#pj_jam_start_2').val();
    tipe = $('input[name="pilih"]:checked').val();
    jenis = $('input[name="pj_jnstr"]:checked').val();
    jenis_so = $('input[name="pj_jnso"]:checked').val();
    st_kirim = $('#pj_st_kirim').val();
    cek_tglfnl = $('#pj_cek_tglfnl').is(":checked") ? "true" : "false";
    tgl_fnl1 = $('#pj_fnltgl1').val();
    tgl_fnl2 = $('#pj_fnltgl2').val();
    st_lns = $('#pj_st_lns').val();
    st_fnl = $('#pj_st_fln').val();

    valid = true;
    if (tipe == "REKAP KASIR") {
      var uri = site + "laporan/lap_rekap_kasir/";
      var dat = {
        'tgl': tgl,
        'usrano': usrano,
        'nmuser': nmuser,
        'usrkd': usrkd,
        'jenis': jenis,
        'jam1': jam1,
        'jam2': jam2,
        'perpage': perpage
      };
      if (cekuser == "true") {
        showMsg('Peringatan', 'User Belum Dipilih', function() {
          show_filter_penjualan();
        });
        valid = false;
      }
    } else if (tipe == "TRANSAKSI JURNAL KAS") {
      var uri = site + "laporan/lap_jurnal_kk/";
      var dat = {
        'tgl1': tgl_dari,
        'tgl2': tgl_sampai,
        'cekuser': cekuser,
        'user': usrano,
        'namauser': nmuser,
        'perpage': perpage
      };

    } else if (tipe == "JENIS PENERIMAAN PEMBAYARAN") {
      var uri = site + "laporan/jenis_terima_pembayaran/";
      var dat = {
        'tgl1': tgl_dari,
        'tgl2': tgl_sampai,
        'cekuser': cekuser,
        'user': usrano,
        'namauser': nmuser,
        'jenis': jenis,
        'jenis_so': jenis_so,
        'perpage': perpage,
        'ceksales': ceksales,
        'saano': saano,
        'namasales': sanm
      };

    } else if (tipe == "TRANSAKSI SO") {
      var uri = site + "laporan/pembayaran_so/";
      var dat = {
        'tgl1': tgl_dari,
        'tgl2': tgl_sampai,
        'cekuser': cekuser,
        'namauser': nmuser,
        'jenis': jenis,
        'jenis_so': jenis_so,
        'ceksales': ceksales,
        'saano': saano,
        'sanm': sanm,
        'csnm': csnm,
        'cekcust': cekcust,
        'csano': csano,
        'cektb': cektb,
        'tbano': tbano,
        'perpage': perpage
      };

    } else if (tipe == "TRANSAKSI SODO EROR") {
      var uri = site + "laporan/pembayaran_so_eror/";
      var dat = {
        'tgl1': tgl_dari,
        'tgl2': tgl_sampai
      };

    } else if (tipe == "PEMBAYARAN REKAP HARIAN") {
      var uri = site + "laporan/terima_pembayaran_rek_harian/";
      var dat = {
        'tgl1': tgl_dari,
        'tgl2': tgl_sampai,
        'cekuser': cekuser,
        'usrano': usrano,
        'namauser': nmuser,
        'jenis': jenis,
        'jenis_so': jenis_so,
        'jam1': jam1,
        'jam2': jam2,
        'perpage': perpage
      };

    } else if (tipe == "PEMBAYARAN PER TRANSAKSI") {
      var uri = site + "laporan/terima_pembayaran_pertransaksi/";
      var dat = {
        'tgl1': tgl_dari,
        'tgl2': tgl_sampai,
        'cekuser': cekuser,
        'namauser': nmuser,
        'jenis': jenis,
        'jenis_so': jenis_so,
        'jam1': jam1,
        'jam2': jam2,
        'perpage': perpage
      };

    } else if (tipe == "STATUS PEMBAYARAN SO BERDASARKAN TANGGAL SO") {
      var uri = site + "laporan/lap_terima_pembayaranso_pertransaksi/";
      var dat = {
        'tgl1': tgl_dari,
        'tgl2': tgl_sampai,
        'cekuser': cekuser,
        'namauser': nmuser,
        'jenis': jenis,
        'jenis_so': jenis_so,
        'jam1': jam1,
        'jam2': jam2,
        'perpage': perpage
      };

    } else if (tipe == "PEMBAYARAN SO CUSTOMER") {
      var uri = site + "laporan/lap_status_pembayaranso_customer/";
      var dat = {
        'tgl1': tgl1,
        'tgl2': tgl2,
        'cekcust': cekcust,
        'csano': csano,
        'st_kirim': st_kirim,
        'cek_tglfnl': cek_tglfnl,
        'tgl_fnl1': tgl_fnl1,
        'tgl_fnl2': tgl_fnl2,
        'st_lns': st_lns,
        'st_fln': st_fnl,
        'jenis_so': jenis_so,
        'cekuser': cekuser,
        'namauser': nmuser
      };

    } else if (tipe == "PEMBAYARAN SO TANGGAL") {
      var uri = site + "laporan/status_pembayaranso_tanggal/";
      var dat = {
        'tgl1': tgl1,
        'tgl2': tgl2,
        'cekcust': cekcust,
        'csano': csano,
        'st_kirim': st_kirim,
        'cek_tglfnl': cek_tglfnl,
        'tgl_fnl1': tgl_fnl1,
        'tgl_fnl2': tgl_fnl2,
        'st_lns': st_lns,
        'st_fln': st_fnl,
        'jenis_so': jenis_so,
        'cekuser': cekuser,
        'namauser': nmuser
      };

    }

    if (valid) {
      $("#loading").show();
      link = uri + "?" + jQuery.param(dat);
      $('#ipage').show();
      $('#page').hide();
      $('#ipage').attr("src", link);
      console.log(link);
      $("#filter_pen").modal('hide');
    }
  }
</script>