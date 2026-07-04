<div class="modal fade" id="filter_stok" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Filter Laporan Stok</h4>
      </div>
      <div class="modal-body">
        <div class="nav-tabs-custom col-md-12">
          <ul class="nav nav-tabs">
            <li><a href="#stpenerimaan" data-toggle="tab" aria-expanded="false"> Penerimaan</a></li>
            <li><a href="#stpengiriman" data-toggle="tab" aria-expanded="false"> Pengiriman</a></li>
            <li><a href="#sttab1" data-toggle="tab" aria-expanded="false"> Tanggal</a></li>
            <li><a href="#sttab3" data-toggle="tab" aria-expanded="false"> Transaksi Stok</a></li>
            <li><a href="#sttab2" data-toggle="tab" aria-expanded="false"> Produk</a></li>
            <li><a href="#sttab5" data-toggle="tab" aria-expanded="false"> Gudang </a></li>
            <li><a href="#stmerk" data-toggle="tab" aria-expanded="false"> Merk</a></li>
            <li><a href="#stkat" data-toggle="tab" aria-expanded="false"> Kategori</a></li>
            <li><a href="#stsupp" data-toggle="tab" aria-expanded="false"> Supplier</a></li>
            <li><a href="#stsales" data-toggle="tab" aria-expanded="false"> Sales</a></li>
            <li><a href="#stcus" data-toggle="tab" aria-expanded="false"> Customer</a></li>
            <li><a href="#stjen" data-toggle="tab" aria-expanded="false"> Jenis</a></li>
            <li><a href="#ststatus" data-toggle="tab" aria-expanded="false"> Status Produk</a></li>
            <li><a href="#sttab4" data-toggle="tab" aria-expanded="false"> User</a></li>
            <li><a href="#stkirim" data-toggle="tab" arial-expanded="false"> Status Kirim SO</a></li>
            <li><a href="#stsbl" data-toggle="tab" aria-expanded="false"> Status BL</a></li>
            <?php if(cek_akses('hpp')==1){?>
            <li><a href="#sthpp" data-toggle="tab" aria-expanded="false"> HPP</a></li>
            <?php } ?>
            <li><a href="#stjnsso" data-toggle="tab" aria-expanded="false"> Jenis SO</a></li>
            <li><a href="#stjnskirimso" data-toggle="tab" aria-expanded="false"> Jenis Kirim SO</a></li>
            <li><a href="#ststok" data-toggle="tab" aria-expanded="false"> QTY Stok</a></li>
            <li><a href="#sturut" data-toggle="tab" aria-expanded="false"> Pengurutan</a></li>
            <li><a href="#stbooking" data-toggle="tab" aria-expanded="false"> Booking</a></li>
          </ul>
          <div class="tab-content bg">
            <div class="tab-pane" id="stbooking">
              <div class="form-group">
                <b>Status Booking ? </b>
                <div class="radio">
                  <label style="width: 100%">
                    <label><input type="radio" name="st_book" checked value="DO">Sudah Lepas Semua</label>
                    <label><input type="radio" name="st_book" value="PO">Belum Lepas</label>
                  </label>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="sturut">
              <div class="form-group">
                <label>Urutkan Berdasarkan</label>
                <select class="form-control input-sm" id="st_urutby">
                  <option value="kode">Kode Produk</option>
                  <option value="nama">Nama Produk</option>
                  <option value="stok">Stok</option>
                  <option value="hpp">HPP</option>
                  <option value="total">TOTAL</option>
                </select>
              </div>
            </div>
            <div class="tab-pane" id="stjnskirimso">
              <b>Jenis Pengiriman SO </b>
              <div class="radio">
                <label style="width: 100%">
                  <label><input type="checkbox" id="st_jnskirimdo" name="st_jnskirimdo" checked value="DO">DO / Delivery Order</label>
                  <label><input type="checkbox" id="st_jnskirimpo" name="st_jnskirimpo" checked value="PO">PO Referensi SO</label>
                </label>
              </div>
            </div>
            <div class="tab-pane" id="ststok">
              <b>Qty Produk</b>
              <div class="radio">
                <label style="width: 100%">
                  <label><input type="radio" name="st_qtystok" value="ALL" onclick="remInputQTY()">ALL</label><br>
                  <label><input type="radio" name="st_qtystok" value="<0" onclick="remInputQTY()"> Kurang Dari Nol</label><br>
                  <label><input type="radio" name="st_qtystok" value=">0" checked onclick="remInputQTY()"> Lebih Dari Nol</label><br>
                  <label><input type="radio" name="st_qtystok" value="=0" onclick="remInputQTY()"> Sama Dengan Nol</label><hr>
                  <label><input type="radio" name="st_qtystok" value="Qty Mulai Dari" onclick="inqtyMulai()"> Qty Mulai Dari</label><br>
                  <div id="pesanMulai"></div>
                  <div class="col-xs-2">
                  

                  <div class="form-group col-md-6">
                    <label id="lblmulai">Mulai</label>
                    <input type="text" class="form-control" name="qty_mulai" id="qty_mulai" placeholder="ex:1">
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label id="lblsampai">Sampai</label>
                    <input type="text" class="form-control" name="qty_sampai" id="qty_sampai" placeholder="ex:5">
                  </div>

                  <label><input type="radio" name="st_qtystok" value="Kurang Dari Min. Stok" onclick="remInputQTY()"> Kurang Dari Min. Stok</label>
                  </div>
                  
                  
                </label>
              </div>
            </div>
            <div class="tab-pane" id="stjnsso">
              <b>Jenis SO </b>
              <div class="radio">
                <label style="width: 100%">
                  <label><input type="checkbox" name="st_jnsok" checked value="K">K-Konsumen</label>
                  <label><input type="checkbox" name="st_jnsod" checked value="D">D-Distribusi</label>
                  <label><input type="checkbox" name="st_jnsoc" checked value="C">C-Toko</label>
                </label>
              </div>
            </div>
            <div class="tab-pane" id="sthpp">
              <div class="form-group">
               <label><input type="checkbox" id="st_hpp_cek" value=""> Tampilkan HPP</label> 
             </div>
             <label>Penggunaan Hpp</label>
             <div class="hpp row" style="padding: 11px;">
              <label><input type="radio" checked name="st_hpp" checked value="HPP Saat Penjualan">HPP saat penjualan</label><br>
              <label><input type="radio" name="st_hpp" checked value="HPP Saat Ini">HPP Menu Produk Saat Ini</label><br>
              <div class="col-md-6 text-right">
                <label><input type="radio" name="st_hpp" value="HPP Pembukuan">Hpp Pembukuan, Periode </label>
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
          <!-- tab penerimaan -->
          <div class="tab-pane" id="stpengiriman">
           <div class="panel panel-default form-horizontal">
            <div class="panel-body">
              <div class="form-group">
                <label class="control-label col-sm-3 text-left">Tgl Keseluruhan</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <input onchange="set_tglkrm1(this.value)" type="text" name="st_tglkrm" id="st_tglkrm" class="bg-yellow form-control date" value="<?php echo date('d/m/Y') ?>">
                    <div class="input-group-btn">
                      <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                    </div>
                    <div class="input-group-addon"> s.d. </div>
                    <input onchange="set_tglkrm2(this.value)" type="text" name="st_tglkrm2" id="st_tglkrm2" class="bg-yellow form-control date" value="<?php echo date('d/m/Y') ?>">
                    <div class="input-group-btn">
                      <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- panel -->
          <div class="form-group">
            <label class="control-label col-sm-3 text-left"><input checked type="checkbox" name="stbkrefrb" id="stbkrefrb" value="BK"> BK ref Retur Beli </label>
            <div>
              <span>Tanggal BK ref RB</span>
              <div class="input-group">
               <input type="text" name="st_tglbkrb1" id="st_tglbkrb1" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
               <div class="input-group-btn">
                <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
              </div>
              <div class="input-group-addon"> s.d. </div>
              <input type="text" name="st_tglbkrb2" id="st_tglbkrb2" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
              <div class="input-group-btn">
                <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
              </div>
            </div>
          </div>
        </div>
        -------------------------------------------------------------------------------------------------
        <div class="form-group">
          <label><input checked type="checkbox" name="strefdoso" id="strefdoso" value="DO"> DO Referensi SO </label>
        </div>
        <div class="form-group">
          <div class="row">
            <label class="control-label col-sm-3 text-right"><input checked type="checkbox" id="sttgldo" value="Y"> Tanggal DO : </label>
            <div class="col-sm-9">
              <div class="input-group">
               <input type="text" name="sttgldo1" id="sttgldo1" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
               <div class="input-group-btn">
                <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
              </div>
              <div class="input-group-addon"> s.d. </div>
              <input type="text" name="sttgldo2" id="sttgldo2" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
              <div class="input-group-btn">
                <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
<!--       <div class="form-group">
        <div class="row">
          <label class="control-label col-sm-3 text-right"><input checked type="checkbox" id="sttglbk"> Tanggal BK : </label>
          <div class="col-sm-9">
            <div class="input-group">
             <input type="text" name="sttgldobk1" id="sttgldobk1" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
             <div class="input-group-btn">
              <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
            </div>
            <div class="input-group-addon"> s.d. </div>
            <input type="text" name="sttgldobk2" id="sttgldobk2" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
            <div class="input-group-btn">
              <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div> -->
    <div class="form-group">
      <div class="row">
        <label class="control-label col-sm-3 text-right"> Sudah BK : </label>
        <div class="col-sm-9">
          <select class="form-control" name="stbk" id="stbk">
            <option value="SEMUA">Semua</option>
            <option value="YA">Ya</option>
            <option value="TIDAK">Tidak</option>
          </select>
        </div>
      </div>
    </div>
    <div class="form-group">
      <div class="row">
        <label class="control-label col-sm-3 text-right"> Supir : </label>
        <div class="col-sm-9">
          <input type="text" name="stsopir" id="stsopir" class="form-control">
        </div>
      </div>
    </div>
    <!-- tgl bm -->
  </div> 
  <!-- tab penerimaan -->
  <div class="tab-pane" id="stpenerimaan">
   <div class="panel panel-default">
    <div class="panel-body">
      <div class="form-group">
        <label class="control-label col-sm-3 text-left">Tgl Keseluruhan</label>
        <div class="col-sm-9">
          <div class="input-group">
            <input onchange="set_tglst1(this.value)" type="text" name="st_tglall" id="st_tglall" class="bg-yellow form-control date" value="<?php echo date('d/m/Y') ?>">
            <div class="input-group-btn">
              <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
            </div>
            <div class="input-group-addon"> s.d. </div>
            <input onchange="set_tglst2(this.value)" type="text" name="st_tglall2" id="st_tglall2" class="bg-yellow form-control date" value="<?php echo date('d/m/Y') ?>">
            <div class="input-group-btn">
              <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- panel -->
  <div class="form-group">
    <label class="control-label col-sm-3 text-left"><input checked type="checkbox" id="stbmrefpo" value="BM"> BM ref PO </label>
    <div>
      <span>Tanggal BM</span>
      <div class="input-group">
       <input type="text" name="st_tglbm1" id="st_tglbm1" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
       <div class="input-group-btn">
        <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
      </div>
      <div class="input-group-addon"> s.d. </div>
      <input type="text" name="st_tglbm2" id="st_tglbm2" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
      <div class="input-group-btn">
        <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
      </div>
    </div>
  </div>
</div>
-------------------------------------------------------------------------------------------------
<div class="form-group">
  <label><input checked type="checkbox" id="strefrj" value="RJ"> RJ/Retur Jual </label>
</div>
<div class="form-group">
  <div class="row">
    <label class="control-label col-sm-3 text-right"><input type="checkbox" id="sttglrj" value="Y"> Tanggal RJ : </label>
    <div class="col-sm-9">
      <div class="input-group">
       <input type="text" name="sttglrj1" id="sttglrj1" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
       <div class="input-group-btn">
        <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
      </div>
      <div class="input-group-addon"> s.d. </div>
      <input type="text" name="sttglrj2" id="sttglrj2" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
      <div class="input-group-btn">
        <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
      </div>
    </div>
  </div>
</div>
</div>
<div class="form-group">
  <div class="row">
    <label class="control-label col-sm-3 text-right"><input checked type="checkbox" id="sttglbm" value="Y"> Tanggal BM : </label>
    <div class="col-sm-9">
      <div class="input-group">
       <input type="text" name="sttglbm1" id="sttglbm1" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
       <div class="input-group-btn">
        <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
      </div>
      <div class="input-group-addon"> s.d. </div>
      <input type="text" name="sttglbm2" id="sttglbm2" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">
      <div class="input-group-btn">
        <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>
      </div>
    </div>
  </div>
</div>
</div>
<div class="form-group">
</div>
<!-- tgl bm -->
</div>            
<div class="tab-pane" id="stkat">
  <!-- filter kategori -->
  <div class="panel panel-default filter_kategori">
    <div class="panel-heading"><h3 class="panel-title">Kategori</h3></div>
    <div class="panel-body">
      <div class="form-group">
        <div class="radio" style="margin: 0;">
          <label><input type="radio" id="st_kategori_all" name="st_kategori" checked value="ALL"> All </label><br>
          <label><input type="radio" id="st_kategori_hanya" name="st_kategori" value="HANYA"> Hanya Kategori : </label>
          <div class="input-group" style="width: 100%">
            <div class="input-group-btn">
              <button type="button" class="btn btn-default btn-sm" onclick="stcari_kategori()" title="Cari Kategori"><i class="fa fa-search"></i></button>
            </div>
            <input type="text" name="st_ktgano" id="st_ktgano" class="form-control input-sm" readonly>
            <div class="input-group-btn" style="width: 70%">
              <input type="text" name="st_ktgnm" id="st_ktgnm" class="form-control input-sm" readonly>
            </div>
          </div>
          <label><input type="radio" id="st_kategori_hanya" name="st_kategori" value="DIVISION" onclick="pilih_division()"> Hanya Divison : </label>
           <div id="cari_division">
              <input type="text" placeholder="Cari Division" name="div_cari" id="div_cari" class="form-control input-sm">
              <input type="hidden" name="KtgANo_div" id="KtgANo_div" class="form-control input-sm" value="ALL">
           </div>

        </div>
      </div>
    </div>
  </div>
  <div class="panel panel-default cari_kategori" id="cari_kategori" style="display: none;">
    <div class="panel-heading"><h3 class="panel-title">
      <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="stclose_kategori()"><i class="fa fa-times"></i></button> Daftar Kategori</h3></div>
      <div class="panel-body">
        <div class="col-sm-9 col-sm-offset-3 form-horizontal">
          <div class="form-group">
            <div class="col-sm-6"> 
              <select class="form-control input-sm" name="kolom_kategori" id="kolom_kategori">
                <option value=ktgano>Kode Kategori</option>
                <option value=ktgnm>Kategori</option>
                <option value=ktglock>Lock</option>
              </select>
            </div>
            <div class="col-sm-6">
              <div class="input-group input-group-sm">
                <input type="text" placeholder="Search" name="filter_kategori" id="filter_kategori" class="form-control input-sm" onkeyup="strefresh_kategori()"> 
                <div class="input-group-btn">
                  <button class="btn btn-danger" type="button" onclick="strefresh_kategori()"><i class="fa fa-refresh"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered" id="tabel_kategori">
            <thead>
              <tr>
                <th class="text-center">Kode Kategori</th>
                <th class="text-center">Nama Kategori</th>
                <th class="text-center">Locked</th>
              </tr>
            </thead>
            <tbody>

            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div><!-- tab 1 -->
  <div class="tab-pane" id="stsupp">
    <!-- filter Supplier -->
    <div class="panel panel-default filter_supplier">
      <div class="panel-heading"><h3 class="panel-title">Supplier</h3></div>
      <div class="panel-body">
        <div class="form-group">
          <div class="radio" style="margin: 0;">
            <label><input type="radio" id="st_supplier_all" name="st_supplier" checked value="ALL"> All </label><br>
            <label><input type="radio" id="st_supplier_hanya" name="st_supplier" value=""> Hanya Supplier : </label>
            <div class="input-group" style="width: 100%">
              <div class="input-group-btn">
                <button type="button" class="btn btn-default btn-sm" onclick="stcari_supplier()" title="Cari supplier"><i class="fa fa-search"></i></button>
              </div>
              <input type="text" name="st_supplierid" id="st_supplierid" class="form-control input-sm" readonly>
              <div class="input-group-btn" style="width: 70%">
                <input type="text" name="st_spnm" id="st_spnm" class="form-control input-sm" readonly>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="panel panel-default cari_supplier" id="cari_supplier" style="display: none;">
      <div class="panel-heading"><h3 class="panel-title">
        <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="stclose_supplier()"><i class="fa fa-times"></i></button> Daftar Supplier</h3></div>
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
                  <input type="text" placeholder="Search" name="filterst_supplier" id="filter_supplier" class="form-control input-sm" onkeyup="strefresh_supplier()"> 
                  <div class="input-group-btn">
                    <button class="btn btn-danger" type="button" onclick="strefresh_supplier()"><i class="fa fa-refresh"></i></button>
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
    <div class="tab-pane" id="stcus">
      <!-- filter customer -->
      <div class="panel panel-default filter_customer">
        <div class="panel-heading"><h3 class="panel-title">Customer</h3></div>
        <div class="panel-body">
          <div class="form-group">
            <div class="radio" style="margin: 0;">
              <label><input type="radio" id="st_customer_all" name="st_customer" checked value="ALL"> All </label><br>
              <label><input type="radio" id="st_customer_hanya" name="st_customer" value=""> Hanya Customer : </label>
              <div class="input-group" style="width: 100%">
                <div class="input-group-btn">
                  <button type="button" class="btn btn-default btn-sm" onclick="stcari_customer()" title="Cari customer"><i class="fa fa-search"></i></button>
                </div>
                <input type="text" name="st_customerid" id="st_customerid" class="form-control input-sm" readonly>
                <div class="input-group-btn" style="width: 70%">
                  <input type="text" name="st_csnm" id="st_csnm" class="form-control input-sm" readonly>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="panel panel-default cari_customer" id="cari_customer" style="display: none;">
        <div class="panel-heading"><h3 class="panel-title">
          <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="stclose_customer()"><i class="fa fa-times"></i></button> Daftar Customer</h3></div>
          <div class="panel-body">
            <div class="col-sm-9 col-sm-offset-3 form-horizontal">
              <div class="form-group">
                <div class="col-sm-6"> 
                  <select class="form-control input-sm" name="kolom_customer" id="kolom_customer">
                    <option value=a.CsNm>Customer</option>
                    <option value=a.CsANo>Kode customer</option>
                    <option value=a.CsAlmt>Alamat</option>
                    <option value=a.CsLock>Lock</option>
                  </select>
                </div>
                <div class="col-sm-6">
                  <div class="input-group input-group-sm">
                    <input type="text" placeholder="Search" name="filter_customer" id="filter_customer" class="form-control input-sm" onkeyup="strefresh_customer()"> 
                    <div class="input-group-btn">
                      <button class="btn btn-danger" type="button" onclick="strefresh_customer()"><i class="fa fa-refresh"></i></button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered" id="tabel_customer">
                <thead>
                  <tr>
                    <th class="text-center">Kode Customer</th>
                    <th class="text-center">Nama Customer</th>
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
      <div class="tab-pane" id="stsales">
        <!-- filter customer -->
        <div class="panel panel-default filter_sales">
          <div class="panel-heading"><h3 class="panel-title">Sales</h3></div>
          <div class="panel-body">
            <div class="form-group">
              <div class="radio" style="margin: 0;">
                <label><input type="radio" id="st_sales_all" name="st_sales" checked value="ALL"> All </label><br>
                <label><input type="radio" id="st_sales_hanya" name="st_sales" value=""> Hanya Sales : </label>
                <div class="input-group" style="width: 100%">
                  <div class="input-group-btn">
                    <button type="button" class="btn btn-default btn-sm" onclick="stcari_sales()" title="Cari sales"><i class="fa fa-search"></i></button>
                  </div>
                  <input type="text" name="st_salesid" id="st_salesid" class="form-control input-sm" readonly>
                  <div class="input-group-btn" style="width: 70%">
                    <input type="text" name="st_sanm" id="st_sanm" class="form-control input-sm" readonly>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="panel panel-default cari_sales" id="cari_sales" style="display: none;">
          <div class="panel-heading"><h3 class="panel-title">
            <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="stclose_sales()"><i class="fa fa-times"></i></button> Daftar Sales</h3></div>
            <div class="panel-body">
              <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                <div class="form-group">
                  <div class="col-sm-6"> 
                    <select class="form-control input-sm" name="kolom_sales" id="kolom_sales">
                      <option value=a.SaANo>Kode Sales</option>
                      <option value=a.SaNm>Sales</option>
                      <option value=a.SaAlmt>Alamat</option>
                      <option value=a.SaLock>Lock</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <div class="input-group input-group-sm">
                      <input type="text" placeholder="Search" name="filter_sales" id="filter_sales" class="form-control input-sm" onkeyup="strefresh_sales()"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="strefresh_sales()"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered" id="tabel_sales">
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
        </div>
        <!-- sales -->
        <div class="tab-pane" id="stjen">
          <!-- filter Jenis -->
          <div class="panel panel-default filter_jenis">
            <div class="panel-heading"><h3 class="panel-title">Jenis</h3></div>
            <div class="panel-body">
              <div class="form-group">
                <div class="radio" style="margin: 0;">
                  <label><input type="radio" id="st_jenis_all" name="st_jenis" checked value="ALL"> All </label><br>
                  <label><input type="radio" id="st_jenis_hanya" name="st_jenis" value="jenis"> Hanya Jenis : </label>
                  <div class="input-group" style="width: 100%">
                    <div class="input-group-btn">
                      <button type="button" class="btn btn-default btn-sm" onclick="stcari_jenis()" title="Cari jenis"><i class="fa fa-search"></i></button>
                    </div>
                    <input type="text" name="st_JnsANo" id="st_JnsANo" class="form-control input-sm" readonly>
                    <div class="input-group-btn" style="width: 70%">
                      <input type="text" name="st_JnsNm" id="st_JnsNm" class="form-control input-sm" readonly>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="panel panel-default cari_jenis" id="cari_jenis" style="display: none;">
            <div class="panel-heading"><h3 class="panel-title">
              <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="stclose_jenis()"><i class="fa fa-times"></i></button> Daftar Jenis</h3></div>
              <div class="panel-body">
                <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                  <div class="form-group">
                    <div class="col-sm-6"> 
                      <select class="form-control input-sm" name="kolom_jenis" id="kolom_jenis">
                        <option value=a.JnsANo>Kode Jenis</option>
                        <option value=a.JnsNm>Jenis</option>
                        <option value=a.JnsLock>Lock</option>
                      </select>
                    </div>
                    <div class="col-sm-6">
                      <div class="input-group input-group-sm">
                        <input type="text" placeholder="Search" name="filter_jenis" id="filter_jenis" class="form-control input-sm" onkeyup="strefresh_jenis()"> 
                        <div class="input-group-btn">
                          <button class="btn btn-danger" type="button" onclick="strefresh_jenis()"><i class="fa fa-refresh"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-bordered" id="tabel_jenis">
                    <thead>
                      <tr>
                        <th class="text-center">Kode Jenis</th>
                        <th class="text-center">Nama Jenis</th>
                        <th class="text-center">Locked</th>
                      </tr>
                    </thead>
                    <tbody>

                    </tbody>
                  </table>
                </div>

              </div>
            </div>
          </div><!-- tab 1 -->
          <div class="tab-pane" id="sttab1">
            <div class="form-group">
              <b>Untuk Menampilkan stok awal 2019 pilih tanggal awal *31/12/2018
              Tanggal</b>
              <label>Tanggal</label>
              <div class="input-group">
                <input type="text" name="st_tgl1" id="st_tgl1" class="bg-yellow form-control date date2" value="<?php echo date('d/m/Y') ?>">
                <div class="input-group-btn">
                  <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                </div>
                <div class="input-group-addon">s.d.</div>
                <input type="text" name="st_tgl2" id="st_tgl2" class="bg-yellow form-control date date2" value="<?php echo date('d/m/Y') ?>">
                <div class="input-group-btn">
                  <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group">
              <?php if(cek_akses('hpp')==1){?>
              <label><input type="checkbox" name="st_cekharga" id="st_cekharga" value="ok"> Tampilkan Harga</label> 
              <?php } ?>
            </div>
          </div><!-- tab 1 -->
          <div class="tab-pane" id="sttab2">
            <!-- filter Produk -->
            <div class="panel panel-default filter_produk">
              <div class="panel-heading"><h3 class="panel-title">Produk</h3></div>
              <div class="panel-body">
                <div class="form-group">
                  <div class="radio" style="margin: 0;">
                    <label><input type="radio" id="st_produk_all" name="st_produk" checked value="ALL"> All </label><br>
                    <label><input type="radio" id="st_produk_hanya" name="st_produk" value="N"> Hanya Produk : </label>
                    <div class="input-group" style="width: 100%">
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-default btn-sm" onclick="stcari_produk()" title="Cari Produk"><i class="fa fa-search"></i></button>
                      </div>
                      <input type="text" name="st_produkid" id="st_produkid" class="form-control input-sm" readonly>
                      <div class="input-group-btn" style="width: 70%">
                        <input type="text" name="st_pdnm" id="st_pdnm" class="form-control input-sm" readonly>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>Seri</label>
                  <input type="text" name="st_pdseri" id="st_pdseri" class="form-control input-sm">
                </div>
                <div class="form-group">
                  <label>Urutan Produk</label>
                  <select class="form-control input-sm" id="st_pdorder">
                    <option value="kode"> Kode Produk</option>
                    <option value="nama">Nama Produk</option>
                    <option value="tanggal">Tanggal Transaksi</option>
                    <option value="gudang">Gudang</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Nama Produk, Mengandung kata</label>
                  <input type="text" name="st_namaproduk" id="st_namaproduk" class="form-control input-sm">
                </div>
              </div>
            </div>
            <div class="panel panel-default cari_produk" id="cari_produk" style="display: none;">
              <div class="panel-heading"><h3 class="panel-title">
                <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="stclose_produk()"><i class="fa fa-times"></i></button> Daftar Produk</h3></div>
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
                          <input type="text" placeholder="Search" name="filter_produk" id="filter_produk" class="form-control input-sm" onkeyup="strefresh_produk()"> 
                          <div class="input-group-btn">
                            <button class="btn btn-danger" type="button" onclick="strefresh_produk()"><i class="fa fa-refresh"></i></button>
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
            <div class="tab-pane" id="ststatus">
              <div class="form-group">
                <div class="panel panel-default" style="margin-bottom: 10px;">
                  <div class="panel-heading">
                    <h3 class="panel-title">Status Produk</h3>
                  </div>
                  <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">
                    <div class="radio">
                      <label><input type="radio" name="st_sttsprod" checked value="ALL">ALL</label><br>
                      <label><input type="radio" name="st_sttsprod" value="Y">Hanya .</label><br>
                      <label><input type="radio" name="st_sttsprod" value="N">Hanya Putus</label>
                    </div>
                    <!-- panel body -->
                  </div>
                </div>
              </div>
            </div><!-- tab 1 -->
            <div class="tab-pane" id="sttab3">
              <b>Transaksi Stok </b>
              <div class="checkbox">
                <label><input type="checkbox" name="st_ckmutasi" checked value="MU">Mutasi/Pindah Lokasi</label><br>
                <label><input type="checkbox" name="st_ckubahseri" checked value="PS">Perubahan Seri</label><br>
                <label><input type="checkbox" name="st_ckpystok" checked value="PY">Penyesuaian Stok</label><br>
                <!-- <label><input type="checkbox" name="st_ckbooking" value="putus">Booking Stok</label> -->
              </div>
            </div>
            <div class="tab-pane" id="sttab4">
              <!-- filter user -->
              <div class="panel panel-default filter_user">
                <div class="panel-heading"><h3 class="panel-title">User</h3></div>
                <div class="panel-body">
                  <div class="form-group">
                    <div class="radio" style="margin: 0;">
                      <label><input type="radio" id="st_user_all" name="stuser" checked value="ALL"> All </label><br>
                      <label><input type="radio" id="st_user_hanya" name="stuser" value=""> Hanya User : </label>
                      <div class="input-group" style="width: 100%">
                        <div class="input-group-btn">
                          <button type="button" class="btn btn-default btn-sm" onclick="stcari_user()" title="Cari User"><i class="fa fa-search"></i></button>
                        </div>
                        <input type="text" name="st_usrid" id="st_usrid" class="form-control input-sm" readonly>
                        <div class="input-group-btn" style="width: 70%">
                          <input type="text" name="st_usrnm" id="st_usrnm" class="form-control input-sm" readonly>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="panel panel-default stcari_user" id="stcari_user" style="display: none;">
                <div class="panel-heading"><h3 class="panel-title">
                  <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="stclose_user()"><i class="fa fa-times"></i></button> Daftar User ID</h3></div>
                  <div class="panel-body">
                    <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                      <div class="form-group">
                        <label class="control-label col-sm-5">Filter :</label>
                        <div class="col-sm-7">
                          <div class="input-group">
                            <input type="text" name="filter_user" id="filter_user" class="form-control input-sm" onkeyup="strefresh_user()">
                            <div class="input-group-btn"><button type="button" class="btn btn-success btn-sm" onclick="strefresh_user()"><i class="fa fa-refresh"></i></button></div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-sm-5">Locked :</label>
                        <div class="col-sm-7">
                          <select class="form-control input-sm" name="lock_user" id="lock_user" onchange="strefresh_user()">
                            <option value=""></option>
                            <option value="Y">Ya</option>
                            <option value="N">Tidak</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="table-responsive">
                      <table class="table table-bordered" id="tabel_user">
                        <thead>
                          <tr>
                            <th class="text-center">Kode User</th>
                            <th class="text-center">Nama User</th>
                            <th class="text-center">Kode Group</th>
                            <th class="text-center">Nama Group</th>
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
              <div class="tab-pane" id="sttab5">  
                <!-- filter Gudang -->
                <div class="panel panel-default filter_gudang">
                  <div class="panel-heading"><h3 class="panel-title">Gudang</h3></div>
                  <div class="panel-body">
                    <div class="form-group">
                      <div class="radio" style="margin: 0;">
                        <label><input type="radio" id="st_gudang_all" name="st_gudang" checked value="ALL"> All </label><br>
                        <label><input type="radio" id="st_gudang_hanya" name="st_gudang" value=""> Hanya Gudang : </label>
                        <div class="input-group" style="width: 100%">
                          <div class="input-group-btn">
                            <button type="button" class="btn btn-default btn-sm" onclick="cari_gudang1()" title="Cari gudang"><i class="fa fa-search"></i></button>
                          </div>
                          <input type="text" name="st_gudangid" id="st_gudangid" class="form-control input-sm" readonly>
                          <input type="hidden" name="st_gdid" id="st_gdid">
                          <div class="input-group-btn" style="width: 70%">
                            <input type="text" name="st_gdnm" id="st_gdnm" class="form-control input-sm" readonly>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="panel panel-default cari_gudang" id="cari_gudang" style="display: none;">
                  <div class="panel-heading"><h3 class="panel-title">
                    <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_gudang1()"><i class="fa fa-times"></i></button> Daftar Gudang</h3></div>
                    <div class="panel-body">
                      <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                        <div class="form-group">
                          <div class="col-sm-6"> 
                            <select class="form-control input-sm" name="kolom_gudang" id="kolom_gudang">
                              <option value="a.GdKd">Kode Gudang</option>
                              <option value="a.GdNm">Gudang</option>
                              <option value="a.GdLock">Lock</option>
                            </select>
                          </div>
                          <div class="col-sm-6">
                            <div class="input-group input-group-sm">
                              <input type="text" placeholder="Search" name="filter_gudang" id="filter_gudang" class="form-control input-sm" onkeyup="refresh_gudang1()"> 
                              <div class="input-group-btn">
                                <button class="btn btn-danger" type="button" onclick="refresh_gudang1()"><i class="fa fa-refresh"></i></button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-bordered" id="tabel_gudang">
                          <thead>
                            <tr>
                              <th class="text-center">Kode gudang</th>
                              <th class="text-center">Nama gudang</th>
                              <th class="text-center">Locked</th>
                            </tr>
                          </thead>
                          <tbody>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <!-- filter Gudang B -->
                  <div class="panel panel-default filter_gudang2">
                    <div class="panel-heading"><h3 class="panel-title">Gudang Tujuan</h3></div>
                    <div class="panel-body">
                      <div class="form-group">
                        <div class="radio" style="margin: 0;">
                          <label><input type="radio" id="st_gudang_all2" name="st_gudang2" checked value="ALL"> All </label><br>
                          <label><input type="radio" id="st_gudang_hanya2" name="st_gudang2" value=""> Hanya Gudang : </label>
                          <div class="input-group" style="width: 100%">
                            <div class="input-group-btn">
                              <button type="button" class="btn btn-default btn-sm" onclick="cari_gudang2()" title="Cari gudang"><i class="fa fa-search"></i></button>
                            </div>
                            <input type="text" name="st_gudangid2" id="st_gudangid2" class="form-control input-sm" readonly>
                            <input type="hidden" name="st_gdid2" id="st_gdid2">
                            <div class="input-group-btn" style="width: 70%">
                              <input type="text" name="st_gdnm2" id="st_gdnm2" class="form-control input-sm" readonly>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="panel panel-default cari_gudang2" id="cari_gudang2" style="display: none;">
                    <div class="panel-heading"><h3 class="panel-title">
                      <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="close_gudang2()"><i class="fa fa-times"></i></button> Daftar Gudang</h3></div>
                      <div class="panel-body">
                        <div class="col-sm-9 col-sm-offset-3 form-horizontal">
                          <div class="form-group">
                            <div class="col-sm-6"> 
                              <select class="form-control input-sm" name="kolom_gudang2" id="kolom_gudang2">
                                <option value="a.GdKd">Kode Gudang</option>
                                <option value="a.GdNm">Gudang</option>
                                <option value="a.GdLock">Lock</option>
                              </select>
                            </div>
                            <div class="col-sm-6">
                              <div class="input-group input-group-sm">
                                <input type="text" placeholder="Search" name="filter_gudang2" id="filter_gudang2" class="form-control input-sm" onkeyup="refresh_gudang2()"> 
                                <div class="input-group-btn">
                                  <button class="btn btn-danger" type="button" onclick="refresh_gudang2()"><i class="fa fa-refresh"></i></button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="table-responsive">
                          <table class="table table-bordered" id="tabel_gudang2">
                            <thead>
                              <tr>
                                <th class="text-center">Kode gudang</th>
                                <th class="text-center">Nama gudang</th>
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
                  <div class="tab-pane" id="stmerk">
                    <!-- filter Merk -->
                    <div class="panel panel-default filter_merk">
                      <div class="panel-heading"><h3 class="panel-title">Merk</h3></div>
                      <div class="panel-body">
                        <div class="form-group">
                          <div class="radio" style="margin: 0;">
                            <label><input type="radio" id="st_merk_all" name="st_merk" checked value="ALL"> All </label><br>
                            <label><input type="radio" id="st_merk_hanya" name="st_merk" value=""> Hanya Merk : </label>
                            <div class="input-group" style="width: 100%">
                              <div class="input-group-btn">
                                <button type="button" class="btn btn-default btn-sm" onclick="stcari_merk()" title="Cari Merk"><i class="fa fa-search"></i></button>
                              </div>
                              <input type="text" name="st_merkid" id="st_merkid" class="form-control input-sm" readonly>
                              <div class="input-group-btn" style="width: 70%">
                                <input type="text" name="st_MrNm" id="st_MrNm" class="form-control input-sm" readonly>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="panel panel-default cari_merk" id="cari_merk" style="display: none;">
                      <div class="panel-heading"><h3 class="panel-title">
                        <button type="button" title="Close" class="btn btn-danger btn-xs " onclick="stclose_merk()"><i class="fa fa-times"></i></button> Daftar Merk</h3></div>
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
                                  <input type="text" placeholder="Search" name="filter_merk" id="filter_merk" class="form-control input-sm" onkeyup="strefresh_merk()"> 
                                  <div class="input-group-btn">
                                    <button class="btn btn-danger" type="button" onclick="strefresh_merk()"><i class="fa fa-refresh"></i></button>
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
                    <!-- tab 3 -->
                    <div class="tab-pane" id="stkirim">
                      <!-- filter statur kirim so -->
                      <div class="panel panel-default filter  filter_pembayaran_so_customer filter_pembayaran_so_tanggal">
                        <div class="panel-heading"><h3 class="panel-title">Status Kirim SO</h3></div>
                        <div class="panel-body">
                          <div class="form-group col-sm-6">
                            <label>Tanggal SO:</label>
                            <div class="input-group ">
                              <input type="text" name="st_tglso1" id="st_tglso1" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                              <div class="input-group-btn">
                                <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                              </div>
                            </div>
                          </div>
                          <div class="form-group col-sm-6">
                            <label>Sampai dengan :</label>
                            <div class="input-group ">
                              <input type="text" name="st_tglso2" id="st_tglso2" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                              <div class="input-group-btn">
                                <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                              </div>
                            </div>
                          </div>
                          <div class="form-horizontal">
                            <div class="form-group">
                              <div class="col-md-3">
                                <label>Status kirim</label>
                              </div>
                              <div class="col-md-9">
                                <select class="form-control input-sm" name="st_kirim" id="st_kirim">
                                  <option value="all">semua kondisi</option>
                                  <option value="Belum ada Pengiriman sama sekali">Belum ada Pengiriman sama sekali</option>
                                  <option value="Pengiriman belum lengkap">Pengiriman belum lengkap</option>
                                  <option value="Pengiriman Sudah Lengkap">Pengiriman Sudah Lengkap</option>
                                </select>
                              </div>
                            </div>
                          </div>
                          <div class="form-horizontal">
                            <div class="form-group">
                              <div class="col-md-3">
                                <label>Status Lunas</label>
                              </div>
                              <div class="col-md-9">
                                <select class="form-control input-sm" name="st_stlns" id="st_stlns">
                                  <option value="semua">semua</option>
                                  <option value="Ya">Ya</option>
                                  <option value="Tidak">Tidak</option>
                                </select>
                              </div>
                            </div>
                          </div>
                          <div class="form-horizontal">
                            <div class="form-group">
                              <div class="col-md-3">
                                <label>Status Finalize</label>
                              </div>
                              <div class="col-md-9">
                                <select class="form-control input-sm" name="st_stfln" id="st_stfln">
                                  <option value="Semua">semua</option>
                                  <option value="Ya">Ya</option>
                                  <option value="Tidak">Tidak</option>
                                </select>
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="row">
                              <div class="col-md-3">
                                <label><input type="checkbox" id="st_cek_tglfnl" name="st_cek_tglfnl"> Tanggal Finalize </label>
                              </div>
                              <div class="col-md-9">
                                <div class="form-group col-sm-6">
                                  <label>Tanggal Finalize:</label>
                                  <div class="input-group ">
                                    <input type="text" name="st_fnltgl1" id="st_fnltgl1" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                                    <div class="input-group-btn">
                                      <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group col-sm-6">
                                  <label>Sampai dengan :</label>
                                  <div class="input-group ">
                                    <input type="text" name="st_fnltgl2" id="st_fnltgl2" class="form-control date date2 input-sm" value="<?php echo date('d/m/Y') ?>">
                                    <div class="input-group-btn">
                                      <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="tab-pane" id="stsbl">
                      <div class="form-group">
                        <div class="panel panel-default" style="margin-bottom: 10px;">
                          <div class="panel-heading">
                            <h3 class="panel-title">Status BL</h3>
                          </div>
                          <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">
                            <div class="radio">
                              <label><input type="radio" name="st_sttsbl" checked value="ALL">ALL</label><br>
                              <label><input type="radio" name="st_sttsbl" value="SUDAH">Sudah BL</label><br>
                              <label><input type="radio" name="st_sttsbl" value="BELUM">Belum BL</label>
                            </div>
                            <!-- panel body -->
                          </div>
                        </div>
                      </div>
                    </div><!-- tab status bl -->
                  </div>
                </div><!-- tab -->

              </div><!-- modal body-->
              <div class="modal-footer">
                <button onclick="kartu_stok()" type="button" class="btn btn-danger"> Tampilkan</button>
              </div>
            </div>
          </div>
        </div>

        <script type="text/javascript">
          $('#st_pdnm').autocomplete({
            serviceUrl: site+'autocomplete/cari_produk',
            autoSelectFirst:true,
            onSelect: function (data){
              $('#st_pdkd').val(''+data.id);
              $('#st_cekpdkd').val(''+data.id);
              $('#st_pdnm').val(''+data.nama);
            }
          });
    // filter gudang
    function cari_gudang1() {
      $('#filter_stok .filter_gudang').hide();
      $('#filter_stok .cari_gudang').show();
    }
    function close_gudang1() {
      $('#filter_stok .filter_gudang').show();
      $('#filter_stok .cari_gudang').hide();
    }
    function refresh_gudang1() {
      $.ajax({
        url: site+"gudang/cari_gudang1",
        type: "post",
        data: {'q':$('#filter_stok #filter_gudang').val(), 'kolom':$('#filter_stok #kolom_gudang').val()}
      })
      .done(function (data){
        $("#filter_stok #tabel_gudang tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function pilih_gudang1(a) {
      $('#st_gdid').val($(a).find('td>.gdid').text());
      $('#st_gdnm').val($($(a).find('td')[1]).text());
      $('#st_gudangid').val($($(a).find('td')[0]).text());
      $('#st_gudang_hanya').prop('checked',true);
      $('#st_gudang_hanya').val($($(a).find('td')[0]).text());
      close_gudang1();
    }
    // filter gudang B
    function cari_gudang2() {
      $('#filter_stok .filter_gudang2').hide();
      $('#filter_stok .cari_gudang2').show();
    }
    function close_gudang2() {
      $('#filter_stok .filter_gudang2').show();
      $('#filter_stok .cari_gudang2').hide();
    }
    function refresh_gudang2() {
      $.ajax({
        url: site+"gudang/cari_gudang2",
        type: "post",
        data: {'q':$('#filter_stok #filter_gudang2').val(), 'kolom':$('#filter_stok #kolom_gudang2').val()}
      })
      .done(function (data){
        $("#filter_stok #tabel_gudang2 tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function pilih_gudang2(a) {
      $('#st_gdid2').val($(a).find('td>.gdid').text());
      $('#st_gdnm2').val($($(a).find('td')[1]).text());
      $('#st_gudangid2').val($($(a).find('td')[0]).text());
      $('#st_gudang_hanya2').prop('checked',true);
      $('#st_gudang_hanya2').val($($(a).find('td')[0]).text());
      close_gudang2();
    }
    // filter merk
    function stcari_merk() {
      $('#filter_stok .filter_merk').hide();
      $('#filter_stok .cari_merk').show();
    }
    function stclose_merk() {
      $('#filter_stok .filter_merk').show();
      $('#filter_stok .cari_merk').hide();
    }
    function strefresh_merk() {
      $.ajax({
        url: site+"merek/stcari_merk",
        type: "post",
        data: {'q':$('#filter_stok #filter_merk').val(), 'kolom':$('#filter_stok #kolom_merk').val()}
      })
      .done(function (data){
        $("#filter_stok #tabel_merk tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function stpilih_merk(a) {
      $('#st_MrNm').val($($(a).find('td')[1]).text());
      $('#st_merkid').val($($(a).find('td')[0]).text());
      $('#st_merk_hanya').prop('checked',true);
      $('#st_merk_hanya').val($($(a).find('td')[1]).text());
      stclose_merk();
    }
    // filter produk
    function stcari_produk() {
      $('#filter_stok .filter_produk').hide();
      $('#filter_stok .cari_produk').show();
    }
    function stclose_produk() {
      $('#filter_stok .filter_produk').show();
      $('#filter_stok .cari_produk').hide();
    }
    function strefresh_produk() {
      $.ajax({
        url: site+"produk/cari_filter_produkst",
        type: "post",
        data: {'q':$('#filter_stok #filter_produk').val(), 'kolom':$('#filter_stok #kolom_produk').val()}
      })
      .done(function (data){
        $("#filter_stok #tabel_produk tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function stpilih_produk(a) {
      $('#st_pdnm').val($($(a).find('td')[1]).text());
      $('#st_produkid').val($($(a).find('td')[0]).text());
      $('#st_produk_hanya').val($($(a).find('td')[1]).text());
      $('#st_produk_hanya').prop('checked',true);
      stclose_produk();
    }
        // filter kategori
        function stcari_kategori() {
          $('#filter_stok .filter_kategori').hide();
          $('#filter_stok .cari_kategori').show();
        }
        function stclose_kategori() {
          $('#filter_stok .filter_kategori').show();
          $('#filter_stok .cari_kategori').hide();
        }
        function strefresh_kategori() {
          $.ajax({
            url: site+"kategori/stcari_kategori",
            type: "post",
            data: {'q':$('#filter_stok #filter_kategori').val(), 'kolom':$('#filter_stok #kolom_kategori').val()}
          })
          .done(function (data){
            $("#filter_stok #tabel_kategori tbody").html(data);
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }
        function stpilih_kategori(a) {
          $('#st_ktgnm').val($($(a).find('td')[1]).text());
          $('#st_ktgano').val($($(a).find('td')[0]).text());
          $('#st_kategori_hanya').prop('checked',true);
          $('#st_kategori_hanya').val($($(a).find('td')[1]).text());
          stclose_kategori();
        }

        /* start division */
        function pilih_division(){
          $('#cari_division').show();
        }

        $('#st_kategori_all').change(function(){
          $('#KtgANo_div').val('');
          $('#KtgANo_div').val('ALL');
          $('#div_cari').val('');
          $('#cari_division').hide();
        });

        $('#st_kategori_hanya').change(function(){
          $('#KtgANo_div').val('');
          $('#KtgANo_div').val('ALL');
          $('#div_cari').val('');
          $('#cari_division').hide();
        });

         $('#div_cari').autocomplete({
          serviceUrl: site+'autocomplete/cari_division',
          autoSelectFirst:true,
          width: 'auto',
          onSelect: function (data){
            $('#div_cari').val(''+data.nama);
            $('#KtgANo_div').val(data.id);
          }
        });

        /* end division */

        
    // filter jenis
    function stcari_jenis() {
      $('#filter_stok .filter_jenis').hide();
      $('#filter_stok .cari_jenis').show();
    }
    function stclose_jenis() {
      $('#filter_stok .filter_jenis').show();
      $('#filter_stok .cari_jenis').hide();
    }
    function strefresh_jenis() {
      $.ajax({
        url: site+"jenis/stcari_jenis",
        type: "post",
        data: {'q':$('#filter_stok #filter_jenis').val(), 'kolom':$('#filter_stok #kolom_jenis').val()}
      })
      .done(function (data){
        $("#filter_stok #tabel_jenis tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function stpilih_jenis(a) {
      $('#st_JnsNm').val($($(a).find('td')[1]).text());
      $('#st_JnsANo').val($($(a).find('td')[0]).text());
      $('#st_jenis_hanya').prop('checked',true);
      $('#st_jenis_hanya').val($($(a).find('td')[1]).text());
      stclose_jenis();
    }

  // filter user
  function stcari_user() {
    $('#filter_stok .filter_user').hide();
    $('#filter_stok .stcari_user').show();
  }

  function stclose_user() {
    $('#filter_stok .filter_user').show();
    $('#filter_stok .stcari_user').hide();
  }

  function strefresh_user() {
    $.ajax({
      url: site+"user/stcari_user",
      type: "post",
      data: {'q':$('#filter_stok #filter_user').val(),'lock':$('#lock_user').val()}
    })
    .done(function (data){
      $("#filter_stok #tabel_user tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function stpilih_user(a) {
    $('#st_usrid').val($(a).find('td>.usrid').text());
    $('#st_usrnm').val($($(a).find('td')[1]).text());
    $('#st_user_hanya').prop('checked',true);
    $('#st_user_hanya').val($($(a).find('td')[1]).text());
    stclose_user();
  }
  // filter supplier
  function stcari_supplier() {
    $('#filter_stok .filter_supplier').hide();
    $('#filter_stok .cari_supplier').show();
  }
  function stclose_supplier() {
    $('#filter_stok .filter_supplier').show();
    $('#filter_stok .cari_supplier').hide();
  }
  function strefresh_supplier() {
    $.ajax({
      url: site+"suplier/stcari_supplier",
      type: "post",
      data: {'q':$('#filter_stok #filter_supplier').val(), 'kolom':$('#filter_stok #kolom_supplier').val()}
    })
    .done(function (data){
      $("#filter_stok #tabel_supplier tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function stpilih_supplier(a) {
    $('#st_spnm').val($($(a).find('td')[1]).text());
    $('#st_supplierid').val($($(a).find('td')[0]).text());
    $('#st_supplier_hanya').prop('checked',true);
    $('#st_supplier_hanya').val($($(a).find('td')[1]).text());
    stclose_supplier();
  }
    // filter customer
    function stcari_customer() {
      $('#filter_stok .filter_customer').hide();
      $('#filter_stok .cari_customer').show();
    }
    function stclose_customer() {
      $('#filter_stok .filter_customer').show();
      $('#filter_stok .cari_customer').hide();
    }
    function strefresh_customer() {
      $.ajax({
        url: site+"konsumen/stcari_customer",
        type: "post",
        data: {'q':$('#filter_stok #filter_customer').val(), 'kolom':$('#filter_stok #kolom_customer').val()}
      })
      .done(function (data){
        $("#filter_stok #tabel_customer tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function stpilih_customer(a) {
      $('#st_csnm').val($($(a).find('td')[1]).text());
      $('#st_customerid').val($($(a).find('td')[0]).text());
      $('#st_customer_hanya').prop('checked',true);
      $('#st_customer_hanya').val($($(a).find('td')[1]).text());
      stclose_customer();
    }
     // filter sales
     function stcari_sales() {
      $('#filter_stok .filter_sales').hide();
      $('#filter_stok .cari_sales').show();
    }
    function stclose_sales() {
      $('#filter_stok .filter_sales').show();
      $('#filter_stok .cari_sales').hide();
    }
    function strefresh_sales() {
      $.ajax({
        url: site+"sales/stcari_filtersales",
        type: "post",
        data: {'q':$('#filter_stok #filter_sales').val(), 'kolom':$('#filter_stok #kolom_sales').val()}
      })
      .done(function (data){
        $("#filter_stok #tabel_sales tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function stpilih_sales(a) {
      $('#st_sanm').val($($(a).find('td')[1]).text());
      $('#st_salesid').val($($(a).find('td')[0]).text());
      $('#st_sales_hanya').prop('checked',true);
      $('#st_sales_hanya').val($($(a).find('td')[1]).text());
      stclose_sales();
    }

    $(document).ready(function(){
      $('#qty_mulai').hide();
      $('#qty_sampai').hide();
      $('#lblmulai').hide();
      $('#lblsampai').hide();


    })

    function inqtyMulai(){
      $('#qty_mulai').show();
      $('#qty_sampai').show();
      $('#lblmulai').show();
      $('#lblsampai').show();

      //blur
      $("#qty_mulai").on("keypress keyup blur",function (event) {
     $(this).val($(this).val().replace(/[^0-9\.]/g,''));
            if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
      });
      $("#qty_sampai").on("keypress keyup blur",function (event) {
     $(this).val($(this).val().replace(/[^0-9\.]/g,''));
            if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
      });

    }

    function remInputQTY(){
      $('#qty_mulai').hide();
      $('#qty_sampai').hide();
      $('#lblmulai').hide();
      $('#lblsampai').hide();
      $('#qty_mulai').val('');
      $('#qty_sampai').val('');
      $('#pesanMulai').text('');
    }

    
  </script>
