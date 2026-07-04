<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="t.BoANo">No</th>
        <th data="t.BoANo">#Booking</th>
        <th data="t.SOANo">Referensi SO</th>
        <th data="t.BoTgl">Tgl Booking</th>
        <th data="t.BoTglExp">Expired</th>
        <th data="t.BoKet">Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (isset($booking_data)) {
        $i=0;
        foreach ($booking_data as $booking)
          { $i++;
            ?>
            <tr ondblclick="show_detail('<?php echo $booking->BoANo ?>')">
             <td width="30px"><?php echo ++$start ?></td>
             <td><?php echo $booking->BoANo ?></td>
             <td><a href="<?php echo site_url('so?q=').$booking->SOANo ?>" target='_blank'><?php echo $booking->SOANo ?></a></td>
             <td><?php echo tgl($booking->BoTgl) ?></td>
             <td><?php echo tgl($booking->BoTglExp) ?></td>
             <td><?php echo $booking->BoKet ?></td>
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