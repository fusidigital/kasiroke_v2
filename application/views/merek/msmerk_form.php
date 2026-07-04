<div class="box box-primary">
  <div class="box-header with-border">
  </div>
  <div class="box-body">
    <div class="col-md-6">
      <form action="<?php echo $action; ?>" method="post">
        <input type="hidden" name="btn" id="btn" value="<?php echo $button; ?>" />
        <div class="form-group">
          <label>Kode Merk</label>
          <input readonly type="text" class="form-control" name="MrANo" id="MrANo" value="<?php echo $MrANo; ?>" />
        </div>
        <div class="form-group">
          <label>Merk</label>
          <input type="text" class="form-control required" name="MrNm" id="MrNm" placeholder="Nama Merk" value="<?php echo $MrNm; ?>" />
        </div>
        <div class="form-group">
          <label>Bonus Rp</label>
          <input type="number" class="form-control" name="MrBnsRp" id="MrBnsRp" value="<?php echo $MrBnsRp; ?>" />
        </div>
        <div class="form-group">
          <label>Bonus %</label>
          <input type="number" class="form-control" name="MrBnsPs" id="MrBnsPs" value="<?php echo $MrBnsPs; ?>" />
        </div>
        <div class="box-footer"> 
          <?php if ($button=='Update'): ?>
            <b>Akses terakhir : (<?php echo $user ?>  | <?php echo last_tgl($lastgl) ?>)</b>
          <?php endif ?>

        </div>
      </form>
    </div>
  </div>
</div>
