<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="TgANo" value="<?php echo $TgANo; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Tag</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" readonly name="TgANo" id="TgANo" value="<?php echo $TgANo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Nama Tag</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="TgNm" id="TgNm" value="<?php echo $TgNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Keterangan</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="TgKet" id="TgKet" value="<?php echo $TgKet; ?>" />
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>