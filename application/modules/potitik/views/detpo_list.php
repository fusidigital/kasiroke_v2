<div class="content-wrapper">
  <section class="content-header">
    <h1>
      Permintaan Pembelian *Konsy
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Data PO .</a></li>
    </ol>
  </section>
  <section class="content" >
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle "></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>
       <div class="action-devider"></div>
      <?php 
        if(cek_akses('apvpo')=='1'){
          echo '<button type="button" id="btn_app" class="btn btn-warning btn-block btn_app" title="Approve MD" onclick="approve(\'apvpo\')"><i class="fa fa-check-square-o "></i></button>';
        }
        if(cek_akses('apvpodir')=='1'){
          echo '<button type="button" id="btn_app" class="btn btn-danger btn-block btn_app" title="Approve Direktur" onclick="approve(\'apvpodir\')"><i class="fa fa-check-square-o "></i></button>';
        }
      ?>
      <div class="action-devider"></div>
      <button type="button" id="btn_cetak" class="btn btn-default btn-block" title="Cetak" onclick="cetak_po()" ><i class="fa fa-print "></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>
    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail PO</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar PO</a></li>
      </ul>
      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <!-- list -->
          <div class="box box-primary">
            <div class="box-header form-horizontal">  
              <div class="col-sm-offset-7 col-sm-2"> 
                <select class="form-control input-sm text-right" name="kolom" id="kolom">
                  <option value="a.POANo">PO #</option>
                  <option value="a.POTgl">Tgl PO</option>
                  <option value="d.UsrNm">Nama User</option>
                  <option value="b.SPANo">Kode Supplier</option>
                  <option value="b.SPNm">Nama Supplier</option>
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
                  <div class="input-group input-group-sm " >
                    <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q ?>"> 
                    <div class="input-group-btn">
                      <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Konci :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="locked" id="locked" onchange="getData(0)">
                      <option value=""></option>
                      <option value="Y">Ya</option>
                      <option value="N">Tidak</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status Barang Masuk :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="bm" id="bm" onchange="getData(0)">
                      <option value=""></option>
                      <option value="SUDAH BM">Sudah BM, lengkap</option>
                      <option value="SUDAH BMBL" id='sbbl'>Sudah BM, belum lengkap</option>
                      <option value="BELUM BM">Belum ada BM</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status Approve :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="stapv" id="stapv" onchange="getData(0)">
                      <option value=""></option>
                      <option value="DIR">Sudah</option>
                      <option value="MD">Belum</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Konsy</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                      <option value="Y">YA</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-sm-offset-6 col-sm-6">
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
                  <?php
                  $p = "";
                  if ($this->input->get('p')) {
                    $p = $this->input->get('p');
                  }
                  ?>
                  <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                </div>
              </div>
            </div>
            <div class="col-sm-8">
               <div class="col-sm-4">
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
                        <option value="a.POSopir">Sopir</option>
                        <!-- <option value="a.SOCsNm">Tgl Booking</option> -->
                      </select>
                          <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                            <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                            <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                          </span>
                  </div>
                </div>
                <div class="col-sm-12" style="margin-top:5px;">
                  <div class="input-group">
                      <span class="label label-default" style="padding:5px;margin-right:5px;"> Belum ada Penerimaan</span>
                      <span class="label label-success" style="padding:5px;margin-right:5px;"> lengkap</span>
                      <span class="label label-danger" style="padding:5px;margin-right:5px;"> belum lengkap</span>
                      <span class="label label-warning" style="padding:5px;margin-right:5px;"> Pending</span>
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
                    <th class="text-center">No</th>
                    <th class="text-center">User</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">PO #</th>
                    <th class="text-center">Kode Supplier</th>
                    <th class="text-center">Nama Supplier</th>
                    <th class="text-center">Tag</th>
                    <th class="text-center">Gudang</th>
                    <th class="text-center">Alamat</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Sopir</th>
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
          <div class="box-footer">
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
      setTimeout(function() {
        getData(0);
      }, 100);
    });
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
  function show_detail(poano = "", tab = true) {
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
      url: site+"potitik/read",
      type: "post",
      data: {'poano':poano}
    })
    .done(function (data){
      $("#detail").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      //console.log("The following error occurred: "+textStatus, errorThrown);
      //console.log(jqXHR.responseText);
    });
  }
  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }
  function baru(id = "") {
    if (<?php echo cek_akses('pok-1')?"1":"0"; ?>==0) {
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
          url: site+"potitik/create"+id,
          type: "post"
        })
      .done(function (data){
        $("#detail").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
       // console.log("The following error occurred: "+textStatus, errorThrown);
       // console.log(jqXHR.responseText);
      });
    }
  }
  function edit() {
    if (<?php echo cek_akses('pok-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      var tgl = $("#detail input#po_tgl").val();
      if (cek_lock(tgl)=="0") {
        showMsg("Peringatan","Periode Sudah Di Kunci");
      }else{
        if ($("#btnstslock").val()=="Y") {
          showMsg("Peringatan","PO yang sudah di LOCK tidak dapat diubah/dihapus");
        } else {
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
              url: site+"potitik/update",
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
              console.log("The following error occurred: "+textStatus, errorThrown);
              console.log(jqXHR.responseText);
            });
          }
        }
      }
    }
  }
  function hapus(){
    if (<?php echo cek_akses('pok-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      var tgl = $("#detail input#po_tgl").val();
      if (cek_lock(tgl)=="0") {
        showMsg("Peringatan","Periode Sudah Di Kunci");
      } else if($(".inqtybm[value!='0']").length > 0) {
        showMsg("Peringatan","Tidak dapat hapus, sudah ada barang yg di BM");
      }else{
        if ($("#btnstslock").val()=="Y") {
          showMsg("Peringatan","PO yang sudah di LOCK tidak dapat diubah/dihapus");
        } else {
          poano = $("#detail input#POANo").val();
          if (poano.trim()==""){
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            $('#modalHapus #hps_po').text(poano);
            $('#modalHapus #btnhapus').val(poano);
            $('#modalHapus').modal('show');
          }
        }
      }
    }
  }
  function do_hapus(poano) {
    $.ajax({
      url: site+"potitik/delete",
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
      console.log("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function lock(){
    if (<?php echo cek_akses('pok-3')?"1":"0"; ?>==0) {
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
          url: site+"potitik/lock",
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
              window.open('potitik/pdf/'+poano+'/html/'+val,'_blank');
            }
          });
        }
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }
  function batal() {
    show_detail($('#detail input#POANo').val());
  }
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
  function valid_tblpo() {
    inp = $('#tbl_produk tbody>tr');
    vld = false;
    if (inp.length>0) {vld = true;}
    if (!vld) {
      showMsg("Peringatan","Silahkan tambahkan produk yang akan di PO");
    }
    return vld;
  }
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
    if(akses=='apvpostr'){
      if (<?php echo cek_akses('apvpostr')?"1":"0"; ?>!=0) {
        if ($('#poapptimemd').val().trim()=="Pending") {
          showMsg("Peringatan","PO dengan nomor <b>"+poano+"</b> belum diapprove MD");
        }else{
          //cek batal aprove bertingkat store
          if ($('#poapptimemp').val().trim()=="Pending") {
            approve_apvpostr();
          }else{
            showMsg("Peringatan","PO dengan nomor <b>"+poano+"</b> sudah diapprove Exc MP");
          }
        }
      }
    }
    if(akses=='apvpomp'){
      if (<?php echo cek_akses('apvpomp')?"1":"0"; ?>!=0) {
        if ($('#poapptimestore').val().trim()=="Pending") {
          showMsg("Peringatan","PO dengan nomor <b>"+poano+"</b> belum diapprove Store");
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
          showMsg("Peringatan","PO dengan nomor <b>"+poano+"</b> belum diapprove Exc MP");
        }else{
          approve_apvpodir();
        }
      }
    }
    $(".btn_app").attr("disabled",false);
  }
  function approve_umur() {
    poano = $("#detail input#POANo").val();
    inp = $('input.inPdANo');
    var post = {};
    for (var i = 0; i < inp.length; i++) {
      post[$(inp[i]).attr('name')] = $(inp[i]).val();
    }
    /* $.ajax({
      url: site+"po/cek_umur_produk/json",
      type: "post",
      data: post,
      dataType: 'json'
    })
    .done(function (data){ */
      const wrapper = document.createElement('div');
      ket = $('#poapptimemd').val().trim()=="Pending"?"Approve":"Batal Approve";
      //wrapper.innerHTML = ket+" PO dengan nomor <b>"+poano+"</b>?"+data.pesan+"<p>Alasan : "+$('#POAppKet').val()+"</p>";
      swal({
        title: "Konfirmasi "+ket+" PO",
        text: 'Apakah anda yakin akan ',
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
            url: site+"potitik/approve",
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
            console.log("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR.responseText);
            $(".btn_app").attr("disabled",false);
          });
        } else {
          $(".btn_app").attr("disabled",false);
        }
      });
/*     })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.log("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
      $(".btn_app").attr("disabled",false);
    }); */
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
          url: site+"potitik/approve",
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
          url: site+"potitik/approve",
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
          url: site+"potitik/approve",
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
  function upload_lampiran(){
      var fd = new FormData();
        var files = $('#file')[0].files;
           fd.append('file',files[0]);
           fd.append('po_lampiran',$('#po_lampiran').val());
           fd.append('po_tgl_lam',$('#po_tgl_lam').val());
           fd.append('cek_btn_lamp',$('#cek_btn_lamp').val());
           fd.append('lamp_new_val',$('#lamp_new_val').val());
           $.ajax({
              url: site+'potitik/aksi_upload_lampiran',
              type: 'post',
              data: fd,
              contentType: false,
              processData: false,
              success: function(response){
                 console.log(response)
              },
           });
    }
  function simpan() {
    if(valid('#detail') && valid_tblpo()){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      post['memo'] = ($("#memo").is(":checked") ? "Y" : "N");
      post['pajangan'] = ($("#pajangan").is(":checked") ? "Y" : "N");
      // console.log(post);
      $.ajax({
        url: site+"potitik/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
        ex = data.split("|");
        if (ex[0].trim()=="simpan") {
          showMsg('Informasi','Data PO <strong>'+ex[1]+'</strong> berhasil disimpan');
          show_detail(ex[1]);
        } else if(ex[0].trim()=='edit') {
          showMsg('Informasi','Data PO <strong>'+ex[1]+'</strong> berhasil diubah');
          show_detail(ex[1]);
        } else {
          showMsg("Peringatan",data);
        }
        history.pushState(null, null, '<?php echo base_url() ?>potitik');
        $('#but_upload').trigger('click');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.log("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
  function get_bm() {
    row = $("table>tbody tr");
    po = "";
    for (var i = 0; i < row.length; i++) {
      po += $($(row[i]).find("td")[3]).text() + ";";
    }
    $.ajax({
      url: site+"potitik/get_status_bm",
      type: "post",
      data: {'po':po}
    }).done(function (data){
      podata = JSON.parse(data);
      $($(row)[i]).removeClass("success");
      for (var i = 0; i < podata.length; i++) {
        if ($($(row[i]).find("td")[3]).text() == podata[i].poano) {
          if (podata[i].qtypo-podata[i].qtybm == 0) {
            $($(row)[i]).addClass("success");
          } else if (podata[i].qtybm > 0) {
            $($(row)[i]).addClass("danger");
          } 
        }
      }
    }).fail(function (jqXHR, textStatus, errorThrown){
     // console.log("The following error occurred: "+ textStatus, errorThrown);
      //console.log(jqXHR);
    });    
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