<div class="row" style="margin: 0 -5px;">
  <div class="col-sm-3">
    <a onclick="show_filter_penjualan_()" href="#" class="btn btn-info btn-sm btn-block"><i class="fa fa-filter"></i> Filter</a>
  </div>
  <div class="col-sm-3">
    <button onclick="penjualan_(0)" title="Tampilkan" class="btn btn-sm btn-warning btn-block"><i class="fa fa-search"></i></button>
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
    <label><input type="radio" checked="true" name="pilihsales" value="SALES"> Penjualan By Sales</label><br>
    <label><input type="radio" checked="true" name="pilihsales" value="SALES FORMULA"> Penjualan By Sales (F)</label><br>
  </div>   
</div>

<script type="text/javascript">
  function show_filter_penjualan_() {
    inp = $('input[name=pilihsales]:checked').val();
    $('.filter').hide();
    inp = inp.trim().toLowerCase();
    inp = inp.replace(/ /g , "_");
    $('#filter_gradeproduk .filter.filter_'+inp).show();
    $('#filter_gradeproduk').modal('show');
  }

  function penjualan_(start=0) {
    perpage = $('#perpage').val();
    tgl1 = $('#gr_tgl_dari').val();
    tgl2 = $('#gr_tgl_sampai').val();
    tipe = $('input[name="pilihsales"]:checked').val();
    hpp = $('input[name="gr_hpp"]:checked').val();
    cek_sales = $('#gr_sales_all').is(":checked")?"true":"false";
    sales = $('#filter_gradeproduk #gr_salesid').val();
    formula = $('input[name="gr_formula"]:checked').val();

    valid = true;
    if (tipe=="SALES") {
      var uri = site+"laporan/lap_grade_produk/";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'perpage':perpage, 'sales':sales, 'cek_sales':cek_sales, 'hpp':hpp, 'formula':formula};

    }else if (tipe=="SALES FORMULA") {
      var uri = site+"laporan/lap_grade_produk_f/";
      var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'perpage':perpage, 'sales':sales, 'cek_sales':cek_sales, 'hpp':hpp, 'formula':formula};

    }

    if (valid) {
      $("#loading").show();
      link = uri+"?"+jQuery.param( dat );
      $('#ipage').show();
      $('#page').hide();
      $('#ipage').attr("src",link);
      console.log(link);
      $("#filter_gradeproduk").modal('hide');
    }
  }

</script>