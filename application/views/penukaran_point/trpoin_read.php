  <div class="box box-primary">
    <div class="box-header with-border">
    </div>
    <div class="box-body">
      <div class="col-md-6">
        <div class="form-group col-md-6">
          <label for="char">Kode Transaksi# <?php echo form_error('PnANo') ?></label>
          <input readonly type="text" class="form-control" name="PnANo" id="PnANo" placeholder="Kode Transaksi" value="<?php echo $PnANo; ?>" />
        </div>
        <div class="form-group col-md-6">
          <label for="char">Tanggal</label>
          <input type="text" readonly class="form-control date" name="PnTgl" id="PnTgl" placeholder="Tanggal" value="<?php echo tgl($PnTgl); ?>" />
        </div>

        <div class="nav-tabs-custom">
          <ul class="nav nav-tabs">
            <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Info Customer</a></li>
          </ul>
          <div class="tab-content">
            <!-- tab info penukaran_point -->
            <div class="tab-pane active" id="tab1">
             <div class="form-group">
              <div class="col-sm-6">
                <label>Kode Customer</label>
                <input type="text" readonly class="form-control" name="CsANo" id="CsANo" placeholder="Customer" value="<?php echo $CsANo; ?>" />
              </div>
              <div class="col-sm-6">
                <label>Nama Customer</label>
                <div class="input-group">
                  <input type="text" readonly class="form-control" readonly name="CsNm" id="CsNm" value="<?php echo $CsNm ?>" />
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen") ?>?q='+$('#CsANo').val(),'_blank');" class="btn btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="col-sm-6">
                <label>Nomor Kartu</label>
                <input type="text" readonly class="form-control" name="CsMbNo" id="CsMbNo" placeholder="Customer" value="<?php echo $CsMbNo; ?>" />
              </div>
              <div class="col-sm-6">
                <label>Nama Dikartu</label>
                <input type="text" readonly class="form-control" readonly name="CsMbNm" id="CsMbNm" value="<?php echo $CsMbNm ?>" />
              </div>
            </div>
            <div class="form-group">
              <label for="double">Point Customer</label>
              <input type="text" readonly class="form-control" name="CsPoinAwal" id="CsPoinAwal" placeholder="Point Customer" value="<?php echo $CsPoinAwal; ?>" />
            </div>
            <div class="form-group">
              <label for="int">Penukaran Point</label>
              <input readonly type="text" class="form-control" name="PnPoin" id="PnPoin" placeholder="Penukaran Point" value="<?php echo $PnPoin; ?>" />
            </div>
            <div class="form-group">
              <label>Point Akhir</label>
              <input type="text" readonly class="form-control" name="point_akhir" id="point_akhir" placeholder="Point Akhir" value="<?php echo $CsPoinAwal; ?>" />
            </div>
            <div class="form-group">
              <label>Keterangan</label>
              <textarea readonly class="form-control" name="PnKet"><?php echo $PnKet; ?></textarea>
            </div>
          </div>
          <!-- tab  -->
        </div>
      </div>
      <div class="box-footer">
      </div>