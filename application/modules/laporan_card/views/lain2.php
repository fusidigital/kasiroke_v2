<div class="row" style="margin: 0 -5px;">
  <div class="col-sm-3">
    <a onclick="show_filter_lain2()" href="#" class="btn btn-info btn-block btn-sm"><i class="fa fa-filter"></i> Filter</a>
  </div>
  <div class="col-sm-3">
    <button onclick="lain2()" title="Tampilkan" class="btn btn-warning btn-block btn-sm"><i class="fa fa-search"></i></button>
  </div>
  <div class="col-sm-3">
    <button onclick="print_ipage()" title="Cetak" class="btn btn-primary btn-block btn-sm"><i class="fa fa-print"></i></button>
  </div>
  <div class="col-sm-3">
    <button onclick="tableToExcel_iframe('tabel_excel', 'QHomepro');" title="Export Excel" class="btn btn-danger btn-block btn-sm"><i class="fa fa-file-excel-o"></i></button>
  </div>
</div>
<div class="col-md-12">
  <div class="radio lap">
    <label><input type="radio" checked="true" name="pilih_lain" value="Point Customer"> Histori Point Customer</label>
    <label><input type="radio" checked="true" name="pilih_lain" value="Rencana Setting Harga"> Rencana Setting Harga</label>
    <label><input type="radio" name="pilih_lain" value="Setting Promo Diskon [Produk]"> Setting Promo Diskon [Produk]</label>
    <label><input type="radio" name="pilih_lain" value="Setting Promo Diskon [Merk]"> Setting Promo Diskon [Merk]</label> 
    <label><input type="radio" name="pilih_lain" value="Pembelian-Penjualan dan Sisa Stok"> Pembelian-Penjualan dan Sisa Stok</label>     
    <label><input type="radio" name="pilih_lain" value="Data Customer"> Data Customer</label><br>
    <label><input type="radio" name="pilih_lain" value="[Detail] - Point Customer"> [Detail] - Point Customer</label>
    <label><input type="radio" name="pilih_lain" value="[Rekap] - Point Customer"> [Rekap] - Point Customer</label>
    <label><input type="radio" name="pilih_lain" value="Sell-in - Sell Out Perbulan Merk"> Sell-in - Sell Out Perbulan</label>
    <label><input type="radio" name="pilih_lain" value="Hitung Ulang Stok"> Hitung Ulang Stok</label> <br>
    <label><input type="radio" name="pilih_lain" value="omset sales"> Omset Sales Berdasarkan Pengiriman</label>
    <label><input type="radio" name="pilih_lain" value="omset bulan"> Omset Perbulan</label><br />
    <label><input type="radio" name="pilih_lain" value="omset hari"> Omset Perhari</label><br />
    <label><input type="radio" name="pilih_lain" value="newpost"> Pencapaian New Post</label><br />
    <label><input type="radio" name="pilih_lain" value="kgudang"> Kinerja Gudang</label>
  </div>
</div>

<script type="text/javascript">
  function show_filter_lain2() {
    pilih = $('input[name=pilih_lain]:checked').val();
    $('#filter_lain2').modal('show');
    show_tablain();
    filter_lain();
  }

  function show_tablain(){
    $('[href="#lltab1"]').closest('li').show();
    $('[href="#lltab2"]').closest('li').show();
    $('[href="#lltab3"]').closest('li').show();
    $('[href="#llhpp"]').closest('li').show();
    $('[href="#lncus"]').closest('li').show();
    $('[href="#llsup"]').closest('li').show();
    $('[href="#lldetail"]').closest('li').hide();
  }
  function filter_lain(){
    tipe = $('input[name=pilih_lain]:checked').val();
    if (tipe=="Rencana Setting Harga") {
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();

    }else if(tipe=="Point Customer"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();
      $('[href="#lltab3"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();

    }else if(tipe=="Setting Promo Diskon [Produk]"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();

    }else if(tipe=="Setting Promo Diskon [Merk]"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();

    }else if(tipe=="Pembelian-Penjualan dan Sisa Stok"){
      $('[href="#lncus"]').closest('li').show();
      $('[href="#lncus"]').closest('li').hide();

    }else if(tipe=="Data Customer"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lltab1"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();
      $('[href="#lltab3"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();

    }else if(tipe=="[Detail] - Point Customer"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();
       $('[href="#lltab3"]').closest('li').hide();

    }else if(tipe=="[Rekap] - Point Customer"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();
      $('[href="#lltab3"]').closest('li').hide();

    }else if(tipe=="Sell-in - Sell Out Perbulan Merk"){
    $('[href="#lltab2"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();

    } else if(tipe=="Hitung Ulang Stok"){
      $('[href="#lncus"]').closest('li').show();
      $('[href="#llsup"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();

    } else if(tipe=="omset sales"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();
      $('[href="#lltab3"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();
    }else if(tipe=="omset bulan"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();
      $('[href="#lltab3"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();
    }else if(tipe=="omset hari"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();
      $('[href="#lltab3"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();
    }else if(tipe=="newpost"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();
      $('[href="#lltab3"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();
    }else if(tipe=="kgudang"){
      $('[href="#llhpp"]').closest('li').hide();
      $('[href="#lltab2"]').closest('li').hide();
      $('[href="#lltab3"]').closest('li').hide();
      $('[href="#llsup"]').closest('li').hide();
      $('[href="#lncus"]').closest('li').hide();
      $('[href="#lldetail"]').closest('li').show();
    }
  }

  function lain2() {
    tgl1 = $('#ln_tgl1').val();
    tgl2 = $('#ln_tgl2').val();
    user = $('#user').val();
    namauser = $('#namauser').val();
    tipe = $('input[name="pilih_lain"]:checked').val();
    user = $('#user').val();
    ckproduk = $('input[name="ln_produk"]:checked').val();
    pdano = $('#ln_produkid').val();
    ckmerk = $('input[name="ln_merk"]:checked').val();
    mrano  = $('#ln_merkid').val();
    mrnm  = $('#ln_mrnm').val();
    stts_cus = $('input[name="ln_customer"]:checked').val();
    csano = $('#ln_customerid').val();
    cksupp = $('input[name="ll_supplier"]:checked').val();
    ckhpp = $('input[name="ll_hpp_cek"]:checked').val();
    spano  = $('#ll_supplierid').val();
    spnm  = $('#ll_spnm').val();
    gd=$('#llgudang').val();
    teamgd=$('#llteamgudang').val();

    valid=true;
    if (tipe=="Rencana Setting Harga") {
      var uri = site+"laporan/rencana_harga";

    }else if(tipe=="Point Customer"){
      var uri = site+"laporan/point_customer";

    }else if(tipe=="Setting Promo Diskon [Produk]"){
      var uri = site+"laporan/promo_diskon";

    }else if(tipe=="Setting Promo Diskon [Merk]"){
      var uri = site+"laporan/promo_merk";

    }else if(tipe=="Pembelian-Penjualan dan Sisa Stok"){
      var uri = site+"laporan/pem_pen_sisastok";

    }else if(tipe=="Data Customer"){
      var uri = site+"laporan/data_customer";

    }else if(tipe=="[Detail] - Point Customer"){
      var uri = site+"laporan/point_curtomer_detail";

    }else if(tipe=="[Rekap] - Point Customer"){
      var uri = site+"laporan/point_curtomer_rekap";

    }else if(tipe=="Sell-in - Sell Out Perbulan Merk"){
      var uri = site+"laporan/selin_bulan_merk";

    } else if(tipe=="Hitung Ulang Stok"){
      var uri = site+"laporan/hitung_ulang_stok";    

    } else if(tipe=="omset sales"){
      var uri = site+"laporan/omset_sales";
    }else if(tipe=="omset bulan"){
      var uri = site+"laporan/omset_bulan";
    }else if(tipe=="omset hari"){
      var uri = site+"laporan/omset_hari";
    }else if(tipe=="newpost"){
      var uri = site+"laporan/newpost";
    }else if(tipe=="kgudang"){
      var uri = site+"laporan/kinerjagudang";
    }
    var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'user':user, 'namauser':namauser, 'tipe':tipe, 'pdano':pdano,
    'ckproduk':ckproduk,'ckmerk':ckmerk,'mrano':mrano, 'mrnm':mrnm, 'stts_cus':stts_cus, 'csano':csano, 
    'cksupp':cksupp, 'spano':spano, 'spnm':spnm,'llgudang':gd,'teamgd':teamgd,'ckhpp':ckhpp
  };
  if (valid) {
    $("#loading").show();
    link = uri+"?"+jQuery.param( dat );
    $('#ipage').show();
    $('#page').hide();
    $('#ipage').attr("src",link);
    console.log(link);
    $("#filter_pen2").modal('hide');
  }

}

</script>
