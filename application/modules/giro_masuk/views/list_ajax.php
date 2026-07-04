<div class="table-responsive">
  <table class="table table-bordered table-responsive">
    <thead>
      <tr>
        <th>No</th>
        <th>GiNo</th>
        <th>Nominal</th>
        <th>Digunakan</th>
        <th>Tanggal Transaksi</th>
        <th>Tanggal Jatuh Tempo</th>
        <th>Tanggal Cair</th>
        <th>kode Bank</th>
        <th>Bank</th>
        <th>No. Rekening</th>
        <th>Keterangan</th>
        <th>Lock</th>
        
      </tr>
    </thead>
    <tbody><?php
      foreach ($giro_masuk_data as $giro_masuk)
      {
        ?>
        <tr ondblclick="show_detail('<?php echo $giro_masuk->GiNo ?>')">
         <td width="20px"><?php echo ++$start ?></td>
          <td><?php echo $giro_masuk->GiNo ?></td>
          <td><?php echo $giro_masuk->GiRp ?></td>
          <td><?php echo $giro_masuk->GiUsed ?></td>
          <td><?php echo $giro_masuk->GiTglTrans ?></td>
          <td><?php echo $giro_masuk->GiTglTmpo ?></td>
          <td><?php echo $giro_masuk->GiTglCair ?></td>
          <td><?php echo $giro_masuk->BnANo ?></td>
          <td><?php echo $giro_masuk->BnNm ?></td>
          <td><?php echo $giro_masuk->BnRek ?></td>
          <td><?php echo $giro_masuk->GiKet ?></td>
          <td><?php echo $giro_masuk->GiLock ?></td>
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