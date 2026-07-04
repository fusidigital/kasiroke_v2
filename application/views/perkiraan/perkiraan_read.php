<div class="box box-primary">
  <div class="box-header with-border">
    <?php 
    $locked = ($AcPLock=="Y"?"":"display:none;");
    if ($AcPLock=="Y") {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
    } else {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
    }
    ?>
    <button type="button" id="btnstslock" value="<?php echo $AcPLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
    <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  </div>
  <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Akun Perkiraan</label>
        <div class="col-md-9">
          <div class="input-group">
            <div class="input-group-btn">
              <input type="hidden" id="AcPKd" value="<?php echo $AcSKd.$AcPKd ?>"/>
              <input style="width: 200px" readonly type="text" class="form-control input-sm required" name="AcPKd1" id="AcPKd1" value="<?php echo $AcSKd ?>" />
            </div>
            <input readonly type="text" maxlength="5" class="form-control input-sm required" name="AcPKd2" id="AcPKd2" value="<?php echo $AcPKd ?>" />
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Nama Akun</label>
        <div class="col-md-9">
          <input readonly type="text" class="form-control input-sm required" name="AcPNm" id="AcPNm" value="<?php echo $AcPNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Akun Sub Perkiraan</label>
        <div class="col-md-9">
          <div class="input-group">
            <div class="input-group-btn">
              <input readonly type="text" class="form-control" name="AcSKd" id="AcSKd" value="<?php echo $AcSKd; ?>" style="width: 200px"/>
            </div>
            <input type="search" readonly class="form-control" name="AcSNm" id="AcSNm" value="<?php echo $AcSNm; ?>"/>
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("subperkiraan") ?>?q='+$('#AcSKd').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Karyawan</label>
        <div class="col-md-9">
          <label class="checkbox-inline"><input type="checkbox"  name="stkr" <?=$StKr?> disabled="disabled"> Karyawan</label>
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </div>
</div>
