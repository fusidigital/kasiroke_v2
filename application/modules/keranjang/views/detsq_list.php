<style type="text/css">@media (max-width: 1024px) and (min-width: 768px) {

  .content-wrapper,
  .content {
    padding: 10px !important;
  }

  .box,
  .card,
  .nav-tabs-custom {
    margin-bottom: 10px;
    box-shadow: none;
  }

  .form-group {
    margin-bottom: 10px;
  }

  label.control-label {
    font-size: 13px;
  }

  .form-control {
    font-size: 13px;
    height: 34px;
    padding: 5px 10px;
  }

  .input-group .input-group-addon,
  .input-group .input-group-text {
    font-size: 12px;
    padding: 5px 10px;
  }

  .input-group .btn {
    padding: 5px 8px;
    font-size: 12px;
  }

  .table th, .table td {
    font-size: 12px;
    padding: 6px;
  }

  .btn, .btn-sm {
    font-size: 12px;
    padding: 6px 10px;
  }

  .nav-tabs > li > a {
    font-size: 13px;
    padding: 6px 10px;
  }

  .form-horizontal .control-label {
    text-align: left !important;
    margin-bottom: 5px;
  }

  /* Agar input 2 kolom bisa stack di bawah */
  .col-sm-4, .col-sm-6, .col-sm-8, .col-sm-12 {
    width: 100% !important;
    float: none;
  }

  .input-group {
    flex-direction: column;
  }

  .input-group .form-control {
    width: 100% !important;
  }

  .form-horizontal .form-group {
    display: block;
  }
}</style><div class="content-wrapper">
  <section class="content">
    <form action="<?php echo $action; ?>" method="post">
      <input type="hidden" name="btn" id="btn" value="<?php echo $button ?>">
      <input type="hidden" name="detseq" id="detseq" value=0>

      <div class="card">
        <div class="card-header bg-light">
          <div class="row">
            <div class="col-12 text-right">
              <label>Total Rp.</label>
              <input type="text" readonly name="SOValue" id="SOValue"
              class="form-control form-control-lg text-right text-bold bg-blue"
              value="<?php echo $SOValue==0?'0':$SOValue; ?>">
            </div>
          </div>

          

          <input type="hidden" class="form-control" name="SOJam" id="SOJam"
          value="<?php echo date("H:i") ?>" />


        </div>

        <div class="card-body">
          <div class="form-group">
            <label>Sales</label>
            <div class="input-group">
              <input readonly type="text" name="SaANo" id="SaANo" class="form-control" value="<?php echo $SaANo ?>">
              <input type="text" name="SaNm" id="SaNm" class="form-control" value="<?php echo $SaNm ?>"
              placeholder="Kode/Nama Sales">

            </div>
          </div>

          <input type="hidden" class="form-control date" name="SOTgl" id="SOTgl" value="<?php echo date("Y-m-d") ?>" />

          <div class="form-group">
            <label>Keterangan</label>
            <textarea class="form-control" name="SOKet" id="SOKet" rows="3" required><?php echo $SOKet; ?></textarea>
          </div>

          <div class="form-group">
            <label>Kartu Member</label>
            <div class="input-group">
              <input placeholder="No Kartu" type="text" name="CsMbNo" id="CsMbNo" class="form-control"
              value="<?php echo $CsMbNo ?>">
              <input type="text" name="CsMbNm" readonly id="CsMbNm" class="form-control"
              value="<?php echo $CsMbNm ?>">
            </div>
          </div>

          <div class="form-group">
            <label>Customer</label>
            <div class="input-group">
              <input required readonly type="text" name="csno" id="csno" class="form-control"
              value="<?php echo $CsANo==""?"0000437":$CsANo ?>">
              <input required type="text" name="csnm" id="csnm" class="form-control"
              value="<?php echo $SOCsNm!=""?$SOCsNm:"CASH PERORANGAN" ?>">
            </div>
          </div>

        </div>


        <div class="form-group">
          <label>Produk</label>
          <input type="search" class="form-control" name="produk" id="produk"
          placeholder="Ketik barcode/nama produk">
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Qty</label>
            <input type="text" class="form-control" name="qty" id="qty">
          </div>
          <div class="form-group col-md-6">
            <label>Seri</label>
            <input type="text" class="form-control" name="seri" id="seri">
          </div>
        </div>
        <div class="form-group">
          <label>Harga Rp</label>
          <input type="text" name="hjk" id="hjk" class="form-control" value="0">
        </div>
        <div class="form-group">
          <label>Disc</label>
          <div class="form-row">
            <div class="col">
              <input type="number" name="dis1" id="dis1" class="form-control" value="0">
            </div>
            <div class="col">
              <input type="number" name="dis2" id="dis2" class="form-control" value="0">
            </div>
            <div class="col">
              <input type="number" name="dis3" id="dis3" class="form-control" value="0">
            </div>
            <div class="col">
              <input type="text" name="disrp" id="disrp" class="form-control" value="0">
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Gudang</label>
          <input type="text" class="form-control" name="GdNm" id="GdNm">
        </div>

        <div class="form-group">
          <label>Total Harga Rp</label>
          <input type="text" readonly class="form-control" name="total" id="total" value="0">
        </div>
      </div>

    </form>
  </section>
  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

  <script type='text/javascript'>
    var uid_ = "<?php echo substr($this->session->userdata('user_id'), strlen($this->session->userdata('user_id'))-2,strlen($this->session->userdata('user_id'))); ?>";
    var id_ = uid_+Math.floor(Date.now());


    function simpan_sq() {
      hitung_total_so();
      var tot = parseFloat($('#SOValue').val().replace(/[^0-9-.]/g,''));
      var dp = parseFloat((tot*30)/100);
      var SaANo = $('#SaANo').val();

      if (acctdp==false) {
        if($('#tbl_produk tbody>tr').length<1){
          acctdp = false;
          swal('Tambahkan miniman 1 produk');
        } else if(SaANo.trim()==""){
          act = function() {
            $('#SaNm').addClass("has-error");
            $('#SaNm').focus();
          }
          showMsg('Peringatan','Sales belum diisi',act);
        } else {
          acctdp = true;
        }
      }

      if(acctdp) {
        form = $('#ptab2 form');
      // inp = $(form).find('input,textarea,select');
      // var dtpost = {};
      // for (var i = 0; i < inp.length; i++) {
      //   dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
      //   if ($(inp[i]).attr('type')=="radio") {
      //     dtpost[$(inp[i]).attr('name')] = $('input[name='+$(inp[i]).attr('name')+']:checked').val();
      //   }
      // }
      var dtpost = {
        'SOTgl':$('#SOTgl').val(), 'csno':$('#csno').val(), 'csnm':$('#csnm').val(), 'so_alamat':$('#so_alamat').val(), 
        'SOKet':$('#SOKet').val(), 'SOTipe':$('#SOTipe').val(), 'SaANo':$('#SaANo').val(), 'SOTag':$('#SOTag').val(), 
        'SOValue':$('#SOValue').val(), 'SOFP':$('[name=SOFP]:checked').val(), 'action': $("#btn").val(), 'SOANo': $("#SOANo").val()
      }
      // console.log(dtpost);
      $.ajax({
        url: site+"sq/create_action",
        type: "POST",
        data : dtpost,
        beforeSend : function() {
          $("#loading").show();
        }
      })
      .done(function(data) {
        $("#loading").hide();
        dt = data.split("|");
        if (dt[0].trim()=="simpan") {
          $("#btn_simpan").attr("disabled", true);
          showMsg('Informasi','Data SQ <strong>'+dt[1].trim()+'</strong> berhasil disimpan', cetak_struk_kecil);
          read(dt[1].trim(),true,true);
        } else if(dt[0].trim()=='edit') {
          $("#btn_simpan").attr("disabled", true);
          showMsg('Informasi','Data SQ <strong>'+dt[1].trim()+'</strong> berhasil diubah', cetak_struk_kecil);
          read(dt[1].trim(),true,true);
        } else {
          showMsg("Peringatan",data);
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        $("#loading").hide();
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
        showMsg("Peringatan",jqXHR.responseText);
      });
    }
  }

  function pilih_data() {
    SOANo = $("#ptab2 input#SOANo").val();
    if (SOANo.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
      return false;
    } else {
      return true;
    }
  }

  function update(){
    if (<?php echo cek_akses('sq-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } 
    if ($("input#RefSO").val().trim() != "") {
      showMsg("Peringatan","SQ <b>"+$("#ptab2 input#SOANo").val()+"</b> tidak boleh diedit, dikarenakan SQ tersebut sudah terbentuk SO dengan nomor <b>"+$("input#RefSO").val()+"</b>");
    }
    else{
      if (pilih_data()) {
        $("#btn_new").attr("disabled", true);
        $("#btn_cetak").attr("disabled", true);
        $("#btn_edit").attr("disabled", true);
        $("#btn_hapus").attr("disabled", true);
        $("#btn_faktur").attr("disabled", true);
        $("#btn_cetak_pajak").attr("disabled", true);
        $("#btn_cetak_struk").attr("disabled", true);
        $("#btn_cetak_struk_m").attr("disabled", true);
        $("#btn_cetak_bayar").attr("disabled", true);
        $("#btn_finalize").attr("disabled", true);
        $("#btn_simpan").attr("disabled", false);
        $("#btn_close").attr("disabled", false);

        SOANo = $("#ptab2 input#SOANo").val();
        $.ajax({
          url: site+"sq/update",
          type: "post",
          data: {'SOANo':SOANo}
        })
        .done(function (data){
          $('#so_tab li>a[href="#ptab2"]').tab('show')
          $("#ptab2").html(data)
          // tampil_tempo_sq('Update')
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
        });
      }
    }
  }

  function hapus() {
    if (<?php echo cek_akses('sq-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } 
    if ($("input#RefSO").val().trim() != "") {
      showMsg("Peringatan","SQ <b>"+$("#ptab2 input#SOANo").val()+"</b> tidak boleh diedit, dikarenakan SQ tersebut sudah terbentuk SO dengan nomor <b>"+$("input#RefSO").val()+"</b>");
    }else{

      if (pilih_data()) {
        $("#modalHapus_so #hps_so").text($("#ptab2 input#SOANo").val());
        $("#modalHapus_so #btn_hpsso").val($("#ptab2 input#SOANo").val());
        $("#modalHapus_so").modal("show");
      }
    }
  }

  function hapus_tagpromo(a) {
    $('#modalhapus_tag #hps_pd').text(a);
    $('#modalhapus_tag').modal('show');
    $('#modalhapus_tag #btnhapus').val(a);
    $("#modalhapus_tag").modal("show");
  }

  function hapus_tag_ya(a) {
    SOANo = $("#ptab2 input#SOANo").val();
    $.ajax({
      url: site+"sq/delete_tag",
      type: "post",
      data: {'SOANo':SOANo ,'tgano':a}
    })
    .done(function (data){
      $('#modalhapus_tag').modal('hide');
      showMsg('Peringatan','Tag '+a+' berhasil dihapus');
      ambil_tag();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      $('#modalhapus_tag').modal('hide');
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }


  function hapus_so_y(a) {
    $.ajax({
      url: site+"sq/delete",
      type: "post",
      data: {'SOANo':a}
    })
    .done(function (data){
      $('#modalHapus_so').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Peringatan','SO '+a+' berhasil dihapus');
      } else if(data.trim()=="notfound"){
        showMsg('Peringatan','SO '+a+' tidak ditemukan, silahkan refresh browser anda');
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      $('#modalHapus_so').modal('hide');
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }

  function keluar(){
    read("");
    $("#btn_new").attr("disabled", false);
    $("#btn_cetak").attr("disabled", false);
    $("#btn_edit").attr("disabled", false);
    $("#btn_hapus").attr("disabled", false);
    $("#btn_faktur").attr("disabled", false);
    $("#btn_cetak_pajak").attr("disabled", false);
    $("#btn_cetak_struk").attr("disabled", false);
    $("#btn_cetak_struk_m").attr("disabled", false);
    $("#btn_cetak_bayar").attr("disabled", false);
    $("#btn_finalize").attr("disabled", false);
    $("#btn_simpan").attr("disabled", true);
    $("#btn_close").attr("disabled", true);

  }

  function read(SOANo = "", $gnt_tab = true, tab_byr=false){
    $("#btn_new").attr("disabled", false);
    $("#btn_cetak").attr("disabled", false);
    $("#btn_edit").attr("disabled", false);
    $("#btn_hapus").attr("disabled", false);
    $("#btn_faktur").attr("disabled", false);
    $("#btn_cetak_pajak").attr("disabled", false);
    $("#btn_cetak_struk").attr("disabled", false);
    $("#btn_cetak_struk_m").attr("disabled", false);
    $("#btn_cetak_bayar").attr("disabled", false);
    $("#btn_finalize").attr("disabled", false);
    $("#btn_simpan").attr("disabled", true);
    $("#btn_close").attr("disabled", true);

    $.ajax({
      url: site+"sq/read",
      type: "post",
      data: {'SOANo':SOANo}
    })
    .done(function (data){
      if ($gnt_tab) {
        $('#so_tab li>a[href="#ptab2"]').tab('show');
      }
      $("#ptab2").html(data);
      if (tab_byr) {
        $('#so_tab li>a[href="#tab4"]').tab('show');
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
    });
  }


  function cetak_struk() {
    if (<?php echo cek_akses('sq-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {
        soano = soano.replace('/','_');
        swal("Konfirmasi","Cetak "+SOANo+" pada kertas ukuran setengah halaman?",{
          buttons: {
            cancel: "Batal",
            no: {
              text: "No (1 Hlmn)",
              value: "full",
            },
            yes: {
              text: "Yes (1/2 Hlmn)",
              value: "setengah",
            },
          },
        }).then((val) => {
          if (val!=null) {
            cetak(site+"sq/pdf/"+soano+"/cek");
          }
        });
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function cetak_faktur() {
    if (<?php echo cek_akses('sq-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else if ($("#ptab2 input#SOTglFnlz").val()=="") {
      showMsg("Peringatan","SO Belum FInalize");
    }else{

      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {
        soano = soano.replace('/','_');
        cetak(site+"sq/faktur/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function cetak_faktur_pembayaran() {
    if (<?php echo cek_akses('sq-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {
        soano = soano.replace('/','_');
        cetak(site+"sq/faktur_pembayaran/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function cetak_struk_kecil() {
    soano = $("#ptab2 input#SOANo").val();
    if(soano.trim()!="") {
      soano = soano.replace('/','_');
      cetak(site+"sq/cetak_struk/"+soano+"")

      if(socketed==1) {
        socket.emit('kirim_sq', { 
          sales: $('#SaANo').val(),
          no_sq: $('#SOANo').val()
        })
        tos(2)
      } else {
        tos(5)
      }

    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }

  function cetak_struk_kecil_m() {
    soano = $("#ptab2 input#SOANo").val();
    if (soano.trim()!="") {
      soano = soano.replace('/','_');
      cetak(site+"sq/cetak_struk_m/"+soano+"")
    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
  }

  function cetak_faktur_pajak() {
    if (<?php echo cek_akses('sq-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      soano = $("#ptab2 input#SOANo").val();
      if (soano.trim()!="") {
        soano = soano.replace('/','_');
        cetak(site+"sq/faktur_pajak/"+soano+"")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }


  setTimeout(function() { tampil_tempo_sq('<?=$button?>') }, 1000)
  var seq = 0
  var ket = "i"
  <?php if($button=="Update") { echo 'ket = "u";'; } ?>
  var acctdp = false
  var seq_byr = 0
  var ket_byr = "i"
  var formHasChanged = false
  var submitted = false
  var stpromo = "N"
  var hrgpromo = null
// Sudah
$(document).on('change', 'form input, form select, form textarea', function (e) {
  formHasChanged = true;
})

$(document).ready(function() {
  uppercase();
  <?php if($button=="Update") { ?>
    tampil_pd();
  <?php } ?>

  $("input.date").datepicker({
    format: 'dd/mm/yyyy',
    autoclose: true,
    forceParse: true,
    Default: true,
    pickDate: true,
    todayHighlight: true,
  });
  $("input[type=text], input[type=number]").focus(function(e) {
    $(this).select();
  });

  $(window).keydown(function(e){
    var keyCode = e.keyCode || e.which;
    if (keyCode === 13) { 
      if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){
        e.preventDefault();
        return false;
      }
    }
  });

  $('input.currency').bind("keyup change",function (){
    rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''));
    rpp = isNaN(rpp)?0:rpp;
    b = $(this).val();
    if (b.substr(b.length - 1)!=".") {
      if ((rpp % 1)<0) {
        $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}));
      } else {
        if (b.substr(b.length - 2)!=".0") {
          $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}));
        }
      }
    }
  });

  $('input.currency').focus(function(){
    $(this).select();
  });

  window.onbeforeunload = function(e) {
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

  reset_pd();

  <?php if(isset($header) && $header!=null) { ?>
    $('#SaANo').val('<?=$header->SOSales?>')
    $('#SaNm').val('<?=$header->SaNm?>')
    $('#csno').val('<?=$header->CsANo?>')
    $('#csnm').val('<?=$header->CsNm?>')
    $('#so_alamat').val('<?=$header->SOAlmt?>')
    $('#SOKet').val('<?=$header->SOKet?>')
    $('#CsMbNo').val('<?=$header->CsMbNo?>')
    $('#CsMbNm').val('<?=$header->CsMbNm?>')
// $('#litab').hide()
<?php } ?>
})

$('#produk').autocomplete({
  serviceUrl: site+'so/cari',
  autoSelectFirst:true,
  width: 'calc(100% - 257px)',
  onSelect: function (data){
    cekpromo(data);
  }
})

function cekpromo(produk){
  member = $("#CsMbNo").val().trim()==""?"C":"M";
  PdANo = produk.id;
  SOTgl = $('#SOTgl').val();
  $.ajax({
    url: site+"produk/cekpromo_so/",
    type: "post",
    data: { 'SOTgl':SOTgl, 'PdANo':PdANo, 'member':member},
    beforeSend: function () {
      $("#loading").show();
    }
  })
  .done(function(data){
//data produk
var tipe = $('#SOTipe').val();
$('#produk').val(produk.id);
$('#namaproduk').val(produk.nama);
$('#satuan').val(produk.satuan);
$('#merk').val(produk.merk);
$('#pdfml').val(produk.fml);
$('#pricelist').val(rp(produk.pl));
if (tipe!="C") {
  $('#hjk').val(rp(produk.hjk));
  $('#hjknet').val(produk.hjk);
}else{
  $('#hjk').val(rp(produk.hpp));
  $('#hjknet').val(produk.hpp);
}
$('#hjkmin').val(rp(produk.hjkmin));
$('#hpp').val(rp(produk.hpp));
$('#qtykirim').val(produk.qtykirim);
$('#inseq').val(get_maxseq() + 1);
$("#qty").focus();

hrgpromo = produk.hjkmin;
stpromo = "N";

var row = JSON.parse(data);
if (row.ket.trim()!= "") {
  showMsg("Informasi",row.ket);
  $('#hjk').val(rp(row.hrg));
  $('#hpp').val(rp(row.hpp));
  hrgpromo = parseFloat($('#hjk').val().replace(/[^0-9-.]/g,''));
  stpromo = "Y";
}
$("#loading").hide();
hitung();
})
  .fail(function (jqXHR, textStatus, errorThrown){
    $("#loading").hide();
    console.error("The following error occurred: "+ textStatus +"\n" + jqXHR.responseText, errorThrown);
  });
}

$('#SaNm').autocomplete({
  serviceUrl: site+'sales/cari',
  autoSelectFirst:true,
  onSelect: function (data){
    $('#SaANo').val(''+data.id);
    $('#SaNm').val(''+data.nama);
  }
})

$('#GdNm').autocomplete({
  serviceUrl: site+'autocomplete/cari_gudang',
  autoSelectFirst:true,
  onSelect: function (data){
    $('#GdANo').val(''+data.id);
    $('#GdNm').val(data.kode+' - '+data.nama);
    $('#GdKd').val(data.kode);
  }
})

$('#CsMbNo').autocomplete({
  serviceUrl: site+'so/cari_member',
  autoSelectFirst:true,
  width:"391px",
  onSelect: function (data){
    $('#csno').val(''+data.id);
    $('#csnm').val(''+data.nama);
    $('#CsMbNo').val(''+data.CsMbNo);
    $('#CsMbNm').val(''+data.CsMbNm);
    $('#so_alamat').val(''+data.CsAlmt);
    $('#limit').val(''+data.CsLimit);
  }
})

$('input.enter').keydown(function(e) {
  if(e.keyCode == 13){
    hitung();
    tambah_produk();
  }
})

function tambah_produk() {
  hitung();
  var hjk = parseFloat($('#nett').val().replace(/[^0-9-.]/g,''));
  var hjkmin = parseFloat($('#hjkmin').val().replace(/[^0-9-.]/g,''));
  var hjknet = parseFloat($('#hjknet').val().replace(/[^0-9-.]/g,''));
  var hpp = parseFloat($('#hpp').val().replace(/[^0-9-.]/g,''));
  qtykirim = parseFloat($("#qtykirim").val());
  qty = parseFloat($("#qty").val());
  qtykirim = isNaN(qtykirim) ? 0 : qtykirim;
  qty = isNaN(qty) ? 0 : qty;

  if (stpromo=="Y" && hjk<hrgpromo && hjk > hpp) {
    //dibawah promo
    swal({
      title: "Harga Jual kurang dari harga promo perlu otorisasi",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((yes) => {
      if (yes) {
        $('#modallogin').modal('show');
        $('#modallogin #ket').text("Harga Jual "+hjk+" Dibawah Harga Promo"+hrgpromo+"");
      }
    });
  } else if (stpromo=="N" && hjk < hjknet && hjk > hjkmin) {
  //dibawah hjknet 
  swal({
    title: "Harga Jual kurang dari HJK perlu otorisasi",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  })
  .then((yes) => {
    if (yes) {
      $('#modal_apphjk').modal('show');
      $('#modal_apphjk #ket').text("Harga Jual "+hjk+" Dibawah Harga Normal "+hjknet+"");
    }
  });
  
} else if (stpromo=="N" && hjk <= hjkmin && hjk > hpp) {
  //dibawah hjkmin
  swal({
    title: "Harga Jual kurang dari HJK minimal perlu otorisasi",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  })
  .then((yes) => {
    if (yes) {
      $('#modallogin').modal('show');
      $('#modallogin #ket').text("Harga Jual "+hjk+" Dibawah Harga Minimum"+hjkmin+"");
    }
  });
}else if(hjk <= hpp) {
  //dibawah hpp
  swal({
    title: "Harga Jual kurang dari batas HPP perlu otorisasi",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  })
  .then((yes) => {
    if (yes) {
      $('#modal_apphpp').modal('show');
      $('#modal_apphpp #ket').text("Harga Jual "+hjk+" Dibawah HPP");
    }
  });
} else if (qty<qtykirim) {
  aksi = function() {
    $("#qty").focus();
  }
  showMsg("Peringatan","Produk "+$("#produk").val()+" "+$("#namaproduk").val()+" sudah terkirim "+qtykirim+"\nQTY SO tidak boleh lebih kecil dari QTY Kirim",aksi);
} else{
  tambah_produk_cek();
}





}

function tambah_produk_cek() {
  $('.has-error').removeClass("has-error");
  PdANo = $('#produk').val();
  pdnama = $('#namaproduk').val();
  GdANo = $('#GdANo').val();
  SaNm = $('#SaNm').val();
  DSOQty = $('#qty').val();
  akses = "<?php echo $button ?>";
  DSOQty = isNaN(parseFloat(DSOQty))?0:parseFloat(DSOQty);
  if (pdnama.trim()=="" || PdANo.trim()=="") {
    act = function() {
      $('#produk').closest(".form-group").addClass("has-error");
      $('#produk').focus();
    }
    showMsg('Peringatan','Produk belum diisi',act);
  } else if(DSOQty<=0){
    act = function() {
      $('#qty').addClass("has-error");
      $('#qty').focus();
    }
    showMsg('Peringatan','QTY Produk belum diisi',act);
  } else if(GdANo.trim()==""){
    act = function() {
      $('#GdNm').addClass("has-error");
      $('#GdNm').focus();
    }
    showMsg('Peringatan','Gudang belum diisi',act);
  } else {
    action = $('#btn').val()
// SOANo = id_;

// seq++;
PdFml    = $("#pdfml").val();
merk     = $('#merk').val();
PdSeri   = $('#seri').val();
dis1     = $('#dis1').val();
dis2     = $('#dis2').val();
dis3     = $('#dis3').val();
disrp    = $('#disrp').val();
nett     = $('#nett').val();
hjknet   = $('#hjknet').val();
hjkmin   = $('#hjkmin').val();
hpl      = $('#pricelist').val();
qtykirim = $('#qtykirim').val();
qtyrj    = $('#qtyrj').val();
promo    = $('#ptab2 #promo').val();
hpp      = $('#hpp').val();
satuan   = $("#satuan").val();
GdANo    = $("#GdANo").val();
GdKd     = $("#GdKd").val();
GdNm     = $("#GdNm").val();
pb       = $("#pb").val();
DSOKirim = $("#DSOKirim").val();
total    = $("#total").val();
inseq    = $("#inseq").val();
kirim    = '';

if (DSOKirim=="I") {
  kirim = "INDENT";
}else if(DSOKirim=="K"){
  kirim = "KIRIM Gudang: "+GdKd;
}else if(DSOKirim=="D"){
  kirim = "DO AMBIL"+" Gudang: "+GdKd+" ("+pb+")";
}else if(DSOKirim=="P"){
  kirim = "PO by SO";
}else if(DSOKirim=="B"){
  kirim = "BWL : "+GdKd+" "+pb;
}

if (PdFml=="Y") {
  $.ajax({
    url: site+"sq/get_formula",
    type: "post",
    data: {
      'id':PdANo,'harga':nett,'seq':seq, 'inseq':inseq, 'qty':DSOQty, 'akses':akses, 
      'GdANo':GdANo, 'GdKd':GdKd, 'GdNm':GdNm, 'pb':pb, 'DSOKirim':DSOKirim,
      'pdfml':'N', 'dis1':dis1, 'dis2':dis2, 'dis3':dis3, 'disrp':disrp,
      'hjk':hjknet, 'hjknet':hjknet, 'hjkmin':hjkmin, 'hpl':hpl, 
      'qtykirim':qtykirim, 'qtyrj':qtyrj, 'promo':promo, 'hpp':hpp, 
      'total':total, 'kirim': kirim, 'btn':action, 'seq':$('#detseq').val()
    }
  }).done(function (data){
    ket = "i"
    tampil_tempo_sq('<?=$button?>')
    reset_pd()

    // $("#tbl_produk tbody").append(data)
    // hitung_total_so();
    // urut_seq();
    // seq = $("#tbl_produk tbody tr").length;
  }).fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR);
  });

} else {
  var dataz = {
    'pdano':PdANo, 'pdfml':PdFml, 'pdnm':pdnama, 'merk':merk, 
    'seri':PdSeri, 'dis1':dis1, 'dis2':dis2, 'dis3':dis3, 'disrp':disrp,
    'nett':nett, 'hjk':hjknet, 'hjknet':hjknet, 'hjkmin':hjkmin, 'hpl':hpl, 
    'qtykirim':qtykirim, 'qtyrj':qtyrj, 'promo':promo, 'hpp':hpp, 'pdsat':satuan, 
    'GdANo':GdANo, 'gudang':GdKd, 'GdNm':GdNm, 'pb':pb, 'bwl':DSOKirim, 
    'total':total, 'qty':DSOQty, 'kirim': kirim, 'btn':action, 'seq':$('#detseq').val()
  }

  $.ajax({
    url: site+"sq/insert_detail",
    type: "post",
    data: dataz
  }).done(function(data) {
    ket = "i";
    // if (data.trim()=="edit") {
    //   ket = "i";
    // }else if (data.trim()=="simpan") {
    //   ket = "i";
    // }
    tampil_tempo_sq('<?=$button?>')
    reset_pd()
  }).fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
  });


  //   tdo = '<tr onclick="edit_pdSO($(this),'+seq+')">';
  //   td =  '<td class="text-center">'+seq+'</td>'+
  //   '<td class="text-center">'+
  //   '<a href="javascript:void(0);" title="Hapus Produk SO" '+
  //   'onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+
  //   '<td class="text-center">'+GdKd+'</td>'+
  //   '<td class="text-center">'+PdFml+'</td>'+
  //   '<td class="text-center">'+PdANo+'</td>'+
  //   '<td>'+pdnama+'</td>'+
  //   '<td>'+merk+'</td>'+
  //   '<td class="text-center">'+satuan+'</td>'+
  //   '<td>'+PdSeri+'</td>'+
  //   '<td class="text-center">'+dis1+'</td>'+
  //   '<td class="text-center">'+dis2+'</td>'+
  //   '<td class="text-center">'+dis3+'</td>'+
  //   '<td class="text-center">'+disrp+'</td>'+
  //   '<td class="text-right">'+
  //   '<span class="nett">'+nett+'</span>'+
  //   '<span class="hjk" style="display:none">'+hjknet+'</span>'+
  //   '<span class="hjkmin" style="display:none">'+hjkmin+'</span>'+
  //   '<span class="pl" style="display:none">'+hpl+'</span>'+
  //   '<span class="hbeli" style="display:none">'+hpp+'</span>'+
  //   '<span class="seq" style="display:none">'+seq+'</span>'+
  //   '<span class="qtykirim" style="display:none">'+qtykirim+'</span>'+
  //   '<span class="qtyrj" style="display:none">'+qtyrj+'</span>'+
  //   '<input type="hidden" class="GdNm" name="GdNm['+seq+']" value="'+GdNm+'">'+
  //   '<input type="hidden" class="GdANo" name="GdANo['+seq+']" value="'+GdANo+'">'+
  //   '<input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+PdANo+'">'+
  //   '<input type="hidden" class="inPdSeri" name="PdSeri['+seq+']" value="'+PdSeri+'">'+
  //   '<input type="hidden" class="indis1" name="dis1['+seq+']" value="'+dis1+'">'+
  //   '<input type="hidden" class="indis2" name="dis2['+seq+']" value="'+dis2+'">'+
  //   '<input type="hidden" class="indis3" name="dis3['+seq+']" value="'+dis3+'">'+
  //   '<input type="hidden" class="indisrp" name="disrp['+seq+']" value="'+disrp+'">'+
  //   '<input type="hidden" class="innett" name="nett['+seq+']" value="'+nett+'">'+
  //   '<input type="hidden" class="inhjkmin" name="hjkmin['+seq+']" value="'+hjkmin+'">'+
  //   '<input type="hidden" class="inDSOQty" name="DSOQty['+seq+']" value="'+DSOQty+'">'+
  //   '<input type="hidden" class="inhpp" name="hpp['+seq+']" value="'+hpp+'">'+
  //   '<input type="hidden" class="inqtykirim" name="qtykirim['+seq+']" value="'+qtykirim+'">'+
  //   '<input type="hidden" class="inqtyrj" name="qtyrj['+seq+']" value="'+qtyrj+'">'+
  //   '<input type="hidden" class="inseq" name="inseq['+seq+']" value="'+inseq+'">'+
  //   '<input type="hidden" class="inDSOKirim" name="inDSOKirim['+seq+']" value="'+DSOKirim+'">'+
  //   '<input type="hidden" class="inPB" name="inPB['+seq+']" value="'+pb+'">'+
  //   '<input type="hidden" class="inDSOGdg" name="inDSOGdg['+seq+']" value="'+GdKd+'">'+
  //   '</td>'+
  //   '<td class="text-right">'+DSOQty+'</span></td>'+
  //   '<td class="text-right text-bold">'+total+'</td>'+
  //   '<td>'+kirim+'</td>';
  //   tdc = '</tr>';
  //   if (ket=="i") {
  //     $("#tbl_produk tbody").append(tdo+td+tdc);
  //   } else if (ket=="u") {
  //     tr = $("#tbl_produk tbody tr.info");
  //     $(tr).html(td);
  //     ket ="i";
  //     $("#produk").removeAttr("disabled");
  //   }
  //   reset_pd();
  //   hitung_total_so();
  //   urut_seq();
}
}
}

function tampil_tempo_sq(a='inssq') {
  $.ajax({
    url: site+"sq/get_sq_tempo/"+a,
    type: "post",
    data: {},
    beforeSend: function() {
      loading = "<tr><td colspan='8' class='text-center'><i class='fa fa-spinner fa-spin fa-2x'></i> Loading...</td></tr>"
      $("#tbl_produk tbody").html(loading)
    }
  })
  .done(function(data) {
    $("#tbl_produk tbody").html(data)
    hitung_total_so()
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown)
  });
}

function get_maxseq() {
  tr = $("#tbl_produk tbody tr")
  max = 0
  for (var i = 0; i < tr.length; i++) {
    seq = parseFloat($(tr[i]).find(".seq").text());
    if (seq>max) {
      max = seq
    }
  }
  return max;
}

function urut_seq() {
  tr = $("#tbl_produk tbody tr");
  for (var i = 0; i < tr.length; i++) {
    nmr = i+1;
    td = $(tr[i]).find("td");
    $(tr[i]).attr("onclick","edit_pdSO($(this),"+nmr+")");
    $(td[0]).html(nmr);
    $(tr[i]).find("input.GdNm").attr("name","GdNm["+nmr+"]");
    $(tr[i]).find("input.GdANo").attr("name","GdANo["+nmr+"]");
    $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
    $(tr[i]).find("input.inPdSeri").attr("name","PdSeri["+nmr+"]");
    $(tr[i]).find("input.indis1").attr("name","dis1["+nmr+"]");
    $(tr[i]).find("input.indis2").attr("name","dis2["+nmr+"]");
    $(tr[i]).find("input.indis3").attr("name","dis3["+nmr+"]");
    $(tr[i]).find("input.indisrp").attr("name","disrp["+nmr+"]");
    $(tr[i]).find("input.innett").attr("name","nett["+nmr+"]");
    $(tr[i]).find("input.inhjkmin").attr("name","hjkmin["+nmr+"]");
    $(tr[i]).find("input.inDSOQty").attr("name","DSOQty["+nmr+"]");
    $(tr[i]).find("input.inhpp").attr("name","hpp["+nmr+"]");
    $(tr[i]).find("input.inqtykirim").attr("name","qtykirim["+nmr+"]");
    $(tr[i]).find("input.inqtyrj").attr("name","qtyrj["+nmr+"]");
    $(tr[i]).find("input.inseq").attr("name","inseq["+nmr+"]");
    $(tr[i]).find("input.inDSOKirim").attr("name","inDSOKirim["+nmr+"]");
    $(tr[i]).find("input.inPB").attr("name","inPB["+nmr+"]");
    $(tr[i]).find("input.inDSOGdg").attr("name","inDSOGdg["+nmr+"]");
    $(tr[i]).find("input.inSaANo").attr("name","inSaANo["+nmr+"]");
  }
}

function otorisasi_tdp(){
  user = $('#modal_tdp #user').val();
  pass = $('#modal_tdp #pass').val();
  SOANo = $('#SOANo').val();
  $.ajax({
    url: site+"sq/otorisasi_tdp",
    type: "post",
    data: {'user':user, 'pass':pass, 'SOANo':SOANo},
    beforeSend : function() {
      $("#loading").show();
    }
  })
  .done(function (data){
    $('#modal_tdp #pesan').text("");
    var obj = JSON.parse(data);
    $('#modal_tdp #pesan').text(obj[0].pesan);
    $('#modal_tdp #cek').text(obj[0].cek);
    if (obj[0].akses=='aptdp') {
      $('#modal_tdp').modal('hide');
      $('#stts_limit').val("Y");
      acctdp = true;
      $('#btn_simpan').click();
    }
    $("#loading").hide();
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

function otorisasi_hpp(){
  user = $('#modal_apphpp #user').val();
  pass = $('#modal_apphpp #pass').val();
  SOANo = $('#SOANo').val();
  $.ajax({
    url: site+"sq/otorisasi_hpp",
    type: "post",
    data: {'user':user, 'pass':pass, 'SOANo':SOANo}
  })
  .done(function (data){
    $('#modal_apphpp #pesan').text("");
    var obj = JSON.parse(data);
    $('#modal_apphpp #pesan').text(obj[0].pesan);
    $('#modal_apphpp #cek').text(obj[0].cek);
    if (obj[0].akses=='apso2') {
      $('#modal_apphpp').modal('hide');
      tambah_produk_cek();
    }
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    console.log(jqXHR);
  });

}

function otorisasi_hjk(){
  user = $('#modal_apphjk #userhjk').val();
  pass = $('#modal_apphjk #passhjk').val();
  SOANo = $('#SOANo').val();
  $.ajax({
    url: site+"sq/otorisasihjk",
    type: "post",
    data: {'user':user, 'pass':pass, 'SOANo':SOANo }
  })
  .done(function (data){
    var obj = JSON.parse(data);
    $('#modal_apphjk #pesan').text(obj[0].pesan);
    $('#modal_apphjk #cek').text(obj[0].cek);
// $('#hjkmin').val('0');
if (obj[0].akses=='apso3') {
  $('#modal_apphjk').modal('hide');
  tambah_produk_cek();
}
})
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

function otorisasi_hrg(){
  user = $('#modallogin #userhjkmin').val();
  pass = $('#modallogin #passhjkmin').val();
  SOANo = $('#SOANo').val();
  $.ajax({
    url: site+"sq/otorisasi",
    type: "post",
    data: {'user':user, 'pass':pass, 'SOANo':SOANo }
  })
  .done(function (data){
    var obj = JSON.parse(data);
    $('#modallogin #pesan').text(obj[0].pesan);
    $('#modallogin #cek').text(obj[0].cek);
// $('#hjkmin').val('0');
if (obj[0].akses=='apso1') {
  $('#modallogin').modal('hide');
  tambah_produk_cek();
}
})
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

function hapus_ok(kode, seq) {
  $.ajax({
    url: site+"sq/hapus_detail",
    type: "post",
    data: {'kode':kode, 'seq':seq}
  })
  .done(function(data) {
    if (data.trim()=="OK") {
      tampil_tempo_sq('<?=$button?>');
    }else{
      showMsg("Peringatan", data);
    }

  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
  });
}

function hapus_produk(a, seq) {
  aksi_hapus = function(a) {
    qtykirim  = $($(a).closest('tr').find("td>.qtykirim")).text();
    if (qtykirim!="0") {
      showMsg("Peringatan","Tidak dapat Hapus Produk, Sudah Ada Pengiriman");
    }else{
      pdno = $($(a).closest('tr').find("td")[4]).text();
      pdnm = $($(a).closest('tr').find("td")[5]).text();
      seqhps  = $($(a).closest('tr').find("td>.seq")).text();
      swal({
        title: "Konfirmasi Hapus Produk",
        text: "Yakin hapus Produk "+pdno+" - "+pdnm+" dalam SO ini?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if(willDelete) {
          hapus_ok(pdno, seq)
          reset_pd()
// $(a).closest('tr').remove();
// reset_pd();
hitung_total_so();
// urut_seq();
} 
});
    }
  }
  aksi_hapus(a);
}

function hitung_total_so(){
  row = $('#tbl_produk tbody>tr');
  total = 0;
  for (var i = 0; i < row.length; i++) {
    hrg = $($(row[i]).find("td")[15]).text();
    hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
    total += isNaN(hrg)?0:hrg;
  }
  $("#SOValue").val(rp(total));
  $("#totoprod").val(rp(total));
}

function hitung(){
  hrg   = parseFloat($("#hjk").val().replace(/[^0-9-.]/g,''));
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
  nett = parseFloat($('#nett').val().replace(/[^0-9-.]/g,''));
  hrg  = parseFloat($("#hjk").val().replace(/[^0-9-.]/g,''));
  dis1 = (hrg-nett)*100/hrg;
  $("#dis1").val(dis1.toLocaleString(locale, {minimumFractionDigits: 2}));
  $("#dis2").val("0");
  $("#dis3").val("0");
  $("#disrp").val("0");
}

function edit_pdSO(a,s){
//ket = s; // ket = "u";
$('#detseq').val(s)
$("#produk").attr("disabled",true);
tr = $(a).closest('tr');
$('tbody>tr').removeClass("info");
$(tr).addClass("info");
$("#btn_tambah_pd").html('<i class="fa fa-check"></i>');
$("#btn_tambah_pd").attr("title",'Simpan Perubahan');
pdano = $($(tr).find("td")[4]).text();
pdnm  = $($(tr).find("td")[5]).text();
pdmr  = $($(tr).find("td")[6]).text();
pdst  = $($(tr).find("td")[7]).text();
pdsr  = $($(tr).find("td")[8]).text();
dis1  = $($(tr).find("td")[9]).text();
dis2  = $($(tr).find("td")[10]).text();
dis3  = $($(tr).find("td")[11]).text();
disrp = $($(tr).find("td")[12]).text();
nett  = $($(tr).find("td>.nett")).text();
hjk   = $($(tr).find("td>.hjk")).text();
hjkmin = $($(tr).find("td>.hjkmin")).text();
pl    = $($(tr).find("td>.pl")).text();
hbeli = $($(tr).find("td>.hbeli")).text();
inseq = $($(tr).find("td>.inseq")).val();
pb = $($(tr).find("td>.inPB")).val();
DSOKirim = $($(tr).find("td>.inDSOKirim")).val();
GdKd = $($(tr).find("td>.inDSOGdg")).val();
GdNm = $($(tr).find("td>.GdNm")).val();
GdANo = $($(tr).find("td>.GdANo")).val();
inseq = $($(tr).find("td>.inseq")).val();
qty   = $($(tr).find("td")[14]).text();
total = $($(tr).find("td")[15]).text();
qtykirim = $($(tr).find("td>.qtykirim")).text();
qtyrj = $($(tr).find("td>.qtyrj")).text();

//hitung hjk
hjk = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));
hjk = hjk*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));
hjk = hjk*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));
hjk = hjk*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));

$("#produk").val(pdano);
$("#namaproduk").val(pdnm);
$("#merk").val(pdmr);
$("#satuan").val(pdst);
$("#seri").val(pdsr);
$("#qty").val(qty);
$("#dis1").val(dis1);
$("#dis2").val(dis2);
$("#dis3").val(dis3);
$("#disrp").val(disrp);
$('#total').val(total);
$('#nett').val(nett);
$('#pricelist').val(pl);
$('#hjk').val((hjk));
$('#hjkmin').val(hjkmin);
$('#hpp').val(hbeli);
$('#pb').val(pb);
$('#GdANo').val(GdANo);
$('#GdKd').val(GdKd);
$('#GdNm').val(GdNm);
$('#DSOKirim').val(DSOKirim);
$('#hpp').val(hbeli);
$('#qtykirim').val(qtykirim);
$('#qtyrj').val(qtyrj);
$('#inseq').val(inseq);
}

function reset_pd() {
  ket = "i";
  $('#detseq').val(0)
  stpromo = "N";
  $('#produk').removeAttr("disabled");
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
  $('#pricelist').val('0');
  $('#hjk').val('0');
  $('#hjkmin').val('0');
  $('#hpp').val('0');
  $('#qtykirim').val('0');
  $('#qtyrj').val('0');
  $('#DSOKirim').val('');
  $('#pb').val('');
  $('#GdKd').val('');
  $('#GdNm').val('');
  $('#GdANo').val('');
  $('#ptab2 #promo').text('');
  $('#produk').focus();
}

function pilih(tr) {
  td = $(tr).find('td');
  TgANo = $(td[2]).text();
  TgNm = $(td[3]).text();
  td_isi = '<tr><td width="60">'+
  '<a href="javascript:void(0);" title="Hapus Tag SO" onclick="hapus_tagpromo($(this))"'+
  'class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a>\n'+
  '<a href="<?php echo site_url('tagpromo'); ?>?q='+TgANo+'" '+
  'class="btn btn-default btn-xs" target="_blank"><i class="fa fa-link"></i></a>'+
  '<input type="hidden" class="inTag" name="TgANo[]" value="'+TgANo+'">'+
  '</td><td>'+TgNm+'</td></tr>';
  $("#data_tag tbody").append(td_isi);
  urut_seqtag();
}

function hapus_tagpromo(a) {
  tr = $(a).closest('tr');
  $(tr).remove();
  urut_seqtag();
}

function urut_seqtag() {
  tr = $("#data_tag tbody tr");
  for (var i = 0; i < tr.length; i++) {
    $(tr[i]).find("input.inTag").attr("name","TgANo["+i+"]");
  }
}

var sq_scaned = [];

function tampil_produk_sq() {
  SOANo = $('#refsq').val();
  so = $('#SOANo').val();
  maxseq = get_maxseq()+1;
  $.ajax({
    url: site+"sq/get_produk_sq",
    type: "post",
    data: {'SOANo':SOANo, 'so':so,'seq':maxseq}
  })
  .done(function (data){
    if (!sq_scaned.includes(SOANo)) {
      $("#tbl_produk tbody").append(data);
      sq_scaned.push(SOANo);
      hitung_total_so();
      urut_seq();
      $(".edt").hide();
      $(".sp").show();
    } else {
      showMsg("Peringatan","Nomor SQ "+SOANo+" sudah di inputkan");
      $("#refsq").val("");
    }
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus +"\n" + jqXHR.responseText, errorThrown);
  });
}

function valid(paren) {
  input = $(paren).find("input.required");
  $(input).closest("div").find(".msg").removeClass("text-danger");
  $(input).closest("div").find(".msg").text("");
  is_valid = true;
  for (var i = 0; i < input.length; i++) {
    if ($(input[i]).val()=='') {
      $(input[i]).closest("div").find(".msg").text("wajib diisi");
      $(input[i]).closest("div").find(".msg").addClass("text-danger");
      is_valid = false;
    }
    if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
      if (parseFloat($(input[i]).val())<=0) {
        $(input[i]).closest("div").find(".msg").text("Harus lebih besar dari 0");
        $(input[i]).closest("div").find(".msg").addClass("text-danger");
        is_valid = false;
      }
    }
  } 
  return is_valid;
}

function tampil_pd() {
  SOANo = $('#SOANo').val();
  $.ajax({
    url: site+"sq/get_produk_so/<?php echo $button ?>",
    type: "post",
    data: {'SOANo':SOANo}
  })
  .done(function (data) {
    $("#tbl_produk tbody").html(data)
    $(".edt").hide()
    $(".sp").show()
    hitung_total_so()
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown)
    console.log(jqXHR)
  });
}

function cari_produk(){
  $.ajax({
    url: site+"sq/tblcari_produk",
    type: "post",
    data : {}
  })
  .done(function (data){
    $("#tblcari_produk tbody").html(data);
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
  });
  $('#modalcaripd').modal('show');
}


//produk

function promo_link(a){
  pdno = $($(a).closest('tr').find("td")[3]).text();
  $.ajax({
    url: site+"sq/promo_link",
    type: "post",
    data: {'pdno':pdno}
  })
  .done(function (data){
    $('#modal_promo').modal('show');
    $('#modal_promo #table_promo tbody').html(data);

  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
  });
}

function hitung_point(){
  row = $('#tbl_produk tbody>tr');
  totpoin =0;
  for (var i = 0; i < row.length; i++) {
    hjkmin = $($(row[i]).find("td>.hjkmin")).text();
    hjkmin = parseFloat(hjkmin.replace(/[^0-9-.]/g,''));
    hjk = $($(row[i]).find("td>.hjk")).text();
    hjk = parseFloat(hjk.replace(/[^0-9-.]/g,''));
    qty = $($(row[i]).find("td>.inDSOQty")).val();
    if (hjk>hjkmin) {
      totpoin += hjk*qty;
    }
  }
  if (totpoin>=100000) {
    point = (totpoin/100000);
  }else{
    point =0;
  }
  $("#totpoint").val(Math.floor(point));
}
function gotoref() {
  tipe = $("#tab4 #tipe option:selected").data('jns');
  refno = encodeURI($('#refgiro').val());
  url = "";
  if (tipe.trim()=="V") {
    url = "voucer?q="+refno;
  } else if(tipe.trim()=="G") {
    url = "giro_masuk?q="+refno;
  } else if(tipe.trim()=="T") {
    url = "transfer_masuk?q="+refno;
  } else if(tipe.trim()=="R") {
    url = "rj?q="+refno;
  }
  if (url!="" && refno.trim()!="") {
    javascript:window.open('<?php echo base_url() ?>'+url,'_blank');
  }
}
</script>
