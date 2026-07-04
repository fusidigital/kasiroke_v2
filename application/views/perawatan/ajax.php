<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
        <tr>
        <th>No</th>
		<th>setano</th>
		<th>setchar</th>
		<th>setket</th>
		
        </tr>
        </thead>
    <tbody><?php
foreach ($perawatan_data as $perawatan)
{
    ?>
    <tr ondblclick="show_detail('<?php echo $perawatan->setano ?>')">
			<td width="20px"><?php echo ++$start ?></td>
			<td><?php echo $perawatan->setano ?></td>
			<td><?php echo $perawatan->setchar ?></td>
			<td><?php echo $perawatan->setket ?></td>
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
