<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="DvcANo" value="<?php echo $DvcANo; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">ID Device</label>
        <div class="col-md-9">
          <input readonly type="text" class="form-control required" name="DvcANo" id="DvcANo" value="<?php echo $DvcANo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Type Device</label>
        <div class="col-md-9">
          <select class="form-control required" name="DvcType" id="DvcType">
            <option value="HP" <?= ($DvcType == "HP") ?? "selected"  ?>>HP</option>
            <option value="SUNMI" <?= ($DvcType == "SUNMI") ?? "selected"  ?>>SUNMI</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Nama Device</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="DvcNm" id="DvcNm" value="<?php echo $DvcNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Merk Device</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="DvcMerk" id="DvcMerk" value="<?php echo $DvcMerk; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Seri Device</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="DvcSeri" id="DvcSeri" value="<?php echo $DvcSeri; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">IMEI</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="DvcImei" id="DvcImei" value="<?php echo $DvcImei; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Serial Number SQ</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="DvcSN" id="DvcSN" value="<?php echo $DvcSN; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Status Device</label>
        <div class="col-md-9">
          <select class="form-control required" name="DvcSts" id="DvcSts">
            <option value="Normal" <?= ($DvcSts == "Normal") ?? "selected"  ?>>Normal</option>
            <option value="Rusak" <?= ($DvcSts == "Rusak") ?? "selected"  ?>>Rusak</option>
            <option value="Maintenance" <?= ($DvcSts == "Maintenance") ?? "selected"  ?>>Maintenance</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Counter Sales</label>
        <div class="col-md-9">
          <select class="form-control required" name="DvcCounter" id="DvcCounter">
            <option value="Keramik" <?= ($DvcCounter == "Keramik") ?? "selected"  ?>>Keramik</option>
            <option value="Sanitari" <?= ($DvcCounter == "Sanitari") ?? "selected"  ?>>Sanitari</option>
            <option value="Tools" <?= ($DvcCounter == "Tools") ?? "selected"  ?>>Tools</option>
            <option value="Furniture" <?= ($DvcCounter == "Furniture") ?? "selected"  ?>>Furniture</option>
            <option value="Telemarketing" <?= ($DvcCounter == "Telemarketing") ?? "selected"  ?>>Telemarketing</option>
            <option value="Sembako" <?= ($DvcCounter == "Sembako") ?? "selected"  ?>>Sembako</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">DvcLock</label>
        <div class="col-md-9">
          <select class="form-control required" name="DvcLock" id="DvcLock">
            <option value="N" <?= ($DvcLock == "N") ?? "selected"  ?>>N</option>
            <option value="Y" <?= ($DvcLock == "Y") ?? "selected"  ?>>Y</option>
          </select>
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>