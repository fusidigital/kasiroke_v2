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
  <button type="button" id="btnstslock" value="<?php echo $GiLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock"><i class="fa fa-lock "></i><span>LOCKED</span></button>
</div>
<div class="box-body">
  <div class="col-md-6">
    <div class="col-md-6">
      <label for="char">Tanggal Terima Giro</label>
      <input readonly required type="text" class="form-control date2" name="GiTglTrans" id="GiTglTrans" placeholder="Tanggal terima" value="<?php echo $GiTglTrans; ?>" />
    </div>
    <div class="col-md-6">
      <label for="char">Tanggal Jatuh Tempo</label>
      <input readonly required type="text" class="form-control" name="GiTglTmpo" id="GiTglTmpo" placeholder="Tanggal tempo" value="<?php echo $GiTglTmpo; ?>" />
    </div>
    <div class="col-md-6">
     <label for="char">GIRO #</label>
     <input readonly type="text" class="form-control" name="GiNo" id="GiNo" placeholder="Giro" value="<?php echo $GiNo; ?>" />
   </div>

   <div class="col-md-12 form-group">
    <label for="varchar">Nama Bank</label>
    <input readonly type="text" class="form-control" name="GiNmBank" id="GiNmBank" placeholder="Nama Bank" value="<?php echo $GiNmBank; ?>" />
  </div>

  <div class="col-md-2 form-group">
    <label for="varchar">Nominal Rp.</label>
  </div>
  <div class="col-md-4">
    <input readonly  type="text" class="form-control" name="GiRp" id="totdebet" value="<?php echo $GiRp; ?>" />
  </div>
  <div class="col-md-2 form-group">
    <label for="varchar">Digunakan Rp.</label>
  </div>
  <div class="col-md-4">
    <input readonly  type="text" class="form-control" name="GiUsed" id="totkredit" value="<?php echo $GiUsed; ?>" />
    <input  type="hidden" id="used" value=""/>
  </div>
</div>
<!-- tabs -->
<div class="nav-tabs-custom col-md-12">
  <ul class="nav nav-tabs">
    <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
    <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Pencairan Giro</a></li>
    <li><a href="#tab3" onclick="ambil_bayar_giro()" data-toggle="tab" aria-expanded="false">Penggunaan Giro</a></li>
  </ul>
  <div class="tab-content bg">
    <!-- tab info produk -->
    <div class="tab-pane" id="tab1">
      <div class="row">
        <div class="col-md-6">
          <label>Keterangan</label>
          <textarea class="form-control" name="ket" id="ket"><?php echo $GiKet; ?></textarea>
        </div>
      </div>

    </div>
    <!-- tab 1 -->

    <div class="tab-pane active" id="tab2">
      <legend>Pencairan Giro <span class="text-danger" id="msg_pd"></span></legend>
      <div class="col-sm-12 bg-gray text-left" style="padding: 5px;margin-bottom: 5px;">
        <div class="col-sm-6">
         <button type="button" id="btn_baru_gm" class="btn btn-sm btn-default" onclick="cair_baru()" title="Pencairan Giro"><i class="fa fa-plus-circle "></i></button>
         <button type="button" id="btn_btl_gm" class="btn btn-sm btn-warning" onclick="batal_cair()" title="Batal Cair Giro"><i class="fa fa-refresh "></i></button>
         <button type="button" id="btn_simpan_gm" class="btn btn-sm btn-info" disabled onclick="simpan_cairgiro()" title="Simpan Giro"><i class="fa fa-check "></i></button>
         <button type="button" id="btn_close_gm" class="btn btn-sm btn-danger" disabled onclick="giro_close()" title="Batal"><i class="fa fa-close "></i></button>
       </div>
     </div> 
     <div class="row">
      <div class="col-md-11">
        <div class="col-md-3">
          <label>Tanggal Cair Giro</label>
          <input disabled="true" type="text" class="form-control date2" name="GiTglCair" id="GiTglCair" value="<?php echo $GiTglCair; ?>" />
        </div>
      </div>
      <div class="col-md-3">
        <label>Rekening Bank Setor</label>
        <input disabled="true" value="<?php echo $BnANo; ?>" type="search" class="form-control " name="bank" id="bank"/>
      </div>
      <div class="col-md-4">
        <label>Nama Bank</label>
        <div class="input-group">
          <input type="search" readonly value="<?php echo $BnNm; ?>" class="form-control " name="namabank" id="namabank" />
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo site_url("rekening/read") ?>/'+$('#bank').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <i> Syarat Pencairan Giro Masuk :</i>
        <li> Tgl cair >= Tgl jatuh tempo.</li>
        <li> Sisa nominalnya = 0.</li>
        <li> Belum dicairkan.</li>
      </div>
    </div>

  </div>
  <!-- tab3 -->
  <div class="tab-pane" id="tab3">
    <legend>Penggunaan Giro <span class="text-danger" id="msg_pd"></span></legend>
    <div class="table-responsive" style="margin-top: 5px">
      <br>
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

<div class="box-footer">
  <p>Akses Terakhir : <?php echo $user ?> | <?php echo $lastgl ?></p>
</div>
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
    ambil_bayar_giro();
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
  $("#tdetail input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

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
    serviceUrl: site+'giro_masuk/cari_bank_byr',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#GiNmBank').val(''+data.id);

    }
  });

  function ambil_bayar_giro() {
    GiNo = $('#GiNo').val();
    $.ajax({
      url: site+"giro_masuk/ambil_bayar_giro",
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
    $("#used").val(rp(total));
  }


  function cair_baru(){
    if (<?php echo cek_akses('pg')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      used    = parseFloat($("#GiUsed").val());
      nominal = parseFloat($("#totdebet").val());
      cekused = nominal-used;

      if ($("#tab2 #GiTglCair").val()!="") {
        alert("Giro Sudah Dicairkan Sebelumnya");
      }else if (cekused == 0) {
        alert("Nominal Telah Digunakan Seluruhnya");
      }else{
        $("#btn_baru_gm").attr("disabled", true);
        $("#btn_btl_gm").attr("disabled", false);
        $("#btn_simpan_gm").attr("disabled", false);
        $("#btn_close_gm").attr("disabled", false);
        $("#tab2 #GiTglCair").attr("disabled",false);
        $("#tab2 #bank").attr("disabled",false);
      }
    }
  }

  function batal_cair(){
    if (<?php echo cek_akses('btlcair')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      if ($('#GiTglCair').val()=="") {
        alert('Giro Belum Dicairkan');
      }else{
        GiNo = $('#GiNo').val();
        $.ajax({
          url: site+"giro_masuk/batal_cair",
          type: "post",
          data: {'GiNo':GiNo},
          beforeSend: function(){
            $("#loading").show();
          },
          success: function(data) {
            $("#tbl_produk tbody").html(data);
            $("#loading").hide();
            alert("Batal Cair");
            $('#GiTglCair').val("");
            $('#bank').val("");
            $('#namabank').val("");
          },
          error: function(jqXHR, exception){

          }

        });
      }
    }
  }

  function simpan_cairgiro(){
    GiNo = $('#GiNo').val();
    cair = $('#GiTglCair').val();
    tempo = $('#GiTglTmpo').val();
    bank = $('#bank').val();
    namabank = $('#namabank').val();
    used = $('#totkredit').val();
    nominal = $('#totdebet').val();
    sisa = parseFloat(nominal) - parseFloat(used);
    var tgl1 = cair.split("/");
    var tgl2 = tempo.split("/");

    if (parseFloat(tgl1[2]+tgl1[1]+tgl1[0])<parseFloat(tgl1[2]+tgl1[1]+tgl1[0])) {
      showMsg("Peringatan","Tanggal Cair Kurang Dari Tanggal Jatuh Tempo");
    }else if(sisa!="0"){
      showMsg("Peringatan","Sisa Nominal Tidak 0");
    }else if($('#bank').val()==""){
      showMsg("Peringatan","Rekening Bank Masih Kosong");
    }else if (cair=="") {
      alert('Tanggal Cair Masih Kosong');
    }else{

      $.ajax({
        url: site+"giro_masuk/cair",
        type: "post",
        data: {'GiNo':GiNo, 'bank':bank, 'cair':cair, 'namabank':namabank, 'used':used},
        beforeSend: function(){
          $("#loading").show();
        },
        success: function(data) {
          $("#tbl_produk tbody").html(data);
          $("#loading").hide();
          showMsg("Informasi","Giro Berhasil Dicairkan");
        },
        error: function(jqXHR, exception){
          console.log(jqXHR.responseText);
        }
      });
    }
  }

  function giro_close(){
    $("#tab2 #GiTglCair").attr("disabled",true);
    $("#tab2 #bank").attr("disabled",true);

    $("#btn_baru_gm").attr("disabled", false);
    $("#btn_btl_gm").attr("disabled", true);
    $("#btn_simpan_gm").attr("disabled", true);
    $("#btn_close_gm").attr("disabled", true);
  }

</script>