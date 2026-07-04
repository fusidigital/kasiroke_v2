<style type="text/css">
  .swal-content {
    text-align: left;
  }
</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Transaksi Delivery Order 
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo base_url(); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Data Delivery</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file fa-2x"></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil fa-2x"></i></button>

      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o fa-2x"></i></button>
      <div class="action-devider"></div>

      <button type="button" id="btn_cetak" class="btn btn-default btn-block" title="Cetak" onclick="cetak_do()" ><i class="fa fa-print fa-2x"></i></button>
<!--       <button id="btn_faktur" title="Cetak Faktur" onclick="cetak_faktur()" class="btn btn-block btn-default">
        <i class="fa fa-print fa-2x"></i>
        <span>Faktur</span>
      </button> -->
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check fa-2x"></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times fa-2x"></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail DO</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar DO</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <!-- list -->
          <div class="box box-danger">
            <div class="box-header form-horizontal" style="padding-bottom: 0;">
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-3 col-sm-offset-3"> 
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="a.DOANo"> DO #</option>
                      <option value="a.DOTgl">Tgl DO</option>
                      <option value="c.SOTipe">Tipe SO</option>
                      <option value="b.GdKd">Gudang</option>
                      <option value="a.DOKet">Keterangan</option>
                      <option value="a.DOTglBK">Tanggal BK</option>
                      <option value="a.DONmSopir">Sopir</option>
                      <option value="IF(a.DOBookTgl='','N','Y')">Booking</option>
                      <option value="a.DOBookTgl">Tanggal Booking</option>
                      <option value="d.NoFaktur">No Faktur</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <div class="input-group input-group-sm">
                      <?php 
                      $q = "";
                      if ($this->input->get('q')) {
                        $q = $this->input->get('q');
                        $q = str_replace_first("_","/",$q);
                      }
                      ?>
                      <input type="text" placeholder="Tekan Enter" class="form-control" name="q" value="<?php echo $q ?>" id="keyword" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-6 control-label">Referensi SO # :</label>
                  <div class="col-sm-6">
                    <input type="text" name="input1" class="form-control input-sm">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status BK / Barang Keluar :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="bk" id="bk" onchange="getData(0)">
                      <option value=""></option>
                      <option value="SUDAH BK">Sudah BK</option>
                      <option value="BELUM BK">Belum BK</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
                    <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                      <option value="d.PdANo">Kode Produk</option>
                      <option value="e.PdNm">Nama Produk</option>
                      <option value="e.MrANo">Kode Merk</option>
                      <option value="f.MrNm">Nama Merk</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <?php
                    $p = "";
                    if ($this->input->get('p')) {
                      $p = $this->input->get('p');
                    }
                    ?>
                    <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="kode" id="kode" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                  </div>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="input-group">
                  <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                    <option value="" selected="">No</option>
                    <option value="a.DOTgl">Tanggal DO</option>
                    <option value="c.SOTipe">Tipe SO</option>
                    <option value="a.DOANo">DO #</option>
                    <option value="b.GdKd">Gudang</option>
                    <option value="a.DOKet">Keterangan</option>
                    <option value="a.DOTglBK">Tanggal BK</option>
                    <option value="a.DONmSopir">Sopir</option>
                    <option value="IF(a.DOBookTgl='','N','Y')">Booking</option>
                    <option value="a.DOBookTgl">Tgl Boking</option>
                  </select>
                  <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                    <span class="label label-default"> Belum BK</span>
                    <span class="label label-success"> Sudah BK</span>
                    <span class="label label-danger"> <i class="fa fa-check fa-fw"></i> Sudah cetak faktur</span>
                  </span>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6 ">. : </label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="select2" id="select2" onchange="getData(0)">
                      <option value=""></option>
                      <option value="Y">Ya</option>
                      <option value="N">Tidak</option>
                    </select>
                  </div>
                </div>
              </div>

            </div>

            <?php echo $this->ajax_pagination->create_script() ?>
            <div class="box-body" id="tbl_data">
              <div class="table-responsive" >
                <table class="table table-bordered" >
                  <thead>
                    <tr>
                      <th data="a.DOANo" class="text-center"><i class="fa fa-print fa-fw"></i></th>
                      <th data="a.DOANo" class="text-center">No</th>
                      <th data="a.DOTgl" class="text-center">Tanggal DO</th>
                      <th data="c.SOTipe" class="text-center">Tipe SO</th>
                      <th data="a.DOANo" class="text-center">DO #</th>
                      <th data="b.GdKd" class="text-center">Gudang</th>
                      <th data="a.DOKet" class="text-center">Keterangan</th>
                      <th data="a.DOTglBK" class="text-center">Tanggal BK</th>
                      <th data="a.DONmSopir" class="text-center">Sopir</th>
                      <th data="IF(a.DOBookTgl='','N','Y')" class="text-center">Booking</th>
                      <th data="a.DOBookTgl" class="text-center">Tgl Boking</th>
                    </tr>
                  </thead>
                  <tbody>

                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <!-- end of list -->
        </div>
      </div>
    </div>

  </section>
</div>


<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus DO</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus DO dengan nomor <strong><span id="hps_do"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="do_hapus($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>

<?php    
if (cek_akses('bkmdr')==0) {
  $tglmdr = "readonly";
  $tglbk ="";
}else{
  $tglmdr = "";
  $tglbk ="date";
}
?>

<div class="modal fade bs-example-modal-sm" id="dlg_bk" tabindex="-1" role="dialog" aria-labelledby="dlg_bk">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" >Konfirmasi BK</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="char">Tanggal BK : </label>
          <input <?php echo $tglmdr ?> type="text" class="form-control <?php echo $tglbk ?>" name="set_tglbk" id="set_tglbk" value="<?php echo date('d/m/Y') ?>" />
        </div>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="do_bk()"><i class="fa fa-truck"></i> BK</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal fade bs-example-modal-sm" id="dlg_batalbk" tabindex="-1" role="dialog" aria-labelledby="dlg_batalbk">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" >Konfirmasi batal BK</h4>
      </div>
      <div class="modal-body">
        <p>Yakin akan membatalkan BK dengan DO nomor <strong><span id="pesan_batal_bk"></span></strong> ?</p>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="bkrefbooking()"><i class="fa fa-truck"></i> Batalkan BK</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal fade bs-example-modal-sm" id="dlg_simpanDOBO" tabindex="-1" role="dialog" aria-labelledby="dlg_batalbk">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" >Simpan DO</h4>
      </div>
      <div class="modal-body">
        <button onclick="simpan_biasa('N')" style="width: 250px;margin:4px;" type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-check"></i> Simpan DO</button>
        <button onclick="simpan_biasa('Y')" style="width: 250px;margin:4px;" type="button" class="btn btn-warning" data-dismiss="modal"><i class="fa fa-check"></i> Simpan DO Langsung Booking</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  var site = "<?php echo site_url();?>";

  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });

  $(function() {
    <?php if ($act=="create" && $id_sct!=null) { ?>
      baru('<?php echo $id_sct ?>');
    <?php } else { ?>
      show_detail("",false);
    <?php } ?>
    <?php if ($q!="" || $p!="") { ?>
      getData(0);
    <?php } ?>

    //MARK
    // baru()
  });

  function valid(paren) {
    input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
    $('.form-group').removeClass("has-error");
    is_valid = true;
    for (var i = 0; i < input.length; i++) {
      label = $(input[i]).closest('.form-group').find('label').text();
      if ($(input[i]).val().trim()=='') {
        swal("Peringatan","Kolom "+label+" wajib diisi","error").then((value) => {
          $(input[i]).closest(".form-group").addClass("has-error");
          $(input[i]).focus();
          if(!$(input[i]).is(":visible")){
            $(".isi-container a[href='#tab1']").tab('show');
          }
        });
        is_valid = false;
        break;
      }
      if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
        if (parseFloat($(input[i]).val().trim())<=0) {
          swal("Peringatan","Kolom "+label+" tidak boleh 0","error").then((value) => {
            $(input[i]).closest(".form-group").addClass("has-error");
            $(input[i]).focus();
          });
          is_valid = false;
          break;
        }
      }
    } 
    return is_valid;
  }

  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  function show_detail(doano = "", tab = true) {
    if (tab) {
      ganti_tab("detail");
    }
    $('#btn_baru').removeAttr("disabled");
    $('#btn_edit').removeAttr("disabled");
    $('#btn_edit_faktur').removeAttr("disabled");
    $('#btn_hapus').removeAttr("disabled");
    $('#btn_bk').removeAttr("disabled");
    $('#btn_cetak').removeAttr("disabled");
    $('#btn_faktur').removeAttr("disabled");
    $('#btn_simpan').attr("disabled",true);
    $('#btn_batal').attr("disabled",true);
    $.ajax({
      url: site+"delivery/read",
      type: "post",
      data: {'doano':doano}
    })
    .done(function (data){
      $("#detail").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function baru(id = "") {
    if (<?php echo cek_akses('do-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      ganti_tab('detail');
      $('#btn_baru').attr("disabled",true);
      $('#btn_edit').attr("disabled",true);
      $('#btn_edit_faktur').attr("disabled",true);
      $('#btn_hapus').attr("disabled",true);
      $('#btn_bk').attr("disabled",true);
      $('#btn_cetak').attr("disabled",true);
      $('#btn_faktur').attr("disabled",true);
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_batal').removeAttr("disabled");
      if (id!="") {id = "/"+id}
        $.ajax({
          url: site+"delivery/create"+id,
          type: "post"
        })
      .done(function (data){
        $("#detail").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function edit() {
    var tgl = $("#DOTgl").val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
    }else{
      if (<?php echo cek_akses('do-2')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        if ($('#final').val()!="") {
          showMsg("Peringatan","SO Sudah Final");
        }else{
          doano = $("#detail input#DOANo").val();
          tglbk = $("#detail input#DOTglBK").val();
          if (doano.trim()=="") {
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else if(tglbk.trim()!=""){
            showMsg("Peringatan","Silahkan batalkan BK terlebih dahulu karena DO yang sudah di BK tidak dapat diubah/dihapus");
          } else{
            if (valid_nofaktur() && cek_sj()) {
              ganti_tab('detail');
              $('#btn_baru').attr("disabled",true);
              $('#btn_edit').attr("disabled",true);
              $('#btn_edit_faktur').attr("disabled",true);
              $('#btn_hapus').attr("disabled",true);
              $('#btn_bk').attr("disabled",true);
              $('#btn_cetak').attr("disabled",true);
              $('#btn_faktur').attr("disabled",true);
              $('#btn_simpan').removeAttr("disabled");
              $('#btn_batal').removeAttr("disabled");
              $.ajax({
                url: site+"delivery/update",
                type: "post",
                data: {'doano':doano}
              })
              .done(function (data){
                if (data.trim()!="notfound") {
                  $("#detail").html(data);
                } else {
                  showMsg("Peringatan","Data tidak ditemukan");
                }
              })
              .fail(function (jqXHR, textStatus, errorThrown){
                console.error("The following error occurred: "+textStatus, errorThrown);
                console.log(jqXHR.responseText);
              });
            }
          }
        }
      }
    }
  }

  function edit_faktur() {
    doano = $("#detail input#DOANo").val();
    if (<?php echo cek_akses('fpdo')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else{
      if (doano.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        ganti_tab('detail');
        $('#btn_baru').attr("disabled",true);
        $('#btn_edit').attr("disabled",true);
        $('#btn_edit_faktur').attr("disabled",true);
        $('#btn_hapus').attr("disabled",true);
        $('#btn_bk').attr("disabled",true);
        $('#btn_cetak').attr("disabled",true);
        $('#btn_faktur').attr("disabled",true);
        $('#btn_simpan').removeAttr("disabled");
        $('#btn_batal').removeAttr("disabled");
        $.ajax({
          url: site+"delivery/update_faktur",
          type: "post",
          data: {'doano':doano}
        })
        .done(function (data){
          if (data.trim()!="notfound") {
            $("#detail").html(data);
          } else {
            showMsg("Peringatan","Data tidak ditemukan");
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }
  }

  function hapus(){
    var tgl = $("#DOTgl").val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
    }else{
      if (<?php echo cek_akses('do-4')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        if ($('#final').val()!="") {
          showMsg("Peringatan","SO Sudah Final");
        }else{
          if (valid_nofaktur() && cek_sj() && cek_rj()) {
            doano = $("#detail input#DOANo").val();
            tglbk = $("#detail input#DOTglBK").val();
            if (doano.trim()==""){
              showMsg("Peringatan","Silahkan pilih data dahulu");
            } else if(tglbk.trim()!=""){
              showMsg("Peringatan","Silahkan batalkan BK terlebih dahulu karena DO yang sudah di BK tidak dapat diubah/dihapus");
            } else {
              $('#modalHapus #hps_do').text(doano);
              $('#modalHapus #btnhapus').val(doano);
              $('#modalHapus').modal('show');
            }
          }
        }
      }
    }
  }

  function do_hapus(doano) {
    var tgl = $("#DOTgl").val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
    }else{
      $.ajax({
        url: site+"delivery/delete",
        type: "post",
        data: {'doano':doano}
      })
      .done(function (data){
        console.log(data);
        $('#modalHapus').modal('hide');
        if (data.trim()=="OK") {
          showMsg('Informasi','Data DO <strong>'+doano+'</strong> berhasil dihapus');
          show_detail();
        } else if(data.trim()=="notfound"){
          showMsg("Peringatan","Data tidak ditemukan");
          show_detail();
        } else if(data.trim()=="BK"){
          showMsg("Peringatan","Silahkan batalkan BK terlebih dahulu karena DO yang sudah di BK tidak dapat diubah/dihapus");
        } else if(data.trim()=="RJ"){
          showMsg("Peringatan","SO sudah ada Retur Jual, DO tidak bisa dihapus");
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function bk() {
    doano = $("#detail input#DOANo").val();
    if (doano.trim()!="") { 
      if ($("#detail #DOTglBK").val()=="") {
        if (<?php echo cek_akses('dobk')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses BK");
        }else{
          $('#dlg_bk').modal('show');
        }
      } else {
        if (<?php echo cek_akses('batalbk')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses Batal BK");
        }else{
          if ($("#detail #SOTglFnlz").val()!="") {
            showMsg("Peringatan","SO Sudah Final Tidak Bisa Dibatalkan");
          } else if(cek_rj()){
            $('#dlg_batalbk').modal('show');
          }
        }
      } 
    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }

  function bkrefbooking() {
    swal("Konfirmasi","Simpan Batal BK Sebagai Booking?",{
      buttons: {
        cancel: "Batal",
        no: {
          text: "Ya",
          value: "Y",
        },
        yes: {
          text: "Tidak",
          value: "N",
        },
      },
    }).then((val) => {
      if (val.trim()=="Y") {
        batal_bk("Y");
      }else if(val.trim()=="N"){
        batal_bk("N");
      }
    });
  }

  function batal_bk(bo) {
    if (<?php echo cek_akses('batalbkboo')?"1":"0"; ?>==0 && bo=="Y") {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      doid = $("#detail #DOANo").val();
      tgl_bk = $("#set_tglbk").val();
      $.ajax({
        url: site+"delivery/batal_bk/"+bo,
        type: "post",
        data: {
          'do':doid, 'tgl' : tgl_bk
        },
        beforeSend: function() {
          $("#loading").show();
        }
      })
      .done(function (data){
        $("#loading").hide();
        if (data.trim()=="BK") {
          $("#DOTglBK").val("");
          bkrefbooking();
          showMsg("Informasi","BK untuk DO "+doid+" berhasil di batalkan");
        } else{
          if (data=='') {
            data = "Data DO <b>"+doid+"</b> GAGAL di Batal BK<br>Cek Koneksi Komputer anda, Tekan F5 (Refresh) kemudian coba BK lagi";
          }
          showMsg("Peringatan",data);
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        $("#loading").hide();
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
  function do_bk() {
    doid = $("#detail #DOANo").val();
    tgl_bk = $("#set_tglbk").val();
    $.ajax({
      url: site+"delivery/bk",
      type: "post",
      data: {
        'do':doid, 'tgl' : tgl_bk
      },
      beforeSend: function() {
        $('#loading').show();
      }
    })
    .done(function (data){
      $('#loading').hide();
      if (data.trim()=="OK") {
        $("#DOTglBK").val(tgl_bk);
        showMsg("Informasi","Data DO "+doid+" berhasil di BK");
      } else{
        if (data=='') {
          data = "Data DO <b>"+doid+"</b> GAGAL di BK<br>Cek Koneksi Komputer anda, Tekan F5 (Refresh) kemudian coba BK lagi";
        }
        showMsg("Peringatan",data);
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      $("#loading").hide();
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function cetak_do() {
    doano = $("#detail input#DOANo").val();
    if (<?php echo cek_akses('do-5')?"1":"0"; ?>==0) {
        doano = doano.replace('/','-');
        cetak(site+"delivery/pdf/"+doano+"/html/"+val);
    }else{
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }
  }

  function cek_aproval_sj() {
    doano = $("#detail input#DOANo").val();
    $.ajax({
      url: site+"delivery/cek_aproval_sj",
      type: "post",
      data : {'doano':doano}
    })
    .done(function (data){
      if (data.trim()=="TRUE") {
        doano = $("#detail input#DOANo").val();
        if (doano.trim()!="") {
          swal("Konfirmasi","Cetak "+doano+" pada kertas ukuran setengah halaman?",{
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
              doano = doano.replace('/','-');
              cetak(site+"delivery/pdf/"+doano+"/html/"+val);
            }
          });

        } else {
          showMsg("Peringatan","Silahkan pilih data dahulu");
        }
      } else {
        showMsg("Peringatan","DO Belum dibuatkan Surat Jalan atau Surat Jalan belum diaproval");
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
      showMsg("Peringatan","Gagal Menyimpan Data");
    });
  }

  function batal() {
    show_detail();
  }

  function cek_sj() {
    vld = true;
    tr = $("#detail #tbl_produk tbody>tr");
    for (var i = 0; i < tr.length; i++) {
      sj = $($(tr[i]).find("td")[15]).text();
      if(sj.trim()=="YA"){
        showMsg("Peringatan", "Tidak Bisa Edit/Hapus, Sudah ada Surat Jalan");
        vld = false;
        break;
      }
    }
    return vld;
  }

  function cek_rj() {
    vld = true;
    tr = $("#detail #tbl_produk tbody>tr");
    for (var i = 0; i < tr.length; i++) {
      sj = $($(tr[i]).find("td")[11]).text().trim();
      qty = $($(tr[i]).find("td")[13]).text().trim();
      if (qty!="0") {
        if(sj.trim()!="0"){
          showMsg("Peringatan", "Tidak Bisa Batal BK/Hapus DO, Sudah ada Retur Jual");
          vld = false;
          break;
        }
      }
    }
    return vld;
  }

  function valid_tbldo() {
    inp = $('#tbl_produk tbody>tr input[type=number]');
    vld = false;
    for (var i = 0; i < inp.length; i++) {
      if(parseFloat($(inp[i]).val())>0){
        vld = true;
        break;
      }
    }
    if (!vld) {
      showMsg("Peringatan","Silahkan isi quantity barang yang di DO.");
    }
    return vld;
  }

  function valid_nofaktur() {
    vld = true;
    tr = $("#detail #tbl_produk tbody>tr");
    for (var i = 0; i < tr.length; i++) {
      fkt = $($(tr[i]).find("td")[1]).text();
      if(fkt.trim()!=""){
        showMsg("Peringatan","Tidak Dapat Edit DO, Sudah Ada Faktur");
        vld = false;
        break;
      }
    }
    return vld;
  }

  function valid_qtydo() {
    vld = true;
    inqty = $("#detail #tbl_produk input[type='number']");
    for (var i = 0; i < inqty.length; i++) {
      $(inqty[i]).removeClass("has-error");
      if(parseFloat($(inqty[i]).val()) > parseFloat($(inqty[i]).attr("max"))){
        call = function() {
          $(inqty[i]).addClass("has-error");
          $(inqty[i]).focus();
        };
        showMsg("Peringatan","QTY DO melebihi QTY SO yang belum dikirim",call);
        vld = false;
        break;
      }
    }
    return vld;
  }

  function simpan() {
      simpan_biasa("N");
  }

  function simpan_biasa(booking) {
    if(valid('#detail') && valid_tbldo() && valid_qtydo()){
      $('#btn_simpan').attr("disabled",true);
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"delivery/create_action/"+booking,
        type: "post",
        data : post,
        beforeSend : function() {
          $("#loading").show();
        }
      })
      .done(function (data){
        $("#loading").hide();
        if (data.trim()=="simpan") {
          showMsg('Informasi','Data DO <strong>'+post.DOANo+'</strong> berhasil disimpan', cetak_do);
          show_detail(post.DOANo);
        } else if(data.trim()=='edit') {
          showMsg('Informasi','Data DO <strong>'+post.DOANo+'</strong> berhasil diubah', cetak_do);
          show_detail(post.DOANo);
        } else {
          showMsg("Peringatan",data);
        }
        history.pushState(null, null, '<?php echo base_url() ?>delivery');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
        showMsg("Peringatan","Gagal Menyimpan Data");
      });
    }
  }

  function cetak_faktur() {
    if (<?php echo cek_akses('do-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else if ($("#DOTglBK").val()=="") {
      showMsg("Peringatan","DO Belum BK");
    }else{
      doano = $("#DOANo").val();
      if (doano.trim()!="") {
        doano = doano.replace('/','_');
        cetak(site+"delivery/faktur/"+doano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }
  $(document).keydown(function(key) {
    if (key.keyCode==113) { 
      baru();
    }else if (key.keyCode==115) {
      simpan();
    }
  });
</script>