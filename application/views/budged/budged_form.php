<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="JmANo" value="<?php echo $JmANo; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Akun</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="AcPKd" id="AcPKd" value="<?php echo $AcPKd; ?>" />
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>