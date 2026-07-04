<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
      <input type="hidden" name="mbkd" value="<?php echo $mbkd; ?>" /> 
    </div>
    <div class="box-body form-horizontal">
      <div class="col-md-6">
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Kode Mobil</label>
          <div class="col-md-9">
            <input type="text" class="form-control required" name="mbkd" id="mbkd" value="<?php echo $mbkd; ?>" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Nama Mobil</label>
          <div class="col-md-9">
            <input type="text" class="form-control required" name="mbnm" id="mbnm" value="<?php echo $mbnm; ?>" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">NO. Plat</label>
          <div class="col-md-9">
            <input type="text" class="form-control required" name="mbnopol" id="mbnopol" value="<?php echo $mbnopol; ?>" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Keterangan</label>
          <div class="col-md-9">
            <textarea class="form-control" rows="3" name="mbket" id="mbket"><?php echo $mbket; ?></textarea>
          </div>
        </div>
        <div class="box-footer">
        </div>
      </div>
    </form>