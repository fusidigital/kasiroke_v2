<link rel="stylesheet" type="text/css" href='<?=base_url()?>assets/plugins/croppie/croppie.css' />

<style type="text/css">

  .hjk {

    border: 1px #1b1919 dotted;

    padding: 22px;

    margin-bottom: 5px;

  }

  .modal-content {

    border: none;

  }

</style>

<form action="<?php echo $action; ?>" method="post">

  <div class="box box-danger">

    <div class="box-header with-border">

      <input type="hidden" name="action" id="action" value="<?php echo $action; ?>"/>

      <input type="hidden" id="btn" value="<?php echo $button; ?>"/>

      <div class="col-sm-12">

        <label class="checkbox-inline"><input disabled type="checkbox" <?php if ($PdFormula == 'Y') {echo ' checked ';}?> name="PdFormula" id="PdFormula" value="Y">Formula</label>

        <label class="checkbox-inline"><input disabled type="checkbox" <?php if ($PdKonsy == 'Y') {echo ' checked ';}?> name="PdKonsy" id="PdKonsy" value="Y">. </label>

        <label class="checkbox-inline"><input disabled type="checkbox" <?php if ($PdJasa == 'Y') {echo ' checked ';}?> name="PdJasa" id="PdJasa" value="Y">Jasa</label>

        <label class="checkbox-inline"><input type="checkbox" <?php if ($PdPajak == 'Y') {echo ' checked ';}?> name="PdPajak" id="PdPajak" value="Y">Pajangan</label>

        <label class="checkbox-inline"><input type="checkbox" <?php if ($PdSODC == 'Y') {echo 'checked';}?> name="PdSODC" id="PdSODC" value="Y"> Khusus So D / C</label>

        <label class="checkbox-inline"><input type="checkbox" <?php if ($PdOL == 'Y') {echo 'checked';}?> name="PdOL" id="PdOL" value="Y"> Khusus Online</label>

        <label class="checkbox-inline"><input disabled type="checkbox" <?php if ($PdPPN == 'Y') {echo 'checked';}?> name="PdPPN" id="PdPPN" value="Y">N</label>

        <label class="checkbox-inline"><input type="checkbox" <?php if ($PdSmbk == 'Y') {echo 'checked';}?> name="PdSmbk" id="PdSmbk" value="Y">S</label>

      </div>

    </div>

    <div class="box-body">

      <div class="form-horizontal">

        <div class="form-group">

          <label class="col-sm-2 control-label text-left">Kode produk</label>

          <div class="col-sm-10">

            <input type="text" readonly class="form-control  required" name="PdANo" id="PdANo" value="<?php echo $PdANo ?>" />

          </div>

        </div>

        <div class="form-group">

          <label class="col-sm-2 control-label text-left">Nama Produk</label>

          <div class="col-sm-10">

            <input type="text" class="form-control required" name="PdNm" id="PdNm" placeholder="Nama Produk" value="<?php echo $PdNm ?>" />

          </div>

        </div>

        <div class="form-group">

          <label class="col-sm-2 control-label text-left">Nama Alias</label>

          <div class="col-sm-10">

            <input type="text" class="form-control required" name="PdNmAlias" id="PdNmAlias" placeholder="Nama Produk Alias" value="<?php echo $PdNmAlias ?>" />

          </div>

        </div>

        <?php if($AlsnPdLock !=""){?>
        <div class="form-group">
              <label class="control-label col-sm-2 text-left">Alasan Lock</label>
              <div class="col-sm-6">
                <textarea readonly class="form-control" rows="1"><?php echo $AlsnPdLock ?></textarea>
              </div>
            </div>
        <?php } ?>

      </div>



      <div class="nav-tabs-custom col-sm-12">

        <ul class="nav nav-tabs">

          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Info Produk</a></li>

          <li class=""><a href="#tab2" data-toggle="tab" aria-expanded="false">Harga</a></li>

          <li class=""><a href="#tabfoto" data-toggle="tab" aria-expanded="false">Foto</a></li>

          <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="true">Riwayat Perubahan Harga</a></li>

          <li class=""><a href="#tab4" data-toggle="tab" aria-expanded="false">Stok Produk</a></li>

          <li class=""><a href="#tab5" data-toggle="tab" aria-expanded="false" onclick="info_promo()">Informasi Promo</a></li>

          <li class=""><a href="#tab7" data-toggle="tab" aria-expanded="false" onclick="daftar_po()">Daftar PO</a></li>

          <li class=""><a href="#tab8" data-toggle="tab" aria-expanded="false" onclick="daftar_bl()">Daftar BL</a></li>

          <li class=""><a href="#tab9" data-toggle="tab" aria-expanded="false" onclick="daftar_fml()">Daftar Formula</a></li>

          <li class=""><a href="#tab6" data-toggle="tab" aria-expanded="false">Shortcut</a></li>

        </ul>

        <div class="tab-content">

          <div class="tab-pane active" id="tab1">

            <!-- Info Produk -->

            <div class="form-horizontal">

              <div class="form-group">

                <label class="control-label col-sm-2 text-left">Merk </label>

                <div class="col-sm-8">

                  <div class="input-group">

                    <input type="text" readonly class="form-control input-sm" name="MrANo" id="MrANo" value="<?php echo $MrANo; ?>" style="width: 100px" />

                    <div class="input-group-btn" style="width: 100%">

                      <input type="text" class="form-control input-sm" name="MrNm" id="MrNm"  value="<?php echo $merk; ?>" />

                    </div>

                    <div class="input-group-btn">

                      <button type="button" onclick="javascript:window.open('<?php echo site_url("merek") ?>?q='+$('#MrANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>

                    </div>

                  </div>

                </div>

              </div>

              <script type="text/javascript">

                function show_ktg() {

                  $('#ktg_old').show();

                  $('#btnshowktg').hide();

                }

                function hide_ktg() {

                  $('#ktg_old').hide();

                  $('#btnshowktg').show();

                }

              </script>

              <button type="button" style="display: none;" id="btnshowktg" class="btn btn-sm btn-success pull-right" onclick="show_ktg()"><i class="fa fa-eye"></i></button>

              <div class="bg-warning" id="ktg_old" style="padding: 10px 15px; margin: 0 -15px 10px;">

                <button type="button" class="btn btn-sm btn-danger pull-right" onclick="hide_ktg()"><i class="fa fa-times"></i></button>

                <div class="form-group">

                  <label class="control-label col-sm-2 text-left">Jenis</label>

                  <div class="col-sm-8">

                    <div class="input-group">

                      <input type="text" readonly class="form-control input-sm" name="JnsANo" id="JnsANo" placeholder="Ketik Min 2 Huruf" value="<?php echo $JnsANo; ?>" style="width: 100px"  />

                      <div class="input-group-btn" style="width: 100%">

                        <input type="text" class="form-control input-sm" name="jenis" id="jenis" placeholder="Jenis" value="<?php echo $jenis; ?>" />

                      </div>

                      <div class="input-group-btn">

                        <button type="button" onclick="javascript:window.open('<?php echo site_url("jenis") ?>?q='+$('#JnsANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>

                      </div>

                    </div>

                  </div>

                </div>



                <div class="form-group">

                  <label class="control-label col-sm-2 text-left">Kategori </label>

                  <div class="col-sm-8">

                    <div class="input-group">

                      <input readonly type="text" class="form-control input-sm" name="KtgANo" id="KtgANo" value="<?php echo $KtgANo; ?>"  style="width: 100px" />

                      <div class="input-group-btn" style="width: 100%">

                        <input readonly type="text" class="form-control input-sm" name="kat" id="kat" value="<?php echo $kat; ?>" />

                      </div>

                      <div class="input-group-btn">

                        <button type="button" onclick="javascript:window.open('<?php echo site_url("kategori") ?>?q='+$('#KtgANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>

                      </div>

                    </div>

                  </div>

                </div>

              </div>



              <div class="form-group bg-success" style="padding: 10px 15px; margin: 0 -15px 10px;">

                <label class="control-label col-sm-2 text-left">New Post</label>

                <div class="col-sm-8">

                  <div class="input-group">

                    <input type="hidden" name="sktgid_old" value="<?= $ktgano_new ?>">

                    <input required readonly type="text" class="form-control input-sm" name="sktgid" id="sktgid" style="width: 100px" value="<?= $ktgano_new ?>" />

                    <div class="input-group-btn" style="width: 100%">

                      <input required type="text" class="form-control input-sm" name="sktgnm" id="sktgnm" value="<?= $ktgnm_new ?>" />

                    </div>

                    <div class="input-group-btn">

                      <button type="button" onclick="javascript:window.open('<?php echo site_url("kategori_baru/level/3") ?>?q='+$('#sktgid').val(),'_blank');" class="btn btn-default btn-sm" title="Link <?= getconfig('kl3') ?>"><i class="fa fa-link"></i></button>

                    </div>

                  </div>

                  <p class="help-block"><?= getconfig('kl0'); ?> &gt; <?= getconfig('kl1'); ?> &gt; <?= getconfig('kl2'); ?> &gt; <?= getconfig('kl3'); ?></p>  

                </div>

              </div>



              <div class="form-group">

                <label class="control-label col-sm-2 text-left">Supplier</label>

                <div class="col-sm-8">

                  <div class="input-group">

                    <div class="input-group-btn">

                     <button type="button" onclick="javascript:$('#modal_cari_supp').modal('show')" class="btn btn-default btn-sm" title="Cari Supplier"><i class="fa fa-search"></i></button>

                   </div>

                   <input required readonly type="text" class="form-control input-sm" name="SpANo" id="SpANo" style="width: 200px" value="<?php echo $SpANo; ?>" />

                   <div class="input-group-btn" style="width: 100%">

                    <input required readonly type="text" class="form-control input-sm" name="suplier" id="suplier" value="<?php echo $sup; ?>"/>

                  </div>

                  <div class="input-group-btn">

                    <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#SpANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>

                  </div>

                </div>  

              </div>

            </div>

            <div class="row" style="padding-left: 15px;padding-right: 15px;">

              <div class="col-sm-4">

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Expired</label>

                  <div class="col-sm-6">

                    <input type="text" class="form-control input-sm date date2" name="expired" id="expired" value="<?php echo $expired; ?>" />

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Min Stok</label>

                  <div class="col-sm-6">

                    <input type="text" class="form-control input-sm" name="PdMinStk" id="PdMinStk" value="<?php echo $PdMinStk; ?>" />

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Satuan</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm select2" name="PdSat" id="PdSat">

                      <option value="<?php echo $PdSat; ?>"><?php echo $PdSat; ?></option>

                      <?php foreach ($satuan as $key): ?>

                        <option value="<?php echo $key->PdSat ?>"> <?php echo $key->PdSat ?></option>

                      <?php endforeach ?>

                    </select>

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Ukuran</label>

                  <div class="col-sm-6">

                    <input type="text" class="form-control input-sm" name="PdUkrn" id="PdUkrn" value="<?php echo $PdUkrn; ?>" />

                  </div>

                </div>

              </div>



              <div class="col-sm-4">

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Warna</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm select2" name="PdWarna" id="PdWarna" >

                      <option value="<?php echo $PdWarna; ?>"><?php echo $PdWarna; ?></option>

                      <?php foreach ($warna as $key): ?>

                        <option value="<?php echo $key->PdWarna ?>"> <?php echo $key->PdWarna ?></option>

                      <?php endforeach ?>

                    </select>

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Isi</label>

                  <div class="col-sm-6">

                    <input type="text" class="form-control input-sm" name="PdIsi" id="PdIsi" value="<?php echo $PdIsi; ?>"/>

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Kw </label>

                  <div class="col-sm-6">

                    <input type="text" class="form-control input-sm" name="PdKw" id="PdKw"  value="<?php echo $PdKw; ?>"/>

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">No.Alter </label>

                  <div class="col-sm-6">

                    <input type="text" class="form-control input-sm" name="PdNoAlter" id="PdNoAlter" value="<?php echo $PdNoAlter; ?>"/>

                  </div>

                </div>

              </div>

            </div>

            <div class="form-group">

              <label class="control-label col-sm-2 text-left">Keterangan</label>

              <div class="col-sm-8">

                <textarea name="PdKet" id="PdKet" class="form-control" rows="3"><?php echo $PdKet ?></textarea>

              </div>

            </div>

          </div>

        </div>

        <!-- /.tab-pane -->

        <div class="tab-pane" id="tab2">

          <div class="row" style="background: #ddd;padding: 9px;margin-bottom: 5px;">

            <div class="col-sm-6">

              <button type="button" id="btn_baru_hrg" class="btn btn-sm btn-default" onclick="sethrg_baru()" title="Tambah Baru"><i class="fa">Rp</i></button>

              <button type="button" disabled id="btn_simpan_hrg" class="btn btn-sm btn-info" onclick="simpan_harga()" title="Simpan Bayar"><i class="fa fa-check"></i></button>

              <button type="button" disabled id="btn_close_byr" class="btn btn-sm btn-danger" onclick="sethrg_close()" title="Batal"><i class="fa fa-close"></i></button>

            </div>

          </div>

          <div class="form-horizontal">

            <div class="form-group">

              <label class="col-sm-2 control-label text-left">Price List</label>

              <div class="col-sm-3">

                <input onkeyup="hitung_diskon()" type="text"  class="form-control currency clear-0" name="pricelist" id="pricelist"  value="<?php echo $PdHrgPL; ?>" />

              </div>

            </div>

          </div>

          <p class="text-red"> tips : Gunankan titik (.) untuk bilangan pecahan 0.5 dan koma (,) untuk ribuan 1,000</p>

          <div class="hjk">

            <div class="row">

              <div class="col-sm-2">

                <div class="input-group">

                  <input type="text"  name="hjk_dis1" maxlength="5" onchange="hitung_diskonHJK()" id="hjk_dis1" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJKPs1; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <div class="input-group">

                  <input type="text"  name="hjk_dis2" maxlength="5" onchange="hitung_diskonHJK()" id="hjk_dis2" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJKPs2; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <div class="input-group">

                  <input type="text"  name="hjk_dis3" maxlength="5" onchange="hitung_diskonHJK()" id="hjk_dis3" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJKPs3; ?>">

                  <span class="input-group-addon">% = Rp.</span>

                </div>

              </div>

              <div class="col-sm-6 form-group">

                <label class="col-sm-6 control-label text-right">Harga Jual Konsumen Normal</label>

                <div class="col-sm-6">

                  <div class="input-group">

                    <input type="text" onchange="hitung_diskon_prsnHJK()" name="hjk" id="hjk" class="form-control input-sm currency text-right required" value="<?php echo $hjk; ?>">

                    <div class="input-group-btn">

                      <a onclick="copy_hjk()" class="btn btn-danger btn-sm"><i class="fa fa-link"></i></a>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <input type="hidden"  name="hjk_lama" id="hjk_lama" value="0">

            <input type="hidden"  name="hjk_min_lama" id="hjk_min_lama" value="0">

            <input type="hidden"  name="hd_lama" id="hd_lama" value="0">

            <input type="hidden"  name="hdmin_lama" id="hdmin_lama" value="0">

            <input type="hidden"  name="hpp_lama" id="hpp_lama" value="0">

            <!-- harga jual min -->

            <div class="row">

              <div class="col-sm-2">

                <label></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHJKmin()" type="text"  name="hjkmin_d1" onchange="" id="hjkmin_d1" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJKMinPs1; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <label><span></span></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHJKmin()" type="text"  name="hjkmin_d2" onchange="" id="hjkmin_d2" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJKMinPs2; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <label><span></span></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHJKmin()" type="text"  name="hjkmin_d3" onchange="" id="hjkmin_d3" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJKMinPs3; ?>">

                  <span class="input-group-addon">% = Rp.</span>

                </div>

              </div>

              <div class="col-sm-6 form-group">

                <label class="col-sm-6 control-label text-right">Harga Jual Minimal</label>

                <div class="col-sm-6">

                  <div class="input-group">

                    <input type="text" onchange="hitung_diskon_prsnHJKmin()" name="hjk_min" id="hjk_min" class="form-control input-sm currency text-right required" value="<?php echo $hjkmin; ?>">

                    <div class="input-group-btn">

                      <a onclick="copy_hjmin()" class="btn btn-danger btn-sm"><i class="fa fa-link"></i></a>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>

          <!-- hjk -->

          <div class="hjk">

            <div class="row">

              <div class="col-sm-2">

                <label></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHJD()" type="text"  name="hd1" onchange="" id="hd1" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJDPs1; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <label><span></span></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHJD()" type="text"  name="hd2" onchange="" id="hd2" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJDPs2; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <label><span></span></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHJD()" type="text"  name="hd3" onchange="" id="hd3" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJDPs3; ?>">

                  <span class="input-group-addon">% = Rp.</span>

                </div>

              </div>

              <div class="col-sm-6">

                <label class="col-sm-6 control-label text-right">Harga Jual Dis. Normal</label>

                <div class="col-sm-6">

                  <div class="input-group">

                    <input type="text" onchange="hitung_diskon_prsnHJD()" name="hd" id="hd" class="form-control input-sm currency text-right required" value="<?php echo $jd; ?>">

                    <div class="input-group-btn">

                      <a onclick="copy_hd()" class="btn btn-danger btn-sm"><i class="fa fa-link"></i></a>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <!-- harga jual min -->

            <div class="row">

              <div class="col-sm-2">

                <label></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHJDmin()" type="text"  name="hdmin1" onchange="" id="hdmin1" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJDMinPs1; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <label><span></span></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHJDmin()" type="text"  name="hdmin2" onchange="" id="hdmin2" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJDMinPs2; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <label><span></span></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHJDmin()" type="text"  name="hdmin3" onchange="" id="hdmin3" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgJDMinPs3; ?>">

                  <span class="input-group-addon">% = Rp.</span>

                </div>

              </div>

              <div class="col-sm-6">

                <label class="col-sm-6 control-label text-right">Harga Jual Min</label>

                <div class="col-sm-6">

                  <div class="input-group">

                    <input type="text" onchange="hitung_diskon_prsnHJDmin()" name="hdmin" id="hdmin" class="form-control input-sm currency text-right required" value="<?php echo $jdmin; ?>">

                    <div class="input-group-btn">

                      <a onclick="copy_hdmin()" class="btn btn-danger btn-sm"><i class="fa fa-link"></i></a>

                    </div>

                  </div>

                </div>

              </div>

            </div> 

          </div>



          <!-- hpp -->

          <?php if (cek_akses('hpp')): ?>

            <legend class="text-red">Harga Beli</legend>

            <div class="row">

              <div class="col-sm-2">

                <label></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHPP()" type="text"  name="hpp1" onchange="" id="hpp1" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgBeliPs1; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <label><span></span></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHPP()" type="text"  name="hpp2" onchange="" id="hpp2" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgBeliPs2; ?>">

                  <span class="input-group-addon">% +</span>

                </div>

              </div>

              <div class="col-sm-2">

                <label><span></span></label>

                <div class="input-group">

                  <input maxlength="5" onchange="hitung_diskonHPP()" type="text"  name="hpp3" onchange="" id="hpp3" class="form-control input-sm currency text-right required" value="<?php echo $PdHrgBeliPs3; ?>">

                  <span class="input-group-addon">% = Rp.</span>

                </div>

              </div>

              <div class="col-sm-3">

                <label><span>Harga Beli Default</span></label>

                <div class="input-group">

                  <input type="text" onchange="hitung_diskon_prsnHPP()" name="hpp" id="hpp" class="form-control input-sm currency text-right required" value="<?php echo $hpp; ?>">

                </div>

              </div>

            </div>

          <?php endif ?>

        </div>

        <!-- tap 3 -->

        <div class="tab-pane" id="tab3">

          <table id="example" class="table table-bordered table-stiped table-responsive">

            <thead>

              <tr>

                <th>Sejak</th>

                <th>pricelist</th>

                <th>HJK</th>

                <th>HJK Min</th>

                <th>Hrg Distributor</th>

                <th>HJK JD Min</th>

                <?php if (cek_akses('hpp')): ?>

                  <th>Hrg Beli Max</th>

                <?php endif ?>

              </tr>

            </thead>

            <tbody>

              <?php foreach ($histori as $his): 

                $tgl=substr('20'.$his['PdHrgLsUpd'], 0,12);

                $tg = date('d-M-Y H:i', strtotime($tgl));

                ?>

                <tr>

                  <td><?php echo $tg; ?></td>

                  <td><?php echo rp($his['PdHrgPL']); ?></td>

                  <td><?php echo rp($his['PdHrgJKNet']); ?></td>

                  <td><?php echo rp($his['PdHrgJKMinNet']); ?></td>

                  <td><?php echo rp($his['PdHrgJDNet']); ?></td>

                  <td><?php echo rp($his['PdHrgJDMinNet']); ?></td>

                  <?php if (cek_akses('hpp')): ?>

                    <td><?php echo rp($his['PdHrgBeliNet']); ?></td>

                  <?php endif ?>



                </tr>

              <?php endforeach ?>

            </tbody>

          </table>

        </div>

        <!-- tap 3 -->



        <!-- tap 4 -->

        <div class="tab-pane" id="tab4">

          <b style="color:red"><?php echo $PdNm; ?></b><br>

          Total Stok : <input type="text" value="<?php echo $totalstok ?>" class="form-control">

          <div class="box-body table-responsive">

            <table class="table table-bordered table-hover">

              <thead>

                <tr style="background: #00c0ef; color:white; height:40px;">

                  <th style="font-size:12px"> Seri </th>

                  <th style="font-size:12px"> Total </th>

                  <th style="font-size:12px"> Booking </th>

                  <?php

                  $gd = $this->db->query("select * from msgud")->result();

                  foreach ($gd as $row) {

                    echo '<th style="font-size:12px"> '.$row->GdKd.' </th>';

                  }

                  ?>

                </tr>

              </thead>

              <tbody>

                <?php if ($stok) { ?>

                  <?php   foreach ($stok as $stk): ?>

                    <tr>

                      <td style="font-size:12px"><?php echo $stk['seri']; ?></td>

                      <td style="font-size:12px"><?php echo $stk['total']; ?></td>

                      <td style="font-size:12px"><?php echo $stk['booking']; ?></td>

                      <?php 

                      $gd = $this->db->query("select * from msgud")->result();

                      foreach ($gd as $row) {

                        echo '<td style="font-size:12px">'.$stk[$row->GdKd].'</td>';

                      }

                      ?>

                    </tr>

                  <?php endforeach ?>

                <?php }else{?>

                  <tr><td colspan="15"><b style="text-align: center;">Stok Kosong</b></td></tr>

                <?php } ?>

              </tbody>

            </tbody>

          </table>

        </div>

      </div>



      <!-- tap 4 -->



      <!-- tap 5 -->

      <div class="tab-pane" id="tab5">

        <a href="#" onclick="info_promo()" id="btn_refreshpromo" class="btn btn-sm btn-primary"><i class="fa fa-refresh"></i> Informasi Promo</a>

        &ensp;

        <label class="checkbox-inline">

          <input type="checkbox" id="hanya_aktif" value="Y" checked onchange="info_promo()">Tampilkan Hanya Promo yg Aktif

        </label>

        <div id="tbl_daftar_promo" style="padding: 13px;">

          <div class="col-sm-2"></div>

          <div class="col-sm-2"></div>

        </div>



        <p>NB : Klik pada kode promo untuk melihat detail.<br>A = Promo Member Akumulatif, B = Utamakan Promo Member, C = Utamakan Promo Umum, U =  Promo Umum</p>

      </div>



      <!-- tap 6 -->

      <div class="tab-pane" id="tab6">

        <div class="row" style="margin: 0">

          <div class="col-sm-4">

            <a target="_blank" href="<?php echo base_url('po?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> PO / Purchase Order</a><br>

            <a target="_blank" href="<?php echo base_url('porefso?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> PO Referensi SO</a><br>

            <a target="_blank" href="<?php echo base_url('rb?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> RB / Retur Beli</a><br>

            <a target="_blank" href="<?php echo base_url('bmrefpo?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> BM / Barang Masuk</a><br>

            <a target="_blank" href="<?php echo base_url('so?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> SO / Sales Order</a><br>

            <a target="_blank" href="<?php echo base_url('delivery?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> DO / Delivery Order</a><br>

            <a target="_blank" href="<?php echo base_url('mutasi?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> Mutasi</a><br>

            <a target="_blank" href="<?php echo base_url('blrefbm?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> BL / Pengakuan Pembelian Ref. BM</a><br>

          </div>

          <div class="col-sm-4">

            <a target="_blank" href="<?php echo base_url('potitik?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> PO / Purchase Order .</a><br>

            <a target="_blank" href="<?php echo base_url('porefsotitik?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> PO . Referensi SO</a><br>

            <a target="_blank" href="<?php echo base_url('rbtitik?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> RB / Retur Beli .</a><br>

            <a target="_blank" href="<?php echo base_url('bkrefrb?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> BK / Barang Keluar Ref. RB</a><br>

            <a target="_blank" href="<?php echo base_url('rj?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> RJ / Retur Jual</a><br>

            <a target="_blank" href="<?php echo base_url('booking?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> Booking Stok</a><br>

            <a target="_blank" href="<?php echo base_url('perubahanseri?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> Perubahan Seri</a><br>

            <a target="_blank" href="<?php echo base_url('blrefpo?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> BL / Pengakuan Pembelian Ref. PO</a><br>

          </div>

        </div>

      </div>

      <!-- tap 6 -->

      <!-- tap 7 -->

      <div class="tab-pane" id="tab7">

        <a href="#" onclick="daftar_po()" class="btn btn-sm btn-primary"><i class="fa fa-refresh"></i> Daftar PO</a>

        <table id="tbl_daftarpo" class="table table-hover table-bordered">

          <thead>

            <tr>

              <th>Tanggal</th>

              <th>Jns</th>

              <th>#PO</th>

              <th>Kode Supp</th>

              <th>Nama Supp</th>

              <th class="text-right">Harga</th>

            </tr>

          </thead>

          <tbody>

          </tbody>

        </table>

      </div>

      <!-- tap 8 -->

      <div class="tab-pane" id="tab8">

        <a href="#" onclick="daftar_bl()" class="btn btn-sm btn-primary"><i class="fa fa-refresh"></i> Daftar BL</a>

        <table id="tbl_daftarbl" class="table table-hover table-bordered">

          <thead>

            <tr>

              <th>Tanggal</th>

              <th>Jns</th>

              <th>#BL</th>

              <th>Kode Supp</th>

              <th>Nama Supp</th>

              <th class="text-right">Harga</th>

            </tr>

          </thead>

          <tbody>

          </tbody>

        </table>

      </div>

      <div class="tab-pane" id="tabfoto">

        <div class="row" style="padding: 0 20px;">

          <div class="col-sm-6 text-center">

            <div class="btn-group" style="margin-bottom: 10px">

              <button type="button" class="btn btn-primary btn-xs" onclick="pilihfoto(0)">Pilih Foto</button>

              <button type="button" class="btn btn-default btn-xs" onclick="pilihfoto(1)">Pilih Foto (dengan crop)</button>

              <button type="button" class="btn btn-danger btn-xs" id="btn_clrimg">Hapus Foto</button>

            </div>

            <div style="margin-bottom: 10px;">*klik Hapus Foto apabila foto tidak bisa ganti</div>

            <img width="100%" src="<?php echo $foto==null?site_url('assets/images/no_photo_produk.png'):$foto ?>" alt="Foto Produk" id="img" class="img-thumbnail">

            <input type="file" accept="image/*" name="foto" id="inp" style="display: none;">

            <textarea id="foto" name="foto" style="display: none;"><?php echo $foto ?></textarea>

          </div>

        </div>

      </div>

      <!-- Tab 9 Formula -->

      <div class="tab-pane" id="tab9">

        <a href="#" onclick="daftar_fml()" class="btn btn-sm btn-primary"><i class="fa fa-refresh"></i> Daftar Formula</a>

        <table id="tbl_daftarfml" class="table table-hover table-bordered">

          <thead>

            <tr>

              <th>Kode Formula</th>

              <th>Nama Formula</th>

              <th>Keterangan</th>

              <th>QTY Fml</th>

            </tr>

          </thead>

          <tbody>

          </tbody>

        </table>

      </div>

      <!-- tap 6 -->

    </div>

  </div>

</div>

</div>

</form>



<div class="modal" id="modalGambar" tabindex="-1" role="dialog">

  <div class="modal-dialog modal-lg" role="document">

    <div class="modal-content" style="padding: 10px">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel">Crop Gambar</h4>

      </div>

      <div class="modal-body">

        <div class="text-center" style="margin-bottom: 10px">

          <b>1:1</b>

          <label class="switch">

            <input type="checkbox" id="cbsquare" checked>

            <span class="slider round"></span>

          </label>

        </div>

        <div class="croppingField-wrap" style="width: 800px; height: 450px;">

          <div id="croppingField"></div>

        </div>

        <p class="text-right" style="margin-top: 20px;">

          <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button> -->

          <button type="button" id="gbrfinish" value="" class="btn btn-success">Selesai</button>

        </p>

      </div>

    </div>

  </div>

</div>

<input type="hidden" id="pfstat" value="0">



<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript' src='<?=base_url()?>assets/plugins/croppie/croppie.js'></script>

<script type='text/javascript'>

  $(".select2").select2();

  var site = "<?php echo site_url();?>";



  $(document).ready(function() {

    $(window).keydown(function(e){

      var keyCode = e.keyCode || e.which;

      if (keyCode === 13) { 

        if($(e.target).context.localName != "textarea" && $(e.target).context.localName != "button"){

          console.log($(e.target).context.localName);

          e.preventDefault();

          return false;

        }

      }

    });

    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

    $("input.date").datepicker({

      format: 'dd/mm/yyyy',

      autoclose: true,

      forceParse: true,

      Default: true,

      pickDate: true,

      todayHighlight: true,

    });

    $('input.currency').change(function(event) {

      if(event.which >= 37 && event.which <= 40) return;

      $(this).val(function(index, value) {

        if (value=='') {return '0';}

        else {

          tmp_rp = parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});

          tmp_rp = tmp_rp.split(".");

          tmp = parseFloat("0."+tmp_rp[1]);

          if (tmp==0) {

            return tmp_rp[0];

          } else {

            tmp = (tmp+"").split(".");

            return tmp_rp[0]+"."+tmp[1];

          }

        }

      });

    });

  });

  var formHasChanged = false;

  var submitted = false;

  $(document).on('change', 'form input, form select, form textarea', function (e) {

    formHasChanged = true;

  });

  $(document).ready(function () {

    window.onbeforeunload = function (e) {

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

    $('#tab2 input[type=text]').attr("readonly",true);

  });

  var locale = "en-US";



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

  var seq = 0;

  $('#suplier').autocomplete({

    serviceUrl: site+'produk/cari_sup',

    autoSelectFirst:true,

    onSelect: function (data){

      $('#SpANo').val(''+data.id);

      $('#suplier').val(''+data.nama);



    }

  });

  // cari jenis

  $('#jenis').autocomplete({

    serviceUrl: site+'produk/cari_jenis',

    autoSelectFirst:true,

    onSelect: function (data){

      $('#JnsANo').val(''+data.id);

      $('#jenis').val(''+data.nama);

      $('#kat').val(''+data.ktg);

      $('#KtgANo').val(''+data.idktg);



    }

  });

  // cari Merk

  $('#MrNm').autocomplete({

    serviceUrl: site+'produk/cari_merk',

    autoSelectFirst:true,

    onSelect: function (data){

      $('#MrANo').val(''+data.id);

      $('#MrNm').val(''+data.nama);



    }

  });



  $('#sktgnm').autocomplete({

    serviceUrl: site+'autocomplete/cari_kategori_baru',

    autoSelectFirst:true,

    onSelect: function (data){

      $('#sktgid').val(data.id);

      $('#sktgnm').val(data.value);

    }

  });



  function hitung_diskon(){

   hitung_diskonHJK();

   hitung_diskonHJKmin();

   hitung_diskonHJD();

   hitung_diskonHJDmin();

   hitung_diskonHPP();

 }

// hitung diskon

function hitung_diskonHJK() {

  hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));

  hjk1 = $("#hjk_dis1").val();

  hjk2 = $("#hjk_dis2").val();

  hjk3 = $("#hjk_dis3").val();

  hhjk1 = hrg - (hjk1*hrg/100);

  hhjk2 = hhjk1 - (hjk2*hhjk1/100);

  hhjk3 = hhjk2 - (hjk3*hhjk2/100);

  hjk = hhjk3.toFixed(2);

  hjk = (hjk+"").split(".");

  if (hjk[1]=="00") {

    tot = hhjk3;

  }else{

    tot =hhjk3.toFixed(2);

  }

  $("#hjk").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

  $("#hjk_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

}

function hitung_diskonHJKmin() {

  hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));

  dis1 = $("#hjkmin_d1").val();

  dis2 = $("#hjkmin_d2").val();

  dis3 = $("#hjkmin_d3").val();

  hdis1 = hrg - (dis1*hrg/100);

  hdis2 = hdis1 - (dis2*hdis1/100);

  hhjk3 = hdis2 - (dis3*hdis2/100);

  hjk = hhjk3.toFixed(2);

  hjk = (hjk+"").split(".");

  if (hjk[1]=="00") {

    tot = hhjk3;

  }else{

    tot =hhjk3.toFixed(2);

  }

  $("#hjk_min").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

  $("#hjk_min_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

}

function hitung_diskonHJD() {

  hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));

  // hjk distribusi

  hd1 = $("#hd1").val();

  hd2 = $("#hd2").val();

  hd3 = $("#hd3").val();

  hd1 = hrg - (hd1*hrg/100);

  hd2 = hd1 - (hd2*hd1/100);

  hdd3 = hd2 - (hd3*hd2/100);

  hjk = hdd3.toFixed(2);

  hjk = (hjk+"").split(".");

  if (hjk[1]=="00") {

    tot = hdd3;

  }else{

    tot =hdd3.toFixed(2);

  }

  $("#hd").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

  $("#hd_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

}

function hitung_diskonHJDmin() {

  hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));

  // hjk distribusi min

  hdmin1 = $("#hdmin1").val();

  hdmin2 = $("#hdmin2").val();

  hdmin3 = $("#hdmin3").val();

  hdmin1 = hrg - (hdmin1*hrg/100);

  hdmin2 = hdmin1 - (hdmin2*hdmin1/100);

  hdmin3 = hdmin2 - (hdmin3*hdmin2/100);

  hjk = hdmin3.toFixed(2);

  hjk = (hjk+"").split(".");

  if (hjk[1]=="00") {

    tot = hdmin3;

  }else{

    tot =hdmin3.toFixed(2);

  }

  $("#hdmin").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

  $("#hdmin_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

}

function hitung_diskonHPP() {

  hpp1 = $("#hpp1").val();

  hpp2 = $("#hpp2").val();

  hpp3 = $("#hpp3").val();

  hpp1 = hrg - (hpp1*hrg/100);

  hpp2 = hpp1 - (hpp2*hpp1/100);

  hpp3 = hpp2 - (hpp3*hpp2/100);

  hjk = hpp3.toFixed(2);

  hjk = (hjk+"").split(".");

  if (hjk[1]=="00") {

    tot = hpp3;

  }else{

    tot =hpp3.toFixed(2);

  }

  $("#hpp").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

  $("#hpp_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));

}

function copy_hjk(){

  $('#hjk_min').val($('#hjk').val());

  $('#hd').val($('#hjk').val());

  $('#hdmin').val($('#hjk').val());

  $('#hjkmin_d1').val($('#hjk_dis1').val());

  $('#hjkmin_d2').val($('#hjk_dis2').val());

  $('#hjkmin_d3').val($('#hjk_dis3').val());

  $('#hd1').val($('#hjk_dis1').val());

  $('#hd2').val($('#hjk_dis2').val());

  $('#hd3').val($('#hjk_dis3').val());

  $('#hdmin1').val($('#hjk_dis1').val());

  $('#hdmin2').val($('#hjk_dis2').val());

  $('#hdmin3').val($('#hjk_dis3').val());

  hitung_diskon();

}

function copy_hjmin(){

  $('#hjk').val($('#hjk_min').val());

  $('#hd').val($('#hjk_min').val());

  $('#hdmin').val($('#hjk_min').val());

  $('#hjk_dis1').val($('#hjkmin_d1').val());

  $('#hjk_dis2').val($('#hjkmin_d2').val());

  $('#hjk_dis3').val($('#hjkmin_d3').val());

  $('#hd1').val($('#hjkmin_d1').val());

  $('#hd2').val($('#hjkmin_d2').val());

  $('#hd3').val($('#hjkmin_d3').val());

  $('#hdmin1').val($('#hjkmin_d1').val());

  $('#hdmin2').val($('#hjkmin_d2').val());

  $('#hdmin3').val($('#hjkmin_d3').val());

  hitung_diskon();

}

function copy_hd(){

  $('#hjk').val($('#hd').val());

  $('#hjk_min').val($('#hd').val());

  $('#hdmin').val($('#hd').val());

  $('#hjkmin_d1').val($('#hd1').val());

  $('#hjkmin_d2').val($('#hd2').val());

  $('#hjkmin_d3').val($('#hd3').val());

  $('#hjk_dis1').val($('#hd1').val());

  $('#hjk_dis2').val($('#hd2').val());

  $('#hjk_dis3').val($('#hd3').val());

  $('#hdmin1').val($('#hd1').val());

  $('#hdmin2').val($('#hd2').val());

  $('#hdmin3').val($('#hd3').val());

  hitung_diskon();

}

function copy_hdmin(){

  $('#hjk').val($('#hdmin').val());

  $('#hd').val($('#hdmin').val());

  $('#hjk_min').val($('#hdmin').val());

  $('#hjkmin_d1').val($('#hdmin1').val());

  $('#hjkmin_d2').val($('#hdmin2').val());

  $('#hjkmin_d3').val($('#hdmin3').val());

  $('#hd1').val($('#hdmin1').val());

  $('#hd2').val($('#hdmin2').val());

  $('#hd3').val($('#hdmin3').val());

  $('#hjk_dis1').val($('#hdmin1').val());

  $('#hjk_dis2').val($('#hdmin2').val());

  $('#hjk_dis3').val($('#hdmin3').val());

  hitung_diskon();

}



$('#btn_clrimg').click(function() {

  $('#img').attr('src',site+'assets/images/no_photo_produk.png');

  $('#foto').html('');

  $('#inp').val('');

});



function pilihfoto(n) {

  $('#pfstat').val(n)

  $('#inp').click()

}



var inp

var crop_system = $('#croppingField').croppie({

  viewport: {

    width: 450, height: 450

  },

  enableExif: true,

  format: 'jpeg'

})

function readFileNew(img) {

  if (img.files && img.files[0]) {

    inp = img.files[0]

    var reader = new FileReader()

    reader.onload = function(e) {

      $('.croppingField').addClass('ready')

      crop_system.croppie('bind', {

        url: e.target.result

      }).then(function() {

            // console.log('jQuery bind complete')

          })

    }

    reader.readAsDataURL(img.files[0])

  }

  $('#modalGambar').modal('show')

}

$('#gbrfinish').on('click', function(ev) {

  crop_system.croppie('result', {

    type: 'base64',

    size: 'viewport'

  }).then(function(resp) {

    $('#img').attr('src', resp)

    $('#foto').html(resp)

    $('#modalGambar').modal('hide')

  })

})



function readFile() {

  if($('#pfstat').val()==0) {

    if (this.files && this.files[0]) {

      var FR= new FileReader();

      FR.addEventListener("load", function(e) {

        document.getElementById("img").src       = e.target.result

        document.getElementById("foto").innerHTML = e.target.result

      }); 

      FR.readAsDataURL( this.files[0] );

    }

  } else { readFileNew(this) }

}

document.getElementById("inp").addEventListener("change", readFile)



$('#cbsquare').change(function () {

  crop_system.croppie('destroy')

  if ($('#cbsquare').is(":checked")) {

    crop_system = $('#croppingField').croppie({

      viewport: {

        width: 450, height: 450

      },

      enableExif: true,

      format: 'jpeg'

    })

  } else {

    crop_system = $('#croppingField').croppie({

      viewport: {

        width: 550, height: 400

      },

      enableResize: true,

      enableExif: true,

      format: 'jpeg'

    })

  }



  var reader = new FileReader()

  reader.onload = function(e) {

    crop_system.croppie('bind', {

      url: e.target.result

    }).then(function() {

      // console.log('jQuery bind complete')

    })

  }

  reader.readAsDataURL(inp)

})

</script>

