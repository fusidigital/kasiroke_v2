<?php 

$tglbmrj =""; 

if (cek_akses('tglrjbm')==0) {

  $tglbmrj = "readonly";

} ?>

<div class="modal fade" id="modalbm" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">

  <div class="modal-dialog" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel">Realisasi BM</h4>

      </div>

      <div class="modal-body">

        <div class="form-group">

          <label>Tanggal BM</label>

          <input <?php echo $tglbmrj ?> type="text" name="bmtgl" id="bmtgl" value="<?php echo date('d/m/Y') ?>" class="form-control"> 

        </div>

        <p class="text-right">

          <input type="hidden" name="btnstsbm" id="btnstsbm"> 

          <button type="button" id="btnunlock" onclick="realisasi()" class="btn btn-warning"><i class="fa fa-close"></i> Batal BM</button>

          <button type="button" id="btnlock" onclick="realisasi()" class="btn btn-success"><i class="fa fa-check"></i> BM</button>

          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>

        </p>

      </div>

    </div>

  </div>

</div>



<div class="content-wrapper" style="background: #dde2e2;">

  <section class="content-header">

    <h1>

      Retur Jual

    </h1>

    <ol class="breadcrumb">

      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>

      <li><a href="Rj">Data Rj</a></li>

    </ol>

  </section>



  <section class="content" >

    <div class="action-container">

      <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >

        <i class="fa fa-plus-circle "></i>

      </button>

      <button disabled="true" id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-primary">

        <i class="fa fa-pencil-square-o "></i>

      </button> 

      <button disabled="true" id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger">

        <i class="fa fa-trash-o "></i>

      </button> 

      <button disabled="true" onclick="bm_rj()" id="btn_bm" title="BM/Batal BM" type="button"  class="btn btn-block btn-default">

        <i class="fa fa-truck "></i>

      </button>

      <button disabled="true" id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default">

        <i class="fa fa-print "></i>

      </button> 

      <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">

        <i class="fa fa-check "></i>

      </button>

      <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">

        <i class="fa fa-close "></i>

      </button>

    </div>



    <div class="nav-tabs-custom isi-container" id="rj_tab">

      <ul class="nav nav-tabs">

        <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail RJ</a></li>

        <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar RJ</a></li>

      </ul>

      <div class="tab-content" style="padding: 0">

        <!-- /.tab-pane -->

        <div class="tab-pane active" id="tdaftar" style="min-height: 550px;">

          <div class="box box-primary">

            <div class="box-header form-horizontal">

              <div class="col-sm-offset-6 col-sm-6">

                <div class="form-group">

                  <div class="col-sm-offset-3 col-sm-3">

                    <select class="form-control input-sm" name="kolom" id="kolom">

                      <option value="t.RJANo">NO. RJ#</option>

                      <option value="t.RJTgl">Tanggal Return</option>

                      <option value="SUM(e.DRJHrgSatNet)">Total</option>

                      <option value="f.GdKd">Gudang</option>

                      <option value="t.RJKet">Keterangan</option>

                      <option value="t.RJTglBM">Tanggal BM</option>

                      <option value="t.RJRefBSO">Potongan Pembayaran</option>

                      <option value="so.SOSales">Kode Sales</option>

                      <option value="s.SaNm">Nama Sales</option>

                    </select>

                  </div>

                  <div class="col-sm-6">

                    <div class="input-group input-group-sm " >

                      <?php 

                      $q = "";

                      if ($this->input->get('q')) {

                        $q = $this->input->get('q');

                        $q = str_replace_first("_","/",$q);

                      }

                      ?>

                      <input value="<?php echo $q ?>" type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword"> 

                      <div class="input-group-btn">

                        <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>

                      </div>

                    </div>

                  </div>

                </div>

              </div>



              <div class="col-sm-offset-6 col-sm-6">

                <div class="form-group">

                  <label class="control-label col-sm-6 ">Status</label>

                  <div class="col-sm-6">

                   <select class="form-control input-sm" name="status" id="status" onchange="getData(0)">

                    <option value=""></option>

                    <option value="0">Belum BM</option>

                    <option value="1">SUdah BM, Belum Potong Bayar</option>

                    <option value="2">SUdah BM, SUdah Potong Bayar</option>

                  </select>

                </div> 

              </div>

              <?php

              $p = "";

              if ($this->input->get('p')) {

                $p = $this->input->get('p');

              }

              ?>

              <div class="form-group">

                <div class="col-sm-offset-3 col-sm-3">

                 <select class="form-control input-sm text-right" name="kode_field" id="kode_field">

                  <option value="g.PdANo">Kode Produk</option>

                  <option value="g.PdNm">Nama Produk</option>

                  <option value="h.MrANo">Kode Merk</option>

                  <option value="h.MrNm">Nama Merk</option>

                </select>

              </div>

              <div class="col-sm-6">

                <input value="<?php echo $p ?>" type="text" class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 

              </div>

            </div>

            <div class="form-group">

              <label class="control-label col-sm-6 ">Kode sales</label>

              <div class="col-sm-6">

               <input class="form-control input-sm" placeholder="ketik nama/kode..." name="sales" id="sales" onchange="getData(0)" onkeyup="getData(0)"/>

             </div>

           </div>

         </div>

         <div class="col-sm-6">

          <div class="input-group">

            <select class="form-control input-sm" name="kolom_order" id="kolom_order">

              <option value="t.RJTgl">Tanggal Return</option>

              <option value="t.RJANo">NO. RJ#</option>

              <option value="total">Total</option>

              <option value="t.GdANo">Gudang</option>

              <option value="t.RJKet">Keterangan</option>

              <option value="t.RJTglBM">Tanggal BM</option>

              <option value="t.RJRefBSO">Potongan Pembayaran</option>

              <option value="so.SOSales">Kode Sales</option>

              <option value="s.SaNm">Nama Sales</option>

            </select>

            <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">

              <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>

              <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>

            </span>

          </div>

        </div>

      </div>



      <?php echo $this->ajax_pagination->create_script() ?>

      <div class="box-body" id="tbl_data">

        <div class="box-body table-responsive">

          <table class="table table-bordered">

            <thead>

              <tr>

                <th data="t.RJTgl">Tanggal Return</th>

                <th data="t.RJANo">NO. RJ#</th>

                <th data="SUM(e.DRJHrgSatNet)">Total</th>

                <th data="t.GdANo">Gudang</th>

                <th data="t.RJKet">Keterangan</th>

                <th data="t.RJTglBM">Tanggal BM</th>

                <th data="t.RJRefBSO">Potongan Pembayaran</th>

                <th data="so.SOSales">Kode Sales</th>

                <th data="s.SaNm">Nama Sales</th>

              </tr>

            </thead>

            <tbody>

            </tbody>

          </table>

        </div>

        <div class="box-footer clearfix">



        </div>



      </div>

    </div>

  </div>

  <!-- tabs -->

  <div class="tab-pane" id="tdetail">



  </div>

  <!-- tabs 2 -->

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

  });



  function valid(paren) {

    input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");

    $('.form-group').removeClass("has-error");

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

    } 

    return is_valid;

  }



  function ganti_tab(tab) {

    $('.isi-container a[href="#'+tab+'"]').tab('show');

  }



  function show_detail(RJANo = "", tab = true) {

    if (tab) {

      ganti_tab("tdetail");

    }

    $("#btn_new").attr("disabled", false);

    $("#btn_edit").attr("disabled", false);

    $("#btn_hapus").attr("disabled", false);

    $("#btn_cetak").attr("disabled", false);

    $("#btn_bm").attr("disabled", false);

    $("#btn_simpan").attr("disabled", true);

    $("#btn_close").attr("disabled", true);



    $.ajax({

      url: site+"rj/read",

      type: "post",

      data: {'RJANo':RJANo}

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

    if (<?php echo cek_akses('rj-1')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    } else{

      ganti_tab('tdetail');

      $("#btn_new").attr("disabled", true);

      $("#btn_edit").attr("disabled", true);

      $("#btn_hapus").attr("disabled", true);

      $("#btn_cetak").attr("disabled", true);

      $("#btn_simpan").attr("disabled", false);

      $("#btn_close").attr("disabled", false);

      $("#btn_bm").attr("disabled", true);

      if (id!="") {id = "/"+id}



        $.ajax({

          url: site+"rj/create"+id,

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

    RJANo = $("#tdetail input#RJANo").val();

    if (<?php echo cek_akses('rj-2')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else if ($('#tdetail #RJRefBSO').val()!="") {

      showMsg("Peringatan","Retur Tidak Dapat Dihapus/ubah, Sudah Ada Potong Pembayaran");

    }else if ($('#tdetail #RJTglBM').val()!="") {

      showMsg("Peringatan","Retur Tidak Dapat Dihapus/ubah, Sudah Ada Potong Pembayaran");

    }else if (RJANo.trim()=="") {

      showMsg("Peringatan","Silahkan pilih data dahulu");

    } else {

      ganti_tab('tetail');

      $("#btn_new").attr("disabled", true);

      $("#btn_edit").attr("disabled", true);

      $("#btn_hapus").attr("disabled", true);

      $("#btn_cetak").attr("disabled", true);

      $("#btn_simpan").attr("disabled", false);

      $("#btn_close").attr("disabled", false);

      $("#btn_bm").attr("disabled", true);

      $.ajax({

        url: site+"rj/update",

        type: "post",

        data: {'RJANo':RJANo}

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



  function realisasi() {

    RJANo = $('#tdetail #RJANo').val();

    tglbm   = $('#tdetail #RJTglBM').val();

    tgl   = $('#modalbm #bmtgl').val();



    $.ajax({

      url: site+"rj/realisasi_bm",

      type: "post",

      data: {'RJANo':RJANo, 'tgl':tgl, 'tglbm':tglbm}

    })

    .done(function(data){

      if (data.trim()=="bm") {

        showMsg('Informasi','RJ <strong>'+RJANo+'</strong> Berhasil Di BM');

        $('#modalbm').modal('hide');

        $('#RJTglBM').val(tgl);

      } else{

        showMsg('Informasi','RJ <strong>'+RJANo+'</strong> Berhasil Di Batal BM');

        $('#modalbm').modal('show');

        $('#modalbm').modal('hide');

        $('#RJTglBM').val("");

        $('modalbm #bmtgl').val("");

      }

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR.responseText);

    });



  }



  function bm_rj() {

    if (<?php echo cek_akses('rjbm')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    } else{

      RJANo = $("#tdetail input#RJANo").val();

      bmtgl = $("#tdetail input#RJTglBM").val();

      var tgl = "<?php echo date('d/m/Y'); ?>";

      if (RJANo.trim()==""){

        showMsg("Peringatan","Silahkan pilih data dahulu");

      } else {

        if ($("#RJTglBM").val()!="") {

          $('#modalbm #bmtgl').val(bmtgl);

          $('#modalbm #btnlock').hide();

          $('#modalbm #btnunlock').show();

        } else {

          $('#modalbm #bmtgl').val(tgl);

          $('#modalbm #btnlock').show();

          $('#modalbm #btnunlock').hide();

        }

        $('#modalbm').modal('show');

      }

    }

  }



  function batal() {

    show_detail();

  }



  function hapus_ya(RJANo) {

    $.ajax({

      url: site+"rj/delete",

      type: "post",

      data: {'RJANo':RJANo}

    })

    .done(function (data){

      $('#modalHapus').modal('hide');

      if (data.trim()=="OK") {

        showMsg('Informasi','Data Retur <strong>'+RJANo+'</strong> berhasil dihapus');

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



  function hapus(){

    RJANo = $("#tdetail input#RJANo").val();

    if (<?php echo cek_akses('rj-4')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else if ($('#tdetail #RJRefBSO').val()!="") {

      showMsg("Peringatan","Retur Tidak Dapat Dihapus/ubah, Sudah Ada Potong Pembayaran");

    }else if ($('#tdetail #RJTglBM').val()!="") {

      showMsg("Peringatan","Retur Tidak Dapat Dihapus/ubah, Sudah Ada Potong Pembayaran");

    }else if (RJANo.trim()=="") {

      showMsg("Peringatan","Silahkan pilih data dahulu");

    } else {

      if (RJANo.trim()==""){

        showMsg("Peringatan","Silahkan pilih data dahulu");

      } else if ($('#RJRefBSO').val()!="" && $('#RJTglBM').val()!="") {

        showMsg("Peringatan","Retur Tidak Dapat Dihapus/ubah, Sudah Ada Potong Pembayaran");

      }else{

        $('#modalHapus #hps_id').text(RJANo);

        $('#modalHapus #btnhapus').val(RJANo);

        $('#modalHapus').modal('show');

      }

    }

  }



  function cetak_struk() {
    RJANo = $("#tdetail input#RJANo").val();
    if (RJANo.trim()!="") {

      let aksesCetakUlang = <?php echo cek_akses('soctk2') ? "1" : "0"; ?>;
      let soprint = parseInt($("#RJPrint").val() || 0);
      if (soprint >= 1 && aksesCetakUlang == 0) {
        showMsg("Peringatan","Dokumen sudah pernah dicetak, tidak punya akses cetak ulang");
        return;
      }

      RJANo = RJANo.replace('/','_');

      cetak(site+"rj/pdf/"+RJANo+"/cek")

    } else {

      showMsg("Peringatan","Silahkan pilih data dahulu");

    }

  }



  function valid_tbl() {

    // inp = $('#tbl_produk tbody>tr input[type=number]');

    // vld = false;

    // for (var i = 0; i < inp.length; i++) {

    //   if(parseFloat($(inp[i]).val())>0){

    //     vld = true;

    //     break;

    //   }

    // }

    

    inp = $('#tbl_produk tbody>tr input.DRJQty');

    let total = 0

    for (var i = 0; i < inp.length; i++) {

      total = total + $(inp[i]).val()

    }



    if(total<1) {

      showMsg("Peringatan","Silahkan isi quantity barang yang di retur.");

      return false

    } else {

      return true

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

        showMsg("Peringatan","QTY Retur tidak dapat melebihi QTY kirim",call);

        vld = false;

        break;

      }

    }

    return vld;

  }



  function simpan() {

    if(valid('#tdetail') && valid_tbl() && valid_qty()){

      form = $('#tdetail form');

      inp = $(form).find('input,textarea,select');

      var post = {};

      for (var i = 0; i < inp.length; i++) {

        post[$(inp[i]).attr('name')] = $(inp[i]).val();

      }

      console.log(post);

      $.ajax({

        url: site+"rj/create_action",

        type: "post",

        data : post

      })

      .done(function (data){

        var id = data.split("|");

        if (id[0].trim()=="simpan") {

          showMsg('Informasi','Retur Jual <strong>'+id[1]+'</strong> berhasil disimpan');

          show_detail(id[1]);

        } else if(id[0].trim()=='edit') {

          showMsg('Informasi','Retur Jual <strong>'+id[1]+'</strong> berhasil diubah');

          show_detail(id[1]);

        } else {

          showMsg("Peringatan", data);

        }

        history.pushState(null, null, '<?php echo base_url() ?>rj');

      })

      .fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+textStatus, errorThrown);

        console.log(jqXHR.responseText);

      });

    }

  }



</script>