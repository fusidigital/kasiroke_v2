 <div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>Tambah Mobil</h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="Mobil"> Mobil</a></li>
        </ol>
      </section>

<section class="content">
<form action="<?php echo $action; ?>" method="post">
          <div class="box box-primary">
            <div class="box-header with-border">
	<input type="hidden" name="mbkd" value="<?php echo $mbkd; ?>" /> 
	<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?php echo $button ?></button>
	<a href="<?php echo site_url('mobil') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
	</div>
              <div class="box-body">
              <div class="col-md-6">
	 <div class="form-group">
            <label for="int">Mbkd <?php echo form_error('mbkd') ?></label>
            <input type="text" class="form-control" name="mbkd" id="mbkd" placeholder="Mbkd" value="<?php echo $mbkd; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">Mbnm <?php echo form_error('mbnm') ?></label>
            <input type="text" class="form-control" name="mbnm" id="mbnm" placeholder="Mbnm" value="<?php echo $mbnm; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">Mbnopol <?php echo form_error('mbnopol') ?></label>
            <input type="text" class="form-control" name="mbnopol" id="mbnopol" placeholder="Mbnopol" value="<?php echo $mbnopol; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">Mbket <?php echo form_error('mbket') ?></label>
            <input type="text" class="form-control" name="mbket" id="mbket" placeholder="Mbket" value="<?php echo $mbket; ?>" />
        </div>
	 <div class="box-footer">
	</div>
      </div>
    </form>
  </section>
</div>