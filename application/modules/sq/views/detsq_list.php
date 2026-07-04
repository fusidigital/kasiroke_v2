<div class="modal fade" id="modalHapus" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Produk</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus Produk dengan nomor <strong><span id="hps_pd"></span></strong> dalam SQ ini?</p>
        <span style="display: none;" id="seq"></span>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btnhapus" value="" onclick="hapus_pd_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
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
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus SQ</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus SQ dengan nomor <strong><span id="hps_so"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btn_hpsso" value="" onclick="hapus_so_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>
<!-- acc hjk -->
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

<div class="content-wrapper" style="background: #eeeeee;">
  <section class="content-header">
    <h1>
      Keranjang Belanja
    </h1>
  </section>

  <section class="content" >
    <div class="action-container">
      <button id="btn_new" onclick="baru()" class="btn btn-block btn-default" >
        <i class="fa fa-plus fa-2x"></i>
      </button>
      <button disabled="true" id="btn_edit" title="Edit" onclick="update()" class="btn btn-block btn-primary">
        <i class="fa fa-pencil-square-o fa-2x"></i>
      </button> 
      <button disabled="true" id="btn_cetak" title="Cetak" onclick="cetak_struk_kecil()" class="btn btn-block btn-default">
        <i class="fa fa-print fa-2x"></i>
        <span></span>
      </button> 
      <button id="btn_simpan" onclick="simpan_sq()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
        <i class="fa fa-check fa-2x"></i>
      </button>
      <button id="btn_close"  onclick="keluar()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close fa-2x"></i>
      </button>
    </div>

    <div class="nav-tabs-custom isi-container" id="so_tab">
      <ul class="nav nav-tabs">
        <li><a href="#ptab2" data-toggle="tab" aria-expanded="false"> Detail SQ</a></li>
        <li class="active"><a href="#ptab1" data-toggle="tab" aria-expanded="false"> Daftar SQ</a></li>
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
                      <option value="a.SOANo"> No. SQ</option>
                      <option value="a.RefSO"> No. SO</option>
                      <option value="a.SOTglFnlz">Tgl Final</option>
                      <option value="a.SOPOS">POS</option>
                      <option value="a.SOTipe">Tipe</option>
                      <option value="a.SOTgl">Tanggal</option>
                      <option value="s.SaNm">Sales</option>
                      <option value="a.SOUsr">Kasir</option>
                      <option value="a.SOValue">Total</option>
                      <option value="a.SOCsNm">Customer</option>
                      <option value="a.CsANo">Kode Customer</option>
                      <option value="a.SOAlmt">Alamat</option>
                      <option value="a.SOKet">Keterangan</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <div class="input-group input-group-sm " >
                      <?php 
                      $q = "";
                      if ($this->input->get('q')) {
                        $q = $this->input->get('q');
                        $q = str_replace_first("_","/",$q);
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
                  <label class="control-label col-sm-6 ">Tipe SQ :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="tipe" id="tipe" onchange="read_so($(this).val())">
                      <option value="K">Konsumen</option>
                      <option value="D">Distributor</option>
                      <option value="C">Toko</option>
                    </select>
                  </div> 
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status di SO :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="lunas" id="lunas" onchange="getData(0)">
                      <option value=""></option>
                      <option value="L">Sudah</option>
                      <option value="B">Belum</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="input-group">
                  <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                    <option value="a.SOANo"> No. SQ</option>
                    <option value="a.SOTglFnlz">Tgl Final</option>
                    <option value="a.SOPOS">POS</option>
                    <option value="a.SOTipe">Tipe</option>
                    <option value="a.SOTgl">Tanggal</option>
                    <option value="s.SaNm">Sales</option>
                    <option value="a.SOUsr">Kasir</option>
                    <option value="a.SOValue">Total</option>
                    <option value="a.SOCsNm">Customer</option>
                    <option value="a.CsANo">Kode Customer</option>
                    <option value="a.SOAlmt">Alamat</option>
                    <option value="a.SOKet">Keterangan</option>
                  </select>
                  <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                    <span class="label label-success"> Sudah di SO</span>
                    <span class="label label-default"> Belum di SO</span>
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
                      <th data="a.RefSO">No. SO</th>
                      <th data="a.SOTipe">Tipe</th>
                      <th data="a.SOTgl">Tanggal</th>
                      <th data="a.SOANo">SO</th>
                      <th data="a.SOKet">Keterangan</th>
                      <th data="a.SOSales">Sales</th>
                      <th data="a.SOUsr">Kasir</th>
                      <th data="a.SOValue">Total</th>
                      <th data="a.SOCsNm">Customer</th>
                      <th data="a.SOAlmt">Alamat</th>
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

<script type="text/javascript">
  var uid_ = "<?php echo substr($this->session->userdata('user_id'), strlen($this->session->userdata('user_id'))-2,strlen($this->session->userdata('user_id'))); ?>";
  var id_ = uid_+Math.floor(Date.now());

  $(document).ready(function() {
    read("", false);
    <?php if ($q!="" || $p!=""): ?>
      getData(0);
    <?php endif ?>
    getData(0);

    <?php if($draft!='0') { ?>
      baru('<?=$draft?>')
    <?php } ?>
  })


  function read_so(tipe) {
    getData(0); 
  }

  function baru(draft=0){
    if (<?php echo cek_akses('sq-1')?"1":"0"; ?>==0) {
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
        url: site+"sq/create/"+draft,
        type: "post",
        data: {}
      })
      .done(function(data) {
        $('#so_tab li>a[href="#ptab2"]').tab('show');
        $("#ptab2").html(data);
        $("#ptab2 #SOTipe").val($('#ptab1 #tipe').val());
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
      });
    }
  }

  function simpan_sq() {
    hitung_total_so();
    var tot = parseFloat($('#SOValue').val().replace(/[^0-9-.]/g,''));
    var dp = parseFloat((tot*30)/100);
    var SaANo = $('#SaANo').val();

    if (acctdp==false) {
      if($('#tbl_produk tbody>tr').length<1){
        acctdp = false;
        swal('Tambahkan miniman 1 produk');
      } else if(SaANo.trim()==""){
        act = function() {
          $('#SaNm').addClass("has-error");
          $('#SaNm').focus();
        }
        showMsg('Peringatan','Sales belum diisi',act);
      } else {
        acctdp = true;
      }
    }

    if(acctdp) {
      form = $('#ptab2 form');
      // inp = $(form).find('input,textarea,select');
      // var dtpost = {};
      // for (var i = 0; i < inp.length; i++) {
      //   dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
      //   if ($(inp[i]).attr('type')=="radio") {
      //     dtpost[$(inp[i]).attr('name')] = $('input[name='+$(inp[i]).attr('name')+']:checked').val();
      //   }
      // }
      var dtpost = {
        'SOTgl':$('#SOTgl').val(), 'csno':$('#csno').val(), 'csnm':$('#csnm').val(), 'so_alamat':$('#so_alamat').val(), 
        'SOKet':$('#SOKet').val(), 'SOTipe':$('#SOTipe').val(), 'SaANo':$('#SaANo').val(), 'SOTag':$('#SOTag').val(), 
        'SOValue':$('#SOValue').val(), 'SOFP':$('[name=SOFP]:checked').val(), 'action': $("#btn").val(), 'SOANo': $("#SOANo").val()
      }
      // console.log(dtpost);
      $.ajax({
        url: site+"sq/create_action",
        type: "POST",
        data : dtpost,
        beforeSend : function() {
          $("#loading").show();
        }
      })
      .done(function(data) {
        $("#loading").hide();
        dt = data.split("|");
        if (dt[0].trim()=="simpan") {
          $("#btn_simpan").attr("disabled", true);
          showMsg('Informasi','Data SQ <strong>'+dt[1].trim()+'</strong> berhasil disimpan', cetak_struk_kecil);
          read(dt[1].trim(),true,true);
        } else if(dt[0].trim()=='edit') {
          $("#btn_simpan").attr("disabled", true);
          showMsg('Informasi','Data SQ <strong>'+dt[1].trim()+'</strong> berhasil diubah', cetak_struk_kecil);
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
    if (<?php echo cek_akses('sq-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } 
    if ($("input#RefSO").val().trim() != "") {
      showMsg("Peringatan","SQ <b>"+$("#ptab2 input#SOANo").val()+"</b> tidak boleh diedit, dikarenakan SQ tersebut sudah terbentuk SO dengan nomor <b>"+$("input#RefSO").val()+"</b>");
    }
    else{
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
          url: site+"sq/update",
          type: "post",
          data: {'SOANo':SOANo}
        })
        .done(function (data){
          $('#so_tab li>a[href="#ptab2"]').tab('show')
          $("#ptab2").html(data)
          // tampil_tempo_sq('Update')
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
        });
      }
    }
  }

  function hapus() {
    if (<?php echo cek_akses('sq-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } 
    if ($("input#RefSO").val().trim() != "") {
      showMsg("Peringatan","SQ <b>"+$("#ptab2 input#SOANo").val()+"</b> tidak boleh diedit, dikarenakan SQ tersebut sudah terbentuk SO dengan nomor <b>"+$("input#RefSO").val()+"</b>");
    }else{

      if (pilih_data()) {
        $("#modalHapus_so #hps_so").text($("#ptab2 input#SOANo").val());
        $("#modalHapus_so #btn_hpsso").val($("#ptab2 input#SOANo").val());
        $("#modalHapus_so").modal("show");
      }
    }
  }

  function hapus_tagpromo(a) {
    $('#modalhapus_tag #hps_pd').text(a);
    $('#modalhapus_tag').modal('show');
    $('#modalhapus_tag #btnhapus').val(a);
    $("#modalhapus_tag").modal("show");
  }

  function hapus_tag_ya(a) {
    SOANo = $("#ptab2 input#SOANo").val();
    $.ajax({
      url: site+"sq/delete_tag",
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


  function hapus_so_y(a) {
    $.ajax({
      url: site+"sq/delete",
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
      url: site+"sq/read",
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
    if (<?php echo cek_akses('sq-5')?"1":"0"; ?>==0) {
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
            cetak(site+"sq/pdf/"+soano+"/cek");
          }
        });
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function cetak_faktur() {
    if (<?php echo cek_akses('sq-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else if ($("#ptab2 input#SOTglFnlz").val()=="") {
      showMsg("Peringatan","SO Belum FInalize");
    }else{

      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {
        soano = soano.replace('/','_');
        cetak(site+"sq/faktur/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function cetak_faktur_pembayaran() {
    if (<?php echo cek_akses('sq-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {
        soano = soano.replace('/','_');
        cetak(site+"sq/faktur_pembayaran/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function cetak_struk_kecil() {
    soano = $("#ptab2 input#SOANo").val();
    if(soano.trim()!="") {
      soano = soano.replace('/','_');
      cetak(site+"sq/cetak_struk/"+soano+"")

    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }

  function cetak_struk_kecil_m() {
    soano = $("#ptab2 input#SOANo").val();
    if (soano.trim()!="") {
      soano = soano.replace('/','_');
      cetak(site+"sq/cetak_struk_m/"+soano+"")
    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }

  function cetak_faktur_pajak() {
    if (<?php echo cek_akses('sq-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {
        soano = soano.replace('/','_');
        cetak(site+"sq/faktur_pajak/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

</script>
