 <div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>Tambah Kontak</h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="Kontak"> Kontak</a></li>
    </ol>
  </section>

  <section class="content">
    <form action="<?php echo $action; ?>" method="post">
      <div class="box box-primary">
        <div class="box-header with-border">
         <input type="hidden" name="id_kontak" value="<?php echo $id_kontak; ?>" /> 
         <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?php echo $button ?></button>
         <a href="<?php echo site_url('kontak') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
       </div>
       <div class="box-body">
        <div class="col-md-6">

          <input type="hidden" class="form-control" name="id_kontak" id="id_kontak" placeholder="Id Kontak" value="<?php echo $id_kontak; ?>" />

          <div class="form-group">
            <label for="varchar">Nama <?php echo form_error('nama') ?></label>
            <input type="text" class="form-control" name="nama" id="nama" placeholder="Nama" value="<?php echo $nama; ?>" />
          </div>
          <div class="form-group">
            <label for="varchar">Email <?php echo form_error('email') ?></label>
            <input type="text" class="form-control" name="email" id="email" placeholder="Email" value="<?php echo $email; ?>" />
          </div>
          <div class="form-group">
            <label for="varchar">Hp <?php echo form_error('hp') ?></label>
            <input type="text" class="form-control" name="hp" id="hp" placeholder="Hp" value="<?php echo $hp; ?>" />
          </div>
          <div class="form-group">
            <label for="alamat">Alamat <?php echo form_error('alamat') ?></label>
            <textarea class="form-control" rows="3" name="alamat" id="alamat" placeholder="Alamat"><?php echo $alamat; ?></textarea>
          </div>
          <div class="box-footer">
          </div>
        </div>
      </form>
    </section>
  </div>