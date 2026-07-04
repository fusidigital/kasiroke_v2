<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>jmano</th>
				<th>djmseq</th>
				<th>acpkd</th>
				<th>dpkd</th>
				<th>djmsaldod</th>
				<th>djmsaldok</th>
				<th>djmket</th>
				
			</tr>
		</thead>
		<tbody><?php
		foreach ($budged_data as $budged)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $budged->JmANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $budged->JmANo ?></td>
				<td><?php echo $budged->DJmSeq ?></td>
				<td><?php echo $budged->AcPKd ?></td>
				<td><?php echo $budged->DpKd ?></td>
				<td><?php echo $budged->DJmSaldoD ?></td>
				<td><?php echo $budged->DJmSaldoK ?></td>
				<td><?php echo $budged->DJmKet ?></td>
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
