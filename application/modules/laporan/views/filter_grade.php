<div class="modal fade" id="filter_gradeproduk" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Filter Laporan Grade Produk</h4>
      </div>
      <div class="modal-body">
        <!-- produk grade -->
        <div class="panel panel-default filter filter_sales filter_sales_formula">
          <div class="panel-heading"><h3 class="panel-title">Tipe HPP</h3></div>
          <div class="panel-body">
            <div class="form-group">
              <div class="radio" style="margin: 0;">
                <label><input checked type="radio" id="gr_hpp" name="gr_hpp" value="penjualan"> Saat Penjualan </label>
                <label><input type="radio" id="gr_hpp" name="gr_hpp" value="master"> Saat Ini </label>
                <label><input type="radio" id="gr_hpp" name="gr_hpp" value="pembukuan"> Rata2 (Pembukuan) </label>

              </div>
            </div>
          </div>
        </div>
        <!-- filter tanggal dari sampai -->
        <div class="panel panel-default filter filter_sales_formula filter_sales">
          <div class="panel-heading"><h3 class="panel-title">Tanggal</h3></div>
          <div class="panel-body">
            <div class="form-group col-sm-6">
              <label>Tanggal :</label>
              <div class="input-group ">
                <input type="text" name="gr_tgl_dari" id="gr_tgl_dari" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                <div class="input-group-btn">
                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-sm-6">
              <label>Sampai dengan :</label>
              <div class="input-group ">
                <input type="text" name="gr_tgl_sampai" id="gr_tgl_sampai" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                <div class="input-group-btn">
                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- filter sales -->
        <div class="panel panel-default filter filter_sales filter_sales_formula">
          <div class="panel-heading"><h3 class="panel-title">Sales</h3></div>
          <div class="panel-body">
            <div class="form-group">
              <div class="radio" style="margin: 0;">
                <label><input type="radio" id="gr_sales_all" name="sales" checked value="all"> All </label><br>
                <label><input type="radio" id="gr_sales_hanya" name="sales" value="sales"> Hanya Sales : </label>
                <div class="input-group" style="width: 100%">
                  <div class="input-group-btn">
                    <button type="button" class="btn btn-default btn-sm" onclick="cari_sales_()" title="Cari Sales"><i class="fa fa-search"></i></button>
                  </div>
                  <input type="text" name="gr_salesid" id="gr_salesid" class="form-control input-sm" readonly>
                  <input type="hidden" name="gr_saano" id="gr_saano">
                  <div class="input-group-btn" style="width: 70%">
                    <input type="text" name="gr_sanm" id="gr_sanm" class="form-control input-sm" readonly>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="panel panel-default" id="cari_sales_" style="display: none;">
          <div class="panel-heading"><h3 class="panel-title">
            <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_sales()"><i class="fa fa-times"></i></button> Daftar Sales ID</h3></div>
            <div class="panel-body">
              <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-5">Filter :</label>
                  <div class="col-sm-7">
                    <div class="input-group">
                      <input type="text" name="filter_sales" id="filter_sales" class="form-control input-sm" onkeyup="refresh_sales()">
                      <div class="input-group-btn"><button type="button" class="btn btn-success btn-sm" onclick="refresh_sales()"><i class="fa fa-refresh"></i></button></div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-5">Locked :</label>
                  <div class="col-sm-7">
                    <select class="form-control input-sm" name="lock_sales" id="lock_sales" onchange="refresh_sales()">
                      <option value=""></option>
                      <option value="Y">Ya</option>
                      <option value="N">Tidak</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered" id="tabel_sales_">
                  <thead>
                    <tr>
                      <th class="text-center">Kode Sales</th>
                      <th class="text-center">Nama Sales</th>
                      <th class="text-center">Alamat</th>
                      <th class="text-center">Locked</th>
                    </tr>
                  </thead>
                  <tbody>

                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="panel panel-default filter filter_sales filter_sales_formula">
            <div class="panel-heading"><h3 class="panel-title">Formula Produk</h3></div>
            <div class="panel-body">
              <div class="form-group">
                <div class="radio" style="margin: 0;">
                  <label><input checked type="radio" id="gr_formula" name="gr_formula" value="ALL"> ALL </label>
                  <label><input type="radio" id="gr_formula" name="gr_formula" value="Y"> Ya </label>
                  <label><input type="radio" id="gr_formula" name="gr_formula" value="N"> Tidak </label>

                </div>
              </div>
            </div>
          </div>
          <!-- end body -->
        </div>
        <div class="modal-footer">
          <button onclick="penjualan_()" type="button" class="btn btn-danger" > Tampilkan</button>
        </div>
      </div>
    </div>
  </div>
  <script type="text/javascript">
    $('input.jam').inputmask("hh:mm", {"placeholder": "hh:mm"});
    $('input.jam').click(function() {$(this).select(); });
    var site = "<?php echo base_url() ?>";
  // filter sales
  function cari_sales_() {
    $('#filter_gradeproduk .panel').hide();
    $('#filter_gradeproduk .panel#cari_sales_').show();
  }

  function close_sales() {
    inp = $('input[name=pilihsales]:checked').val();
    $('.filter').hide();
    inp = inp.trim().toLowerCase();
    inp = inp.replace(/ /g , "_");
    $('#filter_gradeproduk .filter.filter_'+inp).show();
    $('#filter_gradeproduk .panel#cari_sales_').hide();
    console.log(inp);
  }

  function refresh_sales() {
    $.ajax({
      url: site+"sales/cari_filtersales_f",
      type: "post",
      data: {'q':$('#filter_gradeproduk #filter_sales').val(),'lock':$('#lock_sales').val()}
    })
    .done(function (data){
      $("#filter_gradeproduk #tabel_sales_ tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function pilih_sales_f(a) {
    $('#filter_gradeproduk #gr_sanm').val($($(a).find('td')[1]).text());
    $('#filter_gradeproduk #gr_salesid').val($($(a).find('td')[0]).text());
    $('#filter_gradeproduk #gr_saano').val($($(a).find('td')[0]).text());
    $('#filter_gradeproduk #gr_sales_hanya').prop('checked',true);
    close_sales();
  }

</script>