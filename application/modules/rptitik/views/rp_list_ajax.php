<div class="table-responsive" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="a.RPANo" class="text-center">No</th>
        <th data="a.RPANo" class="text-center">PO #</th>
        <th data="a.RPTgl" class="text-center">Tanggal</th>
        <th data="d.UsrNm" class="text-center">Sales/Requester</th>
        <th data="a.RPANo" class="text-center">RP #</th>
        <th data="b.SPANo" class="text-center">Kode Supplier</th>
        <th data="b.SPNm" class="text-center">Nama Supplier</th>
        <th data="a.RPTag" class="text-center">Tag</th>
        <th data="c.GdNm" class="text-center">Gudang</th>
        <th data="a.RPAlmt" class="text-center">Alamat</th>
        <th data="a.RPKet" class="text-center">Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php if (isset($po_data)) {
        $i=0;
        foreach ($po_data as $row) { 
          $i++; 
          $warna = '';
          if(isset($row->RPAppTime) && !empty($row->RPAppTime)) {
            switch(substr($row->RPAppTime, 0, 1)) {
              case '2':
              $warna = 'biru';
              break;
              case '1':
              $warna = 'warning';
              break;
              case '0':
              $warna = 'danger';
              break;
            }
          }else{
            if(substr($row->AppTimeAts, 0, 1)=='1' or substr($row->AppTimeAts, 0, 1)=='2'){
              $warna='ungu';
            }
          } 
          $warna = !empty($row->RefPO) ? 'success' : $warna;
          ?>
          <tr ondblclick="show_detail('<?php echo $row->RPANo ?>')" class="<?=$warna?>" >
            <td width="20px" class="text-center"><?php echo ++$start ?></td>
            <td class="text-center"><?php echo "<a href='".base_url('potitik?q='.str_replace("/","_", $row->RefPO))."' target='_blank'>".$row->RefPO."</a>" ?></td>
            <td class="text-center"><?php echo tgl($row->RPTgl) ?></td>
            <td class="text-center"><?php echo $row->SaNm ?></td>
            <td class="text-center"><a href="#" onclick="show_detail('<?php echo $row->RPANo ?>')"><?php echo $row->RPANo ?></a></td>
            <td class="text-center"><?php echo $row->SpANo ?></td>
            <td><?php echo $row->SpNm ?></td>
            <td><?php echo $row->RPTag ?></td>
            <td class="text-center"><?php echo $row->GdKd ?></td>
            <td><?php echo $row->RPAlmt ?></td>
            <td><?php echo $row->RPKet ?></td>
          </tr>
        <?php }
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
