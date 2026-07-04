<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="KtgANo" value="<?php echo $KtgANo; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Kategori</label>
        <div class="col-md-9">
          <input type="text" readonly class="form-control" name="KtgANo" id="KtgANo" value="<?php echo $KtgANo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kategori</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="KtgNm" id="KtgNm" value="<?php echo $KtgNm; ?>" />
          <input type="hidden" name="KtgLock" id="KtgLock" value="<?php echo $KtgLock; ?>" />
        </div>
      </div>

      <div class="box-footer">
      </div>
    </div>
  </form>