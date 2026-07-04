
<div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>
          Data Kontak
        </h1>
        
        <ol class="breadcrumb">
          <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="Kontak">Data Kontak</a></li>
        </ol>
      </section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header">
            <?php echo anchor(site_url('kontak/create'),'<i class="fa fa-user-plus"></i> Tambah Baru', 'class="btn btn-primary"'); ?>
<form action="<?php echo site_url('kontak/index'); ?>" class="form-inline" method="get">
    <div class="box-tools pull-right">
        <div class="input-group input-group-sm" style="width: 250px;">
            <input type="text" placeholder="Search" class="form-control pull-right" name="q" value="<?php echo $q; ?>"> 
                    <div class="input-group-btn">
                    <?php 
                    if ($q <> '')
                    {
                    ?>
                    <a href="<?php echo site_url('kontak'); ?>" class="btn btn-default">Reset</a>
                    <?php
                    }
                    ?>
                    <button class="btn btn-danger" type="submit">Search</button>
                  </div>
                </div>
              </div>
        </form>
        </div>


<div class="box-body table-responsive">
        <?php if ($this->session->userdata('message')!=NULL): ?>
        <div class="alert alert-success alert-dismissible">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times"></i></button>
          <h4><i class="icon fa fa-info-circle"></i> Informasi!</h4>
          <?php echo $this->session->userdata('message') ?>
        </div>
        <?php endif ?>
        <table class="table table-bordered table-responsive">
        <thead>
            <tr>
            <th>No</th>
		<th>Action</th>
		<th>Id Kontak</th>
		<th>Nama</th>
		<th>Email</th>
		<th>Hp</th>
		<th>Alamat</th>
		
            </tr>
            </thead>
            <tbody><?php
            foreach ($kontak_data as $kontak)
            {
            ?>
            <tr>
			<td width="20px"><?php echo ++$start ?></td>
			<td width="110px">
                  <div class="btn-group <?php echo $start>5?"dropup":"" ?>" role="button">
                    <button type="button" class="btn btn-info btn-sm btn-flat dropdown-toggle" data-toggle="dropdown">
                      Action
                      <span class="caret"></span>
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu bg-orange">
                    <li>
				<?php
				echo anchor(site_url('kontak/read/'.$kontak->id_kontak),'<i class="fa fa-eye"></i> Lihat');?>
			</li>
			<li>
				<?php echo anchor(site_url('kontak/update/'.$kontak->id_kontak),'<i class="fa fa-pencil"></i> Edit');?>
			</li>
			<li>
				<?php echo anchor(site_url('kontak/delete/'.$kontak->id_kontak),'<i class="fa fa-trash-o"></i> Hapus','onclick="javasciprt: return confirm(\'Are You Sure ?\')"');?></li>
            </ul>
                </div>
                 </td>
			<td><?php echo $kontak->id_kontak ?></td>
			<td><?php echo $kontak->nama ?></td>
			<td><?php echo $kontak->email ?></td>
			<td><?php echo $kontak->hp ?></td>
			<td><?php echo $kontak->alamat ?></td>
		</tr>
                <?php
            }
            ?>
        </tbody>
        </table>
        </div>
<div class="box-footer clearfix">
    <?php echo $pagination ?>
	</div>
        </div>
    </section>
</div>
