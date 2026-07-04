<div class="table-responsive" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th width="20px">No</th>
        <th>Tanggal</th>
        <th>Penyesuaian</th>
        <th>Gudang</th>
        <th>Nama Gudang</th>
        <th>Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($data as $row)  { ?>
        <tr ondblclick="show_detail('<?php echo $row->PyANo ?>')">
          <td><?php echo ++$start ?></td>
          <td><?php echo $row->PyTgl ?></td>
          <td><?php echo $row->PyANo ?></td>
          <td><?php echo $row->GdKd ?></td>
          <td><?php echo $row->GdNm ?></td>
          <td><?php echo $row->PyKet ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<div class="col-md-8">
  <?php echo $pagination ?>
</div>