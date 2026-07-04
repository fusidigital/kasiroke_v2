<div class="row" style="margin: 0 -5px;">

  <div class="col-sm-3">

    <a onclick="show_filter_penjualan2()" href="#" class="btn btn-info btn-block btn-sm"><i class="fa fa-filter"></i> Filter</a>

  </div>

  <div class="col-sm-3">

    <button onclick="penjualan2(0)" title="Tampilkan" class="btn btn-warning btn-block btn-sm"><i class="fa fa-search"></i></button>

  </div>

  <div class="col-sm-3">

    <button onclick="print_ipage()" title="Cetak" class="btn btn-primary btn-block btn-sm"><i class="fa fa-print"></i></button>

  </div>

  <div class="col-sm-3">

    <button onclick="tableToExcel_iframe('tabel_excel', 'QHomepro');" title="Eksport Excel" class="btn btn-danger btn-block btn-sm"><i class="fa fa-file-excel-o"></i></button>

  </div>

</div>



<div class="col-md-12">

  <div class="radio lap">

    <label> <input onclick="filter_pen2()" checked type="radio" name="menu_penj2" value="PENJUALAN MERK">Penjualan Merk</label> <br>
    <label> <input onclick="filter_pen2()" type="radio" name="menu_penj2" value="PENJUALAN CUSTOMER"> Penjualan Customer</label>
    <label> <input onclick="filter_pen2()" type="radio" name="menu_penj2" value="PENJUALAN SALES MERK"> Penjualan per Sales</label>     

    <br>

    <hr>

    <!-- <label> <input onclick="filter_pen2()" type="radio" name="menu_penj2" value="REKAP PENJUALAN MERK"> [Rekap Produk] Penjualan Per Merk</label>

      <label> <input onclick="filter_pen2()" type="radio" name="menu_penj2" value="REKAP PENJUALAN CUSTOMER"> [Rekap Produk] Penjualan Per Customer</label> -->

      <!-- <label> <input onclick="filter_pen2()" type="radio" name="menu_penj2" value="REKAP PENJUALAN CUSTOMER MERK"> [Rekap Produk] Penjualan Cust - Merk</label> -->

      <label> <input onclick="filter_pen2()" type="radio" name="menu_penj2" value="REKAP PENJUALAN SALES MERK"> Rekap Penjualan by Sales</label>   


      <hr>

      <label><input onclick="filter_pen2()" type="radio" name="menu_penj2" value="allpenjualan"> All Penjualan</label><br>
      <label><input onclick="filter_pen2()" type="radio" name="menu_penj2" value="retur"> All Retur Penjualan</label>
    <!-- 

    <label><input onclick="filter_pen2()" type="radio" name="menu_penj2" value="Rekap (Omset Bonus Sales)"> Rekap (Omset Bonus Sales)</label>

    <label><input onclick="filter_pen2()" type="radio" name="menu_penj2" value="Per Produk Retur Jual dan Bonus"> Per Produk Retur Jual dan Bonus</label>

    <label><input onclick="filter_pen2()" type="radio" name="menu_penj2" value="Per Transaksi Jual dan Bonus"> Per Transaksi Jual dan Bonus</label> -->



  </div>

</div>



<script type="text/javascript">

  function show_filter_penjualan2() {

    pilih = $('input[name=menu_penj2]:checked').val();

    $('#filter_pen2').modal('show');

    filter_pen2();

  }

  function show_tab(){

    $('[href="#p2tab1"]').closest('li').show();

    $('[href="#p2tab2"]').closest('li').show();

    $('[href="#p2tab3"]').closest('li').show();

    $('[href="#p2tab4"]').closest('li').show();

    $('[href="#p2tab5"]').closest('li').show();

    $('[href="#p2tab6"]').closest('li').show();

    $('[href="#p2tab7"]').closest('li').show();

    $('[href="#p2tab8"]').closest('li').show();

    $('[href="#p2tab9"]').closest('li').show();

    $('[href="#p2tab10"]').closest('li').show();

    $('[href="#p2tab11"]').closest('li').show();

    $('[href="#p2tab12"]').closest('li').show();

    $('[href="#p2tab13"]').closest('li').show();

  }



  function filter_pen2(){

    tipe = $('input[name="menu_penj2"]:checked').val();



    if (tipe=="PENJUALAN MERK") {

      show_tab();

      $('[href="#p2tab12"]').closest('li').hide();
      $('[href="#p2tab13"]').closest('li').hide();
      $('[href="#p2tab14"]').closest('li').hide();


    }else if(tipe=="retur"){
      $('[href="#p2tab12"]').closest('li').hide();
      $('[href="#p2tab13"]').closest('li').hide();
      $('[href="#p2tab14"]').closest('li').hide();
      $('[href="#p2tab15"]').closest('li').hide();
      $('[href="#p2tab11"]').closest('li').hide();
      $('[href="#p2tab9"]').closest('li').hide();
      $('[href="#p2tab10"]').closest('li').hide();

    }else if(tipe=="allpenjualan"){
      $('[href="#p2tab12"]').closest('li').hide();
      $('[href="#p2tab13"]').closest('li').hide();
      $('[href="#p2tab14"]').closest('li').hide();
      $('[href="#p2tab15"]').closest('li').hide();
      $('[href="#p2tab11"]').closest('li').hide();
      $('[href="#p2tab9"]').closest('li').hide();
      $('[href="#p2tab10"]').closest('li').hide();

    }else if(tipe=="Rekap (Omset Bonus Sales)"){

      show_tab();


    }else if(tipe=="Detail (Omset Bonus Sales)"){

      show_tab();


    }else if(tipe=="REKAP PENJUALAN MERK"){

      show_tab();


    }else if(tipe=="REKAP PENJUALAN CUSTOMER"){

      show_tab();


    }else if(tipe=="REKAP PENJUALAN CUSTOMER MERK"){

      show_tab();


    }else if(tipe=="REKAP PENJUALAN SALES MERK"){

      show_tab();


    }

  }



  function penjualan2() {

    tgl1          = $('#p2_tgl1').val();

    tgl2          = $('#p2_tgl2').val();

    tgldo1        = $('#p2_dotgl1').val();

    tgldo2        = $('#p2_dotgl2').val();

    tglrj         = $('#p2_dotgl1').val();

    tglrj2        = $('#p2_dotgl2').val();

    tgl_ps        = $('#p2_tgl_ps').val();

    tglbl1        = $('#tglbl1').val();

    tglbl2        = $('#tglbl2').val();

    tgl_ps2       = $('#p2_tgl_ps2').val();

    p2_tgl_retso  = $('#p2_retsotgl1').val();

    p2_tgl_retso2 = $('#p2_retsotgl2').val();

    cek_ret_so    = $('#cek_ret_so').is(":checked")?"YA":"TIDAK";

    tglpos1       = $('#p2_tgl_pos').val();

    tglpos2       = $('#p2_tgl_pos2').val();

    tgl_fnl       = $('#p2_tgl_fin').val();

    tgl_fnl2      = $('#p2_tgl_fin2').val();

    tgl_lunas     = $('#p2_tgl_lunas').val();

    tgl_lunas2    = $('#p2_tgl_lunas2').val();

    tgl_bk1       = $('#tgl_bk1').val();

    tgl_bk2       = $('#tgl_bk2').val();

    tglbm1        = $('#tglbm1').val();

    tglbm2        = $('#tglbm2').val();

    tglhpp_bln    = $('#tglhpp_bln').val();

    tglhpp_thn    = $('#tglhpp_thn').val();

    tgl_retrt     = $('#p2_tglrettr').val();

    tgl_retrt2    = $('#p2_tglrettr2').val();

    

    // filter cek

    refso         = $('#soref').is(":checked")?"YA":"TIDAK";

    ref           = $('input[name="ref"]:checked').val();

    hpp_cek       = $('input[name="p2_hpp_cek"]:checked').val();

    hrg_cek       = $('input[name="p2_hrg_cek"]:checked').val();

    margin_cek    = $('input[name="p2_margin_cek"]:checked').val();

    hanya_total   = $('input[name="p2_total_cek"]:checked').val();

    ref_final     = $('#p2_ref_final').is(":checked")?"YA":"TIDAK";

    ref_lunas     = $('#p2_ref_lunas').is(":checked")?"YA":"TIDAK";

    p2_ref_po     = $('#p2_ref_po').is(":checked")?"YA":"TIDAK";

    ref_tgl_so    = $('#ref_tgl_so').is(":checked")?"YA":"TIDAK";

    ref_tgl_do    = $('#p2_tgl_do').is(":checked")?"YA":"TIDAK";

    reftgl_bk     = $('#p2_cektgl_bk').is(":checked")?"YA":"TIDAK";

    p2_tgl_ret    = $('input[name="p2_tgl_ret"]:checked').val();

    tgl_retpos1   = $('#p2_retpostgl1').val();

    tgl_retpos2   = $('#p2_retpostgl2').val();

    stts_fnl      = $('#stts_fnl').val();

    stts_lns      = $('#stts_lns').val();

    stts_bm       = $('#stts_bm').val();

    

    user          = $('#user').val();

    namauser      = $('#namauser').val();

    omset         = $('#omset').val();

    tipe          = $('input[name="menu_penj2"]:checked').val();

    perpage       = $('#perpage').val();

    dari          = $('#dari').val();

    produk        = $('input[name="p2_pdkd"]:checked').val();

    PdPajak       = $('input[name="p2_stpj_pd"]:checked').val();

    PdKonsy       = $('input[name="p2_stkn_pd"]:checked').val();

    merk          = $('input[name="p2_mrano"]:checked').val();

    namamerk      = $('#p2_mrnm').val();

    sales         = $('input[name="p2_sano"]:checked').val();

    namasales     = $('#p2_sanm').val();

    supplier      = $('input[name="p2_spano"]:checked').val();

    namasupp      = $('input[name="p2_spnm"]').val();

    hpp           = $('input[name="p2_refhpp"]:checked').val();

    tag           = $('input[name="p2_tgano"]:checked').val();

    jnssok        = $('input[name="p2_jnsok"]:checked').val();

    jnssoc        = $('input[name="p2_jnsoc"]:checked').val();

    jnssod        = $('input[name="p2_jnsod"]:checked').val();

    promo         = $('input[name="promo"]:checked').val();

    kat           = $('input[name="p2_kat_cek"]:checked').val();

    jns           = $('input[name="p2_jns_cek"]:checked').val();

    csano         = $('input[name="p2_csano"]:checked').val();

    p2_jnsok      = $('#p2_jnsok').is(":checked")?"true":"false";

    stts_bk       = $('#stts_bk').val();

    stts_bl       = $('#stts_bl').val();

    refretpos     = $('#p2_retpos').is(":checked")?"YA":"TIDAK";

    refrjtr       = $('#p2_rjtr').is(":checked")?"YA":"TIDAK";

    refpos        = $('#refpos').is(":checked")?"YA":"TIDAK";

    margin        = $('input[name="p2_margin"]:checked').val();

    nilai_hpp     = $('input[name="p2_nhpp_cek"]:checked').val();

    order         = $('#order').val();

    cknoso        = $('#cknoso').is(':checked')?'Y':'N';

    noso          = $('#noso').val();

    not_tag       = $('#p22_tgano').val();

    nottag        = $('#p21_tgano').is(":checked")?"yes":"no";



    valid = true;

    if (tipe=="PENJUALAN MERK") {

     var uri = site+"laporan/penjualan_merk";



   }else if(tipe=="PENJUALAN CUSTOMER"){

    var uri = site+"laporan/penjualan_customer";



  }else if(tipe=="PENJUALAN CUSTOMER MERK"){

    var uri = site+"laporan/penjualan_customer_merk";



  }else if(tipe=="PENJUALAN SALES MERK"){

    var uri = site+"laporan/Penjualan_sales_merk";



  }else if(tipe=="REKAP PENJUALAN MERK"){

    var uri = site+"laporan/rekap_penjualan_merk";



  }else if(tipe=="REKAP PENJUALAN CUSTOMER"){

    var uri = site+"laporan/rekap_penjualan_customer";



  }else if(tipe=="REKAP PENJUALAN CUSTOMER MERK"){

    var uri = site+"laporan/rekap_penjualan_customer_merk";



  }else if(tipe=="REKAP PENJUALAN SALES MERK"){

    var uri = site+"laporan/rekap_penjualan_sales_merk";



  }else if(tipe=="Detail (Omset Bonus Sales)"){

    var uri = site+"laporan/detail_omset_sales";


  }else if(tipe=="allpenjualan"){

    var uri = site+"laporan/all_penjualan";



  }else if(tipe=="retur"){

    var uri = site+"laporan/all_retur";



  }else if(tipe=="Per Transaksi Jual dan Bonus"){

    var uri = site+"laporan/transaksi_retur_bonus";



  }

  var dat = {'tglpos1':tglpos1, 'tglpos2':tglpos2, 'tgl1':tgl1, 'tgl2':tgl2, 'tgldo1':tgldo1, 'tgldo2':tgldo2, 'tglrj':tglrj, 'tglrj2':tglrj2,

  'tgl_ps':tgl_ps,'tgl_ps2':tgl_ps2, 'p2_tgl_retso':p2_tgl_retso, 'p2_tgl_retso2':p2_tgl_retso2, 'tgl_bk1':tgl_bk1, 'tgl_bk2':tgl_bk2, 

  'user':user, 'namauser':namauser, 'tipe':tipe ,'perpage':perpage, 'dari':dari, 'tglbm1':tglbm1, 'tglbm2':tglbm2, 'ref_tgl_so':ref_tgl_so,

  'hpp':hpp, 'jnssok':jnssok, 'jnssoc':jnssoc, 'jnssod':jnssod, 'ref':ref,'promo':promo, 'csano':csano,'hpp_cek':hpp_cek,'hrg_cek':hrg_cek,

  'margin_cek':margin_cek, 'refrjtr':refrjtr, 'ref_tgl_do':ref_tgl_do, 'reftgl_bk':reftgl_bk,

  'ref_final':ref_final, 'ref_lunas':ref_lunas, 'p2_ref_po':p2_ref_po, 'p2_tgl_ret':p2_tgl_ret, 'cek_ret_so':cek_ret_so,

  'kat':kat, 'jns':jns, 'PdPajak':PdPajak ,'PdKonsy':PdKonsy, 'tgl_retpos1':tgl_retpos1, 'tgl_retpos2':tgl_retpos2,

  'produk':produk ,'merk':merk,'namamerk':namamerk, 'sales':sales, 'namasales':namasales, 'supplier':supplier, 'namasupp':namasupp,

  'p2_jnsok':p2_jnsok, 'stts_bk':stts_bk, 'tglbl1':tglbl1, 'stts_bl':stts_bl, 'tglbl2':tglbl2, 'tgl_lunas':tgl_lunas, 'tgl_lunas2':tgl_lunas2,

  'tgl_fnl':tgl_fnl, 'tgl_fnl2':tgl_fnl2 , 'stts_lns':stts_lns, 'stts_fnl':stts_fnl, 'stts_bm':stts_bm,

  'tgl_retrt':tgl_retrt,'tgl_retrt2':tgl_retrt2, 'nilai_hpp':nilai_hpp,'order':order,

  'refretpos':refretpos, 'refpos':refpos, 'tag':tag, 'tglhpp_bln':tglhpp_bln, 'tglhpp_thn':tglhpp_thn, 'margin':margin, 'refso':refso, 'cknoso':cknoso, 'noso':noso,

  'hanya_total':hanya_total, 'nottag':nottag, 'not_tag':not_tag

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



function set_tgl1(tgl){

  $('#p2_tgl1').val(tgl);

  $('#p2_dotgl1').val(tgl);

  $('#p2_rettgl1').val(tgl);

  $('#p2_tgl_lunas').val(tgl);

  $('#p2_tgl_fin').val(tgl);

  $('#p2_tgl_ps').val(tgl);

  $('#p2_retreftgl1').val(tgl);

  $('#p2_retsotgl1').val(tgl);

  $('#p2_tgl_pos').val(tgl);

  $('#p2_retpostgl1').val(tgl);

  $('#p2_tgl_retso').val(tgl);

  $('#tgl_bk1').val(tgl);

  $('#tglbl1').val(tgl);

  $('#tglbm1').val(tgl);

  $('#p2_tglrettr').val(tgl);

}



function set_tgl2(tgl){

  $('#p2_tgl2').val(tgl);

  $('#p2_dotgl2').val(tgl);

  $('#p2_rettgl2').val(tgl);

  $('#p2_retsotgl2').val(tgl);

  $('#p2_tgl_lunas2').val(tgl);

  $('#p2_tgl_fin2').val(tgl);

  $('#p2_tgl_ps2').val(tgl);

  $('#p2_retreftgl2').val(tgl);

  $('#p2_retsotgl2').val(tgl);

  $('#tgl_bk2').val(tgl);

  $('#tglbl2').val(tgl);

  $('#tglbm2').val(tgl);

  $('#p2_tgl_pos2').val(tgl);

  $('#p2_retpostgl2').val(tgl);

  $('#p2_tglrettr2').val(tgl);

}





</script>