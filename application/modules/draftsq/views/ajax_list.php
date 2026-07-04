<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th data="s.tgl">Waktu</th>
        <th data="s.SaNm">Sales</th>
        <th data="a.SOCsNm">Customer</th>
        <th data="a.SOKet">Keterangan</th>
        <th data="a.status">Status</th>
      </tr>
    </thead>
    <tbody>
      <?php $s=1;
      foreach($dsq_data as $dsq) { 
        switch ($dsq->status) {
          case 1:
          $status = "Menunggu respon sales"; break;
          case 2:
          $status = "Sedang diproses sales"; break;
          case 3:
          $status = "Respon dari sales telah diterima"; break;
          default:
          $status = "Baru"; break;
        }
        ?>
        <tr class="" ondblclick="read(<?= $dsq->seq ?>)">
          <td width="30px" style="text-align: right"><?php echo $s++; ?></td>
          <td style="text-align: center"><?php echo $dsq->tgl ?></td>
          <td><?php echo $dsq->SaNm ?></td>
          <td><?php echo $dsq->SOCsNm ?></td>
          <td><?php echo $dsq->SOKet ?></td>
          <td class="text-center"><?php echo $status ?></td>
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
</div>

