<style>
  #btn_jt {
    position: absolute;
    top: 85px;
    right: 20px;
  }
</style>

<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      PO (Invoice Pembelian)
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>PURCHASE ORDER</a></li>
    </ol>

  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-default btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle fa-2x"></i></button>
      <button type="button" id="btn_edit" class="btn btn-warning btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil fa-2x"></i></button>
      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o fa-2x"></i></button>
      <div class="action-devider"></div>
      <a disabled="true" onclick="javascript:window.open('<?php echo site_url("blrefbm/pdf") ?>/'+$('#detail #BLANo').val().replace('/','_')+'/cek','_blank');" id="btn_cetak" title="Cetak Struk" class="btn btn-default btn-block">
        <i class="fa fa-print fa-2x"></i>
      </a>

      <!-- <div class="action-devider"></div> -->
      <!-- <button type="button" id="btn_auto" class="btn btn-default btn-block" title="Auto BL" onclick="btn_auto()"><i class="fa fa-play-circle-o fa-2x"></i></button> -->

      <div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check fa-2x"></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times fa-2x"></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail PO</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar PO</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
        </div>

        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
            <div class="box-header form-horizontal" style="padding-bottom: 0;">
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-3 col-sm-offset-3">
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="a.BLANo">Referensi #</option>
                      <option value="a.BLTgl">Tanggal</option>
                      <option value="d.SpANo">Kode Supplier</option>
                      <option value="d.SpNm">Nama Supplier</option>
                      <option value="a.BLInvoice">No Invoice</option>
                      <option value="a.BLKet">Keterangan</option>
                      <option value="b.DBLFaktur">No Faktur</option>
                    </select>

                  </div>

                  <div class="col-sm-6">
                    <div class="input-group input-group-sm">
                      <?php
                      $q = "";
                      if ($this->input->get('q')) {
                        $q = $this->input->get('q');
                        $q = str_replace_first("_", "/", $q);
                      }

                      $p = "";
                      if ($this->input->get('p')) {
                        $p = $this->input->get('p');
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
                  <label class="col-sm-6 control-label">Jenis Referensi :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="select1" disabled id="select1" onchange="getData(0)">
                      <option value="B">BM</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status KB/Kontra Bon :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="kb" id="kb" onchange="getData(0)">
                      <option value=""></option>
                      <option value="SUDAH KB">Sudah KB</option>
                      <option value="BELUM KB">Belum KB (ALL)</option>
                      <option value="BELUM KB <30">Belum KB (Kurang Dari 30 Hari)</option>
                      <option value="BELUM KB 30" <?= $act == "expired" ? "selected" : "" ?>>Belum KB (Lebih Dari 30 Hari)</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
                    <select class="form-control input-sm text-right" name="kode_field_sup" id="kode_field_sup">
                      <option value="d.SpANo">Kode Supplier</option>
                      <option value="e.SpNm">Nama Supplier</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm" name="input1" id="input1" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                  </div>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="input-group">
                  <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                    <option value="a.BLANo">Referensi #</option>
                    <option value="a.BLTgl">Tanggal</option>
                    <option value="d.SpANo">Kode Supplier</option>
                    <option value="d.SpNm">Nama Supplier</option>
                    <option value="a.BLInvoice">No Invoice</option>
                    <option value="a.BLKet">Keterangan</option>
                  </select>

                  <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                    <span class="label label-default"> Sudah KB</span>
                    <span class="label label-warning"> Belum KB</span>
                    <span class="label label-danger"> Belum KB Lebih Dari 30 Hari</span>
                  </span>
                </div>
              </div>

              <div class="col-sm-6">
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
                    <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="input2" id="input2" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                  </div>
                </div>
              </div>

            </div>

            <?php echo $this->ajax_pagination->create_script() ?>

            <div class="box-body" id="tbl_data">
              <div class="table-responsive">
                <table class="table table-bordered table-responsive">
                  <thead>
                    <tr>
                      <th class="text-center">Tanggal</th>
                      <th class="text-center">Ref.</th>
                      <th class="text-center">Referensi #</th>
                      <th class="text-center">Total</th>
                      <th class="text-center">Kode Supplier</th>
                      <th class="text-center">Nama Supplier</th>
                      <th class="text-center">No Invoice</th>
                      <th class="text-center">Keterangan</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Jurnal Transaksi-->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="myModalLabel">Laporan Jurnal Transaksi</h4>
      </div>
      <div class="modal-body">
        <table class="table">
          <thead>
            <tr>
              <th>Akun</th>
              <th>Debit</th>
              <th>Kredit</th>
            </tr>
          </thead>
          <tbody id="modalTableBody">
            <!-- Data tabel akan ditampilkan di sini -->
          </tbody>
        </table>
        <div class="text-right">
          <strong>Total Debit:</strong> <span id="totalDebit"></span><br>
          <strong>Total Kredit:</strong> <span id="totalKredit"></span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus BL</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus BL dengan nomor <strong><span id="hps_do"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="do_hapus($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="dlg_approve" tabindex="-1" role="dialog" aria-labelledby="dlg_approve">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <input type="hidden" id="inputBLANo" name="BLANo" value="">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Approval</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="char">Tanggal Approval :</label>
          <input readonly type="text" class="form-control" name="tgl_approve" id="tgl_approve" value="<?php echo date('d/m/Y') ?>" />
        </div>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="approval_ok()"><i class="fa fa-check"></i> Approve</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal bs-example-modal-sm" id="dlg_batalapr" tabindex="-1" role="dialog" aria-labelledby="dlg_batalapr">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Approval</h4>
      </div>
      <div class="modal-body">
        <p>Yakin akan membatalkan approval ?</p>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="approval_ok()"><i class="fa fa-check"></i> Batalkan Approval</button>
        </p>
      </div>
    </div>
  </div>
</div>


<script type="text/javascript">
  var site = "<?php echo site_url(); ?>";

  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });

  $(document).ready(function() {
    <?php if ($act == "create" && $id_sct != null) : ?>
      baru('<?php echo $id_sct ?>');
    <?php else : ?>
      //show_detail("", false);
    <?php endif ?>

    <?php if ($act != "expired") : ?>
      // cek_bl30h();
    <?php endif ?>

    getData(0);
  });

  function btn_auto() {
    if (<?php echo cek_akses('aubl') ? "1" : "0"; ?> == 0) {
      showMsg("Peringatan", "Anda Tidak Punya Akses");
    } else {
      $.ajax({
          url: site + "blrefbm/autobl/cek",
          dataType: 'JSON',
          type: "get",
          data: ""
        })

        .done(function(data) {
          if (data.status == "1") {
            swal("Konfirmasi", data.message, {
              buttons: {
                cancel: "Tidak",
                yes: {
                  text: "Ya, Proses Auto",
                  value: "1",
                },
              },

            }).then((val) => {
              if (val != null) {
                $.ajax({
                    url: site + "blrefbm/autobl",
                    dataType: 'JSON',
                    type: "get",
                    data: ""
                  })

                  .done(function(data) {
                    if (data.status == "1") {
                      swal("Konfirmasi", data.message, {
                        buttons: {
                          yes: {
                            text: "OK",
                            value: "1",
                          },
                        },

                      }).then((val) => {
                        if (val != null) {
                          window.location.replace('<?php echo site_url("blrefbm") ?>');
                        }
                      })

                    } else {
                      showMsg("Peringatan", "Gagal melakukan proses auto BL");
                    }

                  })
              }
            });

          } else {
            showMsg("Peringatan", "Data tidak ditemukan");
          }

        })
        .fail(function(jqXHR, textStatus, errorThrown) {
          console.error("The following error occurred: " + textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
    }
  }

  function valid(paren) {
    input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
    $('.form-group').removeClass("has-error");
    is_valid = true;
    for (var i = 0; i < input.length; i++) {
      label = $(input[i]).closest('.form-group').find('label').text();
      if ($(input[i]).val().trim() == '') {
        swal("Peringatan", "Kolom " + label + " wajib diisi", "error").then((value) => {
          $(input[i]).closest(".form-group").addClass("has-error");
          $(input[i]).focus();
          if (!$(input[i]).is(":visible")) {
            $(".isi-container a[href='#tab1']").tab('show');
          }
        });

        is_valid = false;
        break;
      }

      if ($(input[i]).attr('type') == "number" && $(input[i]).val() != '') {
        if (parseFloat($(input[i]).val().trim()) <= 0) {
          swal("Peringatan", "Kolom " + label + " tidak boleh 0", "error").then((value) => {
            $(input[i]).closest(".form-group").addClass("has-error");
            $(input[i]).focus();
          });

          is_valid = false;
          break;
        }
      }

    }
    return is_valid;
  }

  function ganti_tab(tab) {
    $('.isi-container a[href="#' + tab + '"]').tab('show');
  }

  function edit_faktur() {
    if (<?php echo cek_akses('fpbl') ? "1" : "0"; ?> == 0) {
      showMsg("Peringatan", "Anda Tidak Punya Akses");
    } else {
      BLANo = $("#detail input#BLANo").val();
      if (BLANo.trim() == "") {
        showMsg("Peringatan", "Silahkan pilih data dahulu");

      } else {
        ganti_tab('detail');
        $('#btn_baru').attr("disabled", true);
        $('#btn_auto').attr("disabled", true);
        $('#btn_edit').attr("disabled", true);
        $('#btn_edit_faktur').attr("disabled", true);
        $('#btn_hapus').attr("disabled", true);
        $('#btn_cetak').attr("disabled", true);
        $('#btn_simpan').removeAttr("disabled");
        $('#btn_batal').removeAttr("disabled");

        $.ajax({
            url: site + "blrefbm/update_faktur",
            type: "post",
            data: {
              'BLANo': BLANo
            }
          })

          .done(function(data) {
            if (data.trim() != "notfound") {
              $("#detail").html(data);
            } else {
              showMsg("Peringatan", "Data tidak ditemukan");
            }

          })
          .fail(function(jqXHR, textStatus, errorThrown) {
            console.error("The following error occurred: " + textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
      }
    }
  }



  function show_detail(BLANo = "", tab = true) {

    if (tab) {

      ganti_tab("detail");

    }

    $('#btn_baru').removeAttr("disabled");

    $('#btn_auto').removeAttr("disabled");

    $('#btn_edit').removeAttr("disabled");

    $('#btn_edit_faktur').removeAttr("disabled");

    $('#btn_hapus').removeAttr("disabled");

    $('#btn_cetak').removeAttr("disabled");

    $('#btn_simpan').attr("disabled", true);

    $('#btn_batal').attr("disabled", true);

    $.ajax({

        url: site + "blrefbm/read",

        type: "post",

        data: {
          'BLANo': BLANo
        }

      })

      .done(function(data) {

        $("#detail").html(data);

      })

      .fail(function(jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: " + textStatus, errorThrown);

        console.log(jqXHR.responseText);

      });

  }



  function baru(id = "") {

    if (<?php echo cek_akses('blbm-1') ? "1" : "0"; ?> == 0) {

      showMsg("Peringatan", "Anda Tidak Punya Akses");

    } else {

      ganti_tab('detail');

      $('#btn_baru').attr("disabled", true);

      $('#btn_auto').attr("disabled", true);

      $('#btn_edit').attr("disabled", true);

      $('#btn_hapus').attr("disabled", true);

      $('#btn_edit_faktur').attr("disabled", true);

      $('#btn_cetak').attr("disabled", true);

      $('#btn_simpan').removeAttr("disabled");

      $('#btn_batal').removeAttr("disabled");

      if (id != "") {
        id = "/" + id
      }

      $.ajax({

          url: site + "blrefbm/create" + id,

          type: "post"

        })

        .done(function(data) {

          $("#detail").html(data);

        })

        .fail(function(jqXHR, textStatus, errorThrown) {

          console.error("The following error occurred: " + textStatus, errorThrown);

          console.log(jqXHR.responseText);

        });

    }

  }



  function edit() {

    var tgl = $("#detail input#bl_tgl").val();

    if (cek_lock(tgl) == "0") {

      showMsg("Peringatan", "Periode Sudah Di Kunci");

      return false;

    }

    if (<?php echo cek_akses('blbm-2') ? "1" : "0"; ?> == 0) {

      showMsg("Peringatan", "Anda Tidak Punya Akses");

    } else {

      if ($('#sts_kb').val() != "") {

        showMsg("Peringatan", "BL Sudah Ada Kontrabon, Tidak bisa di Edit/Hapus");

      } else {

        BLANo = $("#detail input#BLANo").val();

        if (BLANo.trim() == "") {

          showMsg("Peringatan", "Silahkan pilih data dahulu");

        } else {

          ganti_tab('detail');

          $('#btn_baru').attr("disabled", true);

          $('#btn_auto').attr("disabled", true);

          $('#btn_edit').attr("disabled", true);

          $('#btn_hapus').attr("disabled", true);

          $('#btn_edit_faktur').attr("disabled", true);

          $('#btn_cetak').attr("disabled", true);

          $('#btn_simpan').removeAttr("disabled");

          $('#btn_batal').removeAttr("disabled");

          $.ajax({

              url: site + "blrefbm/update",

              type: "post",

              data: {
                'BLANo': BLANo
              }

            })

            .done(function(data) {

              if (data.trim() != "notfound") {

                $("#detail").html(data);

              } else {

                showMsg("Peringatan", "Data tidak ditemukan");

              }

            })

            .fail(function(jqXHR, textStatus, errorThrown) {

              console.error("The following error occurred: " + textStatus, errorThrown);

              console.log(jqXHR.responseText);

            });

        }

      }

    }

  }



  function hapus() {

    var tgl = $("#detail input#bl_tgl").val();

    if (cek_lock(tgl) == "0") {

      showMsg("Peringatan", "Periode Sudah Di Kunci");

      return false;

    }

    if (<?php echo cek_akses('blbm-4') ? "1" : "0"; ?> == 0) {

      showMsg("Peringatan", "Anda Tidak Punya Akses");

    } else {

      if ($('#sts_kb').val() != "") {

        showMsg("Peringatan", "Sudah Ada Kontrabon, BL Tidak Dapat Dihapus");

      } else {

        BLANo = $("#detail input#BLANo").val();

        if (BLANo.trim() == "") {

          showMsg("Peringatan", "Silahkan pilih data dahulu");

        } else {

          $('#modalHapus #hps_do').text(BLANo);

          $('#modalHapus #btnhapus').val(BLANo);

          $('#modalHapus').modal('show');

        }

      }

    }

  }



  function do_hapus(BLANo) {

    var tgl = $("#detail input#bl_tgl").val();

    if (cek_lock(tgl) == "0") {

      showMsg("Peringatan", "Periode Sudah Di Kunci");

      return false;

    }

    $.ajax({

        url: site + "blrefbm/delete",

        type: "post",

        data: {
          'BLANo': BLANo
        }

      })

      .done(function(data) {

        $('#modalHapus').modal('hide');

        if (data.trim() == "OK") {

          showMsg('Informasi', 'Data BL <strong>' + BLANo + '</strong> berhasil dihapus');

          show_detail();

        } else if (data.trim() == "notfound") {

          showMsg("Peringatan", "Data tidak ditemukan");

          show_detail();

        }

      })

      .fail(function(jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: " + textStatus, errorThrown);

        console.log(jqXHR.responseText);

      });

  }



  function cetak_bl() {

    BLANo = $("#detail input#BLANo").val();

    if (BLANo.trim() != "") {

      swal("Konfirmasi", "Cetak " + BLANo + " pada kertas ukuran setengah halaman?", {

        buttons: {

          cancel: "Batal",

          no: {

            text: "No (1 Hlmn)",

            value: "full",

          },

          yes: {

            text: "Yes (1/2 Hlmn)",

            value: "setengah",

          },

        },

      }).then((val) => {

        if (val != null) {

          window.open('<?php echo site_url("blrefpo/pdf") ?>/' + $('#detail #BLANo').val().replace('/', '-') + '/cek', '_blank');

        }

      });



    } else {

      showMsg("Peringatan", "Silahkan pilih data dahulu");

    }

  }



  function batal() {

    show_detail();

  }



  function simpan() {

    if (valid('#detail')) {

      form = $('#detail form');

      inp = $(form).find('input,textarea,select');

      var post = {};

      for (var i = 0; i < inp.length; i++) {

        post[$(inp[i]).attr('name')] = $(inp[i]).val();

      }

      $.ajax({

          url: site + "blrefbm/create_action",

          type: "post",

          data: post

        })

        .done(function(data) {

          if (data.trim() == "simpan") {

            showMsg('Informasi', 'Purchase Order <strong>' + post.BLANo + '</strong> berhasil disimpan');

            show_detail(post.BLANo);

          } else if (data.trim() == 'sama') {

            showMsg('Peringatan', 'Purchase Order Sudah Pernah Dibuat');

          } else if (data.trim() == 'edit') {

            showMsg('Informasi', 'Purchase Order <strong>' + post.BLANo + '</strong> berhasil diubah');

            show_detail(post.BLANo);

          } else {

            showMsg("Peringatan", data);

          }

          history.pushState(null, null, '<?php echo base_url() ?>blrefbm');

        })

        .fail(function(jqXHR, textStatus, errorThrown) {

          console.error("The following error occurred: " + textStatus, errorThrown);

          console.log(jqXHR.responseText);

        });

    }

  }

  // Menggunakan JavaScript untuk menampilkan modal saat tombol diklik
  function btnJT() {
    // Mengambil data dari controller dengan Ajax
    blano = $("#BLANo").val();
    $.ajax({
      url: site + 'blrefbm/getDataJurnal',
      type: 'POST',
      data: {
        'blano': blano
      },
      dataType: 'json',
      success: function(data) {
        // Mengisi tabel di dalam modal dengan data yang diterima
        var modalTableBody = $('#modalTableBody');
        modalTableBody.empty();
        var totalDebit = 0;
        var totalKredit = 0;

        // Iterasi data dan tambahkan baris ke dalam tabel modal
        for (var i = 0; i < data.length; i++) {
          var row = data[i];
          modalTableBody.append(
            '<tr>' +
            '<td>' + row.Akun + '</td>' +
            '<td>' + rp(row.Debit) + '</td>' +
            '<td>' + rp(row.Kredit) + '</td>' +
            '</tr>'
          );

          // Hitung total debit dan kredit
          totalDebit += parseFloat(row.Debit);
          totalKredit += parseFloat(row.Kredit);
        }

        // Tampilkan total debit dan kredit
        $('#totalDebit').text(rp(totalDebit));
        $('#totalKredit').text(rp(totalKredit));

        // Tampilkan modal
        $("#myModal").modal("show");
      },
      error: function(xhr, status, error) {
        // Handle kesalahan jika terjadi
        alert('Terjadi kesalahan: ' + error);
      }
    });
  };

  function approve(BLANo) {
    if (<?php echo cek_akses('jnapr') ? "1" : "0"; ?> == 0) {
      showMsg("Peringatan", "Anda Tidak Punya Akses")

    } else {
      if (BLANo.trim() != "") {
        if ($("#detail #JmApprTgl").val() == "BELUM APPROVE") {
          // Setel nilai input #inputBLANo
          $("#inputBLANo").val(BLANo);
          $('#dlg_approve').modal('show')
        } else {
          $('#dlg_batalapr').modal('show')
        }
      } else {
        showMsg("Peringatan", "Silahkan pilih data dahulu")
      }
    }
  }

  function approval_ok() {
    BLANo = $("#inputBLANo").val()
    tgl = $("#tgl_approve").val()

    $.ajax({
      url: site + "blrefbm/approve",
      type: "post",
      data: {
        'BLANo': BLANo,
        'tgl': tgl
      },

      beforeSend: function() {
        $("#loading").show()
      }

    }).done(function(data) {
      var d = JSON.parse(data)
      if (d['stat'] == "1") {
        $("#JmApprTgl").val(d['info'])
        $("#JmApprUsr").val('Oleh User : <?php echo $this->session->userdata("username") ?>')
        showMsg("Informasi", "Jurnal " + JmANo + " berhasil di approve")

      } else if (d['stat'] == "2") {
        $("#JmApprTgl").val("BELUM APPROVE")
        $("#JmApprUsr").val('Oleh User : ')
        showMsg("Informasi", "Approval jurnal " + JmANo + " berhasil di batalkan")

      } else if (d['stat'] == "0") {
        showMsg("Peringatan", d['info'])

      } else {
        showMsg("Peringatan", data)

      }
      $("#loading").hide()

    }).fail(function(jqXHR, textStatus, errorThrown) {
      $("#loading").hide()
      console.error("The following error occurred: " + textStatus, errorThrown)
      console.log(jqXHR.responseText)
    });
  }

  async function cek_approve(BLANo) {
    try {
      let result = await $.ajax({
        url: site + "blrefbm/cek_approve",
        type: "post",
        data: {
          'BLANo': BLANo
        }
      })
      return result == 1 ? true : false

    } catch (error) {
      console.error(error)
    }
  }
</script>