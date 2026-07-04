<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Kontrabon (Tagihan Supplier)
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="Kontrabon">Data Kontrabon</a></li>
    </ol>
  </section>
  <style>
    #btn_jt {
      position: absolute;
      top: 85px;
      right: 20px;
    }
  </style>
  <button type="button" id="btn_jt" class="btn btn-default" title="Transaksi Jurnal" onclick="btnJT()"><i class="fa fa-plus-circle"> </i> Jurnal Transaksi</button>
  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle "></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>
      <div class="action-devider"></div>
      <button type="button" id="btn_cetak" class="btn btn-default btn-block" title="Cetak" onclick="cetak_kb()" ><i class="fa fa-print "></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>
    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail KB</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar KB</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <!-- list -->
          <div class="box box-danger">
            <div class="box-header form-horizontal">
              <div class="col-sm-6">
              </div>
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-3">
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="t.KBANo">Kontrabon#</option>
                      <option value="t.KBTgl">Tanggal</option>
                      <option value="t.KBKet">Keterangan</option>
                      <option value="t.SpANo">Kode Supplier</option>
                      <option value="s.SpNm">Nama Supplier</option>
                    </select>
                  </div>
                  <div class="col-sm-9">
                    <?php 
                    $q = "";
                    if ($this->input->get('q')) {
                      $q = $this->input->get('q');
                      $q = str_replace_first("_","/",$q);
                    }
                    ?>
                    <div class="input-group input-group-sm " >
                      <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q; ?>"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-offset-6">
                <div class="form-group">
                  <div class="col-sm-3 text-right">
                    <select class="form-control input-sm" id="kode_field">
                      <option value="">Suplier</option>
                      <option value="">Nama Suplier</option>
                    </select>
                  </div>
                  <div class="col-sm-9">
                    <input class="form-control input-sm" type="text" name="input1" id="input1" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-3 text-right">
                    <select name="f" id="f" class="form-control input-sm">
                      <option value="B">BM ref BL</option>
                      <option value="P">PO ref BL</option>
                      <option value="K">BL .</option>
                      <option value="R">RB / Retur Beli</option>
                    </select>
                  </div>
                  <div class="col-sm-9">
                    <input class="form-control input-sm" type="text" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-right">Status :</label>
                  <div class="col-sm-9">
                    <select name="select1" id="select1" class="form-control input-sm">
                      <option value=""></option>
                      <option value="L">LUNAS</option>
                      <option value="B">BELUM LUNAS</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 10 Data</label>
              </div>
            </div>

            <?php echo $this->ajax_pagination->create_script(); ?>
            <div class="box-body" id="tbl_data">
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th class="text-center">No</th>
                      <th class="text-center">Tanggal</th>
                      <th class="text-center">Kontrabon#</th>
                      <th class="text-center">Total</th>
                      <th class="text-center">Kode Supplier</th>
                      <th class="text-center">Nama Supplier</th>
                      <th>TOP</th>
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
  </div>

  <!-- Modal Jurnal Transaksi-->
  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <h4 class="modal-title" id="myModalLabel">Jurnal Transaksi</h4>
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
          <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus KB</h4>
        </div>
        <div class="modal-body">
          <p>Yakin hapus <strong><span id="hps_do"></span></strong> Dalam Kontra Bon ini?</p>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="button" id="btnhapus" value="" onclick="do_hapus($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
          </p>
        </div>
      </div>
    </div>
  </div>


  <script type="text/javascript">
    var site = "<?php echo site_url();?>";

    $(document).ready(function() {
      <?php if ($act=="create" && $id_sct!=null) : ?>
        baru('<?php echo $id_sct ?>');
      <?php else : ?>
          //show_detail("",false);
        <?php endif ?>

        <?php if ($q!=""): ?>
          getData(0);
        <?php endif ?>
        getData(0);
      });

    function valid(paren) {
      input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
      $('.form-group').removeClass("has-error");
      is_valid = true;
      for (var i = 0; i < input.length; i++) {
        label = $(input[i]).closest('.form-group').find('label').text();
        if ($(input[i]).val()=='') {
          showMsg("Peringatan","Kolom "+label+" wajib diisi");
          $(input[i]).closest(".form-group").addClass("has-error");
          $(input[i]).focus();
          if(!$(input[i]).is(":visible")){
            $(".isi-container a[href='#tab1']").tab('show');
          }
          is_valid = false;
          break;
        }
        if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
          if (parseFloat($(input[i]).val())<=0) {
            showMsg("Peringatan","Kolom "+label+" tidak boleh 0");
            $(input[i]).closest(".form-group").addClass("has-error");
            $(input[i]).focus();
            is_valid = false;
            break;
          }
        }
      } 
      return is_valid;
    }

    function ganti_tab(tab) {
      $('.isi-container a[href="#'+tab+'"]').tab('show');
    }

    function show_detail(kbano = "", tab = true) {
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
        url: site+"kontrabon/read",
        type: "post",
        data: {'kbano':kbano}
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
      if (<?php echo cek_akses('kb-1')?"1":"0"; ?>==0) {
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
            url: site+"kontrabon/create"+id,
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
      if (<?php echo cek_akses('kb-2')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        KBANo = $("#detail input#KBANo").val();
        if (KBANo.trim()=="") {
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else if($('#table_bayarso tbody>tr').length>=1) {
          showMsg("Peringatan","Tidak dapat dihapus/edit, Sudah ada pembayaran");
        }else{
          ganti_tab('detail');
          $('#btn_baru').attr("disabled",true);
          $('#btn_edit').attr("disabled",true);
          $('#btn_hapus').attr("disabled",true);
          $('#btn_bk').attr("disabled",true);
          $('#btn_cetak').attr("disabled",true);
          $('#btn_simpan').removeAttr("disabled");
          $('#btn_batal').removeAttr("disabled");
          $.ajax({
            url: site+"kontrabon/update",
            type: "post",
            data: {'KBANo':KBANo}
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
    function hapus(){
      if (<?php echo cek_akses('kb-4')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        kbano = $("#detail input#KBANo").val();
        if (kbano.trim()==""){
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else if($('#table_bayarso tbody>tr').length>=1) {
          showMsg("Peringatan","Tidak dapat dihapus/edit, Sudah ada pembayaran");
        } else {
          $('#modalHapus #hps_do').text(kbano);
          $('#modalHapus #btnhapus').val(kbano);
          $('#modalHapus').modal('show');
        }
      }
    }
    function do_hapus(kbano) {
      $.ajax({
        url: site+"kontrabon/delete",
        type: "post",
        data: {'kbano':kbano}
      })
      .done(function (data){
        $('#modalHapus').modal('hide');
        if (data.trim()=="OK") {
          showMsg('Informasi','Data KB <strong>'+kbano+'</strong> berhasil dihapus');
          show_detail();
        } else if(data.trim()=="notfound"){
          showMsg("Peringatan","Data tidak ditemukan");
          show_detail();
        } 
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }


    function cetak_kb() {
      if (<?php echo cek_akses('kb-5')?"1":"0"; ?>==0) {
        // showMsg("Peringatan","Anda Tidak Punya Akses");
        p = parseInt($("#kbprint").val());
        p = isNaN(p)?0:p;
        if (p==0) {
          cetak_kb_cek();
        } else {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }
      }else{
        cetak_kb_cek();
      }
    }

    function cetak_kb_cek() {
      kbano = $("#detail input#KBANo").val();
      if (kbano.trim()!="") {
        kbano = kbano.replace('/','_');
        swal("Konfirmasi","Cetak "+$("#detail input#KBANo").val()+" pada kertas ukuran setengah halaman?",{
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
            kbano = kbano.replace('/','_');
            cetak(site+"kontrabon/pdf/"+kbano+"/cek/"+val);
          }
        });
          // cetak(site+"kontrabon/pdf/"+kbano+"/cek")
        } else {
          showMsg("Peringatan","Silahkan pilih data dahulu");
        }
      }

      function batal() {
        show_detail();
      }

      function valid_tblkb() {
        inp = $('#tbl_produk tbody>tr');
        vld = false;
        if (inp.length>0) {vld = true;}
        if (!vld) {
          showMsg("Peringatan","Silahkan tambahkan produk yang akan di PO");
        }
        return vld;
      }

      function simpan() {
        if(valid('#detail') && valid_tblkb()){
          $('#btn_simpan').attr('disabled',true);
          form = $('#detail form');
          inp = $(form).find('input,textarea,select');
          var post = {};
          for (var i = 0; i < inp.length; i++) {
            post[$(inp[i]).attr('name')] = $(inp[i]).val();
          }
          $.ajax({
            url: site+"kontrabon/create_action",
            type: "post",
            data : post,
            beforeSend: function() {

            }
          })
          .done(function (data){
            $('#btn_simpan').removeAttr('disabled');
            dt = data.split("|");
            if (dt[0].trim()=="simpan") {
              showMsg('Informasi','Data KB <strong>'+dt[1].trim()+'</strong> berhasil disimpan',cetak_kb);
              show_detail(dt[1].trim());
            } else if(dt[0].trim()=='edit') {
              showMsg('Informasi','Data KB <strong>'+dt[1].trim()+'</strong> berhasil diubah');
              show_detail(dt[1].trim());
            } else {
              showMsg("Peringatan",data);
            }
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            $('#btn_simpan').removeAttr('disabled');
            console.error("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }
      }
      // Menggunakan JavaScript untuk menampilkan modal saat tombol diklik
  function btnJT() {
    // Mengambil data dari controller dengan Ajax
    kbano = $("#KBANo").val();
    $.ajax({
      url: site + 'kontrabon/getDataJurnal',
      type: 'POST',
      data: {
        'kbano': kbano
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
        showMsg("peringatan","Terjadi kesalahan: " + error);
      }
    });
  };

    </script>
