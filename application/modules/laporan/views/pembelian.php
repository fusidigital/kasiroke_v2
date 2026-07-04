<div class="row" style="margin: 0 -5px;">
  <div class="col-sm-3">
    <a onclick="show_filter_pembelian()" href="#" class="btn btn-info btn-block btn-sm"><i class="fa fa-filter"></i> Filter</a>
  </div>
  <div class="col-sm-3">
    <button onclick="pembelian(0)" title="Tampilkan" class="btn btn-warning btn-block btn-sm"><i class="fa fa-search"></i></button>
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
    <label><input onclick="filter_pem()" type="radio" checked="true" name="menu_pem" value="BM ref PO Putus"> Penerimaan Barang</label><br>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="PO Belum BM / BL"> Permintaan Pembelian</label><br>
    <!-- <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Pembelian (BM & BL)"> PO (BM) & PO ref SO (BL)</label><br> -->
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Detail BL Terhadap KB"> Detail Pembelian (Tagihan Supplier)</label><br>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Rekap-BL Terhadap KB"> Rekap PO ref Kontrabon</label><br>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Rekap-PO"> Rekap PO (Purchase Order)</label>
    <hr>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Hutang Supplier"> Hutang Supplier</label><br>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Pembayaran Kontrabon"> Pembayaran Kontrabon</label><br>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Rekap Pembayaran Kontrabon"> Rekap Pembayaran Kontrabon</label><br>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Detail Mutasi Hutang"> Detail Mutasi Hutang</label><br>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Rekap Mutasi Hutang"> Rekap Mutasi Hutang</label>
    <hr>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Retur Pembelian"> Retur Pembelian</label>
    <hr>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Detail Perubahan HPP"> Detail Perubahan HPP</label><br>
    <label><input onclick="filter_pem()" type="radio" name="menu_pem" value="Rekap Perubahan HPP"> Rekap Perubahan HPP</label><br>
  </div>
</div>
<script type="text/javascript">
  function show_filter_pembelian() {
    pilih = $('input[name=menu_pem]:checked').val();
    $('#filter_pembelian').modal('show');
    show_tabpem();
    filter_pem();
  }

  function show_tabpem(){
    $('[href="#bmtab1"]').closest('li').show();
    $('[href="#bmtab2"]').closest('li').show();
    $('[href="#bmtab3"]').closest('li').show();
    $('[href="#bmtab4"]').closest('li').show();
    $('[href="#bmtab5"]').closest('li').show();
    $('[href="#bmtab6"]').closest('li').show();
    $('[href="#bmtab7"]').closest('li').show();
    $('[href="#bmtab8"]').closest('li').show();
    $('[href="#bmtab9"]').closest('li').show();
    $('[href="#bmtab10"]').closest('li').show();
    $('[href="#bmtab11"]').closest('li').show();
    $('[href="#bmtab12"]').closest('li').show();
    $('[href="#bmtab13"]').closest('li').show();
    $('[href="#bmtab14"]').closest('li').show();
    $('[href="#bmtab15"]').closest('li').hide();
    $('[href="#bmtab16"]').closest('li').show();

    $('.panel.panel-default.bm').show();
    $('.panel.panel-default.sumber').show();
    $('.panel.panel-default.bl').show();
  }

  function filter_pem(){
    tipe = $('input[name=menu_pem]:checked').val();
    show_tabpem();
    if (tipe=="BM ref PO Putus") {
      show_tabpem();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab10"]').closest('li').hide();
      $('[href="#bmtab11"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab13"]').closest('li').hide();
      $('[href="#bmtab16"]').closest('li').hide();
    }else if(tipe=="Detail BL Terhadap KB"){
      show_tabpem();
      $('[href="#bmtab1"]').closest('li').hide();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab3"]').closest('li').hide();
      $('[href="#bmtab7"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab13"]').closest('li').hide();
      $('[href="#bmtab14"]').closest('li').hide();
      $('[href="#bmtab16"]').closest('li').hide();
    }else if(tipe=="Rekap-BL Terhadap KB"){
      show_tabpem();
      $('[href="#bmtab1"]').closest('li').hide();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab3"]').closest('li').hide();
      $('[href="#bmtab4"]').closest('li').hide();
      $('[href="#bmtab5"]').closest('li').hide();
      $('[href="#bmtab6"]').closest('li').hide();
      $('[href="#bmtab7"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
    }else if(tipe=="Rekap-PO"){
      show_tabpem();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab3"]').closest('li').hide();
      $('[href="#bmtab4"]').closest('li').hide();
      $('[href="#bmtab5"]').closest('li').hide();
      $('[href="#bmtab6"]').closest('li').hide();
      $('[href="#bmtab7"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab10"]').closest('li').hide();
      $('[href="#bmtab11"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab13"]').closest('li').hide();
      $('[href="#bmtab14"]').closest('li').hide();
      $('[href="#bmtab15"]').closest('li').show();
      $('[href="#bmtab16"]').closest('li').hide();
    }else if(tipe=="Hutang Supplier"){
      show_tabpem();
      $('[href="#bmtab1"]').closest('li').hide();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab3"]').closest('li').hide();
      $('[href="#bmtab4"]').closest('li').hide();
      $('[href="#bmtab5"]').closest('li').hide();
      $('[href="#bmtab6"]').closest('li').hide();
      $('[href="#bmtab7"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab13"]').closest('li').hide();
      $('[href="#bmtab14"]').closest('li').hide();
      $('[href="#bmtab16"]').closest('li').hide();
    }else if(tipe=="Pembayaran Kontrabon" || tipe=="Rekap Pembayaran Kontrabon"){
      show_tabpem();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab3"]').closest('li').hide();
      $('[href="#bmtab4"]').closest('li').hide();
      $('[href="#bmtab5"]').closest('li').hide();
      $('[href="#bmtab6"]').closest('li').hide();
      $('[href="#bmtab7"]').closest('li').hide();
      $('[href="#bmtab10"]').closest('li').hide();
      $('[href="#bmtab11"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab13"]').closest('li').hide();
      $('[href="#bmtab14"]').closest('li').hide();
      $('[href="#bmtab16"]').closest('li').hide();
    }else if(tipe=="Pembelian (BM & BL)"){
      show_tabpem();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab10"]').closest('li').hide();
      $('[href="#bmtab11"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab14"]').closest('li').hide();
      $('[href="#bmtab16"]').closest('li').hide();
      $('.panel.panel-default.bm').hide();
    }else if(tipe=="PO Belum BM / BL"){
      show_tabpem();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab10"]').closest('li').hide();
      $('[href="#bmtab11"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab14"]').closest('li').hide();
      $('[href="#bmtab16"]').closest('li').hide();
      $('.panel.panel-default.bl').hide();
      $('.panel.panel-default.sumber').hide();
    }else if(tipe=="Retur Pembelian"){
      show_tabpem();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab7"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab10"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab13"]').closest('li').hide();
    }else if(tipe=="Detail Mutasi Hutang"){
      show_tabpem();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab3"]').closest('li').hide();
      $('[href="#bmtab4"]').closest('li').hide();
      $('[href="#bmtab5"]').closest('li').hide();
      $('[href="#bmtab6"]').closest('li').hide();
      $('[href="#bmtab7"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab10"]').closest('li').hide();
      $('[href="#bmtab11"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab13"]').closest('li').hide();
      $('[href="#bmtab14"]').closest('li').hide();
      $('[href="#bmtab16"]').closest('li').hide();
    }else if(tipe=="Rekap Mutasi Hutang"){
      show_tabpem();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab3"]').closest('li').hide();
      $('[href="#bmtab4"]').closest('li').hide();
      $('[href="#bmtab5"]').closest('li').hide();
      $('[href="#bmtab6"]').closest('li').hide();
      $('[href="#bmtab7"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab10"]').closest('li').hide();
      $('[href="#bmtab11"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab13"]').closest('li').hide();
      $('[href="#bmtab14"]').closest('li').hide();
      $('[href="#bmtab16"]').closest('li').hide();
    }else if(tipe=="Detail Perubahan HPP"){
      show_tabpem();
      $('[href="#bmtab2"]').closest('li').hide();
      $('[href="#bmtab9"]').closest('li').hide();
      $('[href="#bmtab10"]').closest('li').hide();
      $('[href="#bmtab11"]').closest('li').hide();
      $('[href="#bmtab12"]').closest('li').hide();
      $('[href="#bmtab16"]').closest('li').hide();
    }else if(tipe=="Rekap Perubahan HPP"){

    }
  }
  // pembelian
  function pembelian(start=0) {
    tgl1          = $('#bm_tgl1').val();
    tgl2          = $('#bm_tgl2').val();
    user          = $('#user').val();
    namauser      = $('#namauser').val();
    tipe          = $('input[name="menu_pem"]:checked').val();
    stts_bl       = $('input[name="pm_bl"]:checked').val();
    stts_ktg      = $('input[name="pm_kategori"]:checked').val();
    ktg           = $('#pm_ktgano').val();
    ktg_nm        = $('#pm_ktgnm').val();
    stts_jns      = $('input[name="pm_jenis"]:checked').val();
    jns           = $('#pm_JnsANo').val();
    stts_mrk      = $('input[name="pm_merk"]:checked').val();
    mrk           = $('#pm_merkid').val();
    stts_gudang   = $('input[name="pm_gudang"]:checked').val();
    gudang        = $('#pm_gdid').val();
    stts_produk   = $('input[name="pm_produk"]:checked').val();
    produk        = $('#pm_produkid').val();
    stts_suplier  = $('input[name="pm_supplier"]:checked').val();
    suplier       = $('#pm_supplierid').val();
    spnm          = $('#pm_spnm').val();
    cek_tipe      = $('input[name="pm_tbyr"]:checked').val();
    tipeb         = $('#pm_tipe').val();
    tipenm        = $('#pm_tipenm').val();
    refbm         = $('#pm_refbm').is(":checked")?"YA":"TIDAK";
    refso         = $('#pm_refso').is(":checked")?"YA":"TIDAK";
    blkonsi       = $('#pm_blkon').is(":checked")?"YA":"TIDAK";
    retb          = $('#pm_retb').is(":checked")?"YA":"TIDAK";
    tglblbm1      = $('#pm_tglblbm1').val();
    tglblbm2      = $('#pm_tglblbm2').val();
    tgl_refso1    = $('#pm_tgl_refso1').val();
    tgl_refso2    = $('#pm_tgl_refso2').val();
    tgl_blkon1    = $('#pm_tgl_blkon1').val();
    tgl_blkon2    = $('#pm_tgl_blkon2').val();
    tgl_retb1     = $('#pm_tgl_retb1').val();
    tgl_retb2     = $('#pm_tgl_retb2').val();
    bm            = $('input[name="pm_bm"]:checked').val();
    so            = $('input[name="pm_so"]:checked').val();
    stts_kb       = $('input[name="pm_kb"]:checked').val();
    stts_bk       = $('input[name="pm_bk"]:checked').val();
    stts_byrkb    = $('input[name="pm_byr_kb"]:checked').val();
    stbl          = $('input[name="pm_stbl"]:checked').val();
    stbm          = $('input[name="pm_stbm"]:checked').val();
    stapp          = $('input[name="pm_stapp"]:checked').val();
stts_bk_retur = $('input[name="pm_bk_retur"]:checked').val();
    konsi         = $('#pm_stkonsi').val();
    tglkb1        = $('#pm_tglkb1').val();
    tglkb2        = $('#pm_tglkb2').val();
    cektglkb      = $('input[name="cek_tglkb"]:checked').val();
    tipe_supplier = $('[name="tipe_supplier"]:checked').val();

    valid = true;
    if (tipe=="BM ref PO Putus") {
      var uri = site+"laporan/bmpo_putus_bl/";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'stts_bl':stts_bl, 'stts_ktg':stts_ktg, 'ktg':ktg, 'ktg_nm':ktg_nm, 'stts_jns':stts_jns, 
      'jns':jns, 'stts_mrk':stts_mrk, 'mrk':mrk, 'stts_produk':stts_produk, 'produk':produk,
      'stts_gudang':stts_gudang, 'gudang':gudang, 'stts_suplier':stts_suplier, 'suplier':suplier,};

    }else if(tipe=="Detail BL Terhadap KB"){
      var uri = site+"laporan/detail_bl";
      var dat = {'stts_suplier':stts_suplier, 'suplier':suplier, 'cek_tipe':cek_tipe, 'tipeb':tipeb,
      'refbm':refbm, 'refso':refso, 'blkonsi':blkonsi, 'retb':retb,
      'stts_ktg':stts_ktg, 'ktg':ktg, 'stts_jns':stts_jns, 
      'tglblbm1': tglblbm1, 'stts_kb':stts_kb,
      'tglblbm2': tglblbm2,
      'tgl_refso1':tgl_refso1,
      'tgl_refso2':tgl_refso2,
      'tgl_blkon1':tgl_blkon1,
      'tgl_blkon2':tgl_blkon2,
      'tgl_retb1':tgl_retb1,
      'tgl_retb2':tgl_retb2};

    }else if(tipe=="Rekap-BL Terhadap KB"){
      var uri = site+"laporan/rekap_bl_ref_kb";
      var dat = {'stts_suplier':stts_suplier, 'suplier':suplier, 'cek_tipe':cek_tipe, 'tipeb':tipeb,
      'refbm':refbm, 'refso':refso, 'blkonsi':blkonsi, 'retb':retb,
      'jns':jns, 'stts_mrk':stts_mrk, 'mrk':mrk, 'stts_produk':stts_produk, 'produk':produk,
      'tglblbm1': tglblbm1, 'stts_kb':stts_kb,
      'tglblbm2': tglblbm2,
      'tgl_refso1':tgl_refso1,
      'tgl_refso2':tgl_refso2,
      'tgl_blkon1':tgl_blkon1,
      'tgl_blkon2':tgl_blkon2,
      'tgl_retb1':tgl_retb1,
      'tgl_retb2':tgl_retb2,
      'tglkb1':tglkb1,
      'tglkb2':tglkb2,
      'cektglkb':cektglkb};

    }else if(tipe=="Rekap-PO") {
      var uri = site+"laporan/rekap_po";
      var dat = {
        'stts_suplier':stts_suplier, 'suplier':suplier,
        'bm_tgl1':tgl1, 'bm_tgl2':tgl2,
        'tipe_supplier':tipe_supplier
      };

    }else if(tipe=="Hutang Supplier"){
      var uri = site+"laporan/hutang_supplier";
      var dat = {'stts_suplier':stts_suplier, 'suplier':suplier, 'cek_tipe':cek_tipe, 'tipeb':tipeb,
      'refbm':refbm, 'refso':refso, 'blkonsi':blkonsi, 'retb':retb,
      'tglblbm1': tglblbm1, 'stts_kb':stts_kb, 'stts_byrkb':stts_byrkb,
      'tglblbm2': tglblbm2,
      'tgl_refso1':tgl_refso1,
      'tgl_refso2':tgl_refso2,
      'tgl_blkon1':tgl_blkon1,
      'tgl_blkon2':tgl_blkon2,
      'tgl_retb1':tgl_retb1,
      'tgl_retb2':tgl_retb2};

    }else if(tipe=="Pembayaran Kontrabon"){
      var uri = site+"laporan/pembayaran_kontrabon";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2,'cek_tipe':cek_tipe, 'tipeb':tipeb, 'stts_suplier':stts_suplier, 'suplier':suplier,};

    }else if(tipe=="Rekap Pembayaran Kontrabon"){
      var uri = site+"laporan/terima_pembayaran_rek_harian_kb";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2,'cek_tipe':cek_tipe, 'tipeb':tipeb, 'stts_suplier':stts_suplier, 'suplier':suplier, 'spnm':spnm, 'tipenm':tipenm};

    }else if(tipe=="Pembelian (BM & BL)"){
      var uri = site+"laporan/pembelian_bm_bl";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2,'cek_tipe':cek_tipe, 'tipeb':tipeb, 'stts_suplier':stts_suplier, 'suplier':suplier, 'bm':bm,'so':so,
      'stts_mrk':stts_mrk, 'mrk':mrk,'stbl':stbl, 'stts_produk':stts_produk, 'produk':produk,'stts_ktg':stts_ktg, 'ktg':ktg,
      'stts_jns':stts_jns, 'jns':jns, 'konsi':konsi};

    }else if(tipe=="PO Belum BM / BL"){
      var uri = site+"laporan/po_belum_bm";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'stts_suplier':stts_suplier, 'suplier':suplier,'stts_ktg':stts_ktg, 'ktg':ktg, 'stts_jns':stts_jns, 
      'jns':jns, 'stts_mrk':stts_mrk, 'mrk':mrk, 'stts_produk':stts_produk, 'produk':produk,
      'stts_gudang':stts_gudang, 'gudang':gudang, 'stbm':stbm,'stapp':stapp};

    }else if(tipe=="Retur Pembelian"){
      var uri = site+"laporan/retur_pembelian";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2,'cek_tipe':cek_tipe, 'tipeb':tipeb, 'stts_suplier':stts_suplier, 'suplier':suplier,
      'stts_ktg':stts_ktg, 'ktg':ktg, 'stts_jns':stts_jns, 
      'jns':jns, 'stts_mrk':stts_mrk, 'mrk':mrk, 'stts_produk':stts_produk, 'produk':produk, 'stts_kb':stts_kb, 'stts_bk':stts_bk,'stts_bk_retur' : stts_bk_retur};

    }else if(tipe=="Detail Mutasi Hutang"){
      var uri = site+"laporan/detail_mutasi_hutang";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2,'cek_tipe':cek_tipe, 'tipeb':tipeb, 'stts_suplier':stts_suplier, 'suplier':suplier,};

    }else if(tipe=="Rekap Mutasi Hutang"){
      var uri = site+"laporan/rekap_mutasi_hutang";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2,'cek_tipe':cek_tipe, 'tipeb':tipeb, 'stts_suplier':stts_suplier, 'suplier':suplier,};

    }else if(tipe=="Detail Perubahan HPP"){
      var uri = site+"laporan/detail_perubahan_hpp";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2,'stts_suplier':stts_suplier, 'suplier':suplier,};

    }else if(tipe=="Rekap Perubahan HPP"){
      var uri = site+"laporan/rekap_perubahan_hpp";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2,'stts_suplier':stts_suplier, 'suplier':suplier,};
    }

    if (valid) {
      $("#loading").show();
      // console.log(dat); return false
      link = uri+"?"+jQuery.param( dat );
      $('#ipage').show();
      $('#page').hide();
      $('#ipage').attr("src",link);
      $("#filter_pen").modal('hide');
    }
  }

  function set_tglpem1(tgl){
    $('#pm_tglblbm1').val(tgl);
    $('#pm_tgl_refso1').val(tgl);
    $('#pm_tgl_blkon1').val(tgl);
    $('#pm_tgl_retb1').val(tgl);
  }
  function set_tglpem2(tgl){
    $('#pm_tglblbm2').val(tgl);
    $('#pm_tgl_refso2').val(tgl);
    $('#pm_tgl_blkon2').val(tgl);
    $('#pm_tgl_retb2').val(tgl);
  }
</script>
