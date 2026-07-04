<?php 
if (cek_akses('aksgh')) {
  $where = "";
}else{
  $where = "AND GdHide='N' ";
}
?>
<div class="box-header with-border">
  <b id="ket"><?php echo $PdNm; ?>  |   Merk : <?php echo $merk; ?> </b>
</div>
<table class="table table-bordered" id="tbl_produk">
  <thead>
    <tr>
      <th> Seri </th>
      <th> Total </th>
      <th style="background: #ffb407;"> Booking </th>
      <?php 
      $gd = $this->db->query("select * from msgud where GdLock='N' $where")->result();
      foreach ($gd as $row) {
        echo '<th> '.$row->GdKd.' </th>';
      }
      ?>
    </tr>
  </thead>
  <tbody>
    <?php if ($stok) { ?>
      <?php   foreach ($stok as $stk): ?>
        <tr>
          <td><?php echo $stk['PdSeri']; ?></td>
          <td><?php echo $stk['total_real']; ?></td>
          <td><?php echo $stk['booking']; ?></td>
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
 </tbody>
</table>