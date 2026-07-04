<style>
  th, .c { text-align: center; }
  .r { text-align: center; }
</style>
<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Cabang</th>
        <th>Tanggal</th>
        <th>#Jurnal</th>
        <th>Voucher</th>
        <th>Tag</th>
        <th>Debet</th>
        <th>Kredit</th>
        <th>Keterangan</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody><?php
    foreach ($kkdata as $row)
    {
      ?>
      <tr ondblclick="show_detail('<?php echo $row->JmANo ?>')" class="<?=$row->JmApprTgl=='00000000'?'danger':'success'?>">
        <td width="20px"><?php echo ++$start ?></td>
        <td class="c"><?php echo $row->id_cabang ?></td>
        <td class="c"><?php echo tgl($row->JmTgl) ?></td>
        <td class="c"><?php echo $row->JmANo ?></td>
        <td class="c"><?php echo $row->JmVouc ?></td>
        <td class="c"><?php echo $row->JmTag ?></td>
        <td class="r"><?php echo rp($row->DJmSaldoD) ?></td>
        <td class="r"><?php echo rp($row->DJmSaldoK) ?></td>
        <td><?php echo $row->JmKet ?></td>
        <td class="c" >
          <?php if($row->JmApprTgl=='00000000') { 
            echo 'Pending';
          } else {
            echo 'Approved by <b>'.$row->UsrNm.'</b><br>@ '.last_tgl($row->JmApprTgl);
          }?>
        </td>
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