  <div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Produk</h4>
        </div>
        <div class="modal-body">
          <p>Yakin hapus produk <strong><span id="hps_pd"></span></strong> ini?</p>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="button" id="btnhapus" value="" onclick="hapus_pdpo_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade bs-example-modal-md" id="modalLepas" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Lepas Booking Produk</h4>
        </div>
        <div class="modal-body">
          QTY Booking = <label id="qtybo"></label>
          <p>Seri :</p>  <p id="seri"></p>
          <p id="pdlepas"></p>
          <label>Input QTY Lepas : </label>
          <input class="form-control" type="text" id="qty">
        </div>
        <div class="modal-footer">
          <p class="text-left">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="button" id="btnlepas" value="" onclick="lepas_ok($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> PROSES</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
      <h1>
        Booking Stok
      </h1>

      <ol class="breadcrumb">
        <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="booking">Booking</a></li>
      </ol>
    </section>

    <section class="content" >
      <div class="action-container">
        <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >
          <i class="fa fa-plus-circle fa-2x"></i>
        </button>
        <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">
          <i class="fa fa-pencil-square-o fa-2x"></i>
        </button> 
        <button disabled id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger">
          <i class="fa fa-trash-o fa-2x"></i>
        </button>
        <div class="action-devider"></div>
        <button disabled id="btn_cetak" title="Lepas Booking" onclick="lepas_all()" class="btn btn-block btn-warning">
          <i class="fa fa-refresh fa-2x"></i>
        </button> 
        <div class="action-devider"></div>
        <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
          <i class="fa fa-check fa-2x"></i>
        </button>
        <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
          <i class="fa fa-close fa-2x"></i>
        </button>
      </div>

      <div class="nav-tabs-custom isi-container" id="sj_tab">
        <ul class="nav nav-tabs">
          <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail Booking</a></li>
          <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar Booking</a></li>
        </ul>
        <div class="tab-content" style="padding:0">
          <!-- /.tab-pane -->
          <div class="tab-pane" id="tdetail">
          </div>
          <div class="tab-pane active" id="tdaftar">
            <div class="box box-primary">
              <div class="box-header form-horizontal">
                <div class="col-sm-offset-6 col-sm-6">
                  <div class="form-group">
                    <div class="col-sm-offset-3 col-sm-3">
                      <select class="form-control input-sm" name="kolom" id="kolom">
                        <option value="t.BoANo">#Booking</option>
                        <option value="t.SOANo">Referensi SO</option>
                        <option value="t.BoTgl">Tanggal Booking</option>
                        <option value="t.BoTglExp">Expired</option>
                        <option value="t.BoKet">Keterangan</option>
                      </select>
                    </div>
                    <div class="col-sm-6">
                      <div class="input-group input-group-sm " >
                        <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword"> 
                        <div class="input-group-btn">
                          <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-search"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-sm-offset-6 col-sm-6">
                  <div class="form-group">
                    <label class="control-label col-sm-6 ">Sudah Lepas :</label>
                    <div class="col-sm-6">
                      <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                        <option value=""></option>
                        <option value="N">Belum</option>
                        <option value="Y">Sudah</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="col-sm-3 col-sm-offset-3">
                     <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                      <option value="p.PdANo">Kode Produk</option>
                      <option value="p.PdNm">Nama Produk</option>
                      <option value="m.MrANo">Kode Merk</option>
                      <option value="m.MrNm">Nama Merk</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <?php
                    $p = "";
                    if ($this->input->get('p')) {
                      $p = $this->input->get('p');
                    }
                    ?>
                    <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="input1" id="input1" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                  </div>
                </div>
              </div>

            <div class="col-sm-6">
              <div class="input-group">
                <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                  <option value="" selected="">No.</option>
                  <option value="t.BoANo">#Booking</option>
                  <option value="t.SOANo">Referensi SO</option>
                  <option value="t.BoTgl">Tanggal Booking</option>
                  <option value="t.BoTglExp">Expired</option>
                  <option value="t.BoKet">Keterangan</option>
                </select>
                <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                  <span class="label label-danger">Sudah Lepas</span>
                  <span class="label label-success">Belum Lepas</span>
                </span>
              </div>
            </div>

              <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Tanggal Expired :</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm date date2" name="input2" id="input2" onchange="getData(0)" autocomplete="off">
                  </div>
                </div>
              </div>

            </div>

            <div class="box-body" style="padding-top: 0;">
              <?php echo $this->ajax_pagination->create_script() ?>
              <div id="tbl_data">
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <tr>
                      <th data="t.BoANo">No</th>
                      <th data="t.BoTgl">Tgl Booking</th>
                      <th data="t.BoTglExp">Expired</th>
                      <th data="t.BoANo">#Booking</th>
                      <th data="t.BoKet">Keterangan</th>
                    </tr>
                    <tbody>

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <script type="text/javascript">
      var site = "<?php echo site_url();?>";
      $(document).ready(function() {
        <?php if ($act=="create" && $id_sct!=null) : ?>
          baru('<?php echo $id_sct ?>');
          <?php else : ?>
            show_detail("",false);
          <?php endif ?>

          <?php if ($q!="" || $p!=""): ?>
            getData(0);
          <?php endif ?>
          show_detail("",false);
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

      function show_detail(BoANo = "", tab = true) {
        if (tab) {
          ganti_tab("tdetail");
        }
        $("#btn_new").attr("disabled", false);
        $("#btn_edit").attr("disabled", false);
        $("#btn_hapus").attr("disabled", false);
        $("#btn_cetak").attr("disabled", false);
        $("#btn_simpan").attr("disabled", true);
        $("#btn_close").attr("disabled", true);

        $.ajax({
          url: site+"booking/read",
          type: "post",
          data: {'BoANo':BoANo}
        })
        .done(function (data){
          $("#tdetail").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }

      function baru(id = "") {
        if (<?php echo cek_akses('bs-1')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{

          ganti_tab('tdetail');
          $("#btn_new").attr("disabled", true);
          $("#btn_edit").attr("disabled", true);
          $("#btn_hapus").attr("disabled", true);
          $("#btn_cetak").attr("disabled", true);
          $("#btn_simpan").attr("disabled", false);
          $("#btn_close").attr("disabled", false);
          if (id!="") {id = "/"+id}

            $.ajax({
              url: site+"booking/create"+id,
              type: "post"
            })
          .done(function (data){
            $("#tdetail").html(data);
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }
      }

      function edit() {
        if (<?php echo cek_akses('bs-2')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{


          BoANo = $("#tdetail input#BoANo").val();
          if (BoANo.trim()=="") {
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            ganti_tab('tetail');
            $("#btn_new").attr("disabled", true);
            $("#btn_edit").attr("disabled", true);
            $("#btn_hapus").attr("disabled", true);
            $("#btn_cetak").attr("disabled", true);
            $("#btn_simpan").attr("disabled", false);
            $("#btn_close").attr("disabled", false);
            $.ajax({
              url: site+"booking/update",
              type: "post",
              data: {'BoANo':BoANo}
            })
            .done(function (data){
              if (data.trim()!="notfound") {
                $("#tdetail").html(data);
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
      function batal() {
        show_detail();
      }
      function hapus(){
        if (<?php echo cek_akses('bs-4')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{
          BoANo = $("#tdetail input#BoANo").val();

          if (BoANo.trim()==""){
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            $('#modalHapus #hps_id').text(BoANo);
            $('#modalHapus #btnhapus').val(BoANo);
            $('#modalHapus').modal('show');
          }
        }
      }

      function hapus_pdpo_y(BoANo) {
        $.ajax({
          url: site+"booking/delete",
          type: "post",
          data: {'BoANo':BoANo}
        })
        .done(function (data){
          $('#modalHapus').modal('hide');
          if (data.trim()=="OK") {
            showMsg('Informasi','Booking Stok <strong>'+BoANo+'</strong> berhasil dihapus');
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

      function cetak_struk() {
        if (<?php echo cek_akses('bs-5')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{
          BoANo = $("#tdetail input#BoANo").val();
          if (BoANo.trim()!="") {
            swal("Konfirmasi","Cetak "+BoANo+" pada kertas ukuran setengah halaman?",{
              buttons: {
                yes: {
                  text: "Yes (1/2 Hlmn)",
                  value: "setengah",
                },
                no: {
                  text: "No (1 Hlmn)",
                  value: "full",
                },
                cancel: "Batal",
              },
            }).then((val) => {
              if (val!=null) {
                BoANo = BoANo.replace('/','-');
                cetak(site+"booking/pdf/"+BoANo+"/html/"+val);
              }
            });
          } else {
            showMsg("Peringatan","Silahkan pilih data dahulu");
          }
        }
      }

      function valid_qty() {
        vld = true;
        inqty = $("#tdetail #tbl_produk input[type='number']");
        for (var i = 0; i < inqty.length; i++) {
          $(inqty[i]).removeClass("has-error");
          if(parseFloat($(inqty[i]).val()) > parseFloat($(inqty[i]).attr("max"))){
            call = function() {
              $(inqty[i]).addClass("has-error");
              $(inqty[i]).focus();
            };
            showMsg("Peringatan","QTY LEPAS melebihi QTY BOOKING",call);
            vld = false;
            break;
          }
        }
        return vld;
      }

      function valid_tbl() {
        inp = $('#tbl_produk tbody>tr');
        vld = false;
        if (inp.length>0) {vld = true;}
        if (!vld) {
          showMsg("Peringatan","Silahkan tambahkan produk");
        }
        return vld;
      }

      function simpan() {
        if(valid('#tdetail') && valid_tbl()){
          form = $('#tdetail form');
          inp = $(form).find('input,textarea,select');
          var post = {};
          for (var i = 0; i < inp.length; i++) {
            post[$(inp[i]).attr('name')] = $(inp[i]).val();
          }
          $.ajax({
            url: site+"booking/create_action",
            type: "post",
            data : post,
            beforeSend: function(){
              $("#loading").show();
            },
            success: function(data) {
              ex = data.split("|");
              if (ex[0].trim()=="simpan") {
                showMsg('Informasi','Booking Stok <strong>'+ex[1]+'</strong> berhasil disimpan');
                show_detail(ex[1]);
              } else if(ex[0].trim()=='edit') {
                showMsg('Informasi','Booking Stok <strong>'+ex[1]+'</strong> berhasil diubah');
                show_detail(ex[1]);
              } else {
                showMsg("Peringatan",data);
              }
              $("#loading").hide();
              history.pushState(null, null, '<?php echo base_url() ?>booking');
            },
            error: function(jqXHR, exception)
            {
              showMsg('Peringatan','Gagal Menyimpan');
              $("#loading").hide();
              console.log(jqXHR.responseText);
            }    
          })
        }
      }

      function lepas_all() {
        if (<?php echo cek_akses('lpsbo')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        }else{
          BoANo = $("#tdetail input#BoANo").val();
          if (BoANo.trim()==""){
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            swal({
              title: "Konfirmasi Lepas Booking",
              text: "Yakin lepas booking semua Produk pada nomor booking "+BoANo.trim()+" ini?",
              icon: "warning",
              buttons: true,
              dangerMode: true,
            })
            .then((willDelete) => {
              if (willDelete) {
                $.ajax({
                  url: site+"booking/lepas_all",
                  type: "post",
                  data: {'BoANo':BoANo}
                })
                .done(function (data){
                  if (data.trim()=="OK") {
                    showMsg('Informasi','Booking Stok <strong>'+BoANo+'</strong> berhasil dilepas');
                  } else if(data.trim()=="notfound"){
                    showMsg("Peringatan","Data tidak ditemukan");
                  }
                  show_detail(BoANo);
                })
                .fail(function (jqXHR, textStatus, errorThrown){
                  console.error("The following error occurred: "+textStatus, errorThrown);
                  console.log(jqXHR.responseText);
                });
              } 
            });
          }
        }
      }

    </script>