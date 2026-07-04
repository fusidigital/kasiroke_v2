  <form method="POST" action="<?php echo site_url('blrefpo/create_action') ?>">

    <div class="box box-primary">

      <div class="box-header">

        <input type="hidden" name="btn" value="<?php echo $button ?>" />

        <div class="box-body">

          <section class="col-md-4">

            <div class="form-group col-md-12">

              <label for="char">Referensi#</label>

              <div class="input-group">

                <div class="input-group-btn">

                  <button type="button" onclick="referensi()" class="btn btn-sm btn-danger"><i class="fa fa-search"></i></button>

                </div>

                <input type="text" class="form-control input-sm" name="BLANo" <?php echo $button=="Update"?"readonly":"" ?> required id="BLANo" placeholder="Nomor PO Referensi" value="<?php echo $BLANo ?>" readonly />

                <div class="input-group-btn">

                  <button type="button" onclick="javascript:window.open('<?php echo site_url("bmrefpo") ?>?q='+$('#BLANo').val().replace('/','_'),'_blank');" class="btn btn-sm btn-default" title="Link PO / Purchase Order"><i class="fa fa-link"></i></button>

                </div>

              </div>

            </div>

            <div class="form-group">

              <div class="col-md-12">

                <label class="control-label">Keterangan</label>

                <div class="input-group">

                  <div class="input-group-btn" style="min-width:120px">

                    <textarea class="form-control input-sm " name="BLKet" rows="4" id="BLKet"><?php echo $BLKet ?></textarea>

                  </div>

                </div>

              </div>

            </div>

          </section>

          <section class="col-md-4">

            <div class="form-group">

              <label for="char">Tanggal BL</label>

              <input type="text" class="form-control input-sm date" required name="bl_tgl" id="bl_tgl" placeholder="Tanggal" value="<?php echo $BLTgl ?>" readonly />

            </div>

            <div class="form-group">

              <label for="char">No. Invoice</label>

              <input type="text" class="form-control input-sm" required name="invoice" id="invoice" placeholder="No Invoice" value="<?php echo $BLInvoice ?>" />

            </div>

          </section>

          <section class="col-md-4">

            <div class="form-group">

              <label for="char">Kontra Bon</label>

              <div class="input-group">

                <input type="text" class="form-control input-sm" readonly name="sts_kb" id="sts_kb" value="<?php echo $sts_kb ?>" />

                <div class="input-group-btn">

                  <button type="button" class="btn btn-sm btn-default" onclick=""><i class="fa fa-link"></i></button>

                </div>

              </div>

            </div>

            <div class="form-group">

              <label for="char">Total</label>

              <input type="text" class="form-control input-sm input-sm text-right" readonly name="total" id="total" value="0" />

            </div>

          </section>



          <div class="nav-tabs-custom col-md-12" id="po_tab">

            <ul class="nav nav-tabs">

              <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Referensi PO</a></li>

              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>

            </ul>

            <div class="tab-content">

              <!-- /.tab-pane -->

              <div class="tab-pane" id="tab1">

                <div class="row">

                  <div class="col-md-6">

                    <legend>Informasi Referensi PO</legend>

                    <div class="form-horizontal">

                      <div class="form-group">

                        <label class="control-label col-sm-3 text-left">Ref PO</label>

                        <div class="col-sm-9">

                          <div class="input-group">

                            <input readonly type="text" name="POANo" id="POANo" class="form-control input-sm" value="<?php echo $POANo;?>">

                            <div class="input-group-btn">

                              <button type="button" class="btn btn-sm btn-default" onclick="javascript:window.open('<?php echo site_url("po") ?>?q='+$('#POANo').val().replace('/','_'),'_blank');"><i class="fa fa-link"></i></button>

                            </div>

                          </div>

                        </div>

                      </div>

                      <div class="form-group">

                        <label class="control-label col-sm-3 text-left">.: </label>

                        <div class="col-sm-9">

                          <div class="input-inline">

                            <input type="text" name="konsi" id="pokonsi" value="<?php echo $POKonsi ?>" class="form-control input-sm" readonly>

                          </div>

                        </div>

                      </div>

                      <div class="form-group">

                        <label class="control-label col-sm-3 text-left">Tanggal PO</label>

                        <div class="col-sm-9">

                          <div class="input-inline">

                            <input readonly type="text" name="tglpo" id="tglpo" class="form-control input-sm" value="<?php echo $POTgl;?>">

                          </div>

                        </div>

                      </div>

                      <div class="form-group">

                        <label class="control-label col-sm-3 text-left">Supplier</label>

                        <div class="col-sm-9">

                          <div class="input-group" style="width:100%">

                            <div class="input-group-btn" style="width:20%">

                              <input readonly type="text" name="spano" id="spano" class="form-control input-sm" value="<?php echo $spano;?>">

                            </div>

                            <input readonly type="text" name="spnm" id="spnm" class="form-control input-sm" value="<?php echo $spnm;?>">

                            <div class="input-group-btn">

                              <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#spano').val(),'_blank');" class="btn btn-sm btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>

                            </div>

                          </div>

                        </div>

                      </div>

                      <div class="form-group">

                        <label class="control-label col-sm-3 text-left">Keterangan PO</label>

                        <div class="col-sm-9">

                          <textarea class="form-control input-sm" name="POKet" readonly rows="3" id="POKet"><?php echo $POKet ?></textarea>

                        </div>

                      </div>

                    </div>

                  </div>

                  <!-- bm -->

                  <div class="col-md-6">

                    <legend>Informasi Referensi BM</legend>

                    <div class="form-horizontal">

                      <div class="form-group">

                        <label class="control-label col-sm-3 text-left">Tanggal BM</label>

                        <div class="col-sm-9">

                          <div class="input-inline">

                            <input readonly type="text" name="BMTgl" id="BMTgl" class="form-control input-sm" value="<?php echo $BMTgl;?>">

                          </div>

                        </div>

                      </div>

                      <div class="form-group">

                        <label class="control-label col-sm-3 text-left">Gudang</label>

                        <div class="col-sm-9">

                          <div class="input-group" style="width:100%">

                            <div class="input-group-btn" style="width:20%">

                              <input readonly type="text" name="GdKd" id="GdKd" class="form-control input-sm" value="<?php echo $GdKd;?>">

                            </div>

                            <input readonly type="text" name="GdNm" id="GdNm" class="form-control input-sm" value="<?php echo $GdNm;?>">

                            <div class="input-group-btn">

                              <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang?q=") ?>'+$('#GdKd').val(),'_blank');" class="btn btn-sm btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>

                            </div>

                          </div>

                        </div>

                      </div>

                      <div class="form-group">

                        <label class="control-label col-sm-3 text-left">Keterangan BM</label>

                        <div class="col-sm-9">

                          <textarea class="form-control input-sm" name="BMKet" readonly rows="3" id="BMKet"><?php echo $BMKet ?></textarea>

                        </div>

                      </div>

                    </div>

                  </div> <!-- col 6 -->

                </div>

              </div>



              <!-- /.tab-pane -->

              <div class="tab-pane active" id="tab2">

                <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>

                <div style="margin-top:15px;">

                  <div class="table-responsive">

                    <table class="table table-bordered " id="tbl_produk">

                      <thead>

                        <tr>

                          <?php if (cek_akses('fpbl')=='1'): ?>

                            <th class="text-center faktur">No Faktur Pajak</th>

                          <?php endif ?>

                          <th class="text-center">Nomor Produk</th>

                          <th class="text-center">Nama Produk</th>

                          <th class="text-center">Merk</th>

                          <th class="text-center">Satuan</th>

                          <th class="text-center">Seri</th>

                          <th class="text-center">Qty PO</th>

                          <th class="text-center">Qty BM</th>

                          <th class="text-center">Harga</th>

                          <th class="text-center">Total</th>

                          <th class="text-center">Penyesuaian</th>

                          <th class="text-center">TOTAL</th>

                        </tr>

                      </thead>

                      <tbody>

                      </tbody>

                    </table>

                  </div>

                </div>

              </div>

              <!-- end tab -->

            </div> <!-- konten -->

          </div>

        </div>

      </div>

    </form>



    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

    <script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>



    <script type='text/javascript'>

      var site = "<?php echo site_url();?>";

      var local = "en-US";



      $(document).ready(function() {

        $(window).keydown(function(e){

      var keyCode = e.keyCode || e.which;

      if (keyCode === 13) { 

        if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){

          e.preventDefault();

          return false;

        }

      }

    });

      });



      var formHasChanged = false;

      var submitted = false;

      $(document).on('change', 'form input, form select, form textarea', function (e) {

        formHasChanged = true;

      });

      $(document).ready(function () {

        window.onbeforeunload = function (e) {

          if (formHasChanged && !submitted) {

            var message = "You have not saved your changes.", e = e || window.event;

            if (e) {

              e.returnValue = message;

            }

            return message;

          }

        }

        $("form").submit(function() {

          submitted = true;

        });

      });



      <?php if ($button=='Simpan' && $BLANo!=""): ?>

        getblrefbm_id($('#BLANo').val());

        <?php elseif ($button=='Simpan'): ?>

          $('#modal_cari_bm').on('shown.bs.modal', function (e) {

            $("#modal_cari_bm #keyword_ps").focus();

            $("#modal_cari_bm #bl option[value='SUDAH BL']").remove();

            $("#modal_cari_bm #bl option[value='']").remove();

            getData_bm(0);

          });

          $('#modal_cari_bm').modal('show');

        <?php endif ?>

        tampil_pd();

        $('input').focus(function(){

          $(this).select();

        });



        function getblrefbm_id(bm) {

          $.ajax({

            url: site+"blrefbm/getblrefbm_id",

            type: "post",

            data: {

              'bm':bm

            }

          })

          .done(function (data){

            if (data=="") {

              reset_pd();

            } else {

              data = JSON.parse(data);

              $("#BLANo").val(data.BMANo);

              $("#spano").val(data.spano);

              $("#spnm").val(data.spnm);

              $('#pokonsi').val(data.pokonsi);

              $('#tglpo').val(data.tglpo);

              $('#POKet').val(data.POKet);

              $('#POANo').val(data.POANo);

              $('#BMTgl').val(data.BMTgl);

              $('#GdKd').val(data.GdKd);

              $('#GdNm').val(data.GdNm);

              $('#BMKet').val(data.BMKet);

            }

          })

          .fail(function (jqXHR, textStatus, errorThrown){

            console.error("The following error occurred: "+textStatus, errorThrown);

            console.log(jqXHR.responseText);

          });

        }



        function tampil_pd() {

          BLANo = $('#BLANo').val();

          if (BLANo!="") {

            $.ajax({

              url: site+"blrefbm/get_produk/update_faktur",

              type: "post",

              data: {'BLANo':BLANo}

            })

            .done(function (data){

              $("#tbl_produk tbody").html(data);

              hitung_total();

              <?php if (cek_akses("fpbl")!=1): ?>

                $("td.faktur, th.faktur").hide(); 

              <?php endif ?>

            })

            .fail(function (jqXHR, textStatus, errorThrown){

              console.error("The following error occurred: "+ textStatus, errorThrown);

              console.log(jqXHR.responseText);

            });

          }

        }

        function sesuaikan(e,a) {

          keys = [37,38,39,40,8,16,17,18,35,36,109,110,9,189];

          peny = parseFloat($(a).val());

          peny = isNaN(peny)?0:peny;

          tot_awal = parseFloat($($(a).closest("tr").find("td")[8]).text().replace(/[^0-9.]/g,''));

          tot_awal = isNaN(tot_awal)?0:tot_awal;

          tot_final = (tot_awal+peny).toLocaleString(local, {minimumFractionDigits: 2});

          $($($(a).closest("tr").find("td")[10]).find("strong")[0]).text(tot_final);

          $($(a).closest("tr").find("td>input.tot")).val(tot_awal+peny);



          hitung_total();

        }



        function hitung_total(){

          data = $("#tbl_produk tr td.tot");

          jml = 0;

          for (var i = 0; i < data.length; i++) {

            jml += parseFloat($(data[i]).text().replace(/[^0-9-.]/g,''));

          }

          $("#total").val(jml.toLocaleString(local, {minimumFractionDigits:2}));

        }



        function pilih_bm(tr) {

          td = $(tr).find('td');

          $("#BLANo").val($(td[3]).text());

          $("#spano").val($(td[7]).text());

          $("#spnm").val($(td[8]).text());

          $('#pokonsi').val($(tr).find("td>.konsi").val());

          $('#tglpo').val($(tr).find("td>.tglpo").val());

          $('#POKet').val($(tr).find("td>.poket").val());

          $('#POANo').val($(tr).find("td>.po").val());

          $('#BMTgl').val($(tr).find("td>.BMTgl").val());

          $('#GdKd').val($(tr).find("td>.GdKd").val());

          $('#GdNm').val($(tr).find("td>.GdNm").val());

          $('#BMKet').val($(tr).find("td>.BMKet").val());

          



          cek_ref = $($('#tbl_produk').find("td")[2]).text();

          if (cek_ref.trim() != $(td[4]).text().trim()) {

            tampil_pd();

          }else{

            swal("BM " +$(td[4]).text().trim()+ " Sudah Di Input");

          }

        }



        function referensi() {

          $('#modal_cari_bm').modal('show');

          $("#modal_cari_bm #bl option[value='SUDAH BL']").remove();

          $("#modal_cari_bm #bl option[value='']").remove();

        }



        function copy_faktur(a) {

          fktr = $(a).closest(".input-group").find('input').val();

          tr = $('#tbl_produk>tbody tr');

          for (var i = 0; i < tr.length; i++) {

            $(tr[i]).find('input.no_faktur').val(fktr);

          }

        }

      </script>

