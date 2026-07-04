<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <th data="a.UsrGrpANo">No</th>
      <th data="a.UsrGrpANo">Kode Group</th>
      <th data="a.UsrGrpNm">Nama Group</th>
      <th data="a.UsrGrpKet">Keterangan Group</th>
      <th data="a.UsrGrpLock">Locked</th>
    </thead>
    <tbody>
      <?php
      foreach ($data as $row)
      {
        ?>
        <tr ondblclick="show_detail('<?php echo $row->UsrGrpANo ?>')">
         <td width="20px"><?php echo ++$start ?></td>
         <td><?php echo $row->UsrGrpANo ?></td>
         <td><?php echo $row->UsrGrpNm ?></td>
         <td><?php echo $row->UsrGrpKet ?></td>
         <td><?php echo $row->UsrGrpLock ?></td>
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
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });
</script>