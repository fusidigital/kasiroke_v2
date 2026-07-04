<div class="box box-primary">
    <div class="box-header with-border">
    	<input type="hidden" name="btn" value="<?php echo $button; ?>" />
    </div>
    <div class="box-body form-horizontal">
        <div class="col-md-6">
          <div class="form-group">
            <label class="col-md-3 control-label text-left">Kode Perkiraan</label>
            <div class="col-md-9">
                <input readonly type="text" class="form-control required" name="AcpKd" id="AcpKd" value="<?php echo $AcpKd; ?>" />
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label text-left">Perkiraan</label>
            <div class="col-md-9">
                <input readonly type="text" class="form-control required" name="AcpNm" id="AcpNm" value="<?php echo $AcpNm; ?>" />
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label text-left">Limit</label>
            <div class="col-md-9">
                <input readonly type="text" class="form-control required" name="Limit" id="Limit" value="<?php echo $Limit; ?>" />
            </div>
        </div>
        <div class="box-footer">
        </div>
    </div>
</div>
</div>