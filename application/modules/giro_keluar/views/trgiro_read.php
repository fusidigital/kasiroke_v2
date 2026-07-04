<style type="text/css">
p.text-center {
  padding: 7px;
}
button#btncair {
  margin: 5px;
}
</style>
<div class="box box-primary">
  <div class="box-header with-border">
    <?php 
    $locked = ($GiLock=="Y"?"":"display:none;");
    if ($GiLock=="Y") {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
    } else {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
    }
    ?>
    <button type="button" id="btnstslock" value="<?php echo $GiLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
  </div>

  <div class="box-body form-horizontal">
    <div class="form-group">
      <label class="control-label col-sm-3 text-left">Tanggal Terima Giro <?php echo form_error('GiTglTrans') ?></label>
      <div class="col-sm-5">
        <input readonly required type="text" class="form-control input-sm date" name="GiTglTrans" id="GiTglTrans" placeholder="Tanggal terima" value="<?php echo $GiTglTrans; ?>" />
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-sm-3 text-left">Tanggal Jatuh Tempo<?php echo form_error('GiTglTmpo') ?></label>
      <div class="col-sm-5">
        <input readonly required type="text" class="form-control input-sm date" name="GiTglTmpo" id="GiTglTmpo" placeholder="Tanggal tempo" value="<?php echo $GiTglTmpo; ?>" />
      </div>
    </div>
    <div class="form-group">
     <label class="control-label col-sm-3 text-left">GIRO # <?php echo form_error('GiNo') ?></label>
     <div class="col-sm-5">
       <input readonly type="text" class="form-control input-sm" name="GiNo" id="GiNo" placeholder="Giro" value="<?php echo $GiNo; ?>" />
     </div>
   </div>
   <div class="form-group">
    <label class="control-label col-sm-3 text-left">Rekening Bank </label>
    <div class="col-sm-5">
      <div class="input-group" style="width:100%">
        <div class="input-group-btn" style="width:20%">
          <input readonly type="text" name="BnANo" id="BnANo" class="form-control" value="<?php echo $BnANo;?>">
        </div>
        <input readonly type="text" name="GiNmBank" id="GiNmBank" class="form-control" value="<?php echo $GiNmBank;?>">
        <div class="input-group-btn">
          <button type="button" onclick="javascript:window.open('<?php echo site_url("rekening?q=") ?>'+$('#BnANo').val(),'_blank');" class="btn btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
        </div>
      </div>
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-3 text-left">Nominal Rp.</label>
    <div class="col-sm-5">
      <input readonly  type="text" class="form-control input-sm" name="GiRp" id="totdebet" value="<?php echo $GiRp; ?>" />
      <input  type="hidden" id="used" value=""/>
    </div>
  </div>

  <!-- tabs -->
  <div class="nav-tabs-custom">
    <ul class="nav nav-tabs">
      <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
      <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Pencairan Giro</a></li>
      <li><a href="#tab3" onclick="ambil_bayar_giro();" data-toggle="tab" aria-expanded="false">Penggunaan Giro</a></li>
    </ul>
    <div class="tab-content bg">
      <!-- tab info produk -->
      <div class="tab-pane active" id="tab1">
        <div class="row">
          <div class="col-md-6">
            <label>Keterangan</label>
            <textarea class="form-control input-sm" name="ket" id="ket"></textarea>
          </div>
        </div>
      </div>
      <!-- tab 1 -->

      <div class="tab-pane" id="tab2">
        <legend>Pencairan Giro <span class="text-danger" id="msg_pd"></span></legend>
        <div class="row">
          <div class="col-md-1 bg-gray">
            <p class="text-center">
              <button type="button" id="btncair" class="btn btn-sm btn-success" onclick="cair_giro()" title="Pencairan"><i class="icon fa fa-money"></i></button><br>
              <button type="button" id="btnbtlcair" class="btn btn-sm btn-danger" onclick="batal_cair()" title="Batal Cair"><i class="icon fa fa-book"></i></button>
            </p>
          </div> 
          <div class="col-md-11">
            <div class="col-md-3">
              <label for="char">Tanggal Cair Giro</label>
              <input type="hidden" id="sttscair"  value="<?php echo $GiTglCair; ?>" />
              <input type="text" class="form-control input-sm date2 date" name="GiTglCair" id="GiTglCair" autocomplete="off" value="<?php echo $GiTglCair; ?>" />
            </div>
          </div>
        </div>
        <div>
          <p>Syarat Pencairan Giro Keluar :</p><br>
          <p>1. Tanggal Cair >= Tanggal jatuh tempo</p><br>
          <p>2. Nominalnya > 0</p><br>
          <p>3. Belum Dicairkan</p>
        </div>
      </div>
      <!-- tab3 -->
      <div class="tab-pane" id="tab3">
        <legend>Penggunaan Giro</legend>
        <table class="table table-bordered" id="tbl_produk" style="margin-top: 5px">
          <thead>
            <tr>
              <th>Jenis</th>
              <th>Tanggal</th>
              <th>Pembayaran</th>
              <th>Supplier</th>
              <th>Nama Supplier</th>
              <th>Jumlah</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>

    </div>
    <!-- tab 2 end -->
  </div>
</div>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
    $(window).keydown(function(event){
      if(event.keyCode == 13) {
        event.preventDefault();
        return false;
      }
    });
    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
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
    ambil_bayar_giro();
    $("form").submit(function() {
     submitted = true;
   });
  });
  var locale = "en-US";
  function init() {
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else
          return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});
      });
    });
  }
  init();

  var seq = 0;
  function ambil_bayar_giro() {
    GiNo = $('#GiNo').val();
    $.ajax({
      url: site+"giro_keluar/ambil_bayar_giro",
      type: "post",
      data: {'GiNo':GiNo},
      beforeSend: function(){
        $("#loading").show();
      },
      success: function(data) {
       $("#tbl_produk tbody").html(data);
       hitung_pengunaan();
       $("#loading").hide();

     },
     error: function(jqXHR, exception)
     {
      console.log(jqXHR.responseText);
    }

  });
  }
  function hitung_pengunaan(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[5]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg
    }
    $("#totdebet").val(rp(total));
    $("#used").val(rp(total));
  }

  function batal_cair() {
    GiNo = $('#GiNo').val();
    tgl = $('#GiTglCair').val();
    if (tgl=="") {
      showMsg('Peringatan','Giro Belum Cair');
    }else{
      $.ajax({
        url: site+"giro_keluar/batal_cair",
        type: "post",
        data: {'GiNo':GiNo, 'tgl':tgl },
        beforeSend: function(){
          $("#loading").show();
        },
        success: function(data) {
         $("#tbl_produk tbody").html(data);
         $("#loading").hide();
         showMsg('Informasi','Giro Berhasil Batal cairkan');
         $('#GiTglCair').val(data);
         $('#BnANo').val("");
         $('#GiNmBank').val("");
         $('#sttscair').val("");
       },
       error: function(jqXHR, exception)
       {
        if (exception!="abort") {
          toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning \'></i>","fadeout","center");
          console.log(jqXHR.responseText);
        }
      }
    });
    }
  }

  function cair_giro() {
    GiNo = $('#GiNo').val();
    cair = $('#sttscair').val();
    str = $('#GiTglCair').val();
    dt  = str.split("/");
    tglcair  = dt[2]+dt[1]+dt[0];
    tgltempo  = $('#GiTglTmpo').val();
    if ($('#GiTglCair').val()=="") {
      showMsg('Peringatan','Tanggal Cair Giro Masih Kosong');
    }else if(tglcair<tgltempo){
      showMsg('Peringatan','Tanggal cair kurang dari tanggal tempo');
    }else if($('#totdebet').val()=="0"){
      showMsg('Peringatan','Nominal Masih Rp 0.');
    }else if(cair!=""){
      showMsg('Peringatan','Giro Sudah Dicairkan Sebelumnya');
    }else{
      $.ajax({
        url: site+"giro_keluar/cair",
        type: "post",
        data: {'GiNo':GiNo, 'tgl':str },
        beforeSend: function(){
          $("#loading").show();
        },
        success: function(data) {
         $("#tbl_produk tbody").html(data);
         $("#loading").hide();
         showMsg('Informasi','Giro Berhasil Dicairkan');
       },
       error: function(jqXHR, exception)
       {
        console.log(jqXHR.responseText);
      }
    });
    }
  }

</script>