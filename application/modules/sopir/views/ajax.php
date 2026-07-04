<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>No</th>
            <th>Kode Sopir</th>
            <th>Nama Sopir</th>
            <th>No. HP</th>
            <th>Alamat</th>
            <th>User ID</th>
            <th>Password</th>
		
        </tr>
        </thead>
    <tbody><?php
foreach ($sopir_data as $sopir)
{
    ?>
    <tr ondblclick="show_detail('<?php echo $sopir->sopkd ?>')">
			<td width="20px"><?php echo ++$start ?></td>
			<td><?php echo $sopir->sopkd ?></td>
			<td><?php echo $sopir->sopnm ?></td>
			<td><?php echo $sopir->sophp ?></td>
			<td><?php echo $sopir->sopalmt ?></td>
			<td><?php echo $sopir->sopusr ?></td>
			<td><?php echo str_repeat("*", strlen($sopir->sopasswd)) ?></td>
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
