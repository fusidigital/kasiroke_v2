<link href='<?php echo base_url();?>assets/dist/summernote.css' rel='stylesheet' />
<style type="text/css">
  select.color-picker option {
    margin: 40px;
    background: rgba(0, 0, 0, 0.3);
    color: #fff;
    text-shadow: 0 1px 0 rgba(0, 0, 0, 0.4);
  }

  select.color-picker option[value="merah"] {
    background: red;
  }

  select.color-picker option[value="biru"] {
    background: blue;
  }

  select.color-picker option[value="hijau"] {
    background: green;
  }

  select.color-picker option[value="kuning"] {
    background: yellow;
  }

  select.color-picker option[value="hitam"] {
    background: black;
  }
  .btn-default.btn-on.active{background-color: #5BB75B;color: white;}
  .btn-default.btn-off.active{background-color: #DA4F49;color: white;}
  tr:nth-child(even) {
    background-color: #fff;
  }
  .table3 > th, td {
    border:none;
  }
</style>
<div class="content-wrapper" style="background: #eeeeee;">

<div class="row">
  <div class="col-sm-offset-1 col-sm-9">
  <section class="content-header" style="margin-bottom: 40px">
    <h1>
      <i class="fa fa-gear fa-spin fa-fw"></i>Setting
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="setting">Setting</a></li>
    </ol>
  </section>

    <section class="content" >
      <div class="action-container">
        <button id="btn_edit" title="Edit" onclick="update()" class="btn btn-block btn-primary">
          <i class="fa fa-pencil-square-o "></i>
        </button> 
        <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
          <i class="fa fa-check "></i>
        </button>
        <button id="btn_close"  onclick="keluar()"  disabled title="Close" class="btn btn-block btn-danger">
          <i class="fa fa-close "></i>
        </button>
      </div>

      <div class="nav-tabs-custom isi-container">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#ptab1" data-toggle="tab" aria-expanded="false"> General</a></li>
          <li><a href="#ptab2" data-toggle="tab" aria-expanded="false"> SQ</a></li>
          <li><a href="#ptab3" data-toggle="tab" aria-expanded="false"> Notifikasi</a></li>
          <li><a href="#ptab4" data-toggle="tab" aria-expanded="false"> Penjualan</a></li>
          <li><a href="#ptab5" data-toggle="tab" aria-expanded="false"> Tanda Tangan Cetakan</a></li>
        </ul>
        <div class="tab-content" style="padding: 0">  
          <div class="tab-pane active" id="ptab1" style="min-height: 450px;">
            <div class="box box-danger">
              <div class="box-body form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Nama Perusahan</label>
                  <div class="col-sm-9">
                    <input type="text" name="nmperusahaan" class="form-control editable" placeholder="QHOMEMART BJHOME" value="<?= getconfig('nmperusahaan') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Nama PT</label>
                  <div class="col-sm-9">
                    <input type="text" name="nmpt" class="form-control editable" placeholder="PT BANGUNAN JAYA MANDIRI" value="<?= getconfig('nmpt') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Alamat Perusahan</label>
                  <div class="col-sm-9">
                    <textarea class="form-control editable" name="alamat" rows="3"><?= getconfig('alamat') ?></textarea>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Kota</label>
                  <div class="col-sm-5">
                    <input type="text" name="kota" class="form-control editable" placeholder="Yogyakarta" value="<?= getconfig('kota') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Kode Cabang</label>
                  <div class="col-sm-2">
                    <input type="text" name="pre" maxlength="2" class="form-control editable" placeholder="yk" value="<?= getconfig('pre') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Phone / Fax</label>
                  <div class="col-sm-6">
                    <div class="input-group" style="width: 100%">
                      <input type="text" name="phone" class="form-control editable" placeholder="Nomor Telepon" value="<?= getconfig('phone') ?>">
                      <div class="input-group-btn" style="width: 50%">
                        <input type="text" name="fax" class="form-control editable" placeholder="Nomor Fax" value="<?= getconfig('fax') ?>" style="border-radius: 0 8px 8px 0">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">NPWP</label>
                  <div class="col-sm-5">
                    <input type="text" name="npwp" class="form-control editable" placeholder="Nomor Pokok Wajib Pajak" value="<?= getconfig('npwp') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Tanggal PKP</label>
                  <div class="col-sm-5">
                    <input type="text" name="tglpkp" class="form-control date date2 editable" placeholder="Tanggal PKP" value="<?= getconfig('tglpkp') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Tema Warna</label>
                  <div class="col-sm-3">
                    <select class="form-control color-picker editable" name="tema">
                      <option value="merah" <?= getconfig('tema')=="merah"?"selected":"" ?>>Merah</option>
                      <option value="biru" <?= getconfig('tema')=="biru"?"selected":"" ?>>Biru</option>
                      <option value="hijau" <?= getconfig('tema')=="hijau"?"selected":"" ?>>Hijau</option>
                      <option value="kuning" <?= getconfig('tema')=="kuning"?"selected":"" ?>>Kuning</option>
                      <option value="hitam" <?= getconfig('tema')=="hitam"?"selected":"" ?>>Hitam</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane" id="ptab2" style="min-height: 450px;">
            <div class="box box-danger">
              <div class="box-body form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">SQ Url Update</label>
                  <div class="col-sm-5">
                    <input type="text" name="url_upd" class="form-control editable" placeholder="Nomor Pokok Wajib Pajak" value="<?= getconfig('url_upd') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Versi SQ</label>
                  <div class="col-sm-5">
                    <input type="text" name="versi" class="form-control editable" placeholder="Nomor Pokok Wajib Pajak" value="<?= getconfig('versi') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Update</label>
                  <div class="col-sm-5">
                    <div class="btn-group" id="status" data-toggle="buttons">
                      <label class="btn btn-default btn-on btn-sm <?= getconfig('upd')=="Y"?"active":"" ?>">
                      <input type="radio" class="editable" value="Y" name="upd" <?= getconfig('upd')=="Y"?"checked":"" ?>>ON</label>
                      <label class="btn btn-default btn-off btn-sm <?= getconfig('upd')=="Y"?"":"active" ?>">
                      <input type="radio" class="editable" value="N" name="upd" <?= getconfig('upd')=="Y"?"":"checked" ?>>OFF</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane" id="ptab3" style="min-height: 450px;">
            <div class="box box-danger">
              <div class="box-body form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Notifikasi Sistem</label>
                  <div class="col-sm-5">
                    <div class="btn-group" id="status" data-toggle="buttons">
                      <label class="btn btn-default btn-on btn-sm <?= getconfig('ntf_sys')=="Y"?"active":"" ?>">
                      <input type="radio" class="editable" value="Y" name="ntf_sys" <?= getconfig('ntf_sys')=="Y"?"checked":"" ?>>ON</label>
                      <label class="btn btn-default btn-off btn-sm <?= getconfig('ntf_sys')=="Y"?"":"active" ?>">
                      <input type="radio" class="editable" value="N" name="ntf_sys" <?= getconfig('ntf_sys')=="Y"?"":"checked" ?>>OFF</label>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Notifikasi Email</label>
                  <div class="col-sm-5">
                    <div class="btn-group" id="status" data-toggle="buttons">
                      <label class="btn btn-default btn-on btn-sm <?= getconfig('ntf_email')=="Y"?"active":"" ?>">
                      <input type="radio" class="editable" value="Y" name="ntf_email" <?= getconfig('ntf_email')=="Y"?"checked":"" ?>>ON</label>
                      <label class="btn btn-default btn-off btn-sm <?= getconfig('ntf_email')=="Y"?"":"active" ?>">
                      <input type="radio" class="editable" value="N" name="ntf_email" <?= getconfig('ntf_email')=="Y"?"":"checked" ?>>OFF</label>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Notifikasi Ulang Setiap</label>
                  <div class="col-sm-3">
                    <div class="input-group">
                      <input type="text" name="notif_expired" class="form-control editable" placeholder="" value="<?= getconfig('notif_expired') ?>">
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-default">Menit</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane" id="ptab4" style="min-height: 450px;">
            <div class="box box-danger">
              <div class="box-body form-horizontal">
                <legend class="text-muted"><small>Penjualan</small></legend>
                <div class="form-group">
                  <label class="control-label col-sm-4 text-left">Default Tipe Pembayaran Cash</label>
                  <div class="col-sm-8">
                    <input type="hidden" name="byrdefault" id="byrdefault_id" value="<?= getconfig('byrdefault') ?>">
                    <div class="input-group" style="width: 100%">
                      <div class="input-group-btn" style="width: 100px;">
                        <input type="text" id="byrdefault_kd" class="form-control" readonly style="border-radius: 7px 0 0 7px" value="<?= $byrkd ?>">
                      </div>
                      <input type="text" id="byrdefault" class="form-control editable" placeholder="Cari Tipe Pembayaran" value="<?= $byrnm ?>">
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-4 text-left">Default Gudang Untuk POS</label>
                  <div class="col-sm-8">
                    <input type="hidden" name="gddefault" id="gddefault_id" value="<?= getconfig('gddefault') ?>">
                    <div class="input-group" style="width: 100%">
                      <div class="input-group-btn" style="width: 100px;">
                        <input type="text" id="gddefault_kd" class="form-control" readonly style="border-radius: 7px 0 0 7px" value="<?= $gdkd ?>">
                      </div>
                      <input type="text" id="gddefault" class="form-control editable" placeholder="Cari Gudang" value="<?= $gdnm ?>">
                    </div>
                  </div>
                </div>
                <legend class="text-muted"><small>Kategori</small></legend>
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Kategori Level 1</label>
                  <div class="col-sm-5">
                    <input type="text" name="kl0" class="form-control editable" placeholder="Nama Kategori Level 1" value="<?= getconfig('kl0') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Kategori Level 2</label>
                  <div class="col-sm-5">
                    <input type="text" name="kl1" class="form-control editable" placeholder="Nama Kategori Level 2" value="<?= getconfig('kl1') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Kategori Level 3</label>
                  <div class="col-sm-5">
                    <input type="text" name="kl2" class="form-control editable" placeholder="Nama Kategori Level 3" value="<?= getconfig('kl2') ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Kategori Level 4</label>
                  <div class="col-sm-5">
                    <input type="text" name="kl3" class="form-control editable" placeholder="Nama Kategori Level 4" value="<?= getconfig('kl3') ?>">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane" id="ptab5" style="min-height: 450px;">
            <div class="box box-danger">
              <div class="box-body form-horizontal">
                <legend class="text-muted"><small>Tandatangan PO</small></legend>
                <textarea class="summernote editable" name="fopo"><?= getconfig('fopo') ?></textarea>
                <legend class="text-muted"><small>Tandatangan PO By SO</small></legend>
                <textarea class="summernote editable" name="foposo"><?= getconfig('foposo') ?></textarea>
              </div>
            </div>
          </div>

        </div>
      </div>

    </section>
  </div>
  </div>
</div>

<script src="<?php echo base_url(); ?>assets/dist/summernote.min.js"></script>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type="text/javascript">
  $(document).ready(function() {
    keluar();
    $(".summernote").summernote({toolbar: false});
  });

  $('#byrdefault').autocomplete({
    serviceUrl: site+'autocomplete/tipe_bayar',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#byrdefault_id').val(data.id);
      $('#byrdefault').val(data.nama);
      $('#byrdefault_kd').val(data.kode);
    }
  });

  $('#gddefault').autocomplete({
    serviceUrl: site+'autocomplete/cari_gudang',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#gddefault_id').val(data.id);
      $('#gddefault').val(data.nama);
      $('#gddefault_kd').val(data.kode);
    }
  });

  function update() {
    $('input.editable').attr('readonly',false);
    $('select.editable').attr('disabled',false);
    $('textarea.editable').attr('disabled',false);
    $('input[type=radio]').attr('disabled',false);
    $('#btn_edit').attr("disabled",true);
    $('#btn_simpan').attr("disabled",false);
    $('#btn_close').attr("disabled",false);
  }

  function keluar() {
    $('input.editable').attr('readonly',true);
    $('select.editable').attr('disabled',true);
    $('textarea.editable').attr('disabled',true);
    $('input[type=radio]').attr('disabled',true);
    $('#btn_edit').attr("disabled",false);
    $('#btn_simpan').attr("disabled",true);
    $('#btn_close').attr("disabled",true);
  }

  function simpan() {
    inp = $('.tab-content').find('input,textarea,select');
    var post = {};
    for (var i = 0; i < inp.length; i++) {
      if ($(inp[i]).attr("type")=="radio") {
        if ($(inp[i]).is(":checked")) {
          post[$(inp[i]).attr('name')] = $(inp[i]).val();
        }
      } else {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
    }
    $.ajax({
      url: site+"setting/simpan",
      type: "post",
      data : post
    })
    .done(function (data){
      showMsg('Informasi',data);
      keluar();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
</script>