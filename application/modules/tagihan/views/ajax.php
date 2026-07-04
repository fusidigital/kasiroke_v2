<style>
	th {
		text-align: center;
		vertical-align: middle !important;
	}
</style>
<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th rowspan="2">No</th>
				<th rowspan="2" data-kolom="a.poano">No. PO</th>
				<th rowspan="2" data-kolom="a.spano">Kd Supplier</th>
				<th rowspan="2" data-kolom="c.spnm">Supplier</th>
				<th rowspan="2" data-kolom="a.POTot">Total PO</th>
				<th rowspan="2" data-kolom="a.TtDitagih">Ditagihkan</th>
				<th rowspan="2" data-kolom="c.sptop">TOP</th>
				<th colspan="5" data-kolom="a.poano">Status Approval</th>
				<th rowspan="2" data-kolom="a.tttgl">Last Update</th>
			</tr>
			<tr>
				<th>TAX</th>
				<th>ACC</th>
				<th>MD</th>
				<th>MA</th>
				<th>FIN</th>
				<!-- <th>DIR</th> -->
			</tr>

		</thead>
		<tbody>
			<?php foreach($tagihan as $tt) { ?>
			<tr ondblclick="show_detail('<?php echo $tt->POANo ?>')">
				<td class="text-center"><?php echo ++$start ?></td>
				<td><a href="#" onclick="show_detail('<?php echo $tt->POANo ?>')"><?php echo $tt->POANo ?></a></td>
				<!-- <td><?php echo $tt->POANo ?></td> -->
				<td style="text-align: center;"><?php echo $tt->SpANo ?></td>
				<td><?php echo $tt->SpNm ?></td>
				<td style="text-align: right;"><?php echo rp($tt->POTot) ?></td>
				<td style="text-align: right;"><?php echo rp($tt->TtDitagih) ?></td>
				<td style="text-align: right;"><?php echo $tt->SpTOP." Hari" ?></td>
				<td class="text-center <?= substr($tt->TtAppStsCC,0,1)==1?"success":"danger" ?>"><?php echo $tt->TtAppUsrCC=="" ?"Pending":(substr($tt->TtAppStsCC,0,1)==1?"Approved":"Rejected")." By <b>".$tt->TtAppUsrCC."</b><br>@ ".last_tgl(substr($tt->TtAppStsCC,2,20)) ?></td>
				<td class="text-center <?= substr($tt->TtAppStsACC,0,1)==1?"success":"danger" ?>"><?php echo $tt->TtAppUsrACC=="" ?"Pending":(substr($tt->TtAppStsACC,0,1)==1?"Approved":"Rejected")." By <b>".$tt->TtAppUsrACC."</b><br>@ ".last_tgl(substr($tt->TtAppStsACC,2,20)) ?></td>
				<td class="text-center <?= substr($tt->TtAppStsMD,0,1)==1?"success":"danger" ?>"><?php echo $tt->TtAppUsrMD=="" ?"Pending":(substr($tt->TtAppStsMD,0,1)==1?"Approved":"Rejected")." By <b>".$tt->TtAppUsrMD."</b><br>@ ".last_tgl(substr($tt->TtAppStsMD,2,20)) ?></td>
				<td class="text-center <?= substr($tt->TtAppStsMK,0,1)==1?"success":"danger" ?>"><?php echo $tt->TtAppUsrMK=="" ?"Pending":(substr($tt->TtAppStsMK,0,1)==1?"Approved":"Rejected")." By <b>".$tt->TtAppUsrMK."</b><br>@ ".last_tgl(substr($tt->TtAppStsMK,2,20)) ?></td>
				<td class="text-center <?= substr($tt->TtAppStsFin,0,1)==1?"success":"danger" ?>"><?php echo $tt->TtAppUsrFin=="" ?"Pending":(substr($tt->TtAppStsFin,0,1)==1?"Approved":"Rejected")." By <b>".$tt->TtAppUsrFin."</b><br>@ ".last_tgl(substr($tt->TtAppStsFin,2,20)) ?></td>
				<!-- <td class="text-center <?= substr($tt->TtAppStsDir,0,1)==1?"success":"danger" ?>"><?php echo $tt->TtAppUsrDir=="" ?"Pending":(substr($tt->TtAppStsDir,0,1)==1?"Approved":"Rejected")." By <b>".$tt->TtAppUsrDir."</b><br>@ ".last_tgl(substr($tt->TtAppStsDir,2,20)) ?></td> -->
				<td class="text-center"><?php echo last_tgl($tt->TtTgl) ?></td>
			</tr>
			<?php } ?>
	</tbody>
</table>
</div>

<div class="col-sm-12">
	<?php echo $pagination ?>
</div>

<script>
	$('#tbl_data th').click(function() {
		$('#kolom').val($(this).data('kolom'));
		getData(0);
	})
</script>
