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
      <button disabled type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <button disabled type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>
      <div class="action-devider"></div>
      <?php 
        if(cek_akses('apvpostr')=='1'){
          echo '<button disabled type="button" id="btn_app" class="btn btn-warning btn-block btn_app" title="Approve ADMIN" onclick="approve(\'apvpostr\')"><i class="fa fa-check-square-o "></i></button>';
        }

        if(cek_akses('apvpomp')=='1'){
          echo '<button disabled type="button" id="btn_app" class="btn btn-primary btn-block btn_app" title="Approve Head" onclick="approve(\'apvpomp\')"><i class="fa fa-check-square-o "></i></button>';
        }
        if(cek_akses('apvpodir')=='1'){
          echo '<button disabled type="button" id="btn_app" class="btn btn-info btn-block btn_app" title="Approve Direktur" onclick="approve(\'apvpodir\')"><i class="fa fa-check-square-o "></i></button>';
        }
      ?>
      <div class="action-devider"></div>
      <button disabled type="button" id="btn_cetak" class="btn btn-default btn-block" title="Cetak" onclick="cetak_po()" ><i class="fa fa-print "></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>
    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar</a></li>
        <!-- <li role="presentation"><a href="#pending" aria-controls="pending" role="tab" data-toggle="tab">Pending</a></li> -->
      </ul>
      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <!-- list -->
          <div class="box box-danger">
            <div class="box-header form-horizontal">
              <div class="col-sm-offset-6 col-sm-6">
                <div class="col-sm-offset-2 col-sm-4"> 
                  <select class="form-control input-sm text-right" name="kolom" id="kolom">
                    <option value="a.POANo"> PO #</option>
                    <option value="a.POTgl">Tgl PO</option>
                    <option value="d.UsrNm">Nama User</option>
                    <?php if(cek_akses('spls')=='1'){ ?>
                    <option value="b.SPANo">Kode Supplier</option>
                    <option value="b.SPNm">Nama Supplier</option>
                    <?php } ?>
                    <option value="c.GdNm">Gudang</option>
                    <option value="a.POAlmt">Alamat</option>
                    <option value="a.POKet">Keterangan</option>
                    <option value="a.POBookTgl">Tanggal Booking</option>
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
                  <label class="control-label col-sm-6 ">Status BM :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="bm" id="bm" onchange="getData(0)">
                      <option value=""></option>
                      <option value="Sudah BM, lengkap">Sudah BM, lengkap</option>
                      <option value="Sudah BM, belum lengkap" id="sbbl">Sudah BM, belum lengkap</option>
                      <option value="PO Masih Pending">PO Masih Pending</option>
                      <option value="Belum ada BM">Belum BM</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status Approve :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="stapv" id="stapv" onchange="getData(0)">
                      <option value=""></option>
                      <option value="Store">Admin</option>
                      <option value="MP">Head</option>
                      <option value="DIR">Direktur</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Konsy</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                      <option value="N">Tidak</option>
                    </select>
                  </div>
                </div>
                <?php
                $p = "";
                if ($this->input->get('p')) {
                  $p = $this->input->get('p');
                }
                ?>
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
            </div>
            <div class="col-sm-8">
            <div class="col-sm-6">
              <div class="input-group">
                <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                  <option value="" selected="">No.</option>
                  <option value="d.UsrNm">User</option>
                  <option value="a.POTgl">Tanggal</option>
                  <option value="a.SpANo">Kode Supplier</option>
                  <option value="b.SpNm">Nama Supplier</option>
                  <option value="a.POTag">Tag</option>
                  <option value="c.GdKd">Gudang</option>
                  <option value="a.POAlmt">Alamat</option>
                  <option value="a.POKet">Keterangan</option>
                  <option value="a.POSopir">MD</option>
                </select>
                <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                </span>
              </div>
            </div>
              </div>
   
            <div class="col-sm-8">
              <div class="input-group">
                  <span class="label label-default" style="padding:5px;margin-right:5px;"> Belum ada BM</span>
                  <span class="label label-success" style="padding:5px;margin-right:5px;"> Sudah BM, lengkap</span>
                  <span class="label label-danger" style="padding:5px;margin-right:5px;"> Sudah BM, belum lengkap</span>
                  <span class="label label-warning" style="padding:5px;margin-right:5px;"> PO Masih Pending</span>
                  <span class="label" style="background-color:#e6e6ff;color:#000;padding:5px;margin-right:5px;"> Approve Admin</span>
                  <span class="label" style="background-color:#F8CBAD;color:#000;padding:5px;margin-right:5px;"> Approve Head</span>
              </div>
            </div>
          </div>
          <?php echo $po_script ?>
          <div class="box-body" id="tbl_data" style="padding-top: 0">
            <div class="table-responsive" >
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">User</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">PO #</th>
                    <?php if(cek_akses('spls')=='1'){ ?>
                    <th class="text-center">Kode Supplier</th>
                    <th class="text-center">Nama Supplier</th>
                    <?php } ?>
                    <th class="text-center">Tag</th>
                    <th class="text-center">Gudang</th>
                    <th class="text-center">Alamat</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">MD</th>
                    <th class="text-center">.</th>
                    <th class="text-center">Pajangan</th>
                    <th class="text-center">Memo</th>
                    <th class="text-center">Booking</th>
                    <th class="text-center">Tgl Booking</th>
                    <th class="text-center">Ket. No. SO</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div role="tabpanel" class="tab-pane" id="pending" style="min-height: 450px;">
        <div class="box box-danger">
          <div class="box-header form-horizontal">
            <div class="col-sm-offset-7 col-sm-2"> 
              <select class="form-control input-sm text-right" name="kolom1" id="kolom1">
                <option value="a.POANo"> PO #</option>
                <option value="a.POTgl">Tgl PO</option>
                <option value="d.UsrNm">Nama User</option>
                <?php if(cek_akses('spls')=='1'){ ?>
                <option value="b.SPANo">Kode Supplier</option>
                <option value="b.SPNm">Nama Supplier</option>
                <?php } ?>
                <option value="c.GdNm">Gudang</option>
                <option value="a.POAlmt">Alamat</option>
                <option value="a.POKet">Keterangan</option>
                <option value="a.POBookTgl">Tanggal Booking</option>
              </select>
            </div>
            <?php 
            $q = "";
            if ($this->input->get('q')) {
              $q = $this->input->get('q');
              $q = str_replace_first("_","/",$q);
            }
            ?>
            <div class="col-sm-3">
              <div class="form-group">
                <div class="input-group input-group-sm">
                  <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getData_pending(0);" class="form-control" id="keyword_pending" value="<?php echo $q ?>"> 
                  <div class="input-group-btn">
                    <button class="btn btn-danger" type="button" onclick="getData_pending(0)">
                      <i class="fa fa-refresh"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-sm-offset-6 col-sm-6">
              <div class="form-group">
                <label class="control-label col-sm-6">Status :</label>
                <div class="col-sm-6">
                  <select class="form-control input-sm" name="status" id="status" onchange="getData_pending(0)">
                    <option value=""></option>
                    <option value="Y">Sudah Approve</option>
                    <option value="N" selected>Pending</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-6">Dibuat Oleh :</label>
                <div class="col-sm-6">
                  <input type="text" name="input1" class="form-control input-sm">
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-6">Di Approve Oleh :</label>
                <div class="col-sm-6">
                  <input type="text" name="input2" class="form-control input-sm">
                </div>
              </div>
            </div>
          </div>
          <?php echo $pending_script ?>
          <div class="box-body" id="tbl_pending" style="padding-top: 0">
            <div class="" >
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">User</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">#PO</th>
                    <?php if(cek_akses('spls')=='1'){ ?>
                    <th class="text-center">#Supp</th>
                    <th class="text-center">Nama Supplier</th>
                    <?php } ?>
                    <th class="text-center">Total</th>
                    <th class="text-center">Alasan</th>
                    <th class="text-center">Status</th>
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
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus PO</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus transaksi PO dengan nomor <strong><span id="hps_po"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" name="hapus" id="btnhapus" onclick="do_hapus($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>
<input type="hidden" id="apvdir" name="apvdir">
<div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock PO</h4>
      </div>
      <div class="modal-body">
        <p>Yakin mengunci(lock) / buka kunci (unlock) transaksi PO dengan nomor <strong><span id="lo_po"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" name="lock" id="btnlock" value="" onclick="do_lock($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
          <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="do_lock($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>
        </p>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  $(document).ready(function() {
    <?php if ($act=="create" && $id_sct!=null) : ?>
      baru('<?php echo $id_sct ?>');
      <?php else : ?>
        show_detail("",false);
      <?php endif ?>
      getData(0);
      <?php if($this->input->get('det')=='y') { ?>
        ganti_tab("pending");
        getData_pending(0);
      <?php } ?>
    });
  function show_detail(poano = "", tab = true) {
    if (tab) {
      ganti_tab("detail");
    }
    $('#btn_baru').removeAttr("disabled");
    $('#btn_edit').removeAttr("disabled");
    $('#btn_hapus').removeAttr("disabled");
    $('#btn_bk').removeAttr("disabled");
    $('#btn_cetak').removeAttr("disabled");
    $('#btn_lock').removeAttr("disabled");
    $('.btn_app').removeAttr("disabled");
    $('#btn_simpan').attr("disabled",true);
    $('#btn_batal').attr("disabled",true);
    $.ajax({
      url: site+"po/read",
      type: "post",
      data: {'poano':poano}
    })
    .done(function (data){
      $("#detail").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }
  function baru(id = "") {
    if (<?php echo cek_akses('po-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      ganti_tab('detail');
      $('#btn_baru').attr("disabled",true);
      $('#btn_edit').attr("disabled",true);
      $('#btn_hapus').attr("disabled",true);
      $('#btn_bk').attr("disabled",true);
      $('#btn_cetak').attr("disabled",true);
      $('#btn_lock').attr("disabled",true);
      $('.btn_app').attr("disabled",true);
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_batal').removeAttr("disabled");
      if (id!="") {id = "/"+id}
        $.ajax({
          url: site+"po/create"+id,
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
    var tgl = $("#detail input#po_tgl").val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
      return false;
    }
    if (<?php echo cek_akses('po-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
      return false;
    }
    if($("#po_status").val()=="SUDAH BM"){
      showMsg("Peringatan","PO yang sudah di BM tidak dapat diubah");
      return false;
    }
    if ($("#btnstslock").val()=="Y") {
      showMsg("Peringatan","PO yang sudah di LOCK tidak dapat diubah");
      return false;
    }
    <?php if(cek_akses('apvpomp')!='1'){ ?>
    if ($('#poapptime').val().trim()!="Pending") {
      showMsg("Peringatan","PO yang sudah di APPROVE tidak dapat diubah");
      return false;
    }
    if ($('#poapptimemd').val().trim()!="Pending") {
      showMsg("Peringatan","PO yang sudah di approve SPV MD tidak dapat diubah");
      return false;
    }
    <?php }else{ ?>
    if ($('#poapptime').val().trim()!="Pending") {
      showMsg("Peringatan","PO yang sudah di APPROVE direktur tidak dapat diubah");
      return false;
    }
    <?php } ?>
    poano = $("#detail input#POANo").val();
    if (poano.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
      return false;
    } 
    ganti_tab('detail');
    $('#btn_baru').attr("disabled",true);
    $('#btn_edit').attr("disabled",true);
    $('#btn_hapus').attr("disabled",true);
    $('#btn_bk').attr("disabled",true);
    $('#btn_cetak').attr("disabled",true);
    $('#btn_lock').attr("disabled",true);
    $('.btn_app').attr("disabled",true);
    $('#btn_simpan').removeAttr("disabled");
    $('#btn_batal').removeAttr("disabled");
    $.ajax({
      url: site+"po/update",
      type: "post",
      data: {'poano':poano}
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
  function cek_qtybm() {
    tampil_pd();
    tr = $('#tbl_produk tbody>tr');
    vld = false;
    for (var i = 0; i < tr.length; i++) {
      qty = $($(tr[i]).find("td")[12]).text();
      if (qty>0) {
        vld = true;
        break;
      }
    }
    if (vld) {
      showMsg("Peringatan","PO sudah ada BM");
    }
    return vld;
  }
  function hapus(){
    var tgl = $("#detail input#po_tgl").val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
      return false;
    }
    if($("#po_status").val()=="SUDAH BM"){
      showMsg("Peringatan","PO yang sudah di BM tidak dapat dihapus");
      return false;
    }
    if ($('#poapptime').val().trim()!="Pending") {
      showMsg("Peringatan","PO yang sudah di APPROVE tidak dapat dihapus");
      return false;
    }
    poano = $("#detail input#POANo").val();
    $.ajax({
      url: site+"po/get_produk_po/read",
      type: "post",
      data: {'POANo':poano}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      $(".sp").show();
      hitung_total_po();
      if (<?php echo cek_akses('po-4')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        tampil_pd();
        if ($("#btnstslock").val()=="Y") {
          showMsg("Peringatan","PO yang sudah di LOCK tidak dapat diubah/dihapus");
        }else if (cek_qtybm()){
        }else{
          if (poano.trim()==""){
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            $('#modalHapus #hps_po').text(poano);
            $('#modalHapus #btnhapus').val(poano);
            $('#modalHapus').modal('show');
          }
        }
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }
  function do_hapus(poano) {
    $.ajax({
      url: site+"po/delete",
      type: "post",
      data: {'poano':poano}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Informasi','Data PO <strong>'+poano+'</strong> berhasil dihapus');
        show_detail();
      } else if(data.trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail();
      } else if(data.trim()=="lock"){
        showMsg("Peringatan","Silahkan unlock terlebih dahulu karena PO yang sudah di LOCK tidak dapat diubah/dihapus");
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function lock(){
    if (<?php echo cek_akses('po-3')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      poano = $("#detail input#POANo").val();
      if (poano.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalLock #lo_po').text(poano);
        $('#modalLock #btnlock').val(poano);
        $('#modalLock #btnunlock').val(poano);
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
  function do_lock(poano) {
    $('#modalLock').modal('hide');
   swal({
      title: "Alasan",
      text: "Tulis alasan mengunci(lock) / buka kunci (unlock)",
      content: "input"
    }).then((value) => {
      if(value !=null){
        if(value!=""){
          $.ajax({
          url: site+"po/lock",
          type: "post",
          data: {
                'POANo':poano,
                'POAlsnLU' : value
              }
          })
          .done(function (data){
            $('#modalLock').modal('hide');
            if (data.trim()=="lock") {
              showMsg('Informasi','Data PO <strong>'+poano+'</strong> berhasil dilock');
              show_detail(poano);
              $('#btn_lock').html('<i class="fa fa-lock "></i>');
            } if (data.trim()=="unlock") {
              showMsg('Informasi','Data PO <strong>'+poano+'</strong> berhasil diunlock');
              show_detail(poano);
              $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
            } else if(data.trim()=="notfound"){
              showMsg("Peringatan","Data tidak ditemukan");
              show_detail(poano);
            } 
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }else{
          showMsg('Peringatan','Alasan harus diisi');
        }
      }else{
         showMsg('Peringatan','Alasan harus diisi');
      }
    })
  }
  function cetak_po() {
    if (<?php echo cek_akses('po-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      poano = $("#detail input#POANo").val();
      if (poano.trim()!="") {
        if ($('#poapptime').val().trim()=="Pending") {
          showMsg("Peringatan","PO "+poano+" Belum di Approve");
        } else {
          /* if ($('#poapptimedir').val().trim()=="Pending") {
            showMsg("Peringatan","PO "+poano+" Belum di Approve");
          } else { */
            swal("Konfirmasi","Cetak "+poano+" pada kertas ukuran setengah halaman?",{
              buttons: {
                yes: {
                  text: "Yes (1/2 Hlmn)",
                  value: "setengah",
                },
                no: {
                  text: "No (1 Hlmn)",
                  value: "full",
                },
                cancel: "Batal",
              },
            }).then((val) => {
              if (val!=null) {
                poano = poano.replace('/','_');
                window.open('po/pdf/'+poano+'/html/'+val,'_blank');
              }
            });
         // }
        }
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }
  function batal() {
    show_detail($('#POANo').val())
  }
  function valid(paren) {
    input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
    $('.form-group').removeClass("has-error");
    is_valid = true;
    if (!valid_tgl($('#po_tgl').val())) {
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
  function upload_lampiran(){
      var fd = new FormData();
        var files = $('#file')[0].files;
           fd.append('file',files[0]);
           fd.append('po_lampiran',$('#po_lampiran').val());
           fd.append('po_tgl_lam',$('#po_tgl_lam').val());
           fd.append('cek_btn_lamp',$('#cek_btn_lamp').val());
           fd.append('lamp_new_val',$('#lamp_new_val').val());
           $.ajax({
              url: site+'po/aksi_upload_lampiran',
              type: 'post',
              data: fd,
              contentType: false,
              processData: false,
              success: function(response){
                 console.log(response)
              },
           });
    }
  function simpan(apv = null, alasan = null) {
    if(valid('#detail') && valid_tblpo()){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        if ($(inp[i]).attr("type")=="checkbox") {
          post[$(inp[i]).attr('name')] = ($(inp[i]).is(":checked") ? $(inp[i]).val() : "N");
        } else {
          post[$(inp[i]).attr('name')] = $(inp[i]).val();
        }
      }
      post['apv'] = apv;
      post['alasan'] = alasan;
      post['apvdir'] = $('#apvdir').val();
      $.ajax({
        url: site+"po/create_action",
        type: "post",
        data : post,
        beforeSend : function() {
          $("#loading").show();
        }
      }).done(function (data){
        ex = data.split("|");
        if (ex[0].trim()=="simpan") {
          showMsg('Informasi','Data PO <strong>'+ex[1]+'</strong> berhasil disimpan',cetak_po);
          show_detail(ex[1]);
        } else if(ex[0].trim()=='edit') {
          showMsg('Informasi','Data PO <strong>'+ex[1]+'</strong> berhasil diubah',cetak_po);
          show_detail(ex[1]);
        } else if(ex[0].trim()=='APV') {
          if (ex[1].search("limit PO bulanan")>=0) {
            $('#apvdir').val('BLM');
          } else {
            $('#apvdir').val('');
          }
          const wrapper = document.createElement('div');
          wrapper.innerHTML = ex[1];
          swal({
            title: "Konfirmasi Simpan PO",
            content: wrapper,
            buttons: {
              yes: {
                text: "Tetap Simpan",
                value: "save",
              },
              cancel: "Batal",
            },
          }).then((val) => {
            if (val=='save') {
              swal("Berikan alasan agar PO lebih cepat di Approve", {
                content: "input",
              })
              .then((value) => {
                simpan('apv',value);
                $('#but_upload').trigger('click');
              });
            }
          });
        } else {
          showMsg("Peringatan",data);
        }
        $("#loading").hide();
        history.pushState(null, null, '<?php echo base_url() ?>po');
      }).fail(function (jqXHR, textStatus, errorThrown){
        $("#loading").hide();
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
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
  $("#kolom").change(function() {
    if ($(this).val()=="a.POTgl") {
      $("#keyword").attr("placeholder","YYYYMMDD");
    } else {
      $("#keyword").attr("placeholder","");
    }
  });
  function approve(akses) {
    $(".btn_app").attr("disabled",true);
    poano = $("#detail input#POANo").val();
    if (poano.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
      $(".btn_app").attr("disabled",false);
      return false;
    }
    if (<?php echo cek_akses('apvpo')?"1":"0"; ?>==0 && <?php echo cek_akses('apvlbpo')?"1":"0"; ?>==0 && <?php echo cek_akses('apvpostr')?"1":"0"; ?>==0 && <?php echo cek_akses('apvpomp')?"1":"0"; ?>==0 && <?php echo cek_akses('apvpodir')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
      return false;
    }
    if ($("#btnstslock").val()=="Y") {
      showMsg("Peringatan","PO yang sudah di LOCK tidak dapat diapprove");
      return false;
    }
       if(akses=='apvpo'){
      if (<?php echo cek_akses('apvpo')?"1":"0"; ?>!=0) {
        if($('#poapptimestore').val().trim()=="Pending"){
          approve_umur();
        }else{
          showMsg("Peringatan","PO dengan nomor <b>"+poano+"</b> sudah diapprove store");
        }
      }
    }
    if(akses=='apvlbpo'){
    /* if (<?php echo cek_akses('apvlbpo')?"1":"0"; ?>!=0) {
      approve_limit_bln();
    } */
    }

    // aprove admin 1
    if(akses=='apvpostr'){
      if (<?php echo cek_akses('apvpostr')?"1":"0"; ?>!=0) {
          //cek batal aprove bertingkat store
          if ($('#poapptimemp').val().trim()=="Pending") {
            approve_apvpostr();
          }else{
            showMsg("Peringatan","PO dengan nomor <b>"+poano+"</b> sudah diapprove Exc MP");
          }
        
      }
    }
// aprove head 2
    if(akses=='apvpomp'){
      if (<?php echo cek_akses('apvpomp')?"1":"0"; ?>!=0) {
        if ($('#poapptimestore').val().trim()=="Pending") {
          showMsg("Peringatan","PO dengan nomor <b>"+poano+"</b> belum diapprove admin");
        }else{
          if ($('#poapptime').val().trim()=="Pending") {
            approve_apvpomp();
          }else{
            showMsg("Peringatan","PO dengan nomor <b>"+poano+"</b> sudah diapprove direktur");
          }
        }
      }
    }

    if(akses=='apvpodir'){
      if (<?php echo cek_akses('apvpodir')?"1":"0"; ?>!=0) {
        if ($('#poapptimemp').val().trim()=="Pending") {
          showMsg("Peringatan","PO dengan nomor <b>"+poano+"</b> belum diapprove Admin");
        }else{
          approve_apvpodir();
        }
      }
    }
    $(".btn_app").attr("disabled",false);
  }
  function approve_apvpostr(){
    poano = $("#detail input#POANo").val();
    inp = $('input.inPdANo');
    ket = $('#poapptimestore').val().trim()=="Pending"?"Approve":"Batal Approve";
    var post = {};
    const wrapper = document.createElement('div');
    wrapper.innerHTML = ket+" PO dengan nomor <b>"+poano+"</b>?";
    for (var i = 0; i < inp.length; i++) {
      post[$(inp[i]).attr('name')] = $(inp[i]).val();
    }
    swal({
      title: "Konfirmasi "+ket+" Store",
      content: wrapper,
      buttons: {
        yes: {
          text: ket,
          value: "apvstr",
        },
        cancel: "Batal",
      },
    }).then((val) => {
      if (val=='apvstr') {
        $.ajax({
          url: site+"po/approve",
          type: "post",
          data: {'poano':poano,'lvaprove':val},
          dataType: 'json'
        })
        .done(function (data){
          $(".btn_app").attr("disabled",false);
          if (data.status.trim()=="nf") {
            showMsg("Peringatan","Data tidak ditemukan");
          } else {
            showMsg("Informasi","PO <b>"+poano+"</b> berhasil di "+data.status.toUpperCase());
            $('#poapptimestore').val(data.POAppTimeStore);
            $('#poappusr').val(data.POAppUsrStore);
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
          $(".btn_app").attr("disabled",false);
        });
      } else {
        $(".btn_app").attr("disabled",false);
      }
    });
  }
  function approve_apvpomp() {
    poano = $("#detail input#POANo").val();
    inp = $('input.inPdANo');
    ket = $('#poapptimemp').val().trim()=="Pending"?"Approve":"Batal Approve";
    var post = {};
    const wrapper = document.createElement('div');
    wrapper.innerHTML = ket+" PO dengan nomor <b>"+poano+"</b>?";
    for (var i = 0; i < inp.length; i++) {
      post[$(inp[i]).attr('name')] = $(inp[i]).val();
    }
    swal({
      title: "Konfirmasi "+ket+" MP",
      content: wrapper,
      buttons: {
        yes: {
          text: ket,
          value: "apvmp",
        },
        cancel: "Batal",
      },
    }).then((val) => {
      if (val=='apvmp') {
        $.ajax({
          url: site+"po/approve",
          type: "post",
          data: {'poano':poano,'lvaprove':val},
          dataType: 'json'
        })
        .done(function (data){
          $(".btn_app").attr("disabled",false);
          if (data.status.trim()=="nf") {
            showMsg("Peringatan","Data tidak ditemukan");
          } else {
            showMsg("Informasi","PO <b>"+poano+"</b> berhasil di "+data.status.toUpperCase());
            $('#poapptimemp').val(data.POAppTimeMp);
            $('#poappusr').val(data.POAppUsrMp);
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
          $(".btn_app").attr("disabled",false);
        });
      } else {
        $(".btn_app").attr("disabled",false);
      }
    });
  }
  function approve_apvpodir() {
    poano = $("#detail input#POANo").val();
    inp = $('input.inPdANo');
    ket = $('#poapptimedir').val().trim()=="Pending"?"Approve":"Batal Approve";
    var post = {};
    const wrapper = document.createElement('div');
    wrapper.innerHTML = ket+" PO dengan nomor <b>"+poano+"</b>?";
    for (var i = 0; i < inp.length; i++) {
      post[$(inp[i]).attr('name')] = $(inp[i]).val();
    }
    swal({
      title: "Konfirmasi "+ket+" Direktur",
      content: wrapper,
      buttons: {
        yes: {
          text: ket,
          value: "apvdir",
        },
        cancel: "Batal",
      },
    }).then((val) => {
      if (val=='apvdir') {
        $.ajax({
          url: site+"po/approve",
          type: "post",
          data: {'poano':poano,'lvaprove':val},
          dataType: 'json'
        })
        .done(function (data){
          $(".btn_app").attr("disabled",false);
          if (data.status.trim()=="nf") {
            showMsg("Peringatan","Data tidak ditemukan");
          } else {
            showMsg("Informasi","PO <b>"+poano+"</b> berhasil di "+data.status.toUpperCase());
            $('#poapptimedir').val(data.POAppDirTime);
            $('#poapptime').val(data.POAppDirTime);
            $('#poappusr').val(data.POAppDirUsr);
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
          $(".btn_app").attr("disabled",false);
        });
      } else {
        $(".btn_app").attr("disabled",false);
      }
    });
  }
  function approve_umur() {
    poano = $("#detail input#POANo").val();
    inp = $('input.inPdANo');
    var post = {};
    for (var i = 0; i < inp.length; i++) {
      post[$(inp[i]).attr('name')] = $(inp[i]).val();
    }
    $.ajax({
      url: site+"po/cek_umur_produk/json",
      type: "post",
      data: post,
      dataType: 'json'
    })
    .done(function (data){
      const wrapper = document.createElement('div');
      ket = $('#poapptimemd').val().trim()=="Pending"?"Approve":"Batal Approve";
      wrapper.innerHTML = ket+" PO dengan nomor <b>"+poano+"</b>?"+data.pesan+"<p>Alasan : "+$('#POAppKet').val()+"</p>";
      swal({
        title: "Konfirmasi "+ket+" PO",
        content: wrapper,
        buttons: {
          yes: {
            text: ket,
            value: "apv",
          },
          cancel: "Batal",
        },
      }).then((val) => {
        if (val=='apv') {
          $.ajax({
            url: site+"po/approve",
            type: "post",
            data: {'poano':poano,'lvaprove':''},
            dataType: 'json'
          })
          .done(function (data){
            $(".btn_app").attr("disabled",false);
            if (data.status.trim()=="nf") {
              showMsg("Peringatan","Data tidak ditemukan");
            } else {
              showMsg("Informasi","PO <b>"+poano+"</b> berhasil di "+data.status.toUpperCase());
              $('#poapptimemd').val(data.POAppTime);
              $('#poappusr').val(data.POAppUsr);
            }
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR.responseText);
            $(".btn_app").attr("disabled",false);
          });
        } else {
          $(".btn_app").attr("disabled",false);
        }
      });
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
      $(".btn_app").attr("disabled",false);
    });
  }
  function approve_limit_bln() {
    // alert("apv limit");
  }
  function edit_pdpo(a,s){
    ket = "u";
    seq = s;
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    pdano = $($(tr).find("td")[3]).text();
    pdnm  = $($(tr).find("td")[4]).text();
    pdmr  = $($(tr).find("td")[5]).text();
    pdst  = $($(tr).find("td")[6]).text();
     <?php if(cek_akses('spls')=='1'){ ?>
    pdsr  = $($(tr).find("td")[7]).text();
    qty   = $($(tr).find("td")[13]).text();
    <?php }else{ ?>
    pdsr  = $($(tr).find("td")[7]).text();
    qty   = $($(tr).find("td")[8]).text();
    <?php } ?>
    dis1  = $($(tr).find("td")[8]).text();
    dis2  = $($(tr).find("td")[9]).text();
    dis3  = $($(tr).find("td")[10]).text();
    disrp = $($(tr).find("td")[11]).text();
    nett  = $($(tr).find("td>.nett")).text();
    dpp   = $($(tr).find("td>.hdpp")).text();
    pl = $($(tr).find("td>.pl")).text();
    qtybm   = $($(tr).find("td")[14]).text();
    total = $($(tr).find("td")[15]).text();
    inseq = $($(tr).find("td>.inseq")).val();
    hbeli = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));
    hbeli = hbeli*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));
    hbeli = hbeli*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));
    hbeli = hbeli*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));
    $("#produk").val(pdano);
    $("#namaproduk").val(pdnm);
    $("#merk").val(pdmr);
    $("#satuan").val(pdst);
    $("#seri").val(pdsr);
    $("#inseri").val(pdsr);
    $("#qty").val(qty);
    $("#qtybm").val(qtybm);
    $("#dis1").val(dis1);
    $("#dis2").val(dis2);
    $("#dis3").val(dis3);
    $("#disrp").val(disrp);
    $('#total').val(total);
    $('#nett').val(nett);
    $('#pricelist').val(pl);
    $('#dpp').val(dpp);
    $('#hrg_beli').val(parseFloat(hbeli.toFixed(2)).toLocaleString(locale, {minimumFractionDigits: 0}));
    $('#inseq').val(inseq);
    hitung();
  }
  $(document).ready(function(){
        if(window.location.hash=="#exc"){
          $('#stapv option[value=MP]').attr('selected','selected');
          getData(0);
        }else if(window.location.hash=="#bl"){
          $('#bm option[id=sbbl]').attr('selected','selected');
          getData(0);
        }else{
          getData(0);
        }
      })
</script>