<div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>Data Kontak</h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="Kontak"> Kontak</a></li>
        </ol>
      </section>

<section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
    
            </div>
        <div class="box-body">
        <table class="table table-responsive">
	    <tr><td width="190px">Id Kontak</td><td><?php echo $id_kontak; ?></td></tr>
	    <tr><td width="190px">Nama</td><td><?php echo $nama; ?></td></tr>
	    <tr><td width="190px">Email</td><td><?php echo $email; ?></td></tr>
	    <tr><td width="190px">Hp</td><td><?php echo $hp; ?></td></tr>
	    <tr><td width="190px">Alamat</td><td><?php echo $alamat; ?></td></tr>
	</table>
<div class="box-footer">
 <a href="<?php echo site_url('kontak') ?>" class="btn btn-danger"> Back</a>
      </div>
       </div>
    </div>
  </section>
</div>