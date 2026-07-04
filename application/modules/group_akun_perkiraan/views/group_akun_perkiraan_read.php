<div class="box box-primary">
    <div class="box-header with-border">
        <?php 
        $locked = ($AcGLock=="Y"?"":"display:none;");
        if ($AcGLock=="Y") {
          echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
      } else {
          echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
      }
      ?>
      <button type="button" id="btnstslock" value="<?php echo $AcGLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
      <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  </div>
  <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Group Perkiraan</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="AcGKd" id="AcGKd" value="<?php echo $AcGKd; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label text-left">Group Perkiraan</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="AcGNm" id="AcGNm" value="<?php echo $AcGNm; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label text-left">Neraca/LR</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="AcGNL" id="AcGNL" value="<?php echo $AcGNL=="L"?"LABA RUGI":"NERACA"; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label text-left">D/K *</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="AcGDK" id="AcGDK" value="<?php echo $AcGDK; ?>" />
        </div>
        <label>K = KREDIT D =  DEBET</label>
    </div>
    <div class="box-footer">
    </div>
</div>
</div>
</div>