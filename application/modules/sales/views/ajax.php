<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th class="text-center">No</th>
				<th class="text-center">ID Sales</th>
				<th>Nama Sales</th>
                <th class="text-center">NIK</th>
				<th>Alamat</th>
				<th class="text-center">Lock</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($sales_data as $sales)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $sales->SaANo ?>')">
				<td class="text-center"><?php echo ++$start ?></td>
				<td class="text-center"><?php echo $sales->SaANo ?></td>
				<td><?php echo $sales->SaNm ?></td>
				<td class="text-center"><?php echo $sales->SaNIK ?></td>
				<td><?php echo $sales->SaAlmt ?></td>
				<td class="text-center"><?php echo style_yn($sales->SaLock) ?></td>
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
