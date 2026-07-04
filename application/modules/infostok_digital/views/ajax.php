<div class="table-responsive">
    <table class="table table-striped table-valign-middle table-bordered table-head-fixed">
        <thead>
        <tr>
        <th>No</th>
        <th>Action</th>
		<th>pdano</th>
		<th>pdseri</th>
		<th>gdano</th>
		<th>qty</th>
		<th>rak</th>
		<th>blok</th>		
        </tr>
        </thead>
    <tbody><?php
foreach ($infostok_digital_data as $infostok_digital) {
    ?>
    <tr ondblclick="show_detail('<?php echo $infostok_digital->PdANo ?>')">
			<td width="20px"><?php echo ++$start ?></td>
    		<td nowrap>
    			<a onclick="edit('<?php echo $infostok_digital->PdANo ?>')" class="btn btn-outline-primary btn-xs" href="#"> Edit</a>
    			<a onclick="hapus('<?php echo $infostok_digital->PdANo ?>')" class="btn btn-outline-danger btn-xs" href="#"> Hapus</a>
    		</td>
			<td><?php echo $infostok_digital->PdANo ?></td>
			<td><?php echo $infostok_digital->PdSeri ?></td>
			<td><?php echo $infostok_digital->GdANo ?></td>
			<td><?php echo $infostok_digital->Qty ?></td>
			<td><?php echo $infostok_digital->Rak ?></td>
			<td><?php echo $infostok_digital->Blok ?></td>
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
