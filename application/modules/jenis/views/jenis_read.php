<div class="box box-primary">
    <div class="box-header with-border">
    	<input type="hidden" name="btn" value="<?php echo $button; ?>" />
        <?php 
        $locked = ($JnsLock=="Y"?"":"display:none;");
        if ($JnsLock=="Y") {
          echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
      } else {
          echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
      }
      ?>
      <button type="button" id="btnstslock" value="<?php echo $JnsLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
  </div>
  <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Jenis</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="JnsANo" id="JnsANo" value="<?php echo $JnsANo; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label text-left">Jenis</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="JnsNm" id="JnsNm" value="<?php echo $JnsNm; ?>" />
        </div>
    </div>
    <div class="form-group">
      <label class="col-md-3 control-label text-left">Kategori</label>
      <div class="col-md-9">
        <div class="col-md-6">
          <input type="search" readonly class="form-control required" name="KtgANo" id="KtgANo" value="<?php echo $KtgANo; ?>"/>
        </div>
        <div class="col-md-6">
          <div class="input-group">
            <input type="search" readonly class="form-control required" name="KtgNm" id="KtgNm" value="<?php echo $KtgNm; ?>"/>
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("kategori?q=") ?>'+$('#KtgANo').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="box-footer">
    </div>
</div>
</div>
</div>