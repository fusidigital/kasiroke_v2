  <!-- end modal -->
  <div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
      <h1> Approval Surat Jalan</h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo base_url('surat_jalan'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a>Surat Jalan</a></li>
      </ol>
    </section>

    <section class="content" >
      <div class="action-container">
        <button id="btn_new" onclick="approve()" title="Approve Surat Jalan" class="btn btn-block btn-success" >
          <i class="fa fa-check "></i>
        </button>
      </div>

      <div class="nav-tabs-custom isi-container" id="sj_tab">
        <ul class="nav nav-tabs">
          <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail SJ</a></li>
          <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar SJ</a></li>
        </ul>
        <div class="tab-content" style="padding:0">
          <!-- /.tab-pane -->
          <div class="tab-pane active" id="tdaftar">
            <div class="box box-primary">
              <div class="box-header form-horizontal">
                <div class="col-sm-6">

                </div>
                <div class="col-sm-offset-6 col-sm-6">
                  <div class="form-group">
                    <div class="col-sm-3">
                      <select class="form-control input-sm" name="kolom" id="kolom">
                        <option value="t.SJANo"> No. Surat Jalan</option>
                        <option value="t.SJTgl">Tanggal</option>
                        <option value="t.SJMobil">Mobil</option>
                        <option value="t.SJSopir">Sopir</option>
                        <option value="t.SJKpd">Tujuan</option>
                        <option value="t.SJAlmt">Alamat</option>
                        <option value="t.SJKet">Keterangan</option>
                      </select>
                    </div>
                    <div class="col-sm-9">
                     <?php 
                     $q = isset($_GET['q'])?$_GET['q']:"";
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
                      <option value="">Produk</option>
                      <option value="">Nama Produk</option>
                      <option value="">Kode Merk</option>
                      <option value="">Merk</option>
                    </select>
                  </div>
                  <div class="col-sm-9">
                    <input class="form-control input-sm" type="text" name="sales" id="sales" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-3 text-right">
                    <select name="f" id="f" class="form-control input-sm">
                      <option value="DO">Referensi</option>
                      <option value="DO">DO</option>
                      <option value="POS">POS</option>
                      <option value="PO">PO</option>
                      <option value="PS">PO ref SO</option>
                    </select>
                  </div>
                  <div class="col-sm-9">
                    <input class="form-control input-sm" type="text" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-3 text-left">Status Aproval</label>
                  <div class="col-sm-9">                    
                    <select name="select2" id="select2" class="form-control input-sm" onchange="getData(0)">
                      <option value="Y">Tidak</option>
                      <option value="N">Ya</option>
                    </select></div>
                  </div>
                </div>

                <div class="form-group">
                  <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                  <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 10 Data</label>
                </div>
              </div>

              <?php echo $pagination; ?>
              <div class="box-body" id="tbl_data">
                <div class="table-responsive" >
                  <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center">Surat Jalan #</th>
                        <th class="text-center">Mobil</th>
                        <th class="text-center">Sopir</th>
                        <th class="text-center">Tujuan</th>
                        <th class="text-center">Alamat</th>
                        <th class="text-center">Keterangan</th>
                      </tr>
                    </thead>
                    <tbody>

                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <!-- box -->
          </div>
          <!-- tabs detail -->
          <div class="tab-pane" id="tdetail">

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
        <?php elseif ($q!=""): ?>
          getData(0);
          show_detail("<?php echo $q ?>",true);
          <?php else : ?>
            show_detail("",false);
          <?php endif ?>
          getData(0);
        });

    function ganti_tab(tab) {
      $('.isi-container a[href="#'+tab+'"]').tab('show');
    }

    function show_detail(SJANo = "", tab = true) {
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
        url: site+"aprovesj/read",
        type: "post",
        data: {'SJANo':SJANo}
      })
      .done(function (data){
        $("#tdetail").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }

    function approve() {
      if (<?php echo cek_akses('asj')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      } else {
        if($("#tdetail input#SJANo").val().trim()==""){
          showMsg("Peringatan","Silahkan pilih data terlebih dahulu");
        } else {
          ganti_tab('tdetail');
          swal("Konfirmasi","Yakin approve SJ "+$("#tdetail input#SJANo").val()+"?",{
            buttons: {
              cancel: "Batal",
              yes: {
                text: "Ya",
                value: "y",
              },
            },
          }).then((val) => {
            if (val=='y') {
              sjano = $("#tdetail input#SJANo").val();
              $.ajax({
                url: site+"aprovesj/approve",
                type: "post",
                data: {'sjano':sjano},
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