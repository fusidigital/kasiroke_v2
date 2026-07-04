<div class="table-responsive" >
  <table class="table table-bordered">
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
        <th>Rekening</th>
        <th>Keterangan</th>
        <th>Lock</th>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($giro_keluar_data as $giro_keluar)
      {
        ?>
        <tr ondblclick="show_detail('<?php echo $giro_keluar->GiNo ?>')">
          <td width="20px"><?php echo ++$start ?></td>
            <td><?php echo $giro_keluar->GiNo ?></td>
            <td><?php echo rp($giro_keluar->GiRp) ?></td>
            <td><?php echo rp($giro_keluar->GiUsed) ?></td>
            <td><?php echo $giro_keluar->GiTglTrans ?></td>
            <td><?php echo $giro_keluar->GiTglTmpo ?></td>
            <td><?php echo $giro_keluar->GiTglCair ?></td>
            <td><?php echo $giro_keluar->BnANo ?></td>
            <td><?php echo $giro_keluar->GiNmBank ?></td>
            <td><?php echo $giro_keluar->GiKet ?></td>
            <td><?php echo $giro_keluar->GiLock ?></td>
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

  <script type="text/javascript">

    <?php if (count($giro_keluar_data) < 5): ?>
    $('.table-responsive').on('show.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "inherit" );
    });

    $('.table-responsive').on('hide.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "auto" );
    })
  <?php endif; ?>

</script>