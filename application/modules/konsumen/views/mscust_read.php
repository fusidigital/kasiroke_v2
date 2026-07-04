<style type="text/css">
  input[type=text] {
    text-transform: uppercase;
  }
</style>
<form action="" method="post">
  <div class="box box-primary">
    <div class="box-body form-horizontal">
      <div class="col-md-6">
        <div class="form-group">
          <label class="col-md-3 control-label text-left">ID Customer</label>
          <div class="col-md-9">
            <input readonly type="text" class="form-control input-sm" name="CsANo" id="CsANo" value="<?php echo $CsANo; ?>" />
            <input type="hidden" name="CsLock" id="CsLock" value="<?php echo $CsLock; ?>" />
          </div>
        </div>  
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Nama Customer </label>
          <div class="col-md-9">
            <input type="text" readonly class="form-control input-sm capital" name="CsNm" id="CsNm" placeholder="Nama Customer" value="<?php echo $CsNm; ?>" />
            <input class="form-check-input" type="radio" disabled name="CsStatus" id="CsStatus" value="personal" <?php if($CsStatus=="personal"){echo 'checked';}else{echo '';}?> >
            <label class="form-check-label" for="CsStatus">Personal</label>&nbsp;&nbsp;&nbsp;
            <input class="form-check-input" type="radio" disabled name="CsStatus" id="CsStatus1" value="company" <?php if($CsStatus=="company"){echo 'checked';}else{echo '';}?> >
            <label class="form-check-label" for="CsStatus1">Company</label>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label class="col-md-6 control-label text-left">Jenis Member </label>
          <div class="col-md-6">
            <select class="form-control input-sm" disabled name="CsMbJenis" id="CsMbJenis">
              <option value="<?php echo $CsMbJenis; ?>"> <?php echo $CsMbJenis; ?></option>
            </select>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label class="col-md-6 control-label text-left">Kategori Customer </label>
          <div class="col-md-6">
            <select class="form-control input-sm" disabled name="CsKtg" id="CsKtg">
              <option value="<?php echo $CsKtg; ?>"> <?php echo $CsKtg; ?></option>
              <option value="BBMI">BBMI</option>
              <option value="KONSUMEN">KONSUMEN</option>
              <option value="TOKO">TOKO</option>
              <option value="DOORTODOOR">DTD</option>
            </select>
          </div>
        </div>
      </div>
      <div class="nav-tabs-custom col-md-12">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Detail</a></li>
          <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Kartu Member</a></li>
          <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
        </ul>
        <div class="tab-content bg">
          <div class="tab-pane active" id="tab1">
            <legend>Detail</legend>
            <div class="row" style="margin: 0">
              <div class="col-md-5">
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">No. HP</label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm" name="CsCP" id="CsCP" value="<?php echo $CsCP; ?>" placeholder="Nomor HP 1"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">No. HP 2</label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm" name="CsCPDua" id="CsCPDua" value="<?php echo $CsCPDua; ?>" placeholder="Nomor HP 2"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">NIK</label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm" name="CsNIK" id="CsNIK" value="<?php echo $CsNIK; ?>" placeholder="Nomor Induk Kependudukan"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Email </label>
                  <div class="col-md-9">
                    <input readonly type="email" class="form-control input-sm" name="CsEmail" id="CsEmail"  value="<?php echo $CsEmail; ?>" placeholder="Alamat Email"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Agama</label>
                  <div class="col-md-9">
                    <select disabled class="form-control input-sm" name="CsAgama" id="CsAgama">
                      <option></option>
                      <option value="ISLAM" <?php echo $CsAgama=="ISLAM"?"selected":""; ?>>ISLAM</option>
                      <option value="KRISTEN" <?php echo $CsAgama=="KRISTEN"?"selected":""; ?>>KRISTEN</option>
                      <option value="KATOLIK" <?php echo $CsAgama=="KATOLIK"?"selected":""; ?>>KATOLIK</option>
                      <option value="HINDU" <?php echo $CsAgama=="HINDU"?"selected":""; ?>>HINDU</option>
                      <option value="BUDHA" <?php echo $CsAgama=="BUDHA"?"selected":""; ?>>BUDHA</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Alamat</label>
                  <div class="col-md-9">
                    <textarea disabled class="form-control input-sm capital" name="CsAlmt" id="CsAlmt"><?php echo $CsAlmt; ?></textarea>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Kota</label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm capital" name="CsKota" id="CsKota" placeholder="Kota" value="<?php echo $CsKota; ?>" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Telepon</label>
                  <div class="col-md-9">
                    <input readonly type="number" class="form-control input-sm" name="CsTelp" id="CsTelp" value="<?php echo $CsTelp; ?>" placeholder="Nomor Telepon"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Fax</label>
                  <div class="col-md-9">
                    <input readonly type="number" class="form-control input-sm" name="CsFax" id="CsFax" value="<?php echo $CsFax; ?>" placeholder="Nomor Fax"/>
                  </div>
                </div>
              </div>

              <div class="col-md-5 col-sm-offset-1">
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Tanggal Lahir </label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm date2" name="CsTglLhr" id="CsTglLhr" value="<?php echo $CsTglLhr; ?>" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Bank</label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm capital" name="CsBank" id="CsBank" value="<?php echo $CsBank; ?>" placeholder="Bank"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Pekerjaan</label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm" name="CsPekerjaan" id="CsPekerjaan" value="<?php echo $CsPekerjaan; ?>" placeholder="Pekerjaan"/>
                  </div>
                </div>
                 <div class="form-group">
                  <label class="col-md-3 control-label text-left">Profesi</label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm" name="CsProfesi" id="CsProfesi" value="<?php echo $CsProfesi ?>" placeholder="Profesi"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">NPWP</label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm" name="CsNPWP" id="CsNPWP" value="<?php echo $CsNPWP; ?>" placeholder="Nomor NPWP"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Keterangan</label>
                  <div class="col-md-9">
                    <textarea readonly class="form-control input-sm" name="CsKet" id="CsKet"><?php echo $CsKet; ?></textarea>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Limit</label>
                  <div class="col-md-9">
                    <div class="input-group">
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-sm btn-default">RP</button>
                      </div>
                      <input readonly type="text" class="form-control input-sm currency" name="CsLimit" id="CsLimit" value="<?php echo $CsLimit==""?"0":rp($CsLimit); ?>" placeholder="Limit Customer"/>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Sisa Limit</label>
                  <div class="col-md-9    ">
                    <div class="input-group">
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-sm btn-default">RP</button>
                      </div>
                      <input readonly type="text" class="form-control input-sm currency" name="Sisalimit" id="Sisalimit" value="<?php echo rp($CsLimit-$CsSisaLimit); ?>" placeholder="Sisa Limit Customer"/>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="tab2">
            <legend>Kartu Member</legend>
            <div class="row" style="margin: 0;">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">No. Kartu</label>
                  <div class="col-md-9">
                    <input readonly type="number" class="form-control input-sm" name="CsMbNo" id="CsMbNo" value="<?php echo $CsMbNo; ?>" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Nama di Kartu</label>
                  <div class="col-md-9">
                    <input readonly type="text" class="form-control input-sm capital" name="CsMbNm" id="CsMbNm" value="<?php echo $CsMbNm; ?>" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Tgl Expired</label>
                  <div class="col-md-5">
                    <input readonly type="text" class="form-control input-sm date2" name="CsMbExp" id="CsMbExp" value="<?php echo $CsMbExp; ?>" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Tempo</label>
                  <div class="col-md-4">
                    <div class="input-group">
                      <input readonly type="number" min=0 class="form-control input-sm" name="CsTempo" id="CsTempo" value="<?php echo $CsTempo==""? 0 : $CsTempo; ?>" />
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-sm btn-default">Hari</button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Point Member </label>
                  <div class="col-md-4">
                    <div class="input-group">
                      <input readonly type="number" class="form-control input-sm" name="CsPoinAwal" id="CsPoinAwal" value="<?php echo $CsPoinAwal; ?>" />
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-sm btn-default">Point</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="tab3">
            <button type="button" class="btn btn-warning" onclick="javascript:window.open('<?=site_url()?>so?q=<?=$CsANo?>&kolom=a.CsANo','_blank');">SO (Sales Order)</button>
          </div>
          <!-- end tab -->
        </div>
      </div>
    </div>
    <div style="padding-left: 20px; padding-bottom: 10px;">
      <b><?php echo $user ?> Pada : <?php echo $tgl ?></b>
    </div>
  </div>
</form>
<script type="text/javascript">
  $('#CsCP').mobilePhoneNumber({defaultPrefix: '+62'})
  $('#CsCPDua').mobilePhoneNumber({defaultPrefix: '+62'})
</script>
