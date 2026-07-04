<div class="table-responsive">
    <table class="table table-striped table-valign-middle table-bordered table-head-fixed">
        <thead>
        <tr>
        <th>No</th>
        <th>Action</th>
		<th>pdano</th>
		<th>pdnm</th>
		<th>pdnmseo</th>
		<th>jnsano</th>
		<th>ktgano_new</th>
		<th>spano</th>
		<th>mrano</th>
		<th>pdsat</th>
		<th>pdexpired</th>
		<th>pdkw</th>
		<th>pdisi</th>
		<th>pdukrn</th>
		<th>pdwarna</th>
		<th>pdket</th>
		<th>pdlock</th>
		<th>pdlsupd</th>
		<th>pdlsusr</th>
		<th>pdkonsy</th>
		<th>pdjasa</th>
		<th>pdpajak</th>
		<th>pdhrglepas</th>
		<th>pdminstk</th>
		<th>pdformula</th>
		<th>pdnoalter</th>
		<th>pdsodc</th>
		<th>pdol</th>
		<th>pdppn</th>
		<th>pdsmbk</th>
		<th>pdnmalias</th>
		<th>alsnpdlock</th>
		<th>pdrefsuppfoto</th>		
        </tr>
        </thead>
    <tbody><?php
foreach ($cutoff_data as $cutoff) {
    ?>
    <tr ondblclick="show_detail('<?php echo $cutoff->PdANo ?>')">
			<td width="20px"><?php echo ++$start ?></td>
    		<td nowrap>
    			<a onclick="edit('<?php echo $cutoff->PdANo ?>')" class="btn btn-outline-primary btn-xs" href="#"> Edit</a>
    			<a onclick="hapus('<?php echo $cutoff->PdANo ?>')" class="btn btn-outline-danger btn-xs" href="#"> Hapus</a>
    		</td>
			<td><?php echo $cutoff->PdANo ?></td>
			<td><?php echo $cutoff->PdNm ?></td>
			<td><?php echo $cutoff->PdNmSeo ?></td>
			<td><?php echo $cutoff->JnsANo ?></td>
			<td><?php echo $cutoff->ktgano_new ?></td>
			<td><?php echo $cutoff->SpANo ?></td>
			<td><?php echo $cutoff->MrANo ?></td>
			<td><?php echo $cutoff->PdSat ?></td>
			<td><?php echo $cutoff->PdExpired ?></td>
			<td><?php echo $cutoff->PdKw ?></td>
			<td><?php echo $cutoff->PdIsi ?></td>
			<td><?php echo $cutoff->PdUkrn ?></td>
			<td><?php echo $cutoff->PdWarna ?></td>
			<td><?php echo $cutoff->PdKet ?></td>
			<td><?php echo $cutoff->PdLock ?></td>
			<td><?php echo $cutoff->PdLsUpd ?></td>
			<td><?php echo $cutoff->PdLsUsr ?></td>
			<td><?php echo $cutoff->PdKonsy ?></td>
			<td><?php echo $cutoff->PdJasa ?></td>
			<td><?php echo $cutoff->PdPajak ?></td>
			<td><?php echo $cutoff->PdHrgLepas ?></td>
			<td><?php echo $cutoff->PdMinStk ?></td>
			<td><?php echo $cutoff->PdFormula ?></td>
			<td><?php echo $cutoff->PdNoAlter ?></td>
			<td><?php echo $cutoff->PdSODC ?></td>
			<td><?php echo $cutoff->PdOL ?></td>
			<td><?php echo $cutoff->PdPPN ?></td>
			<td><?php echo $cutoff->PdSmbk ?></td>
			<td><?php echo $cutoff->PdNmAlias ?></td>
			<td><?php echo $cutoff->AlsnPdLock ?></td>
			<td><?php echo $cutoff->PdRefSuppFoto ?></td>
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
