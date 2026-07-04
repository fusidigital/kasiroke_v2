<div class="box box-primary">
    <div class="box-header with-border">
    	<input type="hidden" name="btn" value="<?php echo $button; ?>" />
    </div>
    <div class="box-body form-horizontal">
        <div class="col-md-6">
          <div class="form-group">
            <label class="col-md-3 control-label text-left">AcPKd</label>
            <div class="col-md-9">
                <input readonly type="text" class="form-control required" name="AcPKd" id="AcPKd" value="<?php echo $AcPKd; ?>" />
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label text-left">AcPNm</label>
            <div class="col-md-9">
                <input readonly type="text" class="form-control required" name="AcPNm" id="AcPNm" value="<?php echo $AcPNm; ?>" />
            </div>
        </div>
        <?php if ($saldoD!="0"): ?>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">SaldoD</label>
                <div class="col-md-9">
                    <input readonly type="text" class="form-control required" name="saldoD" id="saldoD" value="<?php echo $saldoD; ?>" />
                </div>
            </div>
        <?php endif ?>
        <?php if ($saldoK!="0"): ?>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">SaldoK</label>
                <div class="col-md-9">
                    <input readonly type="text" class="form-control required" name="saldoK" id="saldoK" value="<?php echo $saldoK; ?>" />
                </div>
            </div>
        <?php endif ?>
        <div class="form-group">
            <label class="col-md-3 control-label text-left">Periode</label>
            <div class="col-md-9">
                <input readonly type="text" class="form-control required" name="periode" id="periode" value="<?php echo $periode; ?>" />
            </div>
        </div>
        <div class="box-footer">
        </div>
    </div>
</div>
</div>