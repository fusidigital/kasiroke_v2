  <input readonly type="hidden" name="btn" value="<?php echo $button; ?>" />

  <div class="box box-primary">

   <div class="box-header with-border">

     <?php 

     $locked = ($GdLock=="Y"?"":"display:none;");

     if ($GdLock=="Y") {

      echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";

    } else {

      echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";

    }

    ?>

    <button type="button" id="btnstslock" value="<?php echo $GdLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>

    

  </div>

  <div class="box-body form-horizontal">

    <div class="col-md-6">

      <div class="form-group">

        <label class="col-md-3 control-label text-left">ID Gudang</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control required" name="GdANo" id="GdANo" value="<?php echo $GdANo; ?>" />

        </div>

      </div>

      <div class="form-group">

        <label class="col-md-3 control-label text-left">Kode Gudang</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control required" name="GdKd" id="GdKd" value="<?php echo $GdKd; ?>" />

        </div>

      </div>

      <div class="form-group">

        <label class="col-md-3 control-label text-left">Gudang</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control required" name="GdNm" id="GdNm" value="<?php echo $GdNm; ?>" />

        </div>

      </div>

      <div class="form-group">

        <label class="col-md-3 control-label text-left">Alamat</label>

        <div class="col-md-9">

          <textarea readonly rows="3" class="form-control required" name="GdAlmt" id="GdAlmt"><?php echo $GdAlmt; ?></textarea>

        </div>

      </div>

      <div class="form-group">

        <label class="col-md-3 control-label text-left">Kota</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control required" name="GdKota" id="GdKota" value="<?php echo $GdKota; ?>" />

        </div>

      </div>

      <div class="form-group">

        <label class="col-md-3 control-label text-left">Telpon</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control required" name="GdTelp" id="GdTelp" value="<?php echo $GdTelp; ?>" />

        </div>

      </div>

      <div class="form-group">

        <label class="col-md-3 control-label text-left">Fax</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control required" name="GdFax" id="GdFax" value="<?php echo $GdFax; ?>" />

        </div>

      </div>

      <div class="form-group">

        <label class="col-md-3 control-label text-left">CP</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control required" name="GdCP" id="GdCP" value="<?php echo $GdCP; ?>" />

        </div>

      </div>

      <div class="form-group">

        <label class="col-md-3 control-label text-left">BS</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control required" name="GdBS" id="GdBS" value="<?php echo $GdBS; ?>" />

        </div>

      </div>

      <div class="box-footer">

      </div>

    </div>