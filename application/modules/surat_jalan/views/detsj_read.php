      <div class="box box-primary">
        <div class="box-header with-border">
          <div class="box-header" style="padding: 0">
            <div class="row" style="margin: 0; border: none;">
              <input type="hidden" id="final" value="<?php echo $final; ?>" />
              <input type="hidden" id="approve" value="<?php echo $approve; ?>" />
              <div class="col-md-3">
               <div class="form-group">
                <label for="varchar">Surat Jalan </label>
                <input type="hidden" name="SJPrint" id="SJPrint" value="<?php echo $SJPrint ?>">
                <input class="form-control" type="text" readonly name="SJANo" id="SJANo" value="<?php echo $SJANo; ?>" /> 
              </div>
            </div>
            <div class="col-md-3">
              <?php if ($SJPrint>1): ?>
                <small style="font-size:13px;">Cetakan Ke-<?php echo $SJPrint; ?></small>
              <?php endif ?>
            </div>
            <div class="col-md-3">
              <label>Diapproval Oleh : </label>
              <input class="form-control text-red" type="text" readonly name="SJApp" value="<?php echo trim($AppUsr)!=''?$AppUsr." Pada ".last_tgl($SJAppTime):'Belum Diapproval' ?>" /> 
            </div>
            <div class="col-md-3">
             <div class="form-group">
              <label for="varchar">Tanggal </label>
              <input class="form-control" type="text" readonly name="SJTgl" value="<?php echo tgl($SJTgl); ?>" /> 
            </div>
          </div>
        </div>
        <div class="row" style="margin: 0; border: none;">
          <div class="col-md-6">
            <div class="col-md-6">
             <div class="form-group">
              <label for="varchar">Mobil</label>
              <input class="form-control" type="text" readonly name="SJMobil" value="<?php echo $SJMobil; ?>" /> 
            </div>
          </div>
          <div class="col-md-6">
           <div class="form-group">
            <label for="varchar">Sopir</label>
            <input class="form-control" type="text" readonly name="SJSopir" value="<?php echo $SJSopir; ?>" /> 
          </div>
        </div>
        <div class="col-md-12">
         <div class="form-group">
          <label for="varchar">Keterangan</label>
          <textarea class="form-control" ro name="SJKet" readonly id="SJKet"><?php echo $SJKet; ?></textarea>
        </div>
      </div>
    </div>
    <div class="col-md-6">
     <div class="form-group">
      <label for="varchar">Kepada </label>
      <input type="text" class="form-control" readonly name="SJKpd" id="SJKpd"  value="<?php echo $SJKpd; ?>" />
    </div>
    <div class="form-group">
      <label for="varchar">Alamat</label>
      <textarea class="form-control" name="SJAlmt" readonly id="SJAlmt"><?php echo $SJAlmt; ?></textarea>
    </div>
  </div>
</div>
</div>
</div>
<div class="box-body">
  <div class="nav-tabs-custom">
    <ul class="nav nav-tabs">
      <li><a class="active" href="#tab1" data-toggle="tab" aria-expanded="false">Produk</a></li>
    </ul>
    <div class="tab-content bg">
      <!-- tab info produk -->
      <div class="tab-pane active" id="tab1">
        <label>No.Referensi</label>
        <div class="input-group" style="width:100%">
          <div class="input-group-btn">
            <button type="button" onclick="referensi()" class="btn btn-danger"><i class="fa fa-search"></i></button>
          </div>
          <div class="input-group-btn" style="width:20%">
            <select disabled class="form-control" name="ref" id="ref"> 
              <option value="DO"> DO</option>
              <option value="SO"> POS/SO</option>
              <option value="PO"> PO</option>
              <option value="PS"> PO ref. SO</option>
            </select>
          </div>
          <input type="text" class="form-control" name="noref" id="noref"/>
        </div>
        <div class="table-responsive" style="margin-top:15px;">
          <table class="table table-bordered " id="tbl_produk">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th class="text-center">Jenis</th>
                <th class="text-center">Referensi</th>
                <th class="text-center">Kode Produk</th>
                <th class="text-center">Nama Produk</th>
                <th class="text-center">Merk</th>
                <th class="text-center">Satuan</th>
                <th class="text-center">Seri</th>
                <th class="text-center">Qty</th>
                <th class="text-center">Sales</th>
                <th class="text-center">Lunas</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>
<div class="box-footer">
  <b>Akses Terakhir : <?php echo $user ?> Pada : <?php echo $tgl ?></b>
</div>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";

  tampil_pd();
  function tampil_pd() {
    SJANo = $('#SJANo').val();
    $.ajax({
      url: site+"surat_jalan/get_produk/read",
      type: "post",
      data: {'SJANo':SJANo}
    })
    .done(function(data){
      $("#tbl_produk tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }

  function referensi() {
    var ref = $('#ref').val();
    if (ref=="SO") {
     $('#modal_cari_so').modal('show');
   }else if (ref=="DO"){
     $('#modal_cari_do').modal('show');
   }else if (ref=="PO"){
     $('#modal_cari_po').modal('show');
   }else if (ref=="PS"){
     $('#modal_cari_ps').modal('show');
   }
 }
</script>