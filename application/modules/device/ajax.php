<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>ID Device</th>
				<th>Type</th>
				<th>Nama</th>
				<th>Merk</th>
				<th>Seri</th>
				<th>IMEI</th>
				<th>SN SQ</th>
				<th>Status</th>
				<th>Counter</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($device_data as $device)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $device->DvcANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $device->DvcANo ?></td>
				<td><?php echo $device->DvcType ?></td>
				<td><?php echo $device->DvcNm ?></td>
				<td><?php echo $device->DvcMerk ?></td>
				<td><?php echo $device->DvcSeri ?></td>
				<td><?php echo $device->DvcImei ?></td>
				<td><?php echo $device->DvcSN ?></td>
				<td><?php echo $device->DvcSts ?></td>
				<td><?php echo $device->DvcCounter ?></td>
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
