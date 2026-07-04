<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>ID Gudang</th>
				<th>Kode Gudang</th>
				<th>Gudang</th>
				<th>Alamat</th>
				<th>Kota</th>
				<th>Telp</th>
				<th>PIC</th>
				<th>Kunci</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($gudang_data as $gudang)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $gudang->GdANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $gudang->GdANo ?></td>
				<td><?php echo $gudang->GdKd ?></td>
				<td><?php echo $gudang->GdNm ?></td>
				<td><?php echo substr($gudang->GdAlmt, 0,60) ?></td>
				<td><?php echo $gudang->GdKota ?></td>
				<td><?php echo $gudang->GdTelp ?></td>
				<td><?php echo $gudang->GdCP ?></td>
				<td><?php echo $gudang->GdLock ?></td>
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
<script type="text/javascript">
	$(document).on('click', ".btn_set", function() {
		id = $(this).attr("data-id");
		alert(id);
	});
</script>