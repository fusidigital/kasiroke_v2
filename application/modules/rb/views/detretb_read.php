      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <section class="col-sm-6">
              <div class="form-group">
                <div class="col-sm-7">
                  <label >RB#</label>
                  <input type="text" class="form-control" readonly name="RBANo" id="RBANo" placeholder="Nomor RB" value="<?php echo $RBANo ?>" />
                </div>
                <div class="col-sm-5">
                  <label >Kontra Bon</label>
                  <div class="input-group">
                    <input type="text" class="form-control" readonly name="kontra_bon" id="kontra_bon" placeholder="" value="<?php echo $kontra_bon ?>" />
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("kontrabon") ?>?q='+$('#kontra_bon').val(),'_blank');" class="btn btn-default" title="Link Kontra Bon"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <div class="col-sm-3">
                  <label for="varchar">ID Supplier</label>
                  <input type="text" class="form-control" readonly name="id_sup" id="id_sup"  value="<?php echo $SpANo ?>" />
                </div>
                <div class="col-sm-9">
                  <label for="varchar">Supplier</label>
                  <div class="input-group">
                    <input type="text" class="form-control" readonly name="nama_sup" id="nama_sup" value="<?php echo $SpNm ?>" />
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#id_sup').val(),'_blank');" class="btn btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                  <input type="hidden" name="konsy" id="konsy" value="<?php echo $RBKonsy ?>">
                </div>
              </div>
              <div class="form-group">
                <div class="col-sm-3">
                  <label for="varchar">ID Sales</label>
                  <input type="text" class="form-control" readonly name="id_sales" id="id_sales" value="<?php echo $SaANo ?>" />
                </div>
                <div class="col-sm-9">
                  <label for="varchar">Sales</label>
                  <div class="input-group">
                    <input type="text" class="form-control" readonly name="nama_sales" id="nama_sales" value="<?php echo $SaNm ?>" />
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#id_sales').val(),'_blank');" class="btn btn-default" title="Link Sales"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <section class="col-md-offset-2 col-sm-6 col-md-4">
              <div class="form-group">
                <label>Tanggal</label>
                <input type="text" class="form-control" readonly name="tgl" id="tgl" placeholder="Tanggal" value="<?php echo $RBTgl ?>" />
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">Total </span>
                  <input type="text" id="total" name="total" readonly class="form-control text-right input-lg">
                </div>
              </div>
            </section>
          </div>

          <div class="nav-tabs-custom" id="po_tab">
            <ul class="nav nav-tabs">
              <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
              <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
            </ul>
            <div class="tab-content">
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab1">
                <legend>Keterangan RB</legend>
                <div class="form-group">
                 <label class="control-label">Keterangan</label>
                 <textarea class="form-control" name="rbket" readonly id="rbket" rows="3"><?php echo $RBKet ?></textarea>
               </div>
               <div class="form-group">
                <label class="control-label">Tag</label>
                <select class="form-control" name="tag" id="tag" disabled>
                  <option></option>
                </select>
              </div>
            </div>
            <!-- /.tab-pane -->
            <div class="tab-pane active" id="tab2">
              <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
              <div class="row" style="margin-top:15px;">
                <div class="table-responsive">
                  <table class="table table-bordered " id="tbl_produk">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th class="text-center">Fml</th>
                        <th class="text-center">No Produk</th>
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
                        <th class="text-center">BK</th>
                        <th class="text-center">Total</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- tab 3 -->
            <div class="tab-pane" id="tab3">
              <legend>Shotcut</legend>
              <div class="form-group">
                <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bkrefrb?q=") ?>'+encodeURIComponent($('#RBANo').val()),'_blank');">Link BK</button>
                <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bkrefrb/create") ?>/'+$('#RBANo').val().replace('/','_'),'_blank');">Buat Baru : BK / Barang Keluar</button>
              </div>
            </div>
            <!-- end tab -->
          </div> <!-- konten -->
        </div>
      </div>
    </div>

    <script type='text/javascript'>
      var site = "<?php echo site_url();?>";
  //var locale = navigator.language || navigator.userLanguage;
  var locale = "en-US";
  tampil_pd();
  function tampil_pd() {
    RBANo = $('#RBANo').val();
    $.ajax({
      url: site+"rb/get_produk/read",
      type: "post",
      data: {'RBANo':RBANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      $(".sp").show();
      hitung_total();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }

  function hitung_total(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[14]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#total").val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function hitung_total_rb(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[14]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#total_rb").val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  }
  
  function tambah() {
    if (valid("#tab2")) {
      RBANo   = $('#RBANo').val();
      PdANo   = $('#produk').val();
      pdnama  = $('#namaproduk').val();
      DRBQty  = $('#qty').val();
      DRBSeq  = $('#tbl_produk tbody>tr').length+1;
      PdSeri  = $('#seri').val();
      dis1    = $('#dis1').val();
      dis2    = $('#dis2').val();
      dis3    = $('#dis3').val();
      disrp   = $('#disrp').val();
      PdHarga   = $('#nett').val();
      ket = seq!=0?"edit":null;
      hitung();

      $.ajax({
        url: site+"rb/tambah_produk",
        type: "post",
        data: {
          'RBANo':RBANo, 'PdANo': PdANo, 'DRBSeq': DRBSeq, 'PdSeri': PdSeri, 'DRBQty': DRBQty, 'PdHarga': PdHarga,
          'dis1':dis1, 'dis2':dis2, 'dis3':dis3, 'disrp':disrp, 'ket':ket
        }
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
        $(".edt").hide();
        $(".sp").show();
        reset_pd();
        hitung_total_rb();
        $("#msg_pd").html("");
        seq = 0;
        $("#btn_tambah_pd").html('<i class="fa fa-plus"></i>');
        $("#btn_tambah_pd").attr("title",'Tambah Produk');
        if (ket=="edit") {
          toast("Produk <strong>"+PdANo+" - "+pdnama+"</strong> berhasil diedit");
        } else {
          toast("Produk <strong>"+PdANo+" - "+pdnama+"</strong> berhasil ditambahkan");
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR);
      });
    }
  }

</script>