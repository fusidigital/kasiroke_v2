<div class="box box-primary">
  <div class="box-header with-border">
    <input type="hidden" name="btn" value="<?php echo $button; ?>" />
    <?php 
    $locked = ($SaLock=="Y"?"":"display:none;");
    if ($SaLock=="Y") {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
    } else {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
    }
    ?>
    <button type="button" id="btnstslock" value="<?php echo $SaLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
    <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  </div>
  <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Sales</label>
        <div class="col-md-9">
          <input readonly type="text" class="form-control required" name="SaANo" id="SaANo" value="<?php echo $SaANo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Nama Sales</label>
        <div class="col-md-9">
          <input readonly type="text" class="form-control required" name="SaNm" id="SaNm" value="<?php echo $SaNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">NIK Karyawan</label>
        <div class="col-md-9">
          <div class="input-group" style="width: 100%">
            <div class="input-group-btn" style="width: 180px">
              <input type="text" readonly class="form-control" name="SaNIK" id="SaNIK" value="<?= $SaNIK ?>" />
            </div>
            <input type="text" readonly class="form-control" name="kynm" id="kynm" value="" />
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Alamat</label>
        <div class="col-md-9">
          <textarea readonly rows="3" class="form-control required" name="SaAlmt" id="SaAlmt"><?php echo $SaAlmt; ?></textarea>
        </div>
      </div>
      <div class="box-footer">
        Akses Terakhi Oleh <strong><?= $SaLsUsrNm ?></strong> pada <strong><?= last_tgl($SaLsUpd) ?></strong>
      </div>
    </div>
  </div>
</div>