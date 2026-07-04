<div class="box box-primary">
  <div class="box-header with-border">
    <?php 
    $locked = ($SHLock=="Y"?"":"display:none;");
    if ($SHLock=="Y") {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
    } else {
      echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
    }
    ?>
    <button type="button" id="btnstslock" value="<?php echo $SHLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>

  </div>
  <div class="box-body">
    <div class="col-sm-12">
      <div class="col-md-4 form-group">
        <label>Setting Harga</label>
        <input readonly type="text"  class="form-control col-md-10" name="SHANo" id="SHANo" value="<?php echo $SHANo; ?>" />
      </div>
      <div class="col-md-4 form-group">
        <label>Tanggal Buat</label>
        <input readonly type="text" class="form-control date" name="SHTgl" id="SHTgl" value="<?php echo $SHTgl; ?>" />
      </div>
      <div class="col-md-4 form-group">
        <label>Tanggal Rencana</label>
        <input readonly  value="<?php echo $SHTglRnc; ?>" type="text" class="form-control date" name="SHTglRnc" id="SHTglRnc" />
      </div>
      <div class="form-group">
        <label>Keterangan</label>
        <textarea readonly class="form-control" name="ket" id="ket"><?php echo $SHKet; ?></textarea>
      </div>
      <div class="col-md-12">
       <h1><span class="text-danger" id="msg_pd"></span></h1> 
     </div>
   </div>

   <div class="nav-tabs-custom" id="po_tab">
    <ul class="nav nav-tabs">
      <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Daftar Produk</a></li>
      <li class=""><a href="#tab2" data-toggle="tab" aria-expanded="false">Detail Harga</a></li>
      <li class=""><a href="#tab3" onclick="his_realisasi()" data-toggle="tab" aria-expanded="false">Realisasi</a></li>
    </ul>
    <div class="tab-content bg">
      <!-- tab info produk -->
      <div class="tab-pane active" id="tab1">
        <div class="table-responsive" style="height: 500px;overflow-y: auto;">
          <br>
          <table class="table table-bordered table-stripped" id="tbl_produk">
            <thead>
              <tr>
                <th>No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Merk</th>
                <th>Satuan</th>
                <th style="color: red">Pricelist</th>
                <th class="text-center">%1</th>
                <th class="text-center">%2</th>
                <th class="text-center">%3</th>
                <th style="color: red">Harga JK</th>
                <th class="text-center">%1</th>
                <th class="text-center">%2</th>
                <th class="text-center">%3</th>
                <th style="color: red">Harga JK MIN</th>
                <th class="text-center">%1</th>
                <th class="text-center">%2</th>
                <th class="text-center">%3</th>
                <th style="color: red">Harga JD</th>
                <th class="text-center">%1</th>
                <th class="text-center">%2</th>
                <th class="text-center">%3</th>
                <th style="color: red">Harga JD Min</th>
                <th class="text-center">%1</th>
                <th class="text-center">%2</th>
                <th class="text-center">%3</th>
                <th style="color: red">Harga Beli</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
      <!-- tab produk -->
      <div class="tab-pane" id="tab2">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>Produk : </strong></span>
            <input style="width: 20%" type="search" readonly class="form-control input-sm input-sm " name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit"/>
            <input style="width: 40%" type="search" readonly class="form-control input-sm input-sm " name="namaproduk" id="namaproduk" />
            <input style="width: 20%" type="search" readonly class="form-control input-sm input-sm" name="merk" id="merk" />
            <input style="width: 20%" type="search" readonly class="form-control input-sm input-sm" name="satuan" id="satuan" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
        <div class="row">
         <div class="col-md-5">
          <div class="panel panel-default">
            <div class="panel-heading"><U><b>Harga Saat Ini</b></U></div>
            <div class="panel-body">
              <div class="form-group">
                <label class="control-label">price List</label>
                <input readonly type="text" class="form-control input-sm" name="pricelist1" id="pricelist1"  value="0" />
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hjk_dis11" onkeyup="" id="hjk_dis11" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hjk_dis22" onkeyup="" id="hjk_dis22" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hjk_dis33" onkeyup="" id="hjk_dis33" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% = </span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JK</span></label>
                <div class="input-group">
                  <input readonly type="text" name="hjk1" id="hjk1" class="form-control input-sm text-right " value="0">
                </div>
              </div>
              <!-- harga jual min -->
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hjkmin_d11" id="hjkmin_d11" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hjkmin_d22" id="hjkmin_d22" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hjkmin_d33" id="hjkmin_d33" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% = </span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JK Min</span></label>
                <div class="input-group">
                  <input readonly type="text" name="hjk_min1" id="hjk_min1" class="form-control input-sm text-right " value="0">
                </div>
              </div>

              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hd11" id="hd11" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hd22" id="hd22" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hd33" id="hd33" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JD</span></label>
                <div class="input-group">
                  <input readonly type="text" name="hdd1" id="hdd1" class="form-control input-sm text-right " value="0">
                </div>
              </div>
              <!-- harga jual min -->
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hdmin11" id="hdmin11" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hdmin22" id="hdmin22" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hdmin33" id="hdmin33" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% = </span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JD Min</span></label>
                <div class="input-group">
                  <input readonly type="text" name="hddmin1" id="hddmin1" class="form-control input-sm text-right " value="0">
                </div>
              </div> 
              <!-- hpp -->

              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hpp11" id="hpp11" class="form-control input-sm text-right" value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hpp22" id="hpp22" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hpp33" id="hpp33" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <!-- stop harga saat ini-->
              <div class="col-md-3">
                <label>Harga Beli</label>
                <div class="input-group">
                  <input readonly type="text" name="hppp1
                  " id="hppp1" class="form-control input-sm text-right " value="0"/>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- harga setting -->

        <div class="col-md-6">
          <div class="panel panel-default">
            <div class="panel-heading"><u><b>Rencana Setting Harga</b></u></div>
            <div class="panel-body">
              <div class="form-group">
                <label class="control-label red">price List</label>
                <input readonly type="text" onchange="hitung_diskon()" onkeyup="hitung_diskon()" class="form-control input-sm currency" name="rpricelist" id="rpricelist"  value="0" />
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="rhjk_dis1" onchange="hitung_diskon()" onkeyup="hitung_diskon()" id="rhjk_dis1" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="rhjk_dis2" onchange="hitung_diskon()" onkeyup="hitung_diskon()" id="rhjk_dis2" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="rhjk_dis3" onchange="hitung_diskon()" onkeyup="hitung_diskon()" id="rhjk_dis3" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% = Rp.</span>
                </div>
              </div>
              <div class="col-md-3">
                <b class="red">Harga JKK</b>
                <div class="input-group">
                  <input readonly type="text" name="rhjk" id="rhjk" class="form-control input-sm text-right " value="0">
                </div>
              </div>
              <!-- harga jual min -->
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhjkmin_d1" id="rhjkmin_d1" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhjkmin_d2" id="rhjkmin_d2" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhjkmin_d3" id="rhjkmin_d3" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% = Rp.</span>
                </div>
              </div>
              <div class="col-md-3">
                <b class="red">Harga JK Min</b>
                <div class="input-group">
                  <input readonly type="text" name="rhjk_min" id="rhjk_min" class="form-control input-sm text-right " value="0">
                </div>
              </div>

              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhd1" id="rhd1" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhd2" id="rhd2" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhd3" id="rhd3" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% = Rp.</span>
                </div>
              </div>
              <div class="col-md-3">
                <b class="red">Harga JD</b>
                <div class="input-group">
                  <input readonly type="text" name="rhd" id="rhd" class="form-control input-sm text-right " value="0">
                </div>
              </div>
              <!-- harga jual min -->
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhdmin1"  id="rhdmin1" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhdmin2" id="rhdmin2" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhdmin3" id="rhdmin3" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% = Rp.</span>
                </div>
              </div>
              <div class="col-md-3">
                <b class="red">Harga JD Min</b>
                <div class="input-group">
                  <input readonly type="text" name="rhdmin" id="rhdmin" class="form-control input-sm text-right " value="0">
                </div>
              </div> 
              <!-- hpp -->
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhpp1" id="rhpp1" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">

                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhpp2" id="rhpp2" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% +</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="rhpp3" id="rhpp3" class="form-control input-sm text-right " value="0">
                  <span class="input-group-addon">% = Rp.</span>
                </div>
              </div>

              <div class="col-md-3">
                <label><span>Harga Beli</span></label>
                <div class="input-group">
                  <input readonly type="text" name="rhpp" id="rhpp" class="form-control input-sm text-right " value="0">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
    <div class="tab-pane" id="tab3">
      <table class="table table-bordered" id="tbl_realisasi" style="width: 50%;">
        <thead>
          <tr>
            <th>Waktu Realisasi</th>
            <th>Oleh User</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="box-footer">
  <i>Terakhir diakses oleh : <strong><?= $SHLsUsrNm ?></strong> Pada <strong><?= last_tgl($SHLsUpd) ?></strong></i>
</div>
<!-- box end -->
</div>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  var locale = "en-US";

  detail_produk();

  function get_harga(PdANo){
    $.ajax({
      url: site+"sethrg/get_hargaproduk",
      type: "post",
      data: {'PdANo':PdANo}
    })
    .done(function (data){
      var obj = JSON.parse(data);
      $('#pricelist1').val(obj[0].pl);
      $('#hjk_dis11').val(obj[0].PdHrgJKPs1);
      $('#hjk_dis22').val(obj[0].PdHrgJKPs2);
      $('#hjk_dis33').val(obj[0].PdHrgJKPs3);
      $('#hjk1').val(obj[0].hjkmin);

      $('#hjkmin_d11' ).val(obj[0].PdHrgJKMinPs1);
      $('#hjkmin_d22' ).val(obj[0].PdHrgJKMinPs2);
      $('#hjkmin_d33' ).val(obj[0].PdHrgJKMinPs3);
      $('#hjk_min1').val(obj[0].hjk);

      $('#hd11' ).val(obj[0].PdHrgJDPs1);
      $('#hd22' ).val(obj[0].PdHrgJDPs2);
      $('#hd33' ).val(obj[0].PdHrgJDPs3);
      $('#hdd1').val(obj[0].jd);

      $('#hdmin11').val(obj[0].PdHrgJDMinPs1);
      $('#hdmin22').val(obj[0].PdHrgJDMinPs2);
      $('#hdmin33').val(obj[0].PdHrgJDMinPs3);
      $('#hddmin1').val(obj[0].jdmin);

      $('#hpp11' ).val(obj[0].PdHrgBeliPs1);
      $('#hpp22').val(obj[0].PdHrgBeliPs2);
      $('#hpp33').val(obj[0].PdHrgBeliPs3);
      $('#hppp1').val(obj[0].hpp);

    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }

  function read_detail(a,s){
    ket = "u";
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    $('#po_tab a[href="#tab2"]').tab('show');
    $('#produk').val($($(tr).find("td")[1]).text());
    $('#namaproduk').val($($(tr).find("td")[2]).text());
    $('#merk').val($($(tr).find("td")[3]).text());
    $('#satuan').val($($(tr).find("td")[4]).text());
    get_harga($($(tr).find("td")[1]).text());
    // rencana
    $('#rpricelist').val($($(tr).find("td")[5]).text());
    $('#rhjk_dis1').val($($(tr).find("td")[6]).text());
    $('#rhjk_dis2').val($($(tr).find("td")[7]).text());
    $('#rhjk_dis3').val($($(tr).find("td")[8]).text());
    $('#rhjk').val($($(tr).find("td")[9]).text());
    $('#rhjkmin_d1' ).val($($(tr).find("td")[10]).text());
    $('#rhjkmin_d2' ).val($($(tr).find("td")[11]).text());
    $('#rhjkmin_d3' ).val($($(tr).find("td")[12]).text());
    $('#rhjk_min').val($($(tr).find("td")[13]).text());
    $('#rhd1' ).val($($(tr).find("td")[14]).text());
    $('#rhd2' ).val($($(tr).find("td")[15]).text());
    $('#rhd3' ).val($($(tr).find("td")[16]).text());
    $('#rhd').val($($(tr).find("td")[17]).text());
    $('#rhdmin1').val($($(tr).find("td")[18]).text());
    $('#rhdmin2').val($($(tr).find("td")[19]).text());
    $('#rhdmin3').val($($(tr).find("td")[20]).text());
    $('#rhdmin').val($($(tr).find("td")[21]).text());
    $('#rhpp1' ).val($($(tr).find("td")[22]).text());
    $('#rhpp2').val($($(tr).find("td")[23]).text());
    $('#rhpp3').val($($(tr).find("td")[24]).text());
    $('#rhpp').val($($(tr).find("td")[25]).text().trim());
  }

  function detail_produk() {
    SHANo = $('#SHANo').val();
    PdANo = $('#PdANo').val();
    $.ajax({
      url: site+"sethrg/get_produk/read",
      type: "post",
      data: {
        'SHANo':SHANo
      }
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }

</script>