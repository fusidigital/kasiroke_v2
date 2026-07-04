<?php
$potongan = isset($potongan) ? $potongan : 0;
$total_neto = isset($total_neto) ? $total_neto : 0;
?>
<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button ?>">
  <div class="box box-danger">
    <div class="box-header with-border " style="background: #f9f9f9;box-shadow: 0px 3px 9px -5px #000;">
      <div class="row" style="margin: 0">
        <div class="col-md-6">
          <input maxlength="11" autofocus placeholder="Scan/Input No. Pemesanan" type="text" name="refsq" id="refsq" class="bg-black form-control input-lg">
        </div>
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-addon bg-blue text-bold" style="border: 0">Total Rp.</span>
            <input value="<?php echo $SOValue==0?'0':$SOValue; ?>" type="text" readonly name="SOValue" id="SOValue" class="form-control input-lg currency text-right bg-blue text-bold" style="border: 0">
          </div>
        </div>
      </div>
      <input type="hidden" name="SOANo" id="SOANo" value="<?php echo $SOANo ?>" />
      <div class="row" style="margin: 0; margin-top: 15px;">
        <div class="form-horizontal">
          <div class="form-group">
            <label class="col-sm-1 control-label text-left">NO Transaksi</label>
            <div class="col-sm-2">
              <input type="text" class="form-control input-sm" name="inv" id="inv" value="<?php echo $inv ?>" />
            </div>
            <label class="col-sm-1 control-label text-left">Tanggal</label>
            <div class="col-sm-2">
              <div class="input-group">
                <input type="text" class="form-control input-sm <?php echo $button=="simpan"?"date":"date" ?>" name="SOTgl" id="SOTgl" value="<?php echo tgl($SOTgl) ?>" />
                <div class="input-group-btn" style="width: 35%; padding-left: 2px;">
                  <input readonly type="text" class="form-control input-sm" name="SOJam" id="SOJam" value="<?php echo date("H:i") ?>" />
                </div>
              </div>
            </div>

            <div class="col-sm-2" style="display: none;">
              <div class="input-group">
                <input type="text" class="form-control input-sm" readonly name="SOTglFnlz" id="SOTglFnlz" value="<?php echo tgl($SOTglFnlz) ?>" />
                <div class="input-group-btn">
                  <button disabled type="button" onclick="ubah_finalize()" class="btn btn-danger btn-sm" title="Finalize"><i class="fa fa-pencil"></i></button>
                </div>
              </div>
            </div>

            <div class="col-sm-2" style="display: none;">
              <div class="input-group">
                <select class="form-control input-sm" name="SOTipe" id="SOTipe">
                  <option value="K" <?php echo $SOTipe=="K"?"selected":"" ?>>Konsumen</option>
                  <option value="D" <?php echo $SOTipe=="D"?"selected":"" ?>>Distribusi</option>
                  <option value="C" <?php echo $SOTipe=="C"?"selected":"" ?>>Toko</option>
                </select>
                <div class="input-group-btn" style="width: 32%; padding-left: 2px;">
                  <select class="form-control input-sm" name="HK">
                    <option value="N" <?php echo $SOHK=="N"?"selected":"" ?> ></option>
                    <option value="Y" <?php echo $SOHK=="Y"?"selected":"" ?> >HK</option>
                  </select>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
    <div class="box-body">
      <!-- Tabs -->
      <div class="nav-tabs-custom" id="so_tab">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li><a href="#tabproduk" data-toggle="tab" aria-expanded="false">Produk</a></li>
          <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Total</a></li>
          <li><a href="#tab4" data-toggle="tab" aria-expanded="false">Pembayaran</a></li>
          <li><a href="#tag_promo" data-toggle="tab" aria-expanded="false">Tag</a></li>
          <?php if ($button!="simpan"): ?>
            <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
          <?php endif ?>
        </ul>
        <div class="tab-content" style="border: 1px solid #ddd;">
          <!-- Tab 1 -->
          <div class="tab-pane active" id="tab1">
            <div class="row" style="margin: 0;">
              <div class="col-sm-6">
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-4 text-left">Request Faktur Pajak</label>
                    <div class="col-sm-8">
                      <label class="radio-inline">
                        <input type="radio" id="sofpY" name="SOFP" value="Y" <?php echo $SOFP=="Y"?"checked":""; ?>>Ya
                      </label>
                      <label class="radio-inline">
                        <input type="radio" id="sofpN" name="SOFP" value="N" <?php echo $SOFP=="Y"?"":"checked"; ?>>Tidak
                      </label>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Keterangan <?php echo form_error('SOKet') ?></label>
                    <div class="col-sm-8">
                      <textarea required class="form-control input-sm" name="SOKet" id="SOKet" rows="3"><?php echo $SOKet; ?></textarea>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="col-sm-12"><hr style="margin: 5px 0;"></div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Kartu Member</label>
                    <div class="col-sm-8">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:150px">
                          <input placeholder="No Kartu" type="text" name="CsMbNo" id="CsMbNo" class="form-control input-sm" value="<?php echo $CsMbNo ?>">
                        </div>
                        <input type="text" name="CsMbNm" readonly id="CsMbNm" class="form-control input-sm" value="<?php echo $CsMbNm ?>">
                        <div class="input-group-btn">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Customer</label>
                    <div class="col-sm-8">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:150px">
                          <input required readonly type="text" placeholder="Ketik Nama" name="csno" id="csno" class="form-control input-sm" value="<?php echo $CsANo==""?"0000437":$CsANo ?>">
                        </div>
                        <input required type="text" name="csnm" id="csnm" class="form-control input-sm" value="<?php echo $SOCsNm!=""?$SOCsNm:"UMUM" ?>" autocomplete="off">
                        <input type="hidden" name="limit" id="limit" class="form-control input-sm" value="<?php echo $CsLimit ?>">
                        <input type="hidden" name="stts_limit" id="stts_limit" class="form-control input-sm" value="N">
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen?q=") ?>'+$('#csno').val(),'_blank');" class="btn btn-sm btn-default" title="Link Customer"><i class="fa fa-link"></i></button>                        
                        </div>
                      </div>
                    </div>
                    <p id="pesancus"></p>
                  </div>

                  <div class="form-group">
                    <label class="col-sm-4 control-label text-left">Alamat</label>
                    <div class="col-sm-8">
                      <textarea class="form-control input-sm" name="so_alamat" id="so_alamat" rows="3"><?php echo $SOAlmt ?></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Tab Produk -->
          <div class="tab-pane" id="tabproduk">
           <!-- hidden produk so-->
           <div class="panel-action" style="width: 50px;
           display: block;
           height: 120px;
           background: #eee;
           padding: 2px;
           float: left;">
           <button type="button" onclick="reset_pd()" class="btn btn-default btn-block btn-sm" title="Tambah Detail"><i class="fa fa-file fa-2x"></i></button>
           <button type="button" onclick="tambah_produk()" class="btn btn-success btn-block btn-sm" title="OK"><i class="fa fa-check fa-2x"></i></button>
         </div>
         <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
           <div class="col-sm-12 bg-gray" style="padding: 10px;margin-bottom: 5px; display: none;">
            <span class="text-danger" id="msg_pd"></span>
          </div>  
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><strong>Produk : </strong></span>
              <input style="width: 15%" type="search" class="form-control input-sm required" id="produk" placeholder="Ketik barcode/nama min 2 digit"/>
              <input type="hidden" name="produk" id="produk_hide" />
              <input style="width: 45%" type="search" readonly class="form-control input-sm required" name="namaproduk" id="namaproduk" />
              <input type="hidden" id="namaproduk_hide" />
              <input style="width: 20%" type="search" readonly class="form-control input-sm" name="merk" id="merk" />
              <input style="width: 20%" type="search" readonly class="form-control input-sm" name="satuan" id="satuan" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk_hide').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><strong>QTY : </strong></span>
              <input placeholder="Qty" onchange="hitung()" onkeyup="hitung()" type="text" class="form-control input-sm required enter" name="qty" id="qty"/>
              <span class="input-group-addon"><strong>Seri : </strong></span>
              <input type="text" class="form-control input-sm" name="seri" id="seri" style="width: 130px">
              <span class="input-group-addon"><strong>Harga Rp : </strong></span>
              <input type="text" name="hjk" onchange="hitung()" onkeyup="hitung()" id="hjk" style="width: 130px" class="form-control input-sm currency text-right required" value="0">
              <input type="hidden" name="hjkmin" id="hjkmin" value="0">
              <input type="hidden" name="hjknet" id="hjknet" value="0">
              <input type="hidden" name="hpp" id="hpp" value="0">
              <input type="hidden" name="pdfml" id="pdfml" value="N">
              <input type="hidden" name="qtykirim" id="qtykirim" value="0">
              <input type="hidden" name="qtyrj" id="qtyrj" value="0">
              <input type="hidden" name="inseq" id="inseq" value="0">
              <span class="input-group-addon"><strong>Disc. : </strong></span>
              <input type="number" max="100" name="dis1" onchange="hitung()" onkeyup="hitung()" id="dis1" class="form-control input-sm" value="0">
              <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
              <input type="number" max="100" name="dis2" onchange="hitung()" onkeyup="hitung()" id="dis2" class="form-control input-sm" value="0">
              <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
              <input type="number" max="100" name="dis3" onchange="hitung()" onkeyup="hitung()" id="dis3" class="form-control input-sm" value="0">
              <span class="input-group-addon" style="background: #eeeeee;border: none;">% + Rp</span>
              <input type="text" name="disrp" onchange="hitung()" onkeyup="hitung()" id="disrp" class="form-control input-sm currency" value="0">
            </div>
          </div>
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><strong>Sales : </strong></span>
              <input style="width: 30%" type="search" class="form-control input-sm required" name="SaANo" id="SaANo" readonly/>
              <input style="width: 70%" type="search" class="form-control input-sm required" name="SaNm" id="SaNm" />
              <div class="input-group-btn">
              </div>
              <span class="input-group-addon"><strong>Pricelist Rp : </strong></span>
              <input type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">
              <span class="input-group-addon"><strong>Nett Rp : </strong></span>
              <input type="text" name="nett" id="nett" readonly onchange="hitung_dis()" onkeyup="hitung_dis()" class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
              <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>
              <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
            </div>
          </div>
        </div>
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>Ket : </strong></span>
            <select class="form-control input-sm" name="DSOKirim" id="DSOKirim">
              <option value="B">BAWA SENDIRI</option>
              <option value="K">KIRIM</option>
              <option value="D">AMBIL</option>
              <option value="I">INDENT</option>
            </select>
            <span class="input-group-addon"><strong>Gudang : </strong></span>
            <input style="width: 30%" type="search" class="form-control input-sm required" name="GdANo" id="GdANo" readonly/>
            <input style="width: 70%" type="search" class="form-control input-sm required" name="GdNm" id="GdNm" />
            <input type="hidden" name="GdKd" id="GdKd" />
            <div class="input-group-btn">
            </div>
          </div>
        </div>
        <div class="row" style="padding: 15px; padding-top: 0;">
          <div class="col-sm-12" style="margin-top:15px;">
            <div class="">
              <table class="table table-bordered table-striped" id="tbl_produk">
                <thead>
                  <tr id="bg-tabel">
                    <th nowrap class="text-center">No</th>
                    <th nowrap class="text-center" width="10">Hapus</th>
                    <th nowrap class="text-center">Sales</th>
                    <th nowrap class="text-center">FML</th>
                    <th nowrap class="text-center">No Produk</th>
                    <th nowrap class="text-center">Nama Produk</th>
                    <th nowrap class="text-center">Merk</th>
                    <th nowrap class="text-center">Satn</th>
                    <th nowrap class="text-center">Seri</th>
                    <th nowrap class="text-center">%1</th>
                    <th nowrap class="text-center">%2</th>
                    <th nowrap class="text-center">%3</th>
                    <th class="text-center" style="font-size: 10px; vertical-align: middle; line-height: 1;">Disc<br>Rp</th>
                    <th nowrap class="text-center">Nett</th>
                    <th nowrap class="text-center">Qty</th>
                    <?php if ($button=="Update") {  ?>
                      <th nowrap class="text-center">Qty Kirim</th>
                      <th nowrap class="text-center">Qty Retur</th>
                    <?php } ?>
                    <th nowrap class="text-center">Total</th>
                    <th nowrap class="text-center">Kiriman</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                  <tr class="warning">
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >&nbsp;</td>
                    <td >0</td>
                    <td >0</td>
                    <?php if ($button=="Update") {  ?>
                      <td >&nbsp;</td>
                      <td >&nbsp;</td>
                    <?php } ?>
                    <td >0</td>
                    <td></td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- tab 2 -->
      <div class="tab-pane" id="tab2">
        <div class="form-horizontal">
          <div class="form-group">
            <label class="col-sm-offset-6 col-sm-3 control-label ">Total Nilai Produk :</label>
            <div class="col-sm-3">
              <input readonly type="text" class="form-control text-right input-md bg-blue currency" name="totoprod" id="totoprod" />
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-offset-6 col-sm-3 control-label ">Nilai Produk Sudah Terkirim :</label>
            <div class="col-sm-3">
              <input readonly type="text" class="form-control text-right input-md bg-blue currency" name="totkirim" id="totkirim" />
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-offset-6 col-sm-3 control-label ">Nilai Produk Belum Terkirim :</label>
            <div class="col-sm-3">
              <input readonly type="text" class="form-control text-right input-md bg-blue currency" name="tot_blmkirim" id="tot_blmkirim" />
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 col-sm-offset-6 control-label ">Point Yang Didapat Setelah Finalize :</label>
            <div class="col-sm-3">
              <input readonly type="text" class="form-control text-right input-md bg-red" name="totpoint" id="totpoint" />
            </div>
          </div>
        </div>
      </div>
      <!-- tab2 -->
      <!-- tag promo -->
      <div class="tab-pane" id="tag_promo">
        <div class="actpnl" style="float: left;
        width: 48px;
        background-color: #9E9E9E;
        height: 300px;
        padding: 5px;">
        <button type="button" onclick="tag_promo()" id="btn_new_tagpromo" class="btn btn-primary" title="Tambah Tag Promo">
          <i class="fa fa-file"></i>
        </button>
      </div>
      <div class="actpnl-body" style="width: calc(100% - 68px);position: relative;margin-left: 68px;">
        <div class="row">
          <div class="col-md-6" style="
          min-height: 300px;
          border: 1px solid #ddd;
          padding: 0;">
          <table class="table" id="data_tag">
            <tbody>
              <?php $i=0; foreach ($tagpromo as $row): $i++; ?>
              <tr>
                <td width="60">
                  <a href="javascript:void(0);" title="Hapus Tag SO" onclick="hapus_tagpromo($(this))" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a>
                  <a href="<?php echo site_url('tagpromo?q=').$row->TgANo ?>" class="btn btn-default btn-xs" target="_blank"><i class="fa fa-link"></i></a>
                  <input type="hidden" class="inTag" name="TgANo[]" value="<?php echo $row->TgANo ?>">
                </td>
                <td><?php echo $row->TgNm ?></td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- tab 3 -->
<div class="tab-pane" id="tab3">
  <div class="row" style="padding-left: 15px; padding-right: 15px;">
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("delivery") ?>?q='+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> DO / Delivery Order</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("delivery/create") ?>/'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> Buat Baru : DO / Delivery Order</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefso") ?>','_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> PO ref. SO</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefso/create") ?>','_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> Buat Baru : PO ref. SO</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefsotitik") ?>','_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> PO ref. SO .</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefsotitik/create") ?>','_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> Buat Baru : PO ref. SO .</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("rj") ?>','_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> RJ / Retur Jual</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("rj/create") ?>/'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-file-text fa-fw"></i> Buat Baru : RJ / Retur Jual</button>
      </div>
    </div>
  </div>
</div>
<!-- tab3 -->
<div class="tab-pane" id="tab4">
  <label class="text-red" id="pesan"></label>
  <div class="col-sm-12 bg-gray text-left" style="padding: 5px;margin-bottom: 5px;">
    <div class="col-sm-6">
     <button type="button" id="btn_baru_byr" class="btn btn-sm btn-default" onclick="bayar_baru()" title="Tambah Baru"><i class="fa fa-file fa-2x"></i></button>
     <button type="button" id="btn_edit_byr" class="btn btn-sm btn-default" onclick="bayar_edit()" title="Edit Pembayaran"><i class="fa fa-pencil fa-2x"></i></button>
     <button type="button" id="btn_hapus_byr" class="btn btn-sm btn-danger" onclick="bayar_hapus()" title="Hapus Pembayaran"><i class="fa fa-trash-o fa-2x"></i></button>
     <button type="button" id="btn_simpan_byr" class="btn btn-sm btn-info" disabled onclick="simpan_bayarso()" title="Simpan Bayar"><i class="fa fa-check fa-2x"></i></button>
     <button type="button" id="btn_close_byr" class="btn btn-sm btn-danger" disabled onclick="bayar_close()" title="Batal"><i class="fa fa-close fa-2x"></i></button>
   </div>
 </div> 
 <div class="col-sm-4 form-horizontal">
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">No</label>
    <div class="col-sm-9">
      <input disabled type="text" class="form-control input-sm required" name="no_pem" id="no_pem" />
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">Tipe</label>
    <div class="col-sm-9">
      <input disabled type="hidden" name="id_tipe" id="id_tipe">
      <!-- <div class="input-group"> -->
        <span class="input-group-addon" style="display: none;">
          <label style="margin: 0;">
            <input type="checkbox" name="ckdp" id="ckdp" value="Y" aria-label="DP"> DP
          </label>
        </span>
        <select class="form-control input-sm required" disabled name="tipe" id="tipe" onchange="set_ref($(this).val())" onclick="$('#id_tipe').val(this.value)">
          <option value=""></option>
          <?php foreach ($data_tipebyr as $dtp): ?>
            <option value="<?php echo $dtp->TBANo ?>" data-jns="<?php echo $dtp->TBJenis ?>"><?php echo $dtp->TBKd ?></option>
          <?php endforeach ?>
        </select>
        <!-- </div> -->
      </div>
    </div>
    <div class="form-group">
      <style type="text/css">
        .select-editable {
          position: relative;
          width: 100%;
          height: 26px;
        }
        .select-editable select {
          position: absolute;
          top: 0px;
          left: 0px;
          width: 100%;
        }
        .select-editable input {
          position: absolute;
          top: 0px;
          left: 0px;
          width: calc(100% - 20px);
          border-right: none;
        }
        .select-editable select:focus, .select-editable input:focus {
         outline:none;
       }
     </style>
     <label class="col-sm-3 control-label text-left">Bank</label>
     <div class="col-sm-9">
      <input disabled type="hidden" name="id_bank" id="id_bank">
      <div class="select-editable">
        <select disabled class="form-control input-sm" onchange="$('#bank').val($(this).val())" name="plhbank" id="plhbank">
          <?php foreach ($data_bank as $dtb): ?>
            <option value="<?php echo $dtb->BSOBank ?>"><?php echo $dtb->BSOBank ?></option>
          <?php endforeach ?>
        </select>
        <input disabled type="text" class="form-control input-sm" name="bank" id="bank" value="" />
      </div>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">Ket.</label>
    <div class="col-sm-9">
      <input disabled type="text" class="form-control input-sm" name="ket_byr" id="ket_byr" style="position: absolute; width: 233%" />
    </div>
  </div>
</div>
<div class="col-sm-4 form-horizontal">
  <div class="form-group">
    <label class="control-label col-sm-5 text-left">Tanggal</label>
    <div class="col-sm-7">
      <input disabled type="text" class="form-control date input-sm" name="tanggal_byr" id="tanggal_byr" value="<?php echo date("d/m/Y") ?>" />
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-5 text-left">Ref. No. (Tekan Enter)</label>
    <div class="col-sm-7">
      <div class="input-group">
        <input disabled type="text" class="form-control input-sm required" onkeydown="cari_ref(event)" name="refgiro" id="refgiro" autocomplete="off" />
        <div class="input-group-btn">
          <button type="button" onclick="gotoref()" class="btn btn-sm btn-default" title="Link"><i class="fa fa-link"></i></button>
        </div>
      </div>
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-5 text-left">Jatuh Tempo</label>
    <div class="col-sm-7">
      <input type="text" class="form-control input-sm date" name="tempo" id="tempo" />
    </div>
  </div>
</div>
<div class="col-sm-4 form-horizontal">
  <div class="form-group">
    <label class="control-label col-sm-6">Terbayar Rp :</label>
    <div class="col-sm-6">
      <input readonly  type="text" class="form-control text-right currency input-sm bg-blue bold" name="terbayar" id="terbayar" value="0" />
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-6">Kembali Rp :</label>
    <div class="col-sm-6">
      <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="totkembali" id="totkembali" value="0" />
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-6">Sisa Rp :</label>
    <div class="col-sm-6">
      <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="sisa" id="sisa" value="0" />
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-6">Pembulatan Kembalian :</label>
    <div class="col-sm-6">
      <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="pembulatan" id="pembulatan" />
    </div>
  </div>

  <div class="form-group">
    <label class="control-label col-sm-6">Diskon potongan :</label>
    <div class="col-sm-6">
      <input type="text" class="form-control text-right currency input-sm" name="potongan" id="potongan" value="<?= $potongan ?>" />
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-6">Grand Total :</label>
    <div class="col-sm-6">
      <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="total_neto" id="total_neto" value="<?= $total_neto ?>" />
    </div>
  </div>

  <script>
    function hitungGrandTotal() {
      let soValue = parseFloat(
        $('#SOValue').val()
        .replace(/,/g, '') // hapus koma
        .replace(/[^0-9.-]/g, '')
        ) || 0;

      let potongan = parseFloat(
        $('#potongan').val()
        .replace(/,/g, '') // hapus koma
        .replace(/[^0-9.-]/g, '')
        ) || 0;

      let totalNeto = soValue - potongan;

      if(totalNeto < 0){
        totalNeto = 0;
      }

    // Set hasil
    $('#total_neto').val(rp(totalNeto));
  }

// Trigger otomatis
$('#SOValue, #potongan').on('keyup change', function () {
  hitungGrandTotal();
});
hitungGrandTotal();
</script>
</div>
<div class="col-sm-4 form-horizontal">
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">Bayar</label>
    <div class="col-sm-9">
      <input disabled type="text" onkeyup="hitung_totbyr()" onchange="hitung_totbyr()" class="form-control text-right input-lg currency bayarok" name="bayar_rp" id="bayar_rp" value="0" />
      <input type="hidden" name="bayar_rp_old" id="bayar_rp_old" value="0">
      <input type="hidden" name="kembali_old" id="kembali_old" value="0">
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">Biaya</label>
    <div class="col-sm-9">
      <div class="input-group">
        <input disabled onclick="hitung_biaya()" onkeyup="hitung_biaya()" type="text" class="form-control input-sm" name="biaya" id="biaya" style="max-width: 80px;" value="0" />
        <span class="input-group-addon">% = Rp</span>
        <input disabled type="text" class="form-control input-sm text-right currency" name="biayarp" id="biayarp"  value="0" />
      </div>
    </div>
  </div>
</div>
<div class="col-sm-4 form-horizontal">
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">Kembali</label>
    <div class="col-sm-9">
      <input disabled type="text" class="form-control text-right input-sm currency" name="kembali" id="kembali" />
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">No. FP</label>
    <div class="col-sm-9">
      <input disabled type="text" class="form-control text-right input-sm" name="nofp" id="nofp" />
    </div>
  </div>
</div>
<div class="table-responsive" style="margin-top:15px;">
  <table class="table table-bordered" id="table_bayarso">
    <thead>
      <tr id="grad">
        <th class="text-center">No. Pembayaran</th>
        <th class="text-center">No. FP</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center" style="display:none">DP</th>
        <th class="text-center">Tipe</th>
        <th class="text-center">Ref.No</th>
        <th class="text-center">Bank</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Bayar</th>
        <th class="text-center">Kembali</th>
        <th class="text-center">Biaya (Rp)</th>
        <th class="text-center">TOTAL</th>
      </tr>
    </thead>
    <tbody>
    </tbody>
  </table>
</div>
</div>
<!-- tab 4 -->
</div>
</div>
<!-- tab -->
<div >
  <b>Akses Terakhir : <?php echo $user ?> Pada : <?php echo $tgl ?></b>
</div>
</div>
</div>
<!-- end box -->
</form>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript'>
  var seq = 0;
  var ket = "i";
  var acctdp = false;
  var seq_byr = 0;
  var ket_byr = "i";
  var formHasChanged = false;
  var submitted = false;
  var stpromo = "N";
  var hrgpromo = null;
  // Sudah
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function() {
    uppercase();
    <?php if ($button=="Update"): ?>
      tampil_pd();
      tampil_byr();
    <?php endif ?>
    $("input.date").datepicker({
      format: 'dd/mm/yyyy',
      autoclose: true,
      forceParse: true,
      Default: true,
      pickDate: true,
      todayHighlight: true,
    });
    $("input[type=text], input[type=number]").focus(function(e) {
      $(this).select();
    });
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){
          e.preventDefault();
          return false;
        }
      }
    });
    $('input.currency').bind("keyup change",function (){
      rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''));
      rpp = isNaN(rpp)?0:rpp;
      b = $(this).val();
      if (b.substr(b.length - 1)!=".") {
        if ((rpp % 1)<0) {
          $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}));
        } else {
          if (b.substr(b.length - 2)!=".0") {
            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}));
          }
        }
      }
    });
    $('input.currency').focus(function(){
      $(this).select();
    });
    window.onbeforeunload = function(e) {
      if (formHasChanged && !submitted) {
        var message = "You have not saved your changes.", e = e || window.event;
        if (e) {
          e.returnValue = message;
        }
        return message;
      }
    }
    $("form").submit(function() {
      submitted = true;
    });
    reset_pd();
    reset_byr();
  });
  $('#produk').autocomplete({
    serviceUrl: site+'so/cari',
    autoSelectFirst:true,
    width: 'calc(100% - 257px)',
    onSelect: function (data){
      cekpromo(data);
    }
  });
  function cekpromo(produk){
    member = $("#CsMbNo").val().trim()==""?"C":"M";
    PdANo = produk.id;
    SOTgl = $('#SOTgl').val();
    $.ajax({
      url: site+"produk/cekpromo_so/",
      type: "post",
      data: { 'SOTgl':SOTgl, 'PdANo':PdANo, 'member':member},
      beforeSend: function () {
        $("#loading").show();
      }
    })
    .done(function(data){
      //data produk
      var tipe = $('#SOTipe').val();
      // $('#produk').val(produk.id);
      $('#produk').val('');
      $('#produk_hide').val(produk.id);
      $('#namaproduk').val(produk.id+' - '+produk.nama);
      $('#namaproduk_hide').val(produk.nama);
      $('#satuan').val(produk.satuan);
      $('#merk').val(produk.merk);
      $('#pdfml').val(produk.fml);
      $('#pricelist').val(rp(produk.pl));
      if (tipe!="C") {
        $('#hjk').val(rp(produk.hjk));
        $('#hjknet').val(produk.hjk);
      }else{
        $('#hjk').val(rp(produk.hpp));
        $('#hjknet').val(produk.hpp);
      }
      $('#hjkmin').val(rp(produk.hjkmin));
      $('#hpp').val(rp(produk.hpp));
      $('#qtykirim').val(produk.qtykirim);
      $('#inseq').val(get_maxseq() + 1);
      $("#qty").focus();
      hrgpromo = produk.hjkmin;
      stpromo = "N";
      var row = JSON.parse(data);
      if (row.ket.trim()!= "") {
        showMsg("Informasi",row.ket);
        $('#hjk').val(rp(row.hrg));
        $('#hpp').val(rp(row.hpp));
        hrgpromo = parseFloat($('#hjk').val().replace(/[^0-9-.]/g,''));
        stpromo = "Y";
      }
      $("#loading").hide();
      hitung();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      $("#loading").hide();
      console.error("The following error occurred: "+ textStatus +"\n" + jqXHR.responseText, errorThrown);
    });
  }
  $('#SaNm').autocomplete({
    serviceUrl: site+'sales/cari',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#SaANo').val(''+data.id);
      $('#SaNm').val(''+data.nama);
    }
  });
  $('#GdNm').autocomplete({
    serviceUrl: site+'autocomplete/cari_gudang',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#GdANo').val(''+data.id);
      $('#GdNm').val(data.kode+' - '+data.nama);
      $('#GdKd').val(data.kode);
    }
  });
  $('#csnm').autocomplete({
    serviceUrl: site+'so/cari_customer',
    autoSelectFirst:true,
    width:"391px",
    onSelect: function (data){
      $('#csno').val(''+data.id);
      $('#csnm').val(''+data.nama);
      $('#CsMbNo').val(''+data.CsMbNo);
      $('#CsMbNm').val(''+data.CsMbNm);
      $('#so_alamat').val(''+data.CsAlmt);
      $('#limit').val(''+data.CsLimit);
    }
  });
  $('#CsMbNo').autocomplete({
    serviceUrl: site+'so/cari_member',
    autoSelectFirst:true,
    width:"391px",
    onSelect: function (data){
      $('#csno').val(''+data.id);
      $('#csnm').val(''+data.nama);
      $('#CsMbNo').val(''+data.CsMbNo);
      $('#CsMbNm').val(''+data.CsMbNm);
      $('#so_alamat').val(''+data.CsAlmt);
      $('#limit').val(''+data.CsLimit);
    }
  });
  $('input.enter').keydown(function (e){
    if(e.keyCode == 13){
     hitung();
     tambah_produk();
   }
 });
  $('input.bayarok').keydown(function (e){
    if(e.keyCode == 13){
      simpan_bayarso();
    }
  });
  function tambah_produk() {
    hitung();
    var hjk = parseFloat($('#nett').val().replace(/[^0-9-.]/g,''));
    var hjkmin = parseFloat($('#hjkmin').val().replace(/[^0-9-.]/g,''));
    var hpp = parseFloat($('#hpp').val().replace(/[^0-9-.]/g,''));
    var hjknet = parseFloat($('#hjknet').val().replace(/[^0-9-.]/g,''));
    qtykirim = parseFloat($("#qtykirim").val());
    qty = parseFloat($("#qty").val());
    qtykirim = isNaN(qtykirim) ? 0 : qtykirim;
    qty = isNaN(qty) ? 0 : qty;
    if (stpromo=="Y" && hjk<hrgpromo && hjk > hpp) {
      //dibawah promo
      swal({
        title: "Harga Jual kurang dari harga promo perlu otorisasi",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((yes) => {
        if (yes) {
          show_owner_approval('PROMO', "Harga Jual "+hjk+" Dibawah Harga Promo "+hrgpromo, function() {
            tambah_produk_cek();
          }, {harga_jual: hjk, harga_promo: hrgpromo});
        }
      });
    } else if (stpromo=="N" && hjk < hjknet && hjk > hjkmin) {
  //dibawah hjknet 
  swal({
    title: "Harga Jual kurang dari batas HJK, perlu otorisasi",
    icon: "warning",
    buttons: true,
    dangerMode: true,
  })
  .then((yes) => {
    if (yes) {
      show_owner_approval('HJK', "Harga Jual "+hjk+" Dibawah Harga Normal "+hjknet, function() {
        tambah_produk_cek();
      }, {harga_jual: hjk, hjknet: hjknet});
    }
  });
}  else if (stpromo=="N" && hjk < hjkmin && hjk > hpp) {
      //dibawah hjkmin
      swal({
        title: "Harga Jual kurang dari Harga minimal perlu otorisasi",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((yes) => {
        if (yes) {
          show_owner_approval('HJKMIN', "Harga Jual "+hjk+" Dibawah Harga Minimum "+hjkmin, function() {
            tambah_produk_cek();
          }, {harga_jual: hjk, hjkmin: hjkmin});
        }
      });
    }else if(hjk <= hpp) {
      //dibawah hpp
      swal({
        title: "Harga Jual kurang dari HPP perlu otorisasi",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((yes) => {
        if (yes) {
          show_owner_approval('HPP', "Harga Jual "+hjk+" Dibawah HPP "+hpp, function() {
            tambah_produk_cek();
          }, {harga_jual: hjk, hpp: hpp});
        }
      });
    } else if (qty<qtykirim) {
      aksi = function() {
        $("#qty").focus();
      }
      showMsg("Peringatan","Produk "+$("#namaproduk").val()+" sudah terkirim "+qtykirim+"\nQTY SO tidak boleh lebih kecil dari QTY Kirim",aksi);
    } else{
      tambah_produk_cek_stok();
    }
  }

  function tambah_produk_cek_stok() {
    let PdANo = $('#produk_hide').val();
    let GdANo = $('#GdANo').val();
    let PdSeri   = $('#seri').val();
    let DSOQty = parseFloat($('#qty').val()) || 0;

    $.ajax({
      url: site+'so/cek_stok',
      type: 'GET',
      dataType: 'json',
      data: {
        PdANo: PdANo,
        PdSeri: PdSeri,
        GdANo: GdANo
      },
      success: function(res) {
        let stokTotal = parseFloat(res.stok) || 0;

        if(DSOQty > stokTotal) {
          act = function() { $('#qty').addClass("has-error"); $('#qty').focus(); };
          showMsg('Peringatan', `Stok tidak cukup. Tersedia: ${stokTotal}`, act);
          return;
        }
            // lolos validasi, tambah produk
            tambah_produk_cek();
          },
          error: function() {
            showMsg('Error','Gagal cek stok, silakan coba lagi');
          }
        });
  }

  function tambah_produk_cek() {
    $('.has-error').removeClass("has-error");
    // PdANo = $('#produk').val();
    PdANo = $('#produk_hide').val();
    pdnama = $('#namaproduk_hide').val();
    SaANo = $('#SaANo').val();
    SaNm = $('#SaNm').val();
    DSOQty = $('#qty').val();
    akses = "<?php echo $button ?>";
    DSOQty = isNaN(parseFloat(DSOQty))?0:parseFloat(DSOQty);
    if (pdnama.trim()=="" || PdANo.trim()=="") {
      act = function() {
        $('#produk').closest(".form-group").addClass("has-error");
        $('#produk').focus();
      }
      showMsg('Peringatan','Produk belum diisi',act);
    } else if(DSOQty<=0){
      act = function() {
        $('#qty').addClass("has-error");
        $('#qty').focus();
      }
      showMsg('Peringatan','QTY Produk belum diisi',act);
    } else if(SaANo.trim()==""){
      act = function() {
        $('#SaNm').addClass("has-error");
        $('#SaNm').focus();
      }
      showMsg('Peringatan','Sales belum diisi',act);
    } else{
      SOANo = id_;
      seq++;
      PdFml    = $("#pdfml").val();
      merk     = $('#merk').val();
      PdSeri   = $('#seri').val();
      dis1     = $('#dis1').val();
      dis2     = $('#dis2').val();
      dis3     = $('#dis3').val();
      disrp    = $('#disrp').val();
      nett     = $('#nett').val();
      hjknet   = $('#hjknet').val();
      hjkmin   = $('#hjkmin').val();
      hpl      = $('#pricelist').val();
      qtykirim = $('#qtykirim').val();
      qtyrj    = $('#qtyrj').val();
      promo    = $('#ptab2 #promo').val();
      hpp      = $('#hpp').val();
      satuan   = $("#satuan").val();
      total    = $("#total").val();
      inseq    = $("#inseq").val();
      GdANo    = $("#GdANo").val();
      GdKd     = $("#GdKd").val();
      GdNm     = $("#GdNm").val();
      pb       = $("#pb").val();
      DSOKirim = $("#DSOKirim").val();
      kirim    = '';
      if (DSOKirim=="I") {
        kirim = "INDENT";
      }else if(DSOKirim=="K"){
        kirim = "KIRIM Gudang: "+GdKd;
      }else if(DSOKirim=="D"){
        kirim = "DO AMBIL"+" Gudang: "+GdKd;
      }else if(DSOKirim=="B"){
        kirim = "BAWA SENDIRI : "+GdKd;
      }

      tdo = '<tr onclick="edit_pdSO($(this),'+seq+')">';
      <?php if ($button=="Update") {  ?>
        up = '<td class="text-right">'+qtykirim+'</td>'+
        '<td class="text-right">'+qtyrj+'</td>';
      <?php } else { ?>
        up = "";
      <?php } ?>
      td =  '<td class="text-center">'+seq+'</td>'+
      '<td class="text-center">'+
      '<a href="javascript:void(0);" title="Hapus Produk SO" '+
      'onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+
      '<td class="text-center">'+SaNm+'</td>'+
      '<td class="text-center">'+PdFml+'</td>'+
      '<td class="text-center">'+PdANo+'</td>'+
      '<td>'+pdnama+'</td>'+
      '<td>'+merk+'</td>'+
      '<td class="text-center">'+satuan+'</td>'+
      '<td>'+PdSeri+'</td>'+
      '<td class="text-center">'+dis1+'</td>'+
      '<td class="text-center">'+dis2+'</td>'+
      '<td class="text-center">'+dis3+'</td>'+
      '<td class="text-center">'+disrp+'</td>'+
      '<td class="text-right">'+
      '<span class="nett">'+nett+'</span>'+
      '<span class="hjk" style="display:none">'+hjknet+'</span>'+
      '<span class="hjkmin" style="display:none">'+hjkmin+'</span>'+
      '<span class="pl" style="display:none">'+hpl+'</span>'+
      '<span class="hbeli" style="display:none">'+hpp+'</span>'+
      '<span class="seq" style="display:none">'+seq+'</span>'+
      '<span class="qtykirim" style="display:none">'+qtykirim+'</span>'+
      '<span class="qtyrj" style="display:none">'+qtyrj+'</span>'+
      '<input type="hidden" class="pdano_formula" name="pdano_formula['+seq+']" value="N">'+
      '<input type="hidden" class="GdNm" name="GdNm['+seq+']" value="'+GdNm+'">'+
      '<input type="hidden" class="GdANo" name="GdANo['+seq+']" value="'+GdANo+'">'+
      '<input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+PdANo+'">'+
      '<input type="hidden" class="inPdFml" name="PdFml['+seq+']" value="N">'+
      '<input type="hidden" class="inPdSeri" name="PdSeri['+seq+']" value="'+PdSeri+'">'+
      '<input type="hidden" class="indis1" name="dis1['+seq+']" value="'+dis1+'">'+
      '<input type="hidden" class="indis2" name="dis2['+seq+']" value="'+dis2+'">'+
      '<input type="hidden" class="indis3" name="dis3['+seq+']" value="'+dis3+'">'+
      '<input type="hidden" class="indisrp" name="disrp['+seq+']" value="'+disrp+'">'+
      '<input type="hidden" class="innett" name="nett['+seq+']" value="'+nett+'">'+
      '<input type="hidden" class="inhjkmin" name="hjkmin['+seq+']" value="'+hjkmin+'">'+
      '<input type="hidden" class="inDSOQty" name="DSOQty['+seq+']" value="'+DSOQty+'">'+
      '<input type="hidden" class="inhpp" name="hpp['+seq+']" value="'+hpp+'">'+
      '<input type="hidden" class="inqtykirim" name="qtykirim['+seq+']" value="'+qtykirim+'">'+
      '<input type="hidden" class="inqtyrj" name="qtyrj['+seq+']" value="'+qtyrj+'">'+
      '<input type="hidden" class="inseq" name="inseq['+seq+']" value="'+inseq+'">'+
      '<input type="hidden" class="inDSOKirim" name="inDSOKirim['+seq+']" value="'+DSOKirim+'">'+
      '<input type="hidden" class="inPB" name="inPB['+seq+']" value="'+pb+'">'+
      '<input type="hidden" class="inDSOGdg" name="inDSOGdg['+seq+']" value="'+GdKd+'">'+
      '<input type="hidden" class="inSaANo" name="inSaANo['+seq+']" value="'+SaANo+'">'+
      '</td>'+
      '<td class="text-right">'+DSOQty+'</span></td>'+up+
      '<td class="text-right text-bold">'+total+'</td>'+
      '<td>'+kirim+'</td>';
      tdc = '</tr>';
      if (ket=="i") {
        $("#tbl_produk tbody").append(tdo+td+tdc);
      } else if (ket=="u") {
        tr = $("#tbl_produk tbody tr.info");
        $(tr).html(td);
        ket ="i";
        $("#produk").removeAttr("disabled");
      }
      reset_pd();
      hitung_total_so();
      hitung_bayar();
      urut_seq();
      hitung_point();
    }
  }


  function get_maxseq() {
    tr = $("#tbl_produk tbody tr");
    max = 0;
    for (var i = 0; i < tr.length; i++) {
      seq = parseFloat($(tr[i]).find(".seq").text());
      if (seq>max) {
        max = seq;
      }
    }
    return max;
  }
  function urut_seq() {
    tr = $("#tbl_produk tbody tr");
    for (var i = 0; i < tr.length; i++) {
      nmr = i+1;
      td = $(tr[i]).find("td");
      $(tr[i]).attr("onclick","edit_pdSO($(this),"+nmr+")");
      $(td[0]).html(nmr);
      $(tr[i]).find("input.GdNm").attr("name","GdNm["+nmr+"]");
      $(tr[i]).find("input.GdANo").attr("name","GdANo["+nmr+"]");
      $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
      $(tr[i]).find("input.inPdFml").attr("name","PdFml["+nmr+"]");
      $(tr[i]).find("input.inPdSeri").attr("name","PdSeri["+nmr+"]");
      $(tr[i]).find("input.indis1").attr("name","dis1["+nmr+"]");
      $(tr[i]).find("input.indis2").attr("name","dis2["+nmr+"]");
      $(tr[i]).find("input.indis3").attr("name","dis3["+nmr+"]");
      $(tr[i]).find("input.indisrp").attr("name","disrp["+nmr+"]");
      $(tr[i]).find("input.innett").attr("name","nett["+nmr+"]");
      $(tr[i]).find("input.inhjkmin").attr("name","hjkmin["+nmr+"]");
      $(tr[i]).find("input.inDSOQty").attr("name","DSOQty["+nmr+"]");
      $(tr[i]).find("input.inhpp").attr("name","hpp["+nmr+"]");
      $(tr[i]).find("input.inqtykirim").attr("name","qtykirim["+nmr+"]");
      $(tr[i]).find("input.inqtyrj").attr("name","qtyrj["+nmr+"]");
      $(tr[i]).find("input.inseq").attr("name","inseq["+nmr+"]");
      $(tr[i]).find("input.inDSOKirim").attr("name","inDSOKirim["+nmr+"]");
      $(tr[i]).find("input.inPB").attr("name","inPB["+nmr+"]");
      $(tr[i]).find("input.inDSOGdg").attr("name","inDSOGdg["+nmr+"]");
      $(tr[i]).find("input.inSaANo").attr("name","inSaANo["+nmr+"]");
      $(tr[i]).find("input.inPdFml").attr("name","PdFml["+nmr+"]");
    }
  }
  function otorisasi_hjk(){
    user = $('#modal_apphjk #userhjk').val();
    pass = $('#modal_apphjk #passhjk').val();
    SOANo = $('#SOANo').val();
    $.ajax({
      url: site+"so/otorisasihjk",
      type: "post",
      data: {'user':user, 'pass':pass, 'SOANo':SOANo }
    })
    .done(function (data){
      var obj = JSON.parse(data);
      $('#modal_apphjk #pesan').text(obj[0].pesan);
      $('#modal_apphjk #cek').text(obj[0].cek);
      if (obj[0].akses=='apso1') {
        $('#modal_apphjk').modal('hide');
        tambah_produk_cek();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }
  function otorisasi_tdp(){
    user = $('#modal_tdp #user').val();
    pass = $('#modal_tdp #pass').val();
    SOANo = $('#SOANo').val();
    $.ajax({
      url: site+"so/otorisasi_tdp",
      type: "post",
      data: {'user':user, 'pass':pass, 'SOANo':SOANo},
      beforeSend : function() {
        $("#loading").show();
      }
    })
    .done(function (data){
      $('#modal_tdp #pesan').text("");
      var obj = JSON.parse(data);
      $('#modal_tdp #pesan').text(obj[0].pesan);
      $('#modal_tdp #cek').text(obj[0].cek);
      if (obj[0].akses=='aptdp') {
        $('#modal_tdp').modal('hide');
        $('#stts_limit').val("Y");
        acctdp = true;
        $('#btn_simpan').click();
      }
      $("#loading").hide();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }
  function otorisasi_hpp(){
    user = $('#modal_apphpp #user').val();
    pass = $('#modal_apphpp #pass').val();
    SOANo = $('#SOANo').val();
    $.ajax({
      url: site+"so/otorisasi_hpp",
      type: "post",
      data: {'user':user, 'pass':pass, 'SOANo':SOANo}
    })
    .done(function (data){
      $('#modal_apphpp #pesan').text("");
      var obj = JSON.parse(data);
      $('#modal_apphpp #pesan').text(obj[0].pesan);
      $('#modal_apphpp #cek').text(obj[0].cek);
      if (obj[0].akses=='apso2') {
        $('#modal_apphpp').modal('hide');
        tambah_produk_cek();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }
  function otorisasi_hrg(){
    user = $('#modallogin #userhjkmin').val();
    pass = $('#modallogin #passhjkmin').val();
    SOANo = $('#SOANo').val();
    $.ajax({
      url: site+"so/otorisasi",
      type: "post",
      data: {'user':user, 'pass':pass, 'SOANo':SOANo }
    })
    .done(function (data){
      var obj = JSON.parse(data);
      $('#modallogin #pesan').text(obj[0].pesan);
      $('#modallogin #cek').text(obj[0].cek);
      // $('#hjkmin').val('0');
      if (obj[0].akses=='apso1') {
        $('#modallogin').modal('hide');
        tambah_produk_cek();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }
  function update_pengiriman(aksi = null,a = null) {
    SOANo = $('#SOANo').val();
    PdANo = $(a).closest('tr').find("input.inPdANo").val();
    DDOSeq = $(a).closest('tr').find("input.inseq").val();
    $.ajax({
      url: site+"so/cek_pengiriman",
      type: "post",
      data: {'PdANo':PdANo, 'SOANo':SOANo, 'DDOSeq':DDOSeq},
      beforeSend: function() {
        $("#loading").show();
      }
    })
    .done(function (data){
      dt = data;
      $(a).closest('tr').find("input.inqtykirim").val(dt.trim());
      $($(a).closest('tr').find("td")[15]).text(dt.trim());
      $($(a).closest('tr').find("td>.qtykirim")).text(dt.trim());
      $("#loading").hide();
      if (aksi!=null) {
        aksi(a);
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      $("#loading").hide();
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function hapus_produk(a){
    aksi_hapus = function(a) {
      qtykirim  = $($(a).closest('tr').find("td>.qtykirim")).text();
      if (qtykirim!="0") {
        showMsg("Peringatan","Tidak dapat Hapus Produk, Sudah Ada Pengiriman");
      }else{
        pdno = $($(a).closest('tr').find("td")[4]).text();
        pdnm = $($(a).closest('tr').find("td")[5]).text();
        seqhps  = $($(a).closest('tr').find("td>.seq")).text();
        swal({
          title: "Konfirmasi Hapus Produk",
          text: "Yakin hapus Produk "+pdno+" - "+pdnm+" dalam SO ini?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            $(a).closest('tr').remove();
            reset_pd();
            hitung_total_so();
            hitung_bayar();
            urut_seq();
            hitung_point();
          } 
        });
      }
    }
    <?php if ($button=="Update") {  ?>
      update_pengiriman(aksi_hapus,a);
    <?php } else { ?>
      aksi_hapus(a);
    <?php } ?>
  }
  function hitung_total_so(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      <?php if ($button=="Update") {  ?>
        hrg = $($(row[i]).find("td")[17]).text();
        hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
        total += isNaN(hrg)?0:hrg;
      <?php } else { ?>
        hrg = $($(row[i]).find("td")[15]).text();
        hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
        total += isNaN(hrg)?0:hrg;
      <?php } ?>
    }
    $("#SOValue").val(rp(total));
    $("#totoprod").val(rp(total));
    $("#totkirim").val(rp(0));
    $("#tot_blmkirim").val(rp(total));
    hitungGrandTotal();
  }
  function hitung(){
    hrg   = parseFloat($("#hjk").val().replace(/[^0-9-.]/g,''));
    dis1  = parseFloat($("#dis1").val());
    dis2  = parseFloat($("#dis2").val());
    dis3  = parseFloat($("#dis3").val());
    disrp = parseFloat($("#disrp").val().replace(/[^0-9-]/g,''));
    qty   = parseFloat($("#qty").val());
    hrg   = isNaN(hrg)?0:hrg;
    dis1  = isNaN(dis1)?0:dis1;
    dis2  = isNaN(dis2)?0:dis2;
    dis3  = isNaN(dis3)?0:dis3;
    disrp = isNaN(disrp)?0:disrp;
    qty   = isNaN(qty)?0:qty;

    hdis1 = hrg - (dis1*hrg/100);
    hdis2 = hdis1 - (dis2*hdis1/100);
    hdis3 = hdis2 - (dis3*hdis2/100);
    nett  = hdis3 - disrp;
    total = nett*qty;

    $('#nett').val(nett.toLocaleString(locale, {minimumFractionDigits: 2}));
    $('#total').val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  }
  function hitung_dis() {
    nett = parseFloat($('#nett').val().replace(/[^0-9-.]/g,''));
    hrg  = parseFloat($("#hjk").val().replace(/[^0-9-.]/g,''));
    dis1 = (hrg-nett)*100/hrg;
    $("#dis1").val(dis1.toLocaleString(locale, {minimumFractionDigits: 2}));
    $("#dis2").val("0");
    $("#dis3").val("0");
    $("#disrp").val("0");
  }
  function hitung_biaya(){
    p = parseFloat($("#biaya").val().replace(/[^0-9-.]/g,''));
    p = isNaN(p)?0:p;
    bayar = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
    bayar = isNaN(bayar)?0:bayar;
    by = (p/100)*bayar;
    $("#biayarp").val(parseFloat(by).toLocaleString(locale, {minimumFractionDigits: 2}));
  }
  function edit_pdSO(a,s){
    // seq = s;
    aksi_edit = function(a) {
      ket = "u";
      $("#produk").attr("disabled",true);
      tr = $(a).closest('tr');
      $('tbody>tr').removeClass("info");
      $(tr).addClass("info");
      $("#btn_tambah_pd").html('<i class="fa fa-check"></i>');
      $("#btn_tambah_pd").attr("title",'Simpan Perubahan');
      sanm = $($(tr).find("td")[2]).text();
      saano = $($(tr).find("td>.inSaANo")).val();
      pdano = $($(tr).find("td")[4]).text();
      pdnm  = $($(tr).find("td")[5]).text();
      pdmr  = $($(tr).find("td")[6]).text();
      pdst  = $($(tr).find("td")[7]).text();
      pdsr  = $($(tr).find("td")[8]).text();
      dis1  = $($(tr).find("td")[9]).text();
      dis2  = $($(tr).find("td")[10]).text();
      dis3  = $($(tr).find("td")[11]).text();
      disrp = $($(tr).find("td")[12]).text();
      nett  = $($(tr).find("td>.nett")).text();
      hjk   = $($(tr).find("td>.hjk")).text();
      hjkmin = $($(tr).find("td>.hjkmin")).text();
      pl    = $($(tr).find("td>.pl")).text();
      hbeli = $($(tr).find("td>.hbeli")).text();
      inseq = $($(tr).find("td>.inseq")).val();
      qty   = $($(tr).find("td")[14]).text();
      <?php if ($button=="simpan"): ?>
        total = $($(tr).find("td")[15]).text();
      <?php else : ?>
        total = $($(tr).find("td")[17]).text();
      <?php endif ?>
      qtykirim = $($(tr).find("td>.qtykirim")).text();
      qtyrj = $($(tr).find("td>.qtyrj")).text();
      pb = $($(tr).find("td>.inPB")).val();
      DSOKirim = $($(tr).find("td>.inDSOKirim")).val();
      GdKd = $($(tr).find("td>.inDSOGdg")).val();
      GdNm = $($(tr).find("td>.GdNm")).val();
      GdANo = $($(tr).find("td>.GdANo")).val();
      //hitung hjk
      hjk = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));
      hjk = hjk*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));
      hjk = hjk*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));
      hjk = hjk*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));
      $("#SaNm").val(sanm);
      $("#SaANo").val(saano);
      $("#produk").val(pdano);
      $("#produk_hide").val(pdano);
      $("#namaproduk").val(pdano+' - '+pdnm);
      $("#namaproduk_hide").val(pdnm);
      $("#seri").val(pdsr);
      $("#merk").val(pdmr);
      $("#satuan").val(pdst);
      $("#qty").val(qty);
      $("#dis1").val(dis1);
      $("#dis2").val(dis2);
      $("#dis3").val(dis3);
      $("#disrp").val(disrp);
      $('#total').val(total);
      $('#nett').val(nett);
      $('#pricelist').val(pl);
      $('#hjk').val((hjk));
      $('#hjkmin').val(hjkmin);
      $('#hpp').val(hbeli);
      $('#qtykirim').val(qtykirim);
      $('#qtyrj').val(qtyrj);
      $('#inseq').val(inseq);
      $('#pb').val(pb);
      $('#GdANo').val(GdANo);
      $('#GdKd').val(GdKd);
      $('#GdNm').val(GdNm);
      $('#DSOKirim').val(DSOKirim);
    }
    <?php if ($button=="Update"): ?>
      update_pengiriman(aksi_edit,a);
    <?php else : ?>
      aksi_edit(a);
    <?php endif ?>
  }
  function reset_pd() {
    ket = "i";
    stpromo = "N";
    $('#produk').removeAttr("disabled");
    $('#produk').val('');
    $('#produk_hide').val('');
    $('#qty').val('');
    $('#seri').val('');
    $('#namaproduk').val('');
    $('#namaproduk_hide').val('');
    $('#merk').val('');
    $('#satuan').val('');
    $('#disrp').val('0');
    $('#dis1').val('0');
    $('#dis2').val('0');
    $('#dis3').val('0');
    $('#total').val('0');
    $('#nett').val('0');
    $('#pricelist').val('0');
    $('#hjk').val('0');
    $('#hjkmin').val('0');
    $('#hpp').val('0');
    $('#qtykirim').val('0');
    $('#qtyrj').val('0');
    $('#ptab2 #promo').text('');
    $('#produk').focus();
    $('#DSOKirim').val('');
    $('#pb').val('');
    $('#GdKd').val('');
    $('#GdNm').val('');
    $('#GdANo').val('');
  }
  function bayar_baru() {
    if ($('#sisa').val() =="0.00" || $('#sisa').val()=="0" || $('#sisa').val().trim()=="") {
      showMsg("Peringatan","Transaksi SO Sudah Lunas");
    } else {
      ket_byr = "i";
      seq_byr = $("#tab4 #table_bayarso tr").length;
      $("#tab4 #no_pem").val("");
      $("#tab4 #tanggal_byr").val("<?php echo date("d/m/Y"); ?>");
      $("#tab4 #id_tipe").removeAttr("disabled").val("");
      $("#tab4 #tipe").removeAttr("disabled").val("");
      $("#tab4 #id_bank").removeAttr("disabled").val("");
      $("#tab4 #bank").removeAttr("disabled").val("");
      $("#tab4 #plhbank").removeAttr("disabled").val("");
      $("#tab4 #ket_byr").removeAttr("disabled").val("");
      $("#tab4 #bayar_rp").removeAttr("disabled").val("");
      $("#tab4 #nofp").removeAttr("disabled").val("");
      $("#tab4 #bayar_rp").removeAttr("readonly").val("");
      $("#tab4 #bayar_rp_old").val("");
      $("#tab4 #biaya").removeAttr("disabled").val("");
      $("#tab4 #tanggal_byr").removeAttr("disabled");
      $("#tab4 #refgiro").val("");
      $("#tab4 #kembali").val("");
      $("#tab4 #kembali_old").val("");
      $("#tab4 #tempo").val("");
      $("#tab4 #btn_baru_byr").attr("disabled",true);
      $("#tab4 #btn_edit_byr").attr("disabled",true);
      $("#tab4 #btn_hapus_byr").attr("disabled",true);
      $("#tab4 #btn_simpan_byr").removeAttr("disabled");
      $("#tab4 #btn_close_byr").removeAttr("disabled");
      $("#tab4 #ckdp").removeAttr("disabled");
      $("#tab4 #tipe").val("0002"); //cash
    }
  }
  function simpan_bayarso() {
    $(".form-group").removeClass("has-error");
    if ($('#SOValue').val()=="0.00") {
      showMsg('Peringatan','Total Masih Kosong');
    } else if($('#tab4 #tipe').val()=="" || $('#tab4 #tipe').val()==null){
      showMsg('Peringatan','Tipe Pembayaran masih Kosong');
      $('#tipe').closest(".form-group").addClass("has-error");
      $('#tipe').focus();
    } else if($('#tanggal_byr').val().trim()==""){
      showMsg('Peringatan','Tanggal Bayar Masih Kosong');
    } else if($('#bayar_rp').val().trim()=="" || $('#bayar_rp').val() <= '0' ){
      showMsg('Peringatan','Jumlah Bayar Masih Kosong atau Tidak boleh 0');
      $('#bayar_rp').closest(".form-group").addClass("has-error");
      $('#bayar_rp').focus();
    } else if($("#refgiro").prop("disabled")==false && $("#refgiro").val().trim()==""){
      showMsg('Peringatan','Kolom Ref. No. Masih Kosong');
      $('#refgiro').closest(".form-group").addClass("has-error");
      $("#refgiro").focus();
    } else{
      if ($("#refgiro").prop("disabled")==false) {
        id = $("#tab4 #refgiro").val();
        tipe = $("#tab4 #tipe option:selected").text();
        url = "";
        if (tipe.trim()=="VOC") {
          url = "so/cari_voc";
        } else if(tipe.trim()=="GIR") {
          url = "so/cari_gir";
        } else if(tipe.trim()=="TRF") {
          url = "so/cari_trf";
        } else if(tipe.trim()=="RET") {
          url = "so/cari_ret";
        }
        $.ajax({
          url: site+url,
          type: "post",
          data: {
            'REFID':id
          },
          beforeSend: function() {
            $('#btn_simpan_byr').attr('disabled',true);
          }
        })
        .done(function (data){
          $('#btn_simpan_byr').attr('disabled',false);
          try{
            data = JSON.parse(data);
            max_saldo = data.saldo;
            simpan_bayarso_cek();
          } catch(e){
            showMsg("Peringatan",data);
          }
          hitung_totbyr();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          $('#btn_simpan_byr').attr('disabled',false);
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      } else {
        simpan_bayarso_cek();
      }
    }
  }
  function simpan_bayarso_cek(){
    $('#btn_simpan_byr').attr('disabled',true);
    SOANo          = id_;
    BSOANo         = $('#ptab2 #no_pem').val();
    BSOTgl         = $('#ptab2 #tanggal_byr').val();
    TBANo          = $('#ptab2 #tipe').val();
    BSODP          = $('#ptab2 #ckdp').is(":checked")?"Y":"N";
    var element    = $("#ptab2 #tipe").find('option:selected'); 
    jenis          = element.attr("data-jns");
    tipe           = $("#ptab2 #tipe option:selected").text();
    ref            = $('#ptab2 #refgiro').val();
    bank           = $('#ptab2 #bank').val();
    byr_rp         = parseFloat($('#ptab2 #bayar_rp').val().replace(/[^0-9-.]/g,''));
    kembali        = parseFloat($('#ptab2 #kembali').val().replace(/[^0-9-.]/g,''));
    biaya_prs      = parseFloat($('#ptab2 #biaya').val().replace(/[^0-9-.]/g,''));
    biaya          = parseFloat($('#ptab2 #biayarp').val().replace(/[^0-9-.]/g,''));
    byr_rp         = isNaN(byr_rp)?0:byr_rp;
    kembali        = isNaN(kembali)?0:kembali;
    biaya          = isNaN(biaya)?0:biaya;
    biaya_prs      = isNaN(biaya_prs)?0:biaya_prs;
    keterangan_byr = $('#ptab2 #ket_byr').val();
    terbyr         = $("#ptab2 #terbayar").val();
    totkbl         = $("#ptab2 #totkembali").val();
    totbyr         = parseFloat(terbyr.replace(/[^0-9-.]/g,'')) - parseFloat(totkbl.replace(/[^0-9-.]/g,''));
    nofp           = $("#ptab2 #nofp").val();
    if (ket_byr=="i") {
      seq_byr++;
    } 
    td_awl = '<tr onclick="read_byr($(this))">';
    td_isi = '<td class="text-center"></td>'+
    '<td class="text-center">'+nofp+'</td>'+
    '<td class="text-center">'+BSOTgl+'</td>'+
    '<td class="text-center" style="display:none">'+BSODP+'</td>'+
    '<td class="text-center">'+
    '<span class="tipe"> '+tipe+' </span>'+
    '<span class="id_tipe" style="display:none;">'+TBANo+'</span>'+
    '<span class="user" style="display:none;"></span>'+
    '<span class="tgl" style="display:none;">'+BSOTgl+'</span>'+
    '<input type="hidden" class="inBSOANo" name="BSOANo[]" value="'+BSOANo+'">'+
    '<input type="hidden" class="inBSOFP" name="BSOFP[]" value="'+nofp+'">'+
    '<input type="hidden" class="inBSOTgl" name="BSOTgl[]" value="'+BSOTgl+'">'+
    '<input type="hidden" class="inTBANo" name="TBANo[]" value="'+TBANo+'">'+
    '<input type="hidden" class="injenis" name="jenis[]" value="'+jenis+'">'+
    '<input type="hidden" class="inBSORefNo" name="BSORefNo[]" value="'+ref+'">'+
    '<input type="hidden" class="inBSOBank" name="BSOBank[]" value="'+bank+'">'+
    '<input type="hidden" class="inBSOKet" name="BSOKet[]" value="'+keterangan_byr+'">'+
    '<input type="hidden" class="inBSORp" name="BSORp[]" value="'+byr_rp+'">'+
    '<input type="hidden" class="inBSOKbl" name="BSOKbl[]" value="'+kembali+'">'+
    '<input type="hidden" class="inBSOBiaya" name="BSOBiaya[]" value="'+biaya+'">'+
    '<input type="hidden" class="inBSODP" name="BSODP[]" value="'+BSODP+'">'+
    '</td>'+
    '<td class="text-center">'+ref+'</td>'+
    '<td class="text-center">'+bank+'</td>'+
    '<td class="text-left">'+keterangan_byr+'</td>'+
    '<td class="text-right">'+rp(byr_rp)+'</td>'+
    '<td class="text-right">'+rp(kembali)+'</td>'+
    // '<td class="text-right">'+rp(biaya_prs)+'</td>'+
    '<td class="text-right">'+rp(biaya)+'</td>'+
    '<td class="text-right text-bold">'+rp(byr_rp + biaya - kembali)+'</td>';
    td_akh = '</tr>';
    if (ket_byr=="i") {
      $("#table_bayarso tbody").append(td_awl+td_isi+td_akh);
    } else if(ket_byr=="u"){
      $("#tab4 #table_bayarso tr.success").html(td_isi);
      ket_byr = "r";
      seq_byr = $("#tab4 #table_bayarso tr").length;
      $("#tab4 #table_bayarso tr.success").removeClass("success");
    }
    urut_seqbyr();
    $('#btn_simpan_byr').attr('disabled',false);
    bayar_close();
    hitung_bayar();
    sis = parseFloat($("#sisa").val().replace(/[^0-9-.]/g,''));
    sis = isNaN(sis)?0:sis;
    if (sis>0 && sis<100) {
      swal({
        title: "Konfirmasi Simpan Sisa",
        text: "Simpan sisa pembayaran sebesar Rp. "+sis+" sebagai SIS?",
        buttons: {
          cancel: "Tidak",
          ya: {
            text: "Ya simpan SIS",
            value: "ya",
          }
        },
      }).then((value) => {
        switch (value) {
          case "ya":
          input_sisa_otomatis();
          break;
        }
      });
    }
  }
  function urut_seqbyr() {
    tr = $("#table_bayarso tbody tr");
    for (var i = 0; i < tr.length; i++) {
      $(tr[i]).find("input.inBSOANo").attr("name","BSOANo["+i+"]");
      $(tr[i]).find("input.inBSOFP").attr("name","BSOFP["+i+"]");
      $(tr[i]).find("input.inBSOTgl").attr("name","BSOTgl["+i+"]");
      $(tr[i]).find("input.inTBANo").attr("name","TBANo["+i+"]");
      $(tr[i]).find("input.injenis").attr("name","jenis["+i+"]");
      $(tr[i]).find("input.inBSORefNo").attr("name","BSORefNo["+i+"]");
      $(tr[i]).find("input.inBSOBank").attr("name","BSOBank["+i+"]");
      $(tr[i]).find("input.inBSOKet").attr("name","BSOKet["+i+"]");
      $(tr[i]).find("input.inBSORp").attr("name","BSORp["+i+"]");
      $(tr[i]).find("input.inBSOKbl").attr("name","BSOKbl["+i+"]");
      $(tr[i]).find("input.inBSOBiaya").attr("name","BSOBiaya["+i+"]");
      $(tr[i]).find("input.inBSODP").attr("name","BSODP["+i+"]");
    }
  }
  function input_sisa_otomatis() {
    bayar_baru();
    $('#ptab2 #tipe').val('0009');
    $('#ptab2 #id_tipe').val('0009');
    $('#ptab2 #bayar_rp').val($("#sisa").val());
    hitung_totbyr();
    simpan_bayarso();
  }
  function read_byr(a){
    ket_byr = "r";
    seq_byr = a[0].rowIndex;
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    no_pem        = $($(tr).find("td")[0]).text();
    nofp          = $($(tr).find("td")[1]).text();
    tgl           = $($(tr).find("td")[2]).text();
    dp            = $($(tr).find("td")[3]).text();
    id_tipe       = $($(tr).find("td .id_tipe")).text();
    refgiro       = $($(tr).find("td")[5]).text();
    bank          = $($(tr).find("td")[6]).text();
    keterangan_byr= $($(tr).find("td")[7]).text();
    bayar_rp      = $($(tr).find("td")[8]).text();
    kembali       = $($(tr).find("td")[9]).text();
    biayaper      = $($(tr).find("td")[10]).text();
    biayarp       = $($(tr).find("td")[10]).text();
    $('#tab4 #no_pem').val(no_pem);
    $('#tab4 #tanggal_byr').val(tgl);
    $('#tab4 #id_tipe').val(id_tipe);
    $('#tab4 #ckdp').val(dp);
    $('#tab4 #tipe').val(id_tipe);
    $('#tab4 #refgiro').val(refgiro);
    $('#tab4 #id_bank').val(bank);
    $('#tab4 #bank').val(bank);
    $('#tab4 #plhbank').val(bank);
    $('#tab4 #ket_byr').val(keterangan_byr);
    $('#tab4 #bayar_rp').val(bayar_rp);
    $('#tab4 #bayar_rp_old').val(bayar_rp);
    $('#tab4 #kembali').val(kembali);
    $('#tab4 #kembali_old').val(kembali);
    $('#tab4 #biaya').val(biayaper);
    $('#tab4 #biayarp').val(biayarp);
    $('#tab4 #nofp').val(nofp);
  }
  function bayar_edit() {
    if ($("#tab4 #bayar_rp").val()=="" || $("#tab4 #bayar_rp").val()=="0") {
      showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
    } else {
      ket_byr = "u";
      $("#tab4 #table_bayarso tr.info").removeClass("info").addClass("success");
      if ($('#tab4 #refgiro').val()!="") {
        $("#tab4 #refgiro").removeAttr("disabled");
      }
      $("#tab4 #id_tipe").removeAttr("disabled");
      $("#tab4 #tipe").removeAttr("disabled");
      $("#tab4 #id_bank").removeAttr("disabled");
      $("#tab4 #bank").removeAttr("disabled");
      $("#tab4 #plhbank").removeAttr("disabled");
      $("#tab4 #ket_byr").removeAttr("disabled");
      $("#tab4 #bayar_rp").removeAttr("disabled");
      $("#tab4 #nofp").removeAttr("disabled");
      $("#tab4 #biaya").removeAttr("disabled");
      $("#tab4 #tanggal_byr").removeAttr("disabled");
      $("#tab4 #btn_baru_byr").attr("disabled",true);
      $("#tab4 #btn_edit_byr").attr("disabled",true);
      $("#tab4 #btn_hapus_byr").attr("disabled",true);
      $("#tab4 #btn_simpan_byr").removeAttr("disabled");
      $("#tab4 #btn_close_byr").removeAttr("disabled");
      $("#tab4 #ckdp").removeAttr("disabled");
    }
  }
  function bayar_hapus() {
    if (<?php echo cek_akses('delbso')?"1":"0"; ?>==0 && <?php echo $button ?>=="Update") {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if ($("#tab4 #bayar_rp").val()=="" || $("#tab4 #bayar_rp").val()=="0") {
        showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
      } else {
        swal({
          title: "Konfirmasi Hapus Pembayaran",
          text: "Yakin hapus pembayaran "+$("#tab4 #tipe option:selected").text()+" Rp. "+$("#tab4 #bayar_rp").val()+"?",
          buttons: {
            cancel: "Tidak",
            ya: {
              text: "Ya Hapus",
              value: "ya",
            }
          },
        })
        .then((value) => {
          switch (value) {
            case "ya":
            $("#tab4 #table_bayarso tr.info").remove();
            urut_seqbyr();
            bayar_close();
            hitung_bayar();
            break;
          }
        });
      }
    }
  }
  function bayar_close() {
    ket_byr = "r";
    $(".form-group").removeClass("has-error");
    $("#tab4 #no_pem").val("");
    $("#tab4 #refgiro").attr("disabled",true).val("");
    $("#tab4 #kembali").val("");
    $("#tab4 #biayarp").val("");
    $("#tab4 #id_tipe").attr("disabled",true).val("");
    $("#tab4 #tipe").attr("disabled",true).val("");
    $("#tab4 #id_bank").attr("disabled",true).val("");
    $("#tab4 #bank").attr("disabled",true).val("");
    $("#tab4 #plhbank").attr("disabled",true).val("");
    $("#tab4 #ket_byr").attr("disabled",true).val("");
    $("#tab4 #bayar_rp").attr("disabled",true).val("");
    $("#tab4 #nofp").attr("disabled",true).val("");
    $("#tab4 #biaya").attr("disabled",true).val("");
    $("#tab4 #tanggal_byr").attr("disabled",true);
    $("#tab4 #tempo").attr("disabled",true).val("");
    $("#tab4 #btn_baru_byr").removeAttr("disabled");
    $("#tab4 #btn_edit_byr").removeAttr("disabled");
    $("#tab4 #btn_hapus_byr").removeAttr("disabled");
    $("#tab4 #btn_simpan_byr").attr("disabled",true);
    $("#tab4 #btn_close_byr").attr("disabled",true);
    $('#tab4 #table_bayarso tr').removeClass("info").removeClass("success");
    $("#tab4 #ckdp").attr("disabled",true);
  }
  function reset_byr() {
    $('#tab4 #terbayar').val('0');
    $('#tab4 #totkembali').val('0');
    $('#tab4 #sisa').val('0');
    $('#tab4 #tempo').val('');
    $('#tab4 #id_tipe').val('');
    $('#tab4 #tipe').val('');
    $('#tab4 #refgiro').val('');
    $('#tab4 #id_bank').val('');
    $('#tab4 #bank').val('');
    $('#tab4 #plhbank').val('');
    $('#tab4 #ket_byr').val('');
    $('#tab4 #bayar_rp').val('');
    $('#tab4 #bayar_rp_old').val('');
    $('#tab4 #kembali').val('');
    $('#tab4 #kembali_old').val('');
    $('#tab4 #biayarp').val('');
    $('#tab4 #pesan').text('');
    $('#tab4 #biaya').text('');
  }
  function cari_ref(e) {
    if(e.keyCode === 13){
      id = $("#tab4 #refgiro").val();
      tipe = $("#tab4 #tipe option:selected").text();
      url = "";
      if (tipe.trim()=="VOC") {
        url = "so/cari_voc";
      } else if(tipe.trim()=="GIR") {
        url = "so/cari_gir";
      } else if(tipe.trim()=="TRF") {
        url = "so/cari_trf";
      } else if(tipe.trim()=="RET") {
        url = "so/cari_ret";
      }
      $.ajax({
        url: site+url,
        type: "post",
        data: {
          'REFID':id
        }
      })
      .done(function (data){
        try{
          data = JSON.parse(data);
          $("#tab4 #id_bank").val(data.idbank);
          $("#tab4 #bank").val(data.bank);
          $("#tab4 #plhbank").val(data.bank);
          $("#tab4 #bayar_rp").val(data.saldo);
          $("#tab4 #tempo").val(data.tgltempo);
          $("#tab4 #ket_byr").val(data.ket);
        } catch(e){
          showMsg("Peringatan",data);
          $("#tab4 #id_bank").val("");
          $("#tab4 #bank").val("");
          $("#tab4 #plhbank").val("");
          $("#tab4 #bayar_rp").val("");
          $("#tab4 #tempo").val("");
          $("#tab4 #ket_byr").val("");
        }
        hitung_totbyr();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
  function set_ref(a) {
    a = $("#tab4 #tipe option:selected").text();
    $("#tab4 #bayar_rp").removeAttr("readonly");
    if (a.trim()=="VOC") {
      $("#refgiro").removeAttr("disabled");
      $("#refgiro").focus();
    } else if(a.trim()=="GIR") {
      $("#refgiro").removeAttr("disabled");
      $("#refgiro").focus();
    } else if(a.trim()=="TRF") {
      $("#refgiro").removeAttr("disabled");
      $("#refgiro").focus();
    } else if(a.trim()=="RET") {
      $("#refgiro").removeAttr("disabled");
      $("#refgiro").focus();
      $("#tab4 #bayar_rp").attr("readonly",true);
    }else {
      $("#refgiro").attr("disabled",true);
    }
    $("#refgiro").val("");
  }
  function hitung_bayar(){
    hitung_totbyr();
    tr       = $("#table_bayarso tr");
    potongan = parseFloat($("#potongan").val().replace(/[^0-9-.]/g,''));
    valueso = parseFloat($("#SOValue").val().replace(/[^0-9-.]/g,''));
    total_neto = parseFloat($("#total_neto").val().replace(/[^0-9-.]/g,''));

    total = total_neto > 0 ? total_neto : valueso;
    
    totbayar = 0;
    kbl      = 0;
    for(i=0; i<tr.length; i++){
      td_bayar = $($(tr[i]).find('td')[8]);
      td_bayar = parseFloat($(td_bayar).text().replace(/[^0-9-.]/g,''));
      totbayar += isNaN(td_bayar)?0:td_bayar;
      td_kbl = $($(tr[i]).find('td')[9]);
      td_kbl = parseFloat($(td_kbl).text().replace(/[^0-9-.]/g,''));
      kbl += isNaN(td_kbl)?0:td_kbl;
    }
    $("#terbayar").val(parseFloat(totbayar).toLocaleString(locale, {minimumFractionDigits: 2}));
    $("#totkembali").val(parseFloat(kbl).toLocaleString(locale, {minimumFractionDigits: 2}));
    if (kbl < 0.00 || kbl == 0.00) {
      sisa = (total-(totbayar-kbl));
      sisa = isNaN(sisa)?0:sisa;
      $("#sisa").val(parseFloat(sisa).toLocaleString(locale, {minimumFractionDigits: 2}));
    }else{
      $("#sisa").val('0.00');
    }
  }
  function tag_promo(){
    $("#modal_cari_tagpromo").modal("show");
  }
  function pilih(tr) {
    td = $(tr).find('td');
    TgANo = $(td[2]).text();
    TgNm = $(td[3]).text();
    td_isi = '<tr><td width="60">'+
    '<a href="javascript:void(0);" title="Hapus Tag SO" onclick="hapus_tagpromo($(this))"'+
    'class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a>\n'+
    '<a href="<?php echo site_url('tagpromo'); ?>?q='+TgANo+'" '+
    'class="btn btn-default btn-xs" target="_blank"><i class="fa fa-link"></i></a>'+
    '<input type="hidden" class="inTag" name="TgANo[]" value="'+TgANo+'">'+
    '</td><td>'+TgNm+'</td></tr>';
    $("#data_tag tbody").append(td_isi);
    urut_seqtag();
  };
  function hapus_tagpromo(a) {
    tr = $(a).closest('tr');
    $(tr).remove();
    urut_seqtag();
  }
  function urut_seqtag() {
    tr = $("#data_tag tbody tr");
    for (var i = 0; i < tr.length; i++) {
      $(tr[i]).find("input.inTag").attr("name","TgANo["+i+"]");
    }
  }
  // var input = document.getElementById("refsq");
  // input.addEventListener("keyup", function(event) {
  //   if (event.keyCode === 13) {
  //     event.preventDefault();
  //     getsq();
  //   }
  // });
  function getsq() {
    sq = $("#refsq").val();
    $.ajax({
      url: site+"so/get_sq",
      type: "post",
      data: {
        'sq':sq
      }
    })
    .done(function (data){
      if (data!="") {
        row = JSON.parse(data);
        $('#refsq').val(row.id);
        $('#csno').val(row.csno);
        $('#csnm').val(row.csnm);
        $('#CsMbNo').val(row.CsMbNo);
        $('#CsMbNm').val(row.CsMbNm);
        $('#so_alamat').val(row.CsAlmt);
        $('#SOKet').val(row.SOKet);
        $('#SaANo').val(row.SaANo);
        $('#SaNm').val(row.SaNm);
        $('#SOValue').val(row.SOValue);
        hitungGrandTotal();
        if (row.SOFP=='Y') {
          $('#sofpY').prop('checked',true);
        } else {
          $('#sofpN').prop('checked',true);
        }
        tampil_produk_sq();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  var sq_scaned = [];
  $('#refsq').autocomplete({
    serviceUrl: site+'so/cari_sq',
    autoSelectFirst:true,
    onSelect: function (data){
      if (data.SOSMBK=='Y') {
        console.log(data);
        showMsg("Peringatan","SQ <b>"+data.id+"</b> Khusus Sembako, Hanya Untuk Transaksi POS");
      } else {
        if (!sq_scaned.includes(data.id)) {
          $('#refsq').val(''+data.id);
          $('#csno').val(''+data.csno);
          $('#csnm').val(''+data.csnm);
          $('#CsMbNo').val(''+data.CsMbNo);
          $('#CsMbNm').val(''+data.CsMbNm);
          $('#so_alamat').val(''+data.CsAlmt);
          if ($('#SOKet').val().trim()!='') {
            $('#SOKet').val($('#SOKet').val()+', '+data.SOKet);
          } else {
            $('#SOKet').val(data.SOKet);
          }
          $('#SaANo').val(''+data.SaANo);
          $('#SaNm').val(''+data.SaNm);
          $('#SOValue').val(''+data.SOValue);
          hitungGrandTotal();
          // if (data.SOFP=='Y') {
          //   $('#sofpY').prop('checked',true);
          // } else {
          //   $('#sofpN').prop('checked',true);
          // }
          tampil_produk_sq();
        } else {
          showMsg("Peringatan","Nomor SQ "+data.id+" sudah di inputkan");
          $("#refsq").val("");
        }
      }
    }
  });
  function tampil_produk_sq() {
    SOANo = $('#refsq').val();
    so = $('#SOANo').val();
    maxseq = get_maxseq()+1;
    $.ajax({
      url: site+"so/get_produk_sq",
      type: "post",
      data: {'SOANo':SOANo, 'so':so,'seq':maxseq,'aksi':'<?= $button ?>'}
    })
    .done(function (data){
      if (!sq_scaned.includes(SOANo)) {
        $("#tbl_produk tbody").append(data);
        sq_scaned.push(SOANo);
        hitung_total_so();
        hitung_totbyr();
        hitung_bayar();
        hitung_point();
        urut_seq();
        $(".edt").hide();
        $(".sp").show();
      } else {
        showMsg("Peringatan","Nomor SQ "+SOANo+" sudah di inputkan");
        $("#refsq").val("");
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus +"\n" + jqXHR.responseText, errorThrown);
    });
  }
  function valid(paren) {
    input = $(paren).find("input.required");
    $(input).closest("div").find(".msg").removeClass("text-danger");
    $(input).closest("div").find(".msg").text("");
    is_valid = true;
    for (var i = 0; i < input.length; i++) {
      if ($(input[i]).val()=='') {
        $(input[i]).closest("div").find(".msg").text("wajib diisi");
        $(input[i]).closest("div").find(".msg").addClass("text-danger");
        is_valid = false;
      }
      if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
        if (parseFloat($(input[i]).val())<=0) {
          $(input[i]).closest("div").find(".msg").text("Harus lebih besar dari 0");
          $(input[i]).closest("div").find(".msg").addClass("text-danger");
          is_valid = false;
        }
      }
    } 
    return is_valid;
  }
  function tampil_pd() {
    SOANo = $('#SOANo').val();
    $.ajax({
      url: site+"so/get_produk_so/<?php echo $button ?>",
      type: "post",
      data: {'SOANo':SOANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      $(".sp").show();
      hitung_total_so();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }
  function cari_produk(){
    $.ajax({
      url: site+"so/tblcari_produk",
      type: "post",
      data : {}
    })
    .done(function (data){
      $("#tblcari_produk tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
    });
    $('#modalcaripd').modal('show');
  }
    //pembayaran
    function tampil_byr() {
      SOANo = $('#SOANo').val();
      $.ajax({
        url: site+"so/get_detbayar",
        type: "post",
        data: {'SOANo':SOANo},
        beforeSend: function() {
          loading = "<tr><td colspan='11' class='text-center'><i class='fa fa-spinner fa-spin fa-2x'></i> Loading...</td></tr>";
          $("#table_bayarso tbody").html(loading);
        }
      })
      .done(function (data){
        $("#table_bayarso tbody").html(data);
        hitung_bayar();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  //produk
  function promo_link(a){
    pdno = $($(a).closest('tr').find("td")[3]).text();
    $.ajax({
      url: site+"so/promo_link",
      type: "post",
      data: {'pdno':pdno}
    })
    .done(function (data){
      $('#modal_promo').modal('show');
      $('#modal_promo #table_promo tbody').html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }
  function hitung_totbyr(){
    byr = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
    byr = isNaN(byr)?0:byr;
    b = $("#bayar_rp").val();
    if (b.substr(b.length - 1)!=".") {
      if ((byr % 1)<0) {
        $("#bayar_rp").val(byr.toLocaleString(locale, {minimumFractionDigits: 2}));
      } else {
        $("#bayar_rp").val(byr.toLocaleString(locale, {minimumFractionDigits: 0}));
      }
    }
    total    = parseFloat($("#SOValue").val().replace(/[^0-9-.]/g,''));
    terbayar = parseFloat($("#terbayar").val().replace(/[^0-9-.]/g,''));
    tot      = parseFloat($("#sisa").val().replace(/[^0-9-.]/g,''));
    byr      = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
    byr_old  = parseFloat($("#bayar_rp_old").val().replace(/[^0-9-.]/g,''));
    kbl_old  = parseFloat($("#kembali_old").val().replace(/[^0-9-.]/g,''));
    tot      = isNaN(tot)?0:tot;
    byr      = isNaN(byr)?0:byr;
    byr_old  = isNaN(byr_old)?0:byr_old;
    kbl_old  = isNaN(kbl_old)?0:kbl_old;
    t        = byr-tot-(byr_old+kbl_old);
    if (t>0) {
      sis = t % 50;
      if (sis>0) {
        t = t + (50-sis);
      }
    }else if(t>total){
      t = byr-total;
    }else{
      t = '0';
    }
    $('#kembali').val(parseFloat(Math.round(t)).toLocaleString(locale, {minimumFractionDigits: 2}));
  }
  function ubah_cus(no){
    CsNm = $('#csnm').val();
    CsAlmt = $('#so_alamat').val();
    CsMbNm = $('#CsMbNm').val();
    CsMbNo = $('#CsMbNo').val();
    if (no!="") {
      $.ajax({
        url: site+"so/ubah_cus",
        type: "post",
        data: {'no':no, 'CsNm':CsNm, 'CsAlmt':CsAlmt,'CsMbNo':CsMbNo,'CsMbNm':CsMbNm }
      })
      .done(function (data){
        alert('Data Customer Telah di Update');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      });
    }
  }
  function hitung_point(){
    row = $('#tbl_produk tbody>tr');
    totpoin =0;
    for (var i = 0; i < row.length; i++) {
      hbeli = $($(row[i]).find("td>.hbeli")).text();
      hbeli = parseFloat(hbeli.replace(/[^0-9-.]/g,''));
      hjk = $($(row[i]).find("td>.hjk")).text();
      hjk = parseFloat(hjk.replace(/[^0-9-.]/g,''));
      qty = $($(row[i]).find("td>.inDSOQty")).val();
      if (hjk>hbeli) {
        totpoin += hjk*qty;
      }
    }
    if (totpoin>=100000) {
      point = (totpoin/100000);
    }else{
      point =0;
    }
    $("#totpoint").val(Math.floor(point));
  }
  function gotoref() {
    tipe = $("#tab4 #tipe option:selected").data('jns');
    refno = encodeURI($('#refgiro').val());
    url = "";
    if (tipe.trim()=="V") {
      url = "voucer?q="+refno;
    } else if(tipe.trim()=="G") {
      url = "giro_masuk?q="+refno;
    } else if(tipe.trim()=="T") {
      url = "transfer_masuk?q="+refno;
    } else if(tipe.trim()=="R") {
      url = "rj?q="+refno;
    }
    if (url!="" && refno.trim()!="") {
      javascript:window.open('<?php echo base_url() ?>'+url,'_blank');
    }
  }
</script>
