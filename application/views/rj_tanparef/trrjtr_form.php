<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button ?>">
  <div class="box box-primary">
    <div class="box-header with-border">
    </div>
    <div class="box-body form-horizontal">
      <div class="col-sm-8">
        <div class="form-group">
          <label class="col-sm-2 control-label text-left">#RETUR</label>
          <div class="col-sm-10">
            <input style="width:220px" readonly type="text" class="form-control input-sm" name="RJANo" id="RJANo" placeholder="AUTO" value="<?php echo $RJANo; ?>" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label text-left">Tanggal RJ</label>
          <div class="col-sm-10">
            <input style="width:220px" readonly type="text" class="form-control input-sm" name="tglrj" id="tglrj" value="<?php echo $RJTgl ?>" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label text-left">Kode Gudang</label>
          <div class="col-sm-10">
            <div class="input-group" style="width:100%">
              <div class="input-group-btn" style="width:220px">
                <select required name="GdANo" id="GdANo" class="form-control input-sm required" onclick="$('#gudang').val($(this).find('option:selected').attr('nama'))">
                  <option value="<?php echo $GdANo; ?>"><?php echo $GdKd; ?></option>
                  <?php foreach ($gudang as $row) {
                    echo "<option nama='$row->GdNm' value='$row->GdANo'><b>".$row->GdKd." - ".$row->GdNm."</option>";
                  } ?>
                </select>
              </div>
              <input required readonly type="text" name="gudang" onchange="" id="gudang" class="form-control input-sm required" value="<?php echo $GdNm; ?>">
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo base_url() ?>gudang?q='+$('#GdANo').val(),'_blank');" class="btn btn-sm btn-default" title="Link Customer"><i class="fa fa-link"></i></button>                        
              </div>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="col-sm-2 control-label text-left">Customer</label>
          <div class="col-sm-10">
            <div class="input-group" style="width:100%">
              <div class="input-group-btn" style="width:220px">
                <input required="" readonly="" type="text" placeholder="Ketik Nama" name="csno" id="csno" class="form-control input-sm input-sm" value="<?php echo $CsANo; ?>">
              </div>
              <input required type="text" name="csnm" id="csnm" class="form-control input-sm input-sm" value="<?php echo $SOCsNm; ?>" autocomplete="off">
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo base_url() ?>konsumen?q='+$('#csno').val(),'_blank');" class="btn btn-sm btn-default" title="Link Customer"><i class="fa fa-link"></i></button>                        
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="panel panel-default" style="border: 2px #212020 dotted;">
          <div class="panel-heading">
            <h3 class="panel-title text-center">Realisasi BM</h3>
          </div>
          <div class="panel-body">
            <div class="form-horizontal">
              <div class="form-group">
                <label class="control-label col-sm-5 text-left">Tanggal BM</label>
                <div class="col-sm-7">
                  <input type="text" readonly class="form-control input-sm input-sm date" name="RJTglBM" id="RJTglBM" value="<?php echo $RJTglBM; ?>" />
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-5 text-left">Potongan Pembyran</label>
                <div class="col-sm-7">
                  <div class="input-group">
                    <input readonly type="text" class="form-control input-sm input-sm" name="RJRefBSO" id="RJRefBSO" placeholder="potongan pembayaran" value="<?php echo $RJRefBSO; ?>" />    
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#RJRefBSO').val().substr(0,15).replace('/','_'),'_blank');" class="btn btn-default btn-sm" title="Link idcustomer"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-5 text-left">TOTAL Rp </label>
                <div class="col-sm-7">
                  <input style="background: #337ab7;color: #fff;border-color: #337ab7;" type="text" class="text-right bold form-control input" name="total" id="total"/>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="nav-tabs-custom col-md-12">
        <ul class="nav nav-tabs" id="tabrj">
          <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
        </ul>
        <div class="tab-content bg">
          <div class="tab-pane" id="tab1">
            <div class="form-group">
              <label class="col-sm-2 control-label text-left">Sales</label>
              <div class="col-md-10">
                <div class="input-group" style="width: 600px;">
                  <div class="input-group-btn" style="width:180px">
                    <input readonly type="text" name="SaANo" id="SaANo" class="form-control input-sm" value="<?php echo $SOSales; ?>"> 
                  </div>
                  <input required type="text" name="SaNm" id="SaNm" class="form-control input-sm" value="<?php echo $SaNm; ?>" autocomplete="off"> 
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#idsales').val(),'_blank');" class="btn btn-default btn-sm" title="Link sales"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-2 control-label text-left">Keterangan</label>
              <div class="col-md-10">
                <textarea style="width: 600px;" required class="form-control input-sm" name="RJKet" id="RJKet"><?php echo $RJKet; ?></textarea> 
              </div>
            </div>
          </div>
          <!-- end tab -->
          <!-- tab info produk -->
          <div class="tab-pane active" id="tab2">
            <div class="row">
              <div class="panel-action" style="width: 37px;
              display: block;
              height: 162px;
              background: #eee;
              padding: 2px;
              float: left;">
              <button type="button" id="btn_dnew" onclick="new_detail()" class="btn btn-default btn-block btn-xs" title="Tambah Baru"><i class="fa fa-file"></i></button>
              <button type="button" disabled="" id="btn_dsave" onclick="simpan_detail()" class="btn btn-success btn-block btn-xs" title="Simpan"><i class="fa fa-check"></i></button>
              <button type="button" disabled="" id="btn_dclose" onclick="batal_detail()" class="btn btn-danger btn-block btn-xs" title="Hapus"><i class="fa fa-close"></i></button>
            </div>
            <div class="input-group">
              <span class="input-group-addon"><strong>Produk : </strong></span>
              <div class="input-group-btn">
                <button type="button" onclick="cari_produk()" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-search"></i></button>
              </div>
              <input style="width: 30%" type="search" readonly="" class="form-control input-sm" name="produk" id="produk" autocomplete="off">
              <input style="width: 30%" type="search" readonly="" class="form-control input-sm" name="namaproduk" id="namaproduk">
              <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="merk" id="merk">
              <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="satuan" id="satuan">
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
            <div class="form-group" style="padding: 5px">
              <label class="col-sm-1 control-label text-left">Quantity</label>
              <input onchange="hitung()" onkeyup="hitung()" style="width:200px;margin: 4px;" type="number" class="form-control input-sm" name="qty" id="qty" value="0" />
              <label class="col-sm-1 control-label text-left">Seri</label>
              <input style="width:200px;margin: 4px;" type="text" class="form-control input-sm" name="pdseri" id="pdseri" value="" />
              <label class="col-sm-1 control-label text-left">Harga</label>
              <input onchange="hitung()" onkeyup="hitung()" style="width:200px;margin: 4px;" type="number" class="form-control input-sm" name="harga" id="harga" value="0" />
              <label class="col-sm-1 control-label text-left">Total</label>
              <input readonly style="width:200px;margin: 4px;" type="number" class="form-control input-sm" name="nett" id="nett" value="0" />
              <input type="hidden" id="inseq">
              <input type="hidden" id="hpp">
              <input type="hidden" id="PdFml" value="N">
            </div>
          </div>

          <div class="row" style="padding: 5px;">
            <div class="col-md-12">
              <table class="table table-bordered table-responsive" id="tbl_produk">
                <thead>
                  <tr>
                    <th>No</th>
                    <th class="text-center">action</th>
                    <th class="text-center">Kode</th>
                    <th class="text-center">Produk</th>
                    <th class="text-center">Merk</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-center">Seri</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Qty RJ</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">BL .</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                  <tr class="info">
                    <td colspan="14"><i class="fa fa-info-circle fa-fw"></i> Tips : klick pada nama produk untuk membuka data produk.</td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
        <!-- end tab -->
      </div>
    </div>
    <div class="box-footer">
     <p>Akses Terakhir : <?php echo $user ?></p>
   </div>
 </div>
</form>


<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type="text/javascript">
  $("#tdetail input.date").datepicker({
   format: 'dd/mm/yyyy',
   autoclose: true,
   forceParse: true,
   Default: true,
   pickDate: true,
   todayHighlight: true,
 });
  var site = "<?php echo site_url();?>";
  var locale = "en-US";
  var local = "en-US";
  var ket = "i";
  var seq = 0;

  $(document).ready(function() {
    uppercase();
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){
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

  <?php if ($button=="Update") { ?>
   tampil_pd();
 <?php } ?>

 $('#SaNm').autocomplete({
  serviceUrl: site+'sales/cari',
  autoSelectFirst:true,
  onSelect: function (data){
    $('#SaANo').val(''+data.id);
    $('#SaNm').val(''+data.nama);
  }
});

 $('#csnm').autocomplete({
  serviceUrl: site+'so/cari_customer',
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
});

 function tampil_pd() {
  RJANo = $('#RJANo').val();
  $.ajax({
    url: site+"rj_tanparef/get_produk",
    type: "post",
    data: {'RJANo':RJANo}
  })
  .done(function(data){
    $("#tbl_produk tbody").html(data);
    hitung_total();
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}
function cari_produk(){
  if ($("#detail #id_sup").val()=="") {
    showMsg('Peringatan','Supplier Belum Dipilih');
  }else{
    $('#modal_cari_produk').modal('show');
    $('#modal_cari_produk #kode').val($("#detail #id_sup").val());
    $('#modal_cari_produk #kode').attr("readonly",false);
    $("#modal_cari_produk #kirim option[value='Y']").remove();
    $("#modal_cari_produk #kirim option[value='']").remove();
    getData_produk(0);
  }
}
function pilih_produk(tr) {
  td = $(tr).find('td');
  $('#produk').val($(td[3]).text());  
  $('#namaproduk').val($(td[4]).text());  
  $('#satuan').val($(td[9]).text());  
  $('#merk').val($(td[7]).text());  
  $('#harga').val($(tr).find("td>.hjk").val().replace(/[^0-9-.]/g,''));
  $('#hpp').val($(tr).find("td>.hpp").val().replace(/[^0-9-.]/g,''));
  $('#inseq').val(get_maxseq() + 1);
  $("#tdetail #tab2 #qty").focus();
  $('#PdFml').val($(td[2]).text());  
  new_detail();
  hitung();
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

function hitung(){
  hrg   = parseFloat($("#harga").val().replace(/[^0-9-.]/g,''));
  qty   = parseFloat($("#qty").val());
  hrg   = isNaN(hrg)?0:hrg;
  qty   = isNaN(qty)?0:qty;
  nett = qty*hrg;
  $('#nett').val(nett);
}

function hitung_total() {
  tr = $("#tbl_produk tr");
  total = 0;
  for(i=0; i<tr.length; i++){
    hrg = $($(tr[i]).find('td')[9]);
    hrg = parseFloat($(hrg).text().replace(/[^0-9-.]/g,''));
    total += isNaN(hrg)?0:hrg;
  }
  $("#total").val(parseFloat(total).toLocaleString(locale, {minimumFractionDigits: 2}));
}
function new_detail() {
  ket = "i";
  $("#btn_dnew").attr("disabled", true);
  $("#btn_dedit").attr("disabled", true);
  $("#btn_ddelete").attr("disabled", true);
  $("#btn_dsave").attr("disabled", false);
  $("#btn_dclose").attr("disabled", false);
}

function edit_detail(a,s){
  ket = "u";
  seq = s;
  tr = $(a).closest('tr');
  $('tbody>tr').removeClass("info");
  $(tr).addClass("info");
  pdano = $($(tr).find("td")[2]).text();
  pdnm  = $($(tr).find("td")[3]).text();
  pdmr  = $($(tr).find("td")[4]).text();
  pdst  = $($(tr).find("td")[5]).text();
  pdsr  = $($(tr).find("td")[6]).text();
  harga = $($(tr).find("td>.nett")).text();
  hpp   = $($(tr).find("td>.inhpp")).val();
  qty   = $($(tr).find("td")[8]).text();
  total = $($(tr).find("td")[9]).text();
  inseq = $($(tr).find("td>.inseq")).val();

  $("#produk").val(pdano);
  $("#namaproduk").val(pdnm);
  $("#merk").val(pdmr);
  $("#satuan").val(pdst);
  $("#seri").val(pdsr);
  $("#qty").val(qty);
  $('#harga').val(harga);
  $('#nett').val(total);
  $('#hpp').val(hpp);
  $('#inseq').val(inseq);
  hitung();
  $("#btn_dsave").attr("disabled", false);
  $("#btn_dclose").attr("disabled", false);
}
function hapus_produk(a){
  PdANo = $('#produk').val();
  swal({
    title: "Konfirmasi Hapus Produk",
    text: "Yakin hapus Produk "+PdANo+" ini?",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  })
  .then((willDelete) => {
    if (willDelete) {
      $(a).closest('tr').remove();
      reset_pd();
      urut_seq();
      ket ="i";
      swal("Produk "+PdANo+" berhasil dihapus.", {
        icon: "success",
      });
    } 
    reset_pd();
  });
}

function simpan_detail(){
  if ($('#namaproduk').val()=="") {
    showMsg("Peringatan","Produk Belum Dipilih");
  } else if($('#qty').val()<=0){
    showMsg('Peringatan','QTY Produk belum diisi');
  } else if($('#harga').val()<=0){
    showMsg('Peringatan','Harga Produk belum diisi');
  }else{
    tambah_produk_cek();
  }
}

function tambah_produk_cek() {
  seq++;
  PdANo = $('#produk').val();
  pdnama = $('#namaproduk').val();
  merk  = $('#merk').val();
  PdSeri = $('#pdseri').val();
  nett = $('#harga').val();
  hpp = $('#hpp').val();
  qty = $('#qty').val();
  satuan = $("#satuan").val();
  total = $("#nett").val();
  inseq = $("#inseq").val();
  PdFml = $("#PdFml").val();

  if (PdFml=="Y") {
    ket = "i";
    $.ajax({
      url: site+"rj_tanparef/get_formula",
      type: "post",
      data: {'id':PdANo,'harga':nett,'seq':seq, 'inseq':inseq, 'qty':qty}
    })
    .done(function (data){
      $("#tbl_produk tbody").append(data);
      hitung_total();
      reset_pd();
      urut_seq();
      seq = $("#tbl_produk tbody>tr").length;
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
        // simpan produk biasa
      } else {
        tdo = '<tr onclick="edit_detail($(this),'+seq+')">';
        td =  '<td class="text-center">'+seq+'</td>'+
        '<td class="text-center">'+
        '<a href="javascript:void(0);" title="Hapus Produk" '+
        'onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+
        '<td class="text-center">'+PdANo+'</td>'+
        '<td>'+pdnama+'</td>'+
        '<td>'+merk+'</td>'+
        '<td class="text-center">'+satuan+'</td>'+
        '<td>'+PdSeri+'</td>'+
        '<td class="text-right">'+
        '<span class="nett">'+nett+'</span>'+
        '<span class="seq" style="display:none">'+seq+'</span>'+
        '<input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+PdANo+'">'+
        '<input type="hidden" class="inpdseri" name="pdseri['+seq+']" value="'+PdSeri+'">'+
        '<input type="hidden" class="innett" name="nett['+seq+']" value="'+nett+'">'+
        '<input type="hidden" class="inhpp" name="inhpp['+seq+']" value="'+hpp+'">'+
        '<input type="hidden" class="inqty" name="inqty['+seq+']" value="'+qty+'">'+
        '<input type="hidden" class="inqtylama" name="qtylama['+seq+']" value="0">'+
        '<input type="hidden" class="inseq" name="inseq['+seq+']" value="'+inseq+'">'+
        '</td>'+
        '<td class="text-right">'+qty+'</span></td>'+
        '<td class="text-right">'+total+'</span></td>'+
        '<td class="text-right">N</td>';
        tdc = '</tr>';
        if (ket=="i") {
          $("#tbl_produk tbody").append(tdo+td+tdc);
        } else if (ket=="u") {
          tr = $("#tbl_produk tbody tr.info");
          $(tr).html(td);
          ket ="i";
        }
        hitung_total();
        reset_pd();
        urut_seq();
      }
    }

    function urut_seq() {
      tr = $("#tbl_produk tbody tr");
      for (var i = 0; i < tr.length; i++) {
        nmr = i+1;
        td = $(tr[i]).find("td");
        $(tr[i]).attr("onclick","edit_detail($(this),"+nmr+")");
        $(td[0]).html(nmr);
        $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
        $(tr[i]).find("input.inpdseri").attr("name","pdseri["+nmr+"]");
        $(tr[i]).find("input.innett").attr("name","nett["+nmr+"]");
        $(tr[i]).find("input.inqty").attr("name","inqty["+nmr+"]");
        $(tr[i]).find("input.inqtylama").attr("name","qtylama["+nmr+"]");
        $(tr[i]).find("input.inhpp").attr("name","inhpp["+nmr+"]");
        $(tr[i]).find("input.inseq").attr("name","inseq["+nmr+"]");
      }
    }

    function batal_detail(){
      reset_pd();
      $("#btn_dnew").attr("disabled", false);
      $("#btn_dedit").attr("disabled", false);
      $("#btn_ddelete").attr("disabled", false);
      $("#btn_dsave").attr("disabled", true);
      $("#btn_dclose").attr("disabled", true);
      $("#produk").prop("readonly", true);
      $("#DBoQty").prop("readonly", true);
      $("#pdseri").prop("readonly", true);
      $("#namaproduk").prop("readonly", true);
      $("#merk").prop("readonly", true);
      $("#satuan").prop("readonly", true);
    }

    function reset_pd() {
      $('#produk').val('');
      $('#qty').val('0');
      $('#seri').val('');
      $('#inseri').val('');
      $('#namaproduk').val('');
      $('#merk').val('');
      $('#satuan').val('');
      $('#nett').val('0');
      $('#harga').val('0');
    }

  </script>