<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>PENGAJUAN PROMO PRODUK</h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Data PP</a></li>
    </ol>
  </section>

  <section class="content" >
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file "></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>
      <button type="button" id="btn_lock" class="btn btn-info btn-block" title="Lock / Unlock" onclick="lock()"><i class="fa fa-lock "></i></button>
      <button type="button" id="btn_app" class="btn btn-warning btn-block" title="Approve PO" onclick="approve()"><i class="fa fa-check-square-o "></i></button>
      <div class="action-devider"></div>
      <button type="button" id="btn_cetak" class="btn btn-default btn-block" title="Cetak" onclick="cetak_pp()" ><i class="fa fa-print "></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail PP</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar PP</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <!-- list -->
          <div class="box box-danger">
            <div class="box-header form-horizontal">
              <div class="col-sm-offset-6 col-sm-6">
              <div class="col-sm-offset-2 col-sm-4"> 
                <select class="form-control input-sm text-right" name="kolom" id="kolom">
                  <option value="a.PPANo">PP#</option>
                  <option value="a.PPTgl">Tanggal</option>
                  <option value="c.UsrNm">Nama User</option>
                  <option value="b.SPANo">Kode Supplier</option>
                  <option value="b.SPNm">Nama Supplier</option>
                  <option value="a.PPKet">Keterangan</option>
                </select>
              </div>
              <?php 
              $q = "";
              if ($this->input->get('q')) {
                $q = $this->input->get('q');
                $q = str_replace_first("_","/",$q);
              }
              ?>
              <div class="col-sm-6">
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

                <div class="form-group">
                  <label class="control-label col-sm-6 ">Locked :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="locked" id="locked" onchange="getData(0)">
                      <option value=""></option>
                      <option value="Y">Ya</option>
                      <option value="N">Tidak</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status Approve :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="bm" id="bm" onchange="getData(0)">
                      <option value=""></option>
                      <option value="Y">Sudah Approve</option>
                      <option value="N">Belum Approve</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Di Aprove Oleh :</label>
                  <div class="col-sm-6">
                    <input type="text" name="input1" class="form-control input-sm">
                  </div>
                </div>
            </div>

            <div class="col-sm-6">
              <div class="input-group">
                <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                  <option value="a.PPANo">PP#</option>
                  <option value="a.PPTgl">Tanggal</option>
                  <option value="c.UsrNm">Nama User</option>
                  <option value="b.SPANo">Kode Supplier</option>
                  <option value="b.SPNm">Nama Supplier</option>
                  <option value="a.PPKet">Keterangan</option>
                </select>
                <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                   <span class="label label-default"> Belum di Aprove</span>
                  <span class="label label-success"> Sudah di Aprove</span>
                </span>
              </div>
            </div>
            <div class="col-sm-6">
              <?php
              $p = "";
              if ($this->input->get('p')) {
                $p = $this->input->get('p');
              }
              ?>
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
                  <input value="<?php echo $p ?>" type="text" class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                </div>
              </div>
            </div>
          </div>



          <?php echo $pp_script ?>
          <div class="box-body" id="tbl_data" style="padding-top: 0">
            <div class="table-responsive" >
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th data="a.PPANo" class="text-center">No</th>
                    <th data="a.PPTgl" class="text-center">Tanggal</th>
                    <th data="a.PPANo" class="text-center">#</th>
                    <th data="b.SaANo" class="text-center">Kode Sales</th>
                    <th data="b.SaNm" class="text-center">Nama Sales</th>
                    <th data="a.PPKet" class="text-center">Keterangan</th>
                    <th data="a.PPKet" class="text-center">Satus</th>
                    <th data="a.PPLock" class="text-center">Lock</th>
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
  </div>
</section>
</div>

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus pengajuan promo dengan nomor <strong><span id="hps_pp"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" name="hapus" id="btnhapus" onclick="do_hapus($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>


<div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock</h4>
      </div>
      <div class="modal-body">
        <p>Yakin mengunci(lock) / buka kunci (unlock) pengajuan promo dengan nomor <strong><span id="lo_pp"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" name="lock" id="btnlock" value="" onclick="do_lock($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
          <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="do_lock($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $(document).ready(function() {
    <?php if ($act=="create" && $id_sct!=null) : ?>
    baru('<?php echo $id_sct ?>');
    <?php else : ?>
    show_detail("",false);
    <?php endif ?>
    getData(0);
  });

  function show_detail(PPANo = "", tab = true) {
    if (tab) {
      ganti_tab("detail");
    }
    $('#btn_baru').removeAttr("disabled");
    $('#btn_edit').removeAttr("disabled");
    $('#btn_hapus').removeAttr("disabled");
    $('#btn_cetak').removeAttr("disabled");
    $('#btn_lock').removeAttr("disabled");
    $('#btn_app').removeAttr("disabled");
    $('#btn_simpan').attr("disabled",true);
    $('#btn_batal').attr("disabled",true);
    $.ajax({
      url: site+"pp/read",
      type: "post",
      data: {'PPANo':PPANo}
    })
    .done(function (data){
      $("#detail").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  function baru(id = "") {
    if (<?php echo cek_akses('pp-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      ganti_tab('detail');
      $('#btn_baru').attr("disabled",true);
      $('#btn_edit').attr("disabled",true);
      $('#btn_hapus').attr("disabled",true);
      $('#btn_cetak').attr("disabled",true);
      $('#btn_lock').attr("disabled",true);
      $('#btn_app').attr("disabled",true);
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_batal').removeAttr("disabled");
      if (id!="") {id = "/"+id}
        $.ajax({
          url: site+"pp/create"+id,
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
    var tgl = $("#detail input#pp_tgl").val();
    if (<?php echo cek_akses('pp-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
      return false;
    }
    if ($("#btnstslock").val()=="Y") {
      showMsg("Peringatan","PO yang sudah di LOCK tidak dapat diubah");
      return false;
    }
    if ($('#poapptime').val().trim()!="Pending") {
      showMsg("Peringatan","PO yang sudah di APPROVE tidak dapat diubah");
      return false;
    }
    PPANo = $("#detail input#PPANo").val();
    if (PPANo.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
      return false;
    }
    ganti_tab('detail');
    $('#btn_baru').attr("disabled",true);
    $('#btn_edit').attr("disabled",true);
    $('#btn_hapus').attr("disabled",true);
    $('#btn_cetak').attr("disabled",true);
    $('#btn_lock').attr("disabled",true);
    $('#btn_app').attr("disabled",true);
    $('#btn_simpan').removeAttr("disabled");
    $('#btn_batal').removeAttr("disabled");
    $.ajax({
      url: site+"pp/update",
      type: "post",
      data: {'PPANo':PPANo}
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

  function hapus(){
    var tgl = $("#detail input#pp_tgl").val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
      return false;
    }
    if($("#po_status").val()=="SUDAH BM"){
      showMsg("Peringatan","PO yang sudah di BM tidak dapat dihapus");
      return false;
    }

    if ($('#poapptime').val().trim()!="Pending") {
      showMsg("Peringatan","PO yang sudah di APPROVE tidak dapat dihapus");
      return false;
    }
      PPANo = $("#detail input#PPANo").val();
      $.ajax({
        url: site+"pp/get_produk_pp/read",
        type: "post",
        data: {'PPANo':PPANo}
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
        $(".edt").hide();
        $(".sp").show();
        hitung_total_pp();
        if (<?php echo cek_akses('pp-4')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{
          tampil_pd();
          if ($("#btnstslock").val()=="Y") {
            showMsg("Peringatan","Pengajuan Promo yang sudah di LOCK tidak dapat diubah/dihapus");
          }else{
            if (PPANo.trim()==""){
              showMsg("Peringatan","Silahkan pilih data dahulu");
            } else {
              $('#modalHapus #hps_pp').text(PPANo);
              $('#modalHapus #btnhapus').val(PPANo);
              $('#modalHapus').modal('show');
            }
          }
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      });
    
  }
  function do_hapus(PPANo) {
    $.ajax({
      url: site+"pp/delete",
      type: "post",
      data: {'PPANo':PPANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Informasi','Data Pengajuan Promo <strong>'+PPANo+'</strong> berhasil dihapus');
        show_detail();
      } else if(data.trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail();
      } else if(data.trim()=="lock"){
        showMsg("Peringatan","Silahkan unlock terlebih dahulu karena Pengajuan Promo yang sudah di LOCK tidak dapat diubah/dihapus");
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function lock(){
    if (<?php echo cek_akses('pp-3')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      PPANo = $("#detail input#PPANo").val();
      if (PPANo.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalLock #lo_pp').text(PPANo);
        $('#modalLock #btnlock').val(PPANo);
        $('#modalLock #btnunlock').val(PPANo);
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

  function do_lock(PPANo) {
    $.ajax({
      url: site+"pp/lock",
      type: "post",
      data: {'PPANo':PPANo}
    })
    .done(function (data){
      $('#modalLock').modal('hide');
      if (data.trim()=="lock") {
        showMsg('Informasi','Data Pengajuan Promo <strong>'+PPANo+'</strong> berhasil dilock');
        show_detail(PPANo);
        $('#btn_lock').html('<i class="fa fa-lock "></i>');
      } if (data.trim()=="unlock") {
        showMsg('Informasi','Data Pengajuan Promo <strong>'+PPANo+'</strong> berhasil diunlock');
        show_detail(PPANo);
        $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
      } else if(data.trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail(PPANo);
      } 
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    }); 
  }

  function cetak_pp() {
    if (<?php echo cek_akses('pp-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      PPANo = $("#detail input#PPANo").val();
      if (PPANo.trim()!="") {
        swal("Konfirmasi","Cetak "+PPANo+" pada kertas ukuran setengah halaman?",{
          buttons: {
            yes: {
              text: "Yes (1/2 Hlmn)",
              value: "setengah",
            },
            no: {
              text: "No (1 Hlmn)",
              value: "full",
            },
            cancel: "Batal",
          },
        }).then((val) => {
          if (val!=null) {
            PPANo = PPANo.replace('/','_');
            window.open('pp/pdf/'+PPANo+'/html/'+val,'_blank');
          }
        });
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function batal() {
    show_detail();
  }

  function valid(paren) {
    input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
    $('.form-group').removeClass("has-error");
    is_valid = true;
    if (!valid_tgl($('#pp_tgl').val())) {
      is_valid = false;
      showMsg("Peringatan","Tanggal Pengajuan Promo tidak valid");
    }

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

  function valid_tblpp() {
    inp = $('#tbl_produk tbody>tr');
    vld = false;
    if (inp.length>0) {vld = true;}
    if (!vld) {
      showMsg("Peringatan","Silahkan tambahkan produk yang akan di Pengajuan Promo");
    }
    return vld;
  }

  function simpan() {
    if(valid('#detail') && valid_tblpp()){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        if ($(inp[i]).attr("type")=="checkbox") {
          post[$(inp[i]).attr('name')] = ($(inp[i]).is(":checked") ? $(inp[i]).val() : "N");
        } else {
          post[$(inp[i]).attr('name')] = $(inp[i]).val();
        }
      }
      $.ajax({
        url: site+"pp/create_action",
        type: "post",
        data : post,
        beforeSend : function() {
          $("#loading").show();
        }
      })
      .done(function (data){
        ex = data.split("|");
        if (ex[0].trim()=="simpan") {
          showMsg('Informasi','Data Pengajuan Promo <strong>'+ex[1]+'</strong> berhasil disimpan',cetak_pp);
          show_detail(ex[1]);
        } else if(ex[0].trim()=='edit') {
          showMsg('Informasi','Data Pengajuan Promo <strong>'+ex[1]+'</strong> berhasil diubah',cetak_pp);
          show_detail(ex[1]);
        } else {
          showMsg("Peringatan",data);
        }
        $("#loading").hide();
        history.pushState(null, null, '<?php echo base_url() ?>pp');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        $("#loading").hide();
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function cari_produk(){
    if ($("#detail #id_sup").val()=="") {
      showMsg('Peringatan','Supplier Belum Dipilih');
    }else{
      ket = "i";
      $('#modal_cari_produk').modal('show');
      $('#modal_cari_produk #kode').val($("#detail #id_sup").val());
      $('#modal_cari_produk #kode').attr("readonly",false);
      $("#modal_cari_produk #kirim option[value='Y']").remove();
      $("#modal_cari_produk #kirim option[value='']").remove();
      $("#modal_cari_produk #tipe option[value='Y']").remove();
      $("#modal_cari_produk #tipe option[value='']").remove();
      getData_produk(0);
    }
  }

  $("#kolom").change(function() {
    if ($(this).val()=="a.PPTgl") {
      $("#keyword").attr("placeholder","YYYYMMDD");
    } else {
      $("#keyword").attr("placeholder","");
    }
  });

  function approve() {
    if (<?php echo cek_akses('apvpp')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
      return false;
    }
    if ($("#btnstslock").val()=="Y") {
      showMsg("Peringatan","Pengajuan Promo yang sudah di LOCK tidak dapat diapprove");
      return false;
    }
    PPANo = $("#detail input#PPANo").val();
    if (PPANo.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
      return false;
    }

    $("#btn_app").attr("disabled",true);
    const wrapper = document.createElement('div');
    ket = $('#poapptime').val().trim()=="Pending"?"Approve":"Batal Approve";
    wrapper.innerHTML = ket+" Pengajuan Promo dengan nomor <b>"+PPANo+"</b>?<br>Alasan : "+$('#POAppKet').val();
    swal({
      title: "Konfirmasi "+ket+" Pengajuan Promo",
      content: wrapper,
      buttons: {
        yes: {
          text: ket,
          value: "apv",
        },
        cancel: "Batal",
      },
    }).then((val) => {
      if (val=='apv') {
        $.ajax({
          url: site+"pp/approve",
          type: "post",
          data: {'PPANo':PPANo},
          dataType: 'json'
        })
        .done(function (data){
          $("#btn_app").attr("disabled",false);
          if (data.status.trim()=="nf") {
            showMsg("Peringatan","Data tidak ditemukan");
          } else {
            showMsg("Informasi","PO <b>"+PPANo+"</b> berhasil di "+data.status.toUpperCase());
            $('#poapptime').val(data.POAppTime);
            $('#poappusr').val(data.POAppUsr);
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
          $("#btn_app").attr("disabled",false);
        });
      } else {
        $("#btn_app").attr("disabled",false);
      }
    });
  }  
</script>