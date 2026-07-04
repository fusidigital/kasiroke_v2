<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Transaksi Barang Datang
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Barang Datang</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle fa-2x"></i></button>
      <button disabled type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil fa-2x"></i></button>
      <button disabled type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o fa-2x"></i></button>
      <div class="action-devider"></div>
      <div class="action-devider"></div>
      <button disabled type="button" id="btn_cetak" class="btn btn-default btn-block" title="Cetak" onclick="cetak_bm()" ><i class="fa fa-print fa-2x"></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check fa-2x"></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times fa-2x"></i></button>
    </div>
    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">

          <div class="box box-primary">
            <div class="box-header form-horizontal">
              <div class="col-sm-6">
                <div class="form-group">
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="a.BMANo"> Transaksi #</option>
                      <option value="a.BMTgl">Tanggal</option>
                      <option value="b.GdKd">Gudang</option>
                      <option value="a.BMKet">Keterangan</option>
                      <option value="d.SpANo">Kode Supplier</option>
                      <option value="d.SpNm"> Nama Supplier</option>
                      <option value="a.BMSJSupp">Surat Jalan Supplier</option>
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
                        <button class="btn btn-primary" type="button" onclick="getData(0)">Proses</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status PO :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="bl" id="bl" onchange="getData(0)">
                      <option value=""></option>
                      <option value="SUDAH BL">Sudah Pengakuan</option>
                      <option value="BELUM BL">Belum Pengakuan</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-3 col-sm-offset-3">
                   <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                    <option value="f.PdANo">Kode Produk</option>
                    <option value="f.PdNm">Nama Produk</option>
                    <option value="g.MrANo">Kode Merk</option>
                    <option value="g.MrNm">Nama Merk</option>
                  </select>
                </div>
                <div class="col-sm-6">
                  <?php
                  $p = "";
                  if ($this->input->get('p')) {
                    $p = $this->input->get('p');
                  }
                  ?>
                  <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="input2" id="input2" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                </div>
              </div>
            </div>

          </div>
          <?php echo $this->ajax_pagination->create_script() ?>
          <div class="box-body" id="tbl_data">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">BM #</th>
                    <th class="text-center">Gudang</th>
                    <th class="text-center">SJ Supplier</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Kode Supplier</th>
                    <th class="text-center">Nama Supplier</th>
                  </tr>
                </thead>
                <tbody><?php
                if (isset($data)) {
                  $i=0;
                  foreach ($data as $row)
                    { $i++;
                      ?>
                      <tr>
                        <td width="20px"><?php echo ++$start ?></td>
                        <td class="text-center"><?php echo $row->BMTgl ?></td>
                        <td class="text-center"><?php echo $row->BMANo ?></td>
                        <td class="text-center"><?php echo $row->GdKd ?></td>
                        <td><?php echo $row->BMSJSupp ?></td>
                        <td><?php echo $row->BMKet ?></td>
                        <td class="text-center"><?php echo $row->SpANo ?></td>
                        <td><?php echo $row->SpNm ?></td>
                      </tr>
                      <?php
                    }
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="box-footer">
          </div>
        </div>
      </div>
    </section>
  </div>

  <div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus</h4>
        </div>
        <div class="modal-body">
          <p>Yakin hapus Data dengan nomor <strong><span id="hps_do"></span></strong>?</p>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="hapus_ya($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript" src="<?php echo site_url();?>assets/more_function.js"></script>
  <script type="text/javascript">
    function hapus_po(a){
      $('#modalHapus #hps_bm').text(a);
      $('#modalHapus #btnhapus').val(a);
      $('#modalHapus').modal('show');
    }

    var site = "<?php echo site_url();?>";
    $(".table thead th").click(function() {
      $('#kolom').val($(this).attr("data"));
      getData(0);
    });

    $(document).ready(function() {
      <?php if ($act=="create" && $id_sct!=null) : ?>
        baru('<?php echo $id_sct ?>');
      <?php else : ?>
          //show_detail("",false);
        <?php endif ?>
        getData(0);
      });

    function valid(paren) {
      input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
      $('.form-group').removeClass("has-error");
      $('input, textarea').removeClass("has-error");
      is_valid = true;
      for (var i = 0; i < input.length; i++) {
        label = $(input[i]).closest('.form-group').find('label').text();
        if ($(input[i]).val().trim()=='') {
          swal("Peringatan","Kolom "+label+" wajib diisi","error").then((value) => {
            $(input[i]).closest(".form-group").addClass("has-error");
            $(input[i]).focus();
            if(!$(input[i]).is(":visible")){
              $(".isi-container a[href='#tab1']").tab('show');
            }
          });
          is_valid = false;
          break;
        }
        if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
          if (parseFloat($(input[i]).val().trim())<=0) {
            swal("Peringatan","Kolom "+label+" tidak boleh 0","error").then((value) => {
              $(input[i]).closest(".form-group").addClass("has-error");
              $(input[i]).focus();
            });
            is_valid = false;
            break;
          }
        }
        if(!isValidDate($('#bm_tgl').val())) {
          swal("Peringatan", "Format kolom "+label+" salah","error").then((value) => {
            $('#bm_tgl').addClass("has-error");
            $('#bm_tgl').focus();
          });
          is_valid = false;
          break;
        }
        if(!compareToday($('#bm_tgl').val())) {
          swal("Peringatan", "Tanggal BM tidak boleh lebih dari hari ini","error").then((value) => {
            $('#bm_tgl').addClass("has-error");
            $('#bm_tgl').focus();
          });
          is_valid = false;
          break;
        }
      }
      var tgl = $("#bm_tgl").val();
      if (cek_lock(tgl)=="0") {
        showMsg("Peringatan","Periode Sudah Di Kunci",function() {
          $('#bm_tgl').addClass("has-error");
          $('#bm_tgl').focus();
        });
        is_valid = false;
      }
      return is_valid;
    }

    function ganti_tab(tab) {
      $('.isi-container a[href="#'+tab+'"]').tab('show');
    }

    function show_detail(BMANo = "", tab = true) {
      if (tab) {
        ganti_tab("detail");
      }
      $('#btn_baru').removeAttr("disabled");
      $('#btn_edit').removeAttr("disabled");
      $('#btn_hapus').removeAttr("disabled");
      $('#btn_bk').removeAttr("disabled");
      $('#btn_cetak').removeAttr("disabled");
      $('#btn_simpan').attr("disabled",true);
      $('#btn_batal').attr("disabled",true);
      $.ajax({
        url: site+"bmrefpo/read",
        type: "post",
        data: {'BMANo':BMANo}
      })
      .done(function (data){
        $("#detail").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }

    function baru(id = "") {
      if (<?php echo cek_akses('bm-1')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        ganti_tab('detail');
        $('#btn_baru').attr("disabled",true);
        $('#btn_edit').attr("disabled",true);
        $('#btn_hapus').attr("disabled",true);
        $('#btn_bk').attr("disabled",true);
        $('#btn_cetak').attr("disabled",true);
        $('#btn_simpan').removeAttr("disabled");
        $('#btn_batal').removeAttr("disabled");
        if (id!="") {id = "/"+id}
          $.ajax({
            url: site+"bmrefpo/create"+id,
            type: "post"
          })
        .done(function (data){
          $("#detail").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }

    function edit() {
      if (<?php echo cek_akses('bm-2')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        var tgl = $("#bm_tgl").val();
        if (cek_lock(tgl)=="0") {
          showMsg("Peringatan","Periode Sudah Di Kunci");
        }else{
          if ($('#bm_sts').val().trim()=="SUDAH BL") {
            showMsg("Peringatan","BM tidak dapat dihapus/edit, sudah ada BLnya");
          }else{
            BMANo = $("#detail input#BMANo").val();
            if (BMANo.trim()=="") {
              showMsg("Peringatan","Silahkan pilih data dahulu");
            } else {
              ganti_tab('detail');
              $('#btn_baru').attr("disabled",true);
              $('#btn_edit').attr("disabled",true);
              $('#btn_hapus').attr("disabled",true);
              $('#btn_bk').attr("disabled",true);
              $('#btn_cetak').attr("disabled",true);
              $('#btn_simpan').removeAttr("disabled");
              $('#btn_batal').removeAttr("disabled");
              $.ajax({
                url: site+"bmrefpo/update",
                type: "post",
                data: {'BMANo':BMANo}
              })
              .done(function (data){
                if (data.trim()!="notfound") {
                  $("#detail").html(data);
                } else {
                  showMsg("Peringatan","Data tidak ditemukan");
                }
              })
              .fail(function (jqXHR, textStatus, errorThrown){
                console.error("The following error occurred: "+textStatus, errorThrown);
                console.log(jqXHR.responseText);
              });
            }
          }
        }
      }
    }

    function hapus(){
      if (<?php echo cek_akses('bm-4')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        var tgl = $("#bm_tgl").val();
        if (cek_lock(tgl)=="0") {
          showMsg("Peringatan","Periode Sudah Di Kunci");
        }else{
          if ($('#bm_sts').val().trim()=="SUDAH BL") {
            showMsg("Peringatan","BM tidak dapat dihapus/edit, sudah ada BLnya");
          } else{
            BMANo = $("#detail input#BMANo").val();
            if (BMANo.trim()==""){
              showMsg("Peringatan","Silahkan pilih data dahulu");
            } else {
              $('#modalHapus #hps_do').text(BMANo);
              $('#modalHapus #btnhapus').val(BMANo);
              $('#modalHapus').modal('show');
            }
          }
        }
      }
    }

    function hapus_ya(BMANo) {
      $.ajax({
        url: site+"bmrefpo/delete",
        type: "post",
        data: {'BMANo':BMANo},
        beforeSend: function() {
          $('#btnhapus').attr('disabled',true);
          $('#btnhapus').html('<i class="fa fa-refresh fa-spin"></i> Loading');
        }
      })
      .done(function (data){
        $('#modalHapus').modal('hide');
        $('#btnhapus').removeAttr('disabled');
        $('#btnhapus').html('<i class="fa fa-trash-o"></i> Hapus');
        if (data.trim()=="OK") {
          showMsg('Informasi','Data BM <strong>'+BMANo+'</strong> berhasil dihapus');
          show_detail();
        } else if(data.trim()=="notfound"){
          showMsg("Peringatan","Data tidak ditemukan");
          show_detail();
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        $('#btnhapus').removeAttr('disabled');
        $('#btnhapus').html('<i class="fa fa-trash-o"></i> Hapus');
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }

    function cetak_bm() {
      BMANo = $("#detail input#BMANo").val();
      if (BMANo.trim()!="") {
        swal("Konfirmasi","Cetak "+BMANo+" pada kertas ukuran setengah halaman?",{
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
          if (val!=null) {
            BMANo = BMANo.replace('/','_');
            cetak(site+"bmrefpo/pdf/"+BMANo+"/html/"+val);
          }
        });

      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }

    function batal() {
      show_detail();
    }

    function valid_qtybm() {
      vld = true;
      inqty = $("#detail #tbl_produk input[type='number']");
      for (var i = 0; i < inqty.length; i++) {
        $(inqty[i]).removeClass("has-error");
        if(parseFloat($(inqty[i]).val()) > parseFloat($(inqty[i]).attr("max"))){
          call = function() {
            $(inqty[i]).addClass("has-error");
            $(inqty[i]).focus();
          };
          showMsg("Peringatan","QTY BM melebihi QTY PO",call);
          vld = false;
          break;
        }
      }
      return vld;
    }

    function valid_tblbm() {
      inp = $('#tbl_produk tbody>tr input[type=number]');
      vld = false;
      for (var i = 0; i < inp.length; i++) {
        if(parseFloat($(inp[i]).val())>0){
          vld = true;
          break;
        }
      }
      if (!vld) {
        showMsg("Peringatan","Silahkan isi quantity barang yang di BM.");
        $(inp).addClass("has-error");
      }
      return vld;
    }

    function simpan() {
      if(valid('#detail') && valid_tblbm() && valid_qtybm()){
        $('#btn_simpan').attr("disabled",true);
        form = $('#detail form');
        inp = $(form).find('input,textarea,select');
        var post = {};
        for (var i = 0; i < inp.length; i++) {
          post[$(inp[i]).attr('name')] = $(inp[i]).val();
        }
        $.ajax({
          url: site+"bmrefpo/create_action",
          type: "post",
          data : post
        })
        .done(function (data){
          if (data.trim()=="simpan") {
            showMsg('Informasi','Data BM <strong>'+post.BMANo+'</strong> berhasil disimpan', cetak_bm);
            show_detail(post.BMANo);
          } else if(data.trim()=="edit") {
            showMsg('Informasi','Data BM <strong>'+post.BMANo+'</strong> berhasil diubah', cetak_bm);
            show_detail(post.BMANo);
          } else {
            showMsg("Peringatan",data);
          }
          history.pushState(null, null, '<?php echo base_url() ?>bmrefpo');
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }
  </script>