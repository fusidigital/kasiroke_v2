<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="setano" value="<?php echo $setano; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Setano</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="setano" id="setano" value="<?php echo $setano; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Setchar</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="setchar" id="setchar" value="<?php echo $setchar; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Setket</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="setket" id="setket" value="<?php echo $setket; ?>" />
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>