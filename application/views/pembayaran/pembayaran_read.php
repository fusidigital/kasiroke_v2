<div class="box box-primary">
  <div class="box-header with-border">
   <input type="hidden" name="btn" value="<?php echo $button; ?>" />
   <?php 
   $locked = ($TBLock=="Y"?"":"display:none;");
   if ($TBLock=="Y") {
    echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
  } else {
    echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
  }
  ?>
  <button type="button" id="btnstslock" value="<?php echo $TBLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
</div>
</div>
<div class="box-body form-horizontal">
  <div class="col-md-6">
    <div class="form-group">
      <label class="col-md-3 control-label text-left">ID Pembayaran</label>
      <div class="col-md-9">
        <input readonly type="text" class="form-control required" name="TBANo" id="TBANo" value="<?php echo $TBANo; ?>" />
      </div>
    </div>
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Kode Pembayaran</label>
      <div class="col-md-9">
        <input readonly type="text" class="form-control required" name="TBKd" id="TBKd" value="<?php echo $TBKd; ?>" />
      </div>
    </div>
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Keterangan</label>
      <div class="col-md-9">
        <input readonly type="text" class="form-control required" name="TBKet" id="TBKet" value="<?php echo $TBKet; ?>" />
      </div>
    </div>
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Akun Perkiraan</label>
      <div class="col-md-9">
        <div class="col-md-6">
          <input type="search" readonly class="form-control required" name="AcPKd" id="AcPKd" value="<?php echo $AcPKd; ?>"/>
        </div>
        <div class="col-md-6">
          <div class="input-group">
            <input type="search" readonly class="form-control required" name="AcPNm" id="AcPNm" value="<?php echo $AcPNm; ?>"/>
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("perkiraan") ?>?q='+$('#AcPKd').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Trans</label>
      <div class="col-md-9">
        <select class="form-control required" name="TBTrans" id="TBTrans">
          <option value="<?php echo $TBTrans; ?>"> <?php echo $TBTrans; ?></option>
          <option value="S">S</option>
          <option value="K">K</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Jenis</label>
      <div class="col-md-9">
        <select class="form-control required" name="TBJenis" id="TBJenis">
          <option value="<?php echo $TBJenis; ?>"> <?php echo $TBJenis; ?></option>
          <option value="C">C</option>
          <option value="L">L</option>
          <option value="T">T</option>
          <option value="G">G</option>
          <option value="R">R</option>
          <option value="V">V</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="col-md-3 control-label text-left">Maks</label>
      <div class="col-md-9">
        <input readonly type="text" class="form-control required" name="TBMaks" id="TBMaks" value="<?php echo $TBMaks==""?"0":rp($TBMaks); ?>" />
      </div>
    </div>
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Pj</label>
      <div class="col-md-9">
        <input readonly type="text" class="form-control required" name="TBPj" id="TBPj" value="<?php echo $TBPj; ?>" />
      </div>
    </div>
    <div class="box-footer">
    </div>
  </div>
</div>
</div>