<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus SJ (Surat Jalan)</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus Surat Jalan dengan nomor <strong><span id="hps_id"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button id="btnhapus" value="" onclick="hapus_surat_jalan($(this).val())" class="btn btn-danger">
            <i class="fa fa-trash-o"></i> Hapus</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade bs-example-modal-sm" id="modalxl" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-plus-circle-excel-o"></i> Export Excel</h4>
        </div>
        <div class="modal-body">
          <form action="<?= site_url('surat_jalan/export_xl') ?>" method="POST">
            <div class="form-group">
              <label>Tanggal :</label>
              <div class="input-group">
                <input type="text" name="tgl1" class="form-control input-sm date date2" value="<?= date('d/m/Y') ?>">
                <span class="input-group-addon">s.d.</span>
                <input type="text" name="tgl2" class="form-control input-sm date date2" value="<?= date('d/m/Y') ?>">
              </div>
            </div>
            <p class="text-right">
              <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-danger"><i class="fa fa-plus-circle-excel-o fa-fw"></i> Export</button>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade bs-example-modal-sm" id="modalHapusdetail" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Data</h4>
        </div>
        <div class="modal-body">
          <p>Yakin hapus data <strong><span id="hps_pd"></span></strong> dalam Surat Jalan ini?</p>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="button" id="btnhapus" value="" onclick="hapus_pd_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- end modal -->
  <div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
      <h1> Daftar Surat Jalan</h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo base_url('surat_jalan'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a>Surat Jalan</a></li>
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
        <button disabled id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger">
          <i class="fa fa-trash-o "></i>
        </button> 
        <div class="action-devider"></div>
        <button disabled id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default">
          <i class="fa fa-print "></i>
        </button>
        <div class="action-devider"></div>
        <button id="btn_simpan" onclick="simpan()" disabled class="btn btn-block btn-success" title="Simpan Transaksi">
          <i class="fa fa-check "></i>
        </button>
        <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
          <i class="fa fa-close "></i>
        </button>
      </div>

      <div class="nav-tabs-custom isi-container" id="sj_tab">
        <ul class="nav nav-tabs">
          <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail SJ</a></li>
          <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar SJ</a></li>
        </ul>
        <div class="tab-content" style="padding:0">
          <!-- /.tab-pane -->
          <div class="tab-pane active" id="tdaftar">
            <div class="box box-primary">
              <div class="box-header form-horizontal">

                <div class="col-sm-offset-6 col-sm-6">
                  <div class="form-group">
                    <div class="col-sm-offset-3 col-sm-3">
                      <select class="form-control input-sm" name="kolom" id="kolom">
                        <option value="t.SJANo"> No. Surat Jalan</option>
                        <option value="t.SJTgl">Tanggal</option>
                        <option value="t.SJMobil">Mobil</option>
                        <option value="t.SJSopir">Sopir</option>
                        <option value="t.SJKpd">Tujuan</option>
                        <option value="t.SJAlmt">Alamat</option>
                        <option value="t.SJKet">Keterangan</option>
                      </select>
                    </div>
                    <div class="col-sm-6">
                     <?php 
                     $q = isset($_GET['q'])?$_GET['q']:"";
                     ?>
                     <div class="input-group input-group-sm " >
                      <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q; ?>"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3 text-right">
                    <select class="form-control input-sm" id="kode_field">
                      <option value="">Produk</option>
                      <option value="">Nama Produk</option>
                      <option value="">Kode Merk</option>
                      <option value="">Merk</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <input class="form-control input-sm" type="text" name="sales" id="sales" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3 text-right">
                    <select name="f" id="f" class="form-control input-sm">
                      <option value="DO">Referensi</option>
                      <option value="DO">DO</option>
                      <option value="POS">POS</option>
                      <option value="PO">PO</option>
                      <option value="PS">PO ref SO</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <input class="form-control input-sm" type="text" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                  </div>
                </div>
              </div>

              <div class="col-sm-4">
                <div class="input-group">
                  <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                    <option value="" selected="">No</option>
                    <option value="t.SJTgl">Tanggal</option>
                    <option value="t.SJANo">Surat Jalan #</option>
                    <option value="t.SJMobil">Mobil</option>
                    <option value="t.SJSopir">Sopir</option>
                    <option value="t.SJKpd">Tujuan</option>
                    <option value="t.SJAlmt">Alamat</option>
                    <option value="t.SJKet">Keterangan</option>
                    <option value="t.status_lunas">Status Lunas</option>
                  </select>
                  <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                  </span>
                </div>
              </div>
              <div class="col-sm-offset-2 col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6">Status Lunas :</label>
                  <div class="col-sm-6">
                    <select name="lunas" id="lunas" class="form-control input-sm">
                      <option value=""></option>
                      <option value="Sudah">Sudah Lunas</option>
                      <option value="Belum">Belum Lunas</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <?php echo $pagination; ?>
            <div class="box-body" id="tbl_data">
              <div class="table-responsive" >
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th class="text-center">No</th>
                      <th class="text-center">Tanggal</th>
                      <th class="text-center">Surat Jalan #</th>
                      <th class="text-center">Mobil</th>
                      <th class="text-center">Sopir</th>
                      <th class="text-center">Tujuan</th>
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
          <!-- box -->
        </div>
        <!-- tabs detail -->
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
    <?php elseif ($q!=""): ?>
      getData(0);
      show_detail("<?php echo $q ?>",true);
    <?php else : ?>
      show_detail("",false);
    <?php endif ?>
    getData(0);
  });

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

  function show_detail(SJANo = "", tab = true) {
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
      url: site+"surat_jalan/read",
      type: "post",
      data: {'SJANo':SJANo}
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
    if (<?php echo cek_akses('sj-1')?"1":"0"; ?>==0) {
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
          url: site+"surat_jalan/create"+id,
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
    if ($('#final').val()!="") {
      showMsg("Peringatan","SO Sudah Final");
    }else{
      if (<?php echo cek_akses('sj-2')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{

        SJANo = $("#tdetail input#SJANo").val();
        if (SJANo.trim()=="") {
          showMsg("Peringatan","Silahkan pilih data dahulu");
        }else if (<?php echo cek_akses('sj-1')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{
          ganti_tab('tetail');
          $("#btn_new").attr("disabled", true);
          $("#btn_edit").attr("disabled", true);
          $("#btn_hapus").attr("disabled", true);
          $("#btn_cetak").attr("disabled", true);
          $("#btn_simpan").attr("disabled", false);
          $("#btn_close").attr("disabled", false);
          $.ajax({
            url: site+"surat_jalan/update",
            type: "post",
            data: {'SJANo':SJANo}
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
  }

  function batal() {
    show_detail();
  }

  function hapus(){
    if ($('#final').val()!="") {
      showMsg("Peringatan","SO Sudah Final");
    }else{
      if (<?php echo cek_akses('sj-4')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{

        SJANo = $("#tdetail input#SJANo").val();
        if (SJANo.trim()==""){
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else {
          $('#modalHapus #hps_id').text(SJANo);
          $('#modalHapus #btnhapus').val(SJANo);
          $('#modalHapus').modal('show');
        }
      }
    }
  }

  function hapus_surat_jalan(SJANo) {

    $.ajax({
      url: site+"surat_jalan/delete",
      type: "post",
      data: {'SJANo':SJANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      dt = data.split("|");
      if (dt[0].trim()=="OK") {
        showMsg('Informasi','Surat Jalan <strong>'+dt[1]+'</strong> berhasil dihapus');
        show_detail();
      } else if(dt[0].trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function cetak_struk() {
    if (<?php echo cek_akses('sj-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else {
      SJANo = $("#tdetail input#SJANo").val();
      if (SJANo.trim()!="") {

        let aksesCetakUlang = <?php echo cek_akses('soctk2') ? "1" : "0"; ?>;
        let soprint = parseInt($("#SJPrint").val() || 0);
        if (soprint >= 1 && aksesCetakUlang == 0) {
          showMsg("Peringatan","Dokumen sudah pernah dicetak, tidak punya akses cetak ulang");
          return;
        }

        SJANo = SJANo.replace('/','_');
        cetak(site+"surat_jalan/pdf/"+SJANo+"/cek");
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function valid_tbl() {
    inp = $('#tbl_produk tbody>tr');
    vld = false;
    if (inp.length>0) {vld = true;}
    if (!vld) {
      showMsg("Peringatan","Silahkan tambahkan detail");
    }
    return vld;
  }

  function simpan() {
    if(valid('#tdetail') && valid_tbl()){

      form = $('#tdetail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"surat_jalan/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
       ex = data.split("|");
       if (ex[0].trim()=="simpan") {
        showMsg('Informasi','Surat Jalan <strong>'+ex[1].trim()+'</strong> berhasil disimpan');
        show_detail(ex[1].trim());
      } else if(ex[0].trim()=='edit') {
        showMsg('Informasi','Surat Jalan <strong>'+ex[1].trim()+'</strong> berhasil diubah');
        show_detail(ex[1].trim());
      } else {
        showMsg("Peringatan",data);
      }
      history.pushState(null, null, '<?php echo base_url() ?>surat_jalan');
    })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function export_xl() {
    $('#modalxl').modal('show');
  }

</script>