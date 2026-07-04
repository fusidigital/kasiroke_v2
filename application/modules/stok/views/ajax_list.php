<?php 
if (cek_akses('aksgh')) {
  $where = "";
}else{
  $where = "AND GdHide='N' ";
}
?>
<div class="slimScrollDiv">
  <div class="table-responsive" style="margin-bottom: 0">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th data="a.PdANo"> Barcode </th>
          <th data="a.PdNm"> Produk </th>
          <th data="MrNm"> Merk </th>
          <th data="total_real"> Total </th>
          <th data="booking" style="background: #ffb407;"> Booking </th>
          <?php 
          $gd = $this->db->query("select * from msgud where GdLock='N' $where")->result();
          foreach ($gd as $row) {
            echo '<th data="'.$row->GdKd.'" style="font-size:12px"> '.$row->GdKd.' </th>';
          }
          ?>
        </tr>
      </thead>
      <tbody>
        <?php if ($stok) { ?>
          <?php   foreach ($stok as $stk): ?>
            <tr ondblclick="show_detail('<?php echo $stk['PdANo'] ?>')">
              <td><?php echo $stk['PdANo']; ?></td>
              <td><?php echo $stk['PdNm']; ?></td>
              <td><?php echo $stk['MrNm']; ?></td>
              <td><?php echo $stk['total_real']; ?></td>
              <td style="background: #ffb407;"><?php echo $stk['booking']; ?></td>
              <?php 
              $gd = $this->db->query("select * from msgud where GdLock='N' $where")->result();
              foreach ($gd as $row) {
                echo '<td>'.$stk[$row->GdKd].'</td>';
              }
              ?>
            </tr>
          <?php endforeach ?>
        <?php }else{?>
         <tr><td colspan="15"><b style="text-align: center;">Stok Produk Kosong</b></td></tr>
       <?php } ?>
     </table>
   </div>
 </div>
 <div class="col-md-8">
  <?php echo $pagination ?>
</div>

<script type="text/javascript">
  $(".table thead th").click(function() {
    $('#kolom1').val($(this).attr("data"));
    getData(0);
  });
</script>