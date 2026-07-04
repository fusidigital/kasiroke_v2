<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="AcPKd" value="<?php echo $AcPKd; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">AcPKd</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="AcPKd" id="AcPKd" value="<?php echo $AcPKd; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">AcPNm</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="AcPNm" id="AcPNm" value="<?php echo $AcPNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">SaldoD</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="saldoD" id="saldoD" value="<?php echo $saldoD; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">SaldoK</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="saldoK" id="saldoK" value="<?php echo $saldoK; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Periode</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="periode" id="periode" value="<?php echo $periode; ?>" />
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>