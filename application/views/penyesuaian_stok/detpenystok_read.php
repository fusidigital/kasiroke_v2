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
          <input type="text" readonly class="form-control input-sm" required name="PyTgl" id="PyTgl" placeholder="Tanggal" value="<?php echo $PyTgl==""?date('d/m/Y'):$PyTgl ?>" />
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
            <div class="input-group-btn" style="min-width:80px">
              <input type="text" class="form-control input-sm " required name="GdKd" value="<?php echo $GdKd!=NULL?$GdKd:'' ?>" placeholder="ID/Nama Gudang" id="GdKd" readonly>
              <input type="hide" name="GdANo" id="GdANo" value="<?php echo $GdANo!=NULL?$GdANo:'' ?>">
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
          <textarea class="form-control input-sm" name="PyKet" rows="3" readonly><?php echo $PyKet ?></textarea>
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
          <button type="button" disabled class="btn btn-block btn-sm btn-default" onclick="reset_pd()" title="Reset"><i class="fa fa-file"></i></button>
          <button type="button" disabled id="btn_tambah_pd" class="btn btn-block btn-sm btn-success" onclick="tambah_produk()" title="Tambah Produk"><i class="fa fa-check"></i></button>
        </div> 

      <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>Produk : </strong></span>
            <input style="width: 30%" readonly type="search" class="form-control input-sm" name="produk" id="produk" autocomplete="off">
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
            <input type="text" readonly class="form-control input-sm" name="PdSeri" id="PdSeri" style="text-transform: uppercase;" />
          </div>
        </div>
        <div class="form-group col-md-3">
          <div class="input-group">
            <span class="input-group-addon"><strong>Qty Penyesuaian : </strong></span>
            <input type="text" readonly class="form-control input-sm" name="qty" id="qty" placeholder="Qty" />
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered " id="tbl_produk">
          <thead>
            <tr>
              <th>No</th>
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
      serviceUrl: site+'booking/cari',
      autoSelectFirst:true,
      width: 'auto',
      onSelect: function (data){
        $('#produk').val(''+data.id);
        $('#namaproduk').val(''+data.nama);
        $("#qty").focus();
      }
    });
    //auto complete gudang
    $('#GdANo').autocomplete({
      serviceUrl: site+'Perubahanseri/carigd',
      autoSelectFirst:true,
      width: 'auto',
      onSelect: function (data){
        $('#GdANo').val(''+data.id);
        $('#gudang').val(''+data.nama);
      }
    });

    var seq = 0;
    function tampil_pd() {
      PyANo = $('#PyANo').val();
      $.ajax({
        url: site+"penyesuaian_stok/get_produk/read",
        type: "post",
        data: {'PyANo':PyANo}
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
        $(".edt").hide();
        $(".sp").show();
        hitung_total();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      });
    }

    function edit_pdpo(a,s){
      $(".edt").hide();
      $(".sp").show();
      $(a).closest('tr').find(".edt").show();
      $(a).closest('tr').find(".sp").hide();
      seq = s;
      tr = $(a).closest('tr');
      $('tbody>tr').removeClass("info");
      $(tr).addClass("info");
      $("#btn_tambah_pd").html('<i class="fa fa-check"></i>');
      $("#btn_tambah_pd").attr("title",'Simpan Perubahan');
      pdano = $($(tr).find("td")[1]).text();
      pdnm  = $($(tr).find("td")[2]).text();
      pdmr  = $($(tr).find("td")[3]).text();
      pdst  = $($(tr).find("td")[4]).text();
      pdsr  = $($(tr).find("td")[5]).text();
      qty  = $($(tr).find("td")[6]).text();

      $("#produk").val(pdano);
      $("#namaproduk").val(pdnm);
      $("#merk").val(pdmr);
      $("#satuan").val(pdst);
      $("#qty").val(qty);
      $("#PdSeri").val(pdsr);
    }

  function hitung_total() {
    tr = $("#tbl_produk tbody tr");
    total = 0;
    for(var i=0; i<tr.length; i++){
      td = $(tr[i]).find('td');
      qty = parseFloat($(td[6]).text().replace(/[^0-9-.]/g,''));
      hpp = parseFloat($(td[7]).text().replace(/[^0-9-.]/g,''));
      total += isNaN(hpp)?0:qty*hpp;
    }
    $("#PyTotal").val(rp(total));
  }

    function reset_pd() {
      $('#produk').val('');
      $('#qty').val('1');
      $('#PdSeri').val('');
      $('#namaproduk').val('');
      $('#merk').val('');
      $('#satuan').val('');
      tampil_pd();
    }
  </script>