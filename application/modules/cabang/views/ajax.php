<div class="table-responsive">
	<table class="table table-striped table-valign-middle table-bordered table-head-fixed">
		<thead>
			<tr>
				<th>No</th>
				<th>Action</th>
				<th>ID</th>
				<th>Cabang</th>
				<th>Prefix</th>
				<th>Nama PT</th>
				<th>Logo</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($blok_data as $blok) {
			?>
			<tr ondblclick="show_detail('<?php echo $blok->id ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td width="50px" nowrap>
					<a onclick="edit('<?php echo $blok->id ?>')" class="btn btn-primary btn-xs" href="#"> Edit</a>
					<a onclick="lock('<?php echo $blok->id ?>')" class="btn btn-danger btn-xs" href="#"> Lock</a>
				</td>
				<td><?php echo $blok->id ?></td>
				<td><?php echo $blok->cabang ?></td>
				<td><?php echo $blok->setchar ?></td>
				<td><?php echo $blok->nama_pt ?></td>
				<td><?php echo $blok->logo ?></td>
			</tr>
			<?php
		}
		?>
	</tbody>
</table>
</div>
<div class="col-md-12">
	<?php echo $pagination ?>
</div>