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
      Piutang
    </h1>
  </section>
  
  <section class="content" >
    <div class="action-container">
      
      <button disabled="true" id="btn_faktur" title="Cetak Faktur" onclick="cetak_faktur()" class="btn btn-block btn-default">
        <i class="fa fa-print "></i>
        <span>Faktur</span>
      </button>
      <button disabled="true" id="btn_cetak_bayar" title="Cetak Bukti Penerimaan Pembayaran" onclick="cetak_faktur_pembayaran()" class="btn btn-block btn-default">
        <i class="fa fa-print "></i>
        <span>Pembyrn</span>
      </button>
      <button id="btn_close"  onclick="keluar()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close "></i>
      </button>
    </div>
    <div class="nav-tabs-custom isi-container" id="so_tab">
      <ul class="nav nav-tabs">
        <li><a href="#ptab2" data-toggle="tab" aria-expanded="false"> Detail Piutang</a></li>
        <li class="active"><a href="#ptab1" data-toggle="tab" aria-expanded="false"> Daftar Piutang</a></li>
      </ul>
      <div class="tab-content" style="padding: 0">  
        <!-- /.tab-pane -->
        <div class="tab-pane active" id="ptab1" style="min-height: 550px;">
          <div class="box box-danger">
            <div class="box-header form-horizontal">
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
                    <select class="form-control input-sm" name="kolom" id="kolom" onchange="getData(0)">
                      <option value="a.SOCsNm" class="sk">Customer</option>
                      <option value="a.CsANo" class="sk">Kode Customer</option>
                      <option value="a.SOANo" class="sk">No. Nota</option>
                      <option value="a.SOTgl" class="sk">Tanggal</option>
                      <option value="s.SaNm" class="sk">Sales</option>
                      <option value="a.SOAlmt" class="sk">Alamat</option>
                      <option value="a.SOKet" class="sk">Keterangan</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <div class="input-group input-group-sm " >
                      <?php 
                      $q = "";
                      if ($this->input->get('q')) {
                        $q = str_replace_first("_","/", $this->input->get('q'));
                      }
                      if ($this->input->get('kolom')) {
                        $kolom = $this->input->get('kolom');
                      }
                      ?>
                      <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q ?>"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                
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
                      <option value="B">Belum Lunas</option>
                      <option value="BT" <?= $act=="jatuhtempo"?"selected":"" ?>>Belum Lunas (Jatuh Tempo)</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="input-group">
                  <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                    <option value="a.SOANo"> No</option>
                    <option value="a.SOTgl">Tanggal</option>
                    <option value="s.SaNm">Sales</option>
                    <option value="a.SOUsr">Kasir</option>
                    <option value="a.SOValue">Total</option>
                    <option value="(a.SOValue-a.SOTotByr)">Sisa Bayar</option>
                    <option value="a.SOCsNm">Customer</option>
                    <option value="a.CsANo">Kode Customer</option>
                    <option value="a.SOAlmt">Alamat</option>
                    <option value="a.SOKet">Keterangan</option>
                  </select>
                  <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                  </span>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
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
            </div>
            <?php echo $this->ajax_pagination->create_script(); ?>
            <div class="box-body" id="tbl_data" style="padding-top: 0">
              <div class="table-responsive" >
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th data="a.SOANo">No</th>
                      <th data="a.SOTglFnlz">Tgl Final</th>
                      <th data="a.SOPOS">POS</th>
                      <th data="a.SOTipe">Tipe</th>
                      <th data="a.SOTgl">Tanggal</th>
                      <th data="a.SOANo">SO</th>
                      <th data="a.SOKet">Keterangan</th>
                      <th data="a.SOSales">Sales</th>
                      <th data="a.SOUsr">Kasir</th>
                      <th data="a.SOValue">Total</th>
                      <th data="(a.SOValue-a.SOTotByr)">Sisa Bayar</th>
                      <th data="a.SOCsNm">Customer</th>
                      <th data="a.SOAlmt">Alamat</th>
                      <th data="a.SOHK">HK</th>
                      <th data="">Umur P</th>
                      <th data="p.TgANo">Tag Promo</th>
                    </tr>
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

  $(document).ready(function() {
    getData(0);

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
              url: site+"penagih/create",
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
          $('#modal_tdp').modal('show');
          $('#modal_tdp #ket').text("Limit Customer Meleibihi "+lim+"");
        } else {
          acctdp = true;
        }
      }else if($('#tbl_produk tbody>tr').length<1){
        acctdp = false;
        swal('Tambahkan miniman 1 produk');
      }else if($('#table_bayarso tbody>tr').length<1){
        acctdp = false;
        $('#modal_tdp').modal('show');
        $('#modal_tdp #ket').text("Akses Pembayaran TDP, Minimal DP: "+rp(dp)+" Dari Total"+rp(tot));
      }else if(byr < dp){
        acctdp = false;
        $('#modal_tdp').modal('show');
        $('#modal_tdp #ket').text("Akses Pembayaran DP Minimal : "+rp(dp)+" Pembayaran Anda : "+rp(byr));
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
          url: site+"penagih/create_action",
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
  function is_notfinal() {
    fnlz = $("#ptab2 input#SOTglFnlz").val();
    if (fnlz.trim()!="") {
      showMsg("Peringatan","Transaksi SO sudah finalize, tidak dapat diubah/dihapus");
      return false;
    } else {
      return true;
    }
  }
  function update(){
    var tgl = $("#SOTgl").val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
    }else{
      if (<?php echo cek_akses('so-2')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        if (pilih_data() && is_notfinal()) {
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
            url: site+"penagih/update",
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
      url: site+"penagih/delete_tag",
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
      url: site+"penagih/delete",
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
          url: site+"penagih/batal_finalize",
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
          url: site+"penagih/finalize",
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
      url: site+"penagih/read",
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
            cetak(site+"penagih/pdf/"+soano+"/cek");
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
      if (soano.trim()!="") {
        soano = soano.replace('/','_');
        cetak(site+"penagih/faktur/"+soano+"")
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
        soano = soano.replace('/','_');
        cetak(site+"penagih/faktur_pembayaran/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }
  function cetak_struk_kecil() {
    soano = $("#ptab2 input#SOANo").val();
    if (soano.trim()!="") {
      soano = soano.replace('/','_');
      cetak(site+"penagih/cetak_struk/"+soano+"")
    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }
  function cetak_struk_kecil_m() {
    soano = $("#ptab2 input#SOANo").val();
    if (soano.trim()!="") {
      soano = soano.replace('/','_');
      cetak(site+"penagih/cetak_struk_m/"+soano+"")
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
        cetak(site+"penagih/faktur_pajak/"+soano+"")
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