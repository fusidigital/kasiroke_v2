<form action="" method="post">
  <input type="hidden" name="btn" value="<?php echo $button ?>">
  <div class="box box-danger">
    <div class="box-header with-border " style="background: #f9f9f9;box-shadow: 0px 3px 9px -5px #000;">
      <div class="row" style="margin: 0">
        <div class="col-md-6">
          <input type="hidden" id="RefSO" name="RefSO" value="<?= $RefSO ?>">
          <?php if ($RefSO!=''): ?>
            <span style="font-size: 14px">SQ ini sudah di buatkan SO dengan Nomor : <a href="<?php echo base_url('so/?q='.$RefSO) ?>" target='_blank'><?php echo $RefSO ?></a></span>
          <?php endif ?>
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
            <label class="col-sm-1 control-label text-left">SO#</label>
            <div class="col-sm-2">
              <input type="text" class="form-control input-sm" readonly name="SOANo" id="SOANo" placeholder="(OTOMATIS)" value="<?php echo $SOANo ?>" />
            </div>
            <label class="col-sm-1 control-label text-left">Tgl SQ</label>
            <div class="col-sm-2">
              <div class="input-group">
                <input readonly type="text" class="form-control input-sm <?php echo $button=="simpan"?"date":"" ?>" name="SOTgl" id="SOTgl" value="<?php echo tgl($SOTgl) ?>" />
                <div class="input-group-btn" style="width: 35%; padding-left: 2px;">
                  <input readonly type="text" class="form-control input-sm" name="SOJam" id="SOJam" value="<?php echo date("H:i") ?>" />
                </div>
              </div>
            </div>
            <label class="col-sm-offset-3 col-sm-1 control-label text-left">Tipe SO</label>
            <div class="col-sm-2">
              <select disabled class="form-control input-sm" name="SOTipe" id="SOTipe">
                <option value="K" <?php echo $SOTipe=="K"?"selected":"" ?>>Konsumen</option>
                <option value="D" <?php echo $SOTipe=="D"?"selected":"" ?>>Distribusi</option>
                <option value="C" <?php echo $SOTipe=="C"?"selected":"" ?>>Toko</option>
              </select>
            </div>
          </div>
        </div>
      </div>

    </div>
    <div class="box-body">
      <!-- Tabs -->
      <div class="nav-tabs-custom" id="so_tab">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li><a href="#tabproduk" data-toggle="tab" aria-expanded="false">Produk</a></li>
          <?php if ($button!="simpan"): ?>
            <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
          <?php endif ?>
        </ul>
        <div class="tab-content" style="border: 1px solid #ddd;">
          <!-- Tab 1 -->
          <div class="tab-pane active" id="tab1">
            <div class="row" style="margin: 0;">
              <div class="col-sm-6">
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-4 text-left">Request Faktur Pajak</label>
                    <div class="col-sm-8">
                      <label class="radio-inline">
                        <input type="radio" disabled id="sofpY" name="SOFP" value="Y" <?php echo $SOFP=="Y"?"checked":""; ?>>Ya
                      </label>
                      <label class="radio-inline">
                        <input type="radio" disabled id="sofpN" name="SOFP" value="N" <?php echo $SOFP=="Y"?"":"checked"; ?>>Tidak
                      </label>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Sales</label>
                    <div class="col-sm-8">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:90px">
                          <input readonly type="text" name="SaANo" id="SaANo" class="form-control input-sm" value="<?php echo $SaANo ?>">
                        </div>
                        <input type="text" readonly placeholder="Kode/Nama Sales" name="SaNm" id="SaNm" class="form-control input-sm" value="<?php echo $SaNm ?>">
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#SaANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales" style="border-left: none;border-top-left-radius: 0;border-bottom-left-radius: 0;"><i class="fa fa-link"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Keterangan <?php echo form_error('SOKet') ?></label>
                    <div class="col-sm-8">
                      <textarea readonly class="form-control input-sm" name="SOKet" id="SOKet" rows="3"><?php echo $SOKet; ?></textarea>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Tag</label>
                    <div class="col-sm-8">
                      <input class="form-control input-sm" readonly value="<?php echo $SOTag; ?>" name="SOTag" id="SOTag">
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-sm-12"><hr style="margin: 5px 0;"></div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Kartu Member</label>
                    <div class="col-sm-8">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:130px">
                          <input placeholder="No Kartu" readonly type="text" name="CsMbNo" id="CsMbNo" class="form-control input-sm" value="<?php echo $CsMbNo ?>">
                        </div>
                        <input type="text" name="CsMbNm" readonly id="CsMbNm" class="form-control input-sm" value="<?php echo $CsMbNm ?>">
                        <div class="input-group-btn">
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Customer</label>
                    <div class="col-sm-8">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:80px">
                          <input readonly type="text" placeholder="Ketik Nama" name="csno" id="csno" class="form-control input-sm" value="<?php echo $CsANo==""?"0000437":$CsANo ?>">
                        </div>
                        <input readonly type="text" name="csnm" id="csnm" class="form-control input-sm" value="<?php echo $SOCsNm!=""?$SOCsNm:"CASH PERORANGAN" ?>" autocomplete="off">
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen?q=") ?>'+$('#csno').val(),'_blank');" class="btn btn-sm btn-default" title="Link Customer"><i class="fa fa-link"></i></button>                        
                        </div>
                      </div>
                    </div>
                    <p id="pesancus"></p>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">ABT</label>
                    <div class="col-sm-8">
                      <select disabled class="form-control input-sm" name="csabt" id="csabt" >
                        <option></option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Alamat</label>
                    <div class="col-sm-8">
                      <textarea readonly class="form-control input-sm" name="so_alamat" id="so_alamat" rows="3"><?php echo $SOAlmt ?></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Tab Produk -->
          <div class="tab-pane" id="tabproduk">
           <!-- hidden produk so-->
           <div class="panel-action" style="width: 50px;
           display: block;
           height: 120px;
           background: #eee;
           padding: 2px;
           float: left;">
           <button type="button" disabled onclick="reset_pd()" class="btn btn-default btn-block btn-sm" title="Tambah Detail"><i class="fa fa-file fa-2x"></i></button>
           <button type="button" disabled onclick="tambah_produk()" class="btn btn-success btn-block btn-sm" title="OK"><i class="fa fa-check fa-2x"></i></button>
         </div>

         <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
           <div class="col-sm-12 bg-gray" style="padding: 10px;margin-bottom: 5px; display: none;">
            <span class="text-danger" id="msg_pd"></span>
          </div>  

          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><strong>Produk : </strong></span>
              <input style="width: 15%" type="search" readonly class="form-control input-sm required" name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit"/>
              <input style="width: 45%" type="search" readonly class="form-control input-sm required" name="namaproduk" id="namaproduk" />
              <input style="width: 20%" type="search" readonly class="form-control input-sm" name="merk" id="merk" />
              <input style="width: 20%" type="search" readonly class="form-control input-sm" name="satuan" id="satuan" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>

          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><strong>QTY : </strong></span>
              <input placeholder="Qty" readonly onchange="hitung()" onkeyup="hitung()" type="text" class="form-control input-sm required enter" name="qty" id="qty"/>

              <span class="input-group-addon"><strong>Seri : </strong></span>
              <input type="text" readonly class="form-control input-sm" name="seri" id="seri" style="width: 130px">

              <span class="input-group-addon"><strong>Harga Rp : </strong></span>
              <input type="text" readonly name="hjk" onchange="hitung()" onkeyup="hitung()" id="hjk" style="width: 130px" class="form-control input-sm currency text-right required" value="0">

              <span class="input-group-addon"><strong>Disc. : </strong></span>
              <input type="number" max="100" readonly name="dis1" onchange="hitung()" onkeyup="hitung()" id="dis1" class="form-control input-sm" value="0">
              <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
              <input type="number" max="100" readonly name="dis2" onchange="hitung()" onkeyup="hitung()" id="dis2" class="form-control input-sm" value="0">
              <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
              <input type="number" max="100" readonly name="dis3" onchange="hitung()" onkeyup="hitung()" id="dis3" class="form-control input-sm" value="0">
              <span class="input-group-addon"  style="background: #eeeeee;border: none;">% + Rp</span>
              <input type="text" name="disrp" readonly onchange="hitung()" onkeyup="hitung()" id="disrp" class="form-control input-sm currency" value="0">

            </div>
          </div>

          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><strong>Gudang : </strong></span>
              <input style="width: 30%" type="search" class="form-control input-sm required" name="GdANo" id="GdANo" readonly/>
              <input style="width: 70%" type="search" readonly class="form-control input-sm required" name="GdNm" id="GdNm" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Gudang" style="border-left: none;border-top-left-radius: 0;border-bottom-left-radius: 0;"><i class="fa fa-link"></i></button>
              </div>
              <span class="input-group-addon"><strong>Pricelist Rp : </strong></span>
              <input type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">

              <span class="input-group-addon"><strong>Nett Rp : </strong></span>
              <input type="text" name="nett" id="nett" readonly onchange="hitung_dis()" onkeyup="hitung_dis()" class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
              <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>
              <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
            </div>
          </div>
        </div>

        <div class="row" style="padding: 15px; padding-top: 0;">
          <div class="col-sm-12" style="margin-top:15px;">
            <div class="">
              <table class="table table-bordered table-striped" id="tbl_produk">
                <thead>
                  <tr id="bg-tabel">
                    <th nowrap class="text-center">No</th>
                    <th nowrap class="text-center">Gudang</th>
                    <th nowrap class="text-center">FML</th>
                    <th nowrap class="text-center">No Produk</th>
                    <th nowrap class="text-center">Nama Produk</th>
                    <th nowrap class="text-center">Merk</th>
                    <th nowrap class="text-center">Satn</th>
                    <th nowrap class="text-center">Seri</th>
                    <th nowrap class="text-center">%1</th>
                    <th nowrap class="text-center">%2</th>
                    <th nowrap class="text-center">%3</th>
                    <th class="text-center" style="font-size: 10px; vertical-align: middle; line-height: 1;">Disc<br>Rp</th>
                    <th nowrap class="text-center">Nett</th>
                    <th nowrap class="text-center">Qty</th>
                    <?php if ($button=="Update") {  ?>
                      <th nowrap class="text-center">Qty Kirim</th>
                      <th nowrap class="text-center">Qty Retur</th>
                    <?php } ?>
                    <th nowrap class="text-center">Total</th>
                    <th nowrap class="text-center">Kiriman</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                  <tr class="warning">
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >0</td>
                    <td >0</td>
                    <?php if ($button=="Update") {  ?>
                      <td >&nbsp;</td>
                      <td >&nbsp;</td>
                    <?php } ?>
                    <td >0</td>
                    <td></td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>


        <!-- tab 3 -->
        <div class="tab-pane" id="tab3">
          <div class="row" style="padding-left: 15px; padding-right: 15px;">
            <div class="col-md-6">
              <div class="form-group">
                <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("delivery") ?>?q='+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> DO / Delivery Order</button>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <button type="button" class="btn btn-default" onclick="sc_create_do()"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> Buat Baru : DO / Delivery Order</button>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefso") ?>?q='+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> PO ref. SO</button>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefso/create") ?>/'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> Buat Baru : PO ref. SO</button>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefsotitik") ?>?q='+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> PO ref. SO .</button>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefsotitik/create") ?>/'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> Buat Baru : PO ref. SO .</button>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("rj?q=") ?>'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> RJ / Retur Jual</button>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("rj/create") ?>/'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> Buat Baru : RJ / Retur Jual</button>
              </div>
            </div>
          </div>

        </div>

</div>

</div>
</div>
<!-- tab -->
<div >
  <b>Akses Terakhir : <?php echo $user ?> Pada : <?php echo $tgl ?></b>
</div>
</div>
<!-- end box -->
</form>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>
  var seq = 0;
  var ket = "i";
  var acctdp = false;
  var seq_byr = 0;
  var ket_byr = "i";
  var stpromo = "N";
  var hrgpromo = null;

  $(document).ready(function() {
    uppercase();
    tampil_pd();
    
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){
          e.preventDefault();
          return false;
        }
      }
    });
    reset_pd();
  });
  
  $('#produk').autocomplete({
    serviceUrl: site+'so/cari',
    autoSelectFirst:true,
    width: 'calc(100% - 257px)',
    onSelect: function (data){
      cekpromo(data);
    }
  });

  function hitung_total_so(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
        hrg = $($(row[i]).find("td")[14]).text();
        hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
        total += isNaN(hrg)?0:hrg;
    }
    $("#SOValue").val(rp(total));
    $("#totoprod").val(rp(total));
  }

  function edit_pdSO(a,s){
      ket = "u";
      $("#produk").attr("disabled",true);
      tr = $(a).closest('tr');
      $('tbody>tr').removeClass("info");
      $(tr).addClass("info");
      $("#btn_tambah_pd").html('<i class="fa fa-check"></i>');
      $("#btn_tambah_pd").attr("title",'Simpan Perubahan');
      sanm = $($(tr).find("td")[1]).text();
      saano = $($(tr).find("td>.inSaANo")).val();
      pdano = $($(tr).find("td")[3]).text();
      pdnm  = $($(tr).find("td")[4]).text();
      pdmr  = $($(tr).find("td")[5]).text();
      pdst  = $($(tr).find("td")[6]).text();
      pdsr  = $($(tr).find("td")[7]).text();
      dis1  = $($(tr).find("td")[8]).text();
      dis2  = $($(tr).find("td")[9]).text();
      dis3  = $($(tr).find("td")[10]).text();
      disrp = $($(tr).find("td")[11]).text();
      nett  = $($(tr).find("td>.nett")).text();
      hjk   = $($(tr).find("td>.hjk")).text();
      hjkmin = $($(tr).find("td>.hjkmin")).text();
      pl    = $($(tr).find("td>.pl")).text();
      hbeli = $($(tr).find("td>.hbeli")).text();
      inseq = $($(tr).find("td>.inseq")).val();
      qty   = $($(tr).find("td")[13]).text();
      total = $($(tr).find("td")[14]).text();
      qtykirim = $($(tr).find("td>.qtykirim")).text();
      qtyrj = $($(tr).find("td>.qtyrj")).text();

      //hitung hjk
      hjk = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));
      hjk = hjk*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));
      hjk = hjk*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));
      hjk = hjk*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));

      $("#SaNm").val(sanm);
      $("#SaANo").val(saano);
      $("#produk").val(pdano);
      $("#namaproduk").val(pdnm);
      $("#merk").val(pdmr);
      $("#satuan").val(pdst);
      $("#seri").val(pdsr);
      $("#qty").val(qty);
      $("#dis1").val(dis1);
      $("#dis2").val(dis2);
      $("#dis3").val(dis3);
      $("#disrp").val(disrp);
      $('#total').val(total);
      $('#nett').val(nett);
      $('#pricelist').val(rp(pl));
      $('#hjk').val(rp(hjk));
      $('#hjkmin').val(hjkmin);
      $('#hpp').val(hbeli);
      $('#qtykirim').val(qtykirim);
      $('#qtyrj').val(qtyrj);
      $('#inseq').val(inseq);
    }

    function reset_pd() {
      ket = "i";
      stpromo = "N";
      $('#produk').removeAttr("disabled");
      $('#produk').val('');
      $('#qty').val('');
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
      $('#qtykirim').val('0');
      $('#qtyrj').val('0');
      $('#ptab2 #promo').text('');
      $('#produk').focus();
    }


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
      hitung_total_so();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }
</script>
