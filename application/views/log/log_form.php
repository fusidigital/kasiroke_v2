<form action="<?php echo $action; ?>" method="post">
          <input type="hidden" name="btn" value="<?php echo $button; ?>" />
          <div class="box box-primary">
            <div class="box-header with-border">
	<input type="hidden" name="LogSeq" value="<?php echo $LogSeq; ?>" /> 
	</div>
              <div class="box-body form-horizontal">
              <div class="col-md-6">
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">LogSeq</label>
            <div class="col-md-9">
              <input type="text" class="form-control required" name="LogSeq" id="LogSeq" value="<?php echo $LogSeq; ?>" />
            </div>
        </div>
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">LogLsUpd</label>
            <div class="col-md-9">
              <input type="text" class="form-control required" name="LogLsUpd" id="LogLsUpd" value="<?php echo $LogLsUpd; ?>" />
            </div>
        </div>
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">LogLsUsr</label>
            <div class="col-md-9">
              <input type="text" class="form-control required" name="LogLsUsr" id="LogLsUsr" value="<?php echo $LogLsUsr; ?>" />
            </div>
        </div>
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">LogKet</label>
            <div class="col-md-9">
              <input type="text" class="form-control required" name="LogKet" id="LogKet" value="<?php echo $LogKet; ?>" />
            </div>
        </div>
	 <div class="box-footer">
	</div>
      </div>
    </form>