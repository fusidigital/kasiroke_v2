      <div class="box box-danger">
        <div class="box-body">
          <section class="col-md-6">
            <div class="form-group col-md-12">
              <label for="char">PO#</label>
              <div class="input-group">
                <input type="text" class="form-control input-sm" disabled name="POANo" id="POANo" placeholder="Nomor PO" value="<?php echo $POANo ?>" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#id_sup').val(),'_blank');" class="btn btn-sm btn-default" title="Link PO"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="col-md-3">
                <label for="varchar">ID Supplier</label>
                <input type="text" class="form-control input-sm" disabled required name="id_sup" id="id_sup" placeholder="ID Supplier" value="<?php echo $SpANo ?>" />
              </div>
              <div class="col-md-9">
                <label for="varchar">Supplier</label>
                <div class="input-group">
                  <input type="text" class="form-control input-sm" disabled name="nama_sup" id="nama_sup" placeholder="Nama Supplier" value="<?php echo $SpNm ?>" />
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#id_sup').val(),'_blank');" class="btn btn-sm btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <section class="col-md-3">
            <div class="form-group">
              <label for="char">Tanggal</label>
              <input type="text" class="form-control input-sm" disabled name="po_tgl" id="po_tgl" placeholder="Tanggal" value="<?php echo $POTgl ?>" />
            </div>
            <div class="form-group">
              <label for="char">Tag</label>
              <input type="text" class="form-control input-sm" disabled name="po_tag" id="po_tag" placeholder="Tag" value="<?php echo $POTag ?>" />
            </div>
          </section>
          <section class="col-md-3">
            <div class="form-group">
              <label for="char">Status</label>
              <input type="text" readonly class="form-control input-sm sts" name="po_status" id="po_status" value="<?php echo $status_bm ?>">
            </div>
            <div class="form-group">
              <label for="char">Total</label>
              <div class="input-group">
                <span class="input-group-addon">Rp</span>
                <input type="text" id="total_po" disabled class="form-control input-sm text-right" name="po_total" id="po_total" >
              </div>
            </div>
          </section>

          <div class="nav-tabs-custom col-md-12">
            <ul class="nav nav-tabs">
              <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
              <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
            </ul>
            <div class="tab-content">
              <!-- /.tab-pane -->
              <div class="tab-pane row" style="margin:0" id="tab1">
                <legend>Keterangan PO</legend>
                <div class="form-group">
                  <label class="checkbox-inline"><input type="checkbox" disabled name="memo" id="memo"  value="Y" <?php echo $POstMemo=="Y"?"checked":"" ?> /> Memo</label>
                  <label class="checkbox-inline"><input type="checkbox" disabled name="pajangan" id="pajangan"  value="Y" <?php echo $POstPj=="Y"?"checked":"" ?> /> Pajangan</label>
                  <label class="checkbox-inline form-inline">
                    <input type="checkbox" name="booking" disabled id="booking" value="1" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"checked":"" ?> style="margin-top:12px;"> 
                    Booking: <input type="text" disabled name="po_book_tgl" id="book_tgl" class="form-control input-sm date" placeholder="Tanggal Booking" value="<?php echo $POBookTgl!='//'?$POBookTgl:"" ?>">
                  </label>
                </div>
                <div class="form-group">
                  <div class="col-md-9">
                    <label class="control-label">Sales</label>
                    <div class="input-group">
                      <div class="input-group-btn" style="min-width:200px">
                        <input type="text" class="form-control input-sm" disabled name="SaANo" value="<?php echo $SaANo!=NULL?$SaANo:'' ?>" placeholder="ID/Nama Sales" id="SaANo">
                      </div>
                      <input type="text" class="form-control input-sm" name="SaNm" value="<?php echo $SaANo!=NULL?$SaNm:'' ?>" id="SaNm" readonly>
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#SaANo').val(),'_blank');" class="btn btn-sm btn-default" title="Link Sales"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-md-9">
                    <label class="control-label">Gudang</label>
                    <div class="input-group">
                      <input type="text" class="form-control input-sm" disabled required name="GdKd" id="GdKd" placeholder="Ketik ID gudang atau nama gudang min 2 digit" value="<?php echo $GdKd.' - '.$GdNm ?>" />
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdKd').val(),'_blank');" class="btn btn-sm btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <label class="control-label">ID Gudang</label>
                    <input type="text" disabled class="form-control input-sm" required name="GdANo" id="GdANo" value="<?php echo $GdANo ?>">
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-md-9">
                   <label class="control-label">Alamat</label>
                   <textarea class="form-control" disabled name="po_alamat" required id="gdalamat" rows="3"><?php echo $POAlmt ?></textarea>
                 </div>
                 <div class="col-md-3">
                   <label class="control-label">Keterangan Nomor SO</label>
                   <textarea class="form-control" disabled name="po_ketso" rows="3"><?php echo $POKetRefSO ?></textarea>
                 </div>
               </div>
               <div class="form-group">
                <div class="col-md-9">
                  <label class="control-label">Keterangan</label>
                  <textarea class="form-control" disabled name="po_ket" required rows="3"><?php echo $POKet ?></textarea>
                </div>
              </div>
              <div class="form-group">
                <div class="col-md-9">
                  <label class="control-label">Sopir</label>
                  <input type="text" class="form-control input-sm" disabled name="po_sopir" id="po_sopir"  value="<?php echo $POSopir ?>" />
                </div>
              </div>
            </div>
            <!-- /.tab-pane -->
            <div class="tab-pane active row" style="margin:0" id="tab2">
              <legend>Detail Produk</legend>
              <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
                <div class="form-group">
                  <div class="input-group">
                    <span class="input-group-addon"><strong>Produk : </strong></span>
                    <div class="input-group-btn">
                      <button type="button" onclick="cari_produk()" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-search"></i></button>
                    </div>
                    <input style="width: 30%" type="search" readonly class="form-control input-sm" name="produk" id="produk" autocomplete="off">
                    <input style="width: 30%" type="search" readonly="" class="form-control input-sm" name="namaproduk" id="namaproduk">
                    <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="merk" id="merk">
                    <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="satuan" id="satuan">
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo base_url('produk') ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <div class="input-group">
                    <span class="input-group-addon"><strong>QTY : </strong></span>
                    <input placeholder="Qty" readonly onKeydown="Javascript: if (event.keyCode==13) tambah_produk_cek();" onchange="hitung()" onkeyup="hitung()" type="text" class="form-control input-sm enter" name="qty" id="qty"/>

                    <span class="input-group-addon"><strong>Seri : </strong></span>
                    <input type="text" readonly class="form-control input-sm" name="seri" id="seri" style="width: 130px">

                    <span class="input-group-addon"><strong>Harga Rp : </strong></span>
                    <input type="text" name="hrg_beli" onchange="hitung()" onkeyup="hitung()" id="hrg_beli" style="width: 130px" readonly class="form-control input-sm currency text-right" value="0">
                    <input type="hidden" name="qtybm" id="qtybm" value="0">
                    <input type="hidden" name="hjknet" id="hjknet" value="0">
                    <input type="hidden" name="pdfml" id="pdfml" value="N">
                    <input type="hidden" name="inseq" id="inseq" value="0">

                    <span class="input-group-addon"><strong>Disc. : </strong></span>
                    <input type="number" max="100" readonly name="dis1" onchange="hitung()" onkeyup="hitung()" id="dis1" class="form-control input-sm" value="0">
                    <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
                    <input type="number" max="100" readonly name="dis2" onchange="hitung()" onkeyup="hitung()" id="dis2" class="form-control input-sm" value="0">
                    <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
                    <input type="number" max="100" readonly name="dis3" onchange="hitung()" onkeyup="hitung()" id="dis3" class="form-control input-sm" value="0">
                    <span class="input-group-addon" style="background: #eeeeee;border: none;">% + Rp</span>
                    <input type="text" name="disrp" readonly onchange="hitung()" onkeyup="hitung()" id="disrp" class="form-control input-sm currency" value="0">

                  </div>
                </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon"><strong>DPP : </strong></span>
                  <input type="text" name="dpp" id="dpp" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
                  <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>
                  <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
                  <span class="input-group-addon"><strong>Pricelist Rp : </strong></span>
                  <input type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">
                  <span class="input-group-addon"><strong>Nett Rp : </strong></span>
                  <input type="text" name="nett" id="nett" readonly onchange="hitung_dis()" onkeyup="hitung_dis()" class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
                </div>
              </div>
              <div class="datatable col-md-12">
                <div class="table-responsive">
                  <table class="table table-bordered " id="tbl_produk">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th class="text-center">Formula</th>
                        <th></th>
                        <th class="text-center">Kode Produk</th>
                        <th class="text-center">Nama Produk</th>
                        <th class="text-center">Merk</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-center">Seri</th>
                        <?php if (cek_akses('hpp')){ ?>
                          <th class="text-center">%1</th>
                          <th class="text-center">%2</th>
                          <th class="text-center">%3</th>
                          <th class="text-center">Disc Rp</th>
                          <th class="text-center">Nett</th>
                        <?php } ?>
                        <th class="text-center">Qty</th>
                        <th class="text-center">BM</th>
                        <?php if (cek_akses('hpp')){ ?>
                          <th class="text-center">Total</th>
                        <?php } ?>
                        <th class="text-center">SJ</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- tab 3 -->
            <div class="tab-pane row" style="margin:0" id="tab3">
              <legend>Shotcut</legend>
              <div class="form-group">
                <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bmrefpo?q=") ?>'+encodeURIComponent($('#POANo').val()),'_blank');">Link BM / Barang Masuk</button>
                <button type="button" class="btn btn-danger" onclick="sortcut()">Buat Baru : BM / Barang Masuk</button>
              </div>
            </div>
            <!-- end tab -->
          </div> <!-- konten -->
        </div>
        <div><p>Akses Terakhir <?php echo $user ?> Pada : <?php echo $lastgl; ?></p></div>

      </div>
    </div>
  </section>

  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
  <script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>

  <script type='text/javascript'>
    var site = "<?php echo site_url();?>";
  //var locale = navigator.language || navigator.userLanguage;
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
    POANo = $('#POANo').val();
    $.ajax({
      url: site+"poaproval/get_produk_po/read",
      type: "post",
      data: {'POANo':POANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      $(".sp").show();
      hitung_total_po();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }
  function hitung_total_po(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[15]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#total_po").val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function sortcut(){
    if ($('#btnstslock').val()=="Y") {
      showMsg('Peringatan','Po sudah di lock, tidak dapat di bm');
    }else{
      window.open('<?php echo site_url("bmrefpo/create") ?>/'+$('#POANo').val().replace('/','_'),'_blank');
    }
  }
  function edit_pdpo(a,s){
    ket = "u";
    seq = s;
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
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
    dpp   = $($(tr).find("td>.hdpp")).text();
    pl = $($(tr).find("td>.pl")).text();
    qty   = $($(tr).find("td")[13]).text();
    qtybm   = $($(tr).find("td")[14]).text();
    total = $($(tr).find("td")[15]).text();
    inseq = $($(tr).find("td>.inseq")).val();

    hbeli = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));
    hbeli = hbeli*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));
    hbeli = hbeli*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));
    hbeli = hbeli*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));

    $("#produk").val(pdano);
    $("#namaproduk").val(pdnm);
    $("#merk").val(pdmr);
    $("#satuan").val(pdst);
    $("#seri").val(pdsr);
    $("#inseri").val(pdsr);
    $("#qty").val(qty);
    $("#qtybm").val(qtybm);
    $("#dis1").val(dis1);
    $("#dis2").val(dis2);
    $("#dis3").val(dis3);
    $("#disrp").val(disrp);
    $('#total').val(total);
    $('#nett').val(nett);
    $('#pricelist').val(pl);
    $('#dpp').val(dpp);
    $('#hrg_beli').val(parseFloat(hbeli.toFixed(2)).toLocaleString(locale, {minimumFractionDigits: 2}));
    $('#inseq').val(inseq);
    hitung();
  }
</script>