 <div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>Tambah User</h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="User"> User</a></li>
        </ol>
      </section>

<section class="content">
<form action="<?php echo $action; ?>" method="post">
          <div class="box box-primary">
            <div class="box-header with-border">
	<input type="hidden" name="user_id" value="<?php echo $user_id; ?>" /> 
	<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?php echo $button ?></button>
	<a href="<?php echo site_url('user') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
	</div>
              <div class="box-body">
              <div class="col-md-6">
	 <div class="form-group">
            <label for="int">User Id <?php echo form_error('user_id') ?></label>
            <input type="text" class="form-control" name="user_id" id="user_id" placeholder="User Id" value="<?php echo $user_id; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">User Username <?php echo form_error('user_username') ?></label>
            <input type="text" class="form-control" name="user_username" id="user_username" placeholder="User Username" value="<?php echo $user_username; ?>" />
        </div>
	 <div class="form-group">
            <label for="longtext">User Fullname <?php echo form_error('user_fullname') ?></label>
            <input type="text" class="form-control" name="user_fullname" id="user_fullname" placeholder="User Fullname" value="<?php echo $user_fullname; ?>" />
        </div>
	 <div class="form-group">
            <label for="longtext">User Password <?php echo form_error('user_password') ?></label>
            <input type="text" class="form-control" name="user_password" id="user_password" placeholder="User Password" value="<?php echo $user_password; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">User Photo <?php echo form_error('user_photo') ?></label>
            <input type="text" class="form-control" name="user_photo" id="user_photo" placeholder="User Photo" value="<?php echo $user_photo; ?>" />
        </div>
	 <div class="form-group">
            <label for="varchar">User Phone <?php echo form_error('user_phone') ?></label>
            <input type="text" class="form-control" name="user_phone" id="user_phone" placeholder="User Phone" value="<?php echo $user_phone; ?>" />
        </div>
	    <div class="form-group">
            <label for="user_address">User Address <?php echo form_error('user_address') ?></label>
            <textarea class="form-control" rows="3" name="user_address" id="user_address" placeholder="User Address"><?php echo $user_address; ?></textarea>
        </div>
	 <div class="form-group">
            <label for="varchar">User Email <?php echo form_error('user_email') ?></label>
            <input type="text" class="form-control" name="user_email" id="user_email" placeholder="User Email" value="<?php echo $user_email; ?>" />
        </div>
	 <div class="form-group">
            <label for="datetime">User Date Created <?php echo form_error('user_date_created') ?></label>
            <input type="text" class="form-control" name="user_date_created" id="user_date_created" placeholder="User Date Created" value="<?php echo $user_date_created; ?>" />
        </div>
	 <div class="form-group">
            <label for="datetime">User Last Updated <?php echo form_error('user_last_updated') ?></label>
            <input type="text" class="form-control" name="user_last_updated" id="user_last_updated" placeholder="User Last Updated" value="<?php echo $user_last_updated; ?>" />
        </div>
	 <div class="form-group">
            <label for="longtext">User Log <?php echo form_error('user_log') ?></label>
            <input type="text" class="form-control" name="user_log" id="user_log" placeholder="User Log" value="<?php echo $user_log; ?>" />
        </div>
	 <div class="box-footer">
	</div>
      </div>
    </form>
  </section>
</div>