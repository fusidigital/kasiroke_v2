<form action="<?php echo $action; ?>" method="post">
  <div class="box box-primary">
    <div class="box-header with-border">

    </div>
    <div class="box-body form-horizontal">
      <div class="form-group">
        <label class="control-label col-md-2 text-left">Tgl Keluar Giro</label>
        <div class="col-md-10">
          <input <?php echo $GiTglCair==""?"":"readonly" ?> style="width:520px" type="text" class="form-control date2" name="GiTglTrans" id="GiTglTrans" autocomplete="off" value="<?php echo tgl($GiTglTrans); ?>" />
        </div>
      </div>
      <div class="form-group">
        <label  class="control-label col-md-2 text-left">Tanggal Jatuh Tempo</label>
        <div class="col-md-10">
          <input <?php echo $GiTglCair==""?"":"readonly" ?> style="width:520px" type="text" class="form-control date2" name="GiTglTmpo" id="GiTglTmpo" autocomplete="off" value="<?php echo tgl($GiTglTmpo); ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-md-2 text-left">GIRO #</label>
        <div class="col-md-10">
         <input readonly style="width:520px" type="text" class="form-control" name="GiNo" id="GiNo" placeholder="Giro" value="<?php echo $GiNo; ?>" />
       </div>
     </div>
     <div class="form-group">
      <label class="control-label col-md-2 text-left">Nama Bank</label>
      <div class="col-md-10">
        <div class="input-group" style="width:520px">
          <div class="input-group-btn" style="width:220px">
            <input readonly value="<?php echo $BnANo; ?>" type="search" class="form-control required" name="bank" id="bank" placeholder="Ketik nama akun min 2 digit"/>
          </div>
          <input readonly value="<?php echo $GiNmBank; ?>" type="search" readonly class="form-control required" name="namabank" id="namabank" />
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo site_url("rekening") ?>?q='+$('#bank').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
    </div>

    <div class="form-group">
      <label  class="control-label col-md-2 text-left">Nominal Rp.</label>
      <div class="col-md-10">
        <input readonly type="text" class="form-control" name="GiRp" id="totdebet" value="<?php echo $GiRp; ?>" />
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
              <textarea class="form-control" name="ket" id="ket"><?php echo $ket; ?></textarea>
            </div>
          </div>
        </div>
        <!-- tab 1 -->

        <div class="tab-pane" id="tab2">
          <legend>Pencairan Giro</legend>
          <div class="row">
            <div class="col-md-11">
              <div class="col-md-3">
                <label>Tanggal Cair Giro</label>
                <input readonly type="text" class="form-control date" name="GiTglCair" id="GiTglCair" placeholder="Tanggal tempo" value="<?php echo $GiTglCair; ?>" />
              </div>
            </div>
          </div>

        </div>
        <!-- tab3 -->
        <div class="tab-pane" id="tab3">
          <legend>Penggunaan Giro <span class="text-danger" id="msg_pd"></span></legend>
          <table class="table table-bordered " id="tbl_produk" style="margin-top: 5px">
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
</form>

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
    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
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
    hitung_pengunaan();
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
  hitung_pengunaan();
  var seq = 0;

  $('#bank').autocomplete({
    serviceUrl: site+'giro_masuk/cari_bank',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#bank').val(''+data.id);
      $('#namabank').val(''+data.nama);

    }
  });
  $('#GiNmBank').autocomplete({
    serviceUrl: site+'giro_masuk/cari_bank',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#GiNmBank').val(''+data.BnNm);

    }
  });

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
      if (exception!="abort") {
        toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning \'></i>","fadeout","center");
        console.log(jqXHR.responseText);
      }
    }

  });
  }

  function cair() {
    GiNo = $('#GiNo').val();
    tgl = $('#GiTglCair').val();

    $.ajax({
      url: site+"giro_keluar/cair",
      type: "post",
      data: {'GiNo':GiNo, 'tgl':tgl },
      beforeSend: function(){
        $("#loading").show();
      },
      success: function(data) {
       $("#tbl_produk tbody").html(data);
       $("#loading").hide();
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
</script>