<div class="box box-primary">
  <div class="box-header with-border">
  </div>
  <div class="box-body">
    <div class="col-md-6">
     <div class="col-md-6">
       <label>Jurnal # <?php echo form_error('JmANo') ?></label>
       <input type="text" readonly class="form-control" name="JmANo" id="JmANo" value="<?php echo $JmANo; ?>" />
     </div>
     <div class="col-md-6">
      <label>Tanggal <?php echo form_error('JmTgl') ?></label>
      <input readonly required type="text" class="form-control date" name="JmTgl" id="JmTgl" value="<?php echo $JmTgl; ?>" />
    </div>
    <div class="col-md-6">
      <label>Voucher <?php echo form_error('JmVouc') ?></label>
      <input readonly type="text" readonly class="form-control" name="JmVouc" id="JmVouc" placeholder="Voucher" value="<?php echo $JmVouc; ?>" />
    </div>
    <div class="col-md-6">
      <label>Tag <?php echo form_error('JmTag') ?></label>
      <input required type="text" readonly class="form-control" name="JmTag" id="JmTag" maxlength="3" placeholder="Tag" value="<?php echo $JmTag; ?>" />
    </div>
    <div class="col-md-6">
        <label for="varchar">#PO ASSET </label>
        <input type="search" class="form-control input-sm" name="poapi" id="poapi" placeholder="Ketik"/ value="<?php echo $JmPOANo; ?>" readonly>
      </div>
      <div class="col-md-6">
        <label>Vendor </label>
        <input readonly type="text" class="form-control" name="vendorapi" id="vendorapi" value="" />
      </div>
      <div class="col-md-6">
            <label>Total Harga PO </label>
            <input readonly type="text" class="form-control" name="totHrg" id="totHrg" value="" />
      </div>
  </div>
  <div class="col-md-6">
    <div class="col-md-12">
      <div class="col-md-6">
        <label class="red">Tgl Approval</label>
        <input readonly type="text" readonly class="form-control text-red" name="JmApprTgl" id="JmApprTgl" value="<?=$JmApprTgl?>" />
      </div>
      <div class="col-md-6">
        <label class="red">&nbsp;</label>
        <input required type="text" readonly class="form-control text-red" name="JmApprUsr" id="JmApprUsr" value="<?=$JmApprUsr?>" />
      </div>
    </div>
    <div class="col-md-12">
      <div class="form-group">
        <label>Keterangan</label>
        <textarea readonly required class="form-control" name="JmKet" rows="1" id="JmKet"><?php echo $JmKet; ?></textarea>
      </div>
    </div>
    <div class="col-md-12">
      <div class="col-md-1">
        <label>Debet</label>
      </div>
      <div class="col-md-5">
        <input readonly type="text" class="form-control" name="totdebet" id="totdebet" value="<?php echo $d; ?>" />
      </div>

      <div class="col-md-1">
        <label>Kredit</label>
      </div>
      <div class="col-md-5">
        <input readonly type="text" class="form-control" name="totkredit" id="totkredit" value="<?php echo $k; ?>" />
      </div>
    </div>
    
  </div>
  <label for="" style="margin-top : 230px;"></label>
  <!-- tabs -->
  <div class="nav-tabs-custom">
    <ul class="nav nav-tabs">
      <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
      <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Detail Jurnal</a></li>
    </ul>
    <div class="tab-content bg">
      <!-- tab info produk -->
      <div class="tab-pane" id="tab1">
        <legend>Setting Akun Perkiraan Dan Departemen</legend>
        <div class="row">
          <div class="col-md-3">
            <label>Akun Perkiraan</label>
            <input readonly type="search" class="form-control required" name="skodeakun" id="skodeakun" placeholder="Ketik nama akun min 2 digit"/>
          </div>
          <div class="col-md-8">
            <label>Nama Perkiraan</label>
            <div class="input-group">
              <input type="search" readonly class="form-control required" name="sakun" id="sakun" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("perkiraan/read") ?>/'+$('#skodeakun').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Departemen <span class="msg"></span></label>
            <input readonly placeholder="Ketik Departemen min 2 digit" type="text" class="form-control required" name="sdep" id="sdep"  value="" />
          </div>
          <div class="col-md-8">
            <label>Nama Departemen</label>
            <div class="input-group">
              <input type="search" readonly class="form-control required" name="snamadep" id="snamadep" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("departemen") ?>?q='+$('#sdep').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 panel panel-default" style="border: 2px #212020 dotted;">
            <div class="panel-heading">
              <h3 class="panel-title text-center">Referensi Transfer</h3>
            </div>
            <div class="panel-body form-horizontal">
              <div class="form-group">
                <label>Transfer</label>
                <div class="input-group">
                  <input readonly type="text" name="tf" id="tf" class="form-control" value="<?php echo $JmRef; ?>"> 
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("transfer_masuk") ?>?q='+$('#tf').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label>Sisa Nominal</label>
                <input readonly type="text" name="sisa_nominal" id="sisa_nominal" class="form-control" value="<?php echo $sisa; ?>"> 
              </div>
              <div class="form-group">
                <textarea readonly class="form-control" id="ketgiro"><?php echo $ket; ?></textarea>
              </div>

            </div>
          </div>
        </div>
      </div>
      <!-- tab 1 -->
      <div class="tab-pane active" id="tab2">
        <legend>Detail Jurnal <span class="text-danger" id="msg_pd"></span></legend>
        <div class="col-md-3">
          <label>Akun Perkiraan</label>
          <input readonly type="search" class="form-control required" name="kodeakun" id="kodeakun" placeholder="Ketik nama akun min 2 digit"/>
        </div>
        <div class="col-md-8">
          <label>Nama Perkiraan</label>
          <div class="input-group">
            <input type="search" readonly class="form-control required" name="akun" id="akun" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("perkiraan") ?>?q='+$('#kodeakun').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <label>Departemen <span class="msg"></span></label>
          <input readonly placeholder="Ketik Departemen min 2 digit" type="text" class="form-control required" name="dep" id="dep"  value="" />
        </div>
        <div class="col-md-8">
          <label>Nama Departemen</label>
          <div class="input-group">
            <input type="search" readonly class="form-control required" name="namadep" id="namadep" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("departemen") ?>?q='+$('#dep').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <label>Debit <span class="msg"></span></label>
          <input readonly type="text" class="form-control required currency text-right" name="DJmSaldoD" id="DJmSaldoD"  value="0" />
        </div>
        <div class="col-md-3">
          <label>Kredit <span class="msg"></span></label>
          <input readonly type="text" readonly class="form-control required currency text-right" name="DJmSaldoK" id="DJmSaldoK"  value="0" />
        </div>
        <div class="col-md-6">
          <label>Keterangan</label>
          <textarea readonly class="form-control" name="DJmKet" id="DJmKet"></textarea>
        </div>
        <div class="table-responsive" style="margin-top: 5px">
          <br>
          <table class="table table-bordered " id="tbl_produk">
            <thead>
              <tr>
                <th>No.</th>
                <th>Akun Perkiraan</th>
                <th>Nama Perkiraan</th>
                <th>Dept.</th>
                <th>Nama Departemen</th>
                <th>Debet</th>
                <th>Kredit</th>
                <th>Keterangan</th>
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
          return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});
      });
    });
  }

  tampil_pd();
  init();
  ambil_setting();

  var seq = 0;

  $('#kodeakun').autocomplete({
    serviceUrl: site+'jm_transfer_masuk/cari',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#kodeakun').val(''+data.id);
      $('#akun').val(''+data.nama);
    }
  });
  $('#dep').autocomplete({
    serviceUrl: site+'jm_transfer_masuk/cari_dep',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#dep').val(''+data.id);
      $('#namadep').val(''+data.nama);
    }
  });
  $('#skodeakun').autocomplete({
    serviceUrl: site+'jm_transfer_masuk/cari',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#skodeakun').val(''+data.id);
      $('#sakun').val(''+data.nama);
    }
  });
  $('#sdep').autocomplete({
    serviceUrl: site+'jm_transfer_masuk/cari_dep',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#sdep').val(''+data.id);
      $('#snamadep').val(''+data.nama);
    }
  });

  $(document).ready(function(){
      var poread = $('#poapi').val();
      $.ajax({
        type : 'post',
        url : site+'jm_transfer_masuk/totHrgProd',
        data : {
          'keyword' : poread
        },
        dataType : 'json',
        success : function(data){
          $('#totHrg').val(data.suggestions[0].totHrg)
          $('#vendorapi').val(data.suggestions[0].SpANo)
        }
      });
    })

  function tambah_det() {

    JmANo = $('#JmANo').val();
    AcPKd = $('#kodeakun').val();
    DpKd = $('#dep').val();
    d = $('#DJmSaldoD').val();
    k = $('#DJmSaldoK').val();
    DJmKet = $('#DJmKet').val();
    dep = $('#sdep').val();
    acp = $('#skodeakun').val();
    if (AcPKd!="" && DpKd!="") {
     $.ajax({
      url : site+"jm_transfer_masuk/tambah_detail",
      type:"post",
      data: {
        'JmANo':JmANo, 'd':d, 'k':k, 'DpKd':DpKd, 'AcPKd':AcPKd, 'DJmKet':DJmKet
        , 'dep':dep
        , 'acp':acp
      }                     
    })
     .done(function (data){  
       $("#tbl_produk tbody").html(data);
       $(".sp").show();
       reset_pd();
       $("#msg_pd").html("Berhasil Menyimpan Data");
       toast("Akun <strong>"+AcPKd+" - "+$('#akun').val()+"</strong> berhasil Disimpan");
       seq = 0;

     })
     .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

    });   

   }else{
     $("#msg_pd").html("Data Masih Kosong");
   }  
 }


 function hapus_pdpo(a){
  acc = $($(a).closest('tr').find("td")[1]).text();
  accname = $($(a).closest('tr').find("td")[2]).text();

  $('#modalHapus #hps_pd').text(acc+' - '+accname);
  $('#modalHapus').modal('show');
  $('#modalHapus #btnhapus').val(acc);
}

function hapus_pdpo_y(AcPKd){
  JmANo = $('#JmANo').val();
  akun = $('#kodeakun').val();
  $.ajax({
    url: site+"jm_transfer_masuk/hapus_detail",
    type: "post",
    data: {'JmANo':JmANo, 'AcPKd':AcPKd}
  })
  .done(function (data){
    $("#tbl_produk tbody").html(data);
    $(".edt").hide();
    $(".sp").show();
    $("#modalHapus").modal("hide");
    toast("Produk <strong>"+akun+" - "+$('#akun').val()+"</strong> berhasil dihapus");
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

function tampil_pd() {
  JmANo = $('#JmANo').val();
  $.ajax({
    url: site+"jm_transfer_masuk/get_produk/read",
    type: "post",
    data: {'JmANo':JmANo}
  })
  .done(function(data){
    $("#tbl_produk tbody").html(data);
    $(".edt").hide();
    hitung_total_d();

  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
  });
}

function ambil_setting() {
  $.ajax({
    url: site+"jm_transfer_masuk/get_setting",
    type: "post",
    data: {}
  })
  .done(function(data){
    var obj = JSON.parse(data);
    $('#skodeakun').val(obj.AcPKd);
    $('#sakun').val(obj.AcPNm);
    $('#sdep').val(obj.DpANo);
    $('#snamadep').val(obj.DpNm);

  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
  });
}


function hitung_total_d(){
  row = $('#tbl_produk tbody>tr');
  totald = 0;
  totalk =0;
  for (var i = 0; i < row.length; i++) {
    hrg = $($(row[i]).find("td")[5]).text();
    hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));

    k = $($(row[i]).find("td")[6]).text();
    k = parseFloat(k.replace(/[^0-9-.]/g,''));

    totalk += isNaN(k)?0:k;
    totald += isNaN(hrg)?0:hrg;
  }
  $("#totkredit").val(parseFloat(totalk).toLocaleString(locale, {minimumFractionDigits: 2}));
  $("#totdebet").val(parseFloat(totald).toLocaleString(locale, {minimumFractionDigits: 2}));
}

function edit_detjm(a,s){
  ket = "u";
  seq = s;
  tr = $(a).closest('tr');
  $('tbody>tr').removeClass("info");
  $(tr).addClass("info");
  kodeakun = $($(tr).find("td")[1]).text();
  akun  = $($(tr).find("td")[2]).text();
  dep  = $($(tr).find("td")[3]).text();
  namadep  = $($(tr).find("td")[4]).text();
  DJmKet  = $(a).closest('tr').find(".dket").text();
  DJmSaldoK  = $($(tr).find("td")[6]).text();
  DJmSaldoD  = $($(tr).find("td")[5]).text();

  $("#kodeakun").val(kodeakun);
  $("#akun").val(akun);
  $("#dep").val(dep);
  $("#namadep").val(namadep);
  $("#DJmKet").val(DJmKet);
  $('#DJmSaldoK').val(DJmSaldoK);
  $('#DJmSaldoD').val(DJmSaldoD);
}

function reset_pd() {
  $('#kodeakun').val('');
  $('#akun').val('');
  $('#dep').val('');
  $('#namadep').val('');
  $('#DJmSaldoK').val('');
  $('#DJmSaldoD').val('');
  $("#msg_pd").html("");
  tampil_pd();
  hitung_total_d();
}


</script>
