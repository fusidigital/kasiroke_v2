<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Kode Merek</th>
        <th>Merek</th>
        <th>Merk Lock</th>
      </tr>
    </thead>
    <tbody><?php
    foreach ($merek_data as $merek)
    {
      ?>
      <tr ondblclick="show_detail('<?php echo $merek->MrANo ?>')">
        <td width="30px"><?php echo ++$start ?></td>
        <td><?php echo $merek->MrANo ?></td>
        <td><?php echo $merek->MrNm ?></td>
        <td><?php echo $merek->MrLock ?></td>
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