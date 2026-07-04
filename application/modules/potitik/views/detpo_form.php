<form method="POST" action="<?php echo site_url('po/create_action') ?>">
  <div class="box box-primary">
    <div class="box-header">
      <input type="hidden" name="btn" value="<?php echo $button ?>">
      <input type="hidden" name="cek_ext_lamp" id="cek_ext_lamp" value="">
      <?php if ($button=="Update"): ?>
        <p class="pull-right" style="max-width: 100%"><i class="fa fa-info-circle"></i> Catatan : Syarat penagihan ke <strong><u>Finance</u></strong> harap membawa <strong>Invoice/Faktur Asli, Surat Jalan Asli / Faktur Pajak Copy</strong></p>
      <?php endif ?>
      <?php 
      $locked = ($POLock=="Y"?"":"display:none;");
      if ($POLock=="Y") {
        echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
      } else {
        echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
      }
      ?>
      <button type="button" id="btnstslock" value="<?php echo $POLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
    </div>
    <div class="box-header with-border" style="background: #f9f9f9;box-shadow: 0px 3px 9px -5px #000;">
      <div class="row" style="margin: 0">
        <div class="col-md-6">
          <input maxlength="15" placeholder="Scan/Input No. Request PO" type="text" name="RPANo" id="RPANo" class="bg-black form-control input-lg" />
        </div>
      </div>
    </div>
    <div class="box-body form-horizontal">
      <div class="row">
        <div class="col-md-10">
          <div class="form-group col-sm-4">
            <label class="col-md-4 control-label text-left" style="margin-right: -14px;">PO .#</label>
            <div class="col-md-8">
              <input type="text" class="form-control input-sm" readonly name="POANo" id="POANo" placeholder="AUTO" value="<?php echo $POANo ?>" />
            </div>
          </div>
          <div class="form-group col-sm-1">
            <label class="checkbox-inline">
              <input type="checkbox" onclick="hitung()" readonly name="pajangan" id="pajangan" value="<?php echo $POstPj==""?"N":"Y" ?>" <?php echo $POstPj=="Y"?"checked":"" ?> /> Pajangan
            </label>
          </div>
          <div class="form-group col-sm-4">
            <label class="col-md-3 control-label text-left">Tanggal</label>
            <div class="col-md-9">
              <input type="text" class="form-control input-sm date date2" required name="po_tgl" id="po_tgl" placeholder="Tanggal" value="<?php echo $POTgl ?>" />
            </div>
          </div>
          <div class="form-group col-md-3">
            <label class="col-md-3 control-label text-left">Status</label>
            <div class="col-md-9">
              <input type="text" readonly class="form-control input-sm sts" name="po_status" id="po_status" value="<?php echo $status_bm ?>">
            </div>
          </div>
        </div>
        <div class="col-md-10">
          <div class="form-group col-md-9">
            <div class="col-md-6">
              <label class="col-md-3 control-label text-left">Supplier</label>
              <div class="col-md-9">
                <input type="text" readonly class="form-control input-sm required" required name="id_sup" id="id_sup" value="<?php echo $SpANo ?>" autocomplete="off">
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <input required type="text" class="form-control input-sm required" name="nama_sup" id="nama_sup" placeholder="Ketik nama Supplier" value="<?php echo $SpNm ?>">
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#id_sup').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <input type="hidden" name="po_konsy" id="sp_konsy" value="<?php echo $POKonsy ?>">
          </div>
          <div class="form-group col-md-3">
            <label class="col-md-3 control-label text-left">Total</label>
            <div class="input-group">
              <span class="input-group-addon">Rp</span>
              <input type="text" id="total_po" readonly class="form-control input-sm text-right" name="po_total" id="po_total" >
            </div>
<?php
if($POAlsnLU!=''){  
?>
<div class="form-group">
          <label class="col-sm-3 control-label text-left">Alasan Lock / Unlock</label>
              <div class="col-sm-9">
              <textarea class="form-control input-sm" name="po_alsnLU" id="po_alsnLU" readonly rows="3"><?php echo $POAlsnLU ?></textarea>
              </div>
        </div>
<?php } ?>
          </div>
        </div>
      </div>
      <div class="nav-tabs-custom" id="po_tab">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li class=""><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
          <?php if ($button!="Simpan"): ?>
            <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
          <?php endif ?>
        </ul>
        <div class="tab-content">
          <!-- /.tab-pane -->
          <div class="tab-pane row active" style="margin: 0" id="tab1">
            <div class="col-md-6">
              <b>Keterangan PO</b>
              <div class="form-group">
                <label class="checkbox-inline"><input type="checkbox" name="memo" id="memo" value="<?php echo $POstPj==""?"N":"Y" ?>" <?php echo $POstMemo=="Y"?"checked":"" ?> /> Memo</label>
                <label class="checkbox-inline form-inline">
                  <input type="checkbox" name="booking" id="booking" value="1" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"checked":"" ?> style="margin-top:12px;"> 
                  Booking: <input type="text" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"":"disabled" ?> name="po_book_tgl" id="book_tgl" class="form-control input-sm date" placeholder="Tanggal Booking" value="<?php echo $POBookTgl!='//'?$POBookTgl:"" ?>">
                </label>
              </div>
              <div class="form-group">
                <label class="col-md-3 control-label text-left">Sales</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <div class="input-group-btn" style="min-width:200px">
                      <input type="text" class="form-control input-sm " required name="SaANo" value="<?php echo $SaANo!=NULL?$SaANo:'' ?>" placeholder="ID/Nama Sales" id="SaANo">
                    </div>
                    <input type="text" class="form-control input-sm" name="SaNm" value="<?php echo $SaANo!=NULL?$SaNm:'' ?>" id="SaNm" readonly>
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("sales/read") ?>/'+$('#SaANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-3 control-label text-left">Gudang</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <div class="input-group-btn" style="min-width:200px">
                      <input type="text" class="form-control input-sm " required name="GdKd" value="<?php echo $GdKd!=NULL?$GdKd:'' ?>" placeholder="ID/Nama Gudang" id="GdKd">
                    </div>
                    <input type="text" class="form-control input-sm" name="gdnama" value="<?php echo $GdKd!=NULL?$GdNm:'' ?>" id="GdNama" readonly>
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Gudang"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                  <input type="hidden" name="GdANo" id="GdANo" value="<?php echo $GdANo ?>">
                </div>
              </div>
              <div class="form-group">
               <label class="col-md-3 control-label text-left">Alamat</label>
               <div class="col-sm-9">
                 <textarea class="form-control input-sm" name="po_alamat" required id="gdalamat" rows="3"><?php echo $POAlmt ?></textarea>
               </div>
             </div>
             <div class="form-group">
              <label class="col-md-3 control-label text-left">Sopir</label>
              <div class="col-sm-9">
                <input type="text" class="form-control input-sm" name="po_sopir" id="po_sopir"  value="<?php echo $POSopir ?>" />
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
             <label class="col-md-3 control-label text-left">Ket Nomor SO</label>
             <div class="col-sm-9">
               <input class="form-control input-sm" name="po_ketso" value="<?php echo $POKetRefSO ?>">
             </div>
           </div>
           <div class="form-group">
            <label class="col-md-3 control-label text-left">Keterangan</label>
            <div class="col-sm-9">
              <textarea class="form-control input-sm" name="po_ket" required rows="3"><?php echo $POKet ?></textarea>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-3 control-label text-left">Tag</label>
            <div class="col-md-9">
              <input type="text" class="form-control input-sm" name="po_tag" id="po_tag" placeholder="Tag" value="<?php echo $POTag ?>" />
            </div>
          </div>
          <div class="form-group so-kom">
            <label class="col-sm-3 control-label text-left">Stat</label>
            <div class="col-sm-9">
              <select class="form-control input-sm text-right" name="POStat" id="POStat">
                <option value="URGENT" <?=$POStat=='URGENT' ? 'selected' : '' ?> >URGENT</option>
                <option value="STOK" <?=$POStat=='STOK' ? 'selected' : '' ?> >STOK</option>
                <option value="INDEN" <?=$POStat=='INDEN' ? 'selected' : '' ?> >INDEN</option>
                <option value="FREE" <?=$POStat=='FREE' ? 'selected' : '' ?> >FREE</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <!-- /.tab-pane -->
      <div class="tab-pane row" style="margin: 0" id="tab2">
        <legend>Detail Produk </legend>
        <div class="panel-action" style="width: 50px;
        display: block;
        height: 120px;
        background: #eee;
        padding: 2px;
        float: left;">
        <button type="button" onclick="reset_pd()" class="btn btn-default btn-block btn-sm" title="Refresh"><i class="fa fa-plus-circle "></i></button>
        <button type="button" onclick="tambah()" id="bt-simpan-pd" class="btn btn-default btn-block btn-sm" title="Tambah Produk" style="color: #219c64;"><i class="fa fa-check "></i></button>
      </div>
      <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>Produk : </strong></span>
            <div class="input-group-btn">
              <button type="button" onclick="cari_produk()" class="btn btn-default btn-sm protect-pd" title="Link Produk"><i class="fa fa-search"></i></button>
            </div>
            <input style="width: 30%" type="search" readonly class="form-control input-sm" name="produk" id="produk" autocomplete="off">
            <input style="width: 30%" type="search" readonly="" class="form-control input-sm" name="namaproduk" id="namaproduk">
            <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="merk" id="merk">
            <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="satuan" id="satuan">
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo base_url('produk') ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>QTY : </strong></span>
            <input placeholder="Qty" onKeydown="Javascript: if (event.keyCode==13) tambah_produk_cek();" onchange="hitung()" onkeyup="hitung()" type="text" class="form-control input-sm enter protect-pd" name="qty" id="qty"/>
            <span class="input-group-addon"><strong>Seri : </strong></span>
            <input type="text" class="form-control input-sm protect-pd" name="seri" id="seri" style="width: 130px">
            <span class="input-group-addon"><strong>Harga Rp : </strong></span>
            <input type="text" name="hrg_beli" onchange="hitung()" onkeyup="hitung()" id="hrg_beli" style="width: 130px" class="form-control input-sm currency text-right protect-pd" value="0">
            <input type="hidden" name="qtybm" id="qtybm" value="0">
            <input type="hidden" name="hjknet" id="hjknet" value="0">
            <input type="hidden" name="pdfml" id="pdfml" value="N">
            <input type="hidden" name="inseq" id="inseq" value="0">
            <span class="input-group-addon"><strong>Disc. : </strong></span>
           <input type="text" max="100" name="dis1" onkeypress="return validateNumber(event)" onchange="hitung()" onkeyup="hitung()" id="dis1" class="form-control input-sm" value="0">
            <span class="input-group-addon" style="background: #eeeeee;border: none;">%</span>
            <input type="text" max="100" name="dis2" onkeypress="return validateNumber(event)" onchange="hitung()" onkeyup="hitung()" id="dis2" class="form-control input-sm" value="0">
            <span class="input-group-addon" style="background: #eeeeee;border: none;">%</span>
            <input type="text" max="100" name="dis3" onkeypress="return validateNumber(event)" onchange="hitung()" onkeyup="hitung()" id="dis3" class="form-control input-sm" value="0">
            <span class="input-group-addon" style="background: #eeeeee;border: none;">% + Rp</span>
            <input type="text" name="disrp" onchange="hitung()" onkeyup="hitung()" id="disrp" class="form-control input-sm currency protect-pd" value="0">
          </div>
        </div>
      </div>
      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><strong>DPP : </strong></span>
          <input type="text" name="dpp" id="dpp" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
          <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>
          <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
          <span class="input-group-addon"><strong>Pricelist Rp : </strong></span>
          <input type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">
          <span class="input-group-addon"><strong>Nett Rp : </strong></span>
          <input type="text" name="nett" id="nett" readonly onchange="hitung_dis()" onkeyup="hitung_dis()" class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
        </div>
      </div>
      <div class="form-group">
           <form method="post" action="" enctype="multipart/form-data" id="myform">
                    <input type="hidden" class="form-control input-sm"  name="po_lampiran" id="po_lampiran" placeholder="AUTO" value="<?php echo $POANo ?>" />
                    <input type="text" class="form-control input-sm date date2" required name="po_tgl_lam" id="po_tgl_lam" style="display: none;" placeholder="Tanggal" value="<?php echo $POTgl ?>" />
                      <?php 
                      if($POLampiranFoto != ''){
                        $clsLamp = 'class="btn btn-default btn-sm btn-lamp label-lamp"';
                        $lblLamp = 'Ada Lampiran';
                        $typLamp = 'type="file"';
                        $ck = 'ada';
                      }else{
                        $clsLamp = 'class="btn btn-default btn-sm btn-lamp label-lamp"';
                        $lblLamp = 'Upload Lampiran';
                        $typLamp = 'type="file"';
                        $ck = 'up';
                      }
                      ?>
                      <input type="hidden" id="cek_btn_lamp" name="cek_btn_lamp" value="<?= $ck ?>">
                      <input type="hidden" id="lamp_new_val" name="lamp_new_val" value="def_lamp">
                      <div id='lamp_awal'>
                      <label class="btn btn-default btn-sm btn-lamp label-lamp" id="lbl-lamp-awal" data-original-title="" title=""><?= $lblLamp ?><input type="file" id="file" name="file" class="uploadLampiran" style="display: none;" wfd-invisible="true"> </label>
                      <?php 
                      if($POLampiranFoto != ''){
                        ?>
                        <button class="btn btn-danger btn-sm" id="hps_ada_lamp" name="hps_ada_lamp"><i class="fa fa-trash-o"></i></button>
                        <?php
                      }
                      ?>
                      <?php 
                      if($POLampiranFoto != ''){
                        ?>
                        <a class="btn btn-info btn-sm" target="_blank" href="<?php echo base_url($POLampiranFoto) ?>">Lihat Lampiran</a>
                        <?php
                      }
                      ?>
                      </div>
                      <div id='lamp_hapus'>
                      <label class="btn btn-danger btn-sm btn-lamp" id="btn-lampa" data-original-title="" title="">Hapus Lampiran<button id="btn_hps_lamp" style="display: none;" wfd-invisible="true"></button></label>
                      <?php 
                      if($POLampiranFoto != ''){
                        ?>
                        <button class="btn btn-danger btn-sm" onclick="lihat_lampiran()"><i class="fa fa-trash-o"></i></button>
                        <?php
                      }
                      ?>
                      <?php 
                      if($POLampiranFoto != ''){
                        ?>
                        <a class="btn btn-info btn-sm" target="_blank" href="<?php echo base_url($POLampiranFoto) ?>">Lihat Lampiran</a>
                        <?php
                      }
                      ?>
                      </div>
                    <label style="display: none;" class="btn btn-success btn-sm btn-lamp" id="btn-lampa" data-original-title="" title="">Simpan Lampiran<input type="button"  class="button" id="but_upload" onclick="upload_lampiran()" style="display: none;margin-left:-1000;" wfd-invisible="true"></label>
          </form>
        </div>
      <div style="margin-top:15px;">
        <div class="table-responsive">
          <table class="table table-bordered " id="tbl_produk">
            <thead>
              <tr>
                <th class="text-center" width="30">No.</th>
                <th class="text-center">Aksi</th>
                <th class="text-center">Formula</th>
                <th class="text-center">Kode Produk</th>
                <th class="text-center">Nama Produk</th>
                <th class="text-center">Merk</th>
                <th class="text-center">Satuan</th>
                <th class="text-center">Seri</th>
                <th class="text-center">%1</th>
                <th class="text-center">%2</th>
                <th class="text-center">%3</th>
                <th class="text-center">Disc Rp</th>
                <th class="text-center">Nett</th>
                <th class="text-center">Qty</th>
                <th class="text-center">BM</th>
                <th class="text-center">Total</th>
                <th class="text-center">SJ</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <!--tab 3-->
    <div class="tab-pane row" style="margin: 0" id="tab3">
      <legend>Shortcut</legend>
      <div class="form-group">
        <button type="button" class="btn btn-danger" onclick="javascript:window.open('<!?php echo site_url("bmrefpo?q=") ?>'+encodeURIComponent($('#POANo').val()),'_blank');">Link BM</button>
        <!--button type="button" class="btn btn-danger" onclick="javascript:window.open('<!?php echo site_url("bmrefpo/create") ?>/'+$('#POANo').val().replace('/','-'),'_blank');">Buat Baru : BM / Barang Masuk</button>
      </div>
    </div-->
    <!-- end tab-->
  </div> <konten>
</div>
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
          <input type="hidden" name="hpspdseri" id="hpspdseri" value="">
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
  $(function() {
    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button" ){
          e.preventDefault();
          return false;
        }
      }
    });
    $('#RPANo').focus()
  });
  $(document).ready(function(){
    hide_lamps();
  })
  var formHasChanged = false;
  var submitted = false;
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function () {
    uppercase();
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
  //var locale = navigator.language || navigator.userLanguage;
  var locale = "en-US";
  function init() {
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else
          return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 0});
      });
    });
  }
  $("#booking").change(function(a) {
    $("#book_tgl").prop("disabled",!$(this).is(":checked"));
    if (!$(this).is(":checked")) {
      $("#book_tgl").val("");
    }
  });
  tampil_pd();
  init();
  $('input').focus(function(){
    $(this).select();
  });
  $('#SaANo').autocomplete({
    serviceUrl: site+'sales/cari',
    autoSelectFirst:true,
    width:'250px',
    onSelect: function (data){
      $('#SaANo').val(''+data.id);
      $('#SaNm').val(''+data.nama);
    }
  });
  $('#GdKd').autocomplete({
    serviceUrl: site+'gudang/cari',
    autoSelectFirst:true,
    width:'250px',
    onSelect: function (data){
      $('#GdANo').val(''+data.id);
      $('#GdKd').val(''+data.kode);
      $('#GdNama').val(''+data.nama);
      $('#gdalamat').text(''+data.alamat);
    }
  });
  $('#nama_sup').autocomplete({
    serviceUrl: site+'suplier/cari/konsinyasi',
    autoSelectFirst:true,
    width: '300px',
    onSelect: function (data){
      $('#id_sup').val(''+data.id);
      sup = data.id;
      pkp = data.SpPKP;
      $('#nama_sup').val(''+data.nama);
      $('#sp_konsy').val(''+data.konsy);
      if (pkp.trim()=="Y") {
        $('#pajangan').prop('checked',true);
      }else{
        $('#pajangan').removeAttr('checked');
      }
    }
  });
  function cek_promo(PdANo,merk){
    $.ajax({
      url: site+"potitik/cek_promo",
      type: "post",
      data: {'PdANo':PdANo, 'merk':merk}
    })
    .done(function (data){
      var obj = JSON.parse(data);
      if (obj[0].DcInclHPP=="Y") {
        hrg   = parseFloat($('#pricelist').val().replace(/[^0-9-.]/g,''));
        dishpp1  = parseFloat(obj[0].DcHPP1);
        dishpp2  = parseFloat(obj[0].DcHPP2);
        dishpp3  = parseFloat(obj[0].DcHPP3);
        disrphpp = parseFloat(obj[0].DcHPPRp);
        dishpp1  = isNaN(dishpp1)?0:dishpp1;
        dishpp2  = isNaN(dishpp2)?0:dishpp2;
        dishpp3  = isNaN(dishpp3)?0:dishpp3;
        disrphpp = isNaN(disrphpp)?0:disrphpp;
        hppdis1 = hrg - (dishpp1*hrg/100);
        hppdis2 = hppdis1 - (dishpp2*hppdis1/100);
        hppdis3 = hppdis2 - (dishpp3*hppdis2/100);
        hpp  = hppdis3 - disrphpp;
        //$('#hrg_beli').val(parseFloat(obj[0].pl).toLocaleString(locale, {minimumFractionDigits: 0}));
        // $("#dis1").val(obj[0].DcHPP1);
        // $("#dis2").val(obj[0].DcHPP2);
        // $("#dis3").val(obj[0].DcHPP3);
        swal("Informasi Promo Produk","Terdapat setting promo untuk produk ini yaitu :\nPromo Discount #"+obj[0].dcano+" \nPeriode : "+obj[0].DcTgl1
          +" s.d. "+obj[0].DcTgl2+" \nKeterangan : "+obj[0].DcKet+" \n\nTermasuk Discount HPP : \nDisc. HPP : "+obj[0].DcHPP1+"% + "+obj[0].DcHPP2+"% + "+obj[0].DcHPP3+"%"+" \nPromo HPP : "+parseFloat(hpp).toLocaleString(locale, {minimumFractionDigits: 0})).then((value) => {
            $("#qty").focus();
          });;
        }
      })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }
  function pilih_produk(tr) {
    reset_pd();
    td = $(tr).find('td');
    $('#produk').val($(td[3]).text());  
    $('#namaproduk').val($(td[4]).text());  
    $('#satuan').val($(td[9]).text());  
    $('#merk').val($(td[7]).text());  
    $('#pdfml').val($(td[2]).text());
    $('#pricelist').val($(tr).find("td>.pl").val());  
    $('#dis1').val($(tr).find("td>.hpps1").val());
    $('#dis2').val($(tr).find("td>.hpps2").val());
    $('#dis3').val($(tr).find("td>.hpps3").val());
    $('#inseq').val(get_maxseq() + 1);
    $('#hrg_beli').val($(tr).find("td>.pl").val());
    hpp   = parseFloat($(tr).find("td>.hpp").val().replace(/[^0-9-.]/g,''));
    hpp   = isNaN(hpp)?0:hpp;
    pjk = $('#pajangan').is(":checked")?"true":"false";
    if (pjk=="true") {
      dpp = hpp - (hpp*1.1/100);
    }else{
      dpp = hpp;
    }
    $('#dpp').val(dpp.toLocaleString(locale, {minimumFractionDigits: 0}));
      //discount hpp
      cek_promo($(td[3]).text(),$(td[7]).text());
      hitung();
      $("#qty").focus();
    }
    function get_maxseq() {
      tr = $("#tbl_produk tbody tr");
      max = 0;
      for (var i = 0; i < tr.length; i++) {
        seq = parseFloat($(tr[i]).find(".seq").text());
        if (seq>max) {
          max = seq;
        }
      }
      return max;
    }
    function cekpm(){
      user = $('#modal_tdp #user').val();
      pass = $('#modal_tdp #pass').val();
      SOANo = $('#SOANo').val();
      $.ajax({
        url: site+"so/otorisasi_tdp",
        type: "post",
        data: {'user':user, 'pass':pass, 'SOANo':SOANo}
      })
      .done(function (data){
        $('#modal_tdp #pesan').text("");
        var obj = JSON.parse(data);
        $('#modal_tdp #pesan').text(obj[0].pesan);
        $('#modal_tdp #cek').text(obj[0].cek);
        $('#hpp').val('0');
        if (obj[0].akses=='aptdp') {
          $('#modal_tdp').modal('hide');
          $('#stts_limit').val("Y");
          acctdp = true;
          $('#btn_simpan').click();
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        console.log(jqXHR);
      });
    }
    var seq = 0;
    var ket = "i";
    var ket_byr = "i";
    function urut_seq() {
      tr = $("#tbl_produk tbody tr");
      for (var i = 0; i < tr.length; i++) {
        nmr = i+1;
        td = $(tr[i]).find("td");
        $(tr[i]).attr("onclick","edit_pdpo($(this),"+nmr+")");
        $(td[0]).html(nmr);
        $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
        $(tr[i]).find("input.inPdSeri").attr("name","PdSeri["+nmr+"]");
        $(tr[i]).find("input.indis1").attr("name","dis1["+nmr+"]");
        $(tr[i]).find("input.indis2").attr("name","dis2["+nmr+"]");
        $(tr[i]).find("input.indis3").attr("name","dis3["+nmr+"]");
        $(tr[i]).find("input.indisrp").attr("name","disrp["+nmr+"]");
        $(tr[i]).find("input.innett").attr("name","nett["+nmr+"]");
        $(tr[i]).find("input.inDPOQty").attr("name","DPOQty["+nmr+"]");
        $(tr[i]).find("input.inhpp").attr("name","hpp["+nmr+"]");
        $(tr[i]).find("input.inqtybm").attr("name","qtybm["+nmr+"]");
      }
    }
    function tambah_produk_cek() {
      $('.has-error').removeClass("has-error");
      PdANo = $('#produk').val();
      pdnama = $('#namaproduk').val();
      DPOQty = $('#qty').val();
      qtybm = $('#qtybm').val();
      hpp_valid_cek = $('#hrg_beli').val();
      akses = "<?php echo $button ?>";
      DPOQty = isNaN(parseFloat(DPOQty))?0:parseFloat(DPOQty);
      if (pdnama.trim()=="" || PdANo.trim()=="") {
        act = function() {
          $('#produk').closest(".form-group").addClass("has-error");
          $('#produk').focus();
        }
        showMsg('Peringatan','Produk belum diisi',act);
      } else if(DPOQty<=0){
        act = function() {
          $('#qty').addClass("has-error");
          $('#qty').focus();
        }
        showMsg('Peringatan','QTY Produk belum diisi',act);
      } else if(parseFloat(DPOQty)<parseFloat(qtybm) && qtybm!="0"){
        showMsg('Peringatan','QTY PO Kurang Dari Qty BM',act);
      } else if(parseFloat(DPOQty)>parseFloat(qtybm) && qtybm!="0"){
        showMsg('Peringatan','QTY PO Melebihi Qty BM',act);
      } else if(parseFloat(hpp_valid_cek) <= 0){
        showMsg('Peringatan','HPP tidak boleh 0');
      } else{
      // valid data dan simpan
      seq++;
      PdFml = $("#pdfml").val();
      merk  = $('#merk').val();
      PdSeri = $('#seri').val();
      dis1 = $('#dis1').val();
      dis2 = $('#dis2').val();
      dis3 = $('#dis3').val();
      disrp = $('#disrp').val();
      nett = $('#nett').val();
      hpl = $('#pricelist').val();
      qtybm = $('#qtybm').val();
      hpp = $('#hrg_beli').val();
      satuan = $("#satuan").val();
      total = $("#total").val();
      pjk = $('#pajangan').is(":checked")?"true":"false";
      inseq = $("#inseq").val();
      if (pjk=="true") {
        dpp = $('#dpp').val();
      }else{
        dpp = 0;
      }
      if (PdFml=="Y") {
        $.ajax({
          url: site+"potitik/get_formula",
          type: "post",
          data: {'id':PdANo,'harga':nett,'seq':seq, 'inseq':inseq,'qty':DPOQty, 'akses':akses}
        })
        .done(function (data){
          $("#tbl_produk tbody").append(data);
          reset_pd();
          hitung_total_po();
          urut_seq();
          seq = $("#tbl_produk tbody>tr").length;
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
        // simpan produk biasa
      } else {
        tdo = '<tr onclick="edit_pdpo($(this),'+seq+')">';
        td =  '<td class="text-center">'+seq+'</td>'+
        '<td class="text-center">'+
        '<a href="javascript:void(0);" title="Hapus Produk PO" '+
        'onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+
        '<td class="text-center">'+PdFml+'</td>'+
        '<td class="text-center">'+PdANo+'</td>'+
        '<td>'+pdnama+'</td>'+
        '<td>'+merk+'</td>'+
        '<td class="text-center">'+satuan+'</td>'+
        '<td>'+PdSeri+'</td>'+
        '<td class="text-center">'+dis1+'</td>'+
        '<td class="text-center">'+dis2+'</td>'+
        '<td class="text-center">'+dis3+'</td>'+
        '<td class="text-center">'+disrp+'</td>'+
        '<td class="text-right">'+
        '<span class="nett">'+nett+'</span>'+
        '<span class="pl" style="display:none">'+hpl+'</span>'+
        '<span class="hdpp" style="display:none">'+dpp+'</span>'+
        '<span class="seq" style="display:none">'+seq+'</span>'+
        '<input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+PdANo+'">'+
        '<input type="hidden" class="inPdSeri" name="PdSeri['+seq+']" value="'+PdSeri+'">'+
        '<input type="hidden" class="indis1" name="dis1['+seq+']" value="'+dis1+'">'+
        '<input type="hidden" class="indis2" name="dis2['+seq+']" value="'+dis2+'">'+
        '<input type="hidden" class="indis3" name="dis3['+seq+']" value="'+dis3+'">'+
        '<input type="hidden" class="indisrp" name="disrp['+seq+']" value="'+disrp+'">'+
        '<input type="hidden" class="indpp" name="dpp['+seq+']" value="'+dpp+'">'+
        '<input type="hidden" class="innett" name="nett['+seq+']" value="'+nett+'">'+
        '<input type="hidden" class="inDPOQty" name="DPOQty['+seq+']" value="'+DPOQty+'">'+
        '<input type="hidden" class="inqtybm" name="qtybm['+seq+']" value="'+qtybm+'">'+
        '<input type="hidden" class="inhpp" name="hpp['+seq+']" value="'+hpp+'">'+
        '<input type="hidden" class="inseq" name="inseq['+seq+']" value="'+inseq+'">'+
        '</td>'+
        '<td class="text-right">'+DPOQty+'</span></td>'+
        '<td class="text-right">0</span></td>'+
        '<td class="text-right text-bold">'+total+'</td>'+
        '<td class="text-right"></span></td>';
        tdc = '</tr>';
        if (ket=="i") {
          $("#tbl_produk tbody").append(tdo+td+tdc);
        } else if (ket=="u") {
          tr = $("#tbl_produk tbody tr.info");
          $(tr).html(td);
          ket ="i";
          $("#produk").removeAttr("disabled");
        }
        reset_pd();
        hitung_total_po();
        urut_seq();
      }
    }
  }
  function urut_seq() {
    tr = $("#tbl_produk tbody tr");
    for (var i = 0; i < tr.length; i++) {
      nmr = i+1;
      td = $(tr[i]).find("td");
      $(tr[i]).attr("onclick","edit_pdpo($(this),"+nmr+")");
      $(td[0]).html(nmr);
      $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
      $(tr[i]).find("input.inPdSeri").attr("name","PdSeri["+nmr+"]");
      $(tr[i]).find("input.indis1").attr("name","dis1["+nmr+"]");
      $(tr[i]).find("input.indis2").attr("name","dis2["+nmr+"]");
      $(tr[i]).find("input.indis3").attr("name","dis3["+nmr+"]");
      $(tr[i]).find("input.indisrp").attr("name","disrp["+nmr+"]");
      $(tr[i]).find("input.innett").attr("name","nett["+nmr+"]");
      $(tr[i]).find("input.indpp").attr("name","dpp["+nmr+"]");
      $(tr[i]).find("input.inDPOQty").attr("name","DPOQty["+nmr+"]");
      $(tr[i]).find("input.inhpp").attr("name","hpp["+nmr+"]");
      $(tr[i]).find("input.inqtybm").attr("name","qtybm["+nmr+"]");
      $(tr[i]).find("input.inseq").attr("name","inseq["+nmr+"]");
    }
  }
  function tambah() {
    tambah_produk_cek();
  }
  function tampil_pd() {
    POANo = $('#POANo').val();
    $.ajax({
      url: site+"potitik/get_produk_po",
      type: "post",
      data: {'POANo':POANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      $(".sp").show();
      hitung_total_po();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }
  function hitung_total_po(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[15]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#total_po").val(total.toLocaleString(locale, {minimumFractionDigits: 0}));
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
    pdsr  = $($(tr).find("td")[7]).text();
    dis1  = $($(tr).find("td")[8]).text();
    dis2  = $($(tr).find("td")[9]).text();
    dis3  = $($(tr).find("td")[10]).text();
    disrp = $($(tr).find("td")[11]).text();
    nett  = $($(tr).find("td>.nett")).text();
    dpp   = $($(tr).find("td>.hdpp")).text();
    pl = $($(tr).find("td>.pl")).text();
    qty   = $($(tr).find("td")[13]).text();
    qtybm   = $($(tr).find("td")[14]).text();
    total = $($(tr).find("td")[15]).text();
    inseq = $($(tr).find("td>.inseq")).val();
    if(parseInt(qtybm)>0) {
      $('.protect-pd').attr('disabled', true)
      $('#bt-simpan-pd').attr('onclick', 'msg_protect_pd()')
    } else {
      $('.protect-pd').removeAttr('disabled')
      $('#bt-simpan-pd').attr('onclick', 'tambah()')
    }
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
  function msg_protect_pd() {
    showMsg('Peringatan', 'Tidak dapat edit/hapus, sudah ada barang di BM')
  }
  function hapus_produk(a){
    qtybm  = $($(a).closest('tr').find("td>.inqtybm")).val();
    if (qtybm!="0") {
      showMsg('Peringatan', 'Tidak dapat edit/hapus, sudah ada barang di BM')
    }else{
      pdno = $($(a).closest('tr').find("td")[3]).text();
      pdnm = $($(a).closest('tr').find("td")[4]).text();
      seqhps  = $($(a).closest('tr').find("td>.seq")).text();
      swal({
        title: "Konfirmasi Hapus Produk",
        text: "Yakin hapus Produk "+pdno+" - "+pdnm+" dalam PO ini?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $(a).closest('tr').remove();
          reset_pd();
          hitung_total_po();
          urut_seq();
          ket ="i";
          swal("Produk "+pdno+" - "+pdnm+" berhasil dihapus.", {
            icon: "success",
          });
        } 
        reset_pd();
      });
    }
  }
  function hitung(){
    hrg   = parseFloat($("#hrg_beli").val().replace(/[^0-9-.]/g,''));
    dpp   = parseFloat($("#dpp").val().replace(/[^0-9-.]/g,''));
    dpp   = isNaN(dpp)?0:dpp;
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
    pjk = $('#pajangan').is(":checked")?"true":"false";
    setPpn = <?=getconfig("ppn")?>;
    if (pjk=="true") {
      hdis1 = hrg - (dis1*hrg/100);
      hdis2 = hdis1 - (dis2*hdis1/100);
      hdis3 = hdis2 - (dis3*hdis2/100);
      nett  = hdis3 - disrp;
      total = nett*qty;
      dpp = (nett/setPpn);
      $('#dpp').val(rp(dpp.toFixed(2)));
    }else{
      hdis1 = hrg - (dis1*hrg/100);
      hdis2 = hdis1 - (dis2*hdis1/100);
      hdis3 = hdis2 - (dis3*hdis2/100);
      nett  = hdis3 - disrp;
      total = nett*qty;
      dpp = 0;
      $('#dpp').val(rp(dpp.toFixed(2)));
    }
    $('#nett').val(nett.toLocaleString(locale, {minimumFractionDigits: 0}));
    $('#total').val(total.toLocaleString(locale, {minimumFractionDigits: 0}));
  }
  function hitung_dis() {
    nett = parseFloat($('#nett').val().replace(/[^0-9-.]/g,''));
    hrg  = parseFloat($("#hrg_beli").val().replace(/[^0-9-.]/g,''));
    dis1 = (hrg-nett)*100/hrg;
    $("#dis1").val(dis1.toLocaleString(locale, {minimumFractionDigits: 0}));
    $("#dis2").val("0");
    $("#dis3").val("0");
    $("#disrp").val("0");
  }
  function reset_pd() {
    ket = "i";
    $('#produk').val('');
    $('#qty').val('0');
    $('#seri').val('');
    $('#inseri').val('');
    $('#namaproduk').val('');
    $('#merk').val('');
    $('#satuan').val('');
    $('#disrp').val('0');
    $('#dis1').val('0');
    $('#dis2').val('0');
    $('#dis3').val('0');
    $('#total').val('0');
    $('#nett').val('0');
    $('#dpp').val('0');
    $('#pricelist').val('0');
    $('#hrg_beli').val('0');
    $('#produk').autocomplete('enable');
    $('.protect-pd').removeAttr('disabled')
    $('#bt-simpan-pd').attr('onclick', 'tambah()')
  }
  $('#RPANo').autocomplete({
    serviceUrl: site+'potitik/cari_rp',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#RPANo').val(data.id)
      $('#id_sup').val(data.SpANo)
      $('#nama_sup').val(data.SpNm)
      $('#SaANo').val(data.SaANo)
      $('#SaNm').val(data.SaNm)
      $('#GdKd').val(data.GdKd)
      $('#GdANo').val(data.GdANo)
      $('#GdNama').val(data.GdNm)
      $('#gdalamat').val(data.RPAlmt)
      $('#po_ket').val(data.RPKet)
      $('#po_tag').val(data.RPTag)
      tampil_pd_rp(data.id)
    }
  })
  function tampil_pd_rp(RPANo) {
    $.ajax({
      url: site+"po/get_produk_rp",
      type: "post",
      data: {'RPANo':RPANo}
    }).done(function (data){
      $("#tbl_produk tbody").html(data);
      $('.instok').remove()
      hitung_total_po();
    }).fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }
  function validateNumber(e) {
          const pattern = /^[0-9-.]$/;
          return pattern.test(e.key )
      }
      function hide_lamps(){
      $('#lamp_hapus').hide();
    }
    $('.uploadLampiran').change(function(){
      $("#lamp_awal").hide('1000');
      $('#lamp_hapus').show('1000');
      $('#cek_btn_lamp').val('up');
      let exc = $('#file').val().split('.');
      $('#cek_ext_lamp').val(exc[1]);
    })
    $('#btn_hps_lamp').click(function(){
      event.preventDefault();
      $('.uploadLampiran').val('');
      $('#lamp_hapus').hide('1000');
      $("#lamp_awal").show('1000');
      $('#cek_btn_lamp').val('hps');
    })
    $('#hps_ada_lamp').click(function(){
        event.preventDefault();
        $('#lbl-lamp-awal').removeClass('btn-default').addClass('btn-default');
        $('#lbl-lamp-awal').html('');
        $('#lbl-lamp-awal').append('Upload Lampiran <input type="file" id="file" name="file" class="uploadLampiran" style="display: none;" wfd-invisible="true">');
        $('#cek_btn_lamp').val('hps');
    })
</script>