<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="a.SOANo">No</th>
        <th data="a.RefSO">No. SO</th>
        <th data="a.SOTipe">Tipe</th>
        <th data="a.SOTgl">Tanggal</th>
        <th data="a.SOANo">SQ</th>
        <th data="a.SOKet">Keterangan</th>
        <th data="s.SaNm">Sales</th>
        <th data="a.SOValue">Total</th>
        <th data="a.SOCsNm">Customer</th>
        <th data="a.SOAlmt">Alamat</th>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($so_data as $so)
      {
        if ($so->SOValue<=$so->SOTotByr) {
          $sisa = '0';
        }else{
         $sisa = rp($so->SOValue-$so->SOTotByr);
       }
       $final="";$lunas="";
       if ($so->RefSO!="") {
         $final="success";
       }
        if ($so->SOValue<=$so->SOTotByr) {
         $lunas=" red";
       }
       ?>
       <tr class="<?php echo $final ?>" ondblclick="read('<?php echo str_replace("/","_",$so->SOANo) ?>')">
         <td width="30px"><?php echo ++$start ?></td>
         <td><?php echo "<a href='".base_url('so?q='.$so->RefSO)."' target='_blank'>".$so->RefSO."</a>" ?></td>
         <td class="text-center"><?php echo $so->SOTipe ?></td>
         <td><?php echo ($so->SOTgl) ?></td>
         <td class="<?php echo $lunas ?>"><?php echo $so->SOANo ?></td>
         <td><?php echo $so->SOKet ?></td>
         <td><?php echo $so->sanm_all ?></td>
         <td class="text-right"><?php echo rp($so->SOValue) ?></td>
         <td><?php echo $so->SOCsNm ?></td>
         <td><?php echo $so->SOAlmt ?></td>
       </tr>
       <?php
     }
     ?>
   </tbody>
 </table>
</div>

<div class="col-md-12">
  <?php echo $pagination ?>
</div>
</div>

<script type="text/javascript">
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });

  $(document).ready(function($) {
    $(".tr-click").dblclick(function() {
      window.location = $(this).data("href");
    });
  });
  
  <?php if (count($so_data)<5): ?>
    $('.table-responsive').on('show.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "inherit" );
    });

    $('.table-responsive').on('hide.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "auto" );
    })
  <?php endif; ?>

</script>