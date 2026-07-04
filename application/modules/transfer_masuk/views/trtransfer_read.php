<div class="box box-primary">
 <div class="box-header">
   <?php 
   $locked = ($TfLock=="Y"?"":"display:none;");
   if ($TfLock=="Y") {
    echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
  } else {
    echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
  }
  ?>
  <button type="button" id="btnstslock" value="<?php echo $TfLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock"><i class="fa fa-lock "></i><span>LOCKED</span></button>
</div>
<div class="box-body">
  <div class="row" style="margin:0">
    <div class="form-horizontal">
      <div class="form-group">
        <label class="control-label text-left col-sm-2">Tanggal Transfer</label>
        <div class="col-sm-3">
          <input readonly required type="text" class="form-control input-sm date date2" name="TfTgl" id="TfTgl" placeholder="Tanggal tempo" value="<?php echo $TfTgl==""?date('d/m/Y'):$TfTgl; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label text-left col-sm-2">Transfer# </label>
        <div class="col-sm-3">
         <input readonly readonly type="text" class="form-control input-sm" name="TfANo" id="TfANo" placeholder="(OTOMATIS)" value="<?php echo $TfANo; ?>" />
       </div>
     </div>
     <div class="form-group">
      <label class="control-label text-left col-sm-2">Rekening Bank</label>
      <div class="col-sm-6">
        <div class="input-group">
          <input readonly value="<?php echo $BnANo; ?>" type="search" class="form-control input-sm required" name="BnANo" id="BnANo" placeholder="Ketik min 2 digit"/>
          <div class="input-group-btn" style="width: 50%">
            <input readonly type="text" value="<?php echo $BnNm; ?>" readonly class="form-control input-sm" name="namabank" id="namabank" />
          </div>
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo site_url("rekening") ?>?q='+$('#BnANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label text-left col-sm-2">Bank Rekanan <?php echo form_error('TfNmBank') ?></label>
      <div class="col-sm-6">
        <input readonly type="text" class="form-control input-sm" name="TfNmBank" id="TfNmBank" value="<?php echo $TfNmBank; ?>" />
      </div>
    </div>
    <div class="row" style="margin:0">
      <div class="col-sm-4">
        <div class="form-group">
          <label class="control-label col-md-5 text-left">Nominal Rp.</label>
          <div class="col-md-7">
            <input readonly required type="text" class="form-control input-sm required currency" name="TfRp" id="totdebet" value="<?php echo rp($TfRp); ?>" />
          </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="form-group">
          <label class="control-label col-md-5 text-left">Digunakan Rp.</label>
          <div class="col-md-7">
            <input readonly  type="text" class="form-control input-sm" name="TfUsed" id="totkredit" value="<?php echo rp($TfUsed); ?>" />
          </div>
        </div>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label text-left col-sm-2">Keterangan</label>
      <div class="col-sm-6">
        <textarea readonly class="form-control input-sm" name="TfKet" id="TfKet" rows="3"><?php echo $TfKet; ?></textarea>
      </div>
    </div>
  </div>
</div>
<!-- tabs -->
<div class="nav-tabs-custom">
  <ul class="nav nav-tabs">
    <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Penggunaan Transfer</a></li>
  </ul>
  <div class="tab-content bg">
    <div class="tab-pane active" id="tab3">
      <div class="table-responsive" style="marTfn-top: 5px">
        <table class="table table-bordered " id="tbl_produk">
          <thead>
            <tr>
              <th>Jenis</th>
              <th>Tanggal</th>
              <th>Pembayaran</th>
              <th>Customer</th>
              <th>Nama Customer Di SO</th>
              <th>Jumlah</th>

            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <!-- tab 2 end -->
</div>
</div>


<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>

  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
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
  var locale = "en-US";


  function init() {
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else
          return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDiTfts: 2});
      });
    });
  }

  init();
  ambil_bayar_Tfro();
  var seq = 0;

  function ambil_bayar_Tfro() {
    TfANo = $('#TfANo').val();
    $.ajax({
      url: site+"transfer_masuk/ambil_bayarso",
      type: "post",
      data: {'TfANo':TfANo},
      beforeSend: function(){
        $("#loading").show();
      },
      success: function(data) {
       $("#tbl_produk tbody").html(data);
       $("#loading").hide();
       hitung_pengunaan();
     },
     error: function(jqXHR, exception)
     {
      if (exception!="abort") {
        console.log(jqXHR.responseText);
        $("#loading").hide();
      }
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
    $("#totkredit").val(rp(total));
  }


</script>