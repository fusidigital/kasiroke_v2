     <div class="box box-primary">
      <div class="box-header">
      </div>
      <div class="box-body form-horizontal">
        <div class="form-group col-md-6">
          <label class="col-md-3 control-label text-left">Ref. SO #</label>
          <div class="col-md-9">
            <div class="input-group">
              <input readonly type="text" class="form-control" name="SOANo" id="SOANo" placeholder="Nomor SO Referensi" value="<?php echo substr($PSANo,0,15) ?>" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("so?q=") ?>'+$('#SOANo').val().replace('/','_'),'_blank');" class="btn btn-default" title="Link SO / Sales Order"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group col-md-3">
          <label class="col-md-3 control-label text-left">PO#</label>
          <div class="col-md-9">
            <input readonly type="text" class="form-control" name="PSANo" id="PSANo" placeholder="Nomor PO" value="<?php echo $PSANo ?>" />
          </div>
        </div>
        <div class="form-group col-md-3">
          <label class="col-md-3 control-label text-left">Tanggal</label>
          <div class="col-md-9">
            <input readonly type="text" class="form-control date" required name="po_tgl" id="po_tgl" placeholder="Tanggal" value="<?php echo $POTgl ?>" />
          </div>
        </div>
        <div class="form-group col-md-6">
          <div class="col-md-6">
            <label class="col-md-6 control-label text-left">Supplier</label>
            <div class="col-md-6">
              <input readonly type="text" class="form-control input-sm" required="" name="id_sup" id="id_sup" placeholder="ID Supplier" value="<?php echo $SpANo ?>" autocomplete="off">
            </div>
          </div>
          <div class="col-md-6">
            <div class="input-group">
              <input readonly type="text" class="form-control input-sm" name="nama_sup" id="nama_sup" placeholder="Nama Supplier/kode" value="<?php echo $SpNm ?>">
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#id_sup').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
          <input readonly type="hidden" name="po_konsy" id="sp_konsy" value="">
        </div>

        <input readonly type="hidden" name="po_konsy" id="sp_konsy" value="<?php echo $button=='Simpan'?'N':$POKonsy ?>">
        <div class="form-group col-md-3">
          <label class="col-md-3 control-label text-left">Status</label>
          <div class="col-md-9">
            <input readonly type="text" class="form-control sts" name="po_sts" id="po_sts" value="<?php echo $status_bl ?>">
          </div>
        </div>
        <div class="form-group col-md-3">
          <div class="input-group">
            <span class="input-group-addon">Total : Rp</span>
            <input readonly type="text" id="total_po" class="form-control text-right" name="po_total" id="po_total" >
          </div>
        </div>

        <div class="nav-tabs-custom" id="po_tab">
          <ul class="nav nav-tabs">
            <li class=""><a href="#tab0" data-toggle="tab" aria-expanded="false">Informasi Ref. SO</a></li>
            <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
            <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
            <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
          </ul>
          <div class="tab-content">
            <!-- /.tab-pane -->
            <div class="tab-pane" id="tab0">
              <legend>Informasi Referensi SO</legend>
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-1 text-left">Tanggal SO</label>
                  <div class="col-sm-3">
                    <input type="hidden" id="fnl" value="<?php echo $SOTglFnlz;?>">
                    <input readonly type="text" name="tgl_so" id="tgl_so" class="form-control" value="<?php echo $SOTgl;?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-1 text-left">Customer</label>
                  <div class="col-sm-5">
                    <div class="input-group" style="width:100%">
                      <div class="input-group-btn" style="width:20%">
                        <input readonly type="text" name="csno" id="csno" class="form-control" value="<?php echo $csno;?>">
                      </div>
                      <input readonly type="text" name="csnm" id="csnm" class="form-control" value="<?php echo $csnm;?>">
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen") ?>?q='+$('#csno').val(),'_blank');" class="btn btn-default" title="Link Customer"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-1 text-left">Alamat</label>
                  <div class="col-sm-5">
                    <textarea class="form-control" name="so_alamat" id="so_alamat" rows="3"><?php echo $SOAlmt ?></textarea>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-1 text-left">Keterangan</label>
                  <div class="col-sm-5">
                    <textarea class="form-control" name="so_ket" id="so_ket" rows="3"><?php echo $SOKet ?></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane" id="tab1">
              <legend>Keterangan PO</legend>
              <div class="form-group">
                <label class="checkbox-inline"><input readonly type="checkbox" name="memo" id="memo"  value="1" <?php echo $POstMemo=="Y"?"checked":"" ?> /> Memo</label>
                <label class="checkbox-inline"><input readonly type="checkbox" name="pajangan" id="pajangan"  value="1" <?php echo $POstPj=="Y"?"checked":"" ?> /> Pajangan</label>
                <label class="checkbox-inline form-inline">
                  <input readonly type="checkbox" name="booking" id="booking" value="1" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"checked":"" ?> style="margin-top:12px;"> 
                  Booking: <input readonly type="text" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"":"disabled" ?> name="po_book_tgl" id="book_tgl" class="form-control date" placeholder="Tanggal Booking" value="<?php echo $POBookTgl!='//'?$POBookTgl:"" ?>">
                </label>
              </div>
              <div class="form-group">
                <div class="col-md-2">
                  <label class="control-label">ID Sales</label>
                  <input readonly type="text" class="form-control" name="SaANo" id="SaANo" value="<?php echo $SaANo ?>" />
                </div>
                <div class="col-md-7">
                  <label class="control-label">Nama Sales</label>
                  <div class="input-group">
                    <input readonly type="text" class="form-control" name="SaNm" id="SaNm" value="<?php echo $SaNm ?>">
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("sales/read") ?>/'+$('#SaANo').val(),'_blank');" class="btn btn-default" title="Link Sales"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
                <div class="col-md-3" style="height:56px;"></div>
              </div>

              <div class="form-group">
               <label class="control-label">Alamat</label>
               <textarea class="form-control" name="po_alamat" required id="csalamat" rows="3"><?php echo $POAlmt ?></textarea>
             </div>
             <div class="form-group">
              <label class="control-label">Keterangan</label>
              <textarea class="form-control" name="po_ket" id="po_ket" required rows="3"><?php echo $POKet ?></textarea>

            </div>
            <div class="form-group">
              <label class="control-label">Sopir</label>
              <input readonly type="text" class="form-control" name="po_sopir" id="po_sopir"  value="<?php echo $POSopir ?>" />
            </div>
          </div>
          <!-- /.tab-pane -->
          <div class="tab-pane active form-horizontal" id="tab2">
            <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
            <div class="row">
              <div class="panel-action col-md-1" style="width: 50px;
              display: block;
              height: 120px;
              background: #eee;
              padding: 2px;
              float: left;">
              <button disabled type="button" onclick="reset_pd()" class="btn btn-warning btn-block btn-sm" title="Reset Produk"><i class="fa fa-refresh "></i></button>
              <button disabled type="button" onclick="tambah()" class="btn btn-success btn-block btn-sm" title="Tambah Produk"><i class="fa fa-check "></i></button>
            </div>


            <div class="form-group col-md-3">
              <label>Kode <span class="msg"></span></label>
              <input readonly type="text" class="form-control" name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit"/>
            </div>
            <div class="form-group col-md-4">
              <label>Nama Produk <span class="msg"></span></label>
              <div class="input-group">
                <input readonly type="search" class="form-control" name="namaproduk" id="namaproduk" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-md-2">
              <label>Merk</label>
              <input readonly type="text" class="form-control" name="merk" id="merk" />
              <input readonly type="hidden" name="fml" id="fml" />
              <input readonly type="hidden" name="seq" id="seq" />
            </div>
            <div class="form-group col-md-2">
              <label>Satuan</label>
              <input readonly type="text" class="form-control" name="satuan" id="satuan" />
            </div>
            <!-- kolom 2 -->
            <div class="form-group col-md-1">
              <label class="control-label col-sm-4">Qty</label>
              <div class="col-sm-8">
                <input readonly placeholder="Qty" min="1" onchange="hitung()" onkeyup="hitung()" type="text" class="form-control" name="qty" id="qty" />
              </div>
            </div>
            <input readonly type="hidden" name="qtyso" id="qtyso">
            <div class="form-group col-md-2">
              <label class="control-label col-sm-3 text-left">Seri</label>
              <div class="col-sm-9">
                <input readonly type="text" class="form-control" name="seri" id="seri" />
              </div>
            </div>
            <div class="form-group col-md-2">
              <label class="control-label col-sm-4 text-left">Harga</label>
              <div class="col-sm-8">
                <input readonly type="text" class="form-control" name="harga" id="harga" />
              </div>
            </div>

            <div class="form-group col-md-6">
              <label class="control-label col-sm-1 text-left">Disc</label>
              <div class="col-sm-10">
                <div class="input-group">
                  <input readonly type="text" name="dis1" onchange="hitung()" onkeyup="hitung()" id="dis1" class="form-control input-sm" value="0">
                  <span class="input-group-addon">% +</span>
                  <input readonly type="text" name="dis2" onchange="hitung()" onkeyup="hitung()" id="dis2" class="form-control input-sm" value="0">
                  <span class="input-group-addon">% +</span>
                  <input readonly type="text" name="dis3" onchange="hitung()" onkeyup="hitung()" id="dis3" class="form-control input-sm" value="0">
                  <span class="input-group-addon">% + Rp</span>
                  <input readonly type="text" name="disrp" onchange="hitung()" onkeyup="hitung()" id="disrp" class="form-control input-sm currency" value="0">
                </div> 
              </div>
            </div>
          </div>

          <div class="row">
            <div class=" form-group col-md-3">
              <label class="control-label col-sm-3 text-left">Total</label>
              <div class="col-sm-9">
                <input readonly type="text" name="total" id="total" class="form-control currency text-right" value="0" tabindex="-1">
              </div>
            </div>
            <div class="form-group col-md-3">
              <label class="control-label col-sm-4 text-left">Pricelist</label>
              <div class="col-sm-8">
                <input readonly type="text" name="pricelist" onchange="hitung()" onkeyup="hitung()" id="pricelist" class="form-control currency text-right" value="0">
              </div>
            </div>
            <div class="form-group col-md-3">
              <label class="control-label col-sm-4 text-left">Harga SO</label>
              <div class="col-sm-8">
                <input readonly type="text" name="hrgso" id="hrgso" class="form-control currency text-right" value="0">
              </div>
            </div>
            <div class=" form-group col-md-3">
              <label class="control-label col-sm-3 text-left">Nett</label>
              <div class="col-sm-9">
                <input readonly type="text" name="nett" id="nett" onchange="hitung_dis()" onkeyup="hitung_dis()"  class="form-control currency text-right" value="0" tabindex="-1">
              </div>
            </div>   
          </div>    

          <div class="form-group">
            <?php 
            if($PSLampiranFoto != ''){
              ?>
              
              <a class="btn btn-info btn-sm" target="_blank" href="<?php echo base_url($PSLampiranFoto) ?>">Lihat Lampiran</a>
              <?php
            }
            
            ?>
          </div>
          
          <div class="table-responsive">
            <table class="table table-bordered " id="tbl_produk">
              <thead>
                <tr style="background: #ddd;">
                  <th class="text-center">No.</th>
                  <th class="text-center">KO</th>
                  <th class="text-center">Supplier</th>
                  <th class="text-center">Kode Produk</th>
                  <th style="max-width: 280px;" class="text-center">Nama Produk</th>
                  <th class="text-center">Merk</th>
                  <th class="text-center">Satuan</th>
                  <th class="text-center">Seri</th>
                  <th class="text-center">%1</th>
                  <th class="text-center">%2</th>
                  <th class="text-center">%3</th>
                  <th class="text-center">Disc Rp</th>
                  <th class="text-center">Qty SO</th>
                  <th class="text-center">Sdh Retur</th>
                  <th class="text-center">Sdh Kirim</th>
                  <th class="text-center">Qty PO</th>
                  <th class="text-center">Total</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>

        </div>

        <!-- tab 3 -->
        <div class="tab-pane" id="tab3">
          <legend>Shotcut</legend>
          <div class="form-group">
            <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("blrefpo?q=") ?>'+encodeURIComponent($('#PSANo').val()),'_blank');">Link BL / Pengakuan Pembelian</button>
            <button type="button" class="btn btn-danger" onclick="shorcut_bl()">Buat Baru : BL / Pengakuan Pembelian</button>
          </div>
        </div>
        <!-- end tab -->
      </div> <!-- konten -->
    </div>

  </div>
  <div class="box-footer">
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  var locale = "en-US";
  $(function(){
    tampil_pd();
    init();
  });

  function init() {
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else
          return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});
      });
    });
  }

  function tampil_pd() {
    PSANo = $('#PSANo').val();
    so  = $('#SOANo').val();
    $.ajax({
      url: site+"porefso/get_produk_po_edit/read",
      type: "post",
      data: { 'PSANo':PSANo, 'so':so }
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      hitung_total_po();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function hitung_total_po(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[16]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#total_po").val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function edit_pdpo(a,s){
    seq = s;
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    fml = $($(tr).find("td")[1]).text();
    pdano = $($(tr).find("td")[3]).text();
    pdnm  = $($(tr).find("td")[4]).text();
    pdmr  = $($(tr).find("td")[5]).text();
    pdst  = $($(tr).find("td")[6]).text();
    pdsr  = $($(tr).find("td")[7]).text();
    dis1  = $($(tr).find("td")[8]).text();
    dis2  = $($(tr).find("td")[9]).text();
    dis3  = $($(tr).find("td")[10]).text();
    disrp = $($(tr).find("td")[11]).text();
    qty   = $($(tr).find("td")[12]).text();
    qtypo = $($(tr).find("td")[15]).text();
    total = $($(tr).find("td")[16]).text();
    nett = $(tr).find("td>.nett").val();
    hrgso = $(tr).find("td>.hrgso").val();
    pl = $(tr).find("td>.pl").val();

    $("#produk").val(pdano);
    $("#namaproduk").val(pdnm);
    $("#merk").val(pdmr);
    $("#satuan").val(pdst);
    $("#seri").val(pdsr);
    $("#qtyso").val(qty);
    $("#qty").val(qtypo.trim());
    $("#dis1").val(dis1);
    $("#dis2").val(dis2);
    $("#dis3").val(dis3);
    $("#disrp").val(disrp);
    $('#total').val(total);
    $('#hrgso').val(parseFloat(hrgso).toLocaleString(locale, {minimumFractionDigits: 2}));
    $('#nett').val(parseFloat(nett).toLocaleString(locale, {minimumFractionDigits: 2}));
    $('#pricelist').val(parseFloat(pl).toLocaleString(locale, {minimumFractionDigits: 2}));

    hpp = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));
    hpp = hpp*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));
    hpp = hpp*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));
    hpp = hpp*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));

    $('#harga').val(parseFloat(hpp).toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function shorcut_bl(){
    if ($('#po_sts').val()=="SUDAH BL") {
      showMsg('Peringatan','Data PO Sudah Pernah Dibuat BLnya');
    }else{
          window.open('<?php echo site_url("blrefpo/create") ?>/'+$('#PSANo').val().replace('/','-'),'_blank');
    }
  }
</script>