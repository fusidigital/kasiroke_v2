    <form method="POST" action="<?php echo site_url('porefso/create_action') ?>">
      <div class="box box-primary">
        <div class="box-header">
          <input type="hidden" name="btn" value="<?php echo $button ?>">
          <input type="hidden" id="idtmp">
          <input type="hidden" name="cek_ext_lamp" id="cek_ext_lamp" value="">
        </div>
        <div class="box-body form-horizontal">
          <div class="form-group col-md-6">
            <label class="col-md-3 control-label text-left">Ref. SO #</label>
            <div class="col-md-9">
              <div class="input-group">
                <div class="input-group-btn">
                  <button onclick="refso()" type="button" class="btn btn-info"><i class="fa fa-search"></i></button>
                </div>
                <input type="text" class="form-control" name="SOANo" <?php echo $button=="Update"?"readonly":"" ?> required id="SOANo" placeholder="Nomor SO Referensi" value="<?php echo substr($so,0,15) ?>" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("so?q=") ?>'+$('#SOANo').val().replace('/','_'),'_blank');" class="btn btn-default" title="Link SO / Sales Order"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group col-md-3">
            <label class="col-md-3 control-label text-left">PO#</label>
            <div class="col-md-9">
              <input required type="text" class="form-control" readonly name="PSANo" id="PSANo" placeholder="Nomor PO" value="<?php echo $PSANo ?>" />
            </div>
          </div>
          <div class="form-group col-md-3">
            <label class="col-md-3 control-label text-left">Tanggal</label>
            <div class="col-md-9">
              <input type="text" class="form-control date" required name="po_tgl" id="po_tgl" placeholder="Tanggal" value="<?php echo $POTgl ?>" />
            </div>
          </div>

          <div class="form-group col-md-6">
            <div class="col-md-6">
              <label class="col-md-6 control-label text-left">Supplier</label>
              <div class="col-md-6">
                <input type="text" readonly class="form-control input-sm required" required name="id_sup" id="id_sup" placeholder="ID Supplier" value="<?php echo $SpANo ?>" autocomplete="off">
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <input required type="text" class="form-control input-sm required" name="nama_sup" id="nama_sup" placeholder="Nama Supplier/kode" value="<?php echo $SpNm ?>">
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#id_sup').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <input type="hidden" name="po_konsy" id="sp_konsy" value="">
          </div>

          <input type="hidden" name="po_konsy" id="sp_konsy" value="<?php echo $button=='Simpan'?'N':$POKonsy ?>">
          <div class="form-group col-md-3">
            <label class="col-md-3 control-label text-left">Status</label>
            <div class="col-md-9">
              <input type="text" readonly class="form-control sts" name="po_sts" id="po_sts" value="<?php echo $status_bl ?>">
            </div>
          </div>
          <div class="form-group col-md-3">
            <label class="col-md-3 control-label text-left">Total </label>
            <div class="col-md-9">
              <input type="text" id="total_po" readonly class="form-control text-right" name="po_total" id="po_total" >
            </div>
          </div>

          <div class="nav-tabs-custom" id="po_tab">
            <ul class="nav nav-tabs">
              <li class=""><a href="#tab0" data-toggle="tab" aria-expanded="false">Informasi Ref. SO</a></li>
              <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
              <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
            </ul>
            <div class="tab-content">
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab0">
                <legend>Informasi Referensi SO</legend>
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Tanggal SO</label>
                    <div class="col-sm-3">
                      <input readonly type="text" name="tgl_so" id="tgl_so" class="form-control" value="<?php echo $SOTgl;?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Customer</label>
                    <div class="col-sm-5">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:20%">
                          <input readonly type="text" name="csno" id="csno" class="form-control" value="<?php echo $csno;?>">
                        </div>
                        <input readonly type="text" name="csnm" id="csnm" class="form-control" value="<?php echo $csnm;?>">
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen") ?>?q='+$('#csno').val(),'_blank');" class="btn btn-default" title="Link Customer"><i class="fa fa-link"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Alamat</label>
                    <div class="col-sm-5">
                      <textarea readonly class="form-control" name="so_alamat" id="so_alamat" rows="3"><?php echo $SOAlmt ?></textarea>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Keterangan</label>
                    <div class="col-sm-5">
                      <textarea readonly class="form-control" name="so_ket" id="so_ket" rows="3"><?php echo $SOKet ?></textarea>
                    </div>
                  </div>
                </div>
              </div>

              <div class="tab-pane" id="tab1">
                <legend>Keterangan PO</legend>
                <div class="form-group">
                  <label class="checkbox-inline"><input type="checkbox" name="memo" id="memo"  value="1" <?php echo $POstMemo=="Y"?"checked":"" ?> /> Memo</label>
                  <label class="checkbox-inline"><input type="checkbox" name="pajangan" id="pajangan"  value="1" <?php echo $POstPj=="Y"?"checked":"" ?> /> Pajangan</label>
                  <label class="checkbox-inline form-inline">
                    <input type="checkbox" name="booking" id="booking" value="1" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"checked":"" ?> style="margin-top:12px;"> 
                    Booking: <input type="text" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"":"disabled" ?> name="po_book_tgl" id="book_tgl" class="form-control date" placeholder="Tanggal Booking" value="<?php echo $POBookTgl!='//'?$POBookTgl:"" ?>">
                  </label>
                </div>
                <div class="form-group">
                  <div class="col-md-2">
                    <label class="control-label">ID Sales</label>
                    <input required type="text" readonly class="form-control" name="SaANo" id="SaANo" value="<?php echo $SaANo ?>" />
                  </div>
                  <div class="col-md-7">
                    <label class="control-label">Nama Sales</label>
                    <div class="input-group">
                      <input required type="text" class="form-control" name="SaNm" id="SaNm" value="<?php echo $SaNm ?>">
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#SaANo').val(),'_blank');" class="btn btn-default" title="Link Sales"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3" style="height:56px;"></div>
                </div>

                <div class="form-group">
                 <label class="control-label">Alamat</label>
                 <textarea class="form-control" name="po_alamat" required id="csalamat" rows="3"><?php echo $POAlmt ?></textarea>
               </div>
               <div class="form-group">
                <label class="control-label">Keterangan</label>
                <textarea class="form-control" name="po_ket" id="po_ket" required rows="3"><?php echo $POKet ?></textarea>

              </div>
              <div class="form-group">
                <label class="control-label">Sopir</label>
                <input type="text" class="form-control" name="po_sopir" id="po_sopir"  value="<?php echo $POSopir ?>" />
              </div>
            </div>
            <!-- /.tab-pane -->
            <div class="tab-pane active form-horizontal" id="tab2">
              <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
              <div class="row">
                <div class="panel-action col-md-1" style="width: 50px;
                display: block;
                height: 120px;
                background: #eee;
                padding: 2px;
                float: left;">
                <button type="button" onclick="reset_pd()" class="btn btn-warning btn-block btn-sm" title="Reset Produk"><i class="fa fa-refresh "></i></button>
                <button type="button" onclick="tambah()" class="btn btn-success btn-block btn-sm" title="Tambah Produk"><i class="fa fa-check "></i></button>
              </div>
              <div class="form-group col-md-1">
                <label>.</label>
                <input readonly type="text" class="form-control" name="ko" id="ko"/>
              </div>
              <div class="form-group col-md-3">
                <label>Kode</label>
                <input type="text" class="form-control" name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit"/>
              </div>
              <div class="form-group col-md-4">
                <label>Nama Produk</label>
                <div class="input-group">
                  <input type="search" readonly class="form-control" name="namaproduk" id="namaproduk" />
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
              <div class="form-group col-md-2">
                <label>Merk</label>
                <input type="text" readonly class="form-control" name="merk" id="merk" />
                <input type="hidden" name="fml" id="fml" />
                <input type="hidden" name="seq" id="seq" />
              </div>
              <div class="form-group col-md-1">
                <label>Satuan</label>
                <input type="text" readonly class="form-control" name="satuan" id="satuan" />
              </div>
              <!-- kolom 2 -->
              <div class="form-group col-md-1">
                <label class="control-label col-sm-4">Qty</label>
                <div class="col-sm-8">
                  <input placeholder="Qty" min="1" onchange="hitung()" onkeyup="hitung()" type="text" class="form-control" name="qty" id="qty" />
                </div>
              </div>
              <input type="hidden" name="qtyso" id="qtyso">
              <div class="form-group col-md-2">
                <label class="control-label col-sm-3 text-left">Seri</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" name="seri" id="seri" />
                </div>
              </div>
              <div class="form-group col-md-2">
                <label class="control-label col-sm-4 text-left">Harga</label>
                <div class="col-sm-8">
                  <input type="text" onchange="hitung()" onkeyup="hitung()" class="form-control currency" name="harga" id="harga" />
                </div>
              </div>

              <div class="form-group col-md-6">
                <label class="control-label col-sm-1 text-left">Disc</label>
                <div class="col-sm-10">
                  <div class="input-group">
                    <input type="text" name="dis1" onchange="hitung()" onkeyup="hitung()" id="dis1" class="form-control input-sm" value="0">
                    <span class="input-group-addon">% +</span>
                    <input type="text" name="dis2" onchange="hitung()" onkeyup="hitung()" id="dis2" class="form-control input-sm" value="0">
                    <span class="input-group-addon">% +</span>
                    <input type="text" name="dis3" onchange="hitung()" onkeyup="hitung()" id="dis3" class="form-control input-sm" value="0">
                    <span class="input-group-addon">% + Rp</span>
                    <input type="text" name="disrp" onchange="hitung()" onkeyup="hitung()" id="disrp" class="form-control input-sm currency" value="0">
                  </div> 
                </div>
              </div>
            </div>

            <div class="row">
              <div class=" form-group col-md-3">
                <label class="control-label col-sm-3 text-left">Total</label>
                <div class="col-sm-9">
                  <input type="text" name="total" id="total" readonly class="form-control currency text-right" value="0" tabindex="-1">
                </div>
              </div>
              <div class="form-group col-md-3">
                <label class="control-label col-sm-4 text-left">Pricelist</label>
                <div class="col-sm-8">
                  <input readonly type="text" name="pricelist" onchange="hitung()" onkeyup="hitung()" id="pricelist" class="form-control currency text-right" value="0">
                </div>
              </div>
              <div class="form-group col-md-3">
                <label class="control-label col-sm-4 text-left">Harga SO</label>
                <div class="col-sm-8">
                  <input readonly type="text" name="hrgso" id="hrgso" onchange="hitung()" onkeyup="hitung()" class="form-control currency text-right" value="0">
                </div>
              </div>
              <div class=" form-group col-md-3">
                <label class="control-label col-sm-3 text-left">Nett</label>
                <div class="col-sm-9">
                  <input readonly type="text" name="nett" id="nett" onchange="hitung_dis()" onkeyup="hitung_dis()"  class="form-control currency text-right" value="0" tabindex="-1">
                </div>
              </div>   
            </div>    

            <div class="form-group">
              <form method="post" action="" enctype="multipart/form-data" id="myform">
                <input type="hidden" class="form-control input-sm" name="ps_lampiran" id="ps_lampiran" placeholder="AUTO" value="<?php echo $PSANo ?>" />
                <input type="text" class="form-control input-sm date date2" required name="ps_tgl_lam" id="ps_tgl_lam" style="display: none;" placeholder="Tanggal" value="<?php echo $POTgl ?>" />
                  <?php 
                  if($PSLampiranFoto != ''){
                    $clsLamp_ps = 'class="btn btn-default btn-sm btn-lamp label-lamp"';
                    $lblLamp_ps = 'Ada Lampiran';
                    $typLamp_ps = 'type="file"';
                    $ck_ps = 'ada';
                  }else{
                    $clsLamp_ps = 'class="btn btn-default btn-sm btn-lamp label-lamp"';
                    $lblLamp_ps = 'Upload Lampiran';
                    $typLamp_ps = 'type="file"';
                    $ck_ps = 'up';
                  }
                  ?>

                  <input type="hidden" id="cek_btn_lamp_ps" name="cek_btn_lamp_ps" value="<?= $ck_ps ?>">
                  <input type="hidden" id="lamp_new_val_ps" name="lamp_new_val_ps" value="def_lamp_ps">
                  
                  <div id='lamp_awal_ps'>
                  <label class="btn btn-default btn-sm btn-lamp label-lamp" id="lbl-lamp-awal_ps" data-original-title="" title=""><?= $lblLamp_ps ?><input type="file" id="file" name="file" class="uploadLampiran_ps" style="display: none;" wfd-invisible="true"> </label>
                  <?php 
                  if($PSLampiranFoto != ''){
                    ?>
                    <button class="btn btn-danger btn-sm" id="hps_ada_lamp_ps" name="hps_ada_lamp_ps"><i class="fa fa-trash-o"></i></button>
                    <?php
                  }                  
                  ?>

                  <?php 
                  if($PSLampiranFoto != ''){
                    ?>                    
                    <a class="btn btn-info btn-sm" target="_blank" href="<?php echo base_url($PSLampiranFoto) ?>">Lihat Lampiran</a>
                    <?php
                  }                  
                  ?>
                  
                  </div>
                  <div id='lamp_hapus_ps'>
                  <label class="btn btn-danger btn-sm btn-lamp" id="btn-lampa_ps" data-original-title="" title="">Hapus Lampiran<button id="btn_hps_lamp_ps" style="display: none;" wfd-invisible="true"></button></label>
                  <?php 
                  if($PSLampiranFoto != ''){
                    ?>
                    <button class="btn btn-danger btn-sm" onclick="lihat_lampiran()"><i class="fa fa-trash-o"></i></button>
                    <?php
                  }                  
                  ?>

                  <?php 
                  if($PSLampiranFoto != ''){
                    ?>                    
                    <a class="btn btn-info btn-sm" target="_blank" href="<?php echo base_url($PSLampiranFoto) ?>">Lihat Lampiran</a>
                    <?php
                  }                  
                  ?>

                  </div>
                <label style="display: none;" class="btn btn-success btn-sm btn-lamp" id="btn-lampa_ps" data-original-title="" title="">Simpan Lampiran<input type="button"  class="button" id="but_upload" onclick="upload_lampiran()" style="display: none;margin-left:-1000;" wfd-invisible="true"></label>
                
              </form>
                
            </div>

            <div class="table-responsive">
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr style="background: #ddd;">
                    <th class="text-center">No.</th>
                    <th class="text-center">KO</th>
                    <th class="text-center">Supplier</th>
                    <th class="text-center">Kode Produk</th>
                    <th style="max-width: 280px;" class="text-center">Nama Produk</th>
                    <th class="text-center">Merk</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-center">Seri</th>
                    <th class="text-center">%1</th>
                    <th class="text-center">%2</th>
                    <th class="text-center">%3</th>
                    <th class="text-center">Disc Rp</th>
                    <th class="text-center">Qty SO</th>
                    <th class="text-center">Sdh Retur</th>
                    <th class="text-center">Sdh Kirim</th>
                    <th class="text-center">Qty PO</th>
                    <th class="text-center">Total</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>

          </div>

          <!-- tab 3 -->
          <div class="tab-pane" id="tab3">
            <legend>Shotcut</legend>
            <div class="form-group">
              <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("blrefpo?q=") ?>'+encodeURIComponent($('#PSANo').val()),'_blank');">Link BL / Pengakuan Pembelian</button>
              <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("blrefpo/create") ?>/'+$('#PSANo').val().replace('/','-'),'_blank');">Buat Baru : BL / Pengakuan Pembelian</button>
            </div>
          </div>
          <!-- end tab -->
        </div> <!-- konten -->
      </div>

    </div>
    <div class="box-footer">
    </div>
  </div>
</form>

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Produk</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus produk <strong><span id="hps_pd"></span></strong> dalam PO ini?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btnhapus" value="" onclick="hapus_pdpo_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";

  $(document).ready(function() {
    uppercase();
    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
    $(window).keydown(function(event){
      if(event.keyCode == 13) {
        event.preventDefault();
        return false;
      }
    });
  });

  var formHasChanged = false;
  var submitted = false;
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function () {
    window.onbeforeunload = function (e) {
      if (formHasChanged && !submitted) {
        var message = "You have not saved your changes.", e = e || window.event;
        if (e) {
          e.returnValue = message;
        }
        return message;
      }
    }
    $("form").submit(function() {
     submitted = true;
   });
  });

  $('input.currency').bind("keyup change",function (){
    rp = parseFloat($(this).val().replace(/[^0-9-.]/g,''));
    rp = isNaN(rp)?0:rp;
    b = $(this).val();
    if (b.substr(b.length - 1)!=".") {
      if ((rp % 1)<0) {
        $(this).val(rp.toLocaleString(locale, {minimumFractionDigits: 0}));
      } else {
        if (b.substr(b.length - 2)!=".0") {
          $(this).val(rp.toLocaleString(locale, {minimumFractionDigits: 0}));
        }
      }
    }
  });
  //var locale = navigator.language || navigator.userLanguage;
  var locale = "en-US";

  $("#booking").change(function(a) {
    $("#book_tgl").prop("disabled",!$(this).is(":checked"));
    if (!$(this).is(":checked")) {
      $("#book_tgl").val("");
    }
  });

  $('input').focus(function(){
    $(this).select();
  });

  $('#SaNm').autocomplete({
    serviceUrl: site+'sales/cari',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#SaANo').val(''+data.id);
      $('#SaNm').val(''+data.nama);
    }
  });
  $('#nama_sup').autocomplete({
    serviceUrl: site+'suplier/cari/non-konsinyasi',
    autoSelectFirst:true,
    width: '300px',
    onSelect: function (data){
      $('#id_sup').val(''+data.id);
      $('#nama_sup').val(''+data.nama);
      $('#sp_konsy').val(''+data.konsy);
    }
  });
  <?php if ($button=='Simpan' && $so!=""){ ?>
    get_id($('#SOANo').val());
  <?php } ?>
  <?php if ($button=='Simpan' && $so==""){ ?>
    get_id($('#SOANo').val());
    $('#modal_cari_so').modal('show');
  <?php } ?>

  <?php if ($button=='Update'): ?>
    tampil_pd_edit();
    function tampil_pd_edit() {
      PSANo = $('#PSANo').val();
      so  = $('#SOANo').val();
      $.ajax({
        url: site+"porefso/get_produk_po_edit",
        type: "post",
        data: { 'PSANo':PSANo, 'so':so }
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
        hitung_total_po();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  <?php endif ?>

  function get_id(so) {
    $.ajax({
      url: site+"porefso/get_porefso_id",
      type: "post",
      data: {
        'so':so
      }
    })
    .done(function (data){
      if (data=="") {
        reset_pd();
      } else {
        data = JSON.parse(data);
        $('#PSANo').val(data.PSANo);
        $('#csno').val(data.csno);
        $('#csnm').val(data.csnama);
        $('#csalamat').text(data.alamat);
        $('#po_ket').text(data.ket);
        $('#so_alamat').text(data.alamat);
        $('#so_ket').text(data.ket);
        $('#tgl_so').val(data.tgl);

        tampil_pd();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function refso(){
    $('#modal_cari_so').modal('show');
  }

  function pilih(tr) {
    td = $(tr).find('td');
    $('#SOANo').val($(td[6]).text());
    $('#SaANo').val($(td[7]).text());
    $('#csno').val($(tr).find("td>.csno").text());
    $('#csnm').val($(td[12]).text());
    $('#csalamat').text($(td[13]).text());
    $('#so_alamat').text($(td[13]).text());
    $('#so_ket').text($(td[9]).text());
    $('#tgl_so').val($(td[5]).text());
    so = $(td[6]).text();

    $.ajax({
      url: site+"porefso/get_porefso_id",
      type: "post",
      dataType: 'text',
      data: {
        'so':so
      }
    })
    .done(function (data){
      if (data=="") {
        reset_pd();
      } else {
        data = JSON.parse(data);
        $('#PSANo').val(data.PSANo);
        tampil_pd();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });

  };


  function tampil_pd() {
    PSANo = $('#SOANo').val();
    $.ajax({
      url: site+"porefso/get_produk_po",
      type: "post",
      data: {'PSANo':PSANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      hitung_total_po();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }


  var seq = 0;

  function tambah() {
    ko = $("#ko").val();
    pdano = $("#produk").val();
    pdnm  = $("#namaproduk").val();
    pdmr  = $("#merk").val();
    pdst  = $("#satuan").val();
    pdsr  = $("#seri").val();
    qty   = $("#qty").val();
    qtyso   = $("#qtyso").val();
    dis1  = $("#dis1").val();
    dis2  = $("#dis2").val();
    dis3  = $("#dis3").val();
    disrp = $("#disrp").val();
    total = $('#total').val();
    netc = $('#nett').val();
    plc = $('#pricelist').val();
    hpp = $('#harga').val().replace(/[^0-9-.]/g,'');
    nett  = parseFloat(netc.replace(/[^0-9-.]/g,''));
    pl = parseFloat(plc.replace(/[^0-9-.]/g,''));

    tr = $('#tbl_produk tbody tr.info');
    td = $(tr).find("td");
    tdqty = $(tr).find("td>.qty");
    tdqtypo = $(tr).find("td>.qtypo");
    qtykrm = $(tr).find("td>.qtykrm").val();
    cekqty= parseFloat(qtyso)-parseFloat(qtykrm);

    if (parseFloat(qty)>parseFloat(cekqty) && parseFloat(qty)>parseFloat(qtyso)) {
      showMsg("Peringatan","QTY Melebihi qty SO");
    }else if(parseFloat(qty) < $(tdqtypo).val()){
      showMsg("Peringatan","QTY Kurang Dari Sebelumnya");
    }else if($('#id_sup').val()==""){
      showMsg("Peringatan","Supplier Belum dipilih");  
    }else if(parseFloat(qty) <= 0){
      showMsg("Peringatan","QTY belum ada");
    }else if(ko=="Y"){
      showMsg("Peringatan","PO putus hanya dapat berisi produk putus.");
      reset_pd();
    }else{
      $(td[3]).html(pdano);
      $(td[4]).html(pdnm);
      $(td[5]).html(pdmr);
      $(td[6]).html(pdst );
      $(td[7]).html(pdsr);
      $(td[8]).html(dis1);
      $(td[9]).html(dis2);
      $(td[10]).html(dis3);
      $(td[11]).html(disrp);
      $(tdqty).html(qty);
      $(tdqtypo).val(qty);
      $(td[16]).html(total);
      $(tr).find("td>.pdseri").val(pdsr);
      $(tr).find("td>.nett").val(nett);
      $(tr).find("td>.hpp").val(hpp);
      $(tr).find("td>.dis1").val(dis1);
      $(tr).find("td>.dis2").val(dis2);
      $(tr).find("td>.dis3").val(dis3);
      $(tr).find("td>.disrp").val(disrp);
      hitung_total_po();
    }
  }

  function hitung_total_po(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[16]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#total_po").val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function edit_pdpo(a,s){
    seq = s;
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    ko = $($(tr).find("td")[1]).text();
    pdano = $($(tr).find("td")[3]).text();
    pdnm  = $($(tr).find("td")[4]).text();
    pdmr  = $($(tr).find("td")[5]).text();
    pdst  = $($(tr).find("td")[6]).text();
    pdsr  = $($(tr).find("td")[7]).text();
    dis1  = $($(tr).find("td")[8]).text();
    dis2  = $($(tr).find("td")[9]).text();
    dis3  = $($(tr).find("td")[10]).text();
    disrp = $($(tr).find("td")[11]).text();
    nett  = $($(tr).find("td>.nett")).val();
    pl    = $($(tr).find("td>.pl")).val();
    hbeli = $($(tr).find("td>.hpp")).val();
    hrgso = $($(tr).find("td>.hrgso")).val();
    qty   = $($(tr).find("td")[12]).text();
    qtypo = $($(tr).find("td")[15]).text();
    total = $($(tr).find("td")[16]).text();
    seq   = $($(tr).find("td>.seq")).val();

    $("#ko").val(ko);
    $("#fml").val(fml);
    $("#seq").val(seq);
    $("#produk").val(pdano);
    $("#namaproduk").val(pdnm);
    $("#merk").val(pdmr);
    $("#satuan").val(pdst);
    $("#seri").val(pdsr);
    $("#qtyso").val(qty);
    $("#qty").val(qtypo.trim());
    $("#dis1").val(dis1);
    $("#dis2").val(dis2);
    $("#dis3").val(dis3);
    $("#disrp").val(disrp);
    $('#total').val(total);
    $('#hrgso').val(parseFloat(hrgso).toLocaleString(locale, {minimumFractionDigits: 2}));
    $('#nett').val(parseFloat(nett).toLocaleString(locale, {minimumFractionDigits: 2}));
    $('#pricelist').val(parseFloat(pl).toLocaleString(locale, {minimumFractionDigits: 2}));

    hpp = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));
    hpp = hpp*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));
    hpp = hpp*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));
    hpp = hpp*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));

    $('#harga').val(parseFloat(hpp).toLocaleString(locale, {minimumFractionDigits: 2}));
    $('#qty').focus();
  }

  function hapus_pdpo(a){
    pdno = $($(a).closest('tr').find("td")[2]).text();
    pdnm = $($(a).closest('tr').find("td")[3]).text();

    $('#modalHapus #hps_pd').text(pdno+' - '+pdnm);
    $('#modalHapus').modal('show');
    $('#modalHapus #btnhapus').val(pdno);
  }

  function hapus_pdpo_y(pdno){
    PSANo = $('#PSANo').val();
    pd = $('#modalHapus #hps_pd').text();
    $.ajax({
      url: site+"porefso/hapus_pdpo",
      type: "post",
      data: {'PSANo':PSANo, 'PdANo':pdno}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      $(".sp").show();
      $("#modalHapus").modal("hide");
      hitung_total_po();
      toast("Produk <strong>"+pd+"</strong> berhasil dihapus pada PO Ref SO ini");
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }


  function hitung(){
    hrg   = parseFloat($("#harga").val().replace(/[^0-9-.]/g,''));
    dis1  = parseFloat($("#dis1").val());
    dis2  = parseFloat($("#dis2").val());
    dis3  = parseFloat($("#dis3").val());
    disrp = parseFloat($("#disrp").val().replace(/[^0-9-.]/g,''));
    qty   = parseFloat($("#qty").val());
    hrg   = isNaN(hrg)?0:hrg;
    dis1  = isNaN(dis1)?0:dis1;
    dis2  = isNaN(dis2)?0:dis2;
    dis3  = isNaN(dis3)?0:dis3;
    disrp = isNaN(disrp)?0:disrp;
    qty   = isNaN(qty)?0:qty;

    hdis1 = hrg - (dis1*hrg/100);
    hdis2 = hdis1 - (dis2*hdis1/100);
    hdis3 = hdis2 - (dis3*hdis2/100);
    nett  = hdis3 - disrp;
    total = nett*qty;
    $('#nett').val(nett.toLocaleString(locale, {minimumFractionDigits: 2}));
    $('#total').val(total.toLocaleString(locale, {minimumFractionDigits: 2}));

  }

  function hitung_dis() {
    hitung();
    nett = parseFloat($('#nett').val().replace(/[^0-9-.]/g,''));
    hrg  = parseFloat($("#harga").val().replace(/[^0-9-.]/g,''));
    dis1 = (hrg-nett)*100/hrg;
    $("#dis1").val(dis1.toLocaleString(locale, {minimumFractionDigits: 2}));
    $("#dis2").val("0");
    $("#dis3").val("0");
    $("#disrp").val("0");
  }

  function reset_pd() {
    $('#produk').val('');
    $('#qty').val('');
    $('#seri').val('');
    $('#namaproduk').val('');
    $('#merk').val('');
    $('#satuan').val('');
    $('#disrp').val('0');
    $('#dis1').val('0');
    $('#dis2').val('0');
    $('#dis3').val('0');
    $('#total').val('0');
    $('#nett').val('0');
    $('#harga').val('0');
    $('#hrgso').val('0');
    $('#pricelist').val('0');
    tampil_pd();
  }

  $(document).ready(function(){
    hide_lamps();
  });
  
  function hide_lamps(){
      $('#lamp_hapus_ps').hide();
    }

    $('.uploadLampiran_ps').change(function(){
      $("#lamp_awal_ps").hide('1000');
      $('#lamp_hapus_ps').show('1000');
      $('#cek_btn_lamp_ps').val('up');
      let exc = $('#file').val().split('.');
      $('#cek_ext_lamp').val(exc[1]);
    })

    

    $('#btn_hps_lamp_ps').click(function(){
      event.preventDefault();
      $('.uploadLampiran_ps').val('');
      $('#lamp_hapus_ps').hide('1000');
      $("#lamp_awal_ps").show('1000');
      $('#cek_btn_lamp_ps').val('hps');
    })

    

    $('#hps_ada_lamp_ps').click(function(){
        event.preventDefault();
        $('#lbl-lamp-awal_ps').removeClass('btn-default').addClass('btn-default');
        $('#lbl-lamp-awal_ps').html('');
        $('#lbl-lamp-awal_ps').append('Upload Lampiran <input type="file" id="file" name="file" class="uploadLampiran_ps" style="display: none;" wfd-invisible="true">');
        $('#cek_btn_lamp_ps').val('hps');        
    })

</script>
