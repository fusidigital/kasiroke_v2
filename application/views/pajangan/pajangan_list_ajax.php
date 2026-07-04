<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Detail</th>
                <th class="text-center">Nomor SO</th>
                <th class="text-center">SO Pjg</th>
                <th class="text-center">Tgl Final</th>
                <th class="text-center">Tanggal</th>
                <th class="text-center">POS</th>
                <th class="text-center">Tipe</th>
                <th class="text-center">Sales</th>
                <th class="text-center">Customer</th>
                <!-- <th class="text-center">Keterangan</th> -->
                <th class="text-center">Total</th>
                <th class="text-center">Sisa Bayar</th>
                <th class="text-center">Pajangan</th>
                <th class="text-center">Diinput Oleh</th>
            </tr>
        </thead>
        <tbody><?php
            if (count($data)<=0) {
            ?>
            <tr class="danger">
            <td class="text-center" colspan='13' style="padding: 10px;"><strong><i class="fa fa-warning"></i> Belum ada data yang masuk ke server pajak</strong></td>
            </tr>
            <?php
            }

            foreach ($data as $row)
            { ?>
                <tr>
                    <td class="text-center"><?php echo ++$start ?></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-primary btn-sm btn-lg" data-toggle="modal" data-target="#myModal_<?php echo $start ?>">Detail</button>
                        <script type="text/javascript">
                            var site = "<?php echo base_url() ?>";
                            $('#myModal_<?php echo $start ?>').on('show.bs.modal', function (e) {
                                so = $($(this).closest('tr').find('td.soano')[0]).text();
                                mdl = $(this);
                                $.ajax({
                                  url: site+"pajangan/get_detail",
                                  type: "post",
                                  data: {'SOANo':so}
                                })
                                .done(function (data){
                                    $($(mdl).find('table.tabel-detail tbody')[0]).html(data);
                                })
                                .fail(function (jqXHR, textStatus, errorThrown){
                                  console.log(jqXHR.responseText);
                                });
                                $.ajax({
                                  url: site+"pajangan/get_pembayaran",
                                  type: "post",
                                  data: {'SOANo':so}
                                })
                                .done(function (data){
                                    $($(mdl).find('table.tabel-bayar tbody')[0]).html(data);
                                })
                                .fail(function (jqXHR, textStatus, errorThrown){
                                  console.log(jqXHR.responseText);
                                });
                            });
                        </script>
                        <div class="modal fade" id="myModal_<?php echo $start ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel_<?php echo $start ?>">
                          <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title" id="myModalLabel_<?php echo $start ?>">Detail SO# <?php echo $row->SOANo ?></h4>
                              </div>
                              <div class="modal-body">
                                <div class="row" style="margin: 0">
                                <div class="col-sm-6">
                                <div class="form form-horizontal">
                                    <div class="form-group">
                                        <label class="control-label col-sm-4 text-left">Sales</label>
                                        <div class="col-sm-8">
                                          <input readonly type="text" class="form-control input-sm" value="<?php echo $row->SaNm ?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-sm-4 text-left">Customer</label>
                                        <div class="col-sm-8">
                                          <input readonly type="text" class="form-control input-sm" value="<?php echo $row->CsNm ?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-sm-4 text-left">Keterangan</label>
                                        <div class="col-sm-8">
                                          <textarea readonly type="text" class="form-control input-sm" ><?php echo $row->SOKet ?></textarea> 
                                        </div>
                                    </div>
                                </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="col-sm-10 col-sm-offset-2">
                                        <div class="form-group text-left">
                                            <label>TOTAL RP <?php echo $row->SOTglFnlz!=''?'(Sudah Finalized)':'' ?>:</label>
                                            <input type="text" class="form-control input-lg text-right" readonly value="<?php echo rp($row->SOValue) ?>" style="font-size: 28px">
                                        </div>
                                    </div>
                                    <div class="form form-horizontal">
                                        <div class="form-group">
                                            <label class="control-label col-sm-5">Tebayar : </label>
                                            <div class="col-sm-7">
                                              <input readonly type="text" class="form-control text-right" value="<?php echo rp($row->SOTotByr) ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-sm-5">Sisa : </label>
                                            <div class="col-sm-7">
                                              <input readonly type="text" class="form-control text-right" value="<?php echo rp($row->SOValue-$row->SOTotByr) ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </div>
                                <div class="nav-tabs-custom">
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li role="presentation" class="active"><a href="#tab_produk_<?php echo $start ?>" aria-controls="tab_produk_<?php echo $start ?>" role="tab" data-toggle="tab">Produk</a></li>
                                        <li role="presentation"><a href="#tab_bayar_<?php echo $start ?>" aria-controls="tab_bayar_<?php echo $start ?>" role="tab" data-toggle="tab">Pembayaran</a></li>
                                    </ul>

                                    <div class="tab-content" style="background: #d60c0e; padding: 2px;">
                                        <div role="tabpanel" class="tab-pane active" id="tab_produk_<?php echo $start ?>">
                                            <table class="table table-bordered tabel-detail" style="margin: 0">
                                                <thead>
                                                <tr>
                                                    <th class="text-center">NO</th>
                                                    <th class="text-center">FML</th>
                                                    <th class="text-center">No. Produk</th>
                                                    <th class="text-center">Nama Produk</th>
                                                    <th class="text-center">Merk</th>
                                                    <th class="text-center">Satuan</th>
                                                    <th class="text-center">Seri</th>
                                                    <th class="text-center">Nett</th>
                                                    <th class="text-center">QTY</th>
                                                    <th class="text-center">Total</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    <tr><td class="text-center" colspan="11"><i class="fa fa-circle-o-notch fa-spin "></i> Loading...</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div role="tabpanel" class="tab-pane" id="tab_bayar_<?php echo $start ?>">
                                            <table class="table table-bordered tabel-bayar" style="margin: 0">
                                                <thead>
                                                <tr>
                                                    <th class="text-center">Tipe</th>
                                                    <th class="text-center">Keterangan</th>
                                                    <th class="text-center">Bayar</th>
                                                    <th class="text-center">Kembali</th>
                                                    <th class="text-center">Biaya (%)</th>
                                                    <th class="text-center">Biaya (Rp)</th>
                                                    <th class="text-center">TOTAL</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    <tr><td class="text-center" colspan="7"><i class="fa fa-circle-o-notch fa-spin "></i> Loading...</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-success pjgn-mdl yes" value="yes" <?php echo $row->sts_pajangan=='N'?'style="display: none;"':""; ?>>Unset Pajangan</button>
                                <button type="button" class="btn btn-danger pjgn-mdl no" value="no" <?php echo $row->sts_pajangan=='Y'?'style="display: none;"':""; ?>>Set Pajangan</button>
                                <button type="button" class="btn btn-default pjgn-mdl-loading" style="display: none;"><i class="fa fa-circle-o-notch fa-spin"></i> Loading...</button> 
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              </div>
                            </div>
                          </div>
                        </div>
                    </td>
                    <td class="text-center soano"><?php echo $row->SOANo ?></td>
                    <td class="text-center sopjk"><?php echo $row->so_pjk ?></td>
                    <td class="text-center"><?php echo $row->SOTglFnlz ?></td>
                    <td class="text-center"><?php echo $row->SOTgl ?></td>
                    <td class="text-center"><?php echo $row->SOPOS ?></td>
                    <td class="text-center"><?php echo $row->SOTipe ?></td>
                    <td class="text-left"><?php echo $row->SaNm ?></td>
                    <td class="text-left"><?php echo $row->CsNm ?></td>
                    <!-- <td class="text-left"><?php echo $row->SOKet ?></td> -->
                    <td class="text-right"><?php echo rp($row->SOValue) ?></td>
                    <td class="text-right"><?php echo rp($row->SOValue-$row->SOTotByr) ?></td>
                    <td class="text-center info" >
                        <button type="button" class="btn btn-success btn-xs pjgn yes" value="yes" <?php echo $row->sts_pajangan=='N'?'style="display: none;"':""; ?>><i class="fa fa-check"></i> Ya</button>
                        <button type="button" class="btn btn-danger btn-xs pjgn no" value="no" <?php echo $row->sts_pajangan=='Y'?'style="display: none;"':""; ?>><i class="fa fa-times"></i> Tidak</button>
                        <i class="fa fa-circle-o-notch pjgn-loading fa-spin " style="display: none;"></i>
                    </td>
                    <td class="text-center info by" ><?php echo $row->UsrNm ?></td>
                </tr>
                <!-- detail so -->
                <tr class="collapse" id="collapseExample"><td></td>
                    <td colspan="11" style="padding: 10px">
                        
                    </td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>

<div class="col-md-12">
    <?php if (count($data)<=0): ?>
    <div class="pagination"><li class="active"><a>Total Record: 0</a></li></div>
    <?php endif ?>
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

    $('.pagination>li>a').click(function() {
        refresh_persen(); 
    });

    var site = "<?php echo base_url() ?>";
    $('.pjgn').click(function() {
        p = $(this).val();
        so = $($(this).closest('tr').find('td.soano')[0]).text();
        pjg = $(this);
        $.ajax({
          url: site+"pajangan/set_pajangan",
          type: "post",
          data: {'SOANo':so,'sts':p},
          beforeSend: function(){
            $(pjg).hide();
            $(pjg).closest('tr').find('.pjgn-mdl.'+p).hide();
            $(pjg).closest('tr').find('.pjgn-mdl-loading').show();
            $(pjg).closest('td').find('.pjgn-loading').show();
            $('.pjgn').attr('disabled',true);
          }
        })
        .done(function (data){
            $(pjg).closest('td').find('.pjgn-loading').hide();
            $(pjg).closest('tr').find('.pjgn-mdl-loading').hide();
            if (data.trim()!="no") {
                $(pjg).closest('tr').find('.pjgn-mdl.yes').show();
                $(pjg).closest('td').find('.pjgn.yes').show();
                ex = data.split('|');
                $($(pjg).closest('tr').find('td.sopjk')[0]).text(ex[0]);
                $($(pjg).closest('tr').find('td.by')[0]).text(ex[1]);
            } else {
                $(pjg).closest('tr').find('.pjgn-mdl.no').show();
                $(pjg).closest('td').find('.pjgn.no').show();
                $($(pjg).closest('tr').find('td.by')[0]).text("");
            }
            $('.pjgn').removeAttr('disabled');
            refresh_persen();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.log(jqXHR.responseText);
        });
    });

    $('.pjgn-mdl').click(function() {
        p = $(this).val();
        so = $($(this).closest('tr').find('td.soano')[0]).text();
        pjg = $(this);
        $.ajax({
          url: site+"pajangan/set_pajangan",
          type: "post",
          data: {'SOANo':so,'sts':p},
          beforeSend: function(){
            $(pjg).hide();
            $(pjg).closest('tr').find('.pjgn.'+p).hide();
            $(pjg).closest('.modal-footer').find('.pjgn-mdl-loading').show();
            $(pjg).closest('tr').find('.pjgn-loading').show();
            $('.pjgn').attr('disabled',true);
          }
        })
        .done(function (data){
            $(pjg).closest('.modal-footer').find('.pjgn-mdl-loading').hide();
            $(pjg).closest('tr').find('.pjgn-loading').hide();
            if (data.trim()!="no") {
                $(pjg).closest('.modal-footer').find('.pjgn-mdl.yes').show();
                $(pjg).closest('tr').find('.pjgn.yes').show();
                ex = data.split('|');
                $($(pjg).closest('tr').find('td.sopjk')[0]).text(ex[0]);
                $($(pjg).closest('tr').find('td.by')[0]).text(ex[1]);
            } else {
                $(pjg).closest('.modal-footer').find('.pjgn-mdl.no').show();
                $(pjg).closest('tr').find('.pjgn.no').show();
                $($(pjg).closest('tr').find('td.by')[0]).text("");
            }
            $('.pjgn').removeAttr('disabled');
            refresh_persen();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.log(jqXHR.responseText);
        });
    });

</script>