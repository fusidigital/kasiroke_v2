<div class="box box-primary">
 <input type="hidden" name="btn" value="<?php echo $button; ?>" />
 <div class="box-header with-border">
   <input type="hidden" name="btn" value="<?php echo $button; ?>" />
   <?php 
   $locked = ($TgLock=="Y"?"":"display:none;");
   if ($TgLock=="Y") {
    echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
  } else {
    echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
  }
  ?>
  <button type="button" id="btnstslock" value="<?php echo $TgLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
</div>
<div class="box-body form-horizontal">
  <div class="col-md-6">
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Kode Tag</label>
      <div class="col-md-9">
        <input readonly type="text" class="form-control required" name="TgANo" id="TgANo" value="<?php echo $TgANo; ?>" />
      </div>
    </div>
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Nama Tag</label>
      <div class="col-md-9">
        <input readonly type="text" class="form-control required" name="TgNm" id="TgNm" value="<?php echo $TgNm; ?>" />
      </div>
    </div>
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Keterangan</label>
      <div class="col-md-9">
        <input readonly type="text" class="form-control required" name="TgKet" id="TgKet" value="<?php echo $TgKet; ?>" />
      </div>
    </div>
    <div class="box-footer">
    </div>
  </div>
</div>
</div>