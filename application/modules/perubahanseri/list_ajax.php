<div class="table-responsive" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="s.UsANo" width="20px">No</th>
        <th data="s.UsTgl">Tanggal</th>
        <th data="s.UsANo">#Perubahan</th>
        <th data="f.PdANo">Kode Produk</th>
        <th data="f.PdNm">Nama Produk</th>
        <th data="s.UsANo">Qty</th>
        <th data="s.GdANo1">Gudang Semula</th>
        <th data="s.GdANo2">Gudang Kemudian</th>
        <th data="s.PdSeri1">Seri Semula</th>
        <th data="s.PdSeri2">Seri Kemudian</th>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($data as $row) { ?>
        <tr ondblclick="show_detail('<?php echo $row->UsANo ?>')">
          <td width="30px"><?php echo ++$start ?></td>
          <td><?php echo last_tgl($row->UsLsUpd) ?></td>
          <td><?php echo $row->UsANo ?></td>
          <td><?php echo $row->PdANo ?></td>
          <td><?php echo $row->PdNm ?></td>
          <td><?php echo $row->UsQty ?></td>
          <td><?php echo $row->GdKd ?></td>
          <td><?php echo $row->GdKd2 ?></td>
          <td><?php echo $row->PdSeri1 ?></td>
          <td><?php echo $row->PdSeri2 ?></td>
        </tr>
      <?php } ?>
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