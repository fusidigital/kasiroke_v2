<div class="row" style="margin: 0 -5px;">
  <div class="col-sm-3">
    <a onclick="show_filter_stok()" href="#" class="btn btn-info btn-block btn-sm"><i class="fa fa-filter"></i> Filter</a>
  </div>
  <div class="col-sm-3">
    <button onclick="kartu_stok(0)" title="Tampilkan" class="btn btn-warning btn-block btn-sm"><i class="fa fa-search"></i></button>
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
    <label><input type="radio" checked="true" name="pilih_st" value="Kartu Stok"> Kartu Stok</label><br>
    <label><input type="radio" name="pilih_st" value="Daftar Produk"> Daftar Produk</label><br>
    <label><input type="radio" name="pilih_st" value="Daftar Produk Stok dan HPP"> Daftar Produk Stok dan HPP</label> <br>
    <label><input type="radio" name="pilih_st" value="Daftar Produk Terjual"> Daftar Produk Terjual</label> <br>
    <label><input type="radio" name="pilih_st" value="Posisi Stok Merk"> Posisi Stok Merk (Termasuk Booking)</label>   <br>  
    <label><input type="radio" name="pilih_st" value="Total Stok Merk"> Total Stok Per Merk</label>   <br> 
    <label><input type="radio" name="pilih_st" value="Penyesuaian Stok"> Penyesuaian Stok</label><br>
    <label><input type="radio" name="pilih_st" value="Penerimaan Barang"> Penerimaan Barang</label><br>
    <label><input type="radio" name="pilih_st" value="Pengiriman Barang"> Pengiriman Barang</label><br>
    <label><input type="radio" name="pilih_st" value="Mutasi"> Mutasi</label> <br>  
    <label><input type="radio" name="pilih_st" value="Status Pengiriman SO"> Status Pengiriman SO</label><br>
    <label><input type="radio" name="pilih_st" value="Rekap Jenis Pengiriman SO (DO/PO)"> Rekap Jenis Pengiriman SO (DO/PO)</label><br>
    <label><input type="radio" name="pilih_st" value="PO referensi SO"> PO ref SO</label><br>
    <label><input type="radio" name="pilih_st" value="Umur Produk"> Umur Produk</label><br>
    <label><input type="radio" name="pilih_st" value="booking"> Booking Stok</label><br>
  </div>
</div>

<script type="text/javascript">
  function show_filter_stok() {
    tipe = $('input[name="pilih_st"]:checked').val();
    $('#filter_stok').modal('show');
    show_tabstk();
    filter_stk();
  }
  
  function show_tabstk(){
    $('[href="#sttab1"]').closest('li').show();
    $('[href="#sttab2"]').closest('li').show();
    $('[href="#sttab3"]').closest('li').show();
    $('[href="#sttab4"]').closest('li').show();
    $('[href="#sttab5"]').closest('li').show();
    $('[href="#stmerk"]').closest('li').show();
    $('[href="#stkat"]').closest('li').show();
    $('[href="#stjen"]').closest('li').show();
    $('[href="#ststatus"]').closest('li').show();
    $('[href="#stsbl"]').closest('li').show();
    $('[href="#stkirim"]').closest('li').show();
    $('[href="#stpengiriman"]').closest('li').show();
    $('[href="#stpenerimaan"]').closest('li').show();
    $('[href="#stcus"]').closest('li').show();
    $('[href="#sthpp"]').closest('li').show();
    $('[href="#stsales"]').closest('li').show();
    $('[href="#stsupp"]').closest('li').show();
    $('[href="#stjnsso"]').closest('li').show();
    $('[href="#stjnskirimso"]').closest('li').show();
    $('[href="#ststok"]').closest('li').show();
    $('[href="#stbooking"]').closest('li').show();
  }
  function filter_stk(){
    tipe = $('input[name="pilih_st"]:checked').val();

    if (tipe=="Kartu Stok") {
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stmerk"]').closest('li').hide();
      $('[href="#stkat"]').closest('li').hide();
      $('[href="#stjen"]').closest('li').hide();
      $('[href="#ststatus"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('.panel.panel-default.filter_gudang2').hide();
      $('[href="#stsupp"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
    }else if(tipe=="Daftar Produk"){
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#sttab5"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
    }else if(tipe=="Daftar Produk Stok dan HPP"){
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#sttab5"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
    }else if(tipe=="Daftar Produk Terjual"){
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#sttab5"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#stbooking"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
    }else if(tipe=="Posisi Stok Merk"){
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('.panel.panel-default.filter_gudang2').hide();
    }else if(tipe=="Total Stok Merk"){
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab2"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#sttab5"]').closest('li').hide();
      $('[href="#stsupp"]').closest('li').hide();
      $('[href="#stjen"]').closest('li').hide();
      $('.panel.panel-default.filter_gudang2').hide();
    }else if(tipe=="Penyesuaian Stok"){
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stsupp"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
    }else if(tipe=="Penerimaan Barang"){
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();   
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
    }else if(tipe=="Pengiriman Barang"){
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();   
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
    }else if(tipe=="Mutasi"){
      $('[href="#stsbl"]').closest('li').hide();  
      $('[href="#sttab3"]').closest('li').hide();  
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#stsupp"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
    }else if(tipe=="Status Pengiriman SO"){
      $('[href="#stsbl"]').closest('li').hide();  
      $('[href="#sttab3"]').closest('li').hide();  
      $('[href="#stsupp"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#sttab5"]').closest('li').hide();
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
    }else if(tipe=="Rekap Jenis Pengiriman SO (DO/PO)"){
      $('[href="#stsbl"]').closest('li').hide();  
      $('[href="#stsupp"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stmerk"]').closest('li').hide();
      $('[href="#stkat"]').closest('li').hide();
      $('[href="#stjen"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#stsupp"]').closest('li').hide();
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab2"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();  
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#sttab5"]').closest('li').hide();
      $('[href="#ststatus"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
    }else if(tipe=="PO referensi SO"){
      $('[href="#sttab2"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#sttab5"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stmerk"]').closest('li').hide();
      $('[href="#stkat"]').closest('li').hide();
      $('[href="#stjen"]').closest('li').hide();
      $('[href="#ststatus"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
    } else if (tipe=="Umur Produk") {
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#sttab5"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
    } else if (tipe=="booking") {
      $('[href="#sttab1"]').closest('li').hide();
      $('[href="#sttab3"]').closest('li').hide();
      $('[href="#sttab4"]').closest('li').hide();
      $('[href="#sttab5"]').closest('li').hide();
      $('[href="#stsbl"]').closest('li').hide();
      $('[href="#stkirim"]').closest('li').hide();
      $('[href="#stpengiriman"]').closest('li').hide();
      $('[href="#stpenerimaan"]').closest('li').hide();
      $('[href="#stcus"]').closest('li').hide();
      $('[href="#stsales"]').closest('li').hide();
      $('[href="#stjnsso"]').closest('li').hide();
      $('[href="#stjnskirimso"]').closest('li').hide();
      $('[href="#sthpp"]').closest('li').hide();
      $('[href="#ststok"]').closest('li').hide();
      $('[href="#stsupp"]').closest('li').hide();
      $('[href="#sturut"]').closest('li').hide();
    }
  }
  function kartu_stok(start) {
    var qty_ubah = $('input[name="st_qtystok"]:checked').val().substring(0,4).replace('Qty',1);
    if(qty_ubah == 1){
      if(parseInt($('#qty_mulai').val()) > parseInt($('#qty_sampai').val())){
        $('#pesanMulai').text('Qty mulai lebih besar ').css({ 'color': 'red'});
        return false;
      }
    }

    tgl1 = $('#st_tgl1').val();
    tgl2 = $('#st_tgl2').val();
    fnltgl1 = $('#st_fnltgl1').val();
    fnltgl2 = $('#st_fnltgl2').val();
    tipe = $('input[name="pilih_st"]:checked').val();
    ckproduk = $('input[name="st_produk"]:checked').val();
    pdano = $('#st_produkid').val();
    pdseri = $('#st_pdseri').val();
    cek_gudang = $('input[name="st_gudang"]:checked').val();
    gdano = $('#st_gdid').val();
    cek_gudang2 = $('input[name="st_gudang2"]:checked').val();
    gdano2 = $('#st_gdid2').val();
    ckmerk = $('input[name="st_merk"]:checked').val();
    mrano = $('#st_merkid').val();
    cek_cus = $('input[name="st_customer"]:checked').val();
    csano = $('#st_customerid').val();
    cek_jns = $('input[name="st_jenis"]:checked').val();
    jnsano = $('#st_JnsANo').val();
    cek_user = $('input[name="stuser"]:checked').val();
    usrano = $('#st_usrid').val();
    cek_sup = $('input[name="st_supplier"]:checked').val();
    spano = $('#st_supplierid').val();
    cek_sales = $('input[name="st_sales"]:checked').val();
    saano = $('#st_salesid').val();
    ckmutasi = $('input[name="st_ckmutasi"]:checked').val();
    ckubahseri = $('input[name="st_ckubahseri"]:checked').val();
    ckpystok = $('input[name="st_ckpystok"]:checked').val();
    ckbooking = $('input[name="st_ckbooking"]:checked').val();
    user = $('#user').val();
    namauser = $('#namauser').val();
    refbm = $('#stbmrefpo').is(":checked")?"YA":"TIDAK";
    refrj = $('#strefrj').is(":checked")?"YA":"TIDAK";
    sttglbm = $('#sttglbm').is(":checked")?"YA":"TIDAK";
    sttglrj = $('#sttglrj').is(":checked")?"YA":"TIDAK";
    tglbm = $('#st_tglbm1').val();
    tglbm2 = $('#st_tglbm2').val();
    sttglbm1 = $('#sttglbm1').val();
    sttglbm2 = $('#sttglbm2').val();
    tglrj = $('#sttglrj1').val();
    tglrj2 = $('#sttglrj2').val();
    stsbl = $('input[name="st_sttsbl"]:checked').val();
    st_sttsprod  = $('input[name="st_sttsprod"]:checked').val();
    refbk = $('input[name="stbkrefrb"]:checked').val();
    refdo = $('input[name="strefdoso"]:checked').val();
    sttgldo = $('#sttgldo').is(":checked")?"YA":"TIDAK";
    sttglbk = $('#sttglbk').is(":checked")?"YA":"TIDAK";
    tgldo1 = $('#sttgldo1').val();
    tgldo2 = $('#sttgldo2').val();
    sttgldobk1 = $('#sttgldobk1').val();
    sttgldobk2 = $('#sttgldobk2').val();
    tglbkrb1 = $('#st_tglbkrb1').val();
    tglbkrb2 = $('#st_tglbkrb2').val();
    tgl_fnl1 = $('#st_fnltgl1').val();
    tgl_fnl2 = $('#st_fnltgl2').val();
    stbk = $('#stbk').val();
    tglso1 = $('#st_tglso1').val();
    tglso2 = $('#st_tglso2').val();
    cek_tglfnl = $('#st_cek_tglfnl').is(":checked")?"YA":"TIDAK";
    st_kirim = $('#st_kirim').val();
    st_lns = $('#st_stlns').val();
    st_fln = $('#st_stfln').val();
    krmdo = $('input[name="st_jnskirimdo"]:checked').val();
    krmpo = $('input[name="st_jnskirimpo"]:checked').val();
    jnssok = $('input[name="st_jnsok"]:checked').val();
    jnssoc = $('input[name="st_jnsoc"]:checked').val();
    jnssod = $('input[name="st_jnsod"]:checked').val();
    pdorder = $('#st_pdorder').val();
    storder = $('#st_urutby').val();
    stok  = $('input[name="st_qtystok"]:checked').val();
    qtymulai = $('#qty_mulai').val();
    qtysampai = $('#qty_sampai').val();
    cekharga = $('#st_cekharga').is(":checked")?"YA":"TIDAK";
    cekhpp = $('#st_hpp_cek').is(":checked")?"YA":"TIDAK";
    hpp = $('input[name="st_hpp"]:checked').val();
    kategori = $('input[name="st_kategori"]:checked').val();
    ktgano = $('#st_ktgano').val();
    ktgano_div = $('#KtgANo_div').val();
    ktgnm = $('#st_ktgnm').val();
    namaproduk = $('#st_namaproduk').val();
    valid=true;
    if (tipe=="Kartu Stok") {
      var uri = site+"laporan/kartu_stok/"+start;
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'ckproduk':ckproduk, 'pdano':pdano, 'pdseri':pdseri,
      'cek_gudang':cek_gudang, 'gdano':gdano, 'ckmutasi':ckmutasi, 'ckubahseri':ckubahseri, 'ckpystok':ckpystok,
      'ckbooking':ckbooking,'cek_sup':cek_sup, 'spano':spano,};

    }else if(tipe=="Daftar Produk"){
      var uri = site+"laporan/daftar_produk/"+start;
      var dat = {'user':user, 'namauser':namauser, 'tipe':tipe, 'ckproduk':ckproduk, 'gdano':gdano,
      'pdano':pdano, 'ckmerk':ckmerk, 'mrano':mrano,'cek_sup':cek_sup, 'spano':spano,'st_sttsprod':st_sttsprod,
      'pdorder':pdorder,'stok':stok, 'cekhpp':cekhpp };

    }else if(tipe=="Daftar Produk Stok dan HPP"){
      var uri = site+"laporan/daftar_produk_hpp/"+start;
      var dat = {'user':user, 'namauser':namauser, 'tipe':tipe, 'ckproduk':ckproduk, 'gdano':gdano,
      'pdano':pdano, 'ckmerk':ckmerk, 'mrano':mrano,'cek_sup':cek_sup, 'spano':spano,'st_sttsprod':st_sttsprod,
      'pdorder':pdorder, 'ckktg':kategori, 'ktgano':ktgano,'ktgnm':ktgnm,
      'storder':storder,'stok':stok, 'cekhpp':cekhpp };
      if (hpp!="HPP Saat Ini") {
        alert('Tidak Dapat Mengunakan HPP Saat Penjualan');
        valid = false;
      }

    }else if(tipe=="Daftar Produk Terjual"){
      var uri = site+"laporan/daftar_produk_terjual/"+start;
      var dat = {'user':user, 'namauser':namauser, 'tipe':tipe, 'ckproduk':ckproduk, 'gdano':gdano,
      'pdano':pdano, 'ckmerk':ckmerk, 'mrano':mrano,'cek_sup':cek_sup, 'spano':spano,'st_sttsprod':st_sttsprod,
      'pdorder':pdorder, 
      'storder':storder,'stok':stok };
    }else if(tipe=="Posisi Stok Merk"){
      var uri = site+"laporan/posisi_stok_merk/"+start;
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'tipe':tipe, 'ckproduk':ckproduk,'pdano':pdano,'cek_gudang':cek_gudang, 'gdano':gdano,
      'ckmerk':ckmerk, 'mrano':mrano,'pdseri':pdseri,'cek_jns':cek_jns, 'jnsano':jnsano,'st_sttsprod':st_sttsprod,
      'cek_sup':cek_sup, 'sup':spano,'stok':stok,'pdorder':pdorder,'cekharga':cekharga,
      'ktgano':ktgano, 'kategori':kategori, 'namaproduk':namaproduk, 'qtymulai' : qtymulai, 'qtysampai' : qtysampai, 'ktgano_div' : ktgano_div};

    }else if(tipe=="Total Stok Merk"){
      var uri = site+"laporan/total_stok_merk/"+start;
      var dat = {'ckmerk':ckmerk,'mrano':mrano,'cek_jns':cek_jns,'jnsano':jnsano,'st_sttsprod':st_sttsprod,
      'stok':stok,'cekharga':cekharga,'ktgano':ktgano,'kategori':kategori, 'ktgnm':ktgnm, 'stok':stok, 
      'qtymulai' : qtymulai, 'qtysampai' : qtysampai};

    }else if(tipe=="Penyesuaian Stok"){
      var uri = site+"laporan/penyesuaian_stok/"+start;
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'cek_user':cek_user, 'usrano':usrano, 'tipe':tipe,
      'ckproduk':ckproduk,'cek_gudang':cek_gudang,'st_sttsprod':st_sttsprod, 'gdano':gdano,'cek_sup':cek_sup, 'spano':spano,
      'ckmerk':ckmerk, 'mrano':mrano, };

    }else if(tipe=="Penerimaan Barang"){
      var uri = site+"laporan/penerimaan_barang/"+start;
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'refbm':refbm, 'refrj':refrj, 'sttglbm':sttglbm, 'sttglrj':sttglrj, 'ckmerk':ckmerk, 'mrano':mrano,
      'ckproduk':ckproduk, 'pdano':pdano, 'cek_gudang':cek_gudang, 'gdano':gdano, 'cek_gudang2':cek_gudang2, 'gdano2':gdano2,
      'tglbm':tglbm, 'tglbm2':tglbm2, 'tglrj':tglrj, 'tglrj2':tglrj2, 'sttglbm1':sttglbm1, 'sttglbm2':sttglbm2, 
      'cek_user':cek_user, 'usrano':usrano,'cek_sup':cek_sup, 'spano':spano,'st_sttsprod':st_sttsprod,};

    }else if(tipe=="Pengiriman Barang"){
      var uri = site+"laporan/pengiriman_barang/"+start;
      var dat = {'refbk':refbk, 'refdo':refdo, 'tgldo1':tgldo1, 'tgldo2':tgldo2, 'ckmerk':ckmerk, 'mrano':mrano,
      'ckproduk':ckproduk, 'pdano':pdano, 'cek_gudang':cek_gudang, 'gdano':gdano,
      'tglbkrb1':tglbkrb1, 'tglbkrb2':tglbkrb2, 'sttgldo':sttgldo, 'sttglbk':sttglbk, 'stbk':stbk,
      'cek_user':cek_user, 'usrano':usrano,'cek_sup':cek_sup, 'spano':spano,'sttgldobk1':sttgldobk1,
      'sttgldobk2':sttgldobk2,'st_sttsprod':st_sttsprod,'ktgano':ktgano, 'kategori':kategori,};

    }else if(tipe=="Mutasi"){
      var uri = site+"laporan/mutasi/"+start;
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'cek_user':cek_user, 'usrano':usrano, 'tipe':tipe,
      'ckproduk':ckproduk, 'pdano':pdano,'cek_gudang':cek_gudang, 'gdano':gdano,'cek_gudang2':cek_gudang2, 'gdano2':gdano2,
      'ckmerk':ckmerk, 'mrano':mrano,'ktgano':ktgano, 'kategori':kategori,
      'jenis':cek_jns, 'jnsano':jnsano, 'st_sttsprod':st_sttsprod, 'pdorder':pdorder,};

    }else if(tipe=="Status Pengiriman SO"){
      var uri = site+"laporan/pengiriman_so/"+start;
      var dat = {'tglso1':tglso1, 'tglso2':tglso2, 'ckproduk':ckproduk,'pdano':pdano,
      'ckmerk':ckmerk, 'mrano':mrano, 'cek_cus':cek_cus, 'csano':csano, 
      'cek_sales':cek_sales, 'saano':saano, 'tgl_fnl1':tgl_fnl1, 'tgl_fnl2':tgl_fnl2,
      'cek_tglfnl':cek_tglfnl, 'st_kirim':st_kirim, 'st_lns':st_lns,'st_fln':st_fln, 'st_namaproduk':namaproduk, 'jnssod':jnssod, 'jnssok':jnssok, 'jnssoc':jnssoc
    };
  }else if(tipe=="Rekap Jenis Pengiriman SO (DO/PO)"){
    var uri = site+"laporan/rekap_pengiriman_so/"+start;
    var dat = {'tglso1':tglso1, 'tglso2':tglso2, 'ckproduk':ckproduk,'pdano':pdano,
    'ckmerk':ckmerk, 'mrano':mrano, 'cek_cus':cek_cus, 'csano':csano, 
    'cek_tglfnl':cek_tglfnl, 'st_kirim':st_kirim, 'st_lns':st_lns,'st_fln':st_fln, 'krmdo':krmdo, 'krmpo':krmpo,
    'fnltgl1':fnltgl1, 'fnltgl2':fnltgl2, 'jnssok':jnssok, 'jnssod':jnssod, 'jnssoc':jnssoc}

  }else if(tipe=="PO referensi SO"){
    var uri = site+"laporan/porefso/"+start;
    var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'cek_cus':cek_cus, 'csano':csano, 'cek_sup':cek_sup, 
    'spano':spano, 'cek_sales':cek_sales, 'saano':saano, 'stsbl':stsbl, 'st_sttsprod':st_sttsprod};

  }else if (tipe=="Umur Produk") {
    var uri = site+"laporan/umur_produk/"+start;
    var dat = {'ckproduk':ckproduk, 'gdano':gdano,
    'pdano':pdano, 'ckmerk':ckmerk, 'mrano':mrano,'cek_sup':cek_sup, 'spano':spano,'st_sttsprod':st_sttsprod,
    'pdorder':pdorder,'stok':stok, 'ktgano':ktgano,'kategori':kategori, 'cek_jns':cek_jns, 'jnsano':jnsano};
  }

  if (valid) {
    $("#loading").show();
    link = uri+"?"+jQuery.param( dat );
    $('#ipage').show();
    $('#page').hide();
    $("#loading").show();
    $('#ipage').attr("src",link);
    $("#filter_stok").modal('hide');
    console.log(link);
  } 
}

function set_tglst1(tgl){
  $('#st_tglbm1').val(tgl);
  $('#sttglbm1').val(tgl);
  $('#sttglrj1').val(tgl);
}
function set_tglst2(tgl){
  $('#st_tglbm2').val(tgl);
  $('#sttglbm2').val(tgl);
  $('#sttglrj2').val(tgl);
}
function set_tglkrm1(tgl){
  $('#st_tglbkrb1').val(tgl);
  $('#sttgldo1').val(tgl);
  $('#sttgldobk1').val(tgl);
}
function set_tglkrm2(tgl){
  $('#st_tglbkrb2').val(tgl);
  $('#sttgldo2').val(tgl);
  $('#sttgldobk2').val(tgl);
}
</script>
