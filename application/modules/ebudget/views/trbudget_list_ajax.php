<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Budget #</th>
        <th class="text-center">Periode</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Total Budget</th>
        <th class="text-center">Total Used</th>
      </tr>
    </thead>
    <tbody><?php
    $i=0;
    foreach ($data as $row) {
      $i++; ?>
        <tr ondblclick="show_detail('<?php echo $row->bgano ?>')">
         <td class="text-center"><?php echo ++$start ?></td>
         <td class="text-center"><?php echo $row->bgano ?></td>
         <td class="text-center"><?php echo $row->bgperiode ?></td>
         <td class="text-center"><?php echo $row->bgtgl ?></td>
         <td><?php echo $row->bgket ?></td>
         <td class="text-right"><?php echo rp($row->bgtotal) ?></td>
         <td class="text-right"><?php echo rp($row->bgused) ?></td>
       </tr>
       <?php
     }
     ?>
   </tbody>
 </table>
</div>
<div class="col-sm-12">
  <?php echo $pagination ?>
</div>