<!-- FILTER BUKU BESAR -->
<div class="modal fade" id="filter_lain2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Filter Laporan Lain2</h4>
      </div>
      <div class="modal-body">
        <div class="nav-tabs-custom col-md-12">
          <ul class="nav nav-tabs">
            <li><a href="#lltab1" data-toggle="tab" aria-expanded="false"> Tanggal</a></li>
            <li><a href="#lncus" data-toggle="tab" aria-expanded="false"> Customer</a></li>
            <li><a href="#lltab2" data-toggle="tab" aria-expanded="false"> Produk</a></li>
            <li><a href="#lltab3" data-toggle="tab" aria-expanded="false"> Merk</a></li>
            <li><a href="#llsup" data-toggle="tab" aria-expanded="false"> Supllier</a></li>
            <li><a href="#llhpp" data-toggle="tab" aria-expanded="false"> HPP</a></li>
            <li><a href="#lldetail" data-toggle="tab" aria-expanded="false"> Detail</a></li>
          </ul>
          <div class="tab-content bg">
            <div class="tab-pane" id="lltab1">
              <div class="form-group">
                <label>Tanggal</label>
                <div class="input-group">
                  <input type="text" name="ln_tgl1" id="ln_tgl1" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                  <div class="input-group-btn">
                    <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                  </div>
                  <div class="input-group-addon"> s.d. </div>
                  <input type="text" name="ln_tgl2" id="ln_tgl2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                  <div class="input-group-btn">
                    <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="lldetail">
              <div class="form-group">
                <label>Gudang</label>
                <select class="form-control input-sm" name="llgudang" id="llgudang">
                  <option value="" selected>All</option>
                  <?php 
                    foreach ($dtGudang as $key => $valGudang) {
                      echo '<option value='.$valGudang['GdKd'].'>'.$valGudang['GdKd'].' - '.$valGudang['GdNm'].'</option>';
                    }
                  ?>
                </select>
                <label>Team</label>
               
                  <select class="form-control input-sm" name="llteamgudang" id="llteamgudang">
                    <option value="" selected>All</option>
                    <?php 
                      foreach ($teamGudang as $key => $valteam) {
                        echo '<option value='.$valteam['team'].'>'.$valteam['team'].'</option>';
                      }
                    ?>
                  </select>
              </div>
            </div><!-- tab 1 -->
            <div class="tab-pane" id="lncus">
              <!-- filter customer -->
              <div class="panel panel-default filter_customer">
                <div class="panel-heading"><h3 class="panel-title">customer</h3></div>
                <div class="panel-body">
                  <div class="form-group">
                    <div class="radio" style="margin: 0;">
                      <label><input type="radio" id="ln_customer_all" name="ln_customer" checked value="ALL"> All </label><br>
                      <label><input type="radio" id="ln_customer_hanya" name="ln_customer" value=""> Hanya customer : </label>
                      <div class="input-group" style="width: 100%">
                        <div class="input-group-btn">
                          <button type="button" class="btn btn-default btn-sm" onclick="lncari_customer()" title="Cari customer"><i class="fa fa-search"></i></button>
                        </div>
                        <input type="text" name="ln_customerid" id="ln_customerid" class="form-control input-sm" readonly>
                        <div class="input-group-btn" style="width: 70%">
                          <input type="text" name="ln_csnm" id="ln_csnm" class="form-control input-sm" readonly>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="panel panel-default cari_customer" id="cari_customer" style="display: none;">
                <div class="panel-heading"><h3 class="panel-title">
                  <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="lnclose_customer()"><i class="fa fa-times"></i></button> Daftar customer</h3></div>
                  <div class="panel-body">
                    <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                      <div class="form-group">
                        <div class="col-sm-6"> 
                          <select class="form-control input-sm" name="kolom_customer" id="kolom_customer">
                            <option value=a.CsANo>Kode customer</option>
                            <option value=a.CsNm>customer</option>
                            <option value=a.CsAlmt>Alamat</option>
                            <option value=a.CsLock>Lock</option>
                          </select>
                        </div>
                        <div class="col-sm-6">
                          <div class="input-group input-group-sm">
                            <input type="text" placeholder="Search" name="filter_customer" id="filter_customer" class="form-control input-sm" onkeyup="lnrefresh_customer()"> 
                            <div class="input-group-btn">
                              <button class="btn btn-danger" type="button" onclick="lnrefresh_customer()"><i class="fa fa-refresh"></i></button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="table-responsive">
                      <table class="table table-bordered" id="tabel_customer">
                        <thead>
                          <tr>
                            <th class="text-center">Kode customer</th>
                            <th class="text-center">Nama customer</th>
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
              </div>
              <div class="tab-pane" id="llsup">
                <!-- filter Supplier -->
                <div class="panel panel-default filter_supplier">
                  <div class="panel-heading"><h3 class="panel-title">Supplier</h3></div>
                  <div class="panel-body">
                    <div class="form-group">
                      <div class="radio" style="margin: 0;">
                        <label><input type="radio" id="ll_supplier_all" name="ll_supplier" checked value="ALL"> All </label><br>
                        <label><input type="radio" id="ll_supplier_hanya" name="ll_supplier" value=""> Hanya Supplier : </label>
                        <div class="input-group" style="width: 100%">
                          <div class="input-group-btn">
                            <button type="button" class="btn btn-default btn-sm" onclick="lncari_supplier()" title="Cari supplier"><i class="fa fa-search"></i></button>
                          </div>
                          <input type="text" name="ll_supplierid" id="ll_supplierid" class="form-control input-sm" readonly>
                          <div class="input-group-btn" style="width: 70%">
                            <input type="text" name="ll_spnm" id="ll_spnm" class="form-control input-sm" readonly>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="panel panel-default cari_supplier" id="cari_supplier" style="display: none;">
                  <div class="panel-heading"><h3 class="panel-title">
                    <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="lnclose_supplier()"><i class="fa fa-times"></i></button> Daftar Supplier</h3></div>
                    <div class="panel-body">
                      <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                        <div class="form-group">
                          <div class="col-sm-6"> 
                            <select class="form-control input-sm" name="kolom_supplier" id="kolom_supplier">
                              <option value=a.SpANo>Kode Supplier</option>
                              <option value=a.SpNm>Supplier</option>
                              <option value=a.SpAlmt>Alamat</option>
                              <option value=a.SpLock>Lock</option>
                            </select>
                          </div>
                          <div class="col-sm-6">
                            <div class="input-group input-group-sm">
                              <input type="text" placeholder="Search" name="filterll_supplier" id="filter_supplier" class="form-control input-sm" onkeyup="lnrefresh_supplier()"> 
                              <div class="input-group-btn">
                                <button class="btn btn-danger" type="button" onclick="lnrefresh_supplier()"><i class="fa fa-refresh"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-bordered" id="tabel_supplier">
                          <thead>
                            <tr>
                              <th class="text-center">Kode Supplier</th>
                              <th class="text-center">Nama Supplier</th>
                              <th class="text-center">.</th>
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
                </div>
                <!-- customer -->
                <div class="tab-pane" id="llhpp">
                  <div class="form-group">
                   <label><input type="checkbox" name="ll_hpp_cek" value="ok"> Tampilkan HPP</label> 
                 </div>
                 <label>Penggunaan Hpp</label>
                 <div class="hpp row" style="padding: 11px;">
                  <label><input type="radio" checked name="p2_hpp" checked value="HPP Saat Penjualan">HPP saat penjualan</label><br>
                  <label><input type="radio" name="p2_hpp" checked value="HPP Saat Ini">HPP Menu Produk Saat Ini</label><br>
                  <div class="col-md-6">
                    <label><input type="radio" name="p2_hpp" value="HPP Pembukuan">Hpp Pembukuan, Periode </label>
                  </div>
                  <div class="col-md-3">
                    <select class="form-control input-sm" name="tglhpp_bln" id="tglhpp_bln">
                      <option value="01">Januari</option>
                      <option value="02">Februari</option>
                      <option value="03">Maret</option>
                      <option value="04">April</option>
                      <option value="05">Mei</option>
                      <option value="06">Juni</option>
                      <option value="07">Juli</option>
                      <option value="08">Agustus</option>
                      <option value="09">September</option>
                      <option value="10">Oktober</option>
                      <option value="11">November</option>
                      <option value="12">Desember</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <input type="number" min="2000" max="9999" value="2010" class="form-control input-sm input-xs" name="tglhpp_thn" id="tglhpp_thn">
                  </div>
                </div>
              </div>
              <!-- hpp -->
              <!-- filter Produk -->
              <div class="tab-pane" id="lltab2">
                <div class="panel panel-default filter_produk">
                  <div class="panel-heading"><h3 class="panel-title">Produk</h3></div>
                  <div class="panel-body">
                    <div class="form-group">
                      <div class="radio" style="margin: 0;">
                        <label><input type="radio" id="ln_produk_all" name="ln_produk" checked value="ALL"> All </label><br>
                        <label><input type="radio" id="ln_produk_hanya" name="ln_produk" value=""> Hanya Produk : </label>
                        <div class="input-group" style="width: 100%">
                          <div class="input-group-btn">
                            <button type="button" class="btn btn-default btn-sm" onclick="lncari_produk()" title="Cari Produk"><i class="fa fa-search"></i></button>
                          </div>
                          <input type="text" name="ln_produkid" id="ln_produkid" class="form-control input-sm" readonly>
                          <div class="input-group-btn" style="width: 70%">
                            <input type="text" name="ln_pdnm" id="ln_pdnm" class="form-control input-sm" readonly>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <label>Seri</label>
                      <input type="text" name="ln_pdseri" id="ln_pdseri" class="form-control input-sm">
                    </div>
                  </div>
                </div>
                <div class="panel panel-default cari_produk" id="cari_produk" style="display: none;">
                  <div class="panel-heading"><h3 class="panel-title">
                    <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="lnclose_produk()"><i class="fa fa-times"></i></button> Daftar Produk</h3></div>
                    <div class="panel-body">
                      <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                        <div class="form-group">
                          <div class="col-sm-6"> 
                            <select class="form-control input-sm" name="kolom_produk" id="kolom_produk">
                              <option value="p.PdANo">Kode produk</option>
                              <option value="p.PdNm">Produk</option>
                              <option value="m.MrNm">Merk</option>
                              <option value="p.PdFormula">Formula</option>
                              <option value="p.PdSat">Satuan</option>
                              <option value="p.PdLock">Lock</option>
                            </select>
                          </div>
                          <div class="col-sm-6">
                            <div class="input-group input-group-sm">
                              <input type="text" placeholder="Search" name="filter_produk" id="filter_produk" class="form-control input-sm" onkeyup="lnrefresh_produk()"> 
                              <div class="input-group-btn">
                                <button class="btn btn-danger" type="button" onclick="lnrefresh_produk()"><i class="fa fa-refresh"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-bordered" id="tabel_produk">
                          <thead>
                            <tr>
                              <th class="text-center">Kode produk</th>
                              <th class="text-center">Nama produk</th>
                              <th class="text-center">Satuan</th>
                              <th class="text-center">Formula</th>
                              <th class="text-center">Locked</th>
                            </tr>
                          </thead>
                          <tbody>

                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- tab merk -->
                <div class="tab-pane" id="lltab3">
                  <div class="panel panel-default filter_merk">
                    <div class="panel-heading"><h3 class="panel-title">Merk</h3></div>
                    <div class="panel-body">
                      <div class="form-group">
                        <div class="radio" style="margin: 0;">
                          <label><input type="radio" id="ln_merk_all" name="ln_merk" checked value="ALL"> All </label><br>
                          <label><input type="radio" id="ln_merk_hanya" name="ln_merk" value=""> Hanya Merk : </label>
                          <div class="input-group" style="width: 100%">
                            <div class="input-group-btn">
                              <button type="button" class="btn btn-default btn-sm" onclick="lncari_merk()" title="Cari Merk"><i class="fa fa-search"></i></button>
                            </div>
                            <input type="text" name="ln_merkid" id="ln_merkid" class="form-control input-sm" readonly>
                            <div class="input-group-btn" style="width: 70%">
                              <input type="text" name="ln_mrnm" id="ln_mrnm" class="form-control input-sm" readonly>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel panel-default cari_merk" id="cari_merk" style="display: none;">
                    <div class="panel-heading"><h3 class="panel-title">
                      <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="lnclose_merk()"><i class="fa fa-times"></i></button> Daftar Merk</h3></div>
                      <div class="panel-body">
                        <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                          <div class="form-group">
                            <div class="col-sm-6"> 
                              <select class="form-control input-sm" name="kolom_merk" id="kolom_merk">
                                <option value="a.MrNm">Merk</option>
                                <option value="a.MrANo">Kode Merk</option>
                                <option value="a.MrLock">Lock</option>
                              </select>
                            </div>
                            <div class="col-sm-6">
                              <div class="input-group input-group-sm">
                                <input type="text" placeholder="Search" name="filter_merk" id="filter_merk" class="form-control input-sm" onkeyup="lnrefresh_merk()"> 
                                <div class="input-group-btn">
                                  <button class="btn btn-danger" type="button" onclick="lnrefresh_merk()"><i class="fa fa-refresh"></i></button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="table-responsive">
                          <table class="table table-bordered" id="tabel_merk">
                            <thead>
                              <tr>
                                <th class="text-center">Kode Merk</th>
                                <th class="text-center">Nama Merk</th>
                                <th class="text-center">Locked</th>
                              </tr>
                            </thead>
                            <tbody>

                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div><!-- tab -->

            </div><!-- modal body-->
            <div class="modal-footer">
              <button onclick="lain2()" type="button" class="btn btn-danger" data-dismiss="modal"> Tampilkan</button>
            </div>
          </div>
        </div>
      </div>
      <script type="text/javascript">
        $('#p2_pdnm').autocomplete({
          serviceUrl: site+'autocomplete/cari_produk',
          autoSelectFirst:true,
          onSelect: function (data){
            $('#p2_pdkd').val(''+data.id);
            $('#p2_pdnm').val(''+data.nama);
          }
        });
  // filter customer
  function lncari_customer() {
    $('#filter_lain2 .filter_customer').hide();
    $('#filter_lain2 .cari_customer').show();
  }
  function lnclose_customer() {
    $('#filter_lain2 .filter_customer').show();
    $('#filter_lain2 .cari_customer').hide();
  }
  function lnrefresh_customer() {
    $.ajax({
      url: site+"konsumen/lncari_customer",
      type: "post",
      data: {'q':$('#filter_lain2 #filter_customer').val(), 'kolom':$('#filter_lain2 #kolom_customer').val()}
    })
    .done(function (data){
      $("#filter_lain2 #tabel_customer tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function lnpilih_customer(a) {
    $('#ln_csnm').val($($(a).find('td')[1]).text());
    $('#ln_customerid').val($($(a).find('td')[0]).text());
    $('#ln_customer_hanya').prop('checked',true);
    $('#ln_customer_hanya').val($($(a).find('td')[1]).text());
    lnclose_customer();
  }
  // filter produk
  function lncari_produk() {
    $('#filter_lain2 .filter_produk').hide();
    $('#filter_lain2 .cari_produk').show();
  }
  function lnclose_produk() {
    $('#filter_lain2 .filter_produk').show();
    $('#filter_lain2 .cari_produk').hide();
  }
  function lnrefresh_produk() {
    $.ajax({
      url: site+"produk/carifilter_produkln",
      type: "post",
      data: {'q':$('#filter_lain2 #filter_produk').val(), 'kolom':$('#filter_lain2 #kolom_produk').val()}
    })
    .done(function (data){
      $("#filter_lain2 #tabel_produk tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function lnpilih_produk(a) {
    $('#ln_pdnm').val($($(a).find('td')[1]).text());
    $('#ln_produkid').val($($(a).find('td')[0]).text());
    $('#ln_produk_hanya').val($($(a).find('td')[1]).text());
    $('#ln_produk_hanya').prop('checked',true);
    lnclose_produk();
  }
  // filter merk
  function lncari_merk() {
    $('#filter_lain2 .filter_merk').hide();
    $('#filter_lain2 .cari_merk').show();
  }
  function lnclose_merk() {
    $('#filter_lain2 .filter_merk').show();
    $('#filter_lain2 .cari_merk').hide();
  }
  function lnrefresh_merk() {
    $.ajax({
      url: site+"merek/lncari_merk",
      type: "post",
      data: {'q':$('#filter_lain2 #filter_merk').val(), 'kolom':$('#filter_lain2 #kolom_merk').val()}
    })
    .done(function (data){
      $("#filter_lain2 #tabel_merk tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function lnpilih_merk(a) {
    $('#ln_mrnm').val($($(a).find('td')[1]).text());
    $('#ln_merkid').val($($(a).find('td')[0]).text());
    $('#ln_merk_hanya').prop('checked',true);
    $('#ln_merk_hanya').val($($(a).find('td')[1]).text());
    lnclose_merk();
  }
  //filter supplier
  function lncari_supplier() {
    $('#filter_lain2 .filter_supplier').hide();
    $('#filter_lain2 .cari_supplier').show();
  }
  function pilih_supplier(a) {

    $('#pm_spnm').val($($(a).find('td')[1]).text());
    $('#pm_supplierid').val($($(a).find('td')[0]).text());
    $('#pm_supplier_hanya').prop('checked',true);
    $('#pm_supplier_hanya').val($($(a).find('td')[1]).text());
    close_supplier();
  }
  function lnclose_supplier() {
    $('#filter_lain2 .filter_supplier').show();
    $('#filter_lain2 .cari_supplier').hide();
  }
  
  function lnrefresh_supplier() {
    $.ajax({
      url: site+"suplier/cari_supplier/lainlain",
      type: "post",
      data: {'q':$('#filter_lain2 #filter_supplier').val(), 'kolom':$('#filter_lain2 #kolom_supplier').val()}
    })
    .done(function (data){
      $("#filter_lain2 #tabel_supplier tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function pilih_supplier(a) {
    $('#ll_spnm').val($($(a).find('td')[1]).text());
    $('#ll_supplierid').val($($(a).find('td')[0]).text());
    $('#ll_supplier_hanya').prop('checked',true);
    $('#ll_supplier_hanya').val($($(a).find('td')[1]).text());
    lnclose_supplier();
  }
</script>
