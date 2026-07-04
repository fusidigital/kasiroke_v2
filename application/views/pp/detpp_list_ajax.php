<div class="table-responsive" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="a.PPANo" class="text-center">No</th>
        <th data="a.PPTgl" class="text-center">Tanggal</th>
        <th data="a.PPANo" class="text-center">#</th>
        <th data="b.SaANo" class="text-center">Kode Sales</th>
        <th data="b.SaNm" class="text-center">Nama Sales</th>
        <th data="a.PPKet" class="text-center">Keterangan</th>
        <th data="a.PPKet" class="text-center">Satus</th>
        <th data="a.PPLock" class="text-center">Lock</th>
      </tr>
    </thead>
    <tbody><?php
    if (isset($po_data)) {
      $i=0;
      foreach ($po_data as $row)
        { $i++; 
        $cls = "";
        
      ?>
      <tr ondblclick="show_detail('<?php echo $row->POANo ?>')" class="<?= $cls ?>">
        <td width="20px" class="text-center"><?php echo ++$start ?></td>
        <td class="text-center"><?php echo tgl($row->PPTgl) ?></td>
        <td class="text-center"><a href="#" onclick="show_detail('<?php echo $row->PPANo ?>')"><?php echo $row->PPANo ?></a></td>
        <td class="text-center"><?php echo $row->SaANo ?></td>
        <td><?php echo $row->SaNm ?></td>
        <td><?php echo $row->POKet ?></td>
        <td></td>
        <td class="text-center"><?php echo style_yn($row->POLock) ?></td>
      </tr>
      <?php
    }
  }
  ?>
</tbody>
</table>
</div>

<div class="col-md-12">
  <?php echo $pagination ?>
</div>

<script type="text/javascript">
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });
</script>