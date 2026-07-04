<div class="table-responsive">
<table class="table table-bordered table-responsive">
  <thead>
    <tr>
      <th class="text-center">Tanggal</th>
      <th class="text-center">Ref.</th>
      <th class="text-center">Referensi #</th>
      <th class="text-center">Total</th>
      <th class="text-center">Kode Supplier</th>
      <th class="text-center">Nama Supplier</th>
      <th class="text-center">No Invoice</th>
      <th class="text-center">Keterangan</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $i=0;
    foreach ($bl_data as $bl)  { $i++; ?>
        <tr ondblclick="show_detail('<?php echo $bl->BLANo ?>')">
          <td class="text-center"><?php echo ($bl->BLTgl) ?></td>
          <td class="text-center"><?php echo $bl->BLJnsRef ?></td>
          <td class="text-center"><?php echo $bl->BLANo ?></td>
          <td class="text-right"><?php echo rp($bl->BLTotal) ?></td>
          <td class="text-center"><?php echo $bl->SpANo ?></td>
          <td><?php echo $bl->SpNm ?></td>
          <td><?php echo $bl->BLInvoice ?></td>
          <td><?php echo $bl->BLKet ?></td>
        </tr>
        <?php  } ?>
  </tbody>
</table>
</div>
 <div class="col-md-8">
  <?php echo $pagination ?>
</div>