<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" id="btn" value="<?php echo $button ?>">
  <input type="hidden" name="detseq" id="detseq" value=0>
  <div class="box box-danger">
    <div class="box-header with-border " style="background: #f9f9f9;box-shadow: 0px 3px 9px -5px #000;">
      <div class="row" style="margin: 0">
        <div class="col-md-6">
        </div>
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-addon bg-blue text-bold" style="border: 0">Total Rp.</span>
            <input value="<?php echo $SOValue==0?'0':$SOValue; ?>" type="text" readonly name="SOValue" id="SOValue" class="form-control input-lg currency text-right bg-blue text-bold" style="border: 0">
          </div>
        </div>
      </div>
      <div class="row" style="margin: 0; margin-top: 15px;">
        <div class="form-horizontal">
          <div class="form-group">
            <label class="col-sm-1 control-label text-left">SO#</label>
            <div class="col-sm-2">
              <input type="text" class="form-control input-sm" readonly name="SOANo" id="SOANo" placeholder="(OTOMATIS)" value="<?php echo $SOANo ?>" />
            </div>
            <label class="col-sm-1 control-label text-left">Tgl SQ</label>
            <div class="col-sm-2">
              <div class="input-group">
                <input readonly type="text" class="form-control input-sm <?php echo $button=="simpan"?"date":"" ?>" name="SOTgl" id="SOTgl" value="<?php echo tgl($SOTgl) ?>" />
                <div class="input-group-btn" style="width: 35%; padding-left: 2px;">
                  <input readonly type="text" class="form-control input-sm" name="SOJam" id="SOJam" value="<?php echo date("H:i") ?>" />
                </div>
              </div>
            </div>
            <label class="col-sm-1 control-label text-left">Tgl Finalize</label>
            <div class="col-sm-2">
              <div class="input-group">
                <input type="text" class="form-control input-sm" readonly name="SOTglFnlz" id="SOTglFnlz" value="<?php echo tgl($SOTglFnlz) ?>" />
                <div class="input-group-btn">
                  <button disabled type="button" onclick="ubah_finalize()" class="btn btn-danger btn-sm" title="Finalize"><i class="fa fa-pencil"></i></button>
                </div>
              </div>
            </div>
            <label class="col-sm-1 control-label text-left">Tipe SO</label>
            <div class="col-sm-2">
              <select class="form-control input-sm" name="SOTipe" id="SOTipe">
                <option value="K" <?php echo $SOTipe=="K"?"selected":"" ?>>Konsumen</option>
                <option value="D" <?php echo $SOTipe=="D"?"selected":"" ?>>Distribusi</option>
                <option value="C" <?php echo $SOTipe=="C"?"selected":"" ?>>Toko</option>
              </select>
            </div>
          </div>
        </div>
      </div>

    </div>
    <div class="box-body">
      <!-- Tabs -->
      <div class="nav-tabs-custom" id="so_tab">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li id="litab"><a href="#tabproduk" data-toggle="tab" aria-expanded="false">Produk</a></li>
          <?php if ($button!="simpan"): ?>
            <!-- <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li> -->
          <?php endif ?>
        </ul>
        <div class="tab-content" style="border: 1px solid #ddd;">
          <!-- Tab 1 -->
          <div class="tab-pane active" id="tab1">
            <div class="row" style="margin: 0;">
              <div class="col-sm-6">
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-4 text-left">Request Faktur Pajak</label>
                    <div class="col-sm-8">
                      <label class="radio-inline">
                        <input type="radio" id="sofpY" name="SOFP" value="Y" <?php echo $SOFP=="Y"?"checked":""; ?>>Ya
                      </label>
                      <label class="radio-inline">
                        <input type="radio" id="sofpN" name="SOFP" value="N" <?php echo $SOFP=="Y"?"":"checked"; ?>>Tidak
                      </label>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Sales</label>
                    <div class="col-sm-8">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:90px">
                          <input readonly type="text" name="SaANo" id="SaANo" class="form-control input-sm" value="<?php echo $SaANo ?>">
                        </div>
                        <input type="text"  placeholder="Kode/Nama Sales" name="SaNm" id="SaNm" class="form-control input-sm" value="<?php echo $SaNm ?>">
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#SaANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales" style="border-left: none;border-top-left-radius: 0;border-bottom-left-radius: 0;"><i class="fa fa-link"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Keterangan <?php echo form_error('SOKet') ?></label>
                    <div class="col-sm-8">
                      <textarea required class="form-control input-sm" name="SOKet" id="SOKet" rows="3"><?php echo $SOKet; ?></textarea>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-12"><hr style="margin: 5px 0;"></div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Kartu Member</label>
                    <div class="col-sm-8">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:130px">
                          <input placeholder="No Kartu" type="text" name="CsMbNo" id="CsMbNo" class="form-control input-sm" value="<?php echo $CsMbNo ?>">
                        </div>
                        <input type="text" name="CsMbNm" readonly id="CsMbNm" class="form-control input-sm" value="<?php echo $CsMbNm ?>">
                        <div class="input-group-btn">
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Customer</label>
                    <div class="col-sm-8">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:80px">
                          <input required readonly type="text" placeholder="Ketik Nama" name="csno" id="csno" class="form-control input-sm" value="<?php echo $CsANo==""?"0000437":$CsANo ?>">
                        </div>
                        <input required type="text" name="csnm" id="csnm" class="form-control input-sm" value="<?php echo $SOCsNm!=""?$SOCsNm:"CASH PERORANGAN" ?>" autocomplete="off">
                        <input type="hidden" name="limit" id="limit" class="form-control input-sm" value="<?php echo $CsLimit ?>">
                        <input type="hidden" name="stts_limit" id="stts_limit" class="form-control input-sm" value="N">
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen?q=") ?>'+$('#csno').val(),'_blank');" class="btn btn-sm btn-default" title="Link Customer"><i class="fa fa-link"></i></button>                        
                        </div>
                      </div>
                    </div>
                    <p id="pesancus"></p>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Alamat</label>
                    <div class="col-sm-8">
                      <textarea class="form-control input-sm" name="so_alamat" id="so_alamat" rows="3"><?php echo $SOAlmt ?></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Tab Produk -->
          <div class="tab-pane" id="tabproduk">
            <!-- hidden produk so-->
            <div class="panel-action" style="width: 50px; display: block; height: 120px; background: #eee; padding: 2px; float: left;">
              <button type="button" onclick="reset_pd()" class="btn btn-default btn-block btn-sm" title="Tambah Detail"><i class="fa fa-file fa-2x"></i></button>
              <button type="button" onclick="tambah_produk()" class="btn btn-success btn-block btn-sm" title="OK"><i class="fa fa-check fa-2x"></i></button>
            </div>

            <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
              <div class="col-sm-12 bg-gray" style="padding: 10px;margin-bottom: 5px; display: none;">
                <span class="text-danger" id="msg_pd"></span>
              </div>  

              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon"><strong>Produk : </strong></span>
                  <input style="width: 15%" type="search" class="form-control input-sm required" name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit"/>
                  <input style="width: 45%" type="search" readonly class="form-control input-sm required" name="namaproduk" id="namaproduk" />
                  <input style="width: 20%" type="search" readonly class="form-control input-sm" name="merk" id="merk" />
                  <input style="width: 20%" type="search" readonly class="form-control input-sm" name="satuan" id="satuan" />
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon"><strong>QTY : </strong></span>
                  <input style="width: 100px" placeholder="Qty" onchange="hitung()" onkeyup="hitung()" type="text" class="form-control input-sm required enter" name="qty" id="qty"/>

                  <span class="input-group-addon"><strong>Seri : </strong></span>
                  <input type="text" class="form-control input-sm" name="seri" id="seri" style="width: 130px">

                  <span class="input-group-addon"><strong>Harga Rp : </strong></span>
                  <input type="text" name="hjk" onchange="hitung()" onkeyup="hitung()" id="hjk" style="width: 130px" class="form-control input-sm currency text-right required" value="0">
                  <input type="hidden" name="hjkmin" id="hjkmin" value="0">
                  <input type="hidden" name="hjknet" id="hjknet" value="0">
                  <input type="hidden" name="hpp" id="hpp" value="0">
                  <input type="hidden" name="pdfml" id="pdfml" value="N">
                  <input type="hidden" name="qtykirim" id="qtykirim" value="0">
                  <input type="hidden" name="qtyrj" id="qtyrj" value="0">
                  <input type="hidden" name="inseq" id="inseq" value="0">

                  <span class="input-group-addon"><strong>Disc. : </strong></span>
                  <input type="number" max="100" name="dis1" onchange="hitung()" onkeyup="hitung()" id="dis1" class="form-control input-sm" value="0">
                  <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
                  <input type="number" max="100" name="dis2" onchange="hitung()" onkeyup="hitung()" id="dis2" class="form-control input-sm" value="0">
                  <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
                  <input type="number" max="100" name="dis3" onchange="hitung()" onkeyup="hitung()" id="dis3" class="form-control input-sm" value="0">
                  <span class="input-group-addon" style="background: #eeeeee;border: none;">% + Rp</span>
                  <input type="text" name="disrp" onchange="hitung()" onkeyup="hitung()" id="disrp" class="form-control input-sm currency" value="0">

                </div>
              </div>

              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon"><strong>Ket : </strong></span>
                  <select class="form-control input-sm" name="DSOKirim" id="DSOKirim">
                    <option value="B">BWL</option>
                    <option value="K">KIRIM</option>
                    <option value="D">DO AMBIL</option>
                    <option value="I">INDENT</option> 
                    <option value="P">PO by SO</option>
                  </select>
                  <span class="input-group-addon"><strong>Gudang : </strong></span>
                  <input style="width: 30%" type="search" class="form-control input-sm required" name="GdANo" id="GdANo" readonly/>
                  <input style="width: 70%" type="search" class="form-control input-sm required" name="GdNm" id="GdNm" />
                  <input type="hidden" name="GdKd" id="GdKd" />
                </div>
              </div>
            </div>

            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><strong>Pricelist Rp : </strong></span>
                <input type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">

                <span class="input-group-addon"><strong>Nett Rp : </strong></span>
                <input type="text" name="nett" id="nett" readonly onchange="hitung_dis()" onkeyup="hitung_dis()" class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
                <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>
                <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
              </div>
            </div>
            <div class="row" style="padding: 15px; padding-top: 0;">
              <div class="col-sm-12" style="margin-top:15px;">
                <div class="">
                  <table class="table table-bordered table-striped" id="tbl_produk">
                    <thead>
                      <tr id="bg-tabel">
                        <th nowrap class="text-center">No</th>
                        <th nowrap class="text-center" width="10">Hapus</th>
                        <th nowrap class="text-center">Gudang</th>
                        <th nowrap class="text-center">FML</th>
                        <th nowrap class="text-center">No Produk</th>
                        <th nowrap class="text-center">Nama Produk</th>
                        <th nowrap class="text-center">Merk</th>
                        <th nowrap class="text-center">Satn</th>
                        <th nowrap class="text-center">Seri</th>
                        <th nowrap class="text-center">%1</th>
                        <th nowrap class="text-center">%2</th>
                        <th nowrap class="text-center">%3</th>
                        <th class="text-center" style="font-size: 10px; vertical-align: middle; line-height: 1;">Disc<br>Rp</th>
                        <th nowrap class="text-center">Nett</th>
                        <th nowrap class="text-center">Qty</th>
                        <th nowrap class="text-center">Total</th>
                        <th nowrap class="text-center">Kiriman</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                      <tr class="warning">
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >&nbsp;</td>
                        <td >0</td>
                        <td >0</td>
                        <td >0</td>
                        <td></td>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
    <!-- tab -->
    <div >
      <b>Akses Terakhir : <?php echo $user ?> Pada : <?php echo $tgl ?></b>
    </div>
  </div>
  <!-- end box -->
</form>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>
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
  
  } else if (stpromo=="N" && hjk < hjkmin && hjk > hpp) {
  //dibawah hjkmin
    swal({
      title: "Harga Jual "+hjk+" kurang dari "+hjkmin+" minimal perlu otorisasi",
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
