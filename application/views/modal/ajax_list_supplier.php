<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Pilih</th>
                <th>No</th>
                <th>Kode Supplier</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Telp</th>
                <th>Fax</th>
                <th>CP</th>
                <th>Email</th>
                <th>Bank</th>
                <th>Ket</th>
                <th>NPWP</th>
                <th>Lock</th>
                <th>.</th>
                <th>PKP</th>
                <th>TOP</th>
                <th>Limit</th>
            </tr>
        </thead>
        <tbody><?php
        foreach ($suplier_data as $suplier)
        {
            ?>
            <tr>
              <td class="text-center">
                <button type="button" class="btn btn-info btn-xs pilih" >Pilih</button>
            </td>
            <td width="20px"><?php echo ++$start ?></td>
            <td><?php echo $suplier->SpANo ?></td>
            <td><?php echo $suplier->SpNm ?></td>
            <td><?php echo $suplier->SpAlmt ?></td>
            <td><?php echo $suplier->SpKota ?></td>
            <td><?php echo $suplier->SpTelp ?></td>
            <td><?php echo $suplier->SpFax ?></td>
            <td><?php echo $suplier->SpCP ?></td>
            <td><?php echo $suplier->SpEmail ?></td>
            <td><?php echo $suplier->SpBank ?></td>
            <td><?php echo $suplier->SpKet ?></td>
            <td><?php echo $suplier->SpNPWP ?></td>
            <td><?php echo $suplier->SpLock ?></td>
            <td><?php echo $suplier->SpKonsy ?></td>
            <td><?php echo $suplier->SpPKP ?></td>
            <td><?php echo $suplier->SpTOP ?></td>
            <td><?php echo $suplier->SpLimitPOBulanan ?></td>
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
    $('#modal_cari_supp button.pilih').click(function() {
        pilih($(this).closest('tr'));
        $('#modal_cari_supp').modal('hide');
    });
    $('#modal_cari_supp table>tbody>tr').dblclick(function() {
        pilih($(this));
        $('#modal_cari_supp').modal('hide');
    });
</script>