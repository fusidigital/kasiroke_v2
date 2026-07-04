<div class="table-responsive" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Pilih</th>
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
      foreach ($data as $giro_keluar)
      {
        ?>
        <tr>
          <td class="text-center">
            <button type="button" class="btn btn-info btn-xs pilih" >Pilih</button>
          </td>
          <td width="20px"><?php echo ++$start ?></td>
          <td><?php echo $giro_keluar->GiNo ?></td>
          <td><?php echo $giro_keluar->GiRp ?></td>
          <td><?php echo $giro_keluar->GiUsed ?></td>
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
  $('#modal_cari_refgiro button.pilih').click(function() {
    pilih_giro($(this).closest('tr'));
    $('#modal_cari_refgiro').modal('hide');
  });
  $('#modal_cari_refgiro table>tbody>tr').dblclick(function() {
    pilih_giro($(this));
    $('#modal_cari_refgiro').modal('hide');
  });
</script>