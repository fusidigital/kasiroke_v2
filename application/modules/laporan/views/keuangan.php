<div class="row" style="margin: 0 -5px;">
  <div class="col-sm-3">
    <a onclick="show_filter_keuangan()" class="btn btn-info btn-block btn-sm" id="btn-filter"><i class="fa fa-filter"></i> Filter</a>
  </div>
  <div class="col-sm-3">
    <a onclick="keuangan()" class="btn btn-warning btn-sm btn-block"><i class="fa fa-search"></i></a>
  </div>
  <div class="col-sm-3">
    <a onclick="print_ipage()" class="btn btn-primary btn-sm btn-block"><i class="fa fa-print"></i></a>
  </div>
  <div class="col-sm-3">
    <button onclick="tableToExcel_iframe('tabel_excel', 'QHomepro');" title="Export Excel" class="btn btn-danger btn-block btn-sm"><i class="fa fa-file-excel-o"></i></button>
  </div>
</div>
<div class="col-md-12">
    <div class="radio lap">
    <label><input type="radio" onclick="filter()" checked="true" name="pilih_keu" value="Giro Masuk"> Giro Masuk</label><br>
    <label><input type="radio" onclick="filter()" name="pilih_keu" value="Giro Keluar"> Giro Keluar</label><br>
    <label><input type="radio" onclick="filter()" name="pilih_keu" value="Transfer Masuk"> Transfer Masuk</label><br>
    <label><input type="radio" onclick="filter()" name="pilih_keu" value="Transfer Keluar"> Transfer Keluar</label><br>   
    <label><input type="radio" onclick="filter()" name="pilih_keu" value="Umur Piutang"> Umur Piutang</label><br>
    <label><input type="radio" onclick="filter()" name="pilih_keu" value="Customer Ktg Utang"> Customer Lancar, Kurang, Tidak</label><br>
    <label><input type="radio" onclick="filter()" name="pilih_keu" value="Cek Tagihan Customer"> Cetak Tagihan Customer</label>
    <label><input type="radio" onclick="filter()" name="pilih_keu" value="[Rekap] Penggunaan Budget Tahunan"> [Rekap] Penggunaan Budget Tahunan</label>
    <label><input type="radio" onclick="filter()" name="pilih_keu" value="Vendor">Vendor</label>
  </div>
</div>

<script type="text/javascript">
  function show_filter_keuangan() {
    pilih = $('input[name=pilih_keu]:checked').val();
    $('#modal_filter_keuangan').modal('show');
    filter();
  }
  function show_tab(){
    $('[href="#keutab1"]').closest('li').show();
    $('[href="#keutab2"]').closest('li').show();
    $('[href="#keutab3"]').closest('li').show();
    $('[href="#keutab4"]').closest('li').show();
    $('[href="#keutab5"]').closest('li').show();
    $('[href="#keutab6"]').closest('li').show();
    $('[href="#keutab7"]').closest('li').show();
    $('[href="#keutab8"]').closest('li').show();
    $('[href="#keutab9"]').closest('li').show();
  }
  function filter(){
   tipe = $('input[name="pilih_keu"]:checked').val();
   if (tipe=="Giro Masuk") {
    show_tab()
    $('[href="#keutab3"]').closest('li').hide();
    $('[href="#keutab4"]').closest('li').hide();
    $('[href="#keutab5"]').closest('li').hide();
    $('[href="#keutab6"]').closest('li').hide();
    $('[href="#keutab7"]').closest('li').hide();
    $('[href="#keutab8"]').closest('li').hide();
    $('[href="#keutab9"]').closest('li').hide();
  }else if(tipe=="Giro Keluar"){
    show_tab()
    $('[href="#keutab3"]').closest('li').hide();
    $('[href="#keutab4"]').closest('li').hide();
    $('[href="#keutab5"]').closest('li').hide();
    $('[href="#keutab6"]').closest('li').hide();
    $('[href="#keutab7"]').closest('li').hide();
    $('[href="#keutab8"]').closest('li').hide();
    $('[href="#keutab9"]').closest('li').hide();
  }else if(tipe=="Transfer Keluar"){
    show_tab()
    $('[href="#keutab2"]').closest('li').hide();
    $('[href="#keutab4"]').closest('li').hide();
    $('[href="#keutab5"]').closest('li').hide();
    $('[href="#keutab6"]').closest('li').hide();
    $('[href="#keutab7"]').closest('li').hide();
    $('[href="#keutab8"]').closest('li').hide();
    $('[href="#keutab9"]').closest('li').hide();
  }else if(tipe=="Transfer Masuk"){
    show_tab()
    $('[href="#keutab2"]').closest('li').hide();
    $('[href="#keutab4"]').closest('li').hide();
    $('[href="#keutab5"]').closest('li').hide();
    $('[href="#keutab6"]').closest('li').hide();
    $('[href="#keutab7"]').closest('li').hide();
    $('[href="#keutab8"]').closest('li').hide();
    $('[href="#keutab9"]').closest('li').hide();
  }else if(tipe=="Umur Piutang"){
    show_tab()
    $('[href="#keutab2"]').closest('li').hide();
    $('[href="#keutab3"]').closest('li').hide();
    $('[href="#keutab1"]').closest('li').hide();
    $('[href="#keutab8"]').closest('li').hide();
    $('[href="#keutab9"]').closest('li').hide();
  }else if(tipe=="Cek Tagihan Customer"){
    show_tab()
    $('[href="#keutab2"]').closest('li').hide();
    $('[href="#keutab3"]').closest('li').hide();
    $('[href="#keutab1"]').closest('li').hide();
    $('[href="#keutab7"]').closest('li').hide();
    $('[href="#keutab8"]').closest('li').hide();
    $('[href="#keutab9"]').closest('li').hide();
  }else if(tipe=="Vendor"){
    show_tab()
    $('[href="#keutab8"]').closest('li').show();
    $('[href="#keutab9"]').closest('li').show();
    $('[href="#keutab1"]').closest('li').hide();
    $('[href="#keutab2"]').closest('li').hide();
    $('[href="#keutab3"]').closest('li').hide();
    $('[href="#keutab4"]').closest('li').hide();
    $('[href="#keutab5"]').closest('li').hide();
    $('[href="#keutab6"]').closest('li').hide();
    $('[href="#keutab7"]').closest('li').hide();
    
  }

}
    // keuangan
    function keuangan(start) {
      tgl_tempo = $('#keu_tgl_tempo').val();
      tgl1 = $('#keu_tgl1').val();
      tgl2 = $('#keu_tgl2').val();
      tgltempo1 = $('#keu_tgltmp1').val();
      tgltempo2 = $('#keu_tgltmp2').val();
      tgltr1 = $('#keu_tgltr1').val();
      tgltr2 = $('#keu_tgltr2').val();
      namauser = $('#namauser').val();
      tipe = $('input[name="pilih_keu"]:checked').val();
      cair = $('#keu_gircair').val();
      tgltr_cek  = $('#keu_tgltr_cek').is(":checked")?"YA":"TIDAK";
      tgltmp_cek = $('#keu_tgltmp_cek').is(":checked")?"YA":"TIDAK";
      tglcair_cek = $('#keu_tglcair_cek').is(":checked")?"YA":"TIDAK";
      tgl_cair1 = $('#keu_tgl_cair1').val();
      tgl_cair2 = $('#keu_tgl_cair2').val();
      sisa = $('#keu_sisa').val();
      used = $('#keu_used').val();
      sisa_tf = $('#keu_sisa_tf').val();
      used_tf = $('#keu_used_tf').val();
      tgltf_cek = $('#keu_tgltf_cek').is(":checked")?"YA":"TIDAK";
      tgltf1 = $('#keu_tgltf1').val();
      tgltf2 = $('#keu_tgltf2').val();
      cek_bank  = $('input[name="keu_rekbank"]:checked').val();
      bank = $('#keu_rekbank_id').val();
      periode = $('#keu_periode').val();
      CsANo = $('#keu_cus_id').val();
      cek_cus = $('#keu_cus').is(":checked")?"YA":"TIDAK";
      lunas = $('input[name="keu_byr_so"]:checked').val();
      sup = $('input[name="keu_sup"]:checked').val();
      sup_vendor = $('#keu_vendor').val();
      supnm = $('#keu_supnm').val();
      sup_nojurnal = $('#keu_nojurnal').val();
      sup_tgls1 = $('#keu_tgls1').val();
      sup_tgls2 = $('#keu_tgls2').val();
      valid = true;
      if (tipe=="Giro Masuk") {
       var uri = site+"laporan/giro_masuk/"+start;
       var dat = {'tgltr1':tgltr1, 'tgltr2':tgltr2,'tgltempo1':tgltempo1, 'tgltempo2':tgltempo2,
       'tgltr_cek':tgltr_cek, 'tgltmp_cek':tgltmp_cek, 'cair':cair, 'tglcair_cek':tglcair_cek, 'tgl_cair1':tgl_cair1, 
       'tgl_cair1':tgl_cair1, 'tgl_cair2':tgl_cair2,'used':used, 'sisa':sisa, 'cek_bank':cek_bank, 'bank':bank };

     }else if(tipe=="Giro Keluar"){
      var uri = site+"laporan/giro_keluar/"+start;
      var dat = {'tgltr1':tgltr1, 'tgltr2':tgltr2,'tgltempo1':tgltempo1, 'tgltempo2':tgltempo2,
      'tgltr_cek':tgltr_cek, 'tgltmp_cek':tgltmp_cek, 'cair':cair, 'tglcair_cek':tglcair_cek, 'tgl_cair1':tgl_cair1, 
      'tgl_cair1':tgl_cair1, 'tgl_cair2':tgl_cair2,'used':used, 'sisa':sisa, 'cek_bank':cek_bank, 'bank':bank };

    }else if(tipe=="Transfer Keluar"){
      var uri = site+"laporan/transfer_keluar/"+start;
      var dat = {'tgltf1':tgltf1, 'tgltf2':tgltf2, 'tgltf_cek':tgltf_cek, 'cek_bank':cek_bank, 'bank':bank, 'used':used_tf,'sisa':sisa_tf};

    }else if(tipe=="Transfer Masuk"){
      var uri = site+"laporan/transfer_masuk/"+start;
      var dat = {'tgltf1':tgltf1, 'tgltf2':tgltf2, 'tgltf_cek':tgltf_cek, 'cek_bank':cek_bank, 'bank':bank, 'used':used_tf,'sisa':sisa_tf};

    }else if(tipe=="Umur Piutang"){
      var uri = site+"laporan/umur_piutang/"+start;
      var dat = {'tgl1':tgl1, 'tgl2':tgl2};

    }else if(tipe=="Customer Ktg Utang"){
            var uri = site+"laporan/cust_tukangutang/"+start;
                  var dat = {'tgl1':tgl1, 'tgl2':tgl2};

                      }
                      else if(tipe=="Cek Tagihan Customer"){
      var uri = site+"laporan/cek_tagihan_customer";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'tgl_tempo':tgl_tempo, 'CsANo':CsANo, 'lunas':lunas};
      if (cek_cus=="YA") {
        alert('Customer Belum Dipilih');
        valid = false;
        show_filter_keuangan();
      }
    }else if(tipe=="[Rekap] Penggunaan Budget Tahunan"){
      var uri = site+"laporan/rekap_budget_tahunan";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'periode':periode};
    }else if(tipe=="Vendor"){
      var uri = site+"laporan/cek_supplier";
      var dat = {'sup' : sup, 'sup_vendor' : sup_vendor, 'supnm' : supnm, 'sup_nojurnal' : sup_nojurnal, 'sup_tgls1' : sup_tgls1, 'sup_tgls2' : sup_tgls2};
    }

    if (valid) {
      $("#loading").show();
      link = uri+"?"+jQuery.param( dat );
      $('#ipage').show();
      $('#page').hide();
      $('#ipage').attr("src",link);
      console.log(link);
    }

  }
</script>
