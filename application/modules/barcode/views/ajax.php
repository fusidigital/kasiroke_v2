<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>No</th>
		<th>Id</th>
		<th>Versi</th>
		<th>Label</th>
		<th>Print Harga</th>
		<th>Jenis Harga</th>
		<th>Tgl Promosi</th>
		<th>Harga Member</th>
		<th>Merk Pd</th>
		<th>Jml Print</th>
		<th>Lastuser</th>
		<th>Lastupdate</th>
		<th>Cetakan</th>
		
        </tr>
        </thead>
    <tbody><?php
foreach ($barcode_data as $barcode)
{
    ?>
    <tr ondblclick="show_detail('<?php echo $barcode->id ?>')">
			<td width="20px"><?php echo ++$start ?></td>
			<td><?php echo $barcode->id ?></td>
			<td><?php echo $barcode->versi ?></td>
			<td><?php echo $barcode->label ?></td>
			<td><?php echo $barcode->print_harga ?></td>
			<td><?php echo $barcode->jenis_harga ?></td>
			<td><?php echo $barcode->tgl_promosi ?></td>
			<td><?php echo $barcode->harga_member ?></td>
			<td><?php echo $barcode->merk_pd ?></td>
			<td><?php echo $barcode->jml_print ?></td>
			<td><?php echo $barcode->UsrNm ?></td>
			<td><?php echo last_tgl($barcode->lastupdate) ?></td>
			<td><?php echo $barcode->cetakan ?></td>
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
