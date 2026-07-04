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
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Data Merk
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="merek">Data Merk</a></li>
    </ol>
  </section>
  <section class="content" style="padding-top: 0; margin-top: -30px;">
    <div class="action-container">
      <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >
        <i class="fa fa-file "></i>
      </button>
      <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">
        <i class="fa fa-pencil-square-o "></i>
      </button> 
      <div class="action-devider"></div>
      <div class="action-devider"></div>
      <button type="button" id="btn_lock" class="btn btn-info btn-block" title="Lock / Unlock" onclick="lock()"><i class="fa fa-lock "></i></button>
      <div class="action-devider"></div>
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
        <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail Merk</a></li>
        <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar Merk</a></li>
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
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="MrANo"> Kode Merk</option>
                      <option value="MrNm">Merk</option>
                      <option value="MrLock">Merk Lock</option>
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
                      <input onKeydown="Javascript: if (event.keyCode==13) getData(0);" type="text" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-offset-6">
                <div class="form-group">
                  <div class="col-sm-3">
                    <label class="pull-right">Lock</label>
                  </div>
                  <div class="col-sm-9">
                    <select class="form-control input-sm" name="select1" onclick="getData(0)">
                      <option></option>
                      <option value="Y">Lock</option>
                      <option value="N">Tidak Lock</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 10 Data</label>
              </div>
            </div>

            <?php echo $pagination; ?>
            <div class="box-body" id="tbl_data">
              <div class="table-responsive" >
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Kode Merk</th>
                      <th>Merk</th>
                      <th>Merk Lock</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <!-- edn tab daftar -->
        <div class="tab-pane" id="tdetail">

        </div>
      </div>
    </div>
  </section>
</div>
<script type="text/javascript">
  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
    <?php if ($act=="create" && $id_sct!=null) : ?>
      baru('<?php echo $id_sct ?>');
      <?php else : ?>
        show_detail("",false);
      <?php endif ?>

      <?php if ($q!=""): ?>
        getData(0);
      <?php endif ?>
    });


  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  function show_detail(MrANo = "", tab = true) {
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
      url: site+"merek/read",
      type: "post",
      data: {'MrANo':MrANo}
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
    if (<?php echo cek_akses('mm-1')?"1":"0"; ?>==0) {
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
          url: site+"merek/create"+id,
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
    if (<?php echo cek_akses('mm-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      MrANo = $("#tdetail input#MrANo").val();
      if (MrANo.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        ganti_tab('tetail');
        $("#btn_new").attr("disabled", true);
        $("#btn_edit").attr("disabled", true);
        $("#btn_hapus").attr("disabled", true);
        $("#btn_cetak").attr("disabled", true);
        $("#btn_simpan").attr("disabled", false);
        $("#btn_close").attr("disabled", false);
        $.ajax({
          url: site+"merek/update",
          type: "post",
          data: {'MrANo':MrANo}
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
    if (<?php echo cek_akses('mm-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      MrANo = $("#tdetail input#MrANo").val();
      if (MrANo.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalHapus #hps_id').text(MrANo);
        $('#modalHapus #btnhapus').val(MrANo);
        $('#modalHapus').modal('show');
      }
    }
  }
  function hapus_Merk(MrANo) {

    $.ajax({
      url: site+"merek/delete",
      type: "post",
      data: {'MrANo':MrANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');

      if (data.trim()=="OK") {
        showMsg('Informasi','Merk <strong>'+MrANo+'</strong> berhasil dihapus');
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

  function simpan() {
    if($("#MrNm").val()==""){
      showMsg('Peringatan','Merk Masih Kosong');
    }else{
      form = $('#tdetail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"merek/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
        dt = data.split('|');
        if (dt[0].trim()=="simpan") {
          showMsg('Informasi','Merk  <strong>'+dt[1]+'</strong> berhasil disimpan');
          show_detail(dt[1]);
        } else if(dt[0].trim()=='edit') {
          showMsg('Informasi','Merk  <strong>'+dt[1]+'</strong> berhasil diubah');
          show_detail(dt[1]);
        } else {
          showMsg("Peringatan",data);
        }
        history.pushState(null, null, '<?php echo base_url() ?>merek');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function lock(){
    if (<?php echo cek_akses('mm-3')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      MrANo = $("#tdetail input#MrANo").val();
      if (MrANo.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalLock #lo_po').text(MrANo);
        $('#modalLock #btnlock').val(MrANo);
        $('#modalLock #btnunlock').val(MrANo);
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

  function do_lock(MrANo) {
    $.ajax({
      url: site+"merek/lock",
      type: "post",
      data: {'MrANo':MrANo}
    })
    .done(function (data){
      $('#modalLock').modal('hide');
      if (data.trim()=="lock") {
        showMsg('Informasi','Data Merk <strong>'+MrANo+'</strong> berhasil dilock');
        show_detail(MrANo);
        $('#btn_lock').html('<i class="fa fa-lock "></i>');
      } if (data.trim()=="unlock") {
        showMsg('Informasi','Data Merk <strong>'+MrANo+'</strong> berhasil diunlock');
        show_detail(MrANo);
        $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
      } else if(data.trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail(MrANo);
      } 
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

</script>