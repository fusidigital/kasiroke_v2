<div class="modal fade bs-example-modal-lg" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">

  <div class="modal-dialog" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus Konsumen</h4>

      </div>

      <div class="modal-body">

        <p>Yakin hapus Konsumen dengan nomor <strong><span id="hps_id"></span></strong>?</p>

        <p class="text-right">

          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>

          <button id="btnhapus" value="" onclick="hapus_konsumen($(this).val())" class="btn btn-danger">

            <i class="fa fa-trash-o"></i> Hapus</button>

          </p>

        </div>

      </div>

    </div>

  </div>



  <div class="content-wrapper" style="background: #dde2e2;">

    <section class="content-header">

      <h1> Customer  </h1>

      <ol class="breadcrumb">

        <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>

        <li><a href="konsumen">Data Customer</a></li>

      </ol>

    </section>

    <section class="content" >

      <div class="action-container">

        <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >

          <i class="fa fa-plus-circle "></i>

        </button>

        <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">

          <i class="fa fa-pencil-square-o "></i>

        </button> 

        <div class="action-devider"></div>

        <button type="button" id="btn_lock" class="btn btn-info btn-block" title="Lock / Unlock" onclick="lock()"><i class="fa fa-lock "></i></button>

        <div class="action-devider"></div><div class="action-devider"></div>

        

        <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">

          <i class="fa fa-check "></i>

        </button>

        <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">

          <i class="fa fa-close "></i>

        </button>

      </div>



      <div class="nav-tabs-custom isi-container" id="sj_tab">

        <ul class="nav nav-tabs">

          <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail Customer</a></li>

          <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar Customer</a></li>

        </ul>

        <div class="tab-content" style="padding:0">

          <!-- /.tab-pane -->

          <div class="tab-pane active" id="tdaftar">

            <div class="box box-primary">

              <div class="box-header form-horizontal">

                <div class="col-md-6" style="margin-top: 83px;">

                  <div class="input-group">

                    <select class="form-control input-sm" name="kolom_order" id="kolom_order">

                      <option value="" selected="">No.</option>

                      <option value="CsNm">Nama</option>

                      <option value="CsTglLhr">Tgl Lahir</option>

                      <option value="CsAgama">Agama</option>

                      <option value="CsAlmt">Alamat</option>

                      <option value="CsKota">Kota</option>

                      <option value="CsTelp">Telpon</option>

                      <option value="CsFax">Fax</option>

                      <option value="CsCP">CP/HP</option>

                      <option value="CsCPDua">CP/HP 2</option>

                      <option value="CsEmail">Email</option>

                      <option value="CsBank">Bank</option>

                      <option value="CsPekerjaan">Pekerjaan</option>

                      <option value="CsNPWP">NPWP</option>

                      <option value="CsMbNo">No.Member</option>

                      <option value="CsMbNm">Nama Member</option>

                      <option value="CsTglJoinMb">Tgl Jadi Member </option>

                      <option value="CsMbExp">Exp</option>

                      <option value="CsKet">Keterangan</option>

                      <option value="CsTempo">Tempo (Hari)</option>

                    </select>

                    <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">

                      <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>

                      <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>

                    </span>

                  </div>

                </div>



                <div class="col-md-6">

                  <div class="form-group">

                    <div class="col-sm-4 col-md-offset-2">

                      <select class="form-control input-sm" name="kolom" id="kolom">

                        <option value="CsANo">Kode</option>

                        <option value="CsNm">Nama</option>

                        <option value="CsTglLhr">Tgl Lahir</option>

                        <option value="CsAgama">Agama</option>

                        <option value="CsAlmt">Alamat</option>

                        <option value="CsKota">Kota</option>

                        <option value="CsTelp">Telpon</option>

                        <option value="CsFax">Fax</option>

                        <option value="CsCP">CP/HP</option>

                        <option value="CsEmail">Email</option>

                        <option value="CsBank">Bank</option>

                        <option value="CsNPWP">NPWP</option>

                        <option value="CsMbNo">No.Member</option>

                        <option value="CsMbNm">Nama Member</option>

                        <option value="CsTglJoinMb">Tgl Jadi Member </option>

                        <option value="CsMbExp">Exp</option>

                        <option value="CsKet">Keterangan</option>

                      </select>

                    </div>

                    <?php 

                    $q = "";

                    if ($this->input->get('q')) {

                      $q = $this->input->get('q');

                    }

                    ?>

                    <div class="col-sm-6">

                      <div class="input-group input-group-sm " >

                        <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" value="<?php echo $q ?>" id="keyword"> 

                        <div class="input-group-btn">

                          <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>

                        </div>

                      </div>

                    </div>

                  </div>



                  <div class="form-group">

                    <label class="control-label col-sm-6">Lock</label>

                    <div class="col-sm-6">

                      <select class="form-control input-sm" name="select1" onchange="getData(0)">

                        <option></option>

                        <option value="Y">Lock</option>

                        <option value="N">Tidak Lock</option>

                      </select>

                    </div>

                  </div>



                  <div class="form-group">

                    <label class="control-label col-sm-6">Jenis Member</label>

                    <div class="col-sm-6">

                      <select class="form-control input-sm" name="select2" onchange="getData(0)">

                        <option value=""></option>

                        <option value="SILVER">SILVER</option>

                        <option value="GOLD">GOLD</option>

                        <option value="PLATINUM">PLATINUM</option>

                        <option value="TK">TK</option>

                      </select>

                    </div>

                  </div>

                </div>



              </div>



              <?php echo $pagination; ?>

              <div class="box-body" id="tbl_data" style="padding-top: 0">

                <div class="table-responsive">

                  <table class="table table-bordered">

                    <thead>

                      <tr>

                        <th>No</th>

                        <th>Nama</th>

                        <th>Tgl Lahir</th>

                        <th>Agama</th>

                        <th>Alamat</th>

                        <th>Kota</th>

                        <th>Telpon</th>

                        <th>Fax</th>

                        <th>CP/HP</th>

                        <th>CP/HP 2</th>

                        <th>Email</th>

                        <th>Bank</th>

                        <th>Pekerjaan</th>

                        <th>NPWP</th>

                        <th>No.Member</th>

                        <th>Nama Member</th>

                        <th>Exp</th>

                        <th>Keterangan</th>

                        <th>Tempo (Hari)</th>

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

          <p>Yakin Mengunci(lock) / Bbuka Kunci (unlock) Data Dengan Nomor <strong><span id="lo_po"></span></strong>?</p>

          <p class="text-right">

            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>

            <button type="button" name="lock" id="btnlock" value="" onclick="lock_ok($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>

            <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="lock_ok($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>

          </p>

        </div>

      </div>

    </div>

  </div>



  <script src="<?=base_url()?>assets/plugins/mobilePhoneNumber/jquery.caret.js"></script>

  <script src="<?=base_url()?>assets/plugins/mobilePhoneNumber/jquery.mobilePhoneNumber.js"></script>



  <script type="text/javascript">

    var site = "<?php echo site_url();?>";

    $(document).ready(function() {

      <?php if ($act=="create" && $id_sct!=null) : ?>

        baru('<?php echo $id_sct ?>');

        <?php elseif ($act=="read" && $id_sct!=null) : ?>

          show_detail('<?php echo $id_sct ?>',true);

          <?php else : ?>

            show_detail("",false);

          <?php endif ?>



          getData(0);

        });

    $(document).ready(function(){

        if(window.location.hash=="#tgljoin"){

          $('#kolom option[value=CsTglJoinMb]').attr('selected','selected');

          $('#keyword').val("<?php echo date('Ymd') ?>");

          getData(0);

        }else{

          getData(0);

        }
        
      })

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



    function ganti_tab(tab) {

      $('.isi-container a[href="#'+tab+'"]').tab('show');

    }



    function show_detail(CsANo = "", tab = true) {

      if (tab) {

        ganti_tab("tdetail");

      }

      $("#btn_new").attr("disabled", false);

      $("#btn_edit").attr("disabled", false);

      $("#btn_hapus").attr("disabled", false);

      $("#btn_lock").attr("disabled", false);

      $("#btn_simpan").attr("disabled", true);

      $("#btn_close").attr("disabled", true);



      $.ajax({

        url: site+"konsumen/read",

        type: "post",

        data: {'CsANo':CsANo}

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

      if (<?php echo cek_akses('mc-1')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses");

      }else{



        ganti_tab('tdetail');

        $("#btn_new").attr("disabled", true);

        $("#btn_edit").attr("disabled", true);

        $("#btn_hapus").attr("disabled", true);

        $("#btn_lock").attr("disabled", true);

        $("#btn_simpan").attr("disabled", false);

        $("#btn_close").attr("disabled", false);

        if (id!="") {id = "/"+id}



          $.ajax({

            url: site+"konsumen/create"+id,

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
      if (<?php echo cek_akses('mc-2')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses");

      }else{
      CsANo = $("#tdetail input#CsANo").val();

      CsLock = $("input#CsLock").val();

      if (CsANo.trim()=="") {

        showMsg("Peringatan","Silahkan pilih data dahulu");

      } else if(CsLock=="Y"){

        showMsg("Peringatan","Data dilock tidak dapat diubah");

      } else {

        ganti_tab('tetail');

        $("#btn_new").attr("disabled", true);

        $("#btn_edit").attr("disabled", true);

        $("#btn_hapus").attr("disabled", true);

        $("#btn_lock").attr("disabled", true);

        $("#btn_simpan").attr("disabled", false);

        $("#btn_close").attr("disabled", false);

        $.ajax({

          url: site+"konsumen/update",

          type: "post",

          data: {'CsANo':CsANo}

        })

        .done(function (data){

          if (data.trim()!="notfound") {

            $("#tdetail").html(data);

          }else {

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

      CsANo = $("#tdetail input#CsANo").val();

      if (CsANo.trim()==""){

        showMsg("Peringatan","Silahkan pilih data dahulu");

      } else {

        $('#modalHapus #hps_id').text(CsANo);

        $('#modalHapus #btnhapus').val(CsANo);

        $('#modalHapus').modal('show');

      }

    }



    function hapus_konsumen(CsANo) {



      $.ajax({

        url: site+"konsumen/delete",

        type: "post",

        data: {'CsANo':CsANo}

      })

      .done(function (data){

        $('#modalHapus').modal('hide');

        if (data.trim()=="OK") {

          showMsg('Informasi','Customer <strong>'+CsANo+'</strong> berhasil dihapus');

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

      if (<?php echo cek_akses('mc-3')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses");

      }else{



        CsANo = $("#tdetail input#CsANo").val();

        if (CsANo.trim()==""){

          showMsg("Peringatan","Silahkan pilih data dahulu");

        } else {

          $('#modalLock #lo_po').text(CsANo);

          $('#modalLock #btnlock').val(CsANo);

          $('#modalLock #btnunlock').val(CsANo);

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

        url: site+"konsumen/lock",

        type: "post",

        data: {'CsANo':no}

      })

      .done(function (data){

        $('#modalLock').modal('hide');

        if (data.trim()=="lock") {

          showMsg('Informasi','Data Customer <strong>'+no+'</strong> berhasil dilock');

          show_detail(no);

          $('#btn_lock').html('<i class="fa fa-lock "></i>');

        } if (data.trim()=="unlock") {

          showMsg('Informasi','Data Customer <strong>'+no+'</strong> berhasil diunlock');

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



    function simpan() {

      if(valid('#tdetail')){

        form = $('#tdetail form');

        inp = $(form).find('input,textarea,select,checkbox');

        var post = {};

        for (var i = 0; i < inp.length; i++) {

          post[$(inp[i]).attr('name')] = $(inp[i]).val();

        }

        post['csstatus'] = $('.csstatus:checked').val();

        $.ajax({

          url: site+"konsumen/create_action",

          type: "post",

          data : post

        })

        .done(function (data){

          dt = data.split("|");

          if (dt[0].trim()=="simpan") {

            showMsg('Informasi','Customer  <strong>'+dt[1]+'</strong> berhasil disimpan');

            show_detail(dt[1]);

            get_data(0);

            ganti_tab("tdaftar");

          } else if(dt[0].trim()=='edit') {

            showMsg('Informasi','Customer  <strong>'+dt[1]+'</strong> berhasil diubah');

            show_detail(dt[1]);

          } else if(dt[0].trim()=='sama') {

            showMsg('Peringatan','Nomor Member Sudah Terdaftar');

          }else if(dt[0].trim()=='samanik') {

            showMsg('Peringatan','NIK Member Sudah Terdaftar');

          } else {

            showMsg("Peringatan",data);

          }

          history.pushState(null, null, '<?php echo base_url() ?>konsumen');

        })

        .fail(function (jqXHR, textStatus, errorThrown){

          console.error("The following error occurred: "+textStatus, errorThrown);

          console.log(jqXHR.responseText);

        });

      }

    }



  </script>

