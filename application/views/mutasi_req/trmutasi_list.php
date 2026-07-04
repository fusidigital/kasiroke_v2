<style type="text/css">

  .swal-content {

    text-align: left;

  }

</style>

<div class="content-wrapper" style="background: #dde2e2;">

  <section class="content-header">

    <h1>

      Permintaan Mutasi Stok

    </h1>

    <ol class="breadcrumb">

      <li><a href="<?php echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>

      <li class="active">Permintaan Mutasi</li>

    </ol>

  </section>



  <section class="content" >

    <div class="action-container">

      <button id="btn_baru" onclick="baru()" class="btn btn-block btn-primary" >

        <i class="fa fa-file "></i>

      </button>

      <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">

        <i class="fa fa-pencil-square-o "></i>

      </button> 

      <button disabled id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger">

        <i class="fa fa-trash-o "></i>

      </button> 

      <div class="action-devider"></div>

      <!-- <button disabled id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default"> -->

        <!-- <i class="fa fa-print "></i> -->

      <!-- </button>  -->

      <?php
        if(cek_akses('apprvsatu')){
          ?>
          <button type="button" id="btn_app_satu" class="btn btn-warning btn-block" title="Approve Head Store" onclick="apv_satu()"><i class="fa fa-check-square-o "></i></button>
          <?php
        }
      ?>

      <?php
        if(cek_akses('apprvdua')){
          ?>
          <button type="button" id="btn_app_dua" class="btn btn-warning btn-block" title="Approve Head Gudang Sumber" onclick="apv_dua()"><i class="fa fa-check-square-o "></i></button>
          <?php
        }
      ?>

      <?php
        if(cek_akses('apprvtiga')){
          ?>
          <button type="button" id="btn_app_tiga" class="btn btn-warning btn-block" title="Approve Tiga" onclick="apv_tiga()"><i class="fa fa-check-square-o "></i></button>
          <?php
        }
      ?>


      <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Permintaan">

        <i class="fa fa-check "></i>

      </button>

      <button id="btn_batal"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">

        <i class="fa fa-close "></i>

      </button>

    </div>



    <div class="nav-tabs-custom isi-container" id="sj_tab">

      <ul class="nav nav-tabs">

        <li><a href="#detail" data-toggle="tab" aria-expanded="false"> Detail Permintaan</a></li>

        <li class="active"><a href="#daftar" data-toggle="tab" aria-expanded="false"> Daftar Permintaan</a></li>

      </ul>

      <div class="tab-content" style="padding:0">

        <div class="tab-pane" id="detail">

        </div>

        <!-- /.tab-pane -->

        <div class="tab-pane active" id="daftar">

          <div class="box box-primary">

            <div class="box-header form-horizontal">

              <div class="col-sm-offset-7 col-sm-2"> 

                <select class="form-control input-sm text-right" name="kolom" id="kolom">

                  <option value="a.RMuANo">PM #</option>

                  <option value="a.RefMu">Mutasi #</option>

                  <option value="a.RMuTgl">Tanggal</option>

                  <option value="a.SaNm">Requester</option>

                  <option value="b.GdNm">Gudang Sumber</option>

                  <option value="c.GdKd">Gudang Tujuan</option>

                  <option value="a.RMuKet">Keterangan</option>

                  <option value="d.UsrNm">User</option>

                </select>

              </div>

              <div class="col-sm-3">

                <div class="form-group">

                  <div class="input-group input-group-sm " >

                    <input type="text" placeholder="Search" class="form-control" name="q" id="keyword"> 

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

                  <label class="control-label col-sm-6 ">Gudang Sumber :</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm" name="gd1" id="gd1" onchange="getData(0)">

                      <option value=""></option>

                      <?php foreach ($gudang as $gd): ?>

                        <option value="<?php echo $gd->GdANo ?>"><?php echo $gd->GdKd ?></option>

                      <?php endforeach ?>

                    </select>

                  </div>

                </div>

                <div class="form-group">

                  <label class="control-label col-sm-6 ">Gudang Tujuan :</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm" name="gd2" id="gd2" onchange="getData(0)">

                      <option value=""></option>

                      <?php foreach ($gudang as $gd): ?>

                        <option value="<?php echo $gd->GdANo ?>"><?php echo $gd->GdKd ?></option>

                      <?php endforeach ?>

                    </select>

                  </div>

                </div>

                <div class="form-group">

                  <label class="control-label col-sm-6 ">Status Mutasi</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm" name="select2" id="select2" onchange="getData(0)">

                      <option value=""></option>

                      <option value="Sudah">Sudah</option>

                      <option value="Belum">Belum</option>

                      <option value="apv_satu">Approve Head Store</option>

                      <option value="apv_dua">Approve Head Gudang Sumber</option>

                    </select>

                  </div>

                </div>

                <div class="form-group">

                  <div class="col-sm-3 col-sm-offset-3">

                   <select class="form-control input-sm text-right" name="kode_field" id="kode_field">

                    <option value="f.PdANo">Kode Produk</option>

                    <option value="f.PdNm">Nama Produk</option>

                    <option value="g.MrANo">Kode Merk</option>

                    <option value="g.MrNm">Nama Merk</option>

                  </select>

                </div>

                <div class="col-sm-6">

                  <?php

                  $p = "";

                  if ($this->input->get('p')) {

                    $p = $this->input->get('p');

                  }

                  ?>

                  <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="input2" id="input2" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 

                </div>

              </div>

            </div>

            <div class="col-sm-6">

              <div class="input-group">

                <select class="form-control input-sm" name="kolom_order" id="kolom_order">

                  <option value="" selected="">No.</option>

                  <option value="a.RefMu">Mutasi #</option>

                  <option value="a.RMuTgl">Tanggal</option>

                  <option value="a.SaNm">Requester</option>

                  <option value="a.RMuANo">PM #</option>

                  <option value="b.GdNm">Gudang Sumber</option>

                  <option value="c.GdKd">Gudang Tujuan</option>

                  <option value="a.RMuKet">Keterangan</option>

                  <option value="d.UsrNm">User</option>

                </select>

                <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">

                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>

                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 10 Data</label>

                  <span class="label label-success"> Sudah jadi Mutasi</span>

                  <span class="label label-default"> Belum jadi Mutasi</span>

                  <span class ="label" style="background-color : #F47C7C"> Approve Head Store</span>

                  <span class ="label" style="background-color : #2F8F9D"> Approve Head Gudang Sumber</span>

                </span>

              </div>

            </div>

          </div>



          <?php echo $this->ajax_pagination->create_script(); ?>

          <div class="box-body" id="tbl_data">

            <div class="table-responsive">

              <table class="table table-bordered">

                <thead>

                  <tr>

                    <th class="text-center">No</th>

                    <th class="text-center">Mutasi #</th>

                    <th class="text-center">Tanggal</th>

                    <th class="text-center">PM #</th>

                    <th class="text-center">Gudang Sumber</th>

                    <th class="text-center">Gudang Tujuan</th>

                    <th class="text-center">Keterangan</th>

                    <th class="text-center">User</th>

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



<div class="modal bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">

  <div class="modal-dialog modal-sm" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus Mutasi</h4>

      </div>

      <div class="modal-body">

        <form method="POST" action="<?php echo site_url("mutasi_req/delete") ?>">

          <p>Yakin hapus transaksi Mutasi dengan nomor <strong><span id="hps_id"></span></strong>?</p>

          <p class="text-right">

            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>

            <button type="button" onclick="do_hapus()" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>

          </p>

        </form>

      </div>

    </div>

  </div>

</div>



<script type="text/javascript">

  $(document).ready(function() {

    <?php if($act=="create" && $id_sct!=null) { ?>

      // baru('<?php echo $id_sct ?>');

    <?php } else { ?>

      // show_detail("",false);

    <?php } ?>

    getData(0);

    show_detail("",false);

    // setTimeout(function() { baru() }, 100) //MARK

  })



  function show_detail(MuANo = "", tab = true) {

    if(tab) {

      ganti_tab("detail")

    }

    $('#btn_baru').removeAttr("disabled")

    $('#btn_edit').removeAttr("disabled")

    $('#btn_hapus').removeAttr("disabled")

    $('#btn_cetak').removeAttr("disabled")

    $('#btn_simpan').attr("disabled",true)

    $('#btn_batal').attr("disabled",true)

    $.ajax({

      url: site+"mutasi_req/read",

      type: "post",

      data: {'MuANo':MuANo}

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

    if (<?php echo cek_akses('mtsr-1')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{

      ganti_tab('detail');

      $('#btn_baru').attr("disabled",true);

      $('#btn_edit').attr("disabled",true);

      $('#btn_hapus').attr("disabled",true);

      $('#btn_cetak').attr("disabled",true);

      $('#btn_simpan').removeAttr("disabled");

      $('#btn_batal').removeAttr("disabled");

      if (id!="") {id = "/"+id}

        $.ajax({

          url: site+"mutasi_req/create"+id,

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

    if (<?php echo cek_akses('mtsr-2')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses")

    } else if($('#detail #MuANo').val()!='') {

      showMsg("Peringatan","Permintaan ini sudah dibuatkan Mutasi")

    } else {

      RMuANo = $("#detail input#RMuANo").val()

      if(RMuANo.trim()=="") {

        showMsg("Peringatan","Silahkan pilih data dahulu")

      } else {

        ganti_tab('detail')

        $('#btn_baru').attr("disabled",true)

        $('#btn_edit').attr("disabled",true)

        $('#btn_hapus').attr("disabled",true)

        $('#btn_cetak').attr("disabled",true)

        $('#btn_simpan').removeAttr("disabled")

        $('#btn_batal').removeAttr("disabled")

        $.ajax({

          url: site+"mutasi_req/update",

          type: "post",

          data: {'RMuANo': RMuANo}

        }).done(function(data) {

          if(data.trim()!="notfound") {

            $("#detail").html(data)

          } else {

            showMsg("Peringatan", "Data tidak ditemukan")

          }

        }).fail(function (jqXHR, textStatus, errorThrown) {

          console.error("The following error occurred: "+textStatus, errorThrown)

          console.log(jqXHR.responseText)

        })

      }

    }

  }



  function hapus() {

    if (<?php echo cek_akses('mtsr-4')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    } else if($('#detail #MuANo').val()!='') {

      showMsg("Peringatan","Permintaan ini sudah dibuatkan Mutasi")

    }else{

      MuANo = $("#detail input#RMuANo").val()

      if (MuANo.trim()==""){

        showMsg("Peringatan", "Silahkan pilih data dahulu")

      } else {

        $('#modalHapus #hps_po').text(MuANo)

        $('#modalHapus').modal('show')

      }

    }

  }



  function do_hapus() {

    let MuANo = $("#detail input#RMuANo").val()

    $.ajax({

      url: site+"mutasi_req/delete",

      type: "post",

      data: {'MuANo': MuANo}

    }).done(function (data){

      $('#modalHapus').modal('hide')

      if (data.trim()=="OK") {

        showMsg('Informasi','Data PO <strong>'+MuANo+'</strong> berhasil dihapus')

      } else if(data.trim()=="notfound"){

        showMsg("Peringatan","Data tidak ditemukan");

      }

      show_detail()

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+textStatus, errorThrown);

      console.log(jqXHR.responseText);

    });

  }



  function cetak_struk() {

    if (<?php echo cek_akses('mtsr-5')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    } else{

      MuANo = $("#detail input#MuANo").val();

      if (MuANo.trim()!="") {

        swal("Konfirmasi","Cetak "+MuANo+" pada kertas ukuran setengah halaman?",{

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

            MuANo = MuANo.replace('/','_');

            window.open('mutasi_req/pdf/'+MuANo+'/html/'+val,'_blank');

          }

        });

      } else {

        showMsg("Peringatan","Silahkan pilih data dahulu");

      }

    }

  }



  function batal() {

    show_detail($('#detail #RMuANo').val())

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

      showMsg("Peringatan","Silahkan Tambahkan Minimal 1 Produk");

    }

    return vld;

  }

  function simpan() {

    if(valid('#detail') && valid_tbl()) {

      $('#btn_simpan').attr("disabled", true)

      form = $('#detail form')

      inp = $(form).find('input,textarea,select')

      var post = {}

      for (var i = 0; i < inp.length; i++) {

        post[$(inp[i]).attr('name')] = $(inp[i]).val()

      }

      $.ajax({

        url: site+"mutasi_req/create_action",

        type: "post",

        data : post,

        beforeSend: function() { $("#loading").show(); },

        success: function(data) {

          ex = data.split("|")

          console.log(ex)

          if(ex[0].trim()=="simpan") {

            showMsg('Informasi', 'Data Permintaan Mutasi <strong>'+ex[1]+'</strong> berhasil disimpan')

            show_detail(ex[1])

          } else if(ex[0].trim()=='edit') {

            showMsg('Informasi', 'Data Permintaan Mutasi <strong>'+ex[1]+'</strong> berhasil diubah')

            show_detail(ex[1])

          } else {

            showMsg("Peringatan", data)

          }

          history.pushState(null, null, '<?php echo base_url() ?>mutasi_req');

          $("#loading").hide()

        },

        error: function(jqXHR, exception) {

         $("#loading").hide()

         console.log(jqXHR.responseText)

       }

     })

    }

  }

  function apv_satu(){
    let RMuANo = $('#RMuANo').val();
    if(RMuANo != ""){
      $.ajax({
        url : site + 'mutasi_req/apprv_satu',
        type : 'post',
        data : {'rmano' : RMuANo},
        dataType : 'json',
        success : function(data){
          if(data.pesan == 'ok'){
            show_detail(RMuANo);
            showMsg('Informasi', '<center>Berhasil Approve Permintaan Mutasi <br> <b>'+RMuANo+'</b></center>');
          }else if(data.pesan == 'sdh_approve'){
            showMsg("Peringatan","Approve tidak dapat di lakukan lagi, karena sudah diapprove");
          }else{
            showMsg("Peringatan","Gagal Approve Permintaan Mutasi");
          }
          
        }
      });
    }else{
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }

  function apv_dua(){
    let RMuANo = $('#RMuANo').val();
    if(RMuANo != ""){
      $.ajax({
        url : site + 'mutasi_req/apprv_dua',
        type : 'post',
        data : {'rmano' : RMuANo},
        dataType : 'json',
        success : function(data){
          if(data.pesan == 'ok'){
            show_detail(RMuANo);
            showMsg('Informasi', '<center>Berhasil Approve Permintaan Mutasi <br> <b>'+RMuANo+'</b></center>');
          }else if(data.pesan == 'sdh_approve'){
            showMsg("Peringatan","Approve tidak dapat di lakukan lagi, karena sudah diapprove");
          }else if(data.pesan == 'blm_approve_satu'){
            showMsg("Peringatan","Head Store belum melakukan approve");
          }else{
            showMsg("Peringatan","Gagal Approve Permintaan Mutasi");
          }
          
        }
      });
    }else{
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }

  function apv_tiga(){
    let RMuANo = $('#RMuANo').val();
    if(RMuANo != ""){
      $.ajax({
        url : site + 'mutasi_req/apprv_tiga',
        type : 'post',
        data : {'rmano' : RMuANo},
        dataType : 'json',
        success : function(data){
          if(data.pesan == 'ok'){
            show_detail(RMuANo);
            showMsg('Informasi', '<center>Berhasil Approve Permintaan Mutasi <br> <b>'+RMuANo+'</b></center>');
          }else if(data.pesan == 'sdh_approve'){
            showMsg("Peringatan","Approve tidak dapat di lakukan lagi, karena sudah diapprove");
          }else if(data.pesan == 'blm_approve_satu'){
            showMsg("Peringatan","Satu belum melakukan approve");
          }else if(data.pesan == 'blm_approve_dua'){
            showMsg("Peringatan","Dua belum melakukan approve");
          }else{
            showMsg("Peringatan","Gagal Approve Permintaan Mutasi");
          }
          
        }
      });
    }else{
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }






</script>

