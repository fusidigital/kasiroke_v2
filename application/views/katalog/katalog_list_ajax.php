<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Kode Produk</th>
                <th class="text-center">Nama Produk</th>
                <th class="text-center">Jenis</th>
                <th class="text-center">Merk</th>
                <th class="text-center">KW</th>
                <th class="text-center">Isi</th>
                <!-- <th class="text-center">Ukuran</th>  -->
                <!-- <th class="text-center">Min. Stok</th>  -->
                <th class="text-center">Total Stok</th>  
                <th class="text-center">Booking</th> 
                <th class="text-center">Harga Min</th> 
                <th class="text-center">Harga Default</th>
                <!-- <th class="text-center">Status</th>  -->
            </tr>
        </thead>
        <tbody><?php
            foreach ($data as $row)
            {
                ?>
                <tr>
                    <td class="text-center"><?php echo ++$start ?></td>
                    <td class="text-center"><?php echo $row->PdANo ?></td>
                    <td class="text-left"><?php echo $row->PdNm ?></td>
                    <td class="text-left"><?php echo $row->JnsNm ?></td>
                    <td class="text-center"><?php echo $row->MrNm ?></td>
                    <td class="text-center"><?php echo $row->PdKw ?></td>
                    <td class="text-center"><?php echo $row->PdIsi ?></td>
                    <!-- <td class="text-center"><?php echo $row->PdUkrn ?></td> -->
                    <!-- <td class="text-center active"><?php echo $row->PdMinStk ?></td> -->
                    <td class="text-right success"><?php echo $row->total." ".$row->PdSat ?></td>
                    <td class="text-right danger"><?php echo $row->booking ?></td>
                    <td class="text-right success"><?php echo rp($row->harga_min) ?></td>
                    <td class="text-right success"><?php echo rp($row->harga) ?></td>
                    <!-- <td class="text-center"><strong><?php echo $row->status ?></strong></td> -->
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
<?php if (count($data)<5): ?>
    $('.table-responsive').on('show.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "inherit" );
  });

    $('.table-responsive').on('hide.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "auto" );
  });
<?php endif; ?>
</script>