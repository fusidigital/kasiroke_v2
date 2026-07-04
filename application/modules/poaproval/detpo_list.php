<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1> APPROVAL PO / PERFORMA (PO) </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Data PO</a></li>
    </ol>
  </section>

  <section class="content" >
    <div class="action-container">
      <button type="button" id="btn_app" class="btn btn-success btn-block" title="Aprove PO" onclick="approve()"><i class="fa fa-check "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail PO</a></li>
        <li role="presentation" class="active"><a onclick="getData(0)" href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar PO</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <!-- list -->
          <div class="box box-danger">
            <div class="box-header form-horizontal">
              <div class="col-sm-offset-7 col-sm-2"> 
                <select class="form-control input-sm text-right" name="kolom" id="kolom">
                  <option value="a.POANo"> PO #</option>
                  <option value="a.POTgl">Tgl PO</option>
                  <option value="d.UsrNm">Nama User</option>
                  <option value="b.SPANo">Kode Supplier</option>
                  <option value="b.SPNm">Nama Supplier</option>
                  <option value="c.GdNm">Gudang</option>
                  <option value="a.POAlmt">Alamat</option>
                  <option value="a.POKet">Keterangan</option>
                  <option value="a.POBookTgl">Tanggal Booking</option>
                </select>
              </div>
              <?php 
              $q = "";
              if ($this->input->get('q')) {
                $q = $this->input->get('q');
                $q = str_replace_first("_","/",$q);
              }
              ?>
              <div class="col-sm-3">
                <div class="form-group">
                  <div class="input-group input-group-sm">
                    <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q ?>"> 
                    <div class="input-group-btn">
                      <button class="btn btn-danger" type="button" onclick="getData(0)">
                        <i class="fa fa-refresh"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Sudah Approve :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="locked" id="locked" onchange="getData(0)">
                      <option value=""></option>
                      <option value="Y">Ya</option>
                      <option selected value="N">Tidak</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status BM/BL :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="bm" id="bm" onchange="getData(0)">
                      <option value=""></option>
                      <option value="SUDAH BM/BL">Sudah BM/BL</option>
                      <option selected value="BELUM BM/BL">Belum BM/BL</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Jenis PO :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                      <option value=""></option>
                      <option value="PO">PO</option>
                      <option value="POKONSY">PO .</option>
                      <option value="POREFSO">PO REF. SO</option>
                      <option value="POREFSO KONSY">PO REF. SO .</option>
                    </select>
                  </div>
                </div>
              </div>
              <?php
              $p = "";
              if ($this->input->get('p')) {
                $p = $this->input->get('p');
              }
              ?>
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
                   <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                    <option value="f.PdANo">Kode Produk</option>
                    <option value="f.PdNm">Nama Produk</option>
                    <option value="g.MrANo">Kode Merk</option>
                    <option value="g.MrNm">Nama Merk</option>
                  </select>
                </div>
                <div class="col-sm-6">
                  <input value="<?php echo $p ?>" type="text" class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-6 ">Sopir : </label>
                <div class="col-sm-6">
                  <input type="text" class="form-control input-sm" name="input2" id="input2" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
              <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
            </div>
          </div>

          <?php echo $this->ajax_pagination->create_script() ?>
          <div class="box-body" id="tbl_data" style="padding-top: 0">
            <div class="table-responsive" >
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">User</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">PO #</th>
                    <th class="text-center">Kode Supplier</th>
                    <th class="text-center">Nama Supplier</th>
                    <th class="text-center">Tag</th>
                    <th class="text-center">Gudang</th>
                    <th class="text-center">Alamat</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Sopir</th>
                    <th class="text-center">.</th>
                    <th class="text-center">Pajangan</th>
                    <th class="text-center">Memo</th>
                    <th class="text-center">Booking</th>
                    <th class="text-center">Tgl Booking</th>
                    <th class="text-center">Ket. No. SO</th>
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


<script type="text/javascript">
  getData(0);

  function show_detail(poano = "", tab = true) {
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
      url: site+"poaproval/read",
      type: "post",
      data: {'poano':poano}
    })
    .done(function (data){
      $("#detail").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  $("#kolom").change(function() {
    if ($(this).val()=="a.POTgl") {
      $("#keyword").attr("placeholder","YYYYMMDD");
    } else {
      $("#keyword").attr("placeholder","");
    }
  });

  function approve() {
    if (<?php echo cek_akses('asj')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else {
      if($("#detail input#POANo").val().trim()==""){
        showMsg("Peringatan","Silahkan pilih data terlebih dahulu");
      } else {
        ganti_tab('tdetail');
        swal("Konfirmasi","Yakin approve PO "+$("#detail input#POANo").val()+"?",{
          buttons: {
            cancel: "Batal",
            yes: {
              text: "Ya",
              value: "y",
            },
          },
        }).then((val) => {
          if (val=='y') {
            poano = $("#detail input#POANo").val();
            $.ajax({
              url: site+"poaproval/approve",
              type: "post",
              data: {'poano':poano},
              beforeSend: function(){
                $("#loading").show();
              }
            })
            .done(function (data){
              $("#loading").hide();
              dt = data.split('|');
              if (dt[0]=='S') {
                showMsg('Informasi',dt[1]);
              } else {
                showMsg('Peringatan',dt[1]);
              }
            })
            .fail(function (jqXHR, textStatus, errorThrown){
              console.log(jqXHR.responseText);
              $("#loading").hide();
            });
          }
        });
      }
    }
  }
</script>