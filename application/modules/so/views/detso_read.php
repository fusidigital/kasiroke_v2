<div class="box box-danger">
  <div class="box-header with-border " style="background: #f9f9f9;box-shadow: 0px 3px 9px -5px #000;">
    <div class="row" style="margin: 0">
      <div class="col-md-6">
        <?php if ($SOPrint>1): ?>
          <small style="font-size:13px;">Cetakan Ke-<?php echo $SOPrint; ?></small>
        <?php endif ?>
        <input type="hidden" name="SOPrint" id="SOPrint" value="<?php echo $SOPrint; ?>">
        <span class="text-success" id="promo"></span>
        <span class="text-danger" id="msg_pd"></span>
        <label id="fp" class="badge pull-right bg-danger" style="background: #cd201f;
        font-size: 18pt;
        padding: 11px;
        display: none;">FP</label>
      </div>
      <div class="col-md-6">
        <div class="input-group">
          <span class="input-group-addon bg-blue text-bold" style="border: 0">Total Rp</span>
          <input value="<?php echo $SOValue==0?'0':$SOValue; ?>" type="text" readonly name="SOValue" id="SOValue" class="form-control input-lg currency text-right bg-blue text-bold" style="border: 0">
        </div>
      </div>
    </div>

    <div class="row" style="margin: 0; margin-top: 15px;">
      <div class="form-horizontal">
        <div class="form-group">
          <label class="col-sm-1 control-label text-left">NO Transaksi</label>
          <div class="col-sm-2">
            <input type="text" class="form-control input-sm" readonly name="inv" id="inv" placeholder="Nomor SO" value="<?php echo $inv ?>" />
          </div>

          <label class="col-sm-1 control-label text-left">ID</label>
          <div class="col-sm-2">
            <input type="text" class="form-control input-sm" readonly name="SOANo" id="SOANo" value="<?php echo $SOANo ?>" />
          </div>
          <label class="col-sm-1 control-label text-left">Tanggal</label>
          <div class="col-sm-2">
            <input type="text" class="form-control input-sm" readonly name="SOTgl" id="SOTgl" value="<?php echo tgl($SOTgl) ?>" />
          </div>
        </div>
      </div>
    </div>

  </div>

  <div class="box-body">

    <!-- tabs -->

    <div class="nav-tabs-custom" id="so_tab" style="margin-bottom: 0">
      <ul class="nav nav-tabs">
        <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
        <li><a href="#tabproduk" data-toggle="tab" aria-expanded="false">Produk</a></li>
        <li><a onclick="ambil_total()" href="#tab2" data-toggle="tab" aria-expanded="false">Total</a></li>
        <li><a onclick="reset_byr()" href="#tab4" data-toggle="tab" aria-expanded="false">Pembayaran Piutang</a></li>
        <li><a href="#tag_promo" data-toggle="tab" aria-expanded="false">Tag Promo</a></li>
        <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
      </ul>
      <div class="tab-content" style="border: 1px solid #ddd">
        <!-- /.tab-pane -->
        <div class="tab-pane active" id="tab1">
          <div class="form-horizontal">
            <div class="form-group">
              <label class="control-label col-sm-2 text-left">Request Faktur Pajak</label>
              <div class="col-sm-4">
                <label class="radio-inline">
                  <input type="radio" name="SOFP" value="Y" <?php echo $SOFP=="Y"?"checked":""; ?> disabled>Ya
                </label>
                <label class="radio-inline">
                  <input type="radio" name="SOFP" value="N" <?php echo $SOFP=="Y"?"":"checked"; ?> disabled>Tidak
                </label>
              </div>
            </div>

            <div class="form-group">
              <label class="control-label col-sm-2 text-left">Keterangan <?php echo form_error('SOKet') ?></label>
              <div class="col-sm-4">
                <textarea readonly class="form-control input-sm" name="SOKet" id="SOKet" rows="3"><?php echo $SOKet; ?></textarea>
              </div>
            </div>

            <div class="form-group">
              <div class="col-sm-6"><hr style="margin: 5px 0;"></div>
            </div>

            <div class="form-group">
              <label class="control-label col-sm-2 text-left">Kartu Member</label>
              <div class="col-sm-4">
                <div class="input-group" style="width:100%">
                  <div class="input-group-btn" style="width:130px">
                    <input readonly type="text" name="CsMbNo" id="CsMbNo" class="form-control input-sm" value="<?php echo $CsMbNo ?>">
                  </div>
                  <input readonly type="text" name="CsMbNm" id="CsMbNm" class="form-control input-sm" value="<?php echo $CsMbNm ?>">
                  <div class="input-group-btn">
                  </div>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="control-label col-sm-2 text-left">Customer</label>
              <div class="col-sm-4">
                <div class="input-group" style="width:100%">
                  <div class="input-group-btn" style="width:80px">
                    <input readonly required type="text" name="csno" id="csno" class="form-control input-sm" value="<?php echo $CsANo ?>">
                  </div>
                  <input readonly type="text" name="csnm" id="csnm" class="form-control input-sm" value="<?php echo $SOCsNm ?>">
                  <input readonly type="hidden" name="limit" id="limit" class="form-control" value="<?php echo $CsLimit ?>">
                  <input readonly type="hidden" name="stts_limit" id="stts_limit" class="form-control" value="N">
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen/read") ?>/'+$('#csno').val(),'_blank');" class="btn btn-sm btn-default" title="Link Customer"><i class="fa fa-plus-circle-text"></i></button>
                  </div>
                </div>
                <!-- <p>Tekan Tombol + Untuk Edit data Customer</p> -->
              </div>
              <p id="pesancus"></p>
            </div>

            <div class="form-group">
              <label class="control-label col-sm-2 text-left">Alamat</label>
              <div class="col-sm-4">
                <textarea readonly class="form-control input-sm" name="so_alamat" id="so_alamat" rows="5"><?php echo $SOAlmt ?></textarea>
              </div>
            </div>

            <?php if(!empty($CsTempo)) { ?>
              <div class="form-group">
                <label class="control-label col-sm-2 text-left">Tanggal Jatuh Tempo</label>
                <div class="col-sm-4">
                  <input readonly type="text" name="CsTempo" id="CsTempo" class="form-control input-sm" value="<?=$CsTempo?>">
                </div>
              </div>
            <?php } ?>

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
         <button type="button" disabled class="btn btn-default btn-block btn-sm" title="Tambah Detail"><i class="fa fa-plus-circle "></i></button>
         <button type="button" disabled class="btn btn-success btn-block btn-sm" title="OK"><i class="fa fa-check "></i></button>
       </div>

       <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">
         <div class="col-sm-12 bg-gray" style="padding: 10px;margin-bottom: 5px;">
          <button type="button" onclick="edit_()" class="btn btn-default btn-sm" title="Edit"><i class="fa fa-pencil"></i> Edit</button>
          <button id="btnSave" disabled type="button" onclick="updateHarga()" class="btn btn-success btn-sm" title="OK"><i class="fa fa-check"></i> Simpan</button>

        </div>  

        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>Produk : </strong></span>
            <input style="width: 15%" type="search" readonly class="form-control input-sm required" name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit"/>
            <input style="width: 45%" type="search" readonly class="form-control input-sm required" name="namaproduk" id="namaproduk" />
            <input style="width: 20%" type="search" readonly class="form-control input-sm" name="merk" id="merk" />
            <input style="width: 20%" type="search" readonly class="form-control input-sm" name="satuan" id="satuan" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>

        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>QTY : </strong></span>
            <input placeholder="Qty" readonly type="text" class="form-control input-sm required enter" name="qty" id="qty"/>

            <span class="input-group-addon"><strong>Seri : </strong></span>
            <input type="text" readonly class="form-control input-sm" name="seri" id="seri" style="width: 130px">

            <span class="input-group-addon"><strong>Harga Rp : </strong></span>
            <input type="text" name="hjk" readonly id="hjk" style="width: 130px" class="form-control input-sm currency text-right required" value="0">
            <input type="hidden" name="hjkmin" id="hjkmin" value="0">
            <input type="hidden" name="hjknet" id="hjknet" value="0">
            <input type="hidden" name="hpp" id="hpp" value="0">
            <input type="hidden" name="pdfml" id="pdfml" value="N">
            <input type="hidden" name="qtykirim" id="qtykirim" value="0">
            <input type="hidden" name="qtyrj" id="qtyrj" value="0">
            <input type="hidden" name="inseq" id="inseq" value="0">

            <span class="input-group-addon"><strong>Disc. : </strong></span>
            <input type="number" max="100" name="dis1" readonly id="dis1" class="form-control input-sm" value="0">
            <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
            <input type="number" max="100" name="dis2" readonly id="dis2" class="form-control input-sm" value="0">
            <span class="input-group-addon" style="background: #eeeeee;border: none;">% +</span>
            <input type="number" max="100" name="dis3" readonly id="dis3" class="form-control input-sm" value="0">
            <span class="input-group-addon" style="background: #eeeeee;border: none;">% + Rp</span>
            <input type="text" name="disrp" readonly id="disrp" class="form-control input-sm currency" value="0">

          </div>
        </div>

        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><strong>Sales : </strong></span>
            <input style="width: 30%" readonly type="search" class="form-control input-sm required" name="SaANo" id="SaANo" readonly/>
            <input style="width: 70%" readonly type="search" class="form-control input-sm required" name="SaNm" id="SaNm" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#SaANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales" style="border-left: none;border-top-left-radius: 0;border-bottom-left-radius: 0;"><i class="fa fa-link"></i></button>
            </div>
            <span class="input-group-addon"><strong>Pricelist Rp : </strong></span>
            <input type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">

            <span class="input-group-addon"><strong>Nett Rp : </strong></span>
            <input type="text" name="nett" id="nett" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
            <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>
            <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">
          </div>
        </div>
      </div>

      <div class="table-responsive" style="margin-top:15px;">
        <table class="table table-bordered table-striped" id="tbl_produk">
          <thead>
            <tr id="bg-tabel">
              <th class="text-center">No</th>
              <th class="text-center">Sales</th>
              <th class="text-center">FML</th>
              <th class="text-center">Kode Produk</th>
              <th class="text-center">Nama Produk</th>
              <th class="text-center">Merk</th>
              <th class="text-center">Satuan</th>
              <th class="text-center">Seri</th>
              <th class="text-center">%1</th>
              <th class="text-center">%2</th>
              <th class="text-center">%3</th>
              <th class="text-center">Disc Rp</th>
              <th class="text-center">Nett</th>
              <th class="text-center">Qty</th>
              <?php if ($button=="Update") {  ?>
                <th class="text-center">Qty Kirim</th>
                <th class="text-center">Qty Retur</th>
              <?php } ?>
              <th class="text-center">Total</th>
              <th nowrap class="text-center">Kiriman</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>

    <!-- tab 2 -->
    <div class="tab-pane" id="tab2">
      <div class="form-horizontal">
        <div class="form-group">
          <label class="col-sm-offset-6 col-sm-3 control-label ">Total :</label>
          <div class="col-sm-3">
            <input readonly type="text" class="form-control text-right input-md bg-blue currency" name="totoprod" id="totoprod" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-offset-6 col-sm-3 control-label ">Nilai Terkirim :</label>
          <div class="col-sm-3">
            <input readonly type="text" class="form-control text-right input-md bg-blue currency" name="totkirim" id="totkirim" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-offset-6 col-sm-3 control-label ">Nilai Belum Terkirim :</label>
          <div class="col-sm-3">
            <input readonly type="text" class="form-control text-right input-md bg-blue currency" name="tot_blmkirim" id="tot_blmkirim" />
          </div>
        </div>
        <div class="form-group" style="display:none;">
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
      <button id="btn_new_tagpromo" disabled class="btn btn-primary" title="Tambah Tag Promo" >
        <i class="fa fa-plus-circle"></i>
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
              <td width="30">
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
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("delivery") ?>?q='+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-plus-circle-text fa-fw"></i> DO / Delivery Order</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="sc_create_do()"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-plus-circle-text fa-fw"></i> Buat Baru : DO / Delivery Order</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefso") ?>?q='+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-plus-circle-text fa-fw"></i> PO ref. SO</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefso/create") ?>/'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-plus-circle-text fa-fw"></i> Buat Baru : PO ref. SO</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefsokonsi") ?>?q='+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-plus-circle-text fa-fw"></i> PO ref. SO .</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefsokonsi/create") ?>/'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-plus-circle-text fa-fw"></i> Buat Baru : PO ref. SO .</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("rj?q=") ?>'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-plus-circle-text fa-fw"></i> RJ / Retur Jual</button>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("rj/create") ?>/'+$('#SOANo').val().replace('/','_'),'_blank');"><i class="fa fa-question" aria-hidden="true"></i><i class="fa fa-plus-circle-text fa-fw"></i> Buat Baru : RJ / Retur Jual</button>
      </div>
    </div>
  </div>

</div>
<!-- tab3 -->
<div class="tab-pane" id="tab4">
  <label class="text-red" id="pesan"></label>
  <div class="col-sm-12 bg-gray text-left" style="padding: 5px;margin-bottom: 5px;">
    <div class="col-sm-6">
     <button type="button" id="btn_baru_byr" class="btn btn-sm btn-default" onclick="bayar_baru()" title="Tambah Baru "><i class="fa fa-plus"></i></button>
     <button type="button" id="btn_edit_byr" class="btn btn-sm btn-default" onclick="bayar_edit()" title="Edit Pembayaran"><i class="fa fa-pencil "></i></button>
     <button type="button" id="btn_hapus_byr" class="btn btn-sm btn-danger" onclick="bayar_hapus()" title="Hapus Pembayaran"><i class="fa fa-trash-o "></i></button>
     <button type="button" id="btn_simpan_byr" class="btn btn-sm btn-info" onclick="simpan_bayarso()" title="Simpan Bayar"><i class="fa fa-check "></i></button>

     <button type="button" id="btn_close_byr" class="btn btn-sm btn-danger" disabled onclick="bayar_close()" title="Batal"><i class="fa fa-close "></i></button>

     <button type="button" id="btn_edit_faktur_bayar" class="btn btn-default btn-sm" title="Ubah Data Faktur" onclick="edit_faktur_bayar()"><i class="fa fa-pencil-square-o "></i></button>

   </div>
 </div> 
 <div class="col-sm-4 form-horizontal">
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">No</label>
    <div class="col-sm-9">
      <input disabled  type="text" class="form-control input-sm required" name="no_pem" id="no_pem" />
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">Tipe</label>
    <div class="col-sm-9">
      <input disabled type="hidden" name="id_tipe" id="id_tipe">
      <!-- <div class="input-group" > -->
        <span class="input-group-addon" style="display: none">
          <label style="margin: 0;">
            <input type="checkbox" name="ckdp" id="ckdp" disabled value="Y" aria-label="DP"> DP
          </label>
        </span>
        <select class="form-control input-sm required" disabled name="tipe" id="tipe" onchange="set_ref($(this).val())" onclick="$('#id_tipe').val(this.value)" >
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
        <input disabled type="text" maxlength="20" class="form-control input-sm required" onkeydown="cari_ref(event)" name="refgiro" id="refgiro" placeholder="" />
        <div class="input-group-btn">
          <button type="button" onclick="goto_ref()" class="btn btn-sm btn-default" title="Link"><i class="fa fa-plus-circle-text"></i></button>
        </div>
      </div>
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-5 text-left">Jatuh Tempo</label>
    <div class="col-sm-7">
      <input disabled type="text" class="form-control input-sm" name="tempo" id="tempo" />
    </div>
  </div>
</div>

<div class="col-sm-4 form-horizontal">
  <div class="form-group">
    <label class="control-label col-sm-6">Terbayar Rp :</label>
    <div class="col-sm-6">
      <input readonly  type="text" class="form-control text-right currency input-sm bg-blue" name="terbayar" id="terbayar" />
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-6">Kembali Rp :</label>
    <div class="col-sm-6">
      <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="totkembali" id="totkembali" />
    </div>
  </div>

  <div class="form-group">
    <label class="control-label col-sm-6">Sisa Rp :</label>
    <div class="col-sm-6">
      <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="sisa" id="sisa" />
      <input type="hidden" id="sisa_temp" />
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
      <input readonly type="text" class="form-control text-right currency input-sm" name="potongan" id="potongan" value="<?= rp($potongan) ?>" />
    </div>
  </div>
  <div class="form-group">
    <label class="control-label col-sm-6">Grand Total :</label>
    <div class="col-sm-6">
      <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="total_neto" id="total_neto" value="<?= rp($total_neto) ?>" />
    </div>
  </div>

</div>

<div class="col-sm-4 form-horizontal">
  <div class="form-group">
    <label class="col-sm-3 control-label text-left">Bayar</label>
    <div class="col-sm-9">
      <input autocomplete="off" disabled type="text" onkeyup="hitung_totbyr()" onchange="hitung_totbyr()" class="form-control text-right input-lg currency" name="bayar_rp" id="bayar_rp" value="0" />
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
<div class="col-sm-4">
  <span id="akses_user" class="pull-right"></span>
</div>
<div class="table-responsive" style="margin-top:15px;">
  <table class="table table-bordered" id="table_bayarso">
    <thead>
      <tr id="grad">
        <th class="text-center">No. Pembayaran</th>
        <th class="text-center">No. FP</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center" style="display: none;">DP</th>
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
      <tr><td class="bg-red text-center" colspan="12"><i class="fa fa-warning"></i> <strong>Belum ada data pembayaran</strong></td></tr>
    </tbody>
  </table>
</div>

</div>
<!-- tab 4 -->
</div>
</div>
<!-- tab -->

</div>
<div class="box-footer">
  <b>Akses Terakhir : <?php echo $user ?> Pada : <?php echo $tgl ?></b>
</div>
</div>
<!-- end box -->

<div class="modal fade" id="kfrhapus_bayar" tabindex="-1" role="dialog" aria-labelledby="kfrhapus_bayar">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Konfirmasi Hapus Pembayaran</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus Pembayaran dengan nomor <strong><span id="hps_byr"></span></strong> senilai Rp <strong id="hps_nilai"></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btnhapus" value="" onclick="bayar_hapus_do()" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="kfm_simpansisa" tabindex="-1" role="dialog" aria-labelledby="kfm_simpansisa">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Konfirmasi Simpan Sisa</h4>
      </div>
      <div class="modal-body">
        <p>Simpan sisa pembayaran sebesar Rp. <strong><span id="sis_nilai"></span></strong> sebagai SIS?</p>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Tidak</button>
          <button type="button" id="btnhapus" value="" onclick="input_sisa_otomatis()" class="btn btn-success"><i class="fa fa-check"></i> Ya simpan SIS</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript'>

  function edit_() {
    if (<?php echo cek_akses('so-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if ($('#PdANo').val()=="") {
        showMsg("Peringatan","Pilih item dahulu");
      }else{
        $('#btnSave').prop('disabled', false);
        $('#hjk').prop('readonly', false);
        $('#qty').prop('readonly', false);
        $('#SaNm').prop('readonly', false);
        $('#hjk').focus();
      }
    }
  }

  $('#SaNm').autocomplete({
    serviceUrl: site+'sales/cari',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#SaANo').val(''+data.id);
      $('#SaNm').val(''+data.nama);
    }
  });

  function updateHarga(){
    if (<?php echo cek_akses('so-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      let hjk     = $('#hjk').val();
      let noso    = $('#SOANo').val();
      let produk  = $('#produk').val();
      let seq     = $('#inseq').val();
      let qty     = $('#qty').val();
      let SaANo     = $('#SaANo').val();

      $.ajax({
        url: "<?= base_url('so/update_harga'); ?>",
        type: "POST",
        dataType: "json",
        data: {
          hjk: hjk,
          noso: noso,
          qty: qty,
          produk: produk,
          SaANo: SaANo,
          seq: seq
        },
        success: function(res){

          if(res.status == 'success'){
            alert('Harga berhasil diupdate');
            $('#btnSave').prop('disabled', true);

          } else {
            alert(res.message);
          }
          reset_pd();
        },
        error: function(xhr){
          console.log(xhr.responseText);
          alert('Terjadi error 500');
        }
      });
    }
  }

  $("input.date").datepicker({
   format: 'dd/mm/yyyy',
   autoclose: true,
   forceParse: true,
   Default: true,
   pickDate: true,
   todayHighlight: true,
 });

  var site   = "<?php echo site_url();?>";
  var locale = "en-US";
  $(function() {
    $(window).keydown(function(e) {
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName != "button"){
          console.log($(e.target).context.localName);
          e.preventDefault();
          return false;
        }
      }
    })

    $('input.currency').bind("keyup change",function (){
      rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''));
      rpp = isNaN(rpp)?0:rpp;
      b = $(this).val();
      if (b.substr(b.length - 1)!=".") {
        // console.log(rpp);
        if ((rpp % 1)<0.1 && (rpp % 1)>0) {
          // console.log('1');
          $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}));
        } else {
          if (b.substr(b.length - 2)!=".0") {
            // console.log('2');
            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}));
          }
        }
      }
    });

    $('input.currency').focus(function(){
      $(this).select();
    });

    ambil_total()

  });

  var formHasChanged = false;
  var submitted = false;
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function() {
    cek_faktur();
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

  })

  reset_pd();
  reset_byr();

  var seq = 0;
  var edit = false

  function sc_create_do() {
    if (is_notfinal()) {
      blmkrm = parseFloat($('#tot_blmkirim').val().replace(',',''));
      if (blmkrm>0) {
        javascript:window.open('<?php echo site_url("delivery/create") ?>/'+$('#SOANo').val().replace('/','_'),'_blank');
      } else {
        showMsg("Peringatan","Tidak dapat membuka pengiriman baru, karena semua produk SO telah terkirim");
      }
    }
  }

  function read_byr(a){
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    no_pem   = $($(tr).find("td")[0]).text();
    fp       = $($(tr).find("td")[1]).text();
    tgl      = $($(tr).find("td")[2]).text();
    dp       = $($(tr).find("td")[3]).text();
    id_tipe  = $($(tr).find("td .id_tipe")).text();
    user     = $($(tr).find("td .user")).text();
    lasttgl  = $($(tr).find("td .tgl")).text();
    refgiro  = $($(tr).find("td")[5]).text();
    bank     = $($(tr).find("td")[6]).text();
    ket_byr  = $($(tr).find("td")[7]).text();
    bayar_rp = $($(tr).find("td")[8]).text();
    kembali  = $($(tr).find("td")[9]).text();
    biayaper = $($(tr).find("td")[10]).text();
    biayarp  = $($(tr).find("td")[10]).text();

    $('#tab4 #no_pem').val(no_pem);
    $('#tab4 #tanggal_byr').val(tgl);
    $('#tab4 #id_tipe').val(id_tipe);
    $('#tab4 #tipe').val(id_tipe);
    $('#tab4 #refgiro').val(refgiro);
    $('#tab4 #id_bank').val(bank);
    if (dp=='Y') {
      $('#tab4 #ckdp').prop("checked",true);
    } else {
      $('#tab4 #ckdp').prop("checked",false);
    }
    $('#tab4 #bank').val(bank);
    $('#tab4 #plhbank').val(bank);
    $('#tab4 #ket_byr').val(ket_byr);
    $('#tab4 #bayar_rp').val(bayar_rp);
    $('#tab4 #bayar_rp_old').val(bayar_rp);
    $('#tab4 #kembali').val(kembali);
    $('#tab4 #kembali_old').val(kembali);
    $('#tab4 #biaya').val(biayaper);
    $('#tab4 #biayarp').val(biayarp);
    $('#tab4 #nofp').val(fp);
    $('#tab4 #akses_user').text('Akses Terakhir : '+user+' '+lasttgl);
  }

  function bayar_baru() {
    var tgl = $("#tanggal_byr").val();
    // if(cek_lock(tgl)=="0"){
    //   showMsg("Peringatan","Periode Sudah Di Kunci");
    // }else 
    if (<?php echo cek_akses('brso')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if ($('#sisa').val() =="0.00") {
        showMsg("Peringatan","Transaksi SO Sudah Lunas");
      } else {
        $("#tab4 #no_pem").val("");
        $("#tab4 #tanggal_byr").val("<?php echo date("d/m/Y"); ?>");
        $("#tab4 #id_tipe").removeAttr("disabled").val("");
        $("#tab4 #tipe").removeAttr("disabled").val("");
        $("#tab4 #id_bank").removeAttr("disabled").val("");
        $("#tab4 #bank").removeAttr("disabled").val("");
        $("#tab4 #plhbank").removeAttr("disabled").val("");
        $("#tab4 #ket_byr").removeAttr("disabled").val("");
        $("#tab4 #bayar_rp").removeAttr("disabled").val("");
        $("#tab4 #bayar_rp").removeAttr("readonly").val("");
        $("#tab4 #nofp").removeAttr("disabled").val("");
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
        $("#tab4 #tipe").val("0002");
        $("#tab4 #ckdp").removeAttr("disabled");
      }
    }
  }

  // AAAAAAAAAAAAAAAAAA
  function bayar_edit() {
    var tgl = $("#tanggal_byr").val();

    // if(cek_lock(tgl)=="0"){
    //   showMsg("Peringatan","Periode Sudah Di Kunci");
    // }else 
    
    if (<?php echo cek_akses('ubso')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      edit = true
      if ($("#tab4 #no_pem").val()=="") {
        showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
      } else {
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
        $("#tab4 #biaya").removeAttr("disabled");
        $("#tab4 #nofp").removeAttr("disabled");
        $("#tab4 #tanggal_byr").removeAttr("disabled");
        $("#tab4 #btn_baru_byr").attr("disabled",true);
        $("#tab4 #btn_edit_byr").attr("disabled",true);
        $("#tab4 #btn_hapus_byr").attr("disabled",true);
        $("#tab4 #btn_simpan_byr").removeAttr("disabled");
        $("#tab4 #btn_close_byr").removeAttr("disabled");
        $("#tab4 #ckdp").removeAttr("disabled");

        tot = parseFloat($("#sisa").val().replace(/[^0-9-.]/g,''));
        if(tot<1) {
          brp = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
          kbl = parseFloat($("#kembali").val().replace(/[^0-9-.]/g,''));
          $("#sisa_temp").val(parseFloat(Math.round(brp-kbl)).toLocaleString(locale, {minimumFractionDigits: 2}))
        }
      }
    }
  }

  function bayar_hapus() {
    var tgl = $("#tanggal_byr").val();

    if(cek_lock(tgl)=="0"){
      showMsg("Peringatan","Periode Sudah Di Kunci");
    }
    else if (<?php echo cek_akses('delbso')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if ($("#tab4 #no_pem").val()=="") {
        showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
      } else {
        $("#kfrhapus_bayar #hps_byr").text($("#tab4 #no_pem").val());
        $("#kfrhapus_bayar #hps_nilai").text($("#tab4 #bayar_rp").val());
        $("#kfrhapus_bayar").modal("show");
      }
    }
  }

  function cek_faktur() {
    $.ajax({
      url: site+"so/cek_faktur",
      type: "post",
      data: {
        'SOANo':$('#ptab2 #SOANo').val()
      }
    })
    .done(function (data){
      if (data.trim()=="Y") {
        $("#fp").show();
      } else {
        $("#fp").hide();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function bayar_hapus_do() {
    $("#kfrhapus_bayar").modal("hide");
    $('#table_bayarso tr.info').remove();
    BSOANo = $("#ptab2 #no_pem").val();

    $.ajax({
      url: site+"so/hapus_byr",
      type: "post",
      data: {
        'BSOANo':BSOANo
      }
    })
    .done(function (data){
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });

    bayar_close();
    hitung_bayar();
  }

  function bayar_close() {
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
    $("#tab4 #biaya").attr("disabled",true).val("");
    $("#tab4 #tanggal_byr").attr("disabled",true);
    $("#tab4 #tempo").attr("disabled",true).val("");
    $("#tab4 #nofp").attr("disabled",true).val("");
    $("#tab4 #btn_baru_byr").removeAttr("disabled");
    $("#tab4 #btn_edit_byr").removeAttr("disabled");
    $("#tab4 #btn_hapus_byr").removeAttr("disabled");
    $("#tab4 #btn_simpan_byr").attr("disabled",true);
    $("#tab4 #btn_close_byr").attr("disabled",true);
    $("#tab4 #ckdp").attr("disabled",true);
    edit = false
  }
  
  function edit_faktur_bayar(){
    $("#tab4 #nofp").attr("disabled",false).val("");
    $("#tab4 #btn_simpan_byr").attr("disabled",false);
    $("#tab4 #btn_close_byr").attr("disabled",false);
    
  }

  function set_ref(a) {
    a = $("#tab4 #tipe option:selected").data('jns');
    if (a.trim()=="V") {
      $("#refgiro").removeAttr("disabled");
      $("#refgiro").focus();
    } else if(a.trim()=="G") {
      $("#refgiro").removeAttr("disabled");
      $("#refgiro").focus();
    } else if(a.trim()=="T") {
      $("#refgiro").removeAttr("disabled");
      $("#refgiro").focus();
    } else if(a.trim()=="R") {
      $("#refgiro").removeAttr("disabled");
      $("#refgiro").focus();
      $("#tab4 #bayar_rp").attr("readonly",true);
    } else {
      $("#refgiro").attr("disabled",true);
      $("#tab4 #bayar_rp").removeAttr("readonly");
    }
    $("#refgiro").val("");
  }

  function cari_ref(e) {
    if(e.keyCode === 13){
      id = $("#tab4 #refgiro").val();
      tipe = $("#tab4 #tipe option:selected").data('jns');
      url = "";
      if (tipe.trim()=="V") {
        url = "so/cari_voc";
      } else if(tipe.trim()=="G") {
        url = "so/cari_gir";
      } else if(tipe.trim()=="T") {
        url = "so/cari_trf";
      } else if(tipe.trim()=="R") {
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
        } catch(e){
          showMsg("Peringatan",data);
          $("#tab4 #id_bank").val("");
          $("#tab4 #bank").val("");
          $("#tab4 #plhbank").val("");
          $("#tab4 #bayar_rp").val("");
          $("#tab4 #tempo").val("");
        }
        hitung_totbyr();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function goto_ref() {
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
    } else if($('#bayar_rp').val().trim()=="" || $('#bayar_rp').val() <= '0'){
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
        tipe = $("#tab4 #tipe option:selected").data('jns');
        url = "";
        if (tipe.trim()=="V") {
          url = "so/cari_voc";
        } else if(tipe.trim()=="G") {
          url = "so/cari_gir";
        } else if(tipe.trim()=="T") {
          url = "so/cari_trf";
        } else if(tipe.trim()=="R") {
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
        }).done(function (data){
          $('#btn_simpan_byr').attr('disabled',false);
          try{
            data = JSON.parse(data);
            max_saldo = data.saldo;
            simpan_bayarso_cek();
          } catch(e){
            showMsg("Peringatan",data);
          }
        }).fail(function (jqXHR, textStatus, errorThrown){
          $('#btn_simpan_byr').attr('disabled',false);
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      } else {
        simpan_bayarso_cek();
      }
    }
  }

  function simpan_bayarso_cek() {
    SOANo   = $('#ptab2 #SOANo').val();
    BSOANo  = $('#ptab2 #no_pem').val();
    BSOTgl  = $('#ptab2 #tanggal_byr').val();
    TBANo   = $('#ptab2 #tipe').val();
    BSODP   = $('#ptab2 #ckdp').is(":checked")?"Y":"N";
    tipe    = $("#ptab2 #tipe option:selected").text();
    element = $("#ptab2 #tipe").find('option:selected'); 
    jenis   = element.attr("data-jns");
    giro    = $('#ptab2 #refgiro').val();
    bank    = $('#ptab2 #bank').val();
    ket     = $('#ptab2 #ket_byr').val();
    byr_rp  = $('#ptab2 #bayar_rp').val();
    kembali = $('#ptab2 #kembali').val();
    biaya   = $('#ptab2 #biayarp').val();
    ket     = seq!=0?"edit":null;
    ket_byr = $('#ptab2 #ket_byr').val();
    terbyr  = $("#ptab2 #terbayar").val();
    totkbl  = $("#ptab2 #totkembali").val();
    nofp    = $("#ptab2 #nofp").val();
    totbyr  = parseFloat(terbyr.replace(/[^0-9-.]/g,'')) - parseFloat(totkbl.replace(/[^0-9-.]/g,''));

    $.ajax({
      url: site+"so/tambah_byr",
      type: "post",
      data: {
        'BSOANo':BSOANo, 'SOANo':SOANo, 'BSOTgl':BSOTgl, 'TBANo':TBANo, 'giro':giro, 'bank':bank, 'ket':ket, 'nofp':nofp,
        'rp':byr_rp, 'kembali':kembali, 'tipe': tipe, 'biaya':biaya,'ket_byr':ket_byr, 'totbyr':totbyr, 'jenis':jenis, 'BSODP':BSODP
      },
      beforeSend: function() {
        $('#btn_simpan_byr').attr('disabled',true);
        loading = "<tr><td colspan='11' class='text-center'><i class='fa fa-spinner fa-spin '></i> Sedang menyimpan data pembayaran...</td></tr>";
        $("#table_bayarso tbody").html(loading);
      }
    })
    .done(function (data){
      $('#btn_simpan_byr').attr('disabled',false);
      $("#table_bayarso tbody").html(data);
      bayar_close();
      hitung_bayar();
      sis = parseFloat($("#sisa").val().replace(/[^0-9-.]/g,''));
      sis = isNaN(sis)?0:sis;
      if (sis>0 && sis<100) {
        $("#kfm_simpansisa #sis_nilai").text(sis);
        $("#kfm_simpansisa").modal("show");
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      $('#btn_simpan_byr').attr('disabled',true);
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function input_sisa_otomatis() {
    bayar_baru();
    $('#ptab2 #tipe').val('0009');
    $('#ptab2 #id_tipe').val('0009');
    $('#ptab2 #bayar_rp').val($("#sisa").val());
    hitung_totbyr();
    simpan_bayarso();
    $("#kfm_simpansisa").modal("hide");
  }

  function tampil_byr() {
    SOANo = $('#SOANo').val();
    $.ajax({
      url: site+"so/get_detbayar",
      type: "post",
      data: {'SOANo':SOANo},
      beforeSend: function() {
        loading = "<tr><td colspan='11' class='text-center'><i class='fa fa-spinner fa-spin '></i> Loading...</td></tr>";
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


  function hitung_biaya(){
    p = parseFloat($("#biaya").val().replace(/[^0-9-.]/g,''));
    p = isNaN(p)?0:p;
    bayar = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
    bayar = isNaN(bayar)?0:bayar;
    by = (p/100)*bayar;
    $("#biayarp").val(parseFloat(by).toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function reset_byr() {
    $('#tab4 #no_pem').val('');
    $('#tab4 #terbayar').val('');
    $('#tab4 #totkembali').val('');
    $('#tab4 #sisa').val('');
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
    tampil_byr();
  }
//produk

var seq = 0;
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
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

function edit_pdSO(a,s){
  $(".edt").hide();
  $(".sp").show();
  $(a).closest('tr').find(".edt").show();
  $(a).closest('tr').find(".sp").hide();
  seq = s;
  tr = $(a).closest('tr');
  $('tbody>tr').removeClass("info");
  $(tr).addClass("info");
  $("#btn_tambah_pd").html('<i class="fa fa-check"></i>');
  $("#btn_tambah_pd").attr("title",'Simpan Perubahan');
  sanm = $($(tr).find("td")[1]).text();
  saano  = $($(tr).find("td>.inSaANo")).val();
  pdano = $($(tr).find("td")[3]).text();
  pdnm  = $($(tr).find("td")[4]).text();
  pdmr  = $($(tr).find("td")[5]).text();
  pdst  = $($(tr).find("td")[6]).text();
  pdsr  = $($(tr).find("td")[7]).text();
  dis1  = $($(tr).find("td")[8]).text();
  dis2  = $($(tr).find("td")[9]).text();
  dis3  = $($(tr).find("td")[10]).text();
  disrp = $($(tr).find("td")[11]).text();
  nett  = $($(tr).find("td>.nett")).text();
  hjk   = $($(tr).find("td>.hjk")).text();
  hjkmin = $($(tr).find("td>.hjkmin")).text();
  pl    = $($(tr).find("td>.pl")).text();
  hbeli = $($(tr).find("td>.hbeli")).text();
  qty   = $($(tr).find("td")[13]).text();
  total = $($(tr).find("td")[14]).text();

  //hitung hjk
  hjk = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));
  hjk = hjk*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));
  hjk = hjk*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));
  hjk = hjk*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));

  $("#inseq").val(seq);
  $("#SaNm").val(sanm);
  $("#SaANo").val(saano);
  $("#produk").val(pdano);
  $("#namaproduk").val(pdnm);
  $("#merk").val(pdmr);
  $("#satuan").val(pdst);
  $("#qty").val(qty);
  $("#dis1").val(dis1);
  $("#dis2").val(dis2);
  $("#dis3").val(dis3);
  $("#disrp").val(disrp);
  $('#total').val(total);
  $('#nett').val(nett);
  $('#seri').val(pdsr);
  $('#pricelist').val(parseFloat(pl).toLocaleString(locale, {minimumFractionDigits: 2}));
  $('#hjk').val(parseFloat(hjk).toLocaleString(locale, {minimumFractionDigits: 2}));
  $('#hjkmin').val(parseFloat(hjkmin).toLocaleString(locale, {minimumFractionDigits: 2}));
  $('#hpp').val(parseFloat(hbeli).toLocaleString(locale, {minimumFractionDigits: 2}));
  $('#hk').val('diskon');

}

function reset_pd() {
  $('#produk').val('');
  $('#qty').val('1');
  $('#seri').val('');
  $('#namaproduk').val('');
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
  $('#promo').text('');
  tampil_pd();
}

function promo_link(a){
  pdno = $($(a).closest('tr').find("td")[2]).text();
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

  total = parseFloat($("#SOValue").val().replace(/[^0-9-.]/g,''));
  terbayar = parseFloat($("#terbayar").val().replace(/[^0-9-.]/g,''));
  byr = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
  
  if(edit) { 
    tot = parseFloat($("#sisa_temp").val().replace(/[^0-9-.]/g,'')); 
    byr_old = kbl_old = 0
  } else {
    tot = parseFloat($("#sisa").val().replace(/[^0-9-.]/g,''));
    byr_old = parseFloat($("#bayar_rp_old").val().replace(/[^0-9-.]/g,''));
    kbl_old = parseFloat($("#kembali_old").val().replace(/[^0-9-.]/g,''));
  }
  tot   = isNaN(tot)?0:tot;
  byr   = isNaN(byr)?0:byr;
  byr_old   = isNaN(byr_old)?0:byr_old;
  kbl_old   = isNaN(kbl_old)?0:kbl_old;
  
  t = byr-tot-(byr_old+kbl_old);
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

function hitung_bayar(){
  hitung_totbyr();
  tr = $("#table_bayarso tr");
  potongan = parseFloat($("#potongan").val().replace(/[^0-9-.]/g,''));
  valueso = parseFloat($("#SOValue").val().replace(/[^0-9-.]/g,''));
  total_neto = parseFloat($("#total_neto").val().replace(/[^0-9-.]/g,''));

  total = total_neto > 0 ? total_neto : valueso;

  totbayar = 0;
  kbl = 0;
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

  sisa = (total-(totbayar-kbl));
  $("#sisa").val(parseFloat(sisa).toLocaleString(locale, {minimumFractionDigits: 2}));
}

function ambil_total(f){
  SOANo = $('#SOANo').val();
  $.ajax({
    url: site+"so/ambil_total",
    type: "post",
    data: {'SOANo':SOANo}
  })
  .done(function (data){
    hitung_point();
    var obj = JSON.parse(data);
    $('#totoprod').val(obj[0].total);
    $('#totkirim').val(obj[0].kirim);
    $('#tot_blmkirim').val(obj[0].blmkirim);
    if (f!=undefined) {
      f();
    }

  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    console.log(jqXHR);
  });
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
  SOANo = $('#SOANo').val();
  $.ajax({
    url: site+"so/get_point",
    type: "post",
    data: {'SOANo':SOANo}
  })
  .done(function (data){
    $('#totpoint').val(data.trim());
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

</script>