<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th style="text-align: center;">No</th>
				<th style="text-align: center;">Tanggal</th>
				<th style="text-align: center;">Supplier</th>
				<th style="text-align: center;">Via</th>
				<th style="text-align: center;">Total</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($nf_data as $nf) { ?>
				<tr ondblclick="show_detail('<?=$nf->NFANo?>')">
					<td width="20px"><?php echo ++$start ?></td>
					<td style="text-align: center;"><?=$nf->NFTgl?></td>
					<td><?=$nf->SpNm?></td>
					<td style="text-align: center;"><?=$nf->NFVia?></td>
					<td style="text-align: right;"><?=rp($nf->total)?></td>
				</tr>
			<?php } ?>
		</tbody>
	</table>
</div>

<div class="col-md-8">
	<?php echo $pagination ?>
</div>
