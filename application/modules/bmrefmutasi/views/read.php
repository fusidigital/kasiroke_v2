<style type="text/css">
  .form-horizontal .control-label.text-left{
    text-align: left !important;
  }
  .form-horizontal .control-label.text-left:after{
    content: ":";
    position: absolute;
    right: 5px;
  }
  .form-horizontal .form-group{
    margin-left: 0;
    margin-right: 0;
  }
</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Transaksi BM / Barang Masuk Ref. BK Mutasi
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url('bmrefmutasi') ?>">Data BM Ref. BK Mutasi</a></li>
      <li class="active"><a>Read BM Ref. BK Mutasi</a></li>
    </ol>
  </section>
  <section class="content">
    <div class="box box-primary">
      <div class="box-header">
        <?php echo anchor(site_url('bmrefmutasi'),'<i class="fa fa-arrow-left"></i> Back', 'class="btn btn-danger"'); ?>
        <a href="<?php echo site_url('bmrefmutasi/update/'.str_replace("/","-",$MMANo)) ?>" class="btn btn-success" ><i class="fa fa-pencil"></i> Edit</a>
        <a href="<?php echo site_url('bmrefmutasi/pdf/'.str_replace("/","-",$MMANo)) ?>" class="btn btn-default" target="blank"><i class="fa fa-print"></i> Cetak</a>
      </div>
      <div class="box-body">
        <?php if ($this->session->userdata('message')!=NULL): ?>
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times"></i></button>
            <h4><i class="icon fa fa-info-circle"></i> Informasi!</h4>
            <?php echo $this->session->userdata('message') ?>
          </div>
        <?php endif ?>
        <section class="col-md-5">
          <div class="form-group col-md-12">
            <label class="control-label">Gudang Tujuan</label>
            <div class="input-group">
              <div class="input-group-btn" style="min-width:120px">
                <input type="text" class="form-control " readonly name="GdKd" value="<?php echo $GdKd ?>" placeholder="Kode Gudang" id="GdKd">
              </div>
              <input type="text" class="form-control" name="gdnama" value="<?php echo $GdNm ?>" id="GdNama" readonly>
              <input type="hidden" class="form-control" name="GdANo" value="<?php echo $GdANo ?>" id="GdANo">
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
          <div class="form-group col-md-12">
            <label for="char">Ref. BK Mutasi #</label>
            <div class="input-group">
              <input type="hidden" class="form-control" name="MuANo" value="<?php echo $MuANo ?>" id="MuANo">
              <input type="text" class="form-control" name="MKANo" <?php echo $button=="Update"?"readonly":"" ?> readonly id="MKANo" placeholder="Nomor Mutasi Referensi" value="<?php echo $MKANo ?>" />
              <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url() ?>'+'bkrefmutasi/read/'+$('#MKANo').val().replace('/','-'),'_blank');" class="btn btn-default" title="Link BK Mutasi"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
          <div class="form-group col-md-12">
            <label for="char">BM Ref. BK Mutasi#</label>
            <input type="text" class="form-control" readonly name="MMANo" id="MMANo" placeholder="Nomor BK Ref. Mutasi" value="<?php echo $MMANo ?>" />
          </div>
        </section>
        <section class="col-md-offset-3 col-md-4">
          <div class="form-group">
            <label for="char">Tanggal BM</label>
            <input type="text" class="form-control" readonly name="tgl" id="tgl" placeholder="Tanggal" value="<?php echo $MMTgl ?>" />
          </div>
        </section>

        <div class="nav-tabs-custom col-md-12" id="mk_tab">
          <ul class="nav nav-tabs">
            <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
            <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
          </ul>
          <div class="tab-content">
            <!-- /.tab-pane -->
            <div class="tab-pane" id="tab1">
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Keterangan</label>
                  <div class="col-sm-5">
                    <textarea class="form-control" readonly name="mmket" id="mmket" rows="3"><?php echo $MMKet ?></textarea>
                  </div>
                </div>
              </div>
              <legend>Informasi Referensi BK Mutasi</legend>
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Tanggal BK Mutasi</label>
                  <div class="col-sm-3">
                    <input readonly type="text" name="tglmk" id="tglmk" class="form-control" value="<?php echo $MKTgl;?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Ket. BK Mutasi</label>
                  <div class="col-sm-5">
                    <textarea readonly class="form-control" name="mkket" id="mkket" rows="3"><?php echo $MKKet ?></textarea>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label text-left col-sm-2">Gudang Sumber</label>
                  <div class="col-sm-5">
                    <div class="input-group">
                      <div class="input-group-btn" style="min-width:150px">
                        <input type="text" class="form-control " name="GdKd1" readonly value="<?php echo $GdKd1!=NULL?$GdKd1:'' ?>" placeholder="ID/Nama Gudang" id="GdKd1" >
                      </div>
                      <input type="text" class="form-control" name="GdNama1" value="<?php echo $GdKd1!=NULL?$GdNm1:'' ?>" id="GdNama1" readonly>
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo1').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label text-left col-sm-2">Gudang Tujuan</label>
                  <div class="col-sm-5">
                    <div class="input-group">
                      <div class="input-group-btn" style="min-width:150px">
                        <input type="text" class="form-control" name="GdKd2" readonly value="<?php echo $GdKd2!=NULL?$GdKd2:'' ?>" placeholder="ID/Nama Gudang" id="GdKd2" >
                      </div>
                      <input type="text" class="form-control" name="GdNama2" value="<?php echo $GdKd2!=NULL?$GdNm2:'' ?>" id="GdNama2" readonly>
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo2').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- /.tab-pane -->
            <div class="tab-pane active" id="tab2">
              <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
              <div class="col-md-12" style="margin-top:15px;">
                <div class="table-responsive">
                  <table class="table table-bordered " id="tbl_produk">
                    <thead>
                      <tr>
                        <th class="text-center">Nomor Produk</th>
                        <th class="text-center">Nama Produk</th>
                        <th class="text-center">Merk</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-center">Seri</th>
                        <th class="text-center">Qty Mutasi</th>
                        <th class="text-center">Qty dikirim</th>
                        <th class="text-center">Sudah diterima</th>
                        <th class="text-center">Qty Terima</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <!-- end tab -->
          </div> <!-- konten -->
        </div>

      </div>
      <div class="box-footer">
      </div>
    </div>
  </section>
</div>

<div class="modal fade bs-example-modal-sm" id="dlg" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-warning text-warning"></i> Peringatan!</h4>
      </div>
      <div class="modal-body">
        <p>Harap isi jumlah barang yang diterima (Qty Terima) minimal 1</p>
        <p class="text-right">
          <button type="button" class="btn btn-warning" data-dismiss="modal">OK</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";

  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function () {
    tampil_pd();
  });

  function tampil_pd() {
    MMANo = $('#MMANo').val();
    if (MMANo!='') {
      $.ajax({
        url: site+"bmrefmutasi/get_produk/read",
        type: "post",
        data: {'MMANo':MMANo}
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
    } else {
      $("#tbl_produk tbody").html("");
    }
  }


</script>