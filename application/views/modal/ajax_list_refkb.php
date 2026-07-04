<div class="table-responsive" style="margin-bottom: 0">
    <table class="table table-bordered ">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Pilih</th>
                <th>ID Referensi</th>
                <th>Tanggal</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($data!=null) {
                foreach ($data as $row)
                {
                    ?>
                    <tr>
                        <td width="30px" class="text-center"><?php echo ++$start ?></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-info btn-xs pilih" value="<?php echo $row->id ?>">Pilih</button>
                            <input type="hidden" class="tot_retur" value="<?php echo $row->tot_retur ?>">
                        </td>
                        <td><?php echo $row->id ?></td>
                        <td><?php echo tgl($row->tgl) ?></td>
                        <td class="text-right"><?php echo rp($row->total) ?></td>
                    </tr>
                    <?php
                }
            }

            if (count($data)<=0) {
                ?>
                <tr class="danger"><td colspan="5" class="text-center">Data tidak ditemukan</td></tr>
            <?php } ?>

        </tbody>
    </table>
</div>
<div class="col-md-12">
  <?php echo $pagination ?>
</div>
<script type="text/javascript">
    $('#modal_cari_refkb button.pilih').click(function() {
        pilih_ref($(this).closest('tr'));
        $('#modal_cari_refkb').modal('hide');
    });
    $('#modal_cari_refkb table>tbody>tr').dblclick(function() {
        pilih_ref($(this));
        $('#modal_cari_refkb').modal('hide');
    });
</script>