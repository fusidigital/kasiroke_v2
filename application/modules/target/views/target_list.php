<style>

  .ndelik {

    display: none!important;

  }

  .modal {

    text-align: center;

  }

  @media screen and (min-width: 768px) { 

    .modal:before {

      display: inline-block;

      vertical-align: middle;

      content: " ";

      height: 100%;

    }

  }

  .modal-dialog {

    display: inline-block;

    text-align: left;

    vertical-align: middle;

  }

  .table>tbody>tr.biru>td {

    background-color: #c2f3ff !important;

  }

</style>

<div class="content-wrapper" style="background: #dde2e2;">

  <section class="content-header">

    <h1> Target </h1>

    <ol class="breadcrumb">

      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>

      <li class="active"><a>Data RP</a></li>

    </ol>

  </section>



  <section class="content" >

    <div class="action-container">

      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file "></i></button>

      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>

      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>

      <div class="action-devider"></div>

      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>

      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>

    </div>



    <div class="nav-tabs-custom isi-container">

      <ul class="nav nav-tabs" role="tablist">

        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Target</a></li>

        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Target</a></li>

      </ul>



      <div class="tab-content" style="padding: 0">

        <div role="tabpanel" class="tab-pane" id="detail">



        </div>

        <div role="tabpanel" class="tab-pane active" id="daftar">

          <!-- list -->

          <div class="box box-danger">

            <div class="box-header form-horizontal">

              <div class="col-sm-offset-6 col-sm-6">

                <div class="col-sm-offset-2 col-sm-4"> 

                  <select class="form-control input-sm text-right" name="kolom" id="kolom">

                    <option value=""></option>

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



                <?php

                $p = "";

                if ($this->input->get('p')) {

                  $p = $this->input->get('p');

                }

                ?>



              </div>



              <div class="col-sm-6">

                <div class="input-group">

                  <select class="form-control input-sm" name="kolom_order" id="kolom_order" onchange="getData(0)">

                    <option value="a.TgId" selected="">No.</option>

                    <option value="a.TgStart">Periode Mulai</option>

                    <option value="a.TgEnd">Periode Selesai</option>

                    <option value="total">Total</option>

                  </select>

                  <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">

                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" <?= $this->input->get('det')!='y' ? 'checked' : '' ?> name="ckdesc"> Descending</label>

                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>

                    <span class="label label-success">Sedang aktif</span>

                  </span>

                </div>

              </div>

            </div>



            <?php echo $rp_script ?>

            <div class="box-body" id="tbl_data" style="padding-top: 0">

              <div class="table-responsive" >

                <table class="table table-bordered">

                  <thead>

                    <tr>

                      <th data="" class="text-center">No</th>

                      <th data="a.TgStart" class="text-center">Periode Mulai</th>

                      <th data="a.TgEnd" class="text-center">Periode Selesai</th>

                      <th data="total" class="text-center">Total Target</th>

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

        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus Target</h4>

      </div>

      <div class="modal-body">

        <p>Yakin hapus target ini beserta seluruh setingannya?</p>

        <p class="text-right">

          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>

          <button type="button" name="hapus" id="btnhapus" onclick="do_hapus($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>

        </p>

      </div>

    </div>

  </div>

</div>



<script type="text/javascript">

  $(function() {

    <?php if ($act=="create" && $id_sct!=null) : ?>

      baru('<?php echo $id_sct ?>')

      <?php else : ?>

        show_detail("",false)

      <?php endif ?>

      getData(0)

      // baru() 

    })



  function show_detail(id = "", tab = true) {

    if (tab) {

      ganti_tab("detail")

    }

    $('#btn_baru').removeAttr("disabled")

    $('#btn_edit').removeAttr("disabled")

    $('#btn_hapus').removeAttr("disabled")

    $('#btn_simpan').attr("disabled",true)

    $('#btn_batal').attr("disabled",true)

    $.ajax({

      url: site+"target/read",

      type: "post",

      data: {'id':id}

    }).done(function(data) {

      $("#detail").html(data)

    }).fail(function(jqXHR, textStatus, errorThrown) {

      console.error("The following error occurred: "+textStatus, errorThrown)

      console.log(jqXHR.responseText)

    })

  }



  function ganti_tab(tab) {

    $('.isi-container a[href="#'+tab+'"]').tab('show')

  }



  function baru(id="") {

    if (<?php echo cek_akses('mt-1')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses")

    }else{

      ganti_tab('detail')

      $('#btn_baru').attr("disabled", true)

      $('#btn_edit').attr("disabled", true)

      $('#btn_hapus').attr("disabled", true)

      $('#btn_simpan').removeAttr("disabled")

      $('#btn_batal').removeAttr("disabled")

      if (id!="") {

        id = "/"+id

      }

      $.ajax({

        url: site+"target/create"+id,

        type: "post"

      }).done(function (data){

        $("#detail").html(data);

      }).fail(function (jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+textStatus, errorThrown)

        console.log(jqXHR.responseText)

      })

    }

  }



  function edit() {

    if (<?= cek_akses('mt-2')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses")

      return false

    }

    let TgId = $("#TgId").val()

    if (TgId.trim()=="") {

      showMsg("Peringatan","Silahkan pilih data dahulu")

      return false

    }

    ganti_tab('detail')

    $('#btn_baru').attr("disabled", true)

    $('#btn_edit').attr("disabled", true)

    $('#btn_hapus').attr("disabled", true)

    $('#btn_simpan').removeAttr("disabled")

    $('#btn_batal').removeAttr("disabled")

    $.ajax({

      url: site+"target/read/Update",

      type: "post",

      data: {'id':TgId}

    }).done(function(data) {

      if (data.trim()!="notfound") {

        $("#detail").html(data)

      } else {

        showMsg("Peringatan","Data tidak ditemukan")

      }

    }).fail(function(jqXHR, textStatus, errorThrown) {

      console.error("The following error occurred: "+textStatus, errorThrown)

      console.log(jqXHR.responseText)

    })

  }



  function hapus(){

    if (<?php echo cek_akses('mt-4')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses")

    } else {

      let id = $('#TgId').val()

      if(id.trim()=="") {

        showMsg("Peringatan","Silahkan pilih data dahulu")

      } else {

        $('#modalHapus #btnhapus').val(id)

        $('#modalHapus').modal('show')

      }

    }

  }



  function do_hapus(id) {

    $.ajax({

      url: site+"target/delete",

      type: "post",

      data: {'id':id}

    }).done(function (data){

      $('#modalHapus').modal('hide');

      if(data.trim()=="notfound"){

        showMsg("Peringatan","Data tidak ditemukan");

      }

      show_detail();

      getData()

    }).fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+textStatus, errorThrown);

      console.log(jqXHR.responseText);

    });

  }



  function batal() {

    show_detail($('#RPANo').val())

  }



  function valid(paren) {

    input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");

    $('.form-group').removeClass("has-error");

    is_valid = true;

    // if (!valid_tgl($('#TgStart').val())) {

    //   is_valid = false;

    //   showMsg("Peringatan","Periode Mulai tidak valid");

    // }

    // if (!valid_tgl($('#TgEnd').val())) {

    //   is_valid = false;

    //   showMsg("Peringatan","Periode Selesai tidak valid");

    // }

    return is_valid;

  }





  function simpan(apv = null, alasan = null) {

    if(valid('#detail')){

      form = $('#detail form')

      inp = $(form).find('input');

      var post = {}

      for (var i = 0; i < inp.length; i++) {

        if ($(inp[i]).attr("type")=="checkbox") {

          post[$(inp[i]).attr('name')] = ($(inp[i]).is(":checked") ? "Y" : "N")

        } else {

          post[$(inp[i]).attr('name')] = $(inp[i]).val();

        }

      }

      $.ajax({

        url: site+"target/create_action",

        type: "post",

        data : post,

        beforeSend : function() {

          $("#loading").show();

        }

      }).done(function (data){

        ex = data.split("|");

        if (ex[0].trim()=="simpan") {

          showMsg('Informasi','Data Target berhasil disimpan');

          show_detail(ex[1])

        } else if(ex[0].trim()=='edit') {

          showMsg('Informasi','Data Target berhasil diubah');

          show_detail(ex[1])

        } else {

          showMsg("Peringatan",data)

        }

        getData()

        $("#loading").hide();

        history.pushState(null, null, '<?php echo base_url() ?>target');

      }).fail(function (jqXHR, textStatus, errorThrown){

        $("#loading").hide();

        console.error("The following error occurred: "+textStatus, errorThrown);

        console.log(jqXHR.responseText);

      })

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



</script>