<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>ID neraca</th>
				<th>Kode neraca</th>
				<th>neraca</th>
				<th>Alamat</th>
				<th>Kota</th>
				<th>Telp</th>
				<th>Fax</th>
				<th>CP</th>
				<th>Lock</th>
				<th>GdHide</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($neraca_data as $neraca)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $neraca->GdANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $neraca->GdANo ?></td>
				<td><?php echo $neraca->GdKd ?></td>
				<td><?php echo $neraca->GdNm ?></td>
				<td><?php echo substr($neraca->GdAlmt, 0,60) ?></td>
				<td><?php echo $neraca->GdKota ?></td>
				<td><?php echo $neraca->GdTelp ?></td>
				<td><?php echo $neraca->GdFax ?></td>
				<td><?php echo $neraca->GdCP ?></td>
				<td><?php echo $neraca->GdLock ?></td>
				<td><?php echo $neraca->GdHide ?></td>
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
