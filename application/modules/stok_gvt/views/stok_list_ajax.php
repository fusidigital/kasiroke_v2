<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Kode Produk</th>
                <th class="text-center">Nama Produk</th>
                <th class="text-center">Seri</th>
                <th class="text-center">Stok GVT</th> 
                <th class="text-center">Jumlah SO</th> 
                <th class="text-center">Detail</th> 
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
                <td class="text-center"><?php echo $row->PdSeri ?></td>
                <td class="text-center"><?= $row->gvt ?></td>
                <td class="text-center"><?= $row->qty ?></td>
                <td class="text-center">
                    <button class="btn btn-xs btn-success" onclick=""><i class="fa fa-refresh"></i> Detail SO</button>
                    <button class="btn btn-xs btn-primary" onclick="perbaiki('<?= $row->PdANo ?>','<?= $row->PdSeri ?>','<?= $row->gvt ?>','<?= $row->qty ?>');"><i class="fa fa-refresh"></i> Perbaiki</button>
                </td>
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

<div class="modal fade bs-example-modal-sm" id="modalperbaiki" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi</h4>
    </div>
    <div class="modal-body">
        <p>Perbaikan Stok GVT Barcode = <strong><span id="pdano"></span></strong></p>
        <p>Seri = <strong><span id="seri"></span></strong></p><hr>
        <p>GVT = <strong><span id="jmlgvt"></span></strong></p>
        <p>Jumlah SO = <strong><span id="jmlso"></span></strong></p>
        <p class="text-right">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-success" onclick="action_perbaikan()"><i class="fa fa-check"></i> Perbaiki</button>
      </p>
  </div>
</div>
</div>
</div>


<script type="text/javascript">
    function perbaiki(pdano,pdseri,jmlgvt,jmlso) {
        $("#modalperbaiki").modal("show");
        $("#modalperbaiki #pdano").text(pdano);
        $("#modalperbaiki #seri").text(pdseri);
        $("#modalperbaiki #jmlgvt").text(jmlgvt);
        $("#modalperbaiki #jmlso").text(jmlso);
    }
    function action_perbaikan() {
        pdano = $("#modalperbaiki #pdano").text();
        pdseri = $("#modalperbaiki #seri").text();
        jmlgvt = $("#modalperbaiki #jmlgvt").text();
        jmlso = $("#modalperbaiki #jmlso").text();
        $.ajax({
            url: "<?= base_url() ?>stok_gvt/action_perbaikan",
            type: "post",
            data: {'pdano':pdano, 'pdseri':pdseri, 'jmlgvt':jmlgvt, 'jmlso':jmlso}
        })
        .done(function (data){
            $('#modalperbaiki').modal('hide');
            if (data.trim()=="OK") {
              showMsg('Informasi','Data Stok <strong>'+pdano+'</strong> berhasil diperbaiki');
          } else if(data.trim()=="notfound"){
              showMsg("Peringatan","Data tidak ditemukan");
          }
      })
        .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR.responseText);
        });
    }
</script>