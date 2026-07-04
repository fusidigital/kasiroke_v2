 <div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>Tambah Stok</h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="Stok"> Stok</a></li>
        </ol>
      </section>

<section class="content">

          <div class="box box-primary">
            <div class="box-header with-border">
    
            </div>
              <div class="box-body">
              <div class="col-md-5">
        <form action="<?php echo $action; ?>" method="post">
	    <div class="form-group">
            <label for="double">QtyAwal <?php echo form_error('QtyAwal') ?></label>
            <input type="text" class="form-control" name="QtyAwal" id="QtyAwal" placeholder="QtyAwal" value="<?php echo $QtyAwal; ?>" />
        </div>
	    <div class="form-group">
            <label for="double">QtyUpdate <?php echo form_error('QtyUpdate') ?></label>
            <input type="text" class="form-control" name="QtyUpdate" id="QtyUpdate" placeholder="QtyUpdate" value="<?php echo $QtyUpdate; ?>" />
        </div>
	 <div class="box-footer">
	    <input type="hidden" name="PdANo" value="<?php echo $PdANo; ?>" /> 
	    <button type="submit" class="btn btn-primary"><?php echo $button ?></button> 
	    <a href="<?php echo site_url('stok') ?>" class="btn btn-default">Cancel</a>
	</form>

      </div>
    </div>
  </section>
</div>