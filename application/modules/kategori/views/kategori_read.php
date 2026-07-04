<div class="box box-primary">
  <div class="box-header with-border">
    <?php 
    $locked = ($KtgLock=="Y"?"":"display:none;");
    if ($KtgLock=="Y") {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
    } else {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
    }
    ?>
    <button type="button" id="btnstslock" value="<?php echo $KtgLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
    <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  </div>
  <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Kategori</label>
        <div class="col-md-9">
          <input readonly type="text" class="form-control required" name="KtgANo" id="KtgANo" value="<?php echo $KtgANo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kategori</label>
        <div class="col-md-9">
          <input readonly type="text" class="form-control required" name="KtgNm" id="KtgNm" value="<?php echo $KtgNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Target Margin %</label>
        <div class="col-md-9">
          <input readonly type="text" class="form-control required" name="Bonus" id="Bonus" value="<?php echo $Bonus; ?>" />
        </div>
      </div>
      <div class="box-footer">
        <i><?php echo $user ?> | <?php echo $KtgLsUpd ?></i>
      </div>
    </div>
  </div>
</div>