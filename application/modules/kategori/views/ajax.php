<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <th>No</th>
            <th>Kode Kategori</th>
            <th>Kategori</th>
            <th>Lock</th>
            <th>Target Margin %</th>
        </tr>
    </thead>
    <tbody><?php
    foreach ($kategori_data as $kategori)
    {
        ?>
        <tr ondblclick="show_detail('<?php echo $kategori->KtgANo ?>')">
         <td width="20px"><?php echo ++$start ?></td>
         <td><?php echo $kategori->KtgANo ?></td>
         <td><?php echo $kategori->KtgNm ?></td>
         <td><?php echo $kategori->KtgLock ?></td>
         <td><?php echo $kategori->Bonus ?></td>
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
