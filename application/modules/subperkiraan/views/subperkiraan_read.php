  <input readonly type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
      <input readonly type="hidden" name="AcSKd" id="AcSKd" value="<?php echo $AcSKd; ?>" /> 
      <?php 
      $locked = ($AcSLock=="Y"?"":"display:none;");
      if ($AcSLock=="Y") {
        echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
      } else {
        echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
      }
      ?>
      <button type="button" id="btnstslock" value="<?php echo $AcSLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
    </div>
    <div class="box-body form-horizontal">
      <div class="col-md-6">
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Group Perkiraan</label>
          <div class="col-md-9">
            <div class="input-group" style="width:100%">
              <div class="input-group-btn" style="width:30%">
                <input readonly readonly="" required="" value="<?php echo $AcGKd; ?>" type="text" name="AcGKd" id="AcGKd" class="form-control input-sm">
              </div>
              <input readonly value="<?php echo $AcGNm; ?>" type="text" name="AcGNm" id="AcGNm" class="form-control input-sm" autocomplete="off">
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo base_url('group_akun_perkiraan') ?>?q='+$('#AcGKd').val(),'_blank');" class="btn btn-default btn-sm" title="Link Customer"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Subgroup No</label>
          <div class="col-md-9">
            <div class="input-group" style="width:100%">
              <div class="input-group-btn" style="width:30%">
                <input readonly readonly value="<?php echo $AcGKd; ?>" type="text"  class="form-control required input-sm" name="AcSKd1" id="AcSKd1" />
              </div>
              <input readonly type="text" min="1" max="999" name="AcSKd2" id="AcSKd2" class="form-control input-sm" value="<?php echo $AcSKd2; ?>">
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Sup Perkiraan</label>
          <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="AcSNm" id="AcSNm" value="<?php echo $AcSNm; ?>" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Saldo Normal</label>
          <div class="col-md-9">
            <select readonly class="form-control required" name="AcSDK" id="AcSDK">
              <option value="<?php echo $AcSDK; ?>"><?php echo $AcSDK=="D"?"Debit":"Kredit" ?></option>
              <option value="D">Debit</option>
              <option value="K">Kredit</option>
            </select>
          </div>
        </div>
        <div class="box-footer">
        </div>
      </div>