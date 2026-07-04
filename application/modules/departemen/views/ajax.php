<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
        <tr>
        <th>No</th>
		<th>dpkd</th>
		<th>dpnm</th>
		<th>dplock</th>
		<th>dplsupd</th>
		<th>dplsusr</th>
		
        </tr>
        </thead>
    <tbody><?php
foreach ($departemen_data as $departemen)
{
    ?>
    <tr ondblclick="show_detail('<?php echo $departemen->DpKd ?>')">
			<td width="20px"><?php echo ++$start ?></td>
			<td><?php echo $departemen->DpKd ?></td>
			<td><?php echo $departemen->DpNm ?></td>
			<td><?php echo $departemen->DpLock ?></td>
			<td><?php echo $departemen->DpLsUpd ?></td>
			<td><?php echo $departemen->DpLsUsr ?></td>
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
