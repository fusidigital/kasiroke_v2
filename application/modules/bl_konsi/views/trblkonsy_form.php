<form method="POST" action="#">
  <div class="box box-primary">
    <div class="box-header">
    </div>
    <div class="box-body form-horizontal">
      <div class="form-group col-sm-3">
        <label class="col-sm-4 control-label text-left">No Transaksi</label>
        <div class="col-sm-8">
          <input type="text" class="form-control input-sm" name="BiANo" readonly="" id="BiANo"  value="<?php echo $BiANo ?>" />
        </div>
      </div>
      <div class="form-group col-sm-3">
        <label class="control-label col-sm-4 text-left">Tanggal</label>
        <div class="col-sm-8">
          <input type="text" class="form-control input-sm date" required name="bl_tgl" id="bl_tgl" placeholder="Tanggal" value="<?php echo $BiTgl ?>" />
        </div>
      </div>
      <div class="form-group col-sm-6">
        <label class="col-sm-3 control-label text-left">Kontra Bon</label>
        <div class="col-sm-9">
          <div class="input-group">
            <input type="text" class="form-control input-sm" readonly name="sts_kb" id="sts_kb" value="<?php echo $sts_kb ?>" />
            <div class="input-group-btn">
              <button type="button" class="btn btn-default btn-sm" onclick=""><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group col-sm-6">
        <label class="col-sm-2 control-label text-left">Supplier</label>
        <div class="col-sm-10">
          <div class="input-group" style="width:100%">
            <div class="input-group-btn">
              <button type="button" onclick="cari_sup()" class="btn btn-danger btn-sm"><i class="fa fa-search"></i></button>
            </div>
            <div class="input-group-btn" style="width:190px">
              <input type="text" name="spano" id="spano" class="form-control input-sm" value="" placeholder="Cari">
            </div>
            <input type="hidden" name="spanohide" id="spanohide"  value="<?php echo $spano;?>">
            <input readonly type="text" name="spnm" id="spnm" class="form-control input-sm" value="<?php echo $spano.' - '.$spnm;?>">
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#spanohide').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group col-sm-6">
        <label class="col-sm-3 control-label text-left">Keterangan</label>
        <div class="col-sm-9">
          <div class="input-group">
            <div class="input-group-btn" style="min-width:120px">
              <textarea class="form-control input-sm" name="BiKet" rows="2" id="BiKet"><?php echo $BiKet ?></textarea>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group col-sm-6">
        <label class="control-label col-sm-2 text-left">No. Invoice</label>
        <div class="col-sm-10">
          <input type="text" class="form-control input-sm" required name="invoice" id="invoice" placeholder="No Invoice" value="<?php echo $BiInvoice ?>" />
        </div>
      </div>
      <div class="form-group col-sm-6">
        <label class="control-label col-sm-3 text-left">Total</label>
        <div class="col-sm-9">
          <input type="text" class="form-control input-sm text-right bg-blue text-bold currency" readonly name="total" id="total" value="0" />
        </div>
      </div>

      <div class="nav-tabs-custom col-sm-12" id="po_tab">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
        </ul>
        <div class="tab-content">
          <!-- /.tab-pane -->
          <div class="tab-pane active" id="tab2">
            <legend>Detail Produk</legend>
            <div style="margin-top:15px;">
              <div class="col-md-5">
                <div class="form-group">
                  <div class="col-sm-7">
                    <select class="form-control input-sm text-right" id="order_by">
                      <option value="nomor">#Referensi</option>
                      <option value="PdANo">Nomor Produk</option>
                      <option value="PdNm">Nama Produk</option>
                    </select>
                  </div>
                  <div class="col-sm-5" style="padding-left: 20px;">
                    <label class="checkbox-inline"><input type="checkbox" id="sort" checked> Descending</label>
                  </div>
                </div>
              </div>
              <div class="col-md-7 text-red" style="padding-top: 7px">
                PERINGATAN: Perubahan Sorting Akan Mereset Input Penyesuaian
              </div>

              <div class="table-responsive">
                <table class="table table-bordered " id="tbl_produk">
                  <thead>
                    <tr>
                      <th class="text-center">No</th>
                      <th class="text-center">Ref</th>
                      <th class="text-center">#Referensi</th>
                      <th class="text-center">Nomor Produk</th>
                      <th class="text-center">Nama Produk</th>
                      <th class="text-center">Qty</th>
                      <th class="text-center">Harga</th>
                      <th class="text-center">Total</th>
                      <th class="text-center">Penyesuaian</th>
                      <th class="text-center">TOTAL</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <!-- end tab -->
        </div> <!-- konten -->
      </div>

    </div>
    <div class="box-footer">
    </div>
  </div>
</form>

<!-- modal sup -->
<div class="modal fade bs-example-modal-md" id="modalsup" tabindex="-1" role="dialog" aria-labelledby="konfirm Supplier">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Pencarian Penjualan Dan Retur .</h4>
        <div class="col-sm-12">
          <label>Supplier : </label>
          <input type="text" name="namasup" id="namasup" class="form-control input-sm" readonly>
          <input type="hidden" id="idsup" />
        </div>
        <div class="col-sm-12">
          <label>Merk : </label>
          <input type="text" name="MrNm" id="MrNm" class="form-control input-sm">
          <input type="hidden" type="MrANo" id="MrANo" />
        </div>
        <div class="col-sm-6">
          <label>Dari Tanggal : </label>
          <input type="text" class="form-control date input-sm" id="tgl1" value="<?php echo date('d/m/Y') ?>" />
        </div>
        <div class="col-sm-6">
          <label>Sampai Tanggal : </label>
          <input type="text" class="form-control date input-sm" id="tgl2" value="<?php echo date('d/m/Y') ?>" />
        </div>
        <div class="col-sm-6">
          <label><input type="radio" name="periode" id="periode" value="DO" checked> Berdasarkan Periode Penjualan</label><br>
          <label><input type="radio" name="periode" id="periode" value="BK" checked> Berdasarkan Periode BK</label><br>
        </div>
        <div class="col-sm-6">
          <label><input type="checkbox" checked="true" id="ret" value="ret"> Transaksi Retur Penjualan</label><br>
          <label><input type="checkbox" checked="true" id="tref" value="tref"> Retur Tanpa Referensi</label><br>
        </div>
      </div>
      <div class="modal-body">
        <p class="text-left">
          <a href="#" onclick="get_detail()" class="btn btn-danger"> Proses</a>
        </p>
      </div>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  var local = "en-US";
  $(function() {
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){
          e.preventDefault();
          return false;
        }
      }
    });
    $("input.date").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
    tampil_detail();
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
    <?php if ($button=="Update") { ?>
      tampil_detail();
    <?php } ?>
  });

  $('#spano').autocomplete({
    serviceUrl: site+'suplier/cari/konsinyasi',
    autoSelectFirst:true,
    width: '500px',
    onSelect: function (data){
      // $('#spano').val(''+data.id);
      $('#spano').val('');
      $('#spanohide').val(''+data.id);
      $('#spnm').val(data.id+' - '+data.nama);
    }
  })

  $('#MrNm').autocomplete({
    serviceUrl: site+'autocomplete/cari_merk',
    autoSelectFirst:true,
    width: '500px',
    onSelect: function (data){
      $('#MrANo').val(''+data.id);
      $('#MrNm').val(''+data.nama);
    }
  });

  function cari_sup(){
    spano = $('#spanohide').val();
    if (spano=="") {
      showMsg('Peringatan','Supplier belum dipilih');
    }else{
      if ($('#tbl_produk tbody>tr').length > 0) {
        swal({
          title: "Konfirmasi",
          text: "Perubahan Supplier Akan Mereset Transaksi Ini",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            $('#tbl_produk tbody tr').remove();
            cari_sup();
          } 
        });
      }else{
        $('#modalsup').modal('show');
        $('#modalsup #idsup').val(spano);
        $('#modalsup #namasup').val($('#spnm').val());
      }
    }
  }

  function get_detail() {
    spano   = $('#spanohide').val();
    MrANo   = $('#MrANo').val();
    tgl1    = $('#modalsup #tgl1').val();
    tgl2    = $('#modalsup #tgl2').val();
    ret     = $('#modalsup #ret').is(":checked")?"YA":"TIDAK";
    tref    = $('#modalsup #tref').is(":checked")?"YA":"TIDAK";
    order   = $('#order_by').val();
    sort    = $('#sort').is(":checked")?"desc":"asc";
    periode = $('#modalsup #periode:checked').val();

    $.ajax({
      url: site+"bl_konsi/get_detail",
      type: "post",
      data: {'periode':periode,'tgl1':tgl1,'tgl2':tgl2, 'idsup':spano, 'MrANo':MrANo, 
      'ret':ret, 'tref':tref, 'order':order, 'sort':sort},
      beforeSend: function(){
        $("#loading").show();
      },
      success: function(data) {
        $("#loading").hide();
        $('#modalsup').modal('hide');
        tampil_detail();
      },
      error: function(jqXHR, exception)
      {
        console.log(jqXHR.responseText);
        $("#loading").hide();
      }
    });
  }

 //  function sesuaikan(e,a) {
 //    keys = [37,38,39,40,8,16,17,18,35,36,109,110,9,189];
 //    peny = parseFloat($(a).val().replace(/[^0-9-.]/g,''));
 //    peny = isNaN(peny)?0:peny;
 //    tot_awal = parseFloat($($(a).closest("tr").find("td")[6]).text().replace(/[^0-9-.]/g,''));
 //    tot_awal = isNaN(tot_awal)?0:tot_awal;
 //    tot_final = (tot_awal+peny).toLocaleString(local, {minimumFractionDigits: 2});
 //    $($($(a).closest("tr").find("td")[8])).text(tot_final);
 //    $($(a).closest("tr").find("td>input.inptot")).val(tot_final);

 //    if (keys.includes(e.keyCode)==false) {
 //     $(a).val(peny.toLocaleString(local, {minimumFractionDigits: 0}));
 //   } 
 //   hitung_total();
 // }

//  function sesuaikan_all() {
//    inp = $("#tbl_produk input.form-control.input-sm");
//    for (var i = 0; i < inp.length; i++) {
//     inp[i];
//     peny = parseFloat($(inp[i]).val().replace(/[^0-9-.]/g,''));
//     peny = isNaN(peny)?0:peny;
//     tot_awal = parseFloat($($(inp[i]).closest("tr").find("td")[6]).text().replace(/[^0-9-.]/g,''));
//     tot_awal = isNaN(tot_awal)?0:tot_awal;
//     tot_final = (tot_awal+peny).toLocaleString(local, {minimumFractionDigits: 2});
//     $($($(inp[i]).closest("tr").find("td")[8])).text(tot_final);
//     $($(inp[i]).closest("tr").find("td>input.inptot")).val(tot_final);
//   }
// }

function hitung_total(){
  $.ajax({
    url: site+"bl_konsi/hitung_total",
    type: "post",
    data: {},
    beforeSend: function(){
      $("#total").val("0");
    },
    success: function(data) {
      $("#total").val(data);
      console.log(data);
    },
    error: function(jqXHR, exception)
    {
      console.log(jqXHR.responseText);
    }
  });
}

function tampil_detail() {
  idsup = $('#idsup').val();
  tgl1 = $('#tgl1').val();
  tgl2 = $('#tgl2').val();
  BiANo = $('#BiANo').val();

  $.ajax({
    url: site+"bl_konsi/tampil_detail",
    type: "post",
    data: {'BiANo':BiANo,'tgl1':tgl1,'tgl2':tgl2,'idsup' :idsup},
    beforeSend: function(){
      $("#loading").show();
    },
    success: function(data) {
      $("#tbl_produk tbody").html(data);
      $("#loading").hide();
      hitung_total();
    },
    error: function(jqXHR, exception)
    {
      console.log(jqXHR.responseText);
    }
  });
}

$('#input.peny').on('rightclick', function(event){
  alert('this was a rightclick');

});

$(document).on('click', "#btn_sesuaikan", function() {
  id = $(this).data("id");
  nominal = $('#peny'+id).val();
  $.ajax({
    url: site+"bl_konsi/sesuaikan_action",
    type: "post",
    data: {'id':id,'nominal':nominal},
    beforeSend: function(){
      $("#loading").show();
    },
    success: function(data) {
      $("#loading").hide();
      tampil_detail();
      hitung_total();
    },
    error: function(jqXHR, exception)
    {
      console.log(jqXHR.responseText);
    }
  });
});

</script>