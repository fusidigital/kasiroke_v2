<div class="modal fade" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">

  <div class="modal-dialog" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus Giro Masuk</h4>

      </div>

      <div class="modal-body">

        <p>Yakin hapus Giro Masuk dengan nomor <strong><span id="hps_id"></span></strong>?</p>

        <p class="text-right">

          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>

          <button id="btnhapus" value="" onclick="hapus_giro_masuk($(this).val())" class="btn btn-danger">

            <i class="fa fa-trash-o"></i> Hapus</button>

          </p>

        </div>

      </div>

    </div>

  </div>



  <div class="content-wrapper" style="background: #dde2e2;">

    <section class="content-header">

      <h1>

        Giro masuk

      </h1>

      <ol class="breadcrumb">

        <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>

        <li><a href="giro_masuk">Data Giro masuk</a></li>

      </ol>

    </section>



    <section class="content" style="padding-top: 0; margin-top: -30px;">

      <div class="action-container">

        <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >

          <i class="fa fa-plus-circle "></i>

        </button>

        <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">

          <i class="fa fa-pencil-square-o "></i>

        </button> 

        <button disabled id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger">

          <i class="fa fa-trash-o "></i>

        </button> 

        <div class="action-devider"></div>

        <button type="button" id="btn_lock" class="btn btn-info btn-block" title="Lock / Unlock" onclick="lock()"><i class="fa fa-lock "></i></button>

        <div class="action-devider"></div><div class="action-devider"></div>

        <button disabled id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default">

          <i class="fa fa-print "></i>

        </button> 

        <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">

          <i class="fa fa-check "></i>

        </button>

        <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">

          <i class="fa fa-close "></i>

        </button>

      </div>



      <div class="nav-tabs-custom isi-container" id="tm_tab">

        <ul class="nav nav-tabs">

          <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail Giro Masuk</a></li>

          <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar Giro Masuk</a></li>

        </ul>

        <div class="tab-content" style="padding:0">

          <!-- /.tab-pane -->

          <div class="tab-pane active" id="tdaftar">

            <div class="box box-primary">

              <div class="box-header form-horizontal">

                <div class="col-sm-6">

                </div>

                <div class="col-sm-offset-6 col-sm-6">

                  <div class="form-group">

                    <div class="col-sm-3">

                      <select class="form-control input-sm" name="kolom" id="kolom">

                        <option value="t.GiNo">No. Giro</option>

                        <option value="t.GiRp">Nominal</option>

                        <option value="t.GiUsed">Digunakan</option>

                        <option value="t.GiTglTrans">Tanggal Transaksi</option>

                        <option value="t.GiTglTmpo">Tanggal Jatuh Tempo</option>

                        <option value="t.GiTglCair">Tanggal Cair</option>

                        <option value="t.BnANo">kode Bank</option>

                        <option value="t.GiNmBank">Bank</option>

                        <option value="b.BnRek">No. Rekening</option>

                        <option value="t.GiKet">Keterangan</option>

                        <option value="t.GiLock">Lock</option>

                      </select>

                    </div>

                    <div class="col-sm-9">

                      <div class="input-group input-group-sm " >

                        <?php 

                        $q = isset($_GET['q'])?$_GET['q']:'';

                        ?>

                        <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q; ?>"> 

                        <div class="input-group-btn">

                          <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>



                <div class="col-sm-offset-6">

                  <div class="form-group">

                    <div class="col-sm-3 text-right">

                      <label>Status Cair</label>

                    </div>

                    <div class="col-sm-9">

                      <select class="form-control input-sm" name="select1" onchange="getData(0)">

                        <option value=""></option>

                        <option value="sudah">Sudah Cair</option>

                        <option value="belum">Belum Cair</option>

                      </select>            

                    </div>

                  </div>

                  <div class="form-group">

                    <div class="col-sm-3 text-right">

                      <label>Sisa Nominal</label>

                    </div>

                    <div class="col-sm-9">

                      <select class="form-control input-sm" name="select2" id="select2" onchange="getData(0)">

                        <option value=""> Pilih</option>

                        <option value=">0"> > 0</option>

                        <option value="=0"> = 0</option>

                      </select> 

                    </div>

                  </div>

                </div>



                <div class="form-group">

                  <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>

                  <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>

                </div>

              </div>



              <?php echo $this->ajax_pagination->create_script() ?>

              <div class="box-body" id="tbl_data">

                <div class="table-responsive" >

                  <table class="table table-bordered">

                    <thead>

                      <tr>

                        <th>No</th>

                        <th>GiNo</th>

                        <th>Nominal</th>

                        <th>Digunakan</th>

                        <th>Tanggal Transaksi</th>

                        <th>Tanggal Jatuh Tempo</th>

                        <th>Tanggal Cair</th>

                        <th>kode Bank</th>

                        <th>Bank</th>

                        <th>No. Rekening</th>

                        <th>Keterangan</th>

                        <th>Lock</th>

                      </tr>

                    </thead>

                    <tbody>

                    </tbody>

                  </table>

                </div>

              </div>

            </div>

          </div>

          <!-- end tabs -->

          <div class="tab-pane" id="tdetail">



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

          <p>Yakin lock/unlock Giro dengan nomor <strong><span id="lo_po"></span></strong>?</p>

          <p class="text-right">

            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>

            <button type="button" name="lock" id="btnlock" value="" onclick="lock_ok($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>

            <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="lock_ok($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>

          </p>

        </div>

      </div>

    </div>

  </div>



  <script type="text/javascript">

    var site = "<?php echo site_url();?>";

    $(document).ready(function() {

      <?php if ($act=="create" && $id_sct!=null) { ?>

        baru('<?php echo $id_sct ?>');

      <?php } else { ?>

        show_detail("",false);

      <?php } ?>

      getData(0);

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



    function show_detail(GiNo = "", tab = true) {

      if (tab) {

        ganti_tab("tdetail");

      }

      $("#btn_new").attr("disabled", false);

      $("#btn_edit").attr("disabled", false);

      $("#btn_hapus").attr("disabled", false);

      $("#btn_cetak").attr("disabled", false);

      $("#btn_simpan").attr("disabled", true);

      $("#btn_close").attr("disabled", true);



      $.ajax({

        url: site+"giro_masuk/read",

        type: "post",

        data: {'GiNo':GiNo}

      })

      .done(function (data){

        $("#tdetail").html(data);

      })

      .fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+textStatus, errorThrown);

        console.log(jqXHR.responseText);

      });

    }



    function baru(id = "") {

      if (<?php echo cek_akses('gm-1')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses");

      }else{

        ganti_tab('tdetail');

        $("#btn_new").attr("disabled", true);

        $("#btn_edit").attr("disabled", true);

        $("#btn_hapus").attr("disabled", true);

        $("#btn_cetak").attr("disabled", true);

        $("#btn_simpan").attr("disabled", false);

        $("#btn_close").attr("disabled", false);

        if (id!="") {id = "/"+id}



          $.ajax({

            url: site+"giro_masuk/create"+id,

            type: "post"

          })

        .done(function (data){

          $("#tdetail").html(data);

        })

        .fail(function (jqXHR, textStatus, errorThrown){

          console.error("The following error occurred: "+textStatus, errorThrown);

          console.log(jqXHR.responseText);

        });

      }

    }





    function edit() {

      if (<?php echo cek_akses('gm-2')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses");

      }else{

        GiNo = $("#tdetail input#GiNo").val();

        if ($("#tdetail input#totkredit").val()!="0") {

          showMsg('Peringatan','No giro '+GiNo+' Tidak Dapat Diubah!..Sudah Digunakan Untuk Pembayaran');

        }else if (GiNo.trim()=="") {

          showMsg("Peringatan","Silahkan pilih data dahulu");

        }else{

          ganti_tab('tdetail');

          $("#btn_new").attr("disabled", true);

          $("#btn_edit").attr("disabled", true);

          $("#btn_hapus").attr("disabled", true);

          $("#btn_cetak").attr("disabled", true);

          $("#btn_simpan").attr("disabled", false);

          $("#btn_close").attr("disabled", false);

          $.ajax({

            url: site+"giro_masuk/update",

            type: "post",

            data: {'GiNo':GiNo}

          })

          .done(function (data){

            if (data.trim()!="notfound") {

              $("#tdetail").html(data);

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

      if (<?php echo cek_akses('gm-4')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses");

      }else{

        GiNo = $("#tdetail input#GiNo").val();

        if (GiNo.trim()=="") {

          showMsg("Peringatan","Silahkan pilih data dahulu");

          used = $("#tdetail input#used").val();

        } else if(used!="" && used!="0"){

          showMsg('Peringatan','No giro '+GiNo+' Tidak Dapat Diubah/Hapus!..Sudah Digunakan Untuk Pembayaran');

        } else {

          $('#modalHapus #hps_id').text(GiNo);

          $('#modalHapus #btnhapus').val(GiNo);

          $('#modalHapus').modal('show');

        }

      }

    }



    function hapus_giro_masuk(GiNo) {

      $.ajax({

        url: site+"giro_masuk/delete",

        type: "post",

        data: {'GiNo':GiNo}

      })

      .done(function (data){

        $('#modalHapus').modal('hide');



        if (data.trim()=="ok") {

          showMsg('Informasi','Giro Masuk <strong>'+GiNo+'</strong> berhasil dihapus');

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



    function lock(){

      if (<?php echo cek_akses('gm-3')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses");

      }else{

        GiNo = $("#tdetail input#GiNo").val();

        if (GiNo.trim()==""){

          showMsg("Peringatan","Silahkan pilih data dahulu");

          used = $("#tdetail input#used").val();

        } else if(used!="" && used!="0"){

          showMsg('Peringatan','No giro '+GiNo+' Tidak Dapat Diubah/Hapus!..Sudah Digunakan Untuk Pembayaran');

        } else {

          $('#modalLock #lo_po').text(GiNo);

          $('#modalLock #btnlock').val(GiNo);

          $('#modalLock #btnunlock').val(GiNo);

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



    function lock_ok(no) {

      $.ajax({

        url: site+"giro_masuk/lock",

        type: "post",

        data: {'GiNo':no}

      })

      .done(function (data){

        $('#modalLock').modal('hide');

        if (data.trim()=="lock") {

          showMsg('Informasi','Data Giro Masuk <strong>'+no+'</strong> berhasil dilock');

          show_detail(no);

          $('#btn_lock').html('<i class="fa fa-lock "></i>');

        } if (data.trim()=="unlock") {

          showMsg('Informasi','Data Giro Masuk <strong>'+no+'</strong> berhasil diunlock');

          show_detail(no);

          $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');

        } else if(data.trim()=="notfound"){

          showMsg("Peringatan","Data tidak ditemukan");

          show_detail(no);

        } 

      })

      .fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+textStatus, errorThrown);

        console.log(jqXHR.responseText);

      });

    }





    function cetak_struk() {

      GiNo = $("#tdetail input#GiNo").val();

      if (GiNo.trim()!="") {

        GiNo = GiNo.replace('/','_');

        cetak(site+"giro_masuk/pdf/"+GiNo+"/cek")

      } else {

        showMsg("Peringatan","Silahkan pilih data dahulu");

      }

    }





    function simpan() {

      if(valid('#tdetail')){

        form = $('#tdetail form');

        inp = $(form).find('input,textarea,select');

        var post = {};

        for (var i = 0; i < inp.length; i++) {

          post[$(inp[i]).attr('name')] = $(inp[i]).val();

        }

        $.ajax({

          url: site+"giro_masuk/create_action",

          type: "post",

          data : post

        })

        .done(function (data){

          if (data.trim()=="simpan") {

            showMsg('Informasi','Giro Masuk <strong>'+post.GiNo+'</strong> berhasil disimpan');

            show_detail(post.GiNo);

          } else if(data.trim()=='edit') {

            showMsg('Informasi','Giro Masuk <strong>'+post.GiNo+'</strong> berhasil diubah');

            show_detail(post.GiNo);

          } else if(data.trim()=='sama') {

            showMsg('Peringatan','Nomor Giro <strong>'+post.GiNo+'</strong> Sudah Digunakan');

          } else {

            showMsg("Peringatan",data);

          }

          history.pushState(null, null, '<?php echo base_url() ?>giro_masuk');

        })

        .fail(function (jqXHR, textStatus, errorThrown){

          console.error("The following error occurred: "+textStatus, errorThrown);

          console.log(jqXHR.responseText);

        });

      }

    }



  </script>