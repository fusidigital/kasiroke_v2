<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Tgl Konfirmasi</th>
        <th class="text-center">Mutasi #</th>
        <th class="text-center">Gudang Sumber</th>
        <th class="text-center">Gudang Tujuan</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Sopir</th>
        <th class="text-center">User</th>
      </tr>
    </thead>
    <tbody><?php
    $i=0;
    foreach ($data as $row) {
      $i++; ?>
        <tr ondblclick="show_detail('<?php echo $row->MuANo ?>')">
         <td class="text-center"><?php echo ++$start ?></td>
         <td class="text-center"><?php echo tgl($row->MuTgl) ?></td>
         <td class="text-center"><?php echo tgl($row->MuKonfTgl) ?></td>
         <td class="text-center"><?php echo $row->MuANo ?></td>
         <td><?php echo $row->GdKd1 ?></td>
         <td><?php echo $row->GdKd2 ?></td>
         <td><?php echo $row->MuKet ?></td>
         <td><?php echo $row->MuSopir ?></td>
         <td><?php echo $row->UsrNm ?></td>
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