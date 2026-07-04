      <div class="box box-danger">
        <div class="box-header with-border " style="background: #f9f9f9;box-shadow: 0px 3px 9px -5px #000;">
          <div class="row" style="margin: 0">
            <div class="col-md-6">
              <?php if ($RefSO!=""): ?>
                <h4>SQ ini sudah dibayar di Kasir dengan nomor SO: 
                  <a href="<?php echo site_url('so?q='.$RefSO) ?>" target="_blank"><?php echo $RefSO ?></a></h4>
                <?php endif ?>

                <span class="text-success" id="promo"></span>
                <span class="text-danger" id="msg_pd"></span>
              </div>
              <div class="col-md-6">
                <div class="input-group">
                  <span class="input-group-addon bg-blue text-bold" style="border: 0">Total Rp.</span>
                  <input value="<?php echo $SOValue==0?'0':$SOValue; ?>" type="text" readonly name="SOValue" id="SOValue" class="form-control input-lg currency text-right bg-blue text-bold" style="border: 0">
                </div>
              </div>
            </div>

            <div class="row" style="margin: 0; margin-top: 15px;">
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="col-sm-1 control-label text-left">Nomer SQ</label>
                  <div class="col-sm-2">
                    <input type="text" class="form-control input-sm" readonly name="SOANo" id="SOANo" placeholder="Nomor SO" value="<?php echo $SOANo ?>" />
                  </div>
                  <label class="col-sm-1 control-label text-left">Tanggal</label>
                  <div class="col-sm-2">
                    <input type="text" class="form-control input-sm" readonly name="SOTgl" id="SOTgl" value="<?php echo tgl($SOTgl) ?>" />
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="box-body">
            <!-- tabs -->
            <div class="nav-tabs-custom" id="so_tab">
              <ul class="nav nav-tabs">
                <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
                <li><a href="#tabproduk" data-toggle="tab" aria-expanded="false">Produk</a></li>
              </ul>
              <div class="tab-content" style="border: 1px solid #ddd">
                <!-- /.tab-pane -->
                <div class="tab-pane active" id="tab1">
                  <div class="form-horizontal">
                    <div class="form-group">
                      <label class="control-label col-sm-2 text-left">Sales</label>
                      <div class="col-sm-4">
                        <div class="input-group" style="width:100%">
                          <div class="input-group-btn" style="width:80px">
                            <input readonly required value="<?php echo $SaANo==''?'000001':$SaANo; ?>" type="text" name="SaANo" id="SaANo" class="form-control input-sm">
                          </div>
                          <input readonly value="<?php echo $SaNm==''?'SALES CONSULTAN':$SaNm; ?>" readonly type="text" name="SaNm" id="SaNm" class="form-control input-sm">
                          <div class="input-group-btn">
                            <button type="button" onclick="javascript:window.open('<?php echo site_url("sales/read") ?>/'+$('#SaANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales"><i class="fa fa-file-text"></i></button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <label class="control-label col-sm-2 text-left">Keterangan <?php echo form_error('SOKet') ?></label>
                      <div class="col-sm-4">
                        <textarea readonly class="form-control input-sm" name="SOKet" id="SOKet" rows="3"><?php echo $SOKet; ?></textarea>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-sm-2 text-left">Kartu Member</label>
                      <div class="col-sm-4">
                        <div class="input-group" style="width:100%">
                          <div class="input-group-btn" style="width:130px">
                            <input readonly type="text" name="CsMbNo" id="CsMbNo" class="form-control input-sm" value="<?php echo $CsMbNo ?>">
                          </div>
                          <input readonly type="text" name="CsMbNm" id="CsMbNm" class="form-control input-sm" value="<?php echo $CsMbNm ?>">
                          <div class="input-group-btn">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-sm-2 text-left">Customer</label>
                      <div class="col-sm-4">
                        <div class="input-group" style="width:100%">
                          <div class="input-group-btn" style="width:80px">
                            <input readonly required type="text" name="csno" id="csno" class="form-control input-sm" value="<?php echo $CsANo ?>">
                          </div>
                          <input readonly type="text" name="csnm" id="csnm" class="form-control input-sm" value="<?php echo $SOCsNm ?>">
                          <input readonly type="hidden" name="limit" id="limit" class="form-control" value="<?php echo $CsLimit ?>">
                          <input readonly type="hidden" name="stts_limit" id="stts_limit" class="form-control" value="N">
                          <div class="input-group-btn">
                            <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen?q=") ?>'+$('#csno').val(),'_blank');" class="btn btn-sm btn-default" title="Link Customer"><i class="fa fa-file-text"></i></button>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <label class="control-label col-sm-2 text-left">Alamat</label>
                      <div class="col-sm-4">
                        <textarea readonly class="form-control input-sm" name="so_alamat" id="so_alamat" rows="5"><?php echo $SOAlmt ?></textarea>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Tab Produk -->
                <div class="tab-pane" id="tabproduk">
                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-addon">Produk</span>
                      <input style="width: 15%" type="search" readonly class="form-control input-sm required" name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit"/>
                      <input style="width: 45%" type="search" readonly class="form-control input-sm required" name="namaproduk" id="namaproduk" />
                      <input style="width: 20%" type="search" readonly class="form-control input-sm" name="merk" id="merk" />
                      <input style="width: 20%" type="search" readonly class="form-control input-sm" name="satuan" id="satuan" />
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-file-text"></i></button>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-2">
                    <label>Qty</label>
                    <input readonly placeholder="Qty"  min="1" type="text" class="form-control input-sm required enter" name="qty" id="qty"  value="1" />
                  </div>
                  <div class="col-sm-2">
                    <label>Seri</label><label id="pdsr"></label>
                    <input readonly type="text" class="form-control input-sm pdsr" name="seri">
                  <!-- <select class="form-control input-sm pdsr" name="seri" id="seri_tm" >
                  </select> -->
                </div>
                <div class="col-sm-2">
                  <label>Harga</label>
                  <div class="input-group">
                    <span class="input-group-addon" style="background: #eeeeee;border: none;">Rp</span>
                    <input readonly type="text" name="hjk" id="hjk" class="form-control input-sm currency text-right required" value="0">
                    <input readonly type="hidden" name="hjkmin" id="hjkmin" value="0">
                    <input readonly type="hidden" name="hpp" id="hpp" value="0">
                    <input readonly type="hidden" id="hk" value="N">
                  </div>
                </div>
                <div class="col-sm-6">
                  <label>Discount</label>
                  <div class="input-group">
                    <input readonly type="number" max="100" name="dis1" id="dis1" class="form-control input-sm" value="0">
                    <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
                    <input readonly type="number" max="100" name="dis2" id="dis2" class="form-control input-sm" value="0">
                    <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
                    <input readonly type="number" max="100" name="dis3" id="dis3" class="form-control input-sm" value="0">
                    <span class="input-group-addon" style="background: #eeeeee;border: none;">% + Rp</span>
                    <input readonly type="text" name="disrp" id="disrp" class="form-control input-sm currency" value="0">
                  </div> 
                </div>

                <div style="margin-top: 15px" class="col-sm-4 form-group">
                  <div class="input-group">
                    <span class="input-group-addon">Pricelist Rp</span>
                    <input readonly type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">
                  </div>
                </div>
                <div style="margin-top: 15px" class="col-sm-4 form-group">
                  <div class="input-group">
                    <span class="input-group-addon">Nett Rp</span>
                    <input readonly type="text" name="nett" id="nett" readonly onchange="hitung_dis()" onkeyup="hitung_dis()" class="form-control input-sm currency text-right" value="0" tabindex="
                    -1">
                  </div>
                </div>
                <div style="margin-top: 15px" class="col-sm-4 form-group">
                  <div class="input-group">
                    <span class="input-group-addon">Total Harga Rp</span>
                    <input readonly type="text" name="total" id="total" readonly class="form-control input-sm currency text-right" value="0" tabindex="
                    -1">
                  </div>
                </div>

                <div class="table-responsive" style="margin-top:15px;">
                  <table class="table table-bordered table-striped" id="tbl_produk">
                    <thead>
                      <tr id="bg-tabel">
                        <th class="text-center">No</th>
                        <th class="text-center">Formula</th>
                        <th class="text-center">Kode Produk</th>
                        <th class="text-center">Nama Produk</th>
                        <th class="text-center">Merk</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-center">Seri</th>
                        <th class="text-center">%1</th>
                        <th class="text-center">%2</th>
                        <th class="text-center">%3</th>
                        <th class="text-center">Disc Rp</th>
                        <th class="text-center">Nett</th>
                        <th class="text-center">Qty</th>
                        <?php if ($button=="Update") {  ?>
                          <th class="text-center">Qty Kirim</th>
                          <th class="text-center">Qty Retur</th>
                        <?php } ?>
                        <th class="text-center">Total</th>
                        <th class="text-center">Kiriman</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <!-- tab -->

        </div>
        <div class="box-footer">
          <b>Akses Terakhir : <?php echo $user ?> Pada : <?php echo $tgl ?></b>
        </div>
      </div>
      <!-- end box -->

      <div class="modal fade" id="kfrhapus_bayar" tabindex="-1" role="dialog" aria-labelledby="kfrhapus_bayar">
        <div class="modal-dialog modal-sm" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title">Konfirmasi Hapus Pembayaran</h4>
            </div>
            <div class="modal-body">
              <p>Yakin hapus Pembayaran dengan nomor <strong><span id="hps_byr"></span></strong> senilai Rp <strong id="hps_nilai"></strong>?</p>
              <p class="text-right">
                <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
                <button type="button" id="btnhapus" value="" onclick="bayar_hapus_do()" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="kfm_simpansisa" tabindex="-1" role="dialog" aria-labelledby="kfm_simpansisa">
        <div class="modal-dialog modal-sm" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title">Konfirmasi Simpan Sisa</h4>
            </div>
            <div class="modal-body">
              <p>Simpan sisa pembayaran sebesar Rp. <strong><span id="sis_nilai"></span></strong> sebagai SIS?</p>
              <p class="text-right">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tidak</button>
                <button type="button" id="btnhapus" value="" onclick="input_sisa_otomatis()" class="btn btn-success"><i class="fa fa-check"></i> Ya simpan SIS</button>
              </p>
            </div>
          </div>
        </div>
      </div>

      <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
      <script type='text/javascript'>

        $("input.date").datepicker({
         format: 'dd/mm/yyyy',
         autoclose: true,
         forceParse: true,
         Default: true,
         pickDate: true,
         todayHighlight: true,

       });

        var site = "<?php echo site_url();?>";
        var locale = "en-US";
        $(document).ready(function() {
          $(window).keydown(function(e){
            var keyCode = e.keyCode || e.which;
            if (keyCode === 13) { 
              if($(e.target).context.localName != "textarea" && $(e.target).context.localName != "button"){
                console.log($(e.target).context.localName);
                e.preventDefault();
                return false;
              }
            }
          });

          $('input.currency').keydown(function (e){
            if(e.keyCode == 13){
             $(this).val(function(index, value) {
              if (value=='') {return '0';}
              else
                return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});
            });
           }
         })

          $('input.currency').focus(function(){
            $(this).select();
          });

        });

        var formHasChanged = false;
        var submitted = false;
        $(document).on('change', 'form input, form select, form textarea', function (e) {
          formHasChanged = true;
        });
        $(document).ready(function() {
          window.onbeforeunload = function(e) {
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

        reset_pd();

        var seq = 0;

//produk

var seq = 0;
function tampil_pd() {
  SOANo = $('#SOANo').val();
  $.ajax({
    url: site+"sq/get_produk_so/<?php echo $button ?>",
    type: "post",
    data: {'SOANo':SOANo}
  })
  .done(function (data){
    $("#tbl_produk tbody").html(data);
    $(".edt").hide();
    $(".sp").show();
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

function edit_pdSO(a,s){
  $(".edt").hide();
  $(".sp").show();
  $(a).closest('tr').find(".edt").show();
  $(a).closest('tr').find(".sp").hide();
  seq = s;
  tr = $(a).closest('tr');
  $('tbody>tr').removeClass("info");
  $(tr).addClass("info");
  $("#btn_tambah_pd").html('<i class="fa fa-check"></i>');
  $("#btn_tambah_pd").attr("title",'Simpan Perubahan');
  pdano = $($(tr).find("td")[2]).text();
  pdnm  = $($(tr).find("td")[3]).text();
  pdmr  = $($(tr).find("td")[4]).text();
  pdst  = $($(tr).find("td")[5]).text();
  pdsr  = $($(tr).find("td")[6]).text();
  dis1  = $($(tr).find("td")[7]).text();
  dis2  = $($(tr).find("td")[8]).text();
  dis3  = $($(tr).find("td")[9]).text();
  disrp = $($(tr).find("td")[10]).text();
  nett  = $($(tr).find("td>.nett")).text();
  hjk   = $($(tr).find("td>.hjk")).text();
  hjkmin = $($(tr).find("td>.hjkmin")).text();
  pl    = $($(tr).find("td>.pl")).text();
  hbeli = $($(tr).find("td>.hbeli")).text();
  qty   = $($(tr).find("td")[12]).text();
  total = $($(tr).find("td")[13]).text();

//hitung hjk
hjk = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));
hjk = hjk*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));
hjk = hjk*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));
hjk = hjk*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));

$("#produk").val(pdano);
$("#namaproduk").val(pdnm);
$("#merk").val(pdmr);
$("#satuan").val(pdst);
$("#qty").val(qty);
$("#dis1").val(dis1);
$("#dis2").val(dis2);
$("#dis3").val(dis3);
$("#disrp").val(disrp);
$('#total').val(total);
$('#nett').val(nett);
$('#pricelist').val(parseFloat(pl).toLocaleString(locale, {minimumFractionDigits: 2}));
$('#hjk').val(parseFloat(hjk).toLocaleString(locale, {minimumFractionDigits: 2}));
$('#hjkmin').val(parseFloat(hjkmin).toLocaleString(locale, {minimumFractionDigits: 2}));
$('#hpp').val(parseFloat(hbeli).toLocaleString(locale, {minimumFractionDigits: 2}));
$('#hk').val('diskon');

}

function reset_pd() {
  $('#produk').val('');
  $('#qty').val('1');
  $('#seri').val('');
  $('#namaproduk').val('');
  $('#merk').val('');
  $('#satuan').val('');
  $('#disrp').val('0');
  $('#dis1').val('0');
  $('#dis2').val('0');
  $('#dis3').val('0');
  $('#total').val('0');
  $('#nett').val('0');
  $('#pricelist').val('0');
  $('#hjk').val('0');
  $('#hjkmin').val('0');
  $('#hpp').val('0');
  $('#promo').text('');
  tampil_pd();
}

function promo_link(a){
  pdno = $($(a).closest('tr').find("td")[2]).text();
  $.ajax({
    url: site+"sq/promo_link",
    type: "post",
    data: {'pdno':pdno}
  })
  .done(function (data){
    $('#modal_promo').modal('show');
    $('#modal_promo #table_promo tbody').html(data);

  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
  });
}

function hitung_totbyr(){
  byr = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
  byr = isNaN(byr)?0:byr;
  b = $("#bayar_rp").val();
  if (b.substr(b.length - 1)!=".") {
    if ((byr % 1)<0) {
      $("#bayar_rp").val(byr.toLocaleString(locale, {minimumFractionDigits: 2}));
    } else {
      $("#bayar_rp").val(byr.toLocaleString(locale, {minimumFractionDigits: 0}));
    }
  }

  total = parseFloat($("#jumlah_total").val().replace(/[^0-9-.]/g,''));
  terbayar = parseFloat($("#terbayar").val().replace(/[^0-9-.]/g,''));
  tot = parseFloat($("#sisa").val().replace(/[^0-9-.]/g,''));
  byr = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
  tot   = isNaN(tot)?0:tot;
  byr   = isNaN(byr)?0:byr;
  t = byr-tot;
  if (t>0) {
    sis = t % 50;
    if (sis>0) {
      t = t + (50-sis);
    }
  }else{
    t = '0';
  }
  t = t - byr_edt;

  $('#kembali').val(parseFloat(Math.round(t)).toLocaleString(locale, {minimumFractionDigits: 2}));
}

function hitung_bayar(){
  hitung_totbyr();
  tr = $("#table_bayarso tr");
  total = parseFloat($("#jumlah_total").val().replace(/[^0-9-.]/g,''));
  totbayar = 0;
  kbl = 0;
  for(i=0; i<tr.length; i++){
    td_bayar = $($(tr[i]).find('td')[6]);
    td_bayar = parseFloat($(td_bayar).text().replace(/[^0-9-.]/g,''));
    totbayar += isNaN(td_bayar)?0:td_bayar;

    td_kbl = $($(tr[i]).find('td')[7]);
    td_kbl = parseFloat($(td_kbl).text().replace(/[^0-9-.]/g,''));
    kbl += isNaN(td_kbl)?0:td_kbl;
  }

  $("#terbayar").val(parseFloat(totbayar).toLocaleString(locale, {minimumFractionDigits: 2}));
  $("#totkembali").val(parseFloat(kbl).toLocaleString(locale, {minimumFractionDigits: 2}));

//if (kbl < 0.00 || kbl == 0.00) {
  sisa = (total-(totbayar-kbl));
  $("#sisa").val(parseFloat(sisa).toLocaleString(locale, {minimumFractionDigits: 2}));
//}else{
//  $("#sisa").val('0.00');
//}
}

function ambil_total(){
  SOANo = $('#SOANo').val();
  $.ajax({
    url: site+"sq/ambil_total",
    type: "post",
    data: {'SOANo':SOANo}
  })
  .done(function (data){
    console.log(data);
    var obj = JSON.parse(data);
    $('#totoprod').val(obj[0].total);
    $('#totkirim').val(obj[0].kirim);
    $('#tot_blmkirim').val(obj[0].blmkirim);

  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

function ubah_cus(no){
  CsNm = $('#csnm').val();
  CsAlmt = $('#so_alamat').val();
  CsMbNm = $('#CsMbNm').val();
  CsMbNo = $('#CsMbNo').val();
  if (no!="") {
    $.ajax({
      url: site+"sq/ubah_cus",
      type: "post",
      data: {'no':no, 'CsNm':CsNm, 'CsAlmt':CsAlmt,'CsMbNo':CsMbNo,'CsMbNm':CsMbNm }
    })
    .done(function (data){
      alert('Data Customer Telah di Update');
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }
}


</script>
