  <form method="POST" action="<?php echo site_url('rb/create_action') ?>">
    <input type="hidden" name="btn" id="btn" value="<?php echo $button ?>">
    <div class="box box-primary">
      <div class="box-body">
        <div class="row">
          <section class="col-sm-6">
            <div class="form-group">
              <div class="col-sm-4">
                <label >Nomer Transaksi#</label>
                <input type="text" class="form-control input-sm" readonly name="RBANo" id="RBANo" placeholder="Auto" value="<?php echo $RBANo ?>" />
              </div>
              <div class="col-sm-8">
                <label >Kontra Bon</label>
                <div class="input-group">
                  <input type="text" class="form-control input-sm" readonly name="kontra_bon" id="kontra_bon" placeholder="" value="<?php echo $kontra_bon ?>" />
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("kb") ?>?q='+$('#kontra_bon').val(),'_blank');" class="btn btn-sm btn-default" title="Link Kontra Bon"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label>Referensi PO</label>
              <input type="text" class="form-control input-sm" required name="poano" id="poano" placeholder="Ketik nomer PO" value="" />
            </div>

            <div class="form-group">
              <div class="col-sm-4">
                <label for="varchar">ID Supplier</label>
                <input type="text" class="form-control input-sm" required name="id_sup" id="id_sup" placeholder="Ketik..." value="<?php echo $SpANo ?>" />
              </div>
              <div class="col-sm-8">
                <label for="varchar">Supplier</label>
                <div class="input-group">
                  <input type="text" class="form-control input-sm" readonly name="nama_sup" id="nama_sup" value="<?php echo $SpNm ?>" />
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#id_sup').val(),'_blank');" class="btn btn-sm btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
                  </div>
                </div>
                <input type="hidden" name="konsy" id="konsy" value="<?php echo $RBKonsy ?>">
              </div>
            </div>
            <div class="form-group">
              <div class="col-sm-4">
                <label for="varchar">ID Sales</label>
                <input type="text" class="form-control input-sm" name="id_sales" id="id_sales" placeholder="Ketik..." value="<?php echo $SaANo ?>" />
              </div>
              <div class="col-sm-8">
                <label for="varchar">Sales</label>
                <div class="input-group">
                  <input type="text" class="form-control input-sm" readonly name="nama_sales" id="nama_sales" value="<?php echo $SaNm ?>" />
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#id_sales').val(),'_blank');" class="btn btn-sm btn-default" title="Link Sales"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="col-md-offset-2 col-sm-6 col-md-4">
            <div class="form-group">
              <label for="char">Tanggal</label>
              <input type="text" class="form-control input-sm date" required name="tgl" id="tgl" value="<?php echo $RBTgl ?>" autocomplete="off" />
            </div>
            <div class="form-group">
              <label for="char">Total</label>
              <div class="input-group">
                <span class="input-group-addon">Rp</span>
                <input type="text" id="total_rb" name="total_rb" readonly class="form-control input-sm text-right input-lg">
              </div>
            </div>
          </section>
        </div>

        <div class="nav-tabs-custom" id="po_tab">
          <ul class="nav nav-tabs">
            <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
            <li class=""><a onclick="tampil_pd()" href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
            <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
          </ul>
          <div class="tab-content">
            <!-- /.tab-pane -->
            <div class="tab-pane active" id="tab1">
              <legend>Keterangan RB</legend>
              <div class="form-group">
               <label class="control-label">Keterangan</label>
               <textarea class="form-control input-sm" name="rbket" required id="rbket" rows="3"><?php echo $RBKet ?></textarea>
             </div>
             <div class="form-group">
              <label class="control-label">Tag</label>
              <select class="form-control input-sm" name="tag" id="tag" disabled>
                <option></option>
              </select>
            </div>
          </div>
          <!-- /.tab-pane -->
          <div class="tab-pane" id="tab2">
           <div class="panel-action" style="width: 50px;
           display: block;
           height: 120px;
           background: #eee;
           padding: 2px;
           float: left;">
           <button type="button" onclick="reset_pd()" class="btn btn-default btn-block btn-sm" title="Tambah Detail"><i class="fa fa-plus-circle "></i></button>
           <button type="button" onclick="tambah_produk()" class="btn btn-success btn-block btn-sm" title="OK"><i class="fa fa-check "></i></button>
         </div>
         <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
           <div class="col-sm-12 bg-gray" style="padding: 10px;margin-bottom: 5px; display: none;">
            <span class="text-danger" id="msg_pd"></span>
          </div>  
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><strong>Produk : </strong></span>
              <div class="input-group-btn">
                <button type="button" onclick="cari_produk()" class="btn btn-danger btn-sm" title="Cari Produk"><i class="fa fa-search"></i></button>
              </div>
              <input style="width: 15%" type="search" readonly class="form-control input-sm" name="produk" id="produk"/>
              <input style="width: 45%" type="search" readonly class="form-control input-sm" name="namaproduk" id="namaproduk" />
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
              <input placeholder="Qty" onchange="hitung()" onkeyup="hitung()" type="text" class="form-control input-sm enter" name="qty" id="qty"/>

              <span class="input-group-addon"><strong>Seri : </strong></span>
              <input type="text" class="form-control input-sm" name="seri" id="seri" style="width: 130px">

              <span class="input-group-addon"><strong>Harga Rp : </strong></span>
              <input type="text" name="hjk" onchange="hitung()" onkeyup="hitung()" id="hjk" style="width: 130px" class="form-control input-sm currency text-right" value="0">
              <input type="hidden" name="hjkmin" id="hjkmin" value="0">
              <input type="hidden" name="hjknet" id="hjknet" value="0">
              <input type="hidden" name="hpp" id="hpp" value="0">
              <input type="hidden" name="pdfml" id="pdfml" value="N">
              <input type="hidden" name="DRBQtyBK" id="DRBQtyBK" value="0">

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
              <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>
              <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="
              -1">

              <span class="input-group-addon"><strong>Pricelist Rp : </strong></span>
              <input type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">

              <span class="input-group-addon"><strong>Nett Rp : </strong></span>
              <input type="text" name="nett" id="nett" readonly onchange="hitung_dis()" onkeyup="hitung_dis()" class="form-control input-sm currency bold text-right" value="0" tabindex="
              -1">

            </div>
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
                    <th nowrap class="text-center">BK</th>
                    <th nowrap class="text-center">Total</th>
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
                    <td >0</td>
                    <td >0</td>
                    <td >0</td>
                    <td >0</td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- tab 3 -->
      <div class="tab-pane" id="tab3">
        <legend>Shotcut</legend>
        <div class="form-group">
          <button type="button" class="btn btn-sm btn-danger" onclick="javascript:window.open('<?php echo site_url("bkrefrb?q=") ?>'+encodeURIComponent($('#RBANo').val()),'_blank');">Link BK</button>
          <button type="button" class="btn btn-sm btn-danger" onclick="javascript:window.open('<?php echo site_url("bkrefrb/create") ?>/'+$('#RBANo').val().replace('/','_'),'_blank');">Buat Baru : BK / Barang Keluar</button>
        </div>
      </div>
      <!-- end tab -->
    </div> <!-- konten -->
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
        <p>Yakin hapus produk <strong><span id="hps_pd"></span></strong> dalam RB ini?</p>
        <p class="text-right">
          <button type="button" class="btn btn-sm btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btnhapus" value="" onclick="hapus_pd_y($(this).val())" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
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

  function input_currency() {
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else
          return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});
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
  input_currency();

  $('#id_sales').autocomplete({
    serviceUrl: site+'sales/cari',
    autoSelectFirst:true,
    width:'250px',
    onSelect: function (data){
      $('#id_sales').val(''+data.id);
      $('#nama_sales').val(''+data.nama);
    }
  });
  
  $('#id_sup').autocomplete({
    serviceUrl: site+'suplier/cari/non-konsinyasi',
    autoSelectFirst:true,
    width: '300px',
    onSelect: function (data){
      $('#id_sup').val(''+data.id);
      sup = data.id;
      $('#nama_sup').val(''+data.nama);
      $('#konsy').val(''+data.konsy);
      
    }
  });
  $('#poano').autocomplete({
    serviceUrl: site+'rb/cari_po',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#poano').val(''+data.id);
      $('#id_sup').val(''+data.SpANo);
      get_detail();
    }
  });

  function get_detail() {
    poano = $('#poano').val();
    $.ajax({
      url: site+"rb/get_detail",
      type: "post",
      data: {'poano':poano}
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

  var seq = 0;
  var ket = "i";

  function tampil_pd() {
    RBANo = $('#RBANo').val();
    $.ajax({
      url: site+"rb/get_produk",
      type: "post",
      data: {'RBANo':RBANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      hitung_total_rb();
      input_currency();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }

  function hitung_total_rb(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[15]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#total_rb").val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function tambah_produk() {
    $('.has-error').removeClass("has-error");
    PdANo = $('#produk').val();
    pdnama = $('#namaproduk').val();
    DRBQty = $('#qty').val();
    akses = "<?php echo $button ?>";
    DRBQty = isNaN(parseFloat(DRBQty))?0:parseFloat(DRBQty);
    if (pdnama.trim()=="" || PdANo.trim()=="") {
      act = function() {
        $('#produk').closest(".form-group").addClass("has-error");
        $('#produk').focus();
      }
      showMsg('Peringatan','Produk belum diisi',act);
    } else if(DRBQty<=0){
      act = function() {
        $('#qty').addClass("has-error");
        $('#qty').focus();
      }
      showMsg('Peringatan','QTY Produk belum diisi',act);
    } else{

      seq++;
      PdFml = $("#pdfml").val();
      merk  = $('#merk').val();
      PdSeri = $('#seri').val();
      dis1 = $('#dis1').val();
      dis2 = $('#dis2').val();
      dis3 = $('#dis3').val();
      disrp = $('#disrp').val();
      nett = $('#nett').val();
      hjknet = $('#hjknet').val();
      hjkmin = $('#hjkmin').val();
      hpl = $('#pricelist').val();
      DRBQtyBK = $('#DRBQtyBK').val();
      qtyrj = $('#qtyrj').val();
      promo = $('#ptab2 #promo').val();
      hpp = $('#hpp').val();
      satuan = $("#satuan").val();
      total = $("#total").val();

      tdo = '<tr onclick="edit_pd($(this),'+seq+')">';
      td =  '<td class="text-center">'+seq+'</td>'+
      '<td class="text-center">'+
      '<a href="javascript:void(0);" title="Hapus Produk RB" '+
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
      '<span class="hjk" style="display:none">'+hjknet+'</span>'+
      '<span class="hjkmin" style="display:none">'+hjkmin+'</span>'+
      '<span class="pl" style="display:none">'+hpl+'</span>'+
      '<span class="seq" style="display:none">'+seq+'</span>'+
      '<input type="hidden" class="inDRBSeq" name="DRBSeq['+seq+']" value="'+seq+'">'+
      '<input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+PdANo+'">'+
      '<input type="hidden" class="inPdSeri" name="PdSeri['+seq+']" value="'+PdSeri+'">'+
      '<input type="hidden" class="indis1" name="dis1['+seq+']" value="'+dis1+'">'+
      '<input type="hidden" class="indis2" name="dis2['+seq+']" value="'+dis2+'">'+
      '<input type="hidden" class="indis3" name="dis3['+seq+']" value="'+dis3+'">'+
      '<input type="hidden" class="indisrp" name="disrp['+seq+']" value="'+disrp+'">'+
      '<input type="hidden" class="innett" name="nett['+seq+']" value="'+nett+'">'+
      '<input type="hidden" class="inDRBQty" name="DRBQty['+seq+']" value="'+DRBQty+'">'+
      '<input type="hidden" class="inhpp" name="hpp['+seq+']" value="'+hpp+'">'+
      '<input type="hidden" class="inhjk" name="hjk['+seq+']" value="'+hjknet+'">'+
      '<input type="hidden" class="inDRBQtyBK" name="DRBQtyBK['+seq+']" value="'+DRBQtyBK+'">'+
      '</td>'+
      '<td class="text-right">'+DRBQty+'</span></td>'+
      '<td class="text-right">'+DRBQtyBK+'</span></td>'+
      '<td class="text-right text-bold">'+total+'</td>';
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
      hitung_total_rb();
      urut_seq();
    }
  }

  function urut_seq() {
    tr = $("#tbl_produk tbody tr");
    for (var i = 0; i < tr.length; i++) {
      nmr = i+1;
      td = $(tr[i]).find("td");
      $(tr[i]).attr("onclick","edit_pd($(this),"+nmr+")");
      $(td[0]).html(nmr);
      $(tr[i]).find("input.inDRBSeq").attr("name","DRBSeq["+nmr+"]");
      $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
      $(tr[i]).find("input.inPdSeri").attr("name","PdSeri["+nmr+"]");
      $(tr[i]).find("input.indis1").attr("name","dis1["+nmr+"]");
      $(tr[i]).find("input.indis2").attr("name","dis2["+nmr+"]");
      $(tr[i]).find("input.indis3").attr("name","dis3["+nmr+"]");
      $(tr[i]).find("input.indisrp").attr("name","disrp["+nmr+"]");
      $(tr[i]).find("input.innett").attr("name","nett["+nmr+"]");
      $(tr[i]).find("input.inDRBQty").attr("name","DRBQty["+nmr+"]");
      $(tr[i]).find("input.inhpp").attr("name","hpp["+nmr+"]");
      $(tr[i]).find("input.inhjk").attr("name","hjk["+nmr+"]");
      $(tr[i]).find("input.inDRBQtyBK").attr("name","DRBQtyBK["+nmr+"]");
    }
  }

  function edit_pd(a,s){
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
    hjk  = $($(tr).find("td>.hjk")).text();
    hbeli = $($(tr).find("td>.hbeli")).text();
    pl = $($(tr).find("td>.pl")).text();
    qty   = $($(tr).find("td")[13]).text();
    total = $($(tr).find("td")[15]).text();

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
    $("#dis1").val(dis1);
    $("#dis2").val(dis2);
    $("#dis3").val(dis3);
    $("#disrp").val(disrp);
    $('#total').val(total);
    $('#nett').val(nett);
    $('#hjk').val(hjk);
    $('#pricelist').val(parseFloat(pl).toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function hapus_produk(a){
    qtybk  = $($(a).closest('tr').find("td>.inDRBQtyBK")).val();
    if (qtybk!="0") {
      showMsg("Peringatan","Tidak dapat Hapus Produk, Sudah Ada Pengiriman");
    }else{
      pdno = $($(a).closest('tr').find("td")[3]).text();
      pdnm = $($(a).closest('tr').find("td")[4]).text();
      seqhps  = $($(a).closest('tr').find("td>.seq")).text();

      swal({
        title: "Konfirmasi Hapus Produk",
        text: "Yakin hapus Produk "+pdno+" - "+pdnm+" ini?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $(a).closest('tr').remove();
          reset_pd();
          urut_seq();
          swal("Produk "+pdno+" - "+pdnm+" berhasil dihapus.", {
            icon: "success",
          });
        } 
      });
    }
  }

  function pilih_produk(tr) {
    td = $(tr).find('td');
    $("#produk").val($(td[3]).text());  
    $("#namaproduk").val($(td[4]).text());  
    $("#merk").val($(td[7]).text());  
    $("#satuan").val($(td[9]).text());
    $("#pricelist").val($(tr).find('input.pl').val());
    $("#hjk").val($(tr).find('input.hpp').val());
    $("#hpp").val($(tr).find('input.hpp').val());
    $("#qty").val('1');
    hitung();
    $('#qty').addClass("has-error");
    $('#qty').focus();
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
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    dis1 = (hrg-nett)*100/hrg;
    $("#dis1").val(dis1.toLocaleString(locale, {minimumFractionDigits: 2}));
    $("#dis2").val("0");
    $("#dis3").val("0");
    $("#disrp").val("0");
  }

  function reset_pd() {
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
    $("#produk").removeAttr("readonly");
    $('#produk').autocomplete('enable');
  }

</script>