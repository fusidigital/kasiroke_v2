<form action="<?php echo $action; ?>" method="post">
          <input type="hidden" name="btn" value="<?php echo $button; ?>" />
          <div class="box box-primary">
            <div class="box-header with-border">
	<input type="hidden" name="PdANo" value="<?php echo $PdANo; ?>" /> 
	</div>
              <div class="box-body form-horizontal">
              <div class="col-md-6">
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">PdANo</label>
            <div class="col-md-9">
              <input type="text" required class="form-control" name="PdANo" id="PdANo" value="<?php echo $PdANo; ?>" />
            </div>
        </div>
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">PdSeri</label>
            <div class="col-md-9">
              <input type="text" required class="form-control" name="PdSeri" id="PdSeri" value="<?php echo $PdSeri; ?>" />
            </div>
        </div>
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">GdANo</label>
            <div class="col-md-9">
              <input type="text" required class="form-control" name="GdANo" id="GdANo" value="<?php echo $GdANo; ?>" />
            </div>
        </div>
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">Qty</label>
            <div class="col-md-9">
              <input type="text" required class="form-control" name="Qty" id="Qty" value="<?php echo $Qty; ?>" />
            </div>
        </div>
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">Rak</label>
            <div class="col-md-9">
              <input type="text" required class="form-control" name="Rak" id="Rak" value="<?php echo $Rak; ?>" />
            </div>
        </div>
	 <div class="form-group">
            <label class="col-md-3 control-label text-left">Blok</label>
            <div class="col-md-9">
              <input type="text" required class="form-control" name="Blok" id="Blok" value="<?php echo $Blok; ?>" />
            </div>
        </div>
	 <div class="box-footer">
  <button type="button" onclick="batal()" id="btn_batal" class="btn btn-md btn-danger font-weight-bold"><i class="fa fa-redo"></i> Back</button>
	</div>
      </div>
    </form>