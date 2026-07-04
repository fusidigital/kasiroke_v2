<form action="<?php echo $action; ?>" method="post">
  <div class="box box-primary">
    <div class="box-header with-border">

      <div class="box-body form-horizontal">
        <div class="form-group col-sm-6">
          <label class="col-md-3 control-label text-left">Penyesuaian#</label>
          <div class="col-md-9">
            <input readonly type="text" class="form-control input-sm" name="PyANo" id="PyANo" value="<?php echo $PyANo ?>" />
          </div>
        </div>
        <div class="form-group col-sm-3">
          <label class="col-md-6 control-label text-left">Tanggal</label>
          <div class="col-md-6">
            <input type="text" class="form-control input-sm date date2" required name="PyTgl" id="PyTgl" placeholder="Tanggal" value="<?php echo $PyTgl==""?date('d/m/Y'):$PyTgl ?>" />
          </div>
        </div>
        <?php if (cek_akses('hpp')): ?>
          <div class="form-group col-sm-3">
            <label class="col-md-3 control-label text-left">TOTAL</label>
            <div class="col-md-9">
              <input style="border: 0;" type="text" readonly class="form-control input-sm currency bg-blue" required name="PyTotal" id="PyTotal" value="0" />
            </div>
          </div>
        <?php endif; ?>
        <!-- tabs -->
        <div class="form-group col-sm-6">
          <label class="col-md-3 control-label text-left">Gudang</label>
          <div class="col-sm-9">
            <div class="input-group">
              <div class="input-group-btn" style="min-width:200px">
                <input type="text" <?php echo $button=="Update"?"readonly":""; ?> class="form-control input-sm " required name="GdKd" value="<?php echo $GdKd!=NULL?$GdKd:'' ?>" placeholder="ID/Nama Gudang" id="GdKd">
                <input type="hidden" name="GdANo" id="GdANo" value="<?php echo $GdANo!=NULL?$GdANo:'' ?>">
              </div>
              <input type="text" class="form-control input-sm" name="gudang" value="<?php echo $GdANo!=NULL?$GdNm:'' ?>" id="gudang" readonly>
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Gudang"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>


        <div class="form-group col-sm-6">
          <label class="col-md-3 control-label text-left">Keterangan</label>
          <div class="col-md-9">
            <textarea class="form-control input-sm" name="PyKet" rows="3"><?php echo $PyKet ?></textarea>
          </div>
        </div>

        <div class="form-group">
          <label>Barcode Dari Mesin PDT *</label>
          <input style="background: #b39f9f;" type="text" class="form-control input-sm" name="barcode" id="barcode" onKeydown="Javascript: if (event.keyCode==13) cari_barcode();"/>
        </div>
        <div class="panel-action" style="width: 50px;
        display: block;
        height: 80px;
        background: #eee;
        padding: 2px;
        float: left;">
        <button type="button" class="btn btn-block btn-sm btn-default" onclick="reset_pd()" title="Reset"><i class="fa fa-file"></i></button>
        <button type="button" id="btn_tambah_pd" class="btn btn-block btn-sm btn-success" onclick="tambah_produk()" title="Tambah Produk"><i class="fa fa-check"></i></button>
      </div> 

      <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>Produk : </strong></span>
            <input style="width: 30%" type="search" class="form-control input-sm" name="produk" id="produk" autocomplete="off">
            <input style="width: 30%" type="search" readonly="" class="form-control input-sm" name="namaproduk" id="namaproduk">
            <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="merk" id="merk">
            <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="satuan" id="satuan">
            <input type="hidden" name="hpp" id="hpp">
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo base_url('produk') ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="input-group">
            <span class="input-group-addon"><strong>Seri : </strong></span>
            <input type="text" class="form-control input-sm" name="PdSeri" id="PdSeri" style="text-transform: uppercase;" />
          </div>
        </div>
        <div class="form-group col-md-3">
          <div class="input-group">
            <span class="input-group-addon"><strong>Qty Penyesuaian : </strong></span>
            <input type="text" class="form-control input-sm" name="qty" id="qty" placeholder="Qty" />
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered " id="tbl_produk">
          <thead>
            <tr>
              <th>No</th>
              <th>Hapus</th>
              <th>Kode Produk</th>
              <th>Nama Produk</th>
              <th>Merk</th>
              <th>Satuan</th>
              <th>Seri</th>
              <th class="text-center">QTY Penyesuaian</th>
              <?php if (cek_akses('hpp')): ?>
                <th class="text-right">HPP</th>
                <th class="text-right">Total</th>
              <?php endif ?>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>

      <div class="box-footer">
       <p>Akses Terakhir : <?php echo $user ?></p>
     </div>
   </div>
 </form>

 <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

 <script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  var formHasChanged = false;
  var submitted = false;
  var seq = 0;
  var ket = "i";
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function () {
    uppercase();
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){
          e.preventDefault();
          return false;
        }
      }
    });
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
    window.onbeforeunload = function (e) {
      if (formHasChanged && !submitted) {
        var message = "Data Akan Dihapus, Apakah Anda Yakin Refresh Browser?", e = e || window.event;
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

  tampil_pd();
  $('#produk').autocomplete({
    serviceUrl: site+'penyesuaian_stok/cari',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#produk').val(''+data.id);
      $('#namaproduk').val(''+data.nama);
      $('#merk').val(''+data.merk);
      $('#satuan').val(''+data.satuan);
      $('#hpp').val(''+data.hpp);
      $("#qty").focus();
      ket ="i";
    }
  });
    //auto complete gudang
    $('#GdKd').autocomplete({
      serviceUrl: site+'perubahanseri/carigd',
      autoSelectFirst:true,
      width: 'auto',
      onSelect: function (data){
        $('#GdANo').val(''+data.id);
        $('#GdKd').val(''+data.kode);
        $('#gudang').val(''+data.nama);
      }
    });

    var seq = 0;
    function cari_barcode() {
      br = $('#barcode').val();
      br = br.split(",");
      PdANo = br[0];
      qty = br[1];
      seri = br[2];
      $('#barcode').val("");
      GdANo = $("#GdANo").val();
      if (GdANo.trim()=="") {
        showMsg("Peringatan","Harap pilih gudang terlebih dahulu");
      } else {
        $.ajax({
          url: site+"penyesuaian_stok/cari_barcode",
          type: "post",
          data: {'PdANo':PdANo,'seq':seq, 'qty' : qty, 'seri':seri, 'GdANo':GdANo}
        })
        .done(function (data){
         $("#tbl_produk tbody").append(data);
       })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        });
      }
    }

    function hapus_produk(a){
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
          ket ="i";
          swal("Produk "+pdno+" - "+pdnm+" berhasil dihapus.", {
            icon: "success",
          });
        } 
        reset_pd();
        urut_seq();
        hitung_total();
      });
    }

    function tampil_pd() {
      PyANo = $('#PyANo').val();
      $.ajax({
        url: site+"penyesuaian_stok/get_produk",
        type: "post",
        data: {'PyANo':PyANo}
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
        $(".edt").hide();
        $(".sp").show();
        seq = get_maxseq();
        hitung_total();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      });
    }

    function get_maxseq() {
      tr = $("#tbl_produk tbody tr");
      max = 0;
      for (var i = 0; i < tr.length; i++) {
        seq = parseFloat($(tr[i]).find(".inDPySeq").val());
        if (seq>max) {
          max = seq;
        }
      }
      return max;
    }

    function edit_pdpo(a,s){
      seq = s;
      ket="u";
      tr = $(a).closest('tr');
      $('tbody>tr').removeClass("info");
      $(tr).addClass("info");
      $("#produk").attr("disabled",true);
      pdano = $($(tr).find("td")[2]).text();
      pdnm  = $($(tr).find("td")[3]).text();
      pdmr  = $($(tr).find("td")[4]).text();
      pdst  = $($(tr).find("td")[5]).text();
      pdsr  = $($(tr).find("td")[6]).text();
      qty  = $($(tr).find("td")[7]).text();
      $("#produk").val(pdano);
      $("#namaproduk").val(pdnm);
      $("#merk").val(pdmr);
      $("#satuan").val(pdst);
      $("#qty").val(qty);
      $("#PdSeri").val(pdsr);
    }

    function reset_pd() {
      ket ="i";
      $('#produk').val('');
      $('#qty').val('');
      $('#PdSeri').val('');
      $('#namaproduk').val('');
      $('#merk').val('');
      $('#satuan').val('');
      urut_seq();
      $('#produk').removeAttr('disabled');
    }

    function tambah_produk() {
      $('.has-error').removeClass("has-error");
      PdANo = $('#produk').val();
      pdnama = $('#namaproduk').val();
      qty = $('#qty').val();
      seri = $('#PdSeri').val();
      MrNm = $("#merk").val();
      pdsat = $("#satuan").val();
      hpp = $("#hpp").val();

      qty = isNaN(parseFloat(qty))?0:parseFloat(qty);
      if (pdnama.trim()=="" || PdANo.trim()=="") {
        act = function() {
          $('#produk').closest(".form-group").addClass("has-error");
          $('#produk').focus();
        }
        showMsg('Peringatan','Produk belum diisi',act);
      } else if(qty==0){
        act = function() {
          $('#qty').addClass("has-error");
          $('#qty').focus();
        }
        showMsg('Peringatan','QTY Produk belum diisi',act);
      } else{
      // valid data dan simpan
      seq++;
      tdo = '<tr onclick="edit_pdpo($(this),'+seq+')">';
      td ='<td class="text-center">'+seq+'</td>'+
      '<td class="text-center">'+
      '<a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-times"></i></a>'+
      '<input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+PdANo+'">'+
      '<input type="hidden" class="inDPySeq" name="DPySeq['+seq+']" value="'+seq+'">'+
      '<input type="hidden" class="inPdSeri" name="PdSeri['+seq+']" value="'+seri+'">'+
      '<input type="hidden" class="inDPyQty" name="DPyQty['+seq+']"  value="'+qty+'">'+
      '<input type="hidden" class="inqty_lama" name="qty_lama['+seq+']"  value="0">'+
      '</td>'+
      '<td>'+PdANo+'</td>'+
      '<td>'+pdnama+'</td>'+
      '<td>'+MrNm+'</td>'+
      '<td>'+pdsat+'</td>'+
      '<td>'+seri+'</td>'+
      '<td class="text-center">'+qty+'</td>';
      <?php if (cek_akses('hpp')): ?>
        td +=
        '<td class="text-center">'+rp(hpp)+'</td>'+
        '<td class="text-center">'+rp(qty*hpp)+'</td>';
      <?php endif ?>
      tdc = '</tr>';
      if (ket=="i") {
        $("#tbl_produk tbody").append(tdo+td+tdc);
        reset_pd();
      } else if (ket=="u") {
        tr = $("#tbl_produk tbody tr.info");
        $(tr).html(td);
        ket ="i";
        $("#produk").removeAttr("disabled");
      }
      reset_pd();
      urut_seq();
      hitung_total();
    }

    urut_seq();
  }

  function hitung_total() {
    tr = $("#tbl_produk tbody tr");
    total = 0;
    for(var i=0; i<tr.length; i++){
      td = $(tr[i]).find('td');
      qty = parseFloat($(td[7]).text().replace(/[^0-9-.]/g,''));
      hpp = parseFloat($(td[8]).text().replace(/[^0-9-.]/g,''));
      total += isNaN(hpp)?0:qty*hpp;
    }
    $("#PyTotal").val(rp(total));
  }

  function urut_seq() {
    tr = $("#tbl_produk tbody tr");
    for (var i = 0; i < tr.length; i++) {
      nmr = i+1;
      td = $(tr[i]).find("td");
      $(tr[i]).attr("onclick","edit_pdpo($(this),"+nmr+")");
      $(td[0]).html(nmr);
      $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
      $(tr[i]).find("input.inPdSeri").attr("name","PdSeri["+nmr+"]");
      $(tr[i]).find("input.inDPySeq").attr("name","DPySeq["+nmr+"]");
      $(tr[i]).find("input.inDPyQty").attr("name","DPyQty["+nmr+"]");
      $(tr[i]).find("input.inqty_lama").attr("name","qty_lama["+nmr+"]");
    }
  }
</script>