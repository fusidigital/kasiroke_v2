<div class="box box-primary">
  <div class="box-header with-border">
  </div>
  <div class="box-body">
    <div class="col-sm-8">
      <legend>Info Return Jual <?php if ($RJPrint>1): ?>
        <small style="font-size:13px;">Cetakan Ke-<?php echo $RJPrint; ?></small>
      <?php endif ?></legend>
      <input type="hidden" name="RJPrint" id="RJPrint" value="<?php echo $RJPrint ?>">
      

      <div class="form-group col-md-4">
        <label for="" class="control-label">Ref SO#</label>
        <div class="input-group">
          <input readonly placeholder="Ketik Min. 2 huruf" type="text" class="form-control input-sm col-md-10" name="noso" id="noso" value="<?php echo $noso; ?>" /> 
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#noso').val().replace('/','_'),'_blank');" class="btn btn-default btn-sm" title="Link sales"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
      <div class="form-group col-md-5">
        <label for="">RJ <?php echo form_error('RJANo') ?></label>
        <input readonly type="text" class="form-control input-sm" name="RJANo" id="RJANo" placeholder="No. RJ" value="<?php echo $RJANo; ?>" />
      </div>
      <div class="form-group col-md-3">
        <label>Tanggal RJ</label>
        <input value="<?php echo $RJTgl ?>" readonly type="text" class="form-control input-sm date" name="tglrj" id="tglrj"/>
      </div>
      <div class="col-md-3">
        <label><span>Kode Gudang</span></label>
        <input readonly placeholder="Ketik Min. 2 huruf" type="text" name="GdKd" onchange="" id="GdKd" class="form-control input-sm required" value="<?php echo $GdKd; ?>">
      </div>
      <div class="col-md-9">
        <label><span>Gudang</span></label>
        <input readonly type="text" name="gudang" onchange="" id="gudang" class="form-control input-sm required" value="<?php echo $GdNm; ?>">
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
              <label class="control-label col-sm-5 text-left" >Tanggal BM</label>
              <div class="col-sm-7">
                <input type="text" readonly class="form-control input-sm date" name="RJTglBM" id="RJTglBM" value="<?php echo $RJTglBM; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-5 text-left">Potongan Pembyran</label>
              <div class="col-sm-7">
                <div class="input-group">
                  <input readonly type="text" class="form-control input-sm" name="RJRefBSO" id="RJRefBSO" placeholder="potongan pembayaran" value="<?php echo $RJRefBSO; ?>" />    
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
      <ul class="nav nav-tabs">
        <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
        <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
      </ul>
      <div class="tab-content bg">
        <div class="tab-pane" id="tab1">
          <div class="col-md-12">
            <div class="form-group">
              <label for="char">Keterangan <?php echo form_error('ket') ?></label>
              <textarea readonly class="form-control input-sm" name="ket" id="ket"><?php echo $RJKet; ?></textarea> 
            </div>
          </div>
          <legend>Info Referensi</legend>
          <div class="col-md-6">
            <div class="form-group">
              <label for="char">Tanggal So</label>
              <input readonly type="text" name="tglso" id="tglso" class="form-control input-sm" value="<?php echo $SOTgl; ?>"> 
            </div>
            <div class="form-group">
              <div class="col-md-6">
                <label>Id Customer</label>
                <input readonly type="text" class="form-control input-sm" name="idcustomer" id="idcustomer" value="<?php echo $CsANo; ?>">
              </div>
              <div class="col-md-6">
                <label>Customer</label>
                <div class="input-group">
                  <input readonly class="form-control input-sm" readonly type="text" name="customer" id="customer" value="<?php echo $SOCsNm; ?>">
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen") ?>?q='+$('#idcustomer').val(),'_blank');" class="btn btn-default btn-sm" title="Link idcustomer"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="col-md-6">
                <label for="char">Id Sales</label>
                <input readonly type="text" name="idsales" id="idsales" class="form-control input-sm" value="<?php echo $SOSales; ?>"> 
              </div>
              <div class="col-md-6">
                <label for="char">Sales</label>
              </div>
              <div class="input-group">
                <input readonly type="text" name="sales" id="sales" class="form-control input-sm" value="<?php echo $SaNm; ?>"> 
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#idsales').val(),'_blank');" class="btn btn-default btn-sm" title="Link sales"><i class="fa fa-link"></i></button>
                </div>
              </div>

            </div>
            <div class="form-group">
              <label for="char">Alamat</label>
              <textarea readonly class="form-control input-sm" name="alamat" id="alamat"><?php echo $SOAlmt; ?></textarea> 
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="char">Keterangan So</label>
                <textarea readonly class="form-control input-sm" name="ketso" id="ketso"><?php echo $SOKet; ?></textarea> 
              </div>
            </div>
          </div>
          <!-- end tab -->
        </div>
        <!-- tab info produk -->
        <div class="tab-pane active" id="tab2" style="margin: -15px">
          <div class="table-responsive" style="margin-bottom: 0">
            <table class="table table-bordered" id="tbl_produk" >
              <thead>
                <tr>
                  <th>No</th>
                  <th class="text-center">Kode Produk</th>
                  <th class="text-center">Nama Produk</th>
                  <th class="text-center">Merk</th>
                  <th class="text-center">Satuan</th>
                  <th class="text-center">Seri</th>
                  <th class="text-center">Harga SO</th>
                  <th class="text-center">Qty SO</th>
                  <th class="text-center">Retur</th>
                  <th class="text-center">Kirim</th>
                  <th class="text-center">Qty RJ</th>
                  <th class="text-center">Harga Satuan</th>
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
    </div>
  </div>

  <div class="box-footer">
   <p>Akses Terakhir : <?php echo $user ?> | <?php echo $tgl ?></p>
 </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type="text/javascript">
 var site = "<?php echo site_url();?>";
 var locale = "en-US";

 tampil_pd();

 function tampil_pd() {
  RJANo = $('#RJANo').val();
  $.ajax({
    url: site+"rj/get_produk/read",
    type: "post",
    data: {'RJANo':RJANo}
  })
  .done(function(data){
    $("#tbl_produk tbody").html(data);
    hitung_total();
    $(".edt").hide();
    $(".sp").show();
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function hitung_total() {
  tr = $("#tdetail #tbl_produk tr");
  total = 0;
  for(i=0; i<tr.length; i++){
    hrg = $($(tr[i]).find('td')[12]);
    hrg = parseFloat($(hrg).text().replace(/[^0-9-.]/g,''));
    total += isNaN(hrg)?0:hrg;
  }
  $("#tdetail #total").val(parseFloat(total).toLocaleString(locale, {minimumFractionDigits: 2}));
}

</script>