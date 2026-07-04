<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1> Sales </h1>
    <ol class="breadcrumb">
      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php  echo base_url() ?>Sales">Data Sales</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle "></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <div class="action-devider"></div>
      <button type="button" id="btn_lock" class="btn btn-info btn-block" title="Lock / Unlock" onclick="lock()"><i class="fa fa-lock "></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Sales</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Sales</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
            <div class="box-header form-horizontal" style="padding-bottom: 0;">
              <div class="col-sm-6">
                <div class="form-group">
                  <div class="col-sm-10">
                    <label class="checkbox-inline"><input type="checkbox" name="ckdesc" checked> Descending</label>
                    <label class="checkbox-inline"><input type="checkbox" name="cklimit" checked> Maks. 20 data</label>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 pull-right">
                <div class="form-group">
                  <div class="col-sm-6"> 
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value=saano>ID Sales</option>
                      <option value=sanm>Sales</option>
                      <option value=sanik>NIK</option>
                      <option value=saalmt>Alamat</option>
                      <option value=salock>Lock</option>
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
                      <input type="text" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
            <?php echo $this->ajax_pagination->create_script() ?>
            <div class="box-body" id="tbl_data">
              <div class="table-responsive" >
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>ID Sales</th>
                      <th>Nama Sales</th>
                      <th>NIK</th>
                      <th>Alamat</th>
                      <th>Lock</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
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
            <p>Yakin mengunci(lock) / buka kunci (unlock) Data? <strong><span id="lo_po"></span></strong>?</p>
            <p class="text-right">
              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
              <button type="button" name="lock" id="btnlock" value="" onclick="do_lock($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
              <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="do_lock($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>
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
            <p>Yakin hapus Data dengan nomor <strong><span id="hps_do"></span></strong>?</p>
            <p class="text-right">
              <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
              <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="hapus_ya($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
            </p>
          </div>
        </div>
      </div>
    </div>

    <script type="text/javascript">
      var site = "<?php echo site_url();?>";

      $(document).ready(function() {
        <?php if ($act=="create" && $id_sct!=null) : ?>
          baru('<?php echo $id_sct; ?>');
          <?php elseif ($act=="read" && $id_sct!=null) : ?>
            show_detail("<?php echo $id_sct; ?>",true);
            <?php else : ?>
              show_detail("",false);
            <?php endif ?>

            <?php if ($q!=""): ?>
              getData(0);
            <?php endif ?>
          });function valid(paren) {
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

      function show_detail(SaANo = "", tab = true) {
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
          url: site+"sales/read",
          type: "post",
          data: {'SaANo':SaANo}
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
        if (<?php echo cek_akses('sl-1')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{

          ganti_tab('detail');
          $('#btn_baru').attr("disabled",true);
          $('#btn_edit').attr("disabled",true);
          $('#btn_hapus').attr("disabled",true);
          $('#btn_bk').attr("disabled",true);
          $('#btn_cetak').attr("disabled",true);
          $('#btn_simpan').removeAttr("disabled");
          $('#btn_batal').removeAttr("disabled");
          if (id!="") {id = "/"+id}
            $.ajax({
              url: site+"sales/create"+id,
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
        if (<?php echo cek_akses('sl-2')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{

          SaANo = $("#detail input#SaANo").val();
          if (SaANo.trim()=="") {
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            ganti_tab('detail');
            $('#btn_baru').attr("disabled",true);
            $('#btn_edit').attr("disabled",true);
            $('#btn_hapus').attr("disabled",true);
            $('#btn_bk').attr("disabled",true);
            $('#btn_cetak').attr("disabled",true);
            $('#btn_simpan').removeAttr("disabled");
            $('#btn_batal').removeAttr("disabled");
            $.ajax({
              url: site+"sales/update",
              type: "post",
              data: {'SaANo':SaANo}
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
        if (<?php echo cek_akses('sl-4')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{

          SaANo = $("#detail input#SaANo").val();
          if (SaANo.trim()==""){
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            $('#modalHapus #hps_do').text(SaANo);
            $('#modalHapus #btnhapus').val(SaANo);
            $('#modalHapus').modal('show');
          }
        }
      }

      function hapus_ya(SaANo) {
        $.ajax({
          url: site+"sales/delete",
          type: "post",
          data: {'SaANo':SaANo}
        })
        .done(function (data){
          $('#modalHapus').modal('hide');
          if (data.trim()=="OK") {
            showMsg('Informasi','Data Sales <strong>'+SaANo+'</strong> berhasil dihapus');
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

      function batal() {
        show_detail();
      }

      function simpan() {
        if(valid('#detail')){
          form = $('#detail form');
          inp = $(form).find('input,textarea,select');
          var post = {};
          for (var i = 0; i < inp.length; i++) {
            post[$(inp[i]).attr('name')] = $(inp[i]).val();
          }
          $.ajax({
            url: site+"sales/create_action",
            type: "post",
            data : post
          })
          .done(function (data){
            console.log(data);
            if (data.trim()=="simpan") {
              showMsg('Informasi','Data Sales <strong>'+post.SaANo+'</strong> berhasil disimpan');
              show_detail(post.SaANo);
            } else if(data.trim()=='edit') {
              showMsg('Informasi','Data Sales <strong>'+post.SaANo+'</strong> berhasil diubah');
              show_detail(post.SaANo);
            } else {
              showMsg("Peringatan",data);
            }
            history.pushState(null, null, '<?php echo base_url() ?>sales');
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }
      }
      function lock(){
        if (<?php echo cek_akses('sl-3')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{

          SaANo = $("#detail input#SaANo").val();
          if (SaANo.trim()==""){
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            $('#modalLock #lo_po').text(SaANo);
            $('#modalLock #btnlock').val(SaANo);
            $('#modalLock #btnunlock').val(SaANo);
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

      function do_lock(SaANo) {
        $.ajax({
          url: site+"sales/lock",
          type: "post",
          data: {'SaANo':SaANo}
        })
        .done(function (data){
          $('#modalLock').modal('hide');
          if (data.trim()=="lock") {
            showMsg('Informasi','Data Jenis <strong>'+SaANo+'</strong> berhasil dilock');
            show_detail(SaANo);
            $('#btn_lock').html('<i class="fa fa-lock "></i>');
          } if (data.trim()=="unlock") {
            showMsg('Informasi','Data Jenis <strong>'+SaANo+'</strong> berhasil diunlock');
            show_detail(SaANo);
            $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
          } else if(data.trim()=="notfound"){
            showMsg("Peringatan","Data tidak ditemukan");
            show_detail(SaANo);
          } 
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    </script>