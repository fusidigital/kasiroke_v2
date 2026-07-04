<div class="row" style="margin: 0 -5px;">
  <div class="col-sm-3">
    <a onclick="show_filter_penjualan()" href="#" class="btn btn-info btn-sm btn-block"><i class="fa fa-filter"></i> Filter</a>
  </div>
  <div class="col-sm-3">
    <button onclick="penjualan(0)" title="Tampilkan" class="btn btn-sm btn-warning btn-block"><i class="fa fa-search"></i></button>
  </div>
  <div class="col-sm-3">
    <button onclick="print_ipage()" title="Cetak" class="btn btn-sm btn-primary btn-block"><i class="fa fa-print"></i></button>
  </div>
  <div class="col-sm-3">
    <button onclick="tableToExcel_iframe('tabel_excel', 'QHomepro');" title="Export Excel" class="btn btn-danger btn-block btn-sm"><i class="fa fa-file-excel-o"></i></button>
  </div>
</div>

<div class="col-md-12">
  <div class="radio lap">
    <label><input type="radio" checked="true" name="pilih" value="REKAP KASIR"> Rekap Kasir</label><br>
    <label><input type="radio" name="pilih" value="TRANSAKSI JURNAL KAS"> Jurnal Kas Masuk/Keluar</label><br>
    <label><input type="radio" name="pilih" value="JENIS PENERIMAAN PEMBAYARAN"> Pembayaran Piutang</label><br>
    <label><input type="radio" name="pilih" value="PEMBAYARAN REKAP HARIAN"> Penerimaan Rekap Harian</label><br> 
    <label><input type="radio" name="pilih" value="PEMBAYARAN PER TRANSAKSI"> Pembayaran Per Transaksi</label><br> 
    <label><input type="radio" name="pilih" value="PEMBAYARAN SO TANGGAL"> Pembayaran SO by Tanggal</label><br>   
    <label><input type="radio" name="pilih" value="PEMBAYARAN SO CUSTOMER"> Pembayaran SO by Customer</label><br>
    <!-- <label><input type="radio" name="pilih" value="TRANSAKSI SO"> Pembayaran SO/POS</label><br> -->
    <label><input type="radio" name="pilih" value="piutang"> Piutang dan retur jual</label><br>  
  </div>   
</div>

<script type="text/javascript">
  function show_filter_penjualan() {
    inp = $('input[name=pilih]:checked').val();
    $('.filter').hide();
    inp = inp.trim().toLowerCase();
    inp = inp.replace(/ /g , "_");
    $('#filter_pen .filter.filter_'+inp).show();
    $('#filter_pen').modal('show');
    $('#filter_pen .panel#cari_user').hide();
  }

  function penjualan(start=0) {
    perpage = $('#perpage').val();
    tgl = $('#pj_tgl').val();
    tgl_dari = $('#pj_tgl_dari').val();
    tgl_sampai = $('#pj_tgl_sampai').val();
    tgl1 = $('#pj_tgl1').val();
    tgl2 = $('#pj_tgl2').val();
    radio_user = $('input[name=user]:checked').val();
    cekuser = $('#pj_user_all').is(":checked")?"true":"false";
    ceksales = $('#pj_sales_all').is(":checked")?"true":"false";
    cekcust = $('#pj_customer_all').is(":checked")?"true":"false";
    cektb = $('#pj_tpbayar_all').is(":checked")?"true":"false";
    usrano = $('#pj_usrano').val();
    nmuser = $('#pj_usrnm').val();
    usrkd = $('#pj_usrid').val();
    saano = $('#pj_saano').val();
    sanm = $('#pj_sanm').val();
    csano = $('#pj_csano').val();
    csnm = $('#pj_csnm').val();
    tbano = $('#pj_tbano').val();
    tbnm = $('#pj_tbnm').val();
    jam1 = $('#pj_jam_start_1').val();
    jam2 = $('#pj_jam_start_2').val();
    tipe = $('input[name="pilih"]:checked').val();
    jenis = $('input[name="pj_jnstr"]:checked').val();
    jenis_so = $('input[name="pj_jnso"]:checked').val();
    st_kirim = $('#pj_st_kirim').val();
    cek_tglfnl = $('#pj_cek_tglfnl').is(":checked")?"true":"false";
    tgl_fnl1 = $('#pj_fnltgl1').val();
    tgl_fnl2 = $('#pj_fnltgl2').val();
    st_lns = $('#pj_st_lns').val();
    st_fnl = $('#pj_st_fln').val();

    valid = true;
    if(tipe=="REKAP KASIR"){
      var uri = site+"laporan/lap_rekap_kasir/";
      var dat = {'tgl':tgl, 'usrano':usrano, 'nmuser':nmuser, 'usrkd':usrkd, 'jenis':jenis, 'jam1':jam1, 'jam2':jam2, 'perpage':perpage};
      if (cekuser=="true") {
        showMsg('Peringatan','User Belum Dipilih',function() {
          show_filter_penjualan();
        });
        valid = false;
      } 
    }else if (tipe=="TRANSAKSI JURNAL KAS") {
      var uri = site+"laporan/lap_jurnal_kk/";
      var dat = {'tgl1':tgl_dari, 'tgl2':tgl_sampai, 'cekuser':cekuser, 'user':usrano, 'namauser':nmuser, 'perpage':perpage};

    }else if(tipe=="JENIS PENERIMAAN PEMBAYARAN"){
      var uri = site+"laporan/jenis_terima_pembayaran/";
      var dat = {'tgl1':tgl_dari, 'tgl2':tgl_sampai, 'cekuser':cekuser, 'user':usrano, 'namauser':nmuser,  'cekcust' :cekcust, 'csano':csano,
      'jenis':jenis, 'jenis_so':jenis_so, 'perpage':perpage, 'ceksales' :ceksales, 'saano':saano, 'namasales':sanm};

    }else if(tipe=="TRANSAKSI SO"){
      var uri = site+"laporan/pembayaran_so/";
      var dat = {'tgl1':tgl_dari, 'tgl2':tgl_sampai, 'cekuser':cekuser, 'namauser':nmuser, 'jenis':jenis, 'jenis_so':jenis_so, 'ceksales' :ceksales, 'saano':saano, 'sanm':sanm,
      'csnm':csnm,
      'cekcust' :cekcust, 'csano':csano, 'cektb' :cektb, 'tbano':tbano, 'perpage':perpage};

    }else if(tipe=="piutang"){
      var uri = site+"laporan/piutang_retur/";
      var dat = {'tgl1':tgl_dari, 'tgl2':tgl_sampai, 'cekcust' :cekcust, 'csano':csano, 'st_kirim':st_kirim, 'cek_tglfnl':cek_tglfnl, 'tgl_fnl1':tgl_fnl1, 'tgl_fnl2':tgl_fnl2, 'st_lns':st_lns, 'st_fln':st_fnl, 'jenis_so':jenis_so, 'cekuser':cekuser, 'namauser':nmuser};

    }else if(tipe=="PEMBAYARAN REKAP HARIAN"){
      var uri = site+"laporan/terima_pembayaran_rek_harian/";
      var dat = {'tgl1':tgl_dari, 'tgl2':tgl_sampai, 'cekuser':cekuser, 'usrano':usrano, 'namauser':nmuser, 'jenis':jenis, 'jenis_so':jenis_so, 'jam1':jam1, 'jam2':jam2, 'perpage':perpage};

    }else if(tipe=="PEMBAYARAN PER TRANSAKSI"){
      var uri = site+"laporan/terima_pembayaran_pertransaksi/";
      var dat = {'tgl1':tgl_dari, 'tgl2':tgl_sampai, 'cekuser':cekuser, 'namauser':nmuser, 'jenis':jenis, 'jenis_so':jenis_so, 'jam1':jam1, 'jam2':jam2, 'perpage':perpage};

    }else if(tipe=="STATUS PEMBAYARAN SO BERDASARKAN TANGGAL SO"){
      var uri = site+"laporan/lap_terima_pembayaranso_pertransaksi/";
      var dat = {'tgl1':tgl_dari, 'tgl2':tgl_sampai, 'cekuser':cekuser, 'namauser':nmuser, 'jenis':jenis, 'jenis_so':jenis_so, 'jam1':jam1, 'jam2':jam2, 'perpage':perpage};

    }else if(tipe=="PEMBAYARAN SO CUSTOMER"){
      var uri = site+"laporan/lap_status_pembayaranso_customer/";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'cekcust' :cekcust, 'csano':csano, 'st_kirim':st_kirim, 'cek_tglfnl':cek_tglfnl, 'tgl_fnl1':tgl_fnl1, 'tgl_fnl2':tgl_fnl2, 'st_lns':st_lns, 'st_fln':st_fnl, 'jenis_so':jenis_so, 'cekuser':cekuser, 'namauser':nmuser};

    }else if(tipe=="PEMBAYARAN SO TANGGAL"){
      var uri = site+"laporan/status_pembayaranso_tanggal/";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'cekcust' :cekcust, 'csano':csano, 'st_kirim':st_kirim, 'cek_tglfnl':cek_tglfnl, 'tgl_fnl1':tgl_fnl1, 'tgl_fnl2':tgl_fnl2, 'st_lns':st_lns, 'st_fln':st_fnl, 'jenis_so':jenis_so, 'cekuser':cekuser, 'namauser':nmuser};

    }

    if (valid) {
    $("#loading").show();
      link = uri+"?"+jQuery.param( dat );
      $('#ipage').show();
      $('#page').hide();
      $('#ipage').attr("src",link);
      console.log(link);
      $("#filter_pen").modal('hide');
    }
  }

</script>