<div class="table-responsive">

  <table class="table table-bordered">

    <thead>

      <tr>

        <th data="a.SOANo">No</th>
        <th data="a.SOANo">Pelunasan</th>
        <th data="a.SOANo">Cabang</th>
        <th data="a.SOANo">Bayar</th>
        <th data="a.SOTgl">Tanggal</th>
        <th data="a.SOANo">SO</th>
        <th data="a.SOCsNm">Customer</th>
        <th data="a.SOValue">Total</th>
        <th data="(a.SOValue-a.SOTotByr)">Sisa Bayar</th>
        <th data="(a.SOValue-a.SOTotByr)">Ter Bayar</th>
        <th data="a.SOAlmt">Alamat</th>
        <th data="s.SaNm">Sales</th>
        <th data="a.SOUsr">Kasir</th>
        <th data="p.TgANo">Chanel</th>
        <th data="a.SOKet">Keterangan</th>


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

       if ($so->SOTglFnlz!="") {

         $final="success";

       }

        if ($so->SOValue<=$so->SOTotByr) {

         $lunas=" red";

       }

       ?>

       <tr ondblclick="read('<?php echo str_replace("/","_",$so->SOANo) ?>')">

         <td width="30px"><?php echo ++$start ?></td>
         <td>
          <input type="checkbox" id="checkAll">
         </td>
         <td><?php echo $so->id_cabang ?></td>
         <td><a href="#" style="color:<?= $lunas?>"onclick="read('<?php echo str_replace("/","_",$so->SOANo) ?>')">Bayar</a></td>

         <td><?php echo tgl($so->SOTgl) ?></td>

         <td class="<?php echo $lunas ?>"><a href="#" style="color:<?= $lunas?>"onclick="read('<?php echo str_replace("/","_",$so->SOANo) ?>')"><?php echo $so->inv ?></a></td>

         <td><?php echo $so->SOCsNm ?></td>


         <td class="text-right"><?php echo rp($so->SOValue) ?></td>

         <td class="text-right"><?php echo $sisa ?></td>
         <td class="text-right"><?php echo rp($so->SOTotByr) ?></td>

         <td><?php echo $so->SOAlmt ?></td>

         <td><?php echo $so->sanm_all ?></td>

         <td><?php echo $so->kasir ?></td>

         <td><?= $so->TgNm ?></td>
         <td><?php echo $so->SOKet ?></td>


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