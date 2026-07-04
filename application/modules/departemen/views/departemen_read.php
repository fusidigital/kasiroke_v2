<div class="box box-primary">
    <div class="box-header with-border">
    	<input type="hidden" name="btn" value="<?php echo $button; ?>" />
    </div>
    <div class="box-body form-horizontal">
        <div class="col-md-6">
          <div class="form-group">
            <label class="col-md-3 control-label text-left">kode Departemen</label>
            <div class="col-md-9">
                <input readonly type="text" class="form-control required" name="DpKd" id="DpKd" value="<?php echo $DpKd; ?>" />
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label text-left">Departemen</label>
            <div class="col-md-9">
                <input readonly type="text" class="form-control required" name="DpNm" id="DpNm" value="<?php echo $DpNm; ?>" />
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label text-left">Lock</label>
            <div class="col-md-9">
                <input readonly type="text" class="form-control required" name="DpLock" id="DpLock" value="<?php echo $DpLock; ?>" />
            </div>
        </div>
        <div class="box-footer">
        </div>
    </div>
</div>
</div>