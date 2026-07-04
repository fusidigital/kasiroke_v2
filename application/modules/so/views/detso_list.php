<style>
  #btn_jt {
    position: absolute;
    top: 85px;
    right: 20px;
  }
</style>
<div class="content-wrapper" style="background: #eeeeee;">
  <section class="content-header">
    <h1>
      Transaksi Penjualan
    </h1>
  </section>
  <section class="content" >
    <div class="action-container">
      <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >
        <i class="fa fa-plus-circle"></i>
      </button>
      <button disabled="true" id="btn_edit" title="Edit" onclick="update()" class="btn btn-block btn-primary">
        <i class="fa fa-pencil-square-o "></i>
      </button> 
    <!--   <button disabled="true" onclick="finalize()" id="btn_finalize" title="Batal" type="button"  class="btn btn-block btn-danger">
        <i class="fa fa-times"></i>
      </button> -->
      
      <button disabled="true" id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default">
        <i class="fa fa-print "></i>
        <span></span>
      </button>
      
      <button disabled="true" id="btn_faktur" title="Cetak Faktur" onclick="cetak_faktur()" class="btn btn-block btn-default">
        <i class="fa fa-print "></i>
        <span>Faktur</span>
      </button>
      <button disabled="true" id="btn_cetak_bayar" title="Cetak Bukti Penerimaan Pembayaran" onclick="cetak_faktur_pembayaran()" class="btn btn-block btn-default">
        <i class="fa fa-print "></i>
        <span>Pembyrn</span>
      </button>
      <?php if (cek_akses('prnkcl')): ?>
        <button disabled="true" id="btn_cetak_struk" title="Cetak Struk" onclick="cetak_struk_kecil()" class="btn btn-block btn-default">
          <i class="fa fa-table "></i>
          <span>Struk Kasir</span>
        </button>
      <?php endif ?>

      <button id="btn_simpan" onclick="simpan()" disabled href="<?php echo site_url('so') ?>" id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
        <i class="fa fa-check "></i>
      </button>
      <button id="btn_close"  onclick="keluar()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close "></i>
      </button>
    </div>
    <div class="nav-tabs-custom isi-container" id="so_tab">
      <ul class="nav nav-tabs">
        <li><a href="#ptab2" data-toggle="tab" aria-expanded="false"> Detail SO</a></li>
        <li class="active"><a href="#ptab1" data-toggle="tab" aria-expanded="false"> Daftar SO</a></li>
      </ul>
      <div class="tab-content" style="padding: 0">  
        <!-- /.tab-pane -->
        <div class="tab-pane active" id="ptab1" style="min-height: 550px;">
          <div class="box box-danger">
            <div class="box-header form-horizontal">
              <div class="col-sm-6">

                <div class="form-group">
                  <div class="col-sm-3">
                    <select class="form-control input-sm" name="kolom" id="kolom" onchange="getData(0)">
                      <option value="a.SOANo" class="sk">No transaksi</option>
                      <option value="a.inv" class="sk">No Inv</option>
                      <option value="a.SOPOS" class="sk">POS</option>
                      <option value="a.SOTgl" class="sk">Tanggal</option>
                      <option value="s.SaNm" class="sk">Sales</option>
                      <option value="u.UsrNm" class="sk">Kasir</option>
                      <option value="a.SOCsNm" class="sk">Customer</option>
                      <option value="a.CsANo" class="sk">Kode Customer</option>
                      <option value="a.SOAlmt" class="sk">Alamat</option>
                      <option value="a.SOKet" class="sk">Keterangan</option>
                    </select>
                  </div>
                  <div class="col-sm-8">
                    <?php 
                    $q = "";
                    if ($this->input->get('q')) {
                      $q = str_replace_first("_","/", $this->input->get('q'));
                    }
                    if ($this->input->get('kolom')) {
                      $kolom = $this->input->get('kolom');
                    }
                    ?>
                    <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control  input-sm" name="q" id="keyword" value="<?php echo $q ?>">
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-3">
                    <?php 
                    $p = ""; $psel = "";
                    if ($this->input->get('p')) {
                      $p = $this->input->get('p');
                      $psel = "selected";
                    }
                    ?>
                    <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                      <option value="e.PdANo" <?php echo $psel ?>>Kode Produk</option>
                      <option value="f.PdNm">Nama Produk</option>
                      <option value="m.MrANo">Kode Merk</option>
                      <option value="m.MrNm">Nama Merk</option>
                      <option value="o.TgNm">Tag Promo</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <input type="text" placeholder="ketik ..." class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);" value="<?php echo $p ?>"> 
                  </div>
                </div>

              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status Kirim :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="kirim" id="kirim" onchange="getData(0)">
                      <option value=""></option>
                      <option value="1">Sudah Lengkap</option>
                      <option value="0">Belum Lengkap</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status Lunas :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="lunas" id="lunas" onchange="getData(0)">
                      <option value=""></option>
                      <option value="L">Sudah Lunas</option>
                      <option value="B">Belum Lunas</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Periode :</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm date" name="input2" id="input2" onchange="getData(0)">
                    <input type="text" class="form-control input-sm date" name="input3" id="input3" onchange="getData(0)">
                  </div>
                </div>
              </div>


            </div>
            <?php echo $this->ajax_pagination->create_script(); ?>
            <div class="box-body" id="tbl_data" style="padding-top: 0">
              <div class="table-responsive" >
                <table class="table table-bordered">
                  <thead>

                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>
            <!-- end box body tbl -->
          </div>
        </div>
        <!-- end tab 1 -->
        <div class="tab-pane" id="ptab2">
        </div>
      </div>
    </div>
  </section>
  <!-- end konten -->
</div>
<!-- Modal Jurnal Transaksi-->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="myModalLabel">Laporan Jurnal Transaksi</h4>
      </div>
      <div class="modal-body">
        <table class="table">
          <thead>
            <tr>
              <th>Akun</th>
              <th>Debit</th>
              <th>Kredit</th>
            </tr>
          </thead>
          <tbody id="modalTableBody">
            <!-- Data tabel akan ditampilkan di sini -->
          </tbody>
        </table>
        <div class="text-right">
          <strong>Total Debit:</strong> <span id="totalDebit"></span><br>
          <strong>Total Kredit:</strong> <span id="totalKredit"></span>
        </div>
        <b>Pembayaran Piutang</b>
        <table class="table">
          <thead>
            <tr>
              <th>Akun</th>
              <th>Debit</th>
              <th>Kredit</th>
            </tr>
          </thead>
          <tbody id="modalTableBodyPiutang">
            <!-- Data tabel akan ditampilkan di sini -->
          </tbody>
        </table>
        <div class="text-right">
          <strong>Total Debit:</strong> <span id="totalDebit_piutang"></span><br>
          <strong>Total Kredit:</strong> <span id="totalKredit_piutang"></span>
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalHapus" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Produk</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus Produk dengan nomor <strong><span id="hps_pd"></span></strong> dalam SO ini?</p>
        <span style="display: none;" id="seq"></span>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btnhapus" value="" onclick="hapus_pd_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalhapus_tag" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Tag</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus Tag dengan nomor <strong><span id="hps_pd"></span></strong> Dalam Tag SO ini?</p>
        <span style="display: none;" id="seq"></span>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btnhapus" value="" onclick="hapus_tag_ya($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalHapus_so" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus SO</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus SO dengan nomor <strong><span id="hps_so"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btn_hpsso" value="" onclick="hapus_so_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>
<!-- acc hjk diskon -->
<div class="modal fade" id="modal_apphjk" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Akses Login Untuk ACC HJK</h4>
        <h3 id="ket"></h3>
        <b class="text-red" id="pesan"></b>
        <b id="akses" style="display: none;"></b>
      </div>
      <div class="modal-body">
        <div class="form-group has-feedback">
          <input id="userhjk" type="text" class="form-control" required>
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input id="passhjk" type="password" class="form-control" required onKeydown="Javascript: if (event.keyCode==13) otorisasi_hjk();">
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <a onclick="otorisasi_hjk()" class="btn btn-primary btn-block btn-flat"> Proses</a>
      </div>
    </div>
  </div>
</div>
<!-- acc hpp diskon -->
<div class="modal fade" id="modal_apphpp" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Akses Login Untuk ACC HPP</h4>
        <h3 id="ket"></h3>
        <b class="text-red" id="pesan"></b>
        <b id="akses" style="display: none;"></b>
      </div>
      <div class="modal-body">
        <div class="form-group has-feedback">
          <input id="user" type="text" class="form-control" required>
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input id="pass" type="password" class="form-control" required onKeydown="Javascript: if (event.keyCode==13) otorisasi_hpp();">
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <a onclick="otorisasi_hpp()" class="btn btn-primary btn-block btn-flat"> Proses</a>
      </div>
    </div>
  </div>
</div>
<!-- acc TDP -->
<div class="modal fade" id="modal_tdp" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Akses Login Untuk ACC TDP</h4>
        <h3 id="ket"></h3>
        <b class="text-red" id="pesan"></b>
        <b id="akses" style="display: none;"></b>
      </div>
      <div class="modal-body">
        <div class="form-group has-feedback">
          <input id="user" type="text" class="form-control" required>
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input id="pass" type="password" class="form-control" required onKeydown="Javascript: if (event.keyCode==13) otorisasi_tdp();">
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <a onclick="otorisasi_tdp()" class="btn btn-primary btn-block btn-flat"> Proses</a>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modallogin" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border:none;padding: 20px;">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Akses Login Untuk ACC Harga</h4>
        <b class="text-red" id="ket"></b>
        <b class="text-red" id="pesan"></b>
        <b id="akses" style="display: none;"></b>
      </div>
      <div class="modal-body">
        <div class="form-group has-feedback">
          <input id="userhjkmin" type="text" class="form-control" required>
        </div>
        <div class="form-group has-feedback">
          <input id="passhjkmin" type="password" class="form-control" required onKeydown="Javascript: if (event.keyCode==13) otorisasi_hrg();">
        </div>
        <a onclick="otorisasi_hrg()" class="btn btn-primary btn-block btn-flat"> Proses</a>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalotorisasi" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Akses Otorisasi</h4>
        <h3 id="ket"></h3>
        <b class="text-red" id="pesan"></b>
        <b id="akses" style="display: none;"></b>
      </div>
      <div class="modal-body">
        <div class="form-group has-feedback">
          <input id="user" type="text" class="form-control" placeholder="Token" required>
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <a onclick="otorisasi()" class="btn btn-primary btn-block btn-flat"> Proses</a>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modal_owner_approval" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Approval Owner</h4>
        <h4 id="owner_app_type" class="text-red"></h4>
      </div>
      <div class="modal-body">
        <p id="owner_app_reason"></p>
        <p class="text-muted">Request akan masuk ke menu <b>Approval SO Owner</b>. Owner dapat melihat detail transaksi sebelum ACC atau reject.</p>
        <div class="alert alert-info" id="owner_app_status">Belum dikirim ke owner.</div>
        <div class="btn-group btn-group-justified">
          <a href="javascript:void(0)" onclick="send_owner_approval_request()" class="btn btn-primary">
            <i class="fa fa-send"></i> Kirim Request
          </a>
          <a href="javascript:void(0)" onclick="check_owner_approval_status()" class="btn btn-success">
            <i class="fa fa-refresh"></i> Cek Status
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade bs-example-modal-lg" id="modal_promo" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Data Promo</h4>
      </div>
      <div class="modal-body">
        <div class="box-body table-responsive">
          <table class="table table-bordered" id="table_promo">
            <thead>
              <tr>
                <th>Kode Promo</th>
                <th style="font-size:12px"> Kode Produk</th>
                <th style="font-size:12px"> Produk</th>
                <th style="font-size:12px"> Ket Promo</th>
                <th style="font-size:12px"> Berlaku Tgl</th>
                <th style="font-size:12px"> Expired Tgl</th>
                <th> Diskon Rp.</th>
                <th> Diskon %1</th>
                <th> Diskon %2</th>
                <th> Diskon %3</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalfinalize" tabindex="-1" role="dialog" aria-labelledby="modalfinalize">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Finalize SO</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Tanggal Finalize</label>
          <input type="text" name="tglfinalize" id="tglfinalize" class="form-control date" value="<?php echo date('d/m/Y') ?>">
        </div>
        <div class="form-group">
          <label>Keterangan</label>
          <textarea name="ketfinalize" id="ketfinalize" class="form-control"></textarea> 
        </div>
        <p class="text-right">
          <button type="button" id="btnhapus" value="" onclick="finalizeok()" class="btn btn-success"><i class="fa fa-check"></i> Proses</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </p>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  var uid_ = "<?php echo substr($this->session->userdata('user_id'), strlen($this->session->userdata('user_id'))-2,strlen($this->session->userdata('user_id'))); ?>";
  var id_ = uid_+Math.floor(Date.now());
  var ownerApprovalContext = null;

  function owner_num(selector) {
    var v = $(selector).val();
    if (v == undefined) {
      return 0;
    }
    v = parseFloat((''+v).replace(/[^0-9-.]/g,''));
    return isNaN(v) ? 0 : v;
  }

  function collect_owner_approval_payload(extra) {
    var products = [];
    $('#tbl_produk tbody tr').each(function() {
      var tr = $(this);
      var tds = tr.find('td');
      products.push({
        pdano: tr.find('input.inPdANo').val() || $(tds[4]).text(),
        pdnm: $.trim($(tds[5]).text()),
        qty: $.trim($(tds[14]).text()),
        nett: tr.find('input.innett').val() || tr.find('.nett').text(),
        hjkmin: tr.find('input.inhjkmin').val() || tr.find('.hjkmin').text(),
        hpp: tr.find('input.inhpp').val() || tr.find('.hbeli').text(),
        total: $.trim($(tds[tds.length - 2]).text())
      });
    });

    var payments = [];
    $('#table_bayarso tbody tr').each(function() {
      var tr = $(this);
      payments.push({
        tipe: $.trim(tr.find('.tipe').text()),
        ref: tr.find('input.inBSORefNo').val(),
        ket: tr.find('input.inBSOKet').val(),
        rp: tr.find('input.inBSORp').val(),
        kembali: tr.find('input.inBSOKbl').val()
      });
    });

    var total = owner_num('#SOValue');
    var payload = {
      summary: {
        SOANo: $('#SOANo').val() || id_,
        tanggal: $('#SOTgl').val(),
        customer: ($('#csno').val() || '')+' '+($('#csnm').val() || ''),
        sales: $('#SaNm').val(),
        total: $('#SOValue').val(),
        terbayar: $('#terbayar').val(),
        dp: rp((total * 30) / 100),
        limit: $('#limit').val()
      },
      product: {
        pdano: $('#produk_hide').val() || $('#produk').val(),
        pdnm: $('#namaproduk_hide').val() || $('#namaproduk').val(),
        qty: $('#qty').val(),
        nett: $('#nett').val(),
        hjknet: $('#hjknet').val(),
        hjkmin: $('#hjkmin').val(),
        hpp: $('#hpp').val(),
        hrgpromo: typeof hrgpromo != 'undefined' ? hrgpromo : ''
      },
      products: products,
      payments: payments
    };

    if (extra != undefined) {
      payload.extra = extra;
    }
    return payload;
  }

  function show_owner_approval(type, reason, onApproved, extra) {
    ownerApprovalContext = {
      id: null,
      type: type,
      reason: reason,
      onApproved: onApproved,
      extra: extra || {}
    };
    $('#owner_app_type').text(type);
    $('#owner_app_reason').text(reason);
    $('#owner_app_status').removeClass('alert-success alert-danger').addClass('alert-info').text('Belum dikirim ke owner.');
    $('#modal_owner_approval').modal('show');
  }

  function add_owner_approval_id(id) {
    var form = $('#ptab2 form');
    if (form.length < 1 || id == undefined || id == null) {
      return;
    }
    if (form.find('input.owner_approval_id[value="'+id+'"]').length < 1) {
      form.append('<input type="hidden" class="owner_approval_id" name="owner_approval_id[]" value="'+id+'">');
    }
  }

  function owner_approval_approved(id) {
    add_owner_approval_id(id);
    $('#owner_app_status').removeClass('alert-info alert-danger').addClass('alert-success').text('Request sudah di-ACC owner. Proses dilanjutkan.');
    $('#modal_owner_approval').modal('hide');
    if (ownerApprovalContext && typeof ownerApprovalContext.onApproved == 'function') {
      ownerApprovalContext.onApproved();
    }
  }

  function send_owner_approval_request() {
    if (!ownerApprovalContext) {
      return;
    }
    $.ajax({
      url: site+'so/request_owner_approval',
      type: 'post',
      dataType: 'json',
      data: {
        type: ownerApprovalContext.type,
        reason: ownerApprovalContext.reason,
        SOANo: $('#SOANo').val() || id_,
        payload: JSON.stringify(collect_owner_approval_payload(ownerApprovalContext.extra))
      },
      beforeSend: function() {
        $('#owner_app_status').removeClass('alert-success alert-danger').addClass('alert-info').text('Mengirim request ke owner...');
      }
    }).done(function(res) {
      if (res.status == 1) {
        ownerApprovalContext.id = res.id;
        if (res.approval_status == 'A') {
          owner_approval_approved(res.id);
        } else {
          $('#owner_app_status').removeClass('alert-success alert-danger').addClass('alert-info').text(res.message+' (#'+res.id+')');
        }
      } else {
        $('#owner_app_status').removeClass('alert-info alert-success').addClass('alert-danger').text(res.message);
      }
    }).fail(function(jqXHR) {
      $('#owner_app_status').removeClass('alert-info alert-success').addClass('alert-danger').text('Gagal mengirim request approval.');
      console.log(jqXHR.responseText);
    });
  }

  function check_owner_approval_status() {
    if (!ownerApprovalContext || !ownerApprovalContext.id) {
      $('#owner_app_status').removeClass('alert-success alert-danger').addClass('alert-info').text('Kirim request dulu, lalu cek status.');
      return;
    }
    $.ajax({
      url: site+'so/check_owner_approval',
      type: 'post',
      dataType: 'json',
      data: {id: ownerApprovalContext.id}
    }).done(function(res) {
      if (res.status != 1) {
        $('#owner_app_status').removeClass('alert-info alert-success').addClass('alert-danger').text(res.message);
      } else if (res.approval_status == 'A') {
        owner_approval_approved(ownerApprovalContext.id);
      } else if (res.approval_status == 'R') {
        $('#owner_app_status').removeClass('alert-info alert-success').addClass('alert-danger').text(res.message+(res.reject_reason ? ': '+res.reject_reason : ''));
      } else {
        $('#owner_app_status').removeClass('alert-success alert-danger').addClass('alert-info').text(res.message);
      }
    }).fail(function(jqXHR) {
      $('#owner_app_status').removeClass('alert-info alert-success').addClass('alert-danger').text('Gagal cek status approval.');
      console.log(jqXHR.responseText);
    });
  }

  $(document).ready(function() {
    //read("", false);
    <?php if(isset($kolom)) { ?>
     // $('.sk[value="<?=$kolom?>"]').attr('selected', true)
   <?php } ?>
   getData(0);
    // MARK
    // read('yk.SO201114_006')
  })
  function read_so(tipe) {
    if(tipe=="C" && <?php echo cek_akses('soc')?"1":"0"; ?>==0){
      showMsg("Peringatan","Anda Tidak Punya Akses SO C");
      document.getElementById("tipe").selectedIndex = "0";
    }else if(tipe=="D" && <?php echo cek_akses('sod')?"1":"0"; ?>==0){
      showMsg("Peringatan","Anda Tidak Punya Akses SO D");
      document.getElementById("tipe").selectedIndex = "0";
    }else if(tipe=="K" && <?php echo cek_akses('sok')?"1":"0"; ?>==0){
      showMsg("Peringatan","Anda Tidak Punya Akses SO K");
      document.getElementById("tipe").selectedIndex = "0";
    }else{
      getData(0); 
    }
  }
  function baru(){
    if($('#tipe').val()=="K" && <?php echo cek_akses('sok')?"1":"0"; ?>==0){
      showMsg("Peringatan","Anda Tidak Punya Akses SO K");
    }else{
      if($('#tipe').val()=="D" && <?php echo cek_akses('sod')?"1":"0"; ?>==0){
        showMsg("Peringatan","Anda Tidak Punya Akses SO D");
      }else{
        if($('#tipe').val()=="C" && <?php echo cek_akses('soc')?"1":"0"; ?>==0){
          showMsg("Peringatan","Anda Tidak Punya Akses SO C");
        }else{
          if (<?php echo cek_akses('so-1')?"1":"0"; ?>==0) {
            showMsg("Peringatan","Anda Tidak Punya Akses");
          } else {
            id_ = uid_+Math.floor(Date.now());
            $("#btn_new").attr("disabled", true);
            $("#btn_cetak").attr("disabled", true);
            $("#btn_edit").attr("disabled", true);
            $("#btn_hapus").attr("disabled", true);
            $("#btn_faktur").attr("disabled", true);
            $("#btn_cetak_pajak").attr("disabled", true);
            $("#btn_cetak_struk").attr("disabled", true);
            $("#btn_cetak_struk_m").attr("disabled", true);
            $("#btn_cetak_bayar").attr("disabled", true);
            $("#btn_finalize").attr("disabled", true);
            $("#btn_simpan").attr("disabled", false);
            $("#btn_close").attr("disabled", false);
            $.ajax({
              url: site+"so/create",
              type: "post",
              data: {}
            })
            .done(function (data){
              $('#so_tab li>a[href="#ptab2"]').tab('show');
              $("#ptab2").html(data);
              $("#ptab2 #SOTipe").val($('#ptab1 #tipe').val());

              $('input[name=SOFP][value="Y"]').prop('checked',true);
            })
            .fail(function (jqXHR, textStatus, errorThrown){
              console.error("The following error occurred: "+ textStatus, errorThrown);
            });
          }
        }
      }
    }
  }
  function simpan() {
    hitung_total_so();
    var lim = parseFloat($('#limit').val());
    var tot = parseFloat($('#SOValue').val().replace(/[^0-9-.]/g,''));
    var byr = parseFloat($('#terbayar').val().replace(/[^0-9-.]/g,''));
    var dp = parseFloat((tot*30)/100);
    if (acctdp==false) {
      if ($('#limit').val() !="0" && $('#limit').val()!="" && $('#stts_limit').val()=="N") {
        if (tot >= lim) {
          acctdp = false;
          swal('Limit Customer Meleibihi Batas yaitu '+lim);
          show_owner_approval('LIMIT', "Limit Customer Meleibihi "+lim, function() {
            $('#stts_limit').val("Y");
            acctdp = true;
            $('#btn_simpan').click();
          }, {limit: lim, total: tot});
        } else {
          acctdp = true;
        }
      }else if($('#tbl_produk tbody>tr').length<1){
        acctdp = false;
        swal('Tambahkan miniman 1 produk');
      }else if($('#table_bayarso tbody>tr').length<1){
        acctdp = false;
        show_owner_approval('TDP', "Akses Pembayaran TDP, Minimal DP: "+rp(dp)+" Dari Total "+rp(tot), function() {
          $('#stts_limit').val("Y");
          acctdp = true;
          $('#btn_simpan').click();
        }, {dp: dp, total: tot, terbayar: byr});
      }else if(byr < dp){
        acctdp = false;
        show_owner_approval('TDP', "Akses Pembayaran DP Minimal : "+rp(dp)+" Pembayaran Anda : "+rp(byr), function() {
          $('#stts_limit').val("Y");
          acctdp = true;
          $('#btn_simpan').click();
        }, {dp: dp, total: tot, terbayar: byr});
      } else {
        acctdp = true;
      }
    }
    if(acctdp){
      form = $('#ptab2 form');
      inp = $(form).find('input,textarea,select');
      var dtpost = {};
      for (var i = 0; i < inp.length; i++) {
        dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
        if ($(inp[i]).attr('type')=="radio") {
          dtpost[$(inp[i]).attr('name')] = $('input[name='+$(inp[i]).attr('name')+']:checked').val();
        }
        if ($(inp[i]).attr('type')=="checkbox") {
          if($(inp[i]).is(":checked")){
            dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
          } else {
            dtpost[$(inp[i]).attr('name')] = "";
          }
        }
      }
      dtpost['id_'] = id_;
      if (sq_scaned!=undefined) {
        for (var i = 0; i < sq_scaned.length; i++) {
          dtpost['sq_['+i+']'] = sq_scaned[i];
        }
        console.log(dtpost);
      }
      if($('#SOTipe').val()=="K" && <?php echo cek_akses('sok')?"1":"0"; ?>==0){
        showMsg("Peringatan","Anda Tidak Punya Akses SO K");
      }else if($('#SOTipe').val()=="D" && <?php echo cek_akses('sod')?"1":"0"; ?>==0){
        showMsg("Peringatan","Anda Tidak Punya Akses SO D");
      }else if($('#SOTipe').val()=="C" && <?php echo cek_akses('soc')?"1":"0"; ?>==0){
        showMsg("Peringatan","Anda Tidak Punya Akses SO C");
      }else{
        $.ajax({
          url: site+"so/create_action",
          type: "POST",
          data : dtpost,
          beforeSend : function() {
            $("#loading").show();
          }
        })
        .done(function (data){
          $("#loading").hide();
          dt = data.split("|");
          if (dt[0].trim()=="simpan") {
            $("#btn_simpan").attr("disabled", true);
            showMsg('Informasi','Data SO <strong>'+dt[1].trim()+'</strong> berhasil disimpan', cetak_struk);
            read(dt[1].trim(),true,true);
          } else if(dt[0].trim()=='edit') {
            $("#btn_simpan").attr("disabled", true);
            showMsg('Informasi','Data SO <strong>'+dt[1].trim()+'</strong> berhasil diubah', cetak_struk);
            read(dt[1].trim(),true,true);
          } else {
            showMsg("Peringatan",data);
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          $("#loading").hide();
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
          showMsg("Peringatan",jqXHR.responseText);
        });
      }
    }
  }
  function pilih_data() {
    SOANo = $("#ptab2 input#SOANo").val();
    if (SOANo.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
      return false;
    } else {
      return true;
    }
  }

  function update(){
    var tgl = $("#SOTgl").val();
    var sisa = $("#sisa").val();
    if (cek_lock(tgl)=="0") {

    }else if (sisa=="0.00") {
      showMsg("Peringatan","Tidak bisa edit, sudah lunas");

    }else{
      if (<?php echo cek_akses('so-2')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        if (pilih_data()) {
          $("#btn_new").attr("disabled", true);
          $("#btn_cetak").attr("disabled", true);
          $("#btn_edit").attr("disabled", true);
          $("#btn_hapus").attr("disabled", true);
          $("#btn_faktur").attr("disabled", true);
          $("#btn_cetak_pajak").attr("disabled", true);
          $("#btn_cetak_struk").attr("disabled", true);
          $("#btn_cetak_struk_m").attr("disabled", true);
          $("#btn_cetak_bayar").attr("disabled", true);
          $("#btn_finalize").attr("disabled", true);
          $("#btn_simpan").attr("disabled", false);
          $("#btn_close").attr("disabled", false);
          SOANo = $("#ptab2 input#SOANo").val();
          $.ajax({
            url: site+"so/update",
            type: "post",
            data: {'SOANo':SOANo}
          })
          .done(function (data){
            $('#so_tab li>a[href="#ptab2"]').tab('show');
            $("#ptab2").html(data);
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
          });
        }
      }
    }
  }
  <?php  
/*
  function hapus() {
    if (<?php echo cek_akses('so-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if (pilih_data() && is_notfinal()) {
        $("#modalHapus_so #hps_so").text($("#ptab2 input#SOANo").val());
        $("#modalHapus_so #btn_hpsso").val($("#ptab2 input#SOANo").val());
        $("#modalHapus_so").modal("show");
      }
    }
  }
  */
  ?>
  function hapus_tagpromo(a) {
    $('#modalhapus_tag #hps_pd').text(a);
    $('#modalhapus_tag').modal('show');
    $('#modalhapus_tag #btnhapus').val(a);
    $("#modalhapus_tag").modal("show");
  }
  function hapus_tag_ya(a) {
    SOANo = $("#ptab2 input#SOANo").val();
    $.ajax({
      url: site+"so/delete_tag",
      type: "post",
      data: {'SOANo':SOANo ,'tgano':a}
    })
    .done(function (data){
      $('#modalhapus_tag').modal('hide');
      showMsg('Peringatan','Tag '+a+' berhasil dihapus');
      ambil_tag();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      $('#modalhapus_tag').modal('hide');
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }
  <?php  
/*
  function hapus_so_y(a) {
    $.ajax({
      url: site+"so/delete",
      type: "post",
      data: {'SOANo':a}
    })
    .done(function (data){
      $('#modalHapus_so').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Peringatan','SO '+a+' berhasil dihapus');
      } else if(data.trim()=="notfound"){
        showMsg('Peringatan','SO '+a+' tidak ditemukan, silahkan refresh browser anda');
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      $('#modalHapus_so').modal('hide');
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }*/
  ?>
  function batal_finalize(){
    var tgl = $('#ptab2 #SOTglFnlz').val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
    }else{
      if (<?php echo cek_akses('bfnlso')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        SOANo = $('#ptab2 #SOANo').val();
        CsANo = $('#ptab2 #csno').val();
        totpoint = $('#totpoint').val();
        terbayar = parseFloat($("#terbayar").val().replace(/[^0-9-.]/g,''));
        totkembali = parseFloat($("#totkembali").val().replace(/[^0-9-.]/g,''));
        totkirim = parseFloat($("#totkirim").val().replace(/[^0-9-.]/g,''));
        terbayar = isNaN(terbayar)?0:terbayar;
        totkembali = isNaN(totkembali)?0:totkembali;
        totkirim = isNaN(totkirim)?0:totkirim;
        $.ajax({
          url: site+"so/batal_finalize",
          type: "post",
          data: {'SOANo':SOANo, 'terbayar':terbayar,
          'totkembali':totkembali, 'totkirim':totkirim, 'CsANo':CsANo, 'totpoint':totpoint}
        })
        .done(function (data){
          $('#ptab2 #SOTglFnlz').val("");
          $('#ptab2 #SOKetFnlz').val("");
          read(SOANo);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        });
      }
    }
  }
  function finalize() {
    if (<?php echo cek_akses('fnlso')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if (pilih_data()) {
        tab = $('#so_tab li>a[href="#ptab2"]').closest('li').hasClass('active');
        if ($("#ptab2 #SOTglFnlz").val().trim()!="") {
          swal({
            title: "Peringatan",
            text: "SO Tersebut sudah Finalize, Mau Batal Finalize??",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((val) => {
            if (val) {
              batal_finalize();
            }
          });
        } else if (tab && $('#ptab2 #SOANo').val()!="") {
          fnlz = function() {
            terbayar = parseFloat($("#terbayar").val().replace(/[^0-9-.]/g,''));
            totkembali = parseFloat($("#totkembali").val().replace(/[^0-9-.]/g,''));
            totkirim = parseFloat($("#totkirim").val().replace(/[^0-9-.]/g,''));
            terbayar = isNaN(terbayar)?0:terbayar;
            totkembali = isNaN(totkembali)?0:totkembali;
            totkirim = isNaN(totkirim)?0:totkirim;
            if ((terbayar-totkembali) > totkirim) {
              swal({
                title: "Peringatan",
                text: "Total Pembayaran telah melebihi total pengiriman, "
                +"maka kelebihan bayar akan dikembalikan.\nTotal Terkirim Rp. "+totkirim.toLocaleString(locale, {minimumFractionDigits: 2})
                +"\nTotal Terbayar Rp. "+(terbayar-totkembali).toLocaleString(locale, {minimumFractionDigits: 2})+"\n"
                +"\nTekan [OK] untuk melanjutkan"
                +"\nTekan [CANCEL] untuk membatalkan",
                icon: "info",
                buttons: true,
              })
              .then((val) => {
                if (val) {
                  $('#modalfinalize').modal('show');
                  $('#modalfinalize #tglfinalize').focus();
                }
              });
            } else {
              $('#modalfinalize').modal('show');
              $('#modalfinalize #tglfinalize').focus();
            }
          }
          tampil_byr();
          ambil_total(fnlz);
        } else{
          showMsg("Peringatan","Data Belum Dipilih");
        }
      }
    }
  }
  function finalizeok(){
    var tgl = $('#modalfinalize #tglfinalize').val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
    }else{
      tgl = $('#modalfinalize #tglfinalize').val();
      SOANo = $('#ptab2 #SOANo').val();
      ket = $('#modalfinalize #ketfinalize').val();
      CsANo = $('#ptab2 #csno').val();
      totpoint = $('#totpoint').val();
      if (tgl==''){
        alert('tanggal Masih Kosong');
        $('#tglfinalize').focus();
      }else{
        terbayar = parseFloat($("#terbayar").val().replace(/[^0-9-.]/g,''));
        totkembali = parseFloat($("#totkembali").val().replace(/[^0-9-.]/g,''));
        totkirim = parseFloat($("#totkirim").val().replace(/[^0-9-.]/g,''));
        terbayar = isNaN(terbayar)?0:terbayar;
        totkembali = isNaN(totkembali)?0:totkembali;
        totkirim = isNaN(totkirim)?0:totkirim;
        $.ajax({
          url: site+"so/finalize",
          type: "post",
          data: {'tgl':tgl, 'SOANo':SOANo, 'ket':ket, 'terbayar':terbayar,
          'totkembali':totkembali, 'totkirim':totkirim, 'CsANo':CsANo, 'totpoint':totpoint}
        })
        .done(function (data){
          $('#modalfinalize').modal('hide');
          $('#ptab2 #SOTglFnlz').val(tgl);
          $('#ptab2 #SOKetFnlz').val(ket);
          showMsg('Informasi','SO '+SOANo+' Berhasil Finalize');
          read(SOANo);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        });
      }
    }
  }
  function keluar(){
    read("");
    $("#btn_new").attr("disabled", false);
    $("#btn_cetak").attr("disabled", false);
    $("#btn_edit").attr("disabled", false);
    $("#btn_hapus").attr("disabled", false);
    $("#btn_faktur").attr("disabled", false);
    $("#btn_cetak_pajak").attr("disabled", false);
    $("#btn_cetak_struk").attr("disabled", false);
    $("#btn_cetak_struk_m").attr("disabled", false);
    $("#btn_cetak_bayar").attr("disabled", false);
    $("#btn_finalize").attr("disabled", false);
    $("#btn_simpan").attr("disabled", true);
    $("#btn_close").attr("disabled", true);
  }
  function read(SOANo = "", $gnt_tab = true, tab_byr=false){
    $("#btn_new").attr("disabled", false);
    $("#btn_cetak").attr("disabled", false);
    $("#btn_edit").attr("disabled", false);
    $("#btn_hapus").attr("disabled", false);
    $("#btn_faktur").attr("disabled", false);
    $("#btn_cetak_pajak").attr("disabled", false);
    $("#btn_cetak_struk").attr("disabled", false);
    $("#btn_cetak_struk_m").attr("disabled", false);
    $("#btn_cetak_bayar").attr("disabled", false);
    $("#btn_finalize").attr("disabled", false);
    $("#btn_simpan").attr("disabled", true);
    $("#btn_close").attr("disabled", true);
    $.ajax({
      url: site+"so/read",
      type: "post",
      data: {'SOANo':SOANo}
    })
    .done(function (data){
      if ($gnt_tab) {
        $('#so_tab li>a[href="#ptab2"]').tab('show');
      }
      $("#ptab2").html(data);
      if (tab_byr) {
        $('#so_tab li>a[href="#tab4"]').tab('show');
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
    });
  }
  function cetak_struk() {
    if (<?php echo cek_akses('so-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {

        let aksesCetakUlang = <?php echo cek_akses('soctk2') ? "1" : "0"; ?>;
        let soprint = parseInt($("#ptab2 input#SOPrint").val() || 0);

        if (soprint >= 1 && aksesCetakUlang == 0) {
          showMsg("Peringatan","Dokumen sudah pernah dicetak, tidak punya akses cetak ulang");
          return;
        }

        soano = soano.replace('/','_');
        swal("Konfirmasi","Cetak "+SOANo+" pada kertas ukuran setengah halaman?",{
          buttons: {
            cancel: "Batal",
            no: {
              text: "No (1 Hlmn)",
              value: "full",
            },
            yes: {
              text: "Yes (1/2 Hlmn)",
              value: "setengah",
            },
          },
        }).then((val) => {
          if (val!=null) {
            cetak(site+"so/pdf/"+soano+"/cek");
          }
        });
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }
  function cetak_faktur() {
    if (<?php echo cek_akses('so-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else if ($("#ptab2 input#SOTglFnlz").val()=="") {
      showMsg("Peringatan","SO Belum FInalize");
    }else{
      soano = $("#ptab2 input#SOANo").val();
      let aksesCetakUlang = <?php echo cek_akses('soctk2') ? "1" : "0"; ?>;
      let soprint = parseInt($("#ptab2 input#SOPrint").val() || 0);
      if (soano.trim()!="") {

        if (soprint >= 1 && aksesCetakUlang == 0) {
          showMsg("Peringatan","Dokumen sudah pernah dicetak, tidak punya akses cetak ulang");
          return;
        }

        soano = soano.replace('/','_');
        cetak(site+"so/faktur/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }
  function cetak_faktur_pembayaran() {
    if (<?php echo cek_akses('so-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {

        let aksesCetakUlang = <?php echo cek_akses('soctk2') ? "1" : "0"; ?>;
        let soprint = parseInt($("#ptab2 input#SOPrint").val() || 0);

        if (soprint >= 1 && aksesCetakUlang == 0) {
          showMsg("Peringatan","Dokumen sudah pernah dicetak, tidak punya akses cetak ulang");
          return;
        }
        
        soano = soano.replace('/','_');
        cetak(site+"so/faktur_pembayaran/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }
  function cetak_struk_kecil() {
    soano = $("#ptab2 input#SOANo").val();
    if (soano.trim()!="") {
      soano = soano.replace('/','_');
      cetak(site+"so/cetak_struk/"+soano+"")
    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }
  function cetak_struk_kecil_m() {
    soano = $("#ptab2 input#SOANo").val();
    if (soano.trim()!="") {
      soano = soano.replace('/','_');
      cetak(site+"so/cetak_struk_m/"+soano+"")
    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }
  function cetak_faktur_pajak() {
    if (<?php echo cek_akses('so-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {
        soano = soano.replace('/','_');
        cetak(site+"so/faktur_pajak/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }
  function pembayaran_piut() {
   blano = $("#SOANo").val();
   $.ajax({
    url: site + 'so/getDataJurnal_piutang',
    type: 'POST',
    data: {
      'blano': blano
    },
    dataType: 'json',
    success: function(data) {
      var modalTableBody = $('#modalTableBodyPiutang');
      modalTableBody.empty();
      var totalDebit_piutang = 0;
      var totalKredit_piutang = 0;
      for (var i = 0; i < data.length; i++) {
        var row = data[i];
        modalTableBody.append(
          '<tr>' +
          '<td>' + row.AcPKd + '-' + row.Akun + '</td>' +
          '<td>' + rp(row.Debit) + '</td>' +
          '<td>' + rp(row.Kredit) + '</td>' +
          '</tr>'
          );
        totalDebit_piutang += parseFloat(row.Debit);
        totalKredit_piutang += parseFloat(row.Kredit);
      }
      $('#totalDebit_piutang').text(rp(totalDebit_piutang));
      $('#totalKredit_piutang').text(rp(totalKredit_piutang));
    },
    error: function(xhr, status, error) {

    }
  });
 }
 function btnJT() {
    // Mengambil data dari controller dengan Ajax
    blano = $("#SOANo").val();
    $.ajax({
      url: site + 'so/getDataJurnal',
      type: 'POST',
      data: {
        'blano': blano
      },
      dataType: 'json',
      success: function(data) {

        // Mengisi tabel di dalam modal dengan data yang diterima
        var modalTableBody = $('#modalTableBody');
        modalTableBody.empty();
        var totalDebit = 0;
        var totalKredit = 0;
        // Iterasi data dan tambahkan baris ke dalam tabel modal
        for (var i = 0; i < data.length; i++) {
          var row = data[i];
          if (row.Akun!="PERSEDIAAN" && row.Akun!="HARGA POKOK PENJUALAN") {
            modalTableBody.append(
              '<tr>' +
              '<td>' + row.AcPKd + '-' + row.Akun + '</td>' +
              '<td>' + rp(row.Debit) + '</td>' +
              '<td>' + rp(row.Kredit) + '</td>' +
              '</tr>'
              );
            totalDebit += parseFloat(row.Debit);
            totalKredit += parseFloat(row.Kredit);
          }else{
            modalTableBody.append(
              '<tr>' +
              '<td>' + row.AcPKd + '-' + row.Akun + '</td>' +
              '<td>' + rp(row.Debit) + '</td>' +
              '<td>' + rp(row.Kredit) + '</td>' +
              '</tr>'
              );
          }
        }
        // Tampilkan total debit dan kredit
        $('#totalDebit').text(rp(totalDebit));
        $('#totalKredit').text(rp(totalKredit));
        pembayaran_piut();
        // Tampilkan modal
        $("#myModal").modal("show");
      },
      error: function(xhr, status, error) {
        // Handle kesalahan jika terjadi
        alert('Terjadi kesalahan: ' + error);
      }
    });
  }
</script>
