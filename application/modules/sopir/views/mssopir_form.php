 <div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>Tambah Sopir</h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="Sopir"> Sopir</a></li>
        </ol>
      </section>

<section class="content">
<form action="<?php echo $action; ?>" method="post">
          <div class="box box-primary">
            <div class="box-header with-border">
	<input type="hidden" name="sopkd" value="<?php echo $sopkd; ?>" /> 
	<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?php echo $button ?></button>
	<a href="<?php echo site_url('sopir') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
	</div>
              <div class="box-body">
              <div class="col-md-6">
	 <div class="form-group">
            <label for="int">Sopkd <?php echo form_error('sopkd') ?></label>
            <input type="text" class="form-control" name="sopkd" id="sopkd" placeholder="Sopkd" value="<?php echo $sopkd; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">Sopnm <?php echo form_error('sopnm') ?></label>
            <input type="text" class="form-control" name="sopnm" id="sopnm" placeholder="Sopnm" value="<?php echo $sopnm; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">Sophp <?php echo form_error('sophp') ?></label>
            <input type="text" class="form-control" name="sophp" id="sophp" placeholder="Sophp" value="<?php echo $sophp; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">Sopalmt <?php echo form_error('sopalmt') ?></label>
            <input type="text" class="form-control" name="sopalmt" id="sopalmt" placeholder="Sopalmt" value="<?php echo $sopalmt; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">Soplstupdt <?php echo form_error('soplstupdt') ?></label>
            <input type="text" class="form-control" name="soplstupdt" id="soplstupdt" placeholder="Soplstupdt" value="<?php echo $soplstupdt; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">Sopusr <?php echo form_error('sopusr') ?></label>
            <input type="text" class="form-control" name="sopusr" id="sopusr" placeholder="Sopusr" value="<?php echo $sopusr; ?>" />
        </div>
	 <div class="box-footer">
	</div>
      </div>
    </form>
  </section>
</div>