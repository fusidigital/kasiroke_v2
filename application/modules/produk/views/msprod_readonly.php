<style type="text/css">

  .hjk {

    border: 1px #1b1919 dotted;

    padding: 22px;

    margin-bottom: 5px;

  }

</style>

<div class="box box-danger">

  <?php 

  $locked = ($PdLock=="Y"?"":"display:none;");

  if ($PdLock=="Y") {

    echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";

  } else {

    echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";

  }

  ?>

  <button type="button" id="btnstslock" value="<?php echo $PdLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>

  <div class="box-body" style="padding-top: 0">

    <input readonly type="hidden" name="action" id="action" value="<?php echo $action; ?>"/>

    <div class="row" style="margin: 0;">

      <div class="img-thumb-container" style="float: left; width: 170px;">

        <?php
          if($foto == null){
            $fto_src = "assets/images/no_photo_produk.png";
          }else{
            $fto_src = $PdRefSuppFoto;
          }
        
        ?>
        
        <img height="100%" style="margin-top: 10px; height: 165px" src="<?= $fto_src ?>" alt="Foto Produk" id="img-thumbnail" class="img-thumbnail">

      </div>

      <div class="form-container" style="float: left; margin-left: 10px; width: calc(100% - 183px);">

        <div class="header-form" style="padding: 10px 0; border-bottom: 1px solid #ddd; margin-bottom: 15px;">

          <label class="checkbox-inline"><input disabled type="checkbox" <?php if ($PdFormula == 'Y') {echo ' checked ';}?> name="PdFormula" id="PdFormula" value="Y">Paket ?</label>

          <label class="checkbox-inline"><input disabled type="checkbox" <?php if ($PdKonsy == 'Y') {echo ' checked ';}?> name="PdKonsy" id="PdKonsy" value="Y">Konsy ?</label>

          <label class="checkbox-inline"><input disabled type="checkbox" <?php if ($PdJasa == 'Y') {echo ' checked ';}?> name="PdJasa" id="PdJasa" value="Y">Jasa ?</label>

        </div>

        <div class="form-horizontal">

          <div class="form-group">

            <label class="col-sm-2 control-label text-left">Kode produk</label>

            <div class="col-sm-10">

              <input readonly type="text" class="form-control  required" name="PdANo" id="PdANo" value="<?php echo $PdANo ?>" placeholder="(AUTO)" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-sm-2 control-label text-left">Nama Produk</label>

            <div class="col-sm-10">

              <input readonly type="text" class="form-control required" name="PdNm" id="PdNm" value="<?php echo $PdNm ?>" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-sm-2 control-label text-left">Keterangan</label>

            <div class="col-sm-10">

              <input readonly type="text" class="form-control required" name="PdNmAlias" id="PdNmAlias" value="<?php echo $PdNmAlias ?>" />

            </div>

          </div>

          <?php if($AlsnPdLock != ""){?>
            <div class="form-group">
              <label class="control-label col-sm-2 text-left">Alasan Lock</label>
              <div class="col-sm-6">
                <textarea readonly class="form-control" rows="1"><?php echo $AlsnPdLock; ?></textarea>
              </div>
            </div>
          <?php } ?>

        </div>

      </div>

    </div>



    <div class="nav-tabs-custom col-sm-12">

      <ul class="nav nav-tabs">

        <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Detail Produk</a></li>
        <li class=""><a href="#tab2" data-toggle="tab" aria-expanded="false">Harga</a></li>
        <li class=""><a href="#tabfoto" data-toggle="tab" aria-expanded="false">Foto</a></li>
        <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="true">Riwayat Harga</a></li>
        <li class=""><a href="#tab4" data-toggle="tab" aria-expanded="false">Stok</a></li>
        <li class=""><a href="#tab5" onclick="info_promo()" data-toggle="tab" aria-expanded="false">Promo</a></li>
        <li class=""><a href="#tab9" onclick="daftar_fml()" data-toggle="tab" aria-expanded="false">Detail Paket</a></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane active" id="tab1">

          <!-- Info Produk -->

          <div class="form-horizontal">

            <div class="form-group">

              <label class="control-label col-sm-2 text-left">Merk </label>

              <div class="col-sm-8">

                <div class="input-group">

                  <input readonly type="text" class="form-control input-sm" name="MrANo" id="MrANo"  value="<?php echo $MrANo; ?>" style="width: 100px;">

                  <div class="input-group-btn" style="width: 100%;">

                    <input readonly type="text" class="form-control input-sm" name="MrNm" id="MrNm"  value="<?php echo $merk; ?>" />

                  </div>

                  <div class="input-group-btn">

                    <button type="button" onclick="javascript:window.open('<?php echo site_url("merek") ?>?q='+$('#MrANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>

                  </div>

                </div>

              </div>

            </div>


            <div class="bg-warning" id="ktg_old" style="padding: 10px 15px; margin: 0 -15px 10px;">

              <div class="form-group">

                <label class="control-label col-sm-2 text-left">Jenis Produk</label>

                <div class="col-sm-8">

                  <div class="input-group">

                    <input readonly type="text" class="form-control input-sm" name="JnsANo" id="JnsANo" value="<?php echo $JnsANo; ?>" style="width: 100px;">

                    <div class="input-group-btn" style="width: 100%;">

                      <input readonly type="text" class="form-control input-sm" name="jenis" id="jenis" value="<?php echo $jenis; ?>" />

                    </div>

                    <div class="input-group-btn">

                      <button type="button" onclick="javascript:window.open('<?php echo site_url("jenis") ?>?q='+$('#JnsANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>

                    </div>

                  </div>

                </div>

              </div>

              <div class="form-group">

                <label class="control-label col-sm-2 text-left">Kategori</label>

                <div class="col-sm-8">

                  <div class="input-group">

                    <input readonly type="text" class="form-control input-sm" name="KtgANo" id="KtgANo" value="<?php echo $KtgANo; ?>" style="width: 100px;">

                    <div class="input-group-btn" style="width: 100%;">

                      <input readonly type="text" class="form-control input-sm" name="kat" id="kat" value="<?php echo $kat; ?>" />

                    </div>

                    <div class="input-group-btn">

                      <button type="button" onclick="javascript:window.open('<?php echo site_url("kategori") ?>?q='+$('#KtgANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <div class="form-group">

              <label class="control-label col-sm-2 text-left">Supplier</label>

              <div class="col-sm-8">

                <div class="input-group">

                  <input type="text" class="form-control input-sm" readonly name="SpANo" id="SpANo" value="<?php echo $SpANo ?>" style="width: 100px;">

                  <div class="input-group-btn" style="width: 100%;">

                    <input type="text" class="form-control input-sm" readonly name="suplier" id="suplier" value="<?php echo $sup ?>" />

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

                    <input readonly type="text" class="form-control input-sm date2" name="expired" id="expired" value="<?php echo $expired; ?>" />

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Min Stok</label>

                  <div class="col-sm-6">

                    <input readonly type="text" class="form-control input-sm" name="PdMinStk" id="PdMinStk" value="<?php echo $PdMinStk; ?>" />

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Satuan</label>

                  <div class="col-sm-6">

                    <select disabled class="form-control input-sm select2" name="PdSat" id="PdSat">

                      <option value="<?php echo $PdSat; ?>"><?php echo $PdSat; ?></option>

                    </select>

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-6 control-label text-left">Ukuran</label>

                  <div class="col-sm-6">

                    <input readonly type="text" class="form-control input-sm" name="PdUkrn" id="PdUkrn" value="<?php echo $PdUkrn; ?>" />

                  </div>

                </div>

              </div>



              <div class="col-sm-4">

                <div class="form-group">

                  <label class="col-sm-4 control-label text-left">Warna</label>

                  <div class="col-sm-6">

                    <select disabled class="form-control input-sm select2" name="PdWarna" id="PdWarna" >

                      <option value="<?php echo $PdWarna; ?>"><?php echo $PdWarna; ?></option>

                    </select>

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-4 control-label text-left">Isi</label>

                  <div class="col-sm-6">

                    <input readonly type="text" class="form-control input-sm" name="PdIsi" id="PdIsi" value="<?php echo $PdIsi; ?>"/>

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-4 control-label text-left">Kw </label>

                  <div class="col-sm-6">

                    <input readonly type="text" class="form-control input-sm" name="PdKw" id="PdKw"  value="<?php echo $PdKw; ?>"/>

                  </div>

                </div>

                <div class="form-group">

                  <label class="col-sm-4 control-label text-left">Barcode suplier </label>

                  <div class="col-sm-6">

                    <input readonly type="text" class="form-control input-sm" name="PdNoAlter" id="PdNoAlter" value="<?php echo $PdNoAlter; ?>"/>

                  </div>

                </div>

              </div>

            </div>

            <div class="form-group">

              <label class="control-label col-sm-2 text-left">Keterangan</label>

              <div class="col-sm-8">

                <textarea readonly class="form-control" rows="3"><?php echo $PdKet ?></textarea>

              </div>

            </div>

          </div>

        </div>

        <!-- end tab 1 -->

        <div class="tab-pane" id="tab2">

          <div class="row" style="background: #ddd;padding: 9px;margin-bottom: 5px;">

            <div class="col-sm-6">

              <button type="button" id="btn_baru_hrg" class="btn btn-sm btn-default" onclick="sethrg_baru()" title="Tambah Baru"><i class="fa"> Rp</i></button>

              <button type="button" disabled id="btn_simpan_hrg" class="btn btn-sm btn-info" onclick="simpan_harga()" title="Simpan Bayar"><i class="fa fa-check"></i></button>

              <button type="button" disabled id="btn_close_hrg" class="btn btn-sm btn-danger" onclick="sethrg_close()" title="Batal"><i class="fa fa-close"></i></button>

            </div>

          </div>

          <div class="form-horizontal">

            <div class="form-group">

              <label class="col-sm-2 control-label text-left">Price List</label>

              <div class="col-sm-3">

                <input onkeyup="hitung_diskon()" type="text"  class="form-control clear-0 currency" name="pricelist" id="pricelist"  value="<?php echo $PdHrgPL; ?>" />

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

            <?php if (cek_akses('hjkmin')): ?>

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

                      <input type="text" onchange="hitung_diskon_prsnHJKmin()" name="hjk_min" onchange="" id="hjk_min" class="form-control input-sm currency text-right required" value="<?php echo $hjkmin; ?>">

                      <div class="input-group-btn">

                        <a onclick="copy_hjmin()" class="btn btn-danger btn-sm"><i class="fa fa-link"></i></a>

                      </div>

                    </div>

                  </div>

                </div>

              </div>

            <?php endif ?>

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

                  <input onchange="hitung_diskon_prsnHPP()" type="text" name="hpp" onchange="" id="hpp" class="form-control input-sm currency text-right required" value="<?php echo $hpp; ?>">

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

                <th>Pricelist</th>

                <th>HJK</th>

                <?php if (cek_akses('hjkmin')): ?>

                  <th>HJK Min</th>

                <?php endif ?>

                <?php if (cek_akses('hjkdis')): ?>

                  <th>Hrg Distributor</th>

                <?php endif ?>

                <?php if (cek_akses('hjkdismin')): ?>

                  <th>HJK JD Min</th>

                <?php endif ?>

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

                  <?php if (cek_akses('hjkmin')): ?>

                    <td><?php echo rp($his['PdHrgJKMinNet']); ?></td>

                  <?php endif ?>

                  <?php if (cek_akses('hjkdis')): ?>

                    <td><?php echo rp($his['PdHrgJDNet']); ?></td>

                  <?php endif ?>

                  <?php if (cek_akses('hjkdismin')): ?>

                    <td><?php echo rp($his['PdHrgJDMinNet']); ?></td>

                  <?php endif ?>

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

        <div class="tab-pane form-horizontal" id="tab4">

          <b style="color:red"><?php echo $PdNm; ?></b><br>

          <div class="form-group">

            <label class="control-label col-sm-1 text-left">Total Stok</label>

            <div class="col-sm-1">

              <input readonly readonly type="text" value="<?php echo $totalstok ?>" class="form-control">

            </div>

          </div>

          <?php 

          if (cek_akses('aksgh')) {

            $where = "";

          }else{

            $where = "AND GdHide='N' ";

          }

          ?>

          <table class="table table-bordered table-hover">

            <thead>

              <tr style="background: #00c0ef; color:white; height:40px;">

                <th style="font-size:12px"> Seri </th>

                <th style="font-size:12px"> Sisa Stok </th>
                <th data="booking" style="background: #ffb407;"> Booking </th>
                <?php
                $gd = $this->db->query("SELECT * from msgud where GdLock='N' and GdHide='N' and GdBS='N'")->result();
                foreach ($gd as $row) {
                  echo '<th style="font-size:12px"> '.$row->GdKd.' </th>';
                }
                ?>
              </tr>

            </thead>

            <tbody>

              <?php if ($stok) { ?>

                <?php   foreach ($stok as $stk): 

                  if ($stk['total']!=0 || $stk['booking']!=0) {

                    ?>

                    <tr>

                      <td style="font-size:12px"><?php echo $stk['seri']; ?></td>

                      <td style="font-size:12px"><?php echo ($stk['total']); ?></td>

                      <td style="font-size:12px"><?php echo $stk['booking']; ?></td>
                      <?php 
                      $gd = $this->db->query("SELECT * from msgud where GdLock='N' and GdHide='N' and GdBS='N'")->result();
                      foreach ($gd as $row) {
                        echo '<td style="font-size:12px">'.$stk[$row->GdKd].'</td>';
                      }

                      ?>
                    </tr>

                    <?php 

                  }

                endforeach ?>

              <?php }else{?>

                <tr><td colspan="25"><b style="text-align: center;">Stok Kosong</b></td></tr>

              <?php } ?>

            </tbody>

          </table>

          <?php 
          // $gd = $this->db->query("SELECT QtyAwal FROM trstok WHERE GdANo = 'yk06' LIMIT 1")->result();
          if($PdMinStk > $totalstok){ ?>
            <h3 style="text-align:center"><?php echo "Persediaan Stok Kurang = ".($PdMinStk-$totalstok) ?></h3>
          <?php } ?>

        </div>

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

            <div class="col-sm-4">

              <a target="_blank" href="<?php echo base_url('mutasi?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> Mutasi</a><br>

              <a target="_blank" href="<?php echo base_url('penyesuaian_stok?p='.$PdANo); ?>" class="btn btn-default btn-sm" style="margin-top: 10px;"><i class="fa fa-plus-circle fa-fw"></i> Penyesuaian Stok</a><br>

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

                <?php  if (cek_akses('hpp')) { ?>

                  <th class="text-right">Harga</th>

                <?php } ?>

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

                <?php  if (cek_akses('hpp')) { ?>

                  <th class="text-right">Harga</th>

                <?php } ?>

              </tr>

            </thead>

            <tbody>

            </tbody>

          </table>

        </div>

        <!-- Tab 9 Formula -->

        <div class="tab-pane" id="tab9">

          <a href="#" onclick="daftar_fml()" class="btn btn-sm btn-primary"><i class="fa fa-refresh"></i> Daftar Formula</a>

          <table id="tbl_daftarfml" class="table table-hover table-bordered">

            <thead>

              <tr>

                <th>Kode Produk</th>

                <th>Produk</th>

                <th>Merk</th>

                <th>QTY Fml</th>

                <th style="background: #3c8dbc;">Booking</th>

                <th style="background: #d60c0e;">Total*</th>

                <th>G08</th>

                <th>G10</th>

                <th>G11</th>

                <th>G12</th>

                <th>G131</th>

                <th>G14</th>

                <th>G15</th>

                <th>G16</th>

                <th>G17</th>

                <th>G18</th>

                <th>G19</th>

                <th>G20</th>

                <th>G21</th>

                <th>G88</th>

                <th>G89</th>

                <th>G22</th>

                <th>G99</th>

              </tr>

            </thead>

            <tbody>

            </tbody>

          </table>

          NB : Klick 2 X Pada Daftar Formula Untuk Menuju Menu Produk

          *Total stok termasuk booking

        </div>



        <div class="tab-pane" id="tabfoto">

          <div class="row" style="padding: 0 20px;">

            <div class="col-sm-6 text-center">

              <?php if (cek_akses("eft")): ?>

                <div class="btn-group" style="margin-bottom: 10px">

                  <button type="button" class="btn btn-primary btn-xs" onclick="$('#inp').click()">Ganti Foto</button>

                  <button type="button" class="btn btn-success btn-xs" id="btn_saveimg" onclick="save_img()">Simpan Foto</button>

                  <button type="button" class="btn btn-danger btn-xs" id="btn_clrimg">Hapus Foto</button>

                </div>

                <div class="alert alert-warning" id="ket_saveimg"  style="display: none;padding: 4px; margin-bottom:15px;">

                  <a href="#" class="close" aria-label="close" style="font-size: 16px;text-decoration: none;">&times;</a>

                  <p></p>

                </div>

              <?php endif ?>



              <img width="100%" src="<?php echo $foto==null?site_url('assets/images/no_photo_produk.png'):$foto ?>" alt="Foto Produk" id="img" class="img-thumbnail">

              <input type="file" accept="image/*" name="foto" id="inp" style="display: none;">

              <textarea id="foto" name="foto" style="display: none;"><?php echo $foto ?></textarea>

            </div>

          </div>

        </div>

      </div>

    </div>

    <div class="box-footer">

      <b><?php echo $PdLsUsr ?> pada <?php echo $PdLsUpd ?></b>

    </div>

  </div>

</div>

<script type="text/javascript">

  $('#tab2 input[type=text]').attr("readonly",true);

</script>



<script type="text/javascript">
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



  $('#btn_clrimg').click(function() {

    $('#img').attr('src',site+'assets/images/no_photo_produk.png');

    $('#foto').html('');

    $("#ket_saveimg").show();

    $("#ket_saveimg>p").html("Perubahan foto belum disimpan, silahkan klik tombol <b>Simpan</b> untuk menyimpan foto");

  });



  $("#ket_saveimg>a").click(function() {

    $("#ket_saveimg").hide();

  });



  function readFile() {

    if (this.files && this.files[0]) {

      var FR= new FileReader();

      FR.addEventListener("load", function(e) {

        document.getElementById("img").src       = e.target.result;

        document.getElementById("foto").innerHTML = e.target.result;

        $("#btn_saveimg").show();

        $("#ket_saveimg").show();

        $("#ket_saveimg>p").html("Perubahan foto belum disimpan, silahkan klik tombol <b>Simpan</b> untuk menyimpan foto");

      }); 

      FR.readAsDataURL( this.files[0] );

    }

  }

  document.getElementById("inp").addEventListener("change", readFile);



  function save_img() {

    post = {

      'PdANo':$("#tdetail input#PdANo").val(),

      'foto':$("textarea#foto").val(),

    }

    console.log(post);

    $.ajax({

      url: site+"produk/simpan_foto",

      type: "post",

      data : post

    })

    .done(function (data){

      dt = data.split("|");

      if (dt[0].trim()=="simpan") {

        showMsg('Informasi','Foto Produk  <strong>'+dt[1]+'</strong> berhasil disimpan');

        // show_detail(dt[1]);

      } else if(dt[0].trim()=='error') {

        showMsg('Peringatan','Foto Produk  <strong>'+dt[1]+'</strong> gagal disimpan');

        // show_detail(dt[1]);

      } else {

        showMsg('Peringatan',data);

      }

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+textStatus, errorThrosavewn);

      console.log(jqXHR.responseText);

    });

  }

</script>

