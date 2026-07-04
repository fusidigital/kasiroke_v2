<form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  
  <div class="box box-primary">
    <div class="box-body form-horizontal">
      <div class="col-md-6">

        <div class="form-group">
          <label class="col-md-3 control-label">Cabang</label>
          <div class="col-md-9">
            <input type="text" required class="form-control" name="cabang" id="cabang" value="<?php echo $cabang; ?>" />
            <input type="hidden" class="form-control" name="id_cabang" id="id_cabang" value="<?php echo $id_cabang; ?>" />
          </div>
        </div>
        <?php if ($button=="Simpan"): ?>
          <div class="form-group">
            <label class="col-md-3 control-label">Prefix Kode</label>
            <div class="col-md-9">
              <input type="text" required class="form-control" name="prefix" id="prefix"
              value="<?php echo $prefix; ?>" maxlength="2"
              oninput="this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '');" />

            </div>
          </div>
        <?php endif ?>

        <div class="form-group">
          <label class="col-md-3 control-label">Logo</label>
          <div class="col-md-9">
            <input type="file" class="form-control" name="logo" id="logo" />
          </div>
        </div>

        <div class="form-group">
          <label class="col-md-3 control-label">Nama PT Cabang</label>
          <div class="col-md-9">
            <input type="text" required class="form-control" name="nama_pt" id="nama_pt" value="<?php echo $nama_pt; ?>" />
          </div>
        </div>

        <div class="form-group">
          <label class="col-md-3 control-label">Alamat Cabang</label>
          <div class="col-md-9">
            <input type="text" required class="form-control" name="alamat_cabang" id="alamat_cabang" value="<?php echo $alamat_cabang; ?>" />
          </div>
        </div>

      </div>
    </div>
  </div>
</form>
