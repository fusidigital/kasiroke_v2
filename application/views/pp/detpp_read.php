<style type="text/css">
  .input-group-addon {
    padding: 5px 5px;
    font-size: 12px;
  }
</style>
<form method="POST" action="<?php echo site_url('pp/create_action') ?>">
  <div class="box box-primary">
    <div class="box-header <?= $button!="Update"?"no-padding":"" ?>">
      <input type="hidden" name="btn" value="<?php echo $button ?>">
      <?php
      $locked = ($PPLock=="Y"?"":"display:none;");
      if ($PPLock=="Y") {
        echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
      } else {
        echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
      }
      ?>
      <button type="button" id="btnstslock" value="<?php echo $PPLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
    </div>
    <div class="box-body form-horizontal">
      <div class="row no-margin">
        <div class="form-group col-sm-5">
          <label class="col-sm-3 control-label text-left">No. Pengajuan #</label>
          <div class="col-sm-9">
            <input type="text" class="form-control input-sm" readonly name="POANo" id="POANo" placeholder="AUTO" value="<?php echo $PPANo ?>" />
          </div>
        </div>
        <div class="form-group col-sm-2">
          <label class="col-sm-5 control-label text-left">Tanggal</label>
          <div class="col-sm-7  ">
            <input type="text" class="form-control input-sm date date2" required name="po_tgl" id="po_tgl" placeholder="Tanggal" readonly value="<?php echo $PPTgl ?>" />
          </div>
        </div>
        <div class="col-sm-4 col-sm-offset-1">
          <div class="form-group">
            <label class="col-sm-3 control-label text-left text-red">Tgl Approve</label>
            <div class="col-sm-9">
            <div class="input-group" style="width: 100%">
              <div class="input-group-btn" style="width: 93px">
                <input type="text" name="poapptime" readonly class="form-control input-sm text-red" value="<?= $ppapptime ?>">
              </div>
              <input type="text" name="poappusr" readonly class="form-control input-sm text-red" value="<?= $ppappusr!=""?"Di Approve Oleh: ".$ppappusr:"" ?>">
            </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row no-margin">
        <div class="form-group col-sm-5">
          <label class="col-sm-3 control-label text-left">Sales / Gudang</label>
          <div class="col-sm-9">
            <!-- <div class="input-group"> -->
              <!-- <div class="input-group-btn" style="width: 100px; display: none;"> -->
                <input type="hidden" readonly class="form-control input-sm required" required name="saano" id="saano" readonly value="<?php echo $SaANo ?>" autocomplete="off">
              <!-- </div> -->
              <input required type="text" class="form-control input-sm required" name="sanm" id="sanm" placeholder="Ketik Nama Sales / Gudang" value="<?php echo $SaNm ?>">
              <!-- <div class="input-group-btn" style="display: none;">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#saano').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales"><i class="fa fa-link"></i></button>
              </div> -->
            <!-- </div> -->
          </div>
        </div>
        <div class="col-sm-3 col-sm-offset-4">
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Total</label>
            <div class="input-group">
              <span class="input-group-addon">Rp</span>
              <input type="text" id="total_po" readonly class="form-control input-sm text-right" name="po_total" id="po_total" >
            </div>
          </div>
        </div>
      </div>

      <div class="nav-tabs-custom" id="po_tab">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
          <?php if ($button!="Simpan"): ?>
            <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
          <?php endif ?>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active row" style="margin: 0; min-height: 251px;" id="tab1">
            <div class="form-group">
              <label class="control-label col-sm-1 text-left">Keterangan</label>
              <div class="col-sm-5">
                <textarea name="PPKet" readonly class="form-control" rows="5"></textarea>
              </div>
            </div>
          </div>
      <!-- /.tab-pane -->
      <div class="tab-pane row" style="margin: 0" id="tab2">
        <legend>Detail Produk </legend>
        <div class="panel-action" style="width: 50px;
        display: block;
        height: 110px;
        background: #eee;
        padding: 2px;
        float: left;">
        <button type="button" onclick="reset_pd()" class="btn btn-default btn-block btn-sm" title="Refresh"><i class="fa fa-file "></i></button>
        <button type="button" onclick="tambah()" class="btn btn-default btn-block btn-sm" title="Simpan Detail" style="color: #219c64;"><i class="fa fa-check "></i></button>
      </div>
      <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>Produk : </strong></span>
            <div class="input-group-btn">
              <button disabled type="button" onclick="cari_produk()" class="btn btn-default btn-sm" title="Link Produk" style="border-radius: 7px 0 0 7px;"><i class="fa fa-search"></i></button>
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
            <input placeholder="Qty" onKeydown="Javascript: if (event.keyCode==13) tambah_produk_cek();" readonly onchange="hitung()" onkeyup="hitung()" type="text" class="form-control input-sm enter" name="qty" id="qty"/>

            <span class="input-group-addon"><strong>Seri : </strong></span>
            <input type="text" class="form-control input-sm" name="seri" id="seri" style="margin-right: 80px;" readonly>
            <span class="input-group-addon"><strong>Pricelist : </strong></span>
            <input type="text" name="hrgawal" id="hrgawal" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1" style="width: 200px;" readonly>
            <input type="hidden" name="hjknet" id="hjknet" value="0">
            <input type="hidden" name="pdfml" id="pdfml" value="N">
            <input type="hidden" name="inseq" id="inseq" value="0">
            <span class="input-group-addon"><strong>Harga Promo : </strong></span>
            <input type="text" name="hrg_beli" onchange="hitung()" onkeyup="hitung()" id="hrg_beli" style="width: 200px" class="form-control input-sm currency text-right" value="0" readonly>
          </div>
        </div>
      </div>
      <div class="form-group">
        <div class="input-group">
          <span class="input-group-addon"><strong>Ket. : </strong></span>
          <input type="text" name="ppket" id="ppket" class="form-control input-sm" value="" placeholder="Keterangan Promo" style="width: 700px" readonly>
          <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>
          <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
        </div>
      </div>
      <div style="margin-top:15px;">
        <div class="table-responsive">
          <table class="table table-bordered " id="tbl_produk">
            <thead>
              <tr>
                <th class="text-center" width="30">No.</th>
                <th class="text-center">Aksi</th>
                <th class="text-center">Fml</th>
                <th class="text-center">R</th>
                <th class="text-center">Kode</th>
                <th class="text-center">Nama Produk</th>
                <th class="text-center">Merk</th>
                <th class="text-center">Satuan</th>
                <th class="text-center">Seri</th>
                <th class="text-center">Pricelist</th>
                <th class="text-center">Harga Promo</th>
                <th class="text-center">Qty</th>
                <th class="text-center">Total</th>
                <th class="text-center">Ket.</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- tab 3 -->
    <div class="tab-pane row" style="margin: 0" id="tab3">
      <legend>Shortcut</legend>
      <div class="form-group">

      </div>
    </div>
    <!-- end tab -->
  </div> <!-- konten -->
</div>

</div>

<div class="box-footer">
  <i>Terakhir diakses oleh : <strong><?= $PPLsUsrNm ?></strong> Pada <strong><?= last_tgl($PPLsUpd) ?></strong></i>
</div>
</div>
</form>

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
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){
          e.preventDefault();
          return false;
        }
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
  
  tampil_pd();
  init();
  $('input').focus(function(){
    $(this).select();
  });

  var seq = 0;
  function tampil_pd() {
    POANo = $('#POANo').val();
    $.ajax({
      url: site+"pp/get_produk_pp/read",
      type: "post",
      data: {'POANo':POANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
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
      hrg = $($(row[i]).find("td")[11]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#total_po").val(total.toLocaleString(locale, {minimumFractionDigits: 0}));
  }

  function edit_produk(a,s){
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
    hawal = $($(tr).find("td")[8]).text();
    hbeli = $($(tr).find("td>.inhpp")).val();
    pl    = $($(tr).find("td>.pl")).text();
    qty   = $($(tr).find("td")[10]).text();
    total = $($(tr).find("td")[11]).text();
    ppket = $($(tr).find("td>.inket")).val();
    inseq = $($(tr).find("td>.inseq")).val();

    $("#produk").val(pdano);
    $("#namaproduk").val(pdnm);
    $("#merk").val(pdmr);
    $("#satuan").val(pdst);
    $("#seri").val(pdsr);
    $("#inseri").val(pdsr);
    $("#qty").val(qty);
    $('#total').val(total);
    $('#hrgawal').val(hawal);
    $('#pricelist').val(pl);
    $('#hrg_beli').val(hbeli);
    $('#inseq').val(inseq);
    $('#ppket').val(ppket);
    hitung();
  }


  </script>