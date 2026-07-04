<div class="content-wrapper" style="background: #dde2e2;">

  <section class="content-header">

    <h1>Ongkos Kirim</h1>

    

    <ol class="breadcrumb">

      <li><a href="<?=base_url()?>"><i class="fa fa-dashboard"></i>Home</a></li>

      <li><a href="<?=base_url()?>ongkir">Data Ongkos Kirim</a></li>

    </ol>

  </section>



  <section class="content">

    <div class="action-container">

      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file "></i></button>

      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>

      <button id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger">

        <i class="fa fa-trash-o "></i>

      </button>

      <div class="action-devider"></div><div class="action-devider"></div>

      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>

      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>

    </div>



    <div class="nav-tabs-custom isi-container">

      <ul class="nav nav-tabs" role="tablist">

        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Ongkir</a></li>

        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Ongkir</a></li>

      </ul>



      <div class="tab-content" style="padding: 0">

        <div role="tabpanel" class="tab-pane" id="detail">

        </div>



        <div role="tabpanel" class="tab-pane active" id="daftar">

          <div class="box box-danger">

            <div class="box-header form-horizontal">

              <div class="col-sm-offset-6 col-sm-6">

                <div class="col-sm-offset-2 col-sm-4"> 

                  <select class="form-control input-sm" name="kolom" id="kolom">

                    <option value=w.nama>Nama Wilayah</option>

                    <option value=g.OgNm>Grup</option>

                    <option value=OnHrg>Biaya Kirim</option>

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

                  <label class="control-label col-sm-6">Tipe</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm" name="tipe" id="tipe" onchange="getData(0)">

                      <option value=""></option>

                      <option value="13">Kelurahan</option>

                      <option value="8">Kecamatan</option>

                      <option value="5">Kota/Kab</option>

                      <option value="2">Provinsi</option>

                    </select>

                  </div>

                </div>



                <div class="form-group">

                  <label class="control-label col-sm-6">Dalam Provinsi</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm" name="select2" id="select2" onchange="getData(0)">

                      <option value=""></option>

                      <option value="=">Ya</option>

                      <option value="<>">Tidak</option>

                    </select>

                  </div>

                </div>



              </div>



              <div class="col-sm-6">

                <div class="form-group">

                  <div class="col-sm-10">

                    <div class="input-group">

                      <select class="form-control input-sm" name="kolom_order" id="kolom_order">

                        <option value="" selected="">No.</option>

                        <option value="w.nama">Wilayah</option>

                        <option value="CHAR_LENGTH(o.OnANo)">Tipe</option>

                        <option value="g.OgNm">Grup</option>

                        <option value="o.OnHrg">Biaya Kirim</option>

                      </select>

                      <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">

                        <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>

                        <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>

                      </span>

                    </div>

                  </div>

                </div>

              </div>

            </div>



            <?php echo $this->ajax_pagination->create_script() ?>

            <div class="box-body" id="tbl_data" style="padding-top: 0">

              <div class="table-responsive" >

                <table class="table table-bordered">

                  <thead>

                    <tr>

                      <th>No</th>

                      <th>Nama Wilayah</th>

                      <th>Tipe</th>

                      <th>Grup</th>

                      <th>Dalam Provinsi</th>

                      <th>Biaya Kirim</th>

                    </tr>

                  </thead>

                  <tbody></tbody>

                </table>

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

          <p>Yakin mengunci(lock) / buka kunci (unlock) Ongkir dengan nomor <strong><span id="lo_po"></span></strong>?</p>

          <p class="text-right">

            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>

            <button type="button" name="lock" id="btnlock" value="" onclick="lock_ok($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>

            <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="lock_ok($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>

          </p>

        </div>

      </div>

    </div>

  </div>



  <div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">

    <div class="modal-dialog modal-sm" role="document">

      <div class="modal-content">

        <div class="modal-header">

          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus</h4>

        </div>

        <div class="modal-body">

          <p>Yakin hapus data ongkir wilayah <strong><span id="hps_do"></span></strong>?</p>

          <p class="text-right">

            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>

            <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="hapus_ya($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>

          </p>

        </div>

      </div>

    </div>

  </div>



  <script type="text/javascript">

    var site = "<?php echo site_url();?>"

    $(function() {

      <?php if ($act=="create" && $id_sct!=null) : ?>

        baru('<?php echo $id_sct ?>');

        <?php elseif ($act=="read" && $id_sct!=null) : ?>

          show_detail('<?php echo $id_sct ?>',true);

          <?php else : ?>

          <?php endif ?>



          <?php if ($q!=""): ?>

            getData(0);

          <?php endif ?>



          getData(0)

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

            $(input[i]).focus()

            is_valid = false

            break

          }

        }

      } 

      return is_valid

    }



    function ganti_tab(tab) {

      $('.isi-container a[href="#'+tab+'"]').tab('show')

    }



    function show_detail(OnANo = "", tab = true) {

      if (tab) {

        ganti_tab("detail");

      }

      $('#btn_baru').removeAttr("disabled");

      $('#btn_edit').removeAttr("disabled");

      $('#btn_hapus').removeAttr("disabled");

      $('#btn_bk').removeAttr("disabled");

      $('#btn_cetak').removeAttr("disabled");

      $('#btn_simpan').attr("disabled",true);

      $('#btn_batal').attr("disabled",true);

      $.ajax({

        url: site+"ongkir/read",

        type: "post",

        data: {'OnANo':OnANo}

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

      if (<?php echo cek_akses('mso-1')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses");

      } else {

        ganti_tab('detail')

        $('#btn_baru').attr("disabled",true);

        $('#btn_edit').attr("disabled",true);

        $('#btn_hapus').attr("disabled",true);

        $('#btn_bk').attr("disabled",true);

        $('#btn_cetak').attr("disabled",true);

        $('#btn_simpan').removeAttr("disabled");

        $('#btn_batal').removeAttr("disabled");

        if (id!="") {

          id = "/"+id

        }

        $.ajax({

          url: site+"ongkir/create"+id,

          type: "post"

        }).done(function(data) {

          $("#detail").html(data)

        }).fail(function (jqXHR, textStatus, errorThrown){

          console.error("The following error occurred: "+textStatus, errorThrown)

          console.log(jqXHR.responseText)

        })

      }

    }



    function edit() {

      if (<?php echo cek_akses('mso-2')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses")

      } else {

        var OnANo = $("#detail input#idsave").val()

        if (OnANo.trim()=="") {

          showMsg("Peringatan","Silahkan pilih data dahulu")

        } else {

          ganti_tab('detail')

          $('#btn_baru').attr("disabled",true)

          $('#btn_edit').attr("disabled",true)

          $('#btn_hapus').attr("disabled",true)

          $('#btn_bk').attr("disabled",true)

          $('#btn_cetak').attr("disabled",true)

          $('#btn_simpan').removeAttr("disabled")

          $('#btn_batal').removeAttr("disabled")

          $.ajax({

            url: site+"ongkir/update",

            type: "post",

            data: {'OnANo':OnANo}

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

      }

    }



    function hapus(){

      if (<?php echo cek_akses('mso-4')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses")

      } else {

        OnANo = $("#detail input#idsave").val()

        nama  = $("#detail input#save").val()

        if(OnANo.trim()=="") {

          showMsg("Peringatan","Silahkan pilih data dahulu")

        } else {

          $('#modalHapus #hps_do').text(nama)

          $('#modalHapus #btnhapus').val(OnANo)

          $('#modalHapus').modal('show')

        }

      }

    }



    function hapus_ya(OnANo) {

      $.ajax({

        url: site+"ongkir/delete",

        type: "post",

        data: {'OnANo':OnANo}

      }).done(function(data) {

        $('#modalHapus').modal('hide')

        if (data.trim()=="OK") {

          showMsg('Informasi','Data Ongkir <strong>'+OnANo+'</strong> berhasil dihapus')

          show_detail()

        } else if(data.trim()=="notfound") {

          showMsg("Peringatan","Data tidak ditemukan")

          show_detail()

        }

      }).fail(function(jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+textStatus, errorThrown)

        console.log(jqXHR.responseText)

      })

    }



    function lock(){

      if (<?php echo cek_akses('mg-3')?"1":"0"; ?>==0) {

        showMsg("Peringatan","Anda Tidak Punya Akses");

      }else{



        OnANo = $("#detail input#OnANo").val();

        if (OnANo.trim()==""){

          showMsg("Peringatan","Silahkan pilih data dahulu");

        } else {

          $('#modalLock #lo_po').text(OnANo);

          $('#modalLock #btnlock').val(OnANo);

          $('#modalLock #btnunlock').val(OnANo);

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

        url: site+"ongkir/lock",

        type: "post",

        data: {'OnANo':no}

      })

      .done(function (data){

        $('#modalLock').modal('hide');

        if (data.trim()=="lock") {

          showMsg('Informasi','Data Ongkir <strong>'+no+'</strong> berhasil dilock');

          show_detail(no);

          $('#btn_lock').html('<i class="fa fa-lock "></i>');

        } if (data.trim()=="unlock") {

          showMsg('Informasi','Data Ongkir <strong>'+no+'</strong> berhasil diunlock');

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





    function batal() {

      show_detail($('#idsave').val())

    }



    function simpan() {

        // if(valid('#detail')){

          if(true){

            form = $('#detail form')

            inp  = $(form).find('input,textarea,select')

            var post = {}

            for (var i = 0; i < inp.length; i++) {

              post[$(inp[i]).attr('name')] = $(inp[i]).val()

            }

            $.ajax({

              url : site+"ongkir/create_action",

              type: "post",

              data: post

            }).done(function (data){

              if (data.trim()=="simpan") {

                showMsg('Informasi','Data Ongkir berhasil disimpan')

                show_detail($('#idsave').val())

              } else if(data.trim()=='edit') {

                showMsg('Informasi','Data Ongkir berhasil diubah')

                show_detail($('#idsave').val())

              } else {

                showMsg("Peringatan",data);

              }

              history.pushState(null, null, '<?php echo base_url() ?>ongkir')

            }).fail(function (jqXHR, textStatus, errorThrown) {

              console.error("The following error occurred: "+textStatus, errorThrown)

              console.log(jqXHR.responseText)

            })

          }

        }

      </script>