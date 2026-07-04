
<div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>
         Transaksi Pencairan Giro
        </h1>
        
        <ol class="breadcrumb">
          <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="Pencarian_giro">Pencairan Giro</a></li>
        </ol>
      </section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header">
            <?php echo anchor(site_url('pencarian_giro/create'),'<i class="fa fa-user-plus"></i> Tambah Baru', 'class="btn btn-primary"'); ?>
<form action="<?php echo site_url('pencarian_giro/index'); ?>" class="form-inline" method="get">
    <div class="box-tools pull-right">
        <div class="input-group input-group-sm" style="width: 250px;">
            <input type="text" placeholder="Search" class="form-control pull-right" name="q" value="<?php echo $q; ?>"> 
                    <div class="input-group-btn">
                    <?php 
                    if ($q <> '')
                    {
                    ?>
                    <a href="<?php echo site_url('pencarian_giro'); ?>" class="btn btn-default">Reset</a>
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
		<th>GiNo</th>
		<th>GiJns</th>
		<th>GiNmBank</th>
		<th>BnANo</th>
		<th>GiTglTrans</th>
		<th>GiTglTmpo</th>
		<th>GiTglCair</th>
		<th>GiKet</th>
		<th>GiRp</th>
		<th>GiUsed</th>
		<th>GiCekInt</th>
		<th>GiLock</th>
		<th>GiLsUpd</th>
		<th>GiLsUsr</th>
		<th>GiPrint</th>
		
            </tr>
            </thead>
            <tbody><?php
            foreach ($pencarian_giro_data as $pencarian_giro)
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
				echo anchor(site_url('pencarian_giro/read/'.$pencarian_giro->GiNo),'<i class="fa fa-eye"></i> Lihat');?>
			</li>
			<li>
				<?php echo anchor(site_url('pencarian_giro/update/'.$pencarian_giro->GiNo),'<i class="fa fa-pencil"></i> Edit');?>
			</li>
			<li>
				<?php echo anchor(site_url('pencarian_giro/delete/'.$pencarian_giro->GiNo),'<i class="fa fa-trash-o"></i> Hapus','onclick="javasciprt: return confirm(\'Are You Sure ?\')"');?></li>
            </ul>
                </div>
                 </td>
			<td><?php echo $pencarian_giro->GiNo ?></td>
			<td><?php echo $pencarian_giro->GiJns ?></td>
			<td><?php echo $pencarian_giro->GiNmBank ?></td>
			<td><?php echo $pencarian_giro->BnANo ?></td>
			<td><?php echo $pencarian_giro->GiTglTrans ?></td>
			<td><?php echo $pencarian_giro->GiTglTmpo ?></td>
			<td><?php echo $pencarian_giro->GiTglCair ?></td>
			<td><?php echo $pencarian_giro->GiKet ?></td>
			<td><?php echo $pencarian_giro->GiRp ?></td>
			<td><?php echo $pencarian_giro->GiUsed ?></td>
			<td><?php echo $pencarian_giro->GiCekInt ?></td>
			<td><?php echo $pencarian_giro->GiLock ?></td>
			<td><?php echo $pencarian_giro->GiLsUpd ?></td>
			<td><?php echo $pencarian_giro->GiLsUsr ?></td>
			<td><?php echo $pencarian_giro->GiPrint ?></td>
		</tr>
                <?php
            }
            ?>
        </tbody>
        </table>
        </div>
<div class="box-footer clearfix">
    <?php echo $pagination ?>
    <a href="#" class="btn btn-default">Total Record : <?php echo $total_rows ?></a>
	</div>
        </div>
    </section>
</div>
