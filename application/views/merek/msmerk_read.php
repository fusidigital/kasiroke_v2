 <div class="box box-primary">
  <div class="box-header with-border">
    <?php 
    $locked = ($MrLock=="Y"?"":"display:none;");
    if ($MrLock=="Y") {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
    } else {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
    }
    ?>
    <button type="button" id="btnstslock" value="<?php echo $MrLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
  </div>
  <div class="box-body">
    <div class="col-md-5">
      <div class="form-group">
        <label for="varchar">Kode Merk <?php echo form_error('MrANo') ?></label>
        <input readonly type="text" class="form-control" name="MrANo" id="MrANo" placeholder="Kode Merk" value="<?php echo $MrANo; ?>" />
      </div>
      <div class="form-group">
        <label for="varchar">Merk <?php echo form_error('MrNm') ?></label>
        <input readonly type="text" class="form-control" name="MrNm" id="MrNm" placeholder="Nama Merk" value="<?php echo $MrNm; ?>" />
      </div>
      <div class="form-group">
        <label for="varchar">Bonus Rp</label>
        <input readonly type="text" class="form-control" name="MrBnsRp" id="MrBnsRp" value="<?php echo $MrBnsRp; ?>" />
      </div>
      <div class="form-group">
        <label for="varchar">Bonus %</label>
        <input readonly type="text" class="form-control" name="MrBnsPs" id="MrBnsPs" value="<?php echo $MrBnsPs; ?>" />
      </div>

      <div class="box-footer"> 
        <b>Akses terakhir : (<?php echo $user ?>  | <?php echo last_tgl($lastgl) ?>)</b>
      </div>
    </div>
  </div>
</div>
