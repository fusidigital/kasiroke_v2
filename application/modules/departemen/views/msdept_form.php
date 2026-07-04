 <div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>Tambah Departemen</h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="Departemen"> Departemen</a></li>
        </ol>
      </section>

<section class="content">

          <div class="box box-primary">
            <div class="box-header with-border">
    
            </div>
              <div class="box-body">
              <div class="col-md-6">
        <form action="<?php echo $action; ?>" method="post">
	    <div class="form-group">
            <label for="varchar">DpNm <?php echo form_error('DpNm') ?></label>
            <input type="text" class="form-control" name="DpNm" id="DpNm" placeholder="DpNm" value="<?php echo $DpNm; ?>" />
        </div>
	    <div class="form-group">
            <label for="char">DpLock <?php echo form_error('DpLock') ?></label>
            <input type="text" class="form-control" name="DpLock" id="DpLock" placeholder="DpLock" value="<?php echo $DpLock; ?>" />
        </div>
	    <div class="form-group">
            <label for="char">DpLsUpd <?php echo form_error('DpLsUpd') ?></label>
            <input type="text" class="form-control" name="DpLsUpd" id="DpLsUpd" placeholder="DpLsUpd" value="<?php echo $DpLsUpd; ?>" />
        </div>
	    <div class="form-group">
            <label for="char">DpLsUsr <?php echo form_error('DpLsUsr') ?></label>
            <input type="text" class="form-control" name="DpLsUsr" id="DpLsUsr" placeholder="DpLsUsr" value="<?php echo $DpLsUsr; ?>" />
        </div>
	 <div class="box-footer">
	    <input type="hidden" name="DpKd" value="<?php echo $DpKd; ?>" /> 
	    <button type="submit" class="btn btn-primary"><?php echo $button ?></button> 
	    <a href="<?php echo site_url('departemen') ?>" class="btn btn-default">Cancel</a>
	</form>

      </div>
    </div>
  </section>
</div>