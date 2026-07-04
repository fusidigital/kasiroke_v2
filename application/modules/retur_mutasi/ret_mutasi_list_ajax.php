<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Tgl Konfirmasi</th>
        <th class="text-center">Retur Mutasi #</th>
        <th class="text-center">Gudang Sumber</th>
        <th class="text-center">Gudang Tujuan</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Sopir</th>
        <th class="text-center">User</th>
      </tr>
    </thead>
    <tbody>
      <?php $i=0; foreach ($data as $row) {
        $i++; ?>
        <tr ondblclick="show_detail('<?= $row->RtMuANo ?>')">
          <td class="text-center"><?= ++$start ?></td>
          <td class="text-center"><?= tgl($row->RtMuTgl) ?></td>
          <td class="text-center"><?= tgl($row->RtMuKonfTgl) ?></td>
          <td class="text-center"><?= $row->RtMuANo ?></td>
          <td><?= $row->GdKd1 ?></td>
          <td><?= $row->GdKd2 ?></td>
          <td><?= $row->RtMuKet ?></td>
          <td><?= $row->RtMuSopir ?></td>
          <td><?= $row->UsrNm ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<div class="col-sm-12">
  <?php echo $pagination ?>
</div>