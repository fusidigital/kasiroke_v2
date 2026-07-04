<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="blano" value="<?php echo $blano; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Blano</label>
        <div class="col-md-9">
          <input type="text" required class="form-control" name="blano" id="blano" value="<?php echo $blano; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Blok</label>
        <div class="col-md-9">
          <input type="text" required class="form-control" name="blok" id="blok" value="<?php echo $blok; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Gudang</label>
        <div class="col-md-9">
          <input type="text" required class="form-control" name="gudang" id="gudang" value="<?php echo $gudang; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Gdano</label>
        <div class="col-md-9">
          <input type="text" required class="form-control" name="gdano" id="gdano" value="<?php echo $gdano; ?>" />
        </div>
      </div>
    </div>
  </form>