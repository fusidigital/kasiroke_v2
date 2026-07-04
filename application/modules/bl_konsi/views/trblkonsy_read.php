<div class="box box-primary">
  <div class="box-header">
  </div>
  <div class="box-body form-horizontal">
    <div class="form-group col-md-3">
      <label class="col-md-4 control-label text-left">BL . #</label>
      <div class="col-md-8">
        <input type="text" readonly class="form-control input-sm" name="BiANo" required id="BiANo"  value="<?php echo $BiANo ?>" />
      </div>
    </div>
    <div class="form-group col-md-3">
      <label class="control-label col-md-4 text-left">Tanggal BL</label>
      <div class="col-md-8">
        <input type="text" readonly class="form-control input-sm date" required name="bl_tgl" id="bl_tgl" placeholder="Tanggal" value="<?php echo $BiTgl ?>" />
      </div>
    </div>
    <div class="form-group col-md-6">
      <label class="col-md-3 control-label text-left">Kontra Bon :</label>
      <div class="col-md-9">
        <div class="input-group">
          <input type="text" style="width: 50%" readonly class="form-control input-sm"  value="<?php echo $sts_kb ?>" />
          <input type="text" style="width: 50%" readonly class="form-control input-sm" readonly name="sts_kb" id="sts_kb" value="<?php echo $kb ?>" />
          <div class="input-group-btn">
            <button onclick="javascript:window.open('<?php echo site_url("kontrabon") ?>?q='+$('#sts_kb').val(),'_blank');" type="button" class="btn btn-default btn-sm"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
    </div>
    <div class="form-group col-md-6">
      <label class="col-md-2 control-label text-left">Supplier</label>
      <div class="col-md-10">
        <div class="input-group" style="width:100%">
          <div class="input-group-btn">
            <button type="button" onclick="cari_sup()" class="btn btn-danger btn-sm"><i class="fa fa-search"></i></button>
          </div>
          <div class="input-group-btn" style="display: none;">
            <input type="text" readonly name="spano" id="spano" class="form-control input-sm" value="<?php echo $spano;?>">
          </div>
          <input readonly type="text" name="spnm" id="spnm" class="form-control input-sm" value="<?php echo $spano.' - '.$spnm;?>">
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#spano').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
    </div>
    <div class="form-group col-md-6">
      <label class="col-md-3 control-label text-left">Keterangan</label>
      <div class="col-md-9">
        <div class="input-group">
          <div class="input-group-btn" style="min-width:120px">
            <textarea <?php echo $act=='faktur'?'readonly':''; ?> class="form-control input-sm" name="BiKet" rows="2" id="BiKet"><?php echo $BiKet ?></textarea>
          </div>
        </div>
      </div>
    </div>
    <div class="form-group col-md-6">
      <label class="control-label col-md-3 text-left">No. Invoice</label>
      <div class="col-md-9">
        <input type="text" readonly class="form-control input-sm" required name="invoice" id="invoice" placeholder="No Invoice" value="<?php echo $BiInvoice ?>" />
      </div>
    </div>
    <div class="form-group col-md-6">
      <label class="control-label col-md-3 text-left">Total</label>
      <div class="col-md-9">
        <input type="text" readonly class="form-control input-sm text-right bg-blue text-bold currency" readonly name="total" id="total" value="0" />
      </div>
    </div>

    <div class="nav-tabs-custom col-md-12" id="po_tab">
      <ul class="nav nav-tabs">
        <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
      </ul>
      <div class="tab-content">
        <!-- /.tab-pane -->
        <div class="tab-pane active" id="tab2">
          <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
          <div style="margin-top:15px;">
            <div class="table-responsive">
              <form id="form_edit">
                <table class="table table-bordered " id="tbl_produk">
                  <thead>
                    <tr>
                      <th class="text-center">No Faktur</th>
                      <th class="text-center">Ref</th>
                      <th class="text-center">#Referensi</th>
                      <th class="text-center">Barcode</th>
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
              </form>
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
<script type="text/javascript">
  var local = "en-US";
  $(document).ready(function() {
    tampil_detail();
  });

  function tampil_detail() {
    idsup = $('#idsup').val();
    tgl1 = $('#tgl1').val();
    tgl2 = $('#tgl2').val();
    BiANo = $('#BiANo').val();

    act = '<?php echo $act; ?>'
    $.ajax({
      url: site+"bl_konsi/read_tampilproduk/"+act,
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

  function hitung_total(){
    BiANo = $('#BiANo').val();
    $.ajax({
      url: site+"bl_konsi/hitung_total_read",
      type: "post",
      data: {'BiANo':BiANo},
      beforeSend: function(){
        $("#total").val("0");
      },
      success: function(data) {
        $("#total").val(data);
        // console.log(data);
      },
      error: function(jqXHR, exception)
      {
        console.log(jqXHR.responseText);
      }
    });
  }

  // function hitung_total(){
  //   row = $('#tbl_produk tbody>tr');
  //   total = 0;
  //   for (var i = 0; i < row.length; i++) {
  //     hrg = $($(row[i]).find("td")[9]).text();
  //     hrg = parseFloat(hrg.replace(/[^0-9.]/g,''));
  //     total += isNaN(hrg)?0:hrg;
  //   }
  //   $("#total").val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  // }

  function copy_faktur(a) {
    fktr = $(a).closest(".input-group").find('input').val();
    tr = $('#tbl_produk>tbody tr');
    for (var i = 0; i < tr.length; i++) {
      $(tr[i]).find('input.no_faktur').val(fktr);
    }
  }

</script>