    <div class="form-horizontal">
      <div class="box box-primary">
        <div class="box-body">
          <div class="row" style="margin: 0">
            <div class="col-sm-6">
              <div class="form-group">
                <label class="col-sm-2 control-label text-left">#Booking</label>
                <div class="col-sm-10">
                  <input readonly type="text" class="form-control input-sm" name="BoANo" id="BoANo" value="<?php echo $BoANo; ?>" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-2 control-label text-left">Tanggal</label>
                <div class="col-sm-3">
                  <input readonly type="text" class="form-control input-sm date" name="BoTgl" id="BoTgl" value="<?php echo $BoTgl==''?date('d/m/Y'):$BoTgl; ?>" />
                </div>
                <label class="col-sm-3 control-label text-left">Tanggal Expired</label>
                <div class="col-sm-4">
                  <input readonly type="text" class="form-control input-sm date" name="BoTglExp" id="BoTglExp" value="<?php echo $BoTglExp==''?date('d/m/Y'):$BoTglExp; ?>" />
                </div>
              </div>
            </div>          
            <div class="col-sm-6">
              <div class="form-group">
                <label class="col-sm-2 control-label text-left">Keterangan</label>
                <div class="col-sm-10">
                  <textarea readonly class="form-control input-sm" name="BoKet" rows="3" id="BoKet"><?php echo $BoKet; ?></textarea>
                  <span class="label label-warning"><?php echo $BoStsExp; ?></span>
                </div>
              </div>
            </div>
          </div>

          <div class="nav-tabs-custom no-margin">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Info Produk</a></li>
            </ul>
            <div class="tab-content bg">
              <div class="tab-pane active" id="tab1">
                <div class="form-horizontal" style="margin: -15px;
                padding: 15px;
                background-color: #eeeeee;
                margin-bottom: 0;
                box-shadow: 0px 5px 10px -7px black;
                border-radius: 9px 9px 0 0;">
                <div class="form-group no-margin">
                  <label class="col-sm-1 control-label text-left">Referensi SO</label>
                  <div class="form-group no-margin">
                    <div class="input-group">
                      <input type="search" class="form-control input-sm" name="so" id="so" placeholder="Ketik Nomor SO" readonly value="<?= $SOANo ?>" />
                      <div class="input-group-btn" style="width: 50px">
                        <input type="text" name="sotipe" class="form-control input-sm" readonly id="sotipe" value="<?= $SOTipe ?>">
                      </div>
                      <div class="input-group-btn" style="width: 100px">
                        <input type="text" name="sotgl" class="form-control input-sm" readonly id="sotgl" value="<?= $SOTgl ?>">
                      </div>
                      <div class="input-group-btn" style="width: 300px">
                        <input type="text" name="csnm" class="form-control input-sm" readonly id="csnm" value="<?= $SOCsNm ?>">
                      </div>
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#so').val().replace('/','_'),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="panel-action" style="
              width: 40px;
              display: block;
              background: #eee;
              padding: 4px;
              float: left;
              border-radius: 10px;
              box-shadow: 0px 6px 10px -7px black;
              margin-top: 15px; margin-right: 5px">
              <button disabled type="button" id="btn_dnew" class="btn btn-default btn-block btn-sm" title="Tambah Baru"><i class="fa fa-plus-circle"></i></button>
              <button type="button" disabled id="btn_dsave" class="btn btn-success btn-block btn-sm" title="Simpan"><i class="fa fa-check"></i></button>
            </div>
            <div class="panel-input" style="float: left; width: calc(100% - 45px);">
            <input type="hidden" name="pdfml" id="pdfml" value="N">
            <input type="hidden" name="inseq" id="inseq" value="0">
            <input type="hidden" name="inqty_lama" id="inqty_lama" value="0">
            <input type="hidden" name="inlepas_lama" id="inlepas_lama" value="0">
            <div class="form-group" style="margin-top: 20px">
              <div class="input-group">
                <span class="input-group-addon"><b>Produk :</b></span>
                <input type="text" readonly class="form-control input-sm" name="produk" id="produk" placeholder="Ketik Barcode/Nama Min 2 digit"/>
                <div class="input-group-btn" style="width: 550px;">
                  <input type="text" readonly class="form-control input-sm" name="namaproduk" id="namaproduk" />
                </div>
                <div class="input-group-btn" style="width: 200px;">
                  <input type="text" readonly class="form-control input-sm" name="merk" id="merk" />
                </div>
                <div class="input-group-btn" style="width: 100px;">
                  <input type="text" readonly class="form-control input-sm" name="satuan" id="satuan" />
                </div>
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>

              <div class="form-group">  
                <div class="input-group">  
                    <span class="input-group-addon"><b>Seri :</b></span>
                    <input type="text" readonly class="form-control input-sm capital" name="pdseri" id="pdseri"/>
                    <span class="input-group-addon"><b>Booking :</b></span>
                    <input readonly placeholder="Qty" min="1" type="number" class="form-control input-sm" name="DBoQty" id="DBoQty"  value="" />
                    <span class="input-group-addon"><b>Sudah Lepas Booking :</b></span>
                    <input readonly placeholder="Lepas" type="number" class="form-control input-sm" name="lepas" id="lepas"  value="0" />
                </div>
              </div>
              </div>

              <div class="table-responsive" style="margin-top: 5px">
                <table class="table table-bordered " id="tbl_produk">
                  <thead>
                    <tr>
                      <th class="text-center">No</th>
                      <th class="text-center">Kode Produk</th>
                      <th>Nama Produk</th>
                      <th>Merk</th>
                      <th>Satuan</th>
                      <th>Seri</th>
                      <th class="text-center">Booking</th>
                      <th class="text-center">Sudah Lepas</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>
            <!-- end tab -->
          </div>
        </div>
      </div>
      <div class="box-footer">
        <i>Akses Terakhir : <b><?php echo $user; ?></b> Pada <b><?php echo last_tgl($BoLsUpd); ?></b></i>
      </div>
    </div>

    <script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>

    <script type='text/javascript'>
      var site = "<?php echo site_url();?>";
      var ket ="i";
      var seq = 0;
      $(document).ready(function() {
        uppercase();
        $(window).keydown(function(event){
          if(event.keyCode == 13) {
            event.preventDefault();
            return false;
          }
        });
        jQuery('input.capital').keyup(function() {
          $(this).val($(this).val().toUpperCase());
        });
        $("input.date").datepicker({
          format: 'dd/mm/yyyy',
          autoclose: true,
          forceParse: true,
          Default: true,
          pickDate: true,
          todayHighlight: true,
        });
        $('textarea').keydown(function(event){
          if (event.keyCode == 13) {
            event.preventDefault();
            var s = $(this).val();
            $(this).val(s+"\n");
          }
        });

        tampil_pd();
      });

      function reset_pd() {
        $('#produk').val('');
        $('#DBoQty').val('0');
        $('#pdseri').val('');
        $('#namaproduk').val('');
        $('#merk').val('');
        $('#satuan').val('');
        $('#lepas').val('0');
      }

      function read_detail(a){
        ket = "u";
        tr = $(a).closest('tr');
        $('tbody>tr').removeClass("info");
        $(tr).addClass("info");
        pdano = $($(tr).find("td")[1]).text();
        pdnm  = $($(tr).find("td")[2]).text();
        pdmr  = $($(tr).find("td")[3]).text();
        pdst = $($(tr).find("td")[4]).text();
        qty   = $($(tr).find("td")[6]).text();
        pdsr = $($(tr).find("td")[5]).text();
        lepas = $($(tr).find(".lepas")).text();
        $("#produk").val(pdano);
        $("#namaproduk").val(pdnm);
        $("#merk").val(pdmr);
        $("#satuan").val(pdst);
        $("#pdseri").val(pdsr);
        $("#DBoQty").val(qty);
        $("#inqty_lama").val(qty);
        $("#lepas").val(lepas);      
      }

      function tampil_pd() {
        BoANo = $('#BoANo').val();
        $.ajax({
          url: site+"booking/get_produk/read",
          type: "post",
          data: {'BoANo':BoANo}
        })
        .done(function(data){
          $("#tbl_produk tbody").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
        });
      }
    </script>
