<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Rencana Setting Harga
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="Sethrg">Data Setting Harga</a></li>
    </ol>
  </section>
  <section class="content">
    <div class="action-container">
      <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >
        <i class="fa fa-plus-circle "></i>
      </button>
      <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">
        <i class="fa fa-pencil-square-o "></i>
      </button> 
      <button id="btn_lock" title="Lock / Unlock" onclick="lock()" class="btn btn-info btn-block">
        <i class="fa fa-lock "></i>
      </button> 
      <div class="action-devider"></div>
      <button disabled id="btn_hapus" title="Realisasi" onclick="realisasi()" class="btn btn-block btn-danger">
        <i>Rp</i>
      </button> 
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_lock" class="btn btn-warning btn-block" title="Copy promo" onclick="copy()"><i class="fa fa-copy "></i></button>
      <div class="action-devider"></div>
      <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
        <i class="fa fa-check "></i>
      </button>
      <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close "></i>
      </button>
    </div>
    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Setting Harga</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Setting Harga</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
            <div class="box-header">
              <div class="form-horizontal">
                <div class="col-sm-offset-7 col-sm-2"> 
                  <select class="form-control input-sm text-right" name="kolom" id="kolom">
                    <option value="a.SHANo"> Setting Harga</option>
                    <option value="a.SHTgl">Tgl Buat</option>
                    <option value="a.SHTglRnc">Tgl Rencana</option>
                    <option value="a.SHKet">Keterangan</option>
                  </select>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <div class="input-group input-group-sm">
                      <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q ?>"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)">
                          <i class="fa fa-refresh"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-sm-offset-6 col-sm-6">
                  <div class="form-group">
                    <label class="control-label col-sm-6 ">Realisasi :</label>
                    <div class="col-sm-6">
                      <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                        <option value=""></option>
                        <option value="N">Belum</option>
                        <option value="Y">Sudah</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="col-sm-offset-3 col-sm-3">
                     <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                      <option value="f.PdANo">Kode Produk</option>
                      <option value="f.PdNm">Nama Produk</option>
                      <option value="g.MrANo">Kode Merk</option>
                      <option value="g.MrNm">Nama Merk</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                  </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-sm-6 ">Loked :</label>
                    <div class="col-sm-6">
                      <select class="form-control input-sm" name="locked" id="locked" onchange="getData(0)">
                        <option value=""></option>
                        <option value="N">Tidak</option>
                        <option value="Y">Ya</option>
                      </select>
                    </div>
                  </div>
              </div>
              <div class="col-sm-6">
                <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
              </div>
            </div>
          </div>

          <?php echo $this->ajax_pagination->create_script() ?>
          <div class="box-body" id="tbl_data">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Setting Harga #</th>
                    <th>Tanggal Buat</th>
                    <th>Tanggal Rencana</th>
                    <th>Tanggal Realisasi</th>
                    <th>Keterangan</th>
                    <th>Lock</th>
                  </tr>
                </thead>
                <tbody>

                </tbody>
              </table>
            </div>
          </div>
          <div class="box-footer">
            
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</div>

<div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock</h4>
      </div>
      <div class="modal-body">
        <p>Yakin mengunci(lock) / buka kunci (unlock) transaksi <strong><span id="lo_po"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" name="lock" id="btnlock" value="" onclick="do_lock($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
          <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="do_lock($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal fade bs-example-modal-sm" id="modalcopy" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-copy"></i> Konfirmasi Copy Rencana Setting Harga</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>No Setting Harga</label>
          <input readonly type="text" id="SHANoCopy" class="form-control">
        </div>
        <div class="form-group">
          <textarea readonly id="KetCopy" class="form-control"></textarea> 
        </div>
        <div class="form-group">
          <button onclick="proses_copy()" type="button" class="btn btn-success"><i class="fa fa-check"></i> Proses</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
    show_detail("",false);
  });

  function lock(){
    if (<?php echo cek_akses('rsh-3')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      SHANo = $("#detail input#SHANo").val();
      if (SHANo.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalLock #lo_pd').text(SHANo);
        $('#modalLock #btnlock').val(SHANo);
        $('#modalLock #btnunlock').val(SHANo);
        if ($("#btnstslock").val()=="Y") {
          $('#modalLock #btnlock').hide();
          $('#modalLock #btnunlock').show();
        } else {
          $('#modalLock #btnlock').show();
          $('#modalLock #btnunlock').hide();
        }
        $('#modalLock').modal('show');
      }
    }
  }

  function do_lock(PdANo) {
    $.ajax({
      url: site+"sethrg/lock",
      type: "post",
      data: {'SHANo':SHANo}
    })
    .done(function (data){
      $('#modalLock').modal('hide');
      if (data.trim()=="lock") {
        showMsg('Informasi','Data Set Harga <strong>'+SHANo+'</strong> berhasil dilock');
        show_detail(SHANo);
        $('#btn_lock').html('<i class="fa fa-lock "></i>');
      } if (data.trim()=="unlock") {
        showMsg('Informasi','Data Set Harga <strong>'+SHANo+'</strong> berhasil diunlock');
        show_detail(SHANo);
        $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
      } else if(data.trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail(SHANo);
      } 
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }


  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  function show_detail(SHANo = "", tab = true) {
    if (tab) {
      ganti_tab("detail");
    }
    $("#btn_new").attr("disabled", false);
    $("#btn_edit").attr("disabled", false);
    $("#btn_hapus").attr("disabled", false);
    $("#btn_cetak").attr("disabled", false);
    $("#btn_lock").attr("disabled", false);
    $("#btn_simpan").attr("disabled", true);
    $("#btn_close").attr("disabled", true);

    $.ajax({
      url: site+"sethrg/read",
      type: "post",
      data: {'SHANo':SHANo}
    })
    .done(function (data){
      $("#detail").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function baru() {
    if (<?php echo cek_akses('rsh-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      ganti_tab('detail');
      $("#btn_new").attr("disabled", true);
      $("#btn_edit").attr("disabled", true);
      $("#btn_hapus").attr("disabled", true);
      $("#btn_lock").attr("disabled", true);
      $("#btn_cetak").attr("disabled", true);
      $("#btn_close").attr("disabled", false);
      $("#btn_simpan").attr("disabled", false);

      $.ajax({
        url: site+"sethrg/create",
        type: "post"
      })
      .done(function (data){
        $("#detail").html(data);
        $('#tab2 input[type=number],input[type=text]').attr("readonly",true);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function edit() {
    if (<?php echo cek_akses('rsh-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      SHANo = $("#detail input#SHANo").val();
      if (SHANo.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        ganti_tab('tetail');
        $("#btn_new").attr("disabled", true);
        $("#btn_edit").attr("disabled", true);
        $("#btn_hapus").attr("disabled", true);
        $("#btn_lock").attr("disabled", true);
        $("#btn_cetak").attr("disabled", true);
        $("#btn_simpan").attr("disabled", false);
        $("#btn_close").attr("disabled", false);
        $.ajax({
          url: site+"sethrg/update",
          type: "post",
          data: {'SHANo':SHANo}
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

  function batal() {
    show_detail();
  }

  function hapus(){
    if (<?php echo cek_akses('rsh-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      PdANo = $("#detail input#PdANo").val();
      if (PdANo.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalHapus #hps_id').text(PdANo);
        $('#modalHapus #btnhapus').val(PdANo);
        $('#modalHapus').modal('show');
      }
    }
  }

  function hapus_produk(PdANo) {
    $.ajax({
      url: site+"sethrg/delete",
      type: "post",
      data: {'PdANo':PdANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');

      if (data.trim()=="ok") {
        showMsg('Informasi','Produk <strong>'+PdANo+'</strong> berhasil dihapus');
        show_detail();
      } else if(data.trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function valid(paren) {
    input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
    $('.form-group').removeClass("has-error");
    is_valid = true;
    for (var i = 0; i < input.length; i++) {
      label = $(input[i]).closest('.form-group').find('label').text();
      if ($(input[i]).val()=='') {
        showMsg("Peringatan","Kolom "+label+" wajib diisi");
        $(input[i]).closest(".form-group").addClass("has-error");
        $(input[i]).focus();
        if(!$(input[i]).is(":visible")){
          $(".isi-container a[href='#tab1']").tab('show');
        }
        is_valid = false;
        break;
      }
      if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
        if (parseFloat($(input[i]).val())<=0) {
          showMsg("Peringatan","Kolom "+label+" tidak boleh 0");
          $(input[i]).closest(".form-group").addClass("has-error");
          $(input[i]).focus();
          is_valid = false;
          break;
        }
      }
    } 
    return is_valid;
  }
  function valid_tbl() {
    inp = $('#tbl_produk tbody>tr');
    vld = false;
    if (inp.length>0) {vld = true;}
    if (!vld) {
      showMsg("Peringatan","Silahkan tambahkan produk");
    }
    return vld;
  }

  function simpan() {
    if(valid_tbl()){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"sethrg/create_action",
        type: "post",
        data : post,
        beforeSend: function(){
          $("#loading").show();
        },
        success: function(data) {
          if (data.trim()=="simpan") {
            showMsg('Informasi','Set Harga Produk  <strong>'+post.SHANo+'</strong> berhasil disimpan');
            show_detail(post.SHANo);
          } else if(data.trim()=='edit') {
            showMsg('Informasi','Set Harga Produk  <strong>'+post.SHANo+'</strong> berhasil diubah');
            show_detail(post.SHANo.trim());
          } else {
            showMsg("Peringatan",data);
          }
          history.pushState(null, null, '<?php echo base_url() ?>sethrg');
          $("#loading").hide();
        },
        error: function(jqXHR, exception)
        {
         $("#loading").hide();
         console.log(jqXHR.responseText);
       }
     });
    }
  }

  $('.clear-0').focusout(function() {
    $(this).val(parseFloat($(this).val().replace(',','')).toLocaleString(locale,{minimumFractionDigits:2}));
  });

  function realisasi() {
    if (<?php echo cek_akses('realsh')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
     SHANo = $('#SHANo').val();
     if (SHANo.trim()==""){
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
     $.ajax({
      url : site+"sethrg/realisasi",
      type:"post",
      data: {
        'SHANo':SHANo
      },
      beforeSend: function(){
        $("#loading").show();
      },
      success: function(data) {
        if (data.trim()=="ok") {
          $("#loading").hide();
          showMsg('Informasi','Realisasi Setting Harga Berhasil');
        }else{
          showMsg('Peringatan','Gagal realisasi');
          $("#loading").hide();
        }

      },
      error: function(jqXHR, exception)
      {
        showMsg('Peringatan','Gagal Set Harga');
        $("#loading").hide();
        console.log(jqXHR.responseText);
      }                     
    })
   }
 }
}
function his_realisasi() {
  SHANo = $('#SHANo').val();
  $.ajax({
    url: site+"sethrg/his_realisasi",
    type: "post",
    data: {
      'SHANo':SHANo
    }
  })
  .done(function (data){
    $("#tbl_realisasi tbody").html(data);
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

function copy(){
  SHANo = $('#detail #SHANo').val();
  SHKet = $('#ket').val();
  if(SHANo.trim()==""){
    showMsg("Peringatan","Silahkan pilih data dahulu");
  }else{
    $('#modalcopy #SHANoCopy').val(SHANo.trim());
    $('#modalcopy #KetCopy').val(SHKet.trim());
    $('#modalcopy').modal("show");
  }
}

function proses_copy(){
  SHANo = $('#modalcopy #SHANoCopy').val();
  $.ajax({
      url: site+"sethrg/copy_produk",
      type: "post",
      data :{'SHANo':SHANo},
    })
    .done(function (data){
      console.log(data);
      ex = data.split("|");
      if (ex[0].trim()=="simpan") {
        show_detail(ex[1].trim(), false);
        showMsg("Informasi", "Setting Promo "+ex[1]+" Berhasil");
      }
      $('#modalcopy').modal("hide");
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
}


function cari_produk(){
  $('#modal_cari_produk').modal('show');
  $('#modal_cari_produk #kode').val($("#detail #id_sup").val());
  $('#modal_cari_produk #kode').attr("readonly",false);
  $("#modal_cari_produk #kirim option[value='Y']").remove();
  $("#modal_cari_produk #kirim option[value='']").remove();
  getData_produk(0);
}
function hitung_diskon_prsnHJK(){
  hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
  hpp = parseFloat($("#rhjk").val().replace(/[^0-9-.]/g,''));
  lama = parseFloat($("#rhjk_lama").val().replace(/[^0-9-.]/g,''));
  var sishjk = parseFloat($("#rhjk_lama").val().replace(/[^0-9-.]/g,''))-hpp;
  if (Math.abs(sishjk)>100) {
    $("#rhjk_dis1").val(rp(((hrg-hpp)/hrg)*100));
    $("#rhjk_dis2").val("0");
    $("#rhjk_dis3").val("0");
  }
}
function hitung_diskon_prsnHJKmin(){
  hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
  hpp = parseFloat($("#rhjk_min").val().replace(/[^0-9-.]/g,''));
  lama = parseFloat($("#rhjk_min_lama").val().replace(/[^0-9-.]/g,''));
  var sis = parseFloat($("#rhjk_min_lama").val().replace(/[^0-9-.]/g,''))-hpp;
  if (Math.abs(sis)>100) {
    $("#rhjkmin_d1").val(rp(((hrg-hpp)/hrg)*100));
    $("#rhjkmin_d2").val("0");
    $("#rhjkmin_d3").val("0");
  }
}
function hitung_diskon_prsnHJD(){
  hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
  hpp = parseFloat($("#rhd").val().replace(/[^0-9-.]/g,''));
  lama = parseFloat($("#rhd_lama").val().replace(/[^0-9-.]/g,''));
  var sis = parseFloat($("#rhd_lama").val().replace(/[^0-9-.]/g,''))-hpp;
  if (Math.abs(sis)>100) {
    $("#rhd1").val(rp(((hrg-hpp)/hrg)*100));
    $("#rhd2").val("0");
    $("#rhd3").val("0");
  }
}
function hitung_diskon_prsnHJDmin(){
  hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
  hpp = parseFloat($("#rhdmin").val().replace(/[^0-9-.]/g,''));
  lama = parseFloat($("#rhdmin_lama").val().replace(/[^0-9-.]/g,''));
  var sis = parseFloat($("#rhdmin_lama").val().replace(/[^0-9-.]/g,''))-hpp;
  if (Math.abs(sis)>100) {
    $("#rhdmin1").val(rp(((hrg-hpp)/hrg)*100));
    $("#rhdmin2").val("0");
    $("#rhdmin3").val("0");
  }
}
function hitung_diskon_prsnHPP(){
  hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
  hpp = parseFloat($("#rhpp").val().replace(/[^0-9-.]/g,''));
  lama = parseFloat($("#rhpp_lama").val().replace(/[^0-9-.]/g,''));
  var sis = parseFloat($("#rhpp_lama").val().replace(/[^0-9-.]/g,''))-hpp;
  if (Math.abs(sis)>100) {
    $("#rhpp1").val(rp(((hrg-hpp)/hrg)*100));
    $("#rhpp2").val("0");
    $("#rhpp3").val("0");
  }
}
</script>
