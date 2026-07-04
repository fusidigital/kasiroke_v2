<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Seeting Harga#</th>
        <th>Tanggal Buat</th>
        <th>Tanggal Rencana</th>
        <th>Tanggal Realisasi</th>
        <th>Keterangan</th>
        <th>Lock</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($sethrg_data as $sethrg){
        ?>
        <tr ondblclick="show_detail('<?php echo $sethrg->SHANo ?>')">
         <td width="20px"><?php echo ++$start ?></td>
         <td><a href="#" onclick="show_detail('<?php echo $sethrg->SHANo ?>')"><?php echo $sethrg->SHANo ?></a></td>
         <td><?php echo tgl($sethrg->SHTgl) ?></td>
         <td><?php echo tgl($sethrg->SHTglRnc) ?></td>
         <td><?php echo last_tgl($sethrg->ESHLsUpd) ?></td>
         <td><?php echo $sethrg->SHKet ?></td>
         <td><?php echo $sethrg->SHLock ?></td>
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
