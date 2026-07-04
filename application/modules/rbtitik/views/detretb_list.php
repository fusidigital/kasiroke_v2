<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      RB / Retur Beli .
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Data RB .</a></li>
    </ol>
  </section>

  <section class="content" style="padding-top: 0; margin-top: -30px;">
    <div class="action-container">
      <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >
        <i class="fa fa-plus-circle "></i>
      </button>
      <button disabled="true" id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-primary">
        <i class="fa fa-pencil-square-o "></i>
      </button> 
      <button disabled="true" id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger">
        <i class="fa fa-trash-o "></i>
      </button> 
      <button disabled="true" id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default">
        <i class="fa fa-print "></i>
      </button> 
      <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
        <i class="fa fa-check "></i>
      </button>
      <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close "></i>
      </button>
    </div>

    <div class="nav-tabs-custom isi-container" id="rj_tab">
      <ul class="nav nav-tabs">
        <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail RB</a></li>
        <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar RB</a></li>
      </ul>
      <div class="tab-content" style="padding: 0">
        <!-- /.tab-pane -->
        <div class="tab-pane active" id="tdaftar" style="min-height: 550px;">
          <div class="box box-primary">
            <div class="box-header form-horizontal">
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="a.RBANo" class="text-center">@RB</option>
                      <option value="a.RBTgl" class="text-center">Tanggal</option>
                      <option value="a.SpANo" class="text-center">Kode Supplier</option>
                      <option value="b.SpNm" class="text-center">Nama Supplier</option>
                      <option value="a.RBTag" class="text-center">Tag</option>
                      <option value="a.RBUsr" class="text-center">Kode Sales</option>
                      <option value="c.SaNm" class="text-center">Nama Sales</option>
                      <option value="a.RBKet" class="text-center">Keterangan</option>
                      <option value="a.RBKonsy" class="text-center">.</option>
                    </select>
                  </div>
                  <?php 
                  $q = isset($_GET['q'])?$_GET['q']:"";
                  ?>
                  <div class="col-sm-6">
                    <div class="input-group input-group-sm " >
                      <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q; ?>"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group" style="display: none;">
                  <label class="control-label col-sm-6 ">.</label>
                  <div class="col-sm-6">
                   <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                    <option value="Y">YA</option>
                  </select>
                </div> 
              </div>
              <div class="form-group">
                <label class="control-label col-sm-6 ">Status BK</label>
                <div class="col-sm-6">
                 <select class="form-control input-sm" name="status" id="status" onchange="getData(0)">
                  <option value=""></option>
                  <option value="0">Belum Lengkap</option>
                  <option value="1">SUdah Lengkap</option>
                </select>
              </div> 
            </div>
            <div class="form-group">
              <label class="control-label col-sm-6 ">kode Supplier</label>
              <div class="col-sm-6">
                <input class="form-control input-sm" placeholder="ketik nama/kode..." name="input1" id="input1" onchange="getData(0)" onkeyup="getData(0)"/>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-6 ">Kode Produk</label>
              <div class="col-sm-6">
                <?php
                $p = "";
                if ($this->input->get('p')) {
                  $p = $this->input->get('p');
                }
                ?>
                <input type="text" value="<?php echo $p ?>" placeholder="ketik ..." class="form-control input-sm" name="input2" id="input2" onchange="getData(0)" onkeyup="getData(0)"> 
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
            <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
          </div>

        </div>

        <div class="box-body">
          <?php echo $this->ajax_pagination->create_script() ?>
          <div class="box-body" id="tbl_data">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th data="a.RBANo" class="text-center">No</th>
                    <th data="a.RBTgl" class="text-center">Tanggal</th>
                    <th data="a.RBANo" class="text-center">@RB</th>
                    <th data="a.SpANo" class="text-center">Kode Supplier</th>
                    <th data="b.SpNm" class="text-center">Nama Supplier</th>
                    <th data="a.RBTag" class="text-center">Tag</th>
                    <th data="a.RBUsr" class="text-center">Kode Sales</th>
                    <th data="c.SaNm" class="text-center">Nama Sales</th>
                    <th data="a.RBKet" class="text-center">Keterangan</th>
                    <th data="a.RBKonsy" class="text-center">.</th>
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
    <!-- tabs -->
    <div class="tab-pane" id="tdetail">

    </div>
    <!-- tabs 2 -->
  </section>
</div>

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus Retur Beli</h4>
      </div>
      <div class="modal-body">
        <form method="POST" action="<?php echo site_url("rbtitik/delete") ?>">
          <p>Yakin hapus transaksi Retur Beli dengan nomor <strong><span id="hps_id"></span></strong>?</p>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
    <?php if ($act=="create" && $id_sct!=null) : ?>
      baru('<?php echo $id_sct ?>');
      <?php else : ?>
        show_detail("",false);
      <?php endif ?>

      <?php if ($q!="" || $p!=""): ?>
        getData(0);
      <?php endif ?>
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

  function show_detail(RBANo = "", tab = true) {
    if (tab) {
      ganti_tab("tdetail");
    }
    $("#btn_new").attr("disabled", false);
    $("#btn_edit").attr("disabled", false);
    $("#btn_hapus").attr("disabled", false);
    $("#btn_cetak").attr("disabled", false);
    $("#btn_bm").attr("disabled", false);
    $("#btn_simpan").attr("disabled", true);
    $("#btn_close").attr("disabled", true);

    $.ajax({
      url: site+"rbtitik/read",
      type: "post",
      data: {'RBANo':RBANo}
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
    if (<?php echo cek_akses('rbk')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      ganti_tab('tdetail');
      $("#btn_new").attr("disabled", true);
      $("#btn_edit").attr("disabled", true);
      $("#btn_hapus").attr("disabled", true);
      $("#btn_cetak").attr("disabled", true);
      $("#btn_simpan").attr("disabled", false);
      $("#btn_close").attr("disabled", false);
      $("#btn_bm").attr("disabled", true);
      if (id!="") {id = "/"+id}

        $.ajax({
          url: site+"rbtitik/create"+id,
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
    RBANo = $("#tdetail input#RBANo").val();
    if (RBANo.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
      ganti_tab('tetail');
      $("#btn_new").attr("disabled", true);
      $("#btn_edit").attr("disabled", true);
      $("#btn_hapus").attr("disabled", true);
      $("#btn_cetak").attr("disabled", true);
      $("#btn_simpan").attr("disabled", false);
      $("#btn_close").attr("disabled", false);
      $("#btn_bm").attr("disabled", true);
      $.ajax({
        url: site+"rbtitik/update",
        type: "post",
        data: {'RBANo':RBANo}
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

  function realisasi() {
    RBANo = $('#tdetail #RBANo').val();
    tglbm   = $('#tdetail #RJTglBM').val();
    tgl   = $('#modalbm #bmtgl').val();

    if (tglbm=="") {
      $.ajax({
        url: site+"rbtitik/realisasi_bm",
        type: "post",
        data: {'RBANo':RBANo, 'tgl':tgl}
      })
      .done(function(data){
        alert('Bm Berhasil');
        $('#modalbm').modal('hide');
        $('#modalbm #bmtgl').val(tglbm);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }else{
      alert('Data Sudah Di BM');
      $('#modalbm').modal('hide');
    }

  }

  function bm_rj() {
    RBANo = $("#tdetail input#RBANo").val();
    bmtgl = $("#tdetail input#RJTglBM").val();
    if (RBANo.trim()==""){
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
      $('#modalbm #bmtgl').val(bmtgl);
      $('#modalbm').modal('show');
    }
  }

  function batal() {
    show_detail();
  }

  function hapus_rj(a){
    $('#modalHapus #hps_po').text(a);
    $('#modalHapus').modal('show');
    $('#modalHapus #btnhapus').val(a);
  }

  function hapus(){
    RBANo = $("#tdetail input#RBANo").val();
    if (RBANo.trim()==""){
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
      $('#modalHapus #hps_id').text(RBANo);
      $('#modalHapus #btnhapus').val(RBANo);
      $('#modalHapus').modal('show');
    }
  }

  function cetak_struk() {
    RBANo = $("#tdetail input#RBANo").val();
    if (RBANo.trim()!="") {
      RBANo = RBANo.replace('/','-');
      cetak(site+"rbtitik/pdf/"+RBANo+"/cek")
    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }

  function valid_tbl() {
    inp = $('#tbl_produk tbody>tr');
    vld = false;
    if (inp.length>0) {vld = true;}
    if (!vld) {
      showMsg("Peringatan","Silahkan tambahkan produk yang akan di PO");
    }
    return vld;
  }

  function simpan() {
    if(valid('#tdetail')){
      form = $('#tdetail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      console.log(post);
      $.ajax({
        url: site+"rbtitik/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
       ex = data.split("|");
       if (ex[0].trim()=="simpan") {
        showMsg('Informasi','Retur Beli <strong>'+ex[1]+'</strong> berhasil disimpan',cetak_struk);
        show_detail(ex[1].trim());
      } else if(ex[0].trim()=='edit') {
        showMsg('Informasi','Retur Beli <strong>'+ex[1]+'</strong> berhasil diubah',cetak_struk);
        show_detail(ex[1].trim());
      } else {
        showMsg("Peringatan",data);
      }
      history.pushState(null, null, '<?php echo base_url() ?>rbtitik');
    })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function cari_produk(){
    if ( $("#tdetail #id_sup").val()=="") {
      showMsg('Peringatan','Supplier Belum Dipilih');
    }else{
      $('#modal_cari_produk').modal('show');
      $('#modal_cari_produk #kode').attr("disabled","disabled");
    }
  }
</script>