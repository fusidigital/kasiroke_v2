<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
        <tr>
        <th>No</th>
        <th>Kode Mobil</th>
        <th>Nama Mobil</th>
        <th>No. Plat</th>
        <th>Keterangan</th>
		
        </tr>
        </thead>
    <tbody><?php
foreach ($mobil_data as $mobil)
{
    ?>
    <tr ondblclick="show_detail('<?php echo $mobil->mbkd ?>')">
			<td width="20px"><?php echo ++$start ?></td>
			<td><?php echo $mobil->mbkd ?></td>
			<td><?php echo $mobil->mbnm ?></td>
			<td><?php echo $mobil->mbnopol ?></td>
			<td><?php echo $mobil->mbket ?></td>
		</tr>
    <?php
}
?>
    </tbody>
</table>
</div>

  <div class="col-md-8">
    <?php echo $pagination ?>
  </div>
