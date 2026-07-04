<!-- FILTER BUKU BESAR -->

<style>

  /* The container */

  .cek {

    display: block;

    position: relative;

    padding-left: 35px;

    margin-bottom: 12px;

    cursor: pointer;

    font-size: 12px;

    -webkit-user-select: none;

    -moz-user-select: none;

    -ms-user-select: none;

    user-select: none;

  }

  .cek input {

    position: absolute;

    opacity: 0;

    cursor: pointer;

  }

  .checkmark {

    position: absolute;

    top: 6px;

    left: 6px;

    height: 17px;

    width: 17px;

    background-color: #eee;

  }

  .cek:hover input ~ .checkmark {

    background-color: #ccc;

  }

  .cek input:checked ~ .checkmark {

    background-color: #2196F3;

  }

  .checkmark:after {

    content: "";

    position: absolute;

    display: none;

  }

  .cek input:checked ~ .checkmark:after {

    display: block;

    }.cek .checkmark:after {

      left: 6px;

      top: 3px;

      width: 5px;

      height: 10px;

      border: solid white;

      border-width: 0 3px 3px 0;

      -webkit-transform: rotate(45deg);

      -ms-transform: rotate(45deg);

      transform: rotate(45deg);

    }

    .bg {

      background: #c7cfe2;

    }

  </style>

  <form action="<?php echo base_url('eksport/eksport_excel_penjualan_merk') ?>" method="POST">

    <div class="modal fade" id="filter_pen2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

          <div class="modal-header">

            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

            <h4 class="modal-title" id="myModalLabel">Filter Laporan Penjualan2</h4>

          </div>

          <div class="modal-body form-horizontal">

            <div class="nav-tabs-custom col-md-12" id="tab_pen" style="width: 870px;">

              <ul class="nav nav-tabs">

                <li class="active"><a onclick="" href="#p2tab1" data-toggle="tab" aria-expanded="false"> Option</a></li>

                <li><a href="#p2tab2" data-toggle="tab" aria-expanded="false"> Produk - Merk - Jenis</a></li>

                <li><a href="#p2tab3" data-toggle="tab" aria-expanded="false"> Kategori</a></li>

                <li><a href="#p2tab4" data-toggle="tab" aria-expanded="false"> Jenis</a></li>

                <li><a href="#p2tab5" data-toggle="tab" aria-expanded="false"> Status Produk</a></li>

                <li><a href="#p2tab6" data-toggle="tab" aria-expanded="false"> Supplier</a></li>

                <li><a href="#p2tab7" data-toggle="tab" aria-expanded="false"> Sales</a></li>

                <li><a href="#p2tab8" data-toggle="tab" aria-expanded="false"> Customer</a></li>

                <li><a href="#p2tab9" data-toggle="tab" aria-expanded="false"> Hpp</a></li>

                <li><a href="#p2tab10" data-toggle="tab" aria-expanded="false"> Jual Promo</a></li>

                <li><a href="#p2tab11" data-toggle="tab" aria-expanded="false"> Margin</a></li>

                <li><a href="#p2tab12" data-toggle="tab" aria-expanded="false"> Tanggal</a></li>

                <li><a href="#p2tab13" data-toggle="tab" aria-expanded="false"> Omset Sales</a></li>

                <li><a href="#p2tab14" data-toggle="tab" aria-expanded="false"> Retur Jual</a></li>

                <li><a href="#p2tab15" data-toggle="tab" aria-expanded="false"> SO</a></li>



              </ul>

              <div class="tab-content bg form-horizontal">

                <div class="tab-pane active" id="p2tab1">

                 <div class="panel panel-default">

                  <div class="panel-body">

                    <div class="form-group">

                      <div class="col-md-4">

                        <label><input type="checkbox" name="p2_margin_cek" value="ok"> Tampilkan Margin</label>

                      </div>

                      <div class="col-md-4">

                        <label><input type="checkbox" name="p2_total_cek" value="ok"> Hanya Total</label>

                      </div>

                      <div class="col-md-4">

                        <select class="form-control" name="order" id="order">

                          <option value="SOTgl">Urutkan by : Tanggal</option>

                          <option value="PdANo">Urutkan by : Kode Produk</option>

                          <option value="PdNm">Urutkan by : Nama Produk</option>

                        </select>

                      </div>

                    </div>

                    <div class="form-group">

                     <label><input type="checkbox" name="p2_hpp_cek" value="ok"> Tampilkan HPP</label> 

                     <label><input checked type="checkbox" name="p2_hrg_cek" value="ok"> Tampilkan Harga Jual</label> 

                   </div>

                   <div class="form-group">

                    <label class="control-label col-sm-3 text-left">Tanggal Keseluruhan</label>

                    <div class="col-sm-9">

                      <div class="input-group">

                        <input onchange="set_tgl1(this.value)" type="text" name="p2_tglall" id="p2_tglall" class="bg-yellow form-control date" value="<?php echo date('d/m/Y') ?>">

                        <div class="input-group-btn">

                          <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                        </div>

                        <div class="input-group-addon"> s.d. </div>

                        <input onchange="set_tgl2(this.value)" type="text" name="p2_tglall2" id="p2_tglall2" class="bg-yellow form-control date" value="<?php echo date('d/m/Y') ?>">

                        <div class="input-group-btn">

                          <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                        </div>

                      </div>

                    </div>

                  </div>

                  <div class="form-group">

                    <label class="control-label col-sm-3 text-left cek"><input checked type="checkbox" name="refpos" id="refpos" value="POS"> POS Tanggal

                      <span class="checkmark"></span>

                    </label>

                    <div class="input-group">

                     <input type="text" name="p2_tgl_pos" id="p2_tgl_pos" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">

                     <div class="input-group-btn">

                      <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>

                    </div>

                    <div class="input-group-addon"> s.d. </div>

                    <input type="text" name="p2_tgl_pos2" id="p2_tgl_pos2" class="form-control input-sm date input-sm" value="<?php echo date('d/m/Y') ?>">

                    <div class="input-group-btn">

                      <button class="btn btn-sm btn-default btn-sm"><i class="fa fa-calendar"></i></button>

                    </div>

                  </div>

                </div>

              </div>

            </div>



            <div class="panel panel-default">

              <div class="modal-header">

                <label><input checked type="checkbox" name="soref" id="soref" value="SO" onclick="setref_so()"> Data SO</label>

              </div>

              <div class="panel-body formso">

                <div class="panel panel-default" id="dataso">

                  <div class="panel-body">

                    <div class="form-group">

                      <label class="control-label col-sm-3 text-left"> Tanggal <input type="checkbox" checked id="ref_tgl_so" name="ref_tgl_so" value="YA"> SO</label>

                      <div class="col-md-9">

                        <div class="input-group">

                          <input type="text" name="p2_tgl1" id="p2_tgl1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                          <div class="input-group-btn">

                            <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                          </div>

                          <div class="input-group-addon"> s.d. </div>

                          <input type="text" name="p2_tgl2" id="p2_tgl2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                          <div class="input-group-btn">

                            <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                          </div>

                        </div>

                      </div>

                    </div>

                    <div class="form-group">

                      <label class="control-label col-sm-3 text-left"> Tanggal <input disabled type="checkbox" id="p2_ref_lunas" name="p2_ref_lunas" value="ok"> Pelunasan</label>

                      <div class="col-md-9">

                        <div class="col-md-3">

                          <select id="stts_lns" name="stts_lns" class="form-control input-sm" onchange="set_lns()">

                            <option value="all">Semua</option>

                            <option value="Ya">Ya</option>

                            <option value="Tidak">Tidak</option>

                          </select>

                        </div>

                        <div class="input-group">

                         <input type="text" disabled name="p2_tgl_lunas" id="p2_tgl_lunas" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                         <div class="input-group-btn">

                          <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                        </div>

                        <div class="input-group-addon"> s.d. </div>

                        <input type="text" disabled name="p2_tgl_lunas2" id="p2_tgl_lunas2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                        <div class="input-group-btn">

                          <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                        </div>

                      </div>

                    </div>

                  </div>

                  <div class="form-group">

                    <label class="control-label col-sm-3 text-left"> Tanggal <input disabled type="checkbox" name="p2_ref_final" id="p2_ref_final"> Finalize</label>

                    <div class="col-md-9">

                      <div class="col-md-3">

                        <select id="stts_fnl" name="stts_fnl" class="form-control input-sm" onchange="set_fnl()">

                          <option value="all">Semua</option>

                          <option value="Ya">Ya</option>

                          <option value="Tidak">Tidak</option>

                        </select>

                      </div>

                      <div class="col-md-9">

                        <div class="input-group">

                          <!-- <label class="control-label text-left"><input type="checkbox" id="p2_ref_final"> Tanggal</label> -->

                          <input type="text" disabled name="p2_tgl_fin" id="p2_tgl_fin" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                          <div class="input-group-btn">

                            <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                          </div>

                          <div class="input-group-addon"> s.d. </div>

                          <input type="text" disabled name="p2_tgl_fin2" id="p2_tgl_fin2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                          <div class="input-group-btn">

                            <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>

              </div>

              <label><input onclick="javascript:$('#dataso').addClass('bg');$('#datado').removeClass('bg');$('#datado input[type=text]').attr('disabled',true);$('#stts_bk').attr('disabled',true);$('#stts_bl').attr('disabled',true);" checked type="radio" name="ref" value="SO"> Berdasarkan Data SO</label> <br>

              <label><input onclick="javascript:$('#datado').addClass('bg');$('#dataso').removeClass('bg');$('#datado input[type=text]').attr('disabled',false);$('#stts_bk').attr('disabled',false);$('#stts_bl').attr('disabled',false);" type="radio" name="ref" value="DO"> Berdasarkan Data Pengiriman</label>



              <div class="panel panel-default" id="datado">

                <div class="panel-body">

                  <div class="form-group">

                    <label class="control-label col-sm-3 text-left"><input type="checkbox" checked name="p2_tgl_do" id="p2_tgl_do" value="ok"> Tanggal DO:</label>

                    <div class="col-md-9">

                      <div class="input-group">

                        <input type="text" name="p2_dotgl1" id="p2_dotgl1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                        <div class="input-group-btn">

                          <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                        </div>

                        <div class="input-group-addon"> s.d. </div>

                        <input type="text" name="p2_dotgl2" id="p2_dotgl2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                        <div class="input-group-btn">

                          <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                        </div>

                      </div>

                    </div>

                  </div>

                  <div class="form-group">

                    <label class="control-label col-sm-3 text-left">Tanggal BK <input type="checkbox" checked name="p2_cektgl_bk" id="p2_cektgl_bk"> Stts BK ?</label>

                    <div class="col-md-9">

                      <div class="col-md-3">

                        <select id="stts_bk" name="stts_bk" class="form-control input-sm" onchange="set_bk()">

                          <option value="ALL">Semua</option>

                          <option selected value="Ya">Ya</option>

                          <option value="Tidak">Tidak</option>

                        </select>

                      </div>

                      <div class="col-md-9">

                        <div class="input-group">

                          <input type="text" disabled name="tgl_bk1" id="tgl_bk1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                          <div class="input-group-btn">

                            <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                          </div>

                          <div class="input-group-addon"> s.d. </div>

                          <input type="text" disabled name="tgl_bk2" id="tgl_bk2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                          <div class="input-group-btn">

                            <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                  <div class="form-group">

                    <label class="control-label col-sm-3 text-left"><input type="checkbox" checked id="p2_ref_po" name="p2_ref_po" value="ok"> PO referensi SO</label>

                    <div class="col-md-9">

                      <div class="input-group">

                        <input type="text" name="p2_tgl_ps" id="p2_tgl_ps" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                        <div class="input-group-btn">

                          <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                        </div>

                        <div class="input-group-addon"> s.d. </div>

                        <input type="text" name="p2_tgl_ps2" id="p2_tgl_ps2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                        <div class="input-group-btn">

                          <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                        </div>

                      </div>

                    </div>

                  </div>

                  <div class="form-group">

                    <label class="control-label col-sm-3 text-left"> Status BL</label>

                    <div class="col-md-9">

                      <div class="col-md-3">

                        <select id="stts_bl" name="stts_bl" class="form-control input-sm" onchange="set_bl()">

                          <option value="all">Semua</option>

                          <option selected value="Ya">Ya</option>

                          <option value="Tidak">Tidak</option>

                        </select>

                      </div>

                      <div class="col-md-9">

                        <div class="input-group">

                          <input type="text" disabled name="tglbl1" id="tglbl1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                          <div class="input-group-btn">

                            <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                          </div>

                          <div class="input-group-addon"> s.d. </div>

                          <input type="text" disabled name="tglbl2" id="tglbl2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                          <div class="input-group-btn">

                            <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>

              </div>

              <!-- end panel pengiriman -->

            </div>

          </div>

          <!-- data retur so -->

          <div class="form-group">

            <label class="control-label col-sm-3 text-left"> Status BM</label>

            <div class="col-md-9">

              <div class="col-md-3">

                <select id="stts_bm" name="stts_bm" class="form-control input-sm" onchange="set_bm()">

                  <option value="all">Semua</option>

                  <option selected value="Ya">Ya</option>

                  <option value="Tidak">Tidak</option>

                </select>

              </div>

              <div class="col-md-9">

                <div class="input-group">

                  <input type="text" disabled name="tglbm1" id="tglbm1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                  <div class="input-group-btn">

                    <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                  </div>

                  <div class="input-group-addon"> s.d. </div>

                  <input type="text" disabled name="tglbm2" id="tglbm2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                  <div class="input-group-btn">

                    <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                  </div>

                </div>

              </div>

            </div>

          </div>



          <div class="form-group">

            <label class="control-label col-sm-3 text-left"><input checked type="checkbox" id="cek_ret_so" name="cek_ret_so" value="RETUR SO"> Retur SO</label>

            <div class="col-md-9">

              <div class="input-group">

                <input type="text" name="p2_retsotgl1" id="p2_retsotgl1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                <div class="input-group-btn">

                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                </div>

                <div class="input-group-addon"> s.d. </div>

                <input type="text" name="p2_retsotgl2" id="p2_retsotgl2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                <div class="input-group-btn">

                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                </div>

              </div>

            </div>

          </div>

          <div class="form-group">

            <label class="control-label col-sm-3 text-left"><input checked type="checkbox" name="p2_retpos" id="p2_retpos" value="Retur POS"> Retur POS</label>

            <div class="col-md-9">

              <div class="input-group">

                <input type="text" name="p2_retpostgl1" id="p2_retpostgl1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                <div class="input-group-btn">

                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                </div>

                <div class="input-group-addon"> s.d. </div>

                <input type="text" name="p2_retpostgl2" id="p2_retpostgl2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                <div class="input-group-btn">

                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                </div>

              </div>

            </div>

          </div>

          <div class="form-group">

            <label class="control-label col-sm-3 text-left"><input checked type="checkbox" name="p2_rjtr" id="p2_rjtr" value="Retur Tanpa Ref"> Retur Tanpa Ref</label>

            <div class="col-md-9">

              <div class="input-group">

                <input type="text" name="p2_tglrettr" id="p2_tglrettr" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                <div class="input-group-btn">

                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                </div>

                <div class="input-group-addon"> s.d. </div>

                <input type="text" name="p2_tglrettr2" id="p2_tglrettr2" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

                <div class="input-group-btn">

                  <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

                </div>

              </div>

            </div>

          </div>



        </div><!-- tab 1 -->

        <div class="tab-pane" id="p2tab2">

          <div class="panel panel-default" style="margin-bottom: 10px;">

            <div class="panel-heading">

              <h3 class="panel-title">Produk Deskripsi</h3>

            </div>

            <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">

              <div class="radio"><label><input type="radio" name="p2_pdkd" checked value="all">ALL</label></div>

              <div class="radio">

                <label style="width: 100%">

                  <input type="radio" id="p2_pdkd" name="p2_pdkd">Hanya Produk

                  <input type="text" name="p2_pdnm" id="p2_pdnm" class="form-control input-sm input-sm" placeholder="Ketik minimal 2 huruf">

                </label>

              </div>

              <div class="radio"><label><input type="radio" name="p2_mrano" checked value="all">ALL</label></div>

              <div class="radio">

                <label style="width: 100%">

                  <input type="radio" name="p2_mrano" id="p2_mrano">Hanya Merk

                  <input type="text" name="p2_mrnm" id="p2_mrnm" class="form-control input-sm input-sm" placeholder="Ketik minimal 2 huruf">

                </label>

              </div>

              <div class="radio"><label><input type="radio" name="p2_tgano" checked value="all">ALL</label></div>

              <div class="radio">

                <label style="width: 50%">

                  <input type="radio" name="p2_tgano" id="p2_tgano">Hanya Tag

                  <input type="text" name="p2_tgnm" id="p2_tgnm" class="form-control input-sm input-sm" placeholder="Ketik minimal 2 huruf">

                  <input type="checkbox" name="p21_tgano" id="p21_tgano">tanpa tag

                  <input type="hidden" name="p21_tgano" id="p22_tgano">

                  <input type="text" name="p21_tgnm" id="p21_tgnm" class="form-control input-sm input-sm" placeholder="ketik minimal 2 huruf">


                </label>

              </div>

              <b>Jenis SO </b>

              <div class="radio">

                <label style="width: 100%">

                  <label><input type="checkbox" name="p2_jnsok" checked value="K">K-Konsumen</label>

                  <label><input type="checkbox" name="p2_jnsod" checked value="D">D-Distribusi</label>

                  <label><input type="checkbox" name="p2_jnsoc" checked value="C">C-Toko</label>

                </label>

              </div>

              <!-- panel body -->

            </div>

          </div>

        </div>

        <div class="tab-pane" id="p2tab3">

          <label>Kategori</label>

          <div class="radio">

            <label><input type="radio" name="p2_kat_cek" checked value="all">ALL</label>

            <label style="width: 100%; margin-top: 5px;">

              <input type="radio" name="p2_kat_cek" id="p2_ktkd" value="ok">Hanya Kategori

              <input type="text" name="p2_ktnm" id="p2_ktnm" class="form-control input-sm input-sm" placeholder="Ketik minimal 2 huruf">

            </label>

            <label style="width: 100%; margin-top: 5px;">

              <input type="radio" name="p2_kat_cek" id="p2_divkd" value="div">Hanya Division

              <input type="text" name="p2_divnm" id="p2_divnm" class="form-control input-sm input-sm" placeholder="Ketik minimal 2 huruf">

            </label>

            <label style="width: 100%; margin-top: 5px;">

              <input type="radio" name="p2_kat_cek" id="p2_depkd" value="dep">Hanya Department

              <input type="text" name="p2_depnm" id="p2_depnm" class="form-control input-sm input-sm" placeholder="Ketik minimal 2 huruf">

            </label>

          </div>

          <input type="hidden" id="p2_kat_tipe" />

        </div>

        <div class="tab-pane" id="p2tab4">

          <label>Jenis</label>

          <div class="radio">

            <label><input type="radio" name="p2_jns_cek" checked value="all">ALL</label>

            <label style="width: 100%">

              <input type="radio" name="p2_jns_cek" id="p2_jnsano" value="ok">Hanya Jenis

              <input type="text" name="p2_jnsnm" id="p2_jnsnm" class="form-control input-sm input-sm" placeholder="Ketik minimal 2 huruf">

            </label>

          </div>

        </div>

        <div class="tab-pane" id="p2tab5">

          <label>Status .</label>

          <div class="radio">

            <label><input type="radio" name="p2_stkn_pd" checked value="all">ALL</label>

            <label style="width: 100%">

             <label> <input type="radio" name="p2_stkn_pd" value="Y">Hanya Produk .  </label><br>

             <label> <input type="radio" name="p2_stkn_pd" value="N">Hanya Produk   </label>

           </label>

         </div>

         <label>Status Pajangan</label>

         <div class="radio">

          <label><input type="radio" name="p2_stpj_pd" checked value="all">ALL</label>

          <label style="width: 100%">

           <label><input type="radio" name="p2_stpj_pd" value="Y">Hanya Produk Pajangan </label><br>

           <label><input type="radio" name="p2_stpj_pd" value="N">Produk Bukan Pajangan </label>

         </label>

       </div>

     </div>

     <div class="tab-pane" id="p2tab6">

      <label>Supplier</label>

      <div class="radio">

        <label><input type="radio" name="p2_spano" checked value="all">ALL</label>

        <label style="width: 100%">

          <input type="radio" name="p2_spano" id="p2_spano">Hanya Supplier

          <input type="text" name="p2_spnm" id="p2_spnm" class="form-control input-sm input-sm" placeholder="Ketik minimal 2 huruf">

        </label>

      </div>

    </div>

    <div class="tab-pane" id="p2tab7">

      <label>Sales</label>

      <div class="sales">

        <label><input type="radio" name="p2_sano" checked value="all">ALL</label>

        <label style="width: 100%">

          <input type="radio" name="p2_sano" id="p2_sano" value="p2_mr">Hanya Sales

          <input type="text" name="p2_sanm" id="p2_sanm" class="form-control input-sm input-sm" placeholder="Ketik minimal 2 huruf">

        </label>

      </div>

    </div>

    <div class="tab-pane" id="p2tab8">

      <label>Customer</label>

      <div class="cus">

        <label><input type="radio" name="p2_csano" checked value="all">ALL</label>

        <label style="width: 100%">

          <input type="radio" name="p2_csano" id="p2_csano">Hanya Customer

          <input type="text" name="p2_csnm" id="p2_csnm" class="form-control input-sm input-sm" placeholder="Ketik nama">

        </label>

      </div>

    </div>

    <div class="tab-pane" id="p2tab9">

     <label>Penggunaan Hpp</label>

     <div class="hpp">

      <label><input type="radio" checked name="p2_refhpp" value="HPP Saat Penjualan"> HPP saat penjualan</label><br>

      <label><input type="radio" name="p2_refhpp" value="HPP Saat Ini"> HPP Menu Produk Saat Ini</label><br>

      <div class="col-md-6">

        <label><input type="radio" name="p2_refhpp" value="HPP Pembukuan"> Hpp Pembukuan, Periode </label>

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

    <label>Nilai HPP</label>

    <div class="hpp">

      <label><input type="radio" name="p2_nhpp_cek" checked value="ALL"> All</label><br>

      <label><input type="radio" name="p2_nhpp_cek" value="<0"> HPP < 0</label><br>

      <label><input type="radio" name="p2_nhpp_cek" value="=0"> HPP = 0</label><br>

      <label><input type="radio" name="p2_nhpp_cek" value=">0"> Hpp > 0 </label>

    </div>

  </div>

  <div class="tab-pane" id="p2tab10">

    <label>Jual Promo</label><br>

    <label><input type="radio" name="promo" value="all" checked> ALL</label> <br>

    <label><input type="radio" name="promo" value="yes"> Hanya Produk yang Terjual Dengan Harga Promo</label><br>

    <label><input type="radio" name="promo" value="no"> Terjual Dengan Harga Normal(Bukan Promo)</label>



  </div>

  <div class="tab-pane" id="p2tab11">

    <label>Margin</label> <br>

    <label><input type="radio" name="p2_margin" value="all" checked> ALL</label><br>

    <label><input type="radio" name="p2_margin" value="<0"> < 0 </label><br>

    <label><input type="radio" name="p2_margin" value="<=0"> <= 0</label><br>

    <label><input type="radio" name="p2_margin" value="=0"> = 0</label> <br>

    <label><input type="radio" name="p2_margin" value=">=0"> >= 0</label><br>

    <label><input type="radio" name="p2_margin" value=">0"> > 0</label>

  </div>

  <div class="tab-pane" id="p2tab12">

    <label>Tanggal</label>

    <div class="input-group">

      <input type="text" name="p2_rettgl1" id="p2_rettgl1" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

      <div class="input-group-btn">

        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

      </div>

      <div class="input-group-addon"> s.d. </div>

      <input type="text" name="p2_tgl" id="p2_tgl" class="form-control input-sm date" value="<?php echo date('d/m/Y') ?>">

      <div class="input-group-btn">

        <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

      </div>

    </div>

  </div>

  <div class="tab-pane" id="p2tab13">

    <label>Omset Sales</label>

    <div class="form-group">

      <button class="btn btn-sm btn-default"><i class="fa fa-calendar"></i></button>

    </div>

    <div class="form-group">

      <select class="form-control input-sm" id="omset">

        <option value="all">Semua</option>

        <option value="yes">Ya</option>

        <option value="no">Tidak</option>

      </select>

    </div>



  </div>

  <div class="tab-pane" id="p2tab14">

    <label>Retur Penjualan</label>

    <div class="radio">

      <label style="width: 100%">

        <label><input type="checkbox" name="p2_jnrj" checked value="K">K-Konsumen</label>

        <label><input type="checkbox" name="p2_jnrj" value="D">D-Distribusi</label>

        <label><input type="checkbox" name="p2_jnrj" value="C">C-Toko</label>

      </label>

    </div>

    <label><input type="checkbox" name="p2_jnrjtr" value="N"> Retur Penjualan Tanpa referensi</label>

  </div>

  <div class="tab-pane" id="p2tab15">

    <label><u>Filter Berdasarkan Nomor SO</u><br>

      <small>Jika filter ini aktif, maka filter lain tidak berlaku</small>

    </label>

    <div class="form-group">

      <label class="checkbox-inline">

        <input type="checkbox" value="Y" onclick="aktif_filterso($(this))" name="cknoso" id="cknoso">Nomor SO

      </label>

    </div>

    <div class="form-group">

      <input type="text" name="noso" id="noso" class="form-control" placeholder="Ketikan nomor SO" disabled>

    </div>

  </div>



  <!-- end tabs 8 -->

</div>

</div><!-- tab -->



</div><!-- modal body-->

<div class="modal-footer">

  <button type="submit" title="Cetak" class="btn btn-primary btn-block btn-sm"><i class="fa fa-file-excel-o"></i> Eksport Excel</button>

  <button onclick="penjualan2()" type="button" class="btn btn-block btn-sm btn-danger" data-dismiss="modal"> Tampilkan</button>

</div>

</div>

</div>

</div>

</form>



<script type="text/javascript">;



function aktif_filterso(a) {

  if ($(a).is(':checked')) {

    $('#noso').removeAttr('disabled');

  } else {

    $('#noso').attr('disabled',true);

    $('#noso').val('');

  }

}



function referensi(r){

  if (r=="DO") {

    $('#dataso').hide();

    $('#datado').show();

  }else{

    $('#dataso').show();

    $('#datado').hide();

  }

}



$('#p2_csnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_customer',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_csano').val(''+data.id);

    $('#p2_csnm').val(''+data.nama);

  }

});



$('#p2_pdnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_produk',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_pdkd').val(''+data.id);

    $('#p2_pdnm').val(''+data.nama);

  }

});



$('#p2_ktnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_kategori',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_ktkd').val(''+data.id);

    $('#p2_ktnm').val(''+data.nama);

    $('#p2_ktkd').prop("checked", true);

  }

});



$('#p2_divnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_division',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_divkd').val('div'+data.id);

    $('#p2_divnm').val(''+data.nama);

    $('#p2_divkd').prop("checked", true);

  }

});



$('#p2_depnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_division/1',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_depkd').val('dep'+data.id);

    $('#p2_depnm').val(''+data.nama);

    $('#p2_depkd').prop("checked", true);

  }

});



$('#p2_jnsnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_jenis',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_jnsano').val(''+data.id);

    $('#p2_jnsnm').val(''+data.nama);

  }

});



$('#p2_mrnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_merk',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_mrano').val(''+data.id);

    $('#p2_mrnm').val(''+data.nama);

  }

});



$('#p2_sanm').autocomplete({

  serviceUrl: site+'autocomplete/cari_sales',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_sano').val(''+data.id);

    $('#p2_sanm').val(''+data.nama);

  }

});



$('#p2_spnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_supplier',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_spano').val(''+data.id);

    $('#p2_spnm').val(''+data.nama);

  }

});

$('#p2_tgnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_tag',

  autoSelectFirst:true,

  onSelect: function (data){

    $('#p2_tgano').val(''+data.id);

    $('#p2_tgnm').val(''+data.nama);

  }

});

$('#p21_tgnm').autocomplete({

  serviceUrl: site+'autocomplete/cari_tag',

  autoSelectFirst:true,

  onSelect: function (data){

   $('#p21_tgano').val(''+data.id);

   $('#p21_tgnm').val(''+data.nama);

  }

});   

function set_bk(){

  if ($('#stts_bk').val()=="Ya") {

    $('#tgl_bk1').removeAttr('disabled');

    $('#tgl_bk2').removeAttr('disabled');

  }else{

    $('#tgl_bk1').attr('disabled', true);

    $('#tgl_bk2').attr('disabled', true);

  }

}

function set_lns(){

  if ($('#stts_lns').val()=="Ya") {

    $('#p2_ref_lunas').attr('disabled',false);

    $('#p2_tgl_lunas').removeAttr('disabled');

    $('#p2_tgl_lunas2').removeAttr('disabled');

  }else{

    $('#p2_ref_lunas').attr('disabled',true);

    $('#p2_ref_lunas').attr('checked',false);

    $('#p2_tgl_lunas').attr('disabled',true);

    $('#p2_tgl_lunas2').attr('disabled',true);

  }

}

function set_fnl(){

  if ($('#stts_fnl').val()=="Ya") {

    $('#p2_ref_final').removeAttr('disabled');

    $('#p2_tgl_fin').removeAttr('disabled');

    $('#p2_tgl_fin2').removeAttr('disabled');

  }else{

    $('#p2_ref_final').attr('disabled',true);

    $('#p2_ref_final').attr('checked',false);

    $('#p2_tgl_fin').attr('disabled',true);

    $('#p2_tgl_fin2').attr('disabled',true);

  }

}



function set_bl(){

  if ($('#stts_bl').val()=="Ya") {

    $('#tglbl1').removeAttr('disabled');

    $('#tglbl2').removeAttr('disabled');

  }else{

    $('#tglbl1').attr('disabled',true);

    $('#tglbl2').attr('disabled',true);

  }

}

function set_bm(){

  if ($('#stts_bm').val()=="Ya") {

    $('#tglbm1').attr('disabled',false);

    $('#tglbm2').attr('disabled',false);

  }else{

    $('#tglbm1').attr('disabled',true);

    $('#tglbm2').attr('disabled',true);

  }

}

function setref_so(){

  if ($('#soref').is(":checked")) {

    $('.formso input[type=text]').removeAttr('disabled');

    $('#stts_bk').removeAttr('disabled');

    $('#stts_bl').removeAttr('disabled');

    $('#stts_lns').removeAttr('disabled');

    $('#stts_fnl').removeAttr('disabled');

    $('#p2_ref_po').removeAttr('disabled');

    $('input[name="p2_tgl_do"]').removeAttr('disabled');

  }else{

    $('.formso input[type=text]').attr('disabled',true);

    $('#stts_bk').attr('disabled',true);

    $('#stts_bl').attr('disabled',true);

    $('#stts_lns').attr('disabled',true);

    $('#stts_fnl').attr('disabled',true);

    $('#p2_ref_po').attr('disabled',true);

    $('input[name="p2_tgl_do"]').attr('disabled',true);

  }



  

}

</script>