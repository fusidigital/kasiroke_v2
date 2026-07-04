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

    <h1> Permintaan Pembelian </h1>

    <ol class="breadcrumb">

      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>

      <li class="active"><a>Data Permintaan Pembelian</a></li>

    </ol>

  </section>



  <section class="content" >

    <div class="action-container">

      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle "></i></button>

      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>

      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>

      <div class="action-devider"></div>

      <button type="button" id="btn_app" class="btn btn-info btn-block" title="Approve" onclick="approveAtasan()"><i class="fa fa-thumbs-o-up "></i></button>

      <button type="button" id="btn_app" class="btn btn-warning btn-block" title="Approve/Reject" onclick="approve()"><i class="fa fa-check-square-o "></i></button>

      <div class="action-devider"></div>

      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>

      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>

    </div>



    <div class="nav-tabs-custom isi-container">

      <ul class="nav nav-tabs" role="tablist">

        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail</a></li>

        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar</a></li>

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

                    <option value="a.RPANo">RP #</option>

                    <option value="a.RPTgl">Tgl RP</option>

                    <option value="d.UsrNm">Nama User</option>

                    <option value="b.SPANo">Kode Supplier</option>

                    <option value="b.SPNm">Nama Supplier</option>

                    <option value="c.GdNm">Gudang</option>

                    <option value="a.RPAlmt">Alamat</option>

                    <option value="a.RPKet">Keterangan</option>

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

                <div class="form-group">

                  <label class="control-label col-sm-6 ">Status</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm" name="select2" id="select2" onchange="getData(0)">

                      <option value=""></option>

                      <option value="R">Reject</option>

                      <option value="P">Pending</option>

                      <option value="A">Approve</option>

                      <option value="S">Approve Sebagian</option>

                      <option value="O">Sudah jadi PO</option>

                      <option value="AA">Approve Head</option>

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

                  <input value="<?php echo $p ?>" type="text" class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 

                </div>

              </div>



              <div class="form-group">

                <label class="control-label col-sm-6">No. SO</label>

                <div class="col-sm-6">

                  <input type="text" class="form-control input-sm" name="input2" id="input2" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 

                </div>

              </div>

            </div>



            <div class="col-sm-8">

              <div class="input-group">

                <select class="form-control input-sm" name="kolom_order" id="kolom_order">

                  <option value="" selected="">No.</option>

                  <option value="d.UsrNm">User</option>

                  <option value="a.RPTgl">Tanggal</option>

                  <option value="a.SpANo">Kode Supplier</option>

                  <option value="b.SpNm">Nama Supplier</option>

                  <option value="a.RPTag">Tag</option>

                  <option value="c.GdKd">Gudang</option>

                  <option value="a.RPAlmt">Alamat</option>

                  <option value="a.RPKet">Keterangan</option>

                  <option value="a.RPSopir">Sopir</option>

                </select>

                <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">

                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>

                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>

                  <span class="label label-danger">Reject</span>

                  <span class="label label-default">Pending</span>

                  <span class="label label-warning">Approve</span>

                  <span class="label label-info">Approve Sebagian</span>

                  <span class="label label-success">Sudah jadi PO</span>

                  <span class="label label-ungu">Approve Head</span>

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

                    <th class="text-center">No</th>

                    <th class="text-center">PO #</th>

                    <th class="text-center">Tanggal</th>

                    <th class="text-center">Sales/Requester</th>

                    <th class="text-center">RP #</th>

                    <th class="text-center">Kode Supplier</th>

                    <th class="text-center">Nama Supplier</th>

                    <th class="text-center">Tag</th>

                    <th class="text-center">Gudang</th>

                    <th class="text-center">Alamat</th>

                    <th class="text-center">Keterangan</th>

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

        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus RP</h4>

      </div>

      <div class="modal-body">

        <p>Yakin hapus Request RP dengan nomor <strong><span id="hps_rp"></span></strong>?</p>

        <p class="text-right">

          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>

          <button type="button" name="hapus" id="btnhapus" onclick="do_hapus($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>

        </p>

      </div>

    </div>

  </div>

</div>



<script type="text/javascript">

  $(document).ready(function() {

    <?php if ($act=="create" && $id_sct!=null) : ?>

      baru('<?php echo $id_sct ?>')

      <?php else : ?>

        show_detail("",false)

      <?php endif ?>

      getData(0)

      // baru() 

    })



  function show_detail(rpano = "", tab = true) {

    if (tab) {

      ganti_tab("detail")

    }

    $('#btn_baru').removeAttr("disabled")

    $('#btn_edit').removeAttr("disabled")

    $('#btn_hapus').removeAttr("disabled")

    $('#btn_bk').removeAttr("disabled")

    $('#btn_app').removeAttr("disabled")

    $('#btn_simpan').attr("disabled",true)

    $('#btn_batal').attr("disabled",true)

    $.ajax({

      url: site+"rptitik/read",

      type: "post",

      data: {'rpano':rpano}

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

    if (<?php echo cek_akses('rp-1')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses")

    }else{

      ganti_tab('detail')

      $('#btn_baru').attr("disabled", true)

      $('#btn_edit').attr("disabled", true)

      $('#btn_hapus').attr("disabled", true)

      $('#btn_bk').attr("disabled", true)

      $('#btn_app').attr("disabled", true)

      $('#btn_simpan').removeAttr("disabled")

      $('#btn_batal').removeAttr("disabled")

      if (id!="") {id = "/"+id}

        $.ajax({

          url: site+"rptitik/create"+id,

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

      var tgl = $("#detail input#rp_tgl").val()

      if (<?php echo cek_akses('rp-2')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses")

        return false

      }

      rpano = $("#detail input#RPANo").val()

      if (rpano.trim()=="") {

        showMsg("Peringatan","Silahkan pilih data dahulu")

        return false

      }

      if($('#detail #POANo').val()!='') {

        showMsg("Peringatan","Request PO ini sudah dibuatkan PO, tidak dapat diubah")

        return false

      }

      if($('#detail #rpstatus').val()!='Pending') {

        showMsg("Peringatan","Tidak dapat edit, RP ini sudah di "+$('#detail #rpstatus').val())

        return false

      }

      ganti_tab('detail')

      $('#btn_baru').attr("disabled", true)

      $('#btn_edit').attr("disabled", true)

      $('#btn_hapus').attr("disabled", true)

      $('#btn_simpan').removeAttr("disabled")

      $('#btn_batal').removeAttr("disabled")

      $.ajax({

        url: site+"rptitik/update",

        type: "post",

        data: {'rpano':rpano}

      })

      .done(function(data) {

        if (data.trim()!="notfound") {

          $("#detail").html(data)

        } else {

          showMsg("Peringatan","Data tidak ditemukan")

        }

      })

      .fail(function(jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+textStatus, errorThrown)

        console.log(jqXHR.responseText)

      });

    }



    function hapus(){

      if (<?php echo cek_akses('rp-4')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses")

      } else if($('#detail #POANo').val()!='') {

        showMsg("Peringatan","Request PO ini sudah dibuatkan PO, tidak dapat dihapus")

      } else if($('#detail #rpstatus').val()!='Pending') {

        showMsg("Peringatan","Tidak dapat edit, RP ini sudah di "+$('#detail #rpstatus').val())

        return false

      } else {

        tampil_pd()

        let rpano = $('#RPANo').val()

        if(rpano.trim()=="") {

          showMsg("Peringatan","Silahkan pilih data dahulu")

        } else {

          $('#modalHapus #hps_po').text(rpano)

          $('#modalHapus #btnhapus').val(rpano)

          $('#modalHapus').modal('show')

        }

      }

    }



    function do_hapus(rpano) {

      $.ajax({

        url: site+"rptitik/delete",

        type: "post",

        data: {'rpano':rpano}

      }).done(function (data){

        $('#modalHapus').modal('hide');

        if (data.trim()=="OK") {

          // showMsg('Informasi','Data RP <strong>'+rpano+'</strong> berhasil dihapus');

          show_detail();

        } else if(data.trim()=="notfound"){

          showMsg("Peringatan","Data tidak ditemukan");

          show_detail();

        }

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

      if (!valid_tgl($('#rp_tgl').val())) {

        is_valid = false;

        showMsg("Peringatan","Tanggal PO tidak valid");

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



    function valid_tblpo() {

      inp = $('#tbl_produk tbody>tr');

      vld = false;

      if (inp.length>0) {vld = true;}

      if (!vld) {

        showMsg("Peringatan","Silahkan tambahkan produk yang akan di PO");

      }

      return vld;

    }



    function simpan(apv = null, alasan = null) {

      if(valid('#detail') && valid_tblpo()){

        if(!cek_so()) { 

          return false 

        }

        form = $('#detail form')

        inp = $(form).find('input,textarea,select');

        var post = {}

        for (var i = 0; i < inp.length; i++) {

          if ($(inp[i]).attr("type")=="checkbox") {

            post[$(inp[i]).attr('name')] = ($(inp[i]).is(":checked") ? $(inp[i]).val() : "N")

          } else {

            post[$(inp[i]).attr('name')] = $(inp[i]).val();

          }

        }

        post['rp_manualso'] = $('[name="rp_manualso"]:checked').val()

        post['apv']         = apv;

        post['alasan']      = alasan;

        $.ajax({

          url: site+"rptitik/create_action",

          type: "post",

          data : post,

          beforeSend : function() {

            $("#loading").show();

          }

        }).done(function (data){

          ex = data.split("|");

          if (ex[0].trim()=="simpan") {

            showMsg('Informasi','Data RP <strong>'+ex[1]+'</strong> berhasil disimpan');

            show_detail(ex[1])

          } else if(ex[0].trim()=='edit') {

            showMsg('Informasi','Data RP <strong>'+ex[1]+'</strong> berhasil diubah');

            show_detail(ex[1])

          } else {

            showMsg("Peringatan",data)

          }

          $("#loading").hide();

          history.pushState(null, null, '<?= base_url() ?>rptitik');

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

        $('#modal_cari_produk').modal('show');

        $('#modal_cari_produk #input1').attr("readonly",true);

        $("#modal_cari_produk #tipe option[value='N']").remove();

        $("#modal_cari_produk #tipe option[value='']").remove();

        getData_produk(0);

      }

    }



    function approveAtasan() {

      if(<?= cek_akses('apvrpats')?"1":"0"; ?>==0) {

        showMsg("Peringatan", "Anda Tidak Punya Akses")

        return false

      }



      if($('#detail #POANo').val()!='') {

        showMsg("Peringatan","Tidak dapat approve, PR sudah dibuatkan PO")

        return false

      }

      let rpano = $('#RPANo').val()

      if(rpano.trim()=="") {

        showMsg("Peringatan", "Silahkan pilih data dahulu")

        return false

      }



      let cb = $('.cb-apv').length

      let uncek = $('.cb-apv:not(:checked)').length

      if(uncek > 0) {

        if(cb==uncek) {

          reject(rpano,'atasan')

        } else {

          approve_sebagian(rpano,'atasan')

        }

        return false

      }



      ganti_tab('detail')



      let send = true

      let no = {

        text: "Reject",

        value: "0"

      }

      let yes = {

        text: "Approve",

        value: "1"

      }



      switch($('#rpstatus').val().trim()) {

        case 'Approve':

        yes = {

          text: "Batal Approve",

          value: "x"

        }

        break;

        case 'Reject':

        no = {

          text: "Batal Reject",

          value: "x"

        }

        break;

      }



      swal("Konfirmasi","Silahkan pilih aksi untuk RP "+rpano+":",{

        buttons: {

          cancel: "Batal",

          no: no,

          yes: yes,

        },

      }).then((val) => {

        if(val=='0') {

          reject(rpano,'atasan')

        } else if(val=="1" || val=="x") {

          send_apv(rpano, val, '',[],'atasan')

        }

      })



    }



    function approve() {

      if(<?= cek_akses('apvrp')?"1":"0"; ?>==0) {

        showMsg("Peringatan", "Anda Tidak Punya Akses")

        return false

      }

      if($('#detail #POANo').val()!='') {

        showMsg("Peringatan","Tidak dapat approve/reject, PR sudah dibuatkan PO")

        return false

      }

      let rpano = $('#RPANo').val()

      if(rpano.trim()=="") {

        showMsg("Peringatan", "Silahkan pilih data dahulu")

        return false

      }



      let cb = $('.cb-apv').length

      let uncek = $('.cb-apv:not(:checked)').length

      if(uncek > 0) {

        if(cb==uncek) {

          reject(rpano,'md')

        } else {

          approve_sebagian(rpano,'md')

        }

        return false

      }



      ganti_tab('detail')

      let send = true

      let no = {

        text: "Reject",

        value: "0"

      }

      let yes = {

        text: "Approve",

        value: "1"

      }



      switch($('#rpstatus').val().trim()) {

        case 'Approve':

        yes = {

          text: "Batal Approve",

          value: "x"

        }

        break;

        case 'Reject':

        no = {

          text: "Batal Reject",

          value: "x"

        }

        break;

      }



      swal("Konfirmasi","Silahkan pilih aksi untuk RP "+rpano+":",{

        buttons: {

          cancel: "Batal",

          no: no,

          yes: yes,

        },

      }).then((val) => {

        if(val=='0') {

          reject(rpano,'md')

        } else if(val=="1" || val=="x") {

          send_apv(rpano, val, '',[],'md')

        }

      })

    }



    function approve_sebagian(rpano,tipe='atasan') {

      let det = []

      $('.cb-apv:not(:checked)').each(function(i, obj) {

        det.push($(obj).val())

      })



      swal({

        title: "Approve Sebagian",

        text: "Tulis alasan untuk produk yg tidak diapprove",

        content: "input",

      }).then((value) => {

      

        if(value) { 



          send_apv(rpano, '2', `${value}`, det,tipe); 

        }

      })

    }



    function reject(rpano,tipe='atasan') {

      swal({

        title: "Silahkan tulis alasan reject",

        text: "(Info: klik di luar popup untuk membatalkan)",

        content: "input",

      }).then((value) => {

        if(value) { send_apv(rpano, '0', `${value}`,[],tipe) }

      })

    }



    function send_apv(rpano, val, alsn, det=[],tipe='atasan') {

      $.ajax({

        url : site+"rp/approve",

        type: "post",

        data: { 'rpano':rpano, 'apv':val, 'alsn':alsn, 'det':det, 'tipe':tipe },

        beforeSend: function() {

          $("#loading").show()

        }

      }).done(function(data) {

        $("#loading").hide()

        data = JSON.parse(data)

        if (data['status']=="nf") {

          showMsg("Peringatan","Data tidak ditemukan");

        }else if(data['status']=="df"){

          showMsg("Peringatan",data['pesan']);

        } else {

          showMsg('Informasi','Data RP <strong>'+rpano+'</strong> berhasil diubah');

          show_detail(rpano)

        }

        getData(0)

      }).fail(function(jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+textStatus, errorThrown)

        console.log(jqXHR.responseText)

        $("#btn_app").attr("disabled", false)

      })

    }



    function cek_so() {

      if($('[name="rp_manualso"]:checked').val()=='Y') {

        // vld=true

        // let so = $('[name="rp_ketso"]')

        // let va = so.val().trim()

        // if(va.length!=10 || va.substr(6, 1)!='/' || !(/^\d+$/.test(va.substr(0, 6))) || !(/^\d+$/.test(va.substr(7, 3)))) {

        //   vld=false

        // }



        // if(!vld) {

        //   $('[href="#tab1"]').trigger('click')

        //   showMsg("Peringatan", "Format kolom Nomor SO belum benar")

        //   so.closest(".form-group").addClass("has-error")

        //   so.focus()

        //   $(".isi-container a[href='#tab1']").tab('show');

        //   return false

        // }

      } else {

        if($('[name="rp_ketso1"]').val().trim()=='') {

          showMsg("Peringatan", "Kolom Nomor SO 1 masih kosong atau belum benar", 

            function() { $('#rp_ketso1').focus() })

          $(".isi-container a[href='#tab1']").tab('show')

          return false

        }

      }

      return true

    }



    $("#kolom").change(function() {

      if ($(this).val()=="a.RPTgl") {

        $("#keyword").attr("placeholder","YYYYMMDD")

      } else {

        $("#keyword").attr("placeholder","")

      }

    })

    $(document).ready(function(){
        if(window.location.hash=="#rppt"){
          $('#select2 option[value=P]').attr('selected','selected');
          getData(0);
        }else{
          getData(0);
        }
      })

  </script>

