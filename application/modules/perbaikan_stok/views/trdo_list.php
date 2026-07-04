<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Perbaikan Delivery Order 
    </h1>
  </section>

  <section class="content">
    <div class="action-container">

    </div>
    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">

      </ul>
      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <!-- list -->
          <div class="box box-danger">
            <div class="box-header form-horizontal" style="padding-bottom: 0;">
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-3 col-sm-offset-3"> 
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="a.DOANo"> DO #</option>
                      <option value="a.DOTgl">Tgl DO</option>
                      <option value="c.SOTipe">Tipe SO</option>
                      <option value="b.GdKd">Gudang</option>
                      <option value="a.DOKet">Keterangan</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <div class="input-group input-group-sm">
                      <?php 
                      $q = "";
                      if ($this->input->get('q')) {
                        $q = $this->input->get('q');
                        $q = str_replace_first("_","/",$q);
                      }
                      ?>
                      <input type="text" placeholder="Tekan Enter" class="form-control" name="q" value="<?php echo $q ?>" id="keyword" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
                    <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                      <option value="d.PdANo">Kode Produk</option>
                      <option value="e.PdNm">Nama Produk</option>
                      <option value="e.MrANo">Kode Merk</option>
                      <option value="f.MrNm">Nama Merk</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <?php
                    $p = "";
                    if ($this->input->get('p')) {
                      $p = $this->input->get('p');
                    }
                    ?>
                    <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="kode" id="kode" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                  </div>
                </div>

              </div>

              <?php echo $this->ajax_pagination->create_script() ?>
              <div class="box-body" id="tbl_data">
                <div class="table-responsive" >
                  <table class="table table-bordered" >
                    <thead>
                      <tr>
                        <th data="a.DOANo" class="text-center"><i class="fa fa-print fa-fw"></i></th>
                        <th data="a.DOANo" class="text-center">No</th>
                        <th data="a.DOTgl" class="text-center">Tanggal DO</th>
                        <th data="c.SOTipe" class="text-center">Tipe SO</th>
                        <th data="a.DOANo" class="text-center">DO #</th>
                        <th data="b.GdKd" class="text-center">Gudang</th>
                        <th data="a.DOKet" class="text-center">Keterangan</th>
                        <th data="a.DOTglBK" class="text-center">Tanggal BK</th>
                        <th data="a.DONmSopir" class="text-center">Sopir</th>
                        <th data="IF(a.DOBookTgl='','N','Y')" class="text-center">Booking</th>
                        <th data="a.DOBookTgl" class="text-center">Tgl Boking</th>
                      </tr>
                    </thead>
                    <tbody>

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <!-- end of list -->
          </div>
        </div>
      </div>

    </section>
  </div>


  <div class="modal fade bs-example-modal-md" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Perbaikan</h4>
        </div>
        <div class="modal-body">

          <div class="form-group">
            <label>Gudang Sebelumnya</label>
            <input readonly type="text" id="gdkd" class="form-control">
          </div>
          <div class="form-group">
            <label>Gudang</label>
            <select class="form-control" id="GdANo" name="GdANo">
              <?php  $gudang = $this->db->query("SELECT * from msgud where GdLock='N' and GdHide='N' order by GdKd")->result();
              foreach ($gudang as $key){ ?>
                <option value="<?= $key->GdANo ?> "><?= $key->GdKd ?> <?=$key->GdNm ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <input type="text" id="DOANo" class="form-control">
          </div>
          
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-danger" onclick="proses()"><i class="fa fa-refresh"></i> Perbaiki</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript">
    var site = "<?php echo site_url();?>";
    getData(0);


    function perbaiki(doano,gd){
      if (doano.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalHapus #DOANo').val(doano);
        $('#modalHapus #gdkd').val(gd);
        $('#modalHapus #btnhapus').val(doano);
        $('#modalHapus').modal('show');
      }
    }

    function proses() {
      var GdANo = $("#modalHapus #GdANo").val();
      var DOANo = $("#modalHapus #DOANo").val();
      var gdkd = $("#modalHapus #gdkd").val();
      if (DOANo=="") {
        showMsg("Peringatan","Belum dilipih");
      }else{
        $.ajax({
          url: site+"perbaikan_stok/perbaiki",
          type: "post",
          data: {'DOANo':DOANo, 'GdANo':GdANo,'gdkd':gdkd}
        })
        .done(function (data){
          $('#modalHapus').modal('hide');
          if (data.trim()=="OK") {

          } else if(data.trim()=="notfound"){
            showMsg("Peringatan","Data tidak ditemukan");
          }
          getData();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }
  </script>