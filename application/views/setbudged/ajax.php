<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
          <tr>
            <th>No</th>
            <th>Kode Perkiraan</th>
            <th>Perkiraan</th>
            <th>Limit</th>
        </tr>
    </thead>
    <tbody><?php
    foreach ($setbudged_data as $setbudged)
    {
        ?>
        <tr ondblclick="show_detail('<?php echo $setbudged->AcpKd ?>')">
         <td width="20px"><?php echo ++$start ?></td>
         <td><?php echo $setbudged->AcpKd ?></td>
         <td><?php echo $setbudged->AcpNm ?></td>
         <td><?php echo $setbudged->Limit ?></td>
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
