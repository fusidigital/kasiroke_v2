
<div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>
          Maaster Data Departemen
        </h1>
        
        <ol class="breadcrumb">
          <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="Departemen">Data Departemen</a></li>
        </ol>
      </section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header">
            <?php echo anchor(site_url('departemen/create'),'<i class="fa fa-user-plus"></i> Tambah Baru', 'class="btn btn-primary"'); ?>

<form action="<?php echo site_url('departemen/index'); ?>" class="form-inline" method="get">
    <div class="box-tools pull-right">
        <div class="input-group input-group-sm" style="width: 250px;">
            <input type="text" placeholder="Search" class="form-control pull-right" name="q" value="<?php echo $q; ?>"> 
                    <div class="input-group-btn">
                    <?php 
                    if ($q <> '')
                    {
                    ?>
                    <a href="<?php echo site_url('departemen'); ?>" class="btn btn-default">Reset</a>
                    <?php
                    }
                    ?>
                    <button class="btn btn-danger" type="submit">Search</button>
                  </div>
                </div>
              </div>
            </div>
        </form>
<?php echo $this->session->userdata('message') <> '' ? $this->session->userdata('message') : ''; ?>

<div class="box-body table-responsive">
        <table class="table table-bordered table-responsive">
        <thead>
            <tr>
            <th>No</th>
		<th>DpNm</th>
		<th>DpLock</th>
		<th>DpLsUpd</th>
		<th>DpLsUsr</th>
		<th style="max-width: 175px; min-width: 175px">Action</th>
            </tr>
            </thead>
            <tbody><?php
            foreach ($departemen_data as $departemen)
            {
            ?>
            <tr>
			<td width="20px"><?php echo ++$start ?></td>
			<td><?php echo $departemen->DpNm ?></td>
			<td><?php echo $departemen->DpLock ?></td>
			<td><?php echo $departemen->DpLsUpd ?></td>
			<td><?php echo $departemen->DpLsUsr ?></td>
			<td>
				<?php 
				echo anchor(site_url('departemen/read/'.$departemen->DpKd),'<i class="fa fa-eye"></i> Lihat','class="btn btn-primary btn-xs"');
				 echo anchor(site_url('departemen/update/'.$departemen->DpKd),'<i class="fa fa-pencil"></i> Edit','class="btn btn-success btn-xs"'); 
				 echo anchor(site_url('departemen/delete/'.$departemen->DpKd),'<i class="fa fa-trash-o"></i> Hapus','class="btn btn-danger btn-xs"','onclick="return confirm_delete();"'); 
				?>
			</td>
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
    </div>
    </section>
    </section>
    </div>
