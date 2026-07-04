<style type="text/css">
  .content-wrapper {
    padding: 15px;
  }
  .switch {
    position: relative;
    display: inline-block;
    width: 35px;
    height: 21px;
  }

  .switch input { 
    opacity: 0;
    width: 0;
    height: 0;
  }

  .slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    -webkit-transition: .3s;
    transition: .3s;
  }

  .slider:before {
    position: absolute;
    content: "";
    height: 15px;
    width: 15px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
  }

  input:checked + .slider {
    background-color: #2196F3;
  }

  input:focus + .slider {
    box-shadow: 0 0 1px #2196F3;
  }

  input:checked + .slider:before {
    -webkit-transform: translateX(15px);
    -ms-transform: translateX(15px);
    transform: translateX(15px);
  }

  /* Rounded sliders */
  .slider.round {
    border-radius: 34px;
  }

  .slider.round:before {
    border-radius: 50%;
  }
</style>

<div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock Produk</h4>
      </div>
      <div class="modal-body">
        <p>Yakin mengunci(lock) / buka kunci (unlock) produk dengan nomor <strong><span id="lo_pd"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" name="lock" id="btnlock" value="" onclick="do_lock($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
          <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="do_unlock($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Data Produk
    </h1>
  </section>

  <section class="content" style="padding: 0; margin-top: -30px;">    
    <div class="action-container">
      <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >
        <i class="fa fa-plus-circle "></i>
      </button>
      <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">
        <i class="fa fa-pencil-square-o "></i>
      </button>
      <div class="action-devider"></div> 
      <button disabled id="btn_lock" title="Lock / Unlock" onclick="lock()" class="btn btn-info btn-block">
        <i class="fa fa-lock "></i>
      </button>
      <div class="action-devider"></div> 
      <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
        <i class="fa fa-check "></i>
      </button>
      <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close "></i>
      </button>
    </div>

    <div class="nav-tabs-custom isi-container" id="sj_tab">
      <ul class="nav nav-tabs">
        <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail Produk</a></li>
        <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar Produk</a></li>
      </ul>
      <div class="tab-content" style="padding:0">
        <!-- /.tab-pane -->
        <div class="tab-pane active" id="tdaftar">
          <div class="box box-danger">
            <div class="box-header">
              <div class="form-horizontal">
                <div class="col-sm-4" style="margin-top: 126px;padding-left: 6px;">
                  <div class="input-group">
                    <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                      <option value="" selected="">No.</option>
                      <option value="p.PdANo">Kode Produk</option>
                      <option value="p.PdNm">Nama Produk</option>
                      <option value="m.MrNm">Merk</option>
                      <option value="j.JnsNm">Jenis</option>
                      <option value="s.SpNm">Supplier</option>
                      <option value="p.PdSat">Satuan</option>
                      <option value="p.PdKw">KW</option>
                      <option value="p.PdIsi">Isi</option>
                      <option value="p.PdNoAlter">Kode Alternatif</option>
                    </select>
                    <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                      <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                      <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                    </span>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label class="control-label col-sm-6 ">Konsy</label>
                    <div class="col-sm-6">
                      <select class="form-control input-sm" name="tipe" id="tipe" onchange="getData(0)">
                        <option value=""></option>
                        <option value="Y">Ya</option>
                        <option value="N">Tidak</option>
                      </select>
                    </div> 
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-6 ">Produk Jasa</label>
                    <div class="col-sm-6">
                      <select class="form-control input-sm" name="f" id="f" onchange="getData(0)">
                        <option value=""></option>
                        <option value="Y">Ya</option>
                        <option value="N">Tidak</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-6 ">Kunci :</label>
                    <div class="col-sm-6">
                      <select class="form-control input-sm" name="kirim" id="kirim" onchange="getData(0)">
                        <option value=""></option>
                        <option value="Y">Ya</option>
                        <option value="N">Tidak</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="col-sm-4">
                  <div class="form-group">
                    <div class="col-sm-5">
                      <select class="form-control input-sm" name="kolom" id="kolom">
                        <option value="p.PdANo">Kode Produk</option>
                        <option value="p.PdNm">Nama Produk</option>
                        <option value="p.MrANo">Kode Merk</option>
                        <option value="m.MrNm">Merk</option>
                        <option value="j.JnsNm">Jenis</option>
                      </select>
                    </div>
                    <?php 
                    $q = "";
                    if ($this->input->get('q')) {
                      $q = $this->input->get('q');
                    }
                    ?>

                    <div class="input-group input-group-sm col-sm-7" >
                      <input type="text" value="<?php echo $q ?>" onKeydown="Javascript: if (event.keyCode==13) getData(0);" placeholder="Search" class="form-control" name="q" id="keyword"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-5 ">Paket :</label>
                    <div class="col-sm-7">
                      <select class="form-control input-sm" name="lunas" id="lunas" onchange="getData(0)">
                        <option value=""></option>
                        <option value="Y">Paket</option>
                        <option value="N">Produk Biasa</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-5 ">Supplier :</label>
                    <div class="col-sm-7">
                      <input onKeydown="Javascript: if (event.keyCode==13) getData(0);" type="text" placeholder="kode/nama" class="form-control input-sm" name="kode" id="kode"> 
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-5" style="padding: 0">
                      <select class="form-control input-sm" name="kode_field" id="kode_field">
                        <option value="p.MrANo">Kode Merk</option>
                        <option value="m.MrNm">Merk</option>
                        <option value="j.JnsANo">Kode Jenis</option>
                        <option value="j.JnsNm">Jenis</option>
                        <option value="k.KtgANo">Kode Kategori</option>
                        <option value="k.KtgNm">Kategori</option>
                      </select>
                    </label>
                    <div class="col-sm-7">
                      <input onKeydown="Javascript: if (event.keyCode==13) getData(0);" type="text" placeholder="" class="form-control input-sm" name="input2" id="input2"> 
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="box-body" id="tbl_data" style="padding-top: 0; margin-bottom: 0" >
              <div class="table-responsive">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Fml</th>
                      <th>Kode Produk</th>
                      <th>Nama Produk</th>
                      <th>Merk</th>
                      <th>Jenis</th>
                      <th>Supplier</th>
                      <th>Satuan</th>
                      <th>KW</th>
                      <th>Isi</th>
                      <th>Ukuran</th>	
                      <th>.</th> 
                      <th>Pajangan</th> 
                      <th>Jasa</th>  
                      <th>Lock</th> 
                      <th>Kode Alternatif</th>
                    </tr>
                  </thead>
                  <tbody>

                  </tbody>
                </table>
              </div>
            </div>
            <?php echo $this->ajax_pagination->create_script() ?>
          </div>
        </div>
        <!-- end tabs -->
        <div class="tab-pane" id="tdetail">

        </div>
      </section>
    </div>

    <div class="modal" id="modalcopy" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel"><i class="fa fa-copy"></i> Konfirmasi Copy Produk</h4>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>No Produk</label>
              <input readonly type="text" id="PdANo" class="form-control">
            </div>
            <div class="form-group">
              <textarea readonly id="PdNm" class="form-control"></textarea> 
            </div>
            <div class="form-group">
              <button onclick="proses_copy()" type="button" class="btn btn-success"><i class="fa fa-check"></i> Proses</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div id="img_box"></div>
    <script src="<?php echo site_url("assets/dist/js/img_box.js") ?>"></script>
    <script type="text/javascript">
      var site = "<?php echo site_url();?>";
      load_imgbox()
      $(document).ready(function() {
        <?php if ($act=="create" && $id_sct!=null) : ?>
          baru('<?php echo $id_sct ?>');
          <?php else : ?>
            show_detail("",false);
          <?php endif ?>
          <?php if ($this->input->get('q')!="") : ?>
          getData(0);
          <?php endif ?>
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

      function info_promo(){
        PdANo = $('#PdANo').val();
        hanya_aktif = $('#hanya_aktif').is(":checked")?"Y":"N";
        $.ajax({
          url: site+"produk/daftar_promo",
          type: "post",
          data: {'PdANo':PdANo,'hanya_aktif':hanya_aktif},
          beforeSend: function(){
            $("#btn_refreshpromo").attr("disabled",true);
            $("#btn_refreshpromo").html("<i class='fa fa-refresh fa-spin'></i> Loading Informasi Promo</a>");
          },
          success: function(data) {
           $("#tbl_daftar_promo").html(data);
           $("#btn_refreshpromo").removeAttr("disabled");
           $("#btn_refreshpromo").html("<i class='fa fa-refresh'></i> Informasi Promo</a>");
         },
         error: function(jqXHR, exception)
         {
          $("#btn_refreshpromo").removeAttr("disabled");
          $("#btn_refreshpromo").html("<i class='fa fa-refresh'></i> Informasi Promo</a>");
        }
      });
      }

      function daftar_po(){
        PdANo = $('#PdANo').val();
        $.ajax({
          url: site+"produk/daftar_po",
          type: "post",
          data: {'PdANo':PdANo}
        })
        .done(function (data){
          $("#tbl_daftarpo tbody").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        });
      }

      function daftar_bl(){
        PdANo = $('#PdANo').val();
        $.ajax({
          url: site+"produk/daftar_bl",
          type: "post",
          data: {'PdANo':PdANo}
        })
        .done(function (data){
          $("#tbl_daftarbl tbody").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        });
      }

      function daftar_fml(){
        PdANo = $('#PdANo').val();
        $.ajax({
          url: site+"produk/daftar_fml",
          type: "post",
          data: {'PdANo':PdANo}
        })
        .done(function (data){
          $("#tbl_daftarfml tbody").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        });
      }

      function lock(){
        if (<?php echo cek_akses('mp-3')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{

          PdANo = $("#tdetail input#PdANo").val();
          if (PdANo.trim()==""){
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            $('#modalLock #lo_pd').text(PdANo);
            $('#modalLock #btnlock').val(PdANo);
            $('#modalLock #btnunlock').val(PdANo);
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
       $('#modalLock').modal('hide');
        swal({
          title : "Alasan",
          text : "Tulis alasan mengunci(lock)",
          content : "input"
        }).then((value) => {
          if(value !=null){
            if(value !=""){
              $.ajax({
              url: site+"produk/lock",
              type: "post",
              data: {'PdANo':PdANo, 'AlsnPdLock' : value}
              })
              .done(function (data){
                $('#modalLock').modal('hide');
                if (data.trim()=="lock") {
                  showMsg('Informasi','Data Produk <strong>'+PdANo+'</strong> berhasil dilock');
                  show_detail(PdANo);
                  $('#btn_lock').html('<i class="fa fa-lock "></i>');
                } if (data.trim()=="unlock") {
                  showMsg('Informasi','Data Produk <strong>'+PdANo+'</strong> berhasil diunlock');
                  show_detail(PdANo);
                  $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
                } else if(data.trim()=="notfound"){
                  showMsg("Peringatan","Data tidak ditemukan");
                  show_detail(PdANo);
                } 
              })
              .fail(function (jqXHR, textStatus, errorThrown){
                console.error("The following error occurred: "+textStatus, errorThrown);
                console.log(jqXHR.responseText);
              });
            }else{
              showMgs('Peringatan','Alasan harus diisi');
            }
          }else{
            showMsg('Peringatan','Alasan harus diisi');
          }
        })
      }

      function do_unlock(PdANo){
        $.ajax({
              url: site+"produk/lock",
              type: "post",
              data: {'PdANo':PdANo, 'AlsnPdLock' : ""}
            })
            .done(function (data){
              $('#modalLock').modal('hide');
              if (data.trim()=="lock") {
                showMsg('Informasi','Data Produk <strong>'+PdANo+'</strong> berhasil dilock');
                show_detail(PdANo);
                $('#btn_lock').html('<i class="fa fa-lock "></i>');
              } if (data.trim()=="unlock") {
                showMsg('Informasi','Data Produk <strong>'+PdANo+'</strong> berhasil diunlock');
                show_detail(PdANo);
                $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
              } else if(data.trim()=="notfound"){
                showMsg("Peringatan","Data tidak ditemukan");
                show_detail(PdANo);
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

      function show_detail(PdANo = "", tab = true) {
        if (tab) {
          ganti_tab("tdetail");
        $("#btn_edit").attr("disabled", false);
          
        }
        $("#btn_new").attr("disabled", false);
        $("#btn_edit_ktg").attr("disabled", false);
        $("#btn_cetak").attr("disabled", false);
        $("#btn_simpan").attr("disabled", true);
        $("#btn_close").attr("disabled", true);

        $.ajax({
          url: site+"produk/read",
          type: "post",
          data: {'PdANo':PdANo}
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
        if (<?php echo cek_akses('mp-1')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{

          ganti_tab('tdetail');
          $("#btn_new").attr("disabled", true);
          $("#btn_edit").attr("disabled", true);
          $("#btn_edit_ktg").attr("disabled", true);
          $("#btn_cetak").attr("disabled", true);
          $("#btn_close").attr("disabled", false);
          $("#btn_simpan").attr("disabled", false);
          if (id!="") {id = "/"+id}

            $.ajax({
              url: site+"produk/create"+id,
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
        if (<?php echo cek_akses('mp-2')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{

          PdANo = $("#tdetail input#PdANo").val();
          if (PdANo.trim()=="") {
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            ganti_tab('tdetail');
            $("#btn_new").attr("disabled", true);
            $("#btn_edit").attr("disabled", true);
            $("#btn_edit_ktg").attr("disabled", true);
            $("#btn_cetak").attr("disabled", true);
            $("#btn_simpan").attr("disabled", false);
            $("#btn_close").attr("disabled", false);
            $.ajax({
              url: site+"produk/update",
              type: "post",
              data: {'PdANo':PdANo}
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

      function edit_kategori() {
        if (<?php echo cek_akses('mp-2')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{
          ganti_tab('tdetail');
          $("#btn_new").attr("disabled", true);
          $("#btn_edit").attr("disabled", true);
          $("#btn_edit_ktg").attr("disabled", true);
          $("#btn_cetak").attr("disabled", true);
          $("#btn_simpan").attr("disabled", false);
          $("#btn_close").attr("disabled", false);
          $.ajax({
            url: site+"produk/update_ktg",
            type: "post"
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

      function batal() {
        show_detail();
      }

      function simpan() {
        if($("#PdNm").val()==""){
          showMsg('Peringatan','Produk Masih Kosong');
        }else if ($("#MrNm").val()=="") {
          showMsg('Peringatan','Merk Masih Kosong');
        }else if ($("#JnsANo").val()=="" || $("#jenis").val()=="") {
          showMsg('Peringatan','Jenis Masih Kosong');
        }else if ($("#KtgANo").val()=="" || $("#kat").val()=="") {
          showMsg('Peringatan','Merk Masih Kosong');
        }else if ($("#SpANo").val()=="" || $("#SpNm").val()=="") {
          showMsg('Peringatan','Supplier Masih Kosong');
        }else if ($("#PdSat").val()=="") {
          showMsg('Peringatan','Satuan Masih Kosong');
        }else{
          form = $('#tdetail form');
          inp = $(form).find('input,textarea,select');
          var post = {};
          for (var i = 0; i < inp.length; i++) {
            if ($(inp[i]).attr("type")=="checkbox") {
              post[$(inp[i]).attr('name')] = ($(inp[i]).is(":checked") ? $(inp[i]).val() : "N");
            } else {
              post[$(inp[i]).attr('name')] = $(inp[i]).val();
            }
          }
          action = $("#action").val();
          $.ajax({
            url: site+"produk/"+action,
            type: "post",
            data : post
          })
          .done(function (data){
            dt = data.split("|");
            if (dt[0].trim()=="simpan") {
              showMsg('Informasi','Produk  <strong>'+dt[1]+'</strong> berhasil disimpan');
              show_detail(dt[1]);
            } else if(dt[0].trim()=='edit') {
              showMsg('Informasi','Produk  <strong>'+dt[1]+'</strong> berhasil diubah');
              show_detail(dt[1]);
            } else if(dt[0].trim()=='kodesama') {
              showMsg('Informasi','Produk  <strong>'+dt[1]+'</strong> Sudah Ada Di Database');
            } else if(dt[0].trim()=='updatektg') {
              showMsg('Informasi','Produk yang dipih berhasil diubah New Post nya');
              show_detail(dt[1]);
            } else {
              showMsg("Peringatan",data);
            }
            history.pushState(null, null, '<?php echo base_url() ?>produk');
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+textStatus, errorThrosavewn);
            console.log(jqXHR.responseText);
          });
        }
      }
// set harga
function sethrg_baru(){
  if (<?php echo cek_akses('sethrg')?"1":"0"; ?>==0) {
    showMsg("Peringatan","Anda Tidak Punya Akses");
  }else{
    $("#btn_baru_hrg").attr("disabled", true);
    $("#btn_simpan_hrg").attr("disabled", false);
    $("#btn_close_hrg").attr("disabled", false);
    $('#tab2 input[type=number],#tab2 input[type=text]').attr("readonly",false);
  }
}

function sethrg_close(){
  $('#tab2 input[type=number],#tab2 input[type=text]').attr("readonly",true);
  $("#btn_baru_hrg").attr("disabled", false);
  $("#btn_simpan_hrg").attr("disabled", true);
  $("#btn_close_hrg").attr("disabled", true);
}

function simpan_harga() {
  if ($("#btn").val()=="simpan") {
    sethrg_close();
  }else{
    PdANo = $("#PdANo").val();
    hrg  = $("#pricelist").val();
    hjk1 = $("#hjk_dis1").val();
    hjk2 = $("#hjk_dis2").val();
    hjk3 = $("#hjk_dis3").val();
    hjk  = $("#hjk").val();

    dis1 = $("#hjkmin_d1").val();
    dis2 = $("#hjkmin_d2").val();
    dis3 = $("#hjkmin_d3").val();
    hjk_min = $("#hjk_min").val();
    // hpp
    hpp1 = $("#hpp1").val();
    hpp2 = $("#hpp2").val();
    hpp3 = $("#hpp3").val();
    hpp  = $("#hpp").val();
    // hjk distribusi
    hd1 = $("#hd1").val();
    hd2 = $("#hd2").val();
    hd3 = $("#hd3").val();
    hd  = $("#hd").val();
    // hjk distribusi min
    hdmin1 = $("#hdmin1").val();
    hdmin2 = $("#hdmin2").val();
    hdmin3 = $("#hdmin3").val();
    hdmin  = $("#hdmin").val();
    $.ajax({
      url : site+"produk/simpan_harga",
      type:"post",
      data: {
        'PdANo':PdANo,'hrg':hrg,'hjk1':hjk1, 'hjk2':hjk2,'hjk3':hjk3, 'hjk':hjk,
        'dis1':dis1,'dis2':dis2,'dis3':dis3,'hjk_min':hjk_min,
        'hpp1':hpp1,'hpp2':hpp2,'hpp3':hpp3,'hpp':hpp,
        'hd1':hd1,'hd2':hd2,'hd3':hd3,'hd':hd,
        'hdmin1':hdmin1,'hdmin2':hdmin2,'hdmin3':hdmin3,'hdmin':hdmin,
      }                     
    })
    .done(function (data){
      if (data.trim()=="ok") {
        showMsg('Informasi','Setting Harga Berhasil');
        sethrg_close();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR.responseText, errorThrown);
    });      
  }
}

function hitung_diskon(){
 hitung_diskonHJK();
 hitung_diskonHJKmin();
 hitung_diskonHJD();
 hitung_diskonHJDmin();
 hitung_diskonHPP();
}
// hitung diskon
function hitung_diskonHJK() {
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    hjk1 = $("#hjk_dis1").val();
    hjk2 = $("#hjk_dis2").val();
    hjk3 = $("#hjk_dis3").val();
    hhjk1 = hrg - (hjk1*hrg/100);
    hhjk2 = hhjk1 - (hjk2*hhjk1/100);
    hhjk3 = hhjk2 - (hjk3*hhjk2/100);
    hjk = hhjk3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hhjk3;
    }else{
      tot = hhjk3.toFixed(2);
    }
    $("#hjk").val(rp(tot));
    $("#hjk_lama").val(rp(tot));
  }, 10)
}
function hitung_diskonHJKmin() {
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    dis1 = $("#hjkmin_d1").val();
    dis2 = $("#hjkmin_d2").val();
    dis3 = $("#hjkmin_d3").val();
    hdis1 = hrg - (dis1*hrg/100);
    hdis2 = hdis1 - (dis2*hdis1/100);
    hhjk3 = hdis2 - (dis3*hdis2/100);
    hjk = hhjk3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hhjk3;
    }else{
      tot =hhjk3.toFixed(2);
    }
    $("#hjk_min").val(rp(tot));
    $("#hjk_min_lama").val(rp(tot));
  }, 10)
}
function hitung_diskonHJD() {
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    // hjk distribusi
    hd1 = $("#hd1").val();
    hd2 = $("#hd2").val();
    hd3 = $("#hd3").val();
    hd1 = hrg - (hd1*hrg/100);
    hd2 = hd1 - (hd2*hd1/100);
    hdd3 = hd2 - (hd3*hd2/100);
    hjk = hdd3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hdd3;
    }else{
      tot =hdd3.toFixed(2);
    }
    $("#hd").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
    $("#hd_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
  }, 10)
}
function hitung_diskonHJDmin() {
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    // hjk distribusi min
    hdmin1 = $("#hdmin1").val();
    hdmin2 = $("#hdmin2").val();
    hdmin3 = $("#hdmin3").val();
    hdmin1 = hrg - (hdmin1*hrg/100);
    hdmin2 = hdmin1 - (hdmin2*hdmin1/100);
    hdmin3 = hdmin2 - (hdmin3*hdmin2/100);
    hjk = hdmin3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hdmin3;
    }else{
      tot =hdmin3.toFixed(2);
    }
    $("#hdmin").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
    $("#hdmin_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
  }, 10)
}
function hitung_diskonHPP() {
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    hpp1 = $("#hpp1").val();
    hpp2 = $("#hpp2").val();
    hpp3 = $("#hpp3").val();
    hpp1 = hrg - (hpp1*hrg/100);
    hpp2 = hpp1 - (hpp2*hpp1/100);
    hpp3 = hpp2 - (hpp3*hpp2/100);
    hjk = hpp3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hpp3;
    }else{
      tot =hpp3.toFixed(2);
    }
    $("#hpp").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
    $("#hpp_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
  }, 10)
}
function hitung_diskon_prsnHJK(){
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    hpp = parseFloat($("#hjk").val().replace(/[^0-9-.]/g,''));
    var sis = parseFloat($("#hjk_lama").val().replace(/[^0-9-.]/g,''))-hpp;
    if(Math.abs(sis)>100) {
      $("#hjk_dis1").val(rp(((hrg-hpp)/hrg)*100));
      $("#hjk_dis2").val("0");
      $("#hjk_dis3").val("0");
    }
  }, 10)
}
function hitung_diskon_prsnHJKmin(){
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    hpp = parseFloat($("#hjk_min").val().replace(/[^0-9-.]/g,''));
    var sis = parseFloat($("#hjk_min_lama").val().replace(/[^0-9-.]/g,''))-hpp;
    if(Math.abs(sis)>100) {
      $("#hjkmin_d1").val(rp(((hrg-hpp)/hrg)*100));
      $("#hjkmin_d2").val("0");
      $("#hjkmin_d3").val("0");
    }
  }, 10)
}
function hitung_diskon_prsnHJD(){
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    hpp = parseFloat($("#hd").val().replace(/[^0-9-.]/g,''));
    var sis = parseFloat($("#hd_lama").val().replace(/[^0-9-.]/g,''))-hpp;
    if(Math.abs(sis)>100) {
      $("#hd1").val(rp(((hrg-hpp)/hrg)*100));
      $("#hd2").val("0");
      $("#hd3").val("0");
    }
  }, 10)
}
function hitung_diskon_prsnHJDmin(){
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    hpp = parseFloat($("#hdmin").val().replace(/[^0-9-.]/g,''));
    var sis = parseFloat($("#hdmin_lama").val().replace(/[^0-9-.]/g,''))-hpp;
    if(Math.abs(sis)>100) {
      $("#hdmin1").val(rp(((hrg-hpp)/hrg)*100));
      $("#hdmin2").val("0");
      $("#hdmin3").val("0");
    }
  }, 10)
}
function hitung_diskon_prsnHPP(){
  setTimeout(function() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    hpp = parseFloat($("#hpp").val().replace(/[^0-9-.]/g,''));
    var sis = parseFloat($("#hpp_lama").val().replace(/[^0-9-.]/g,''))-hpp;
    if(Math.abs(sis)>100) {
      $("#hpp1").val(rp(((hrg-hpp)/hrg)*100));
      $("#hpp2").val("0");
      $("#hpp3").val("0");
    }
  }, 10)
}
function copy_hjk(){
  $('#hjk_min').val($('#hjk').val());
  $('#hd').val($('#hjk').val());
  $('#hdmin').val($('#hjk').val());
  $('#hjkmin_d1').val($('#hjk_dis1').val());
  $('#hjkmin_d2').val($('#hjk_dis2').val());
  $('#hjkmin_d3').val($('#hjk_dis3').val());
  $('#hd1').val($('#hjk_dis1').val());
  $('#hd2').val($('#hjk_dis2').val());
  $('#hd3').val($('#hjk_dis3').val());
  $('#hdmin1').val($('#hjk_dis1').val());
  $('#hdmin2').val($('#hjk_dis2').val());
  $('#hdmin3').val($('#hjk_dis3').val());
  hitung_diskon();
}
function copy_hjmin(){
  $('#hjk').val($('#hjk_min').val());
  $('#hd').val($('#hjk_min').val());
  $('#hdmin').val($('#hjk_min').val());
  $('#hjk_dis1').val($('#hjkmin_d1').val());
  $('#hjk_dis2').val($('#hjkmin_d2').val());
  $('#hjk_dis3').val($('#hjkmin_d3').val());
  $('#hd1').val($('#hjkmin_d1').val());
  $('#hd2').val($('#hjkmin_d2').val());
  $('#hd3').val($('#hjkmin_d3').val());
  $('#hdmin1').val($('#hjkmin_d1').val());
  $('#hdmin2').val($('#hjkmin_d2').val());
  $('#hdmin3').val($('#hjkmin_d3').val());
  hitung_diskon();
}
function copy_hd(){
  $('#hjk').val($('#hd').val());
  $('#hjk_min').val($('#hd').val());
  $('#hdmin').val($('#hd').val());
  $('#hjkmin_d1').val($('#hd1').val());
  $('#hjkmin_d2').val($('#hd2').val());
  $('#hjkmin_d3').val($('#hd3').val());
  $('#hjk_dis1').val($('#hd1').val());
  $('#hjk_dis2').val($('#hd2').val());
  $('#hjk_dis3').val($('#hd3').val());
  $('#hdmin1').val($('#hd1').val());
  $('#hdmin2').val($('#hd2').val());
  $('#hdmin3').val($('#hd3').val());
  hitung_diskon();
}
function copy_hdmin(){
  $('#hjk').val($('#hdmin').val());
  $('#hd').val($('#hdmin').val());
  $('#hjk_min').val($('#hdmin').val());
  $('#hjkmin_d1').val($('#hdmin1').val());
  $('#hjkmin_d2').val($('#hdmin2').val());
  $('#hjkmin_d3').val($('#hdmin3').val());
  $('#hd1').val($('#hdmin1').val());
  $('#hd2').val($('#hdmin2').val());
  $('#hd3').val($('#hdmin3').val());
  $('#hjk_dis1').val($('#hdmin1').val());
  $('#hjk_dis2').val($('#hdmin2').val());
  $('#hjk_dis3').val($('#hdmin3').val());
  hitung_diskon();
}
function pilih(tr) {
  td = $(tr).find('td');
  $('#SpANo').val($(td[2]).text()); 
  $("#suplier").val($(td[3]).text());  
  var kons = $(td[14]).text();
  if (kons=="Y") {
    $('#PdKonsy').prop('checked',true);
  }else{
    $('#PdKonsy').removeAttr('checked');
  }
}

function copy() {
  if (<?php echo cek_akses('mp-1')?"1":"0"; ?>==0) {
    showMsg("Peringatan","Anda Tidak Punya Akses");
  }else{
    PdANo = $("#tdetail input#PdANo").val()
    PdNm = $('#tdetail input#PdNm').val()
    console.log(PdANo)
    if (PdANo.trim()==""){
      showMsg("Peringatan", "Silahkan pilih data dahulu");
    } else {
      $('#modalcopy #PdANo').val(PdANo.trim())
      $('#modalcopy #PdNm').val(PdNm.trim())
      $('#modalcopy').modal("show")
    }
  }
}

function proses_copy() {
  if (<?php echo cek_akses('mp-1')?"1":"0"; ?>==0) {
    showMsg("Peringatan","Anda Tidak Punya Akses");
  }else{
    DcANo = $("#modalcopy #PdANo").val()
    $.ajax({
      url: site+"produk/copy_produk",
      type: "post",
      data :{'PdANo':PdANo},
    }).done(function(data) {
      ex = data.split("|")
      if(ex[0].trim()=="simpan") {
        show_detail(ex[1].trim(), false);
        showMsg("Informasi", "Copy Produk "+ex[1]+" Berhasil")
      } else if(ex[0].trim()=="failed") {
        showMsg("Peringatan", "Copy Produk "+ex[1]+" Gagal")
      } else {
        showMsg("Peringatan", data)
      }
      $('#modalcopy').modal("hide")
    }).fail(function (jqXHR, textStatus, errorThrown) {
      console.error("The following error occurred: "+textStatus, errorThrown)
      console.log(jqXHR.responseText)
    })
  }
}
</script>