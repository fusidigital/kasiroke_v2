<form action="<?php echo $action ?>" method="post">

  <div class="box box-primary">

    <div class="box-header with-border " style="background: #f9f9f9;box-shadow: 0px 3px 9px -5px #000;">

      <div class="row" style="margin: 0">

        <div class="col-md-6">

          <input maxlength="11" autofocus placeholder="Scan/Input No. Permintaan Mutasi" type="text" name="RMuANo" id="RMuANo" class="bg-black form-control input-lg">

        </div>

      </div>

      <input type="hidden" name="btn" id="btn" value="<?php echo $button ?>">

    </div>

    <div class="box-body">

      <div class="form-horizontal">

        <div class="col-md-6">

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Mutasi #</label>

            <div class="col-sm-4">

              <input type="text" class="form-control input-sm"  name="MuANo" id="MuANo" placeholder="Nomor Mutasi" value="<?php echo $MuANo; ?>" readonly>

            </div>  

            <label class="control-label col-sm-2">Tanggal : <span class="msg text-danger"></span></label>

            <div class="col-sm-3">

              <input type="text" class="form-control input-sm date" name="MuTgl" id="MuTgl" placeholder="Tanggal Mutasi" value="<?php echo $MuTgl; ?>" required>

            </div>

          </div>

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Gudang Sumber</label>

            <div class="col-sm-9">

              <div class="input-group">

                <div class="input-group-btn" style="min-width:150px">

                  <input type="text" class="form-control input-sm" name="GdKd1" required value="<?php echo $GdKd1 ?>" placeholder="" id="GdKd1">

                </div>

                <input type="hidden" class="form-control input-sm" name="GdANo1" id="GdANo1" value="<?php echo $GdANo1 ?>">

                <input required type="text" class="form-control input-sm" name="GdNama1" value="<?php echo $GdKd1!=NULL?$GdNm1:'' ?>" id="GdNama1" readonly>

                <div class="input-group-btn">

                  <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdANo1').val(),'_blank');" class="btn-sm btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>

                </div>

              </div>

            </div>

          </div>

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Gudang Tujuan</label>

            <div class="col-sm-9">

              <div class="input-group">

                <div class="input-group-btn" style="min-width:150px">

                  <input type="text" class="form-control input-sm" name="GdKd2" required value="<?php echo $GdKd2 ?>" placeholder="" id="GdKd2">

                </div>

                <input type="hidden" class="form-control input-sm" name="GdANo2" id="GdANo2" value="<?php echo $GdANo2 ?>">

                <input required type="text" class="form-control input-sm" name="GdNama2" value="<?php echo $GdKd2!=NULL?$GdNm2:'' ?>" id="GdNama2" readonly>

                <div class="input-group-btn">

                  <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdANo2').val(),'_blank');" class="btn-sm btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>

                </div>

              </div>

            </div>

          </div>

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Requester</label>

            <div class="col-sm-9">

              <input type="text" class="form-control input-sm" name="SaNm" value="<?php echo $SaNm ?>" placeholder="" id="SaNm" style="text-transform: uppercase;">

            </div>

          </div>

        </div>

        <!-- Colom 2 -->

        <div class="col-md-6">

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Tgl Konfirmasi <span class="msg text-danger"></span></label>

            <div class="col-sm-4">

              <input readonly type="text" class="form-control input-sm text-red" name="MuKonfTgl" id="MuKonfTgl" value="<?php echo $MuKonfTgl; ?>">

            </div>  

            <div class="col-sm-5">

              <input readonly type="text" class="form-control input-sm text-red" name="MuKonfUsr" id="MuKonfUsr" value="<?php echo $MuKonfUsr; ?>">

            </div>  

          </div>

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Keterangan <span class="msg text-danger"></span></label>

            <div class="col-sm-9">

              <textarea class="form-control input-sm" name="MuKet" id="MuKet" rows="3" required style="text-transform: uppercase;"><?php echo $MuKet ?></textarea>

            </div>  

          </div>

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Sopir</label>

            <div class="col-sm-9">

              <input type="text" class="form-control input-sm" name="MuSopir" value="<?php echo $MuSopir ?>" placeholder="" id="MuSopir" style="text-transform: uppercase;">

            </div>

          </div>

        </div>

      </div>



      <div class="nav-tabs-custom col-md-12" id="do_tab">

        <ul class="nav nav-tabs">

          <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Produk</a></li>

        </ul>

        <div class="tab-content" style="border: 1px solid #ddd">

          <div class="tab-pane active" id="tab1">



            <div class="col-sm-1 bg-gray">

              <p class="text-center" style="margin-top: 5px;"><strong>Aksi</strong></p>

              <p class="text-center">

                <button class="btn btn-default btn-sm" type="button" title="New" onclick="reset_pd()"><i class="fa fa-file-o"></i></button>

                <button class="btn btn-primary btn-sm" type="button" title="Simpan" onclick="simpan_detail()" id="btn_tambah_pd"><i class="fa fa-check"></i></button>

              </p>

            </div>

            <div class="col-sm-11">

              <div class="form-horizontal">

                <div class="form-group">

                  <label class="control-label col-sm-1 text-left">Produk </label>

                  <div class="col-sm-11">

                    <div class="input-group">

                      <input type="text" name="PdANo" id="PdANo" class="form-control input-sm" placeholder="Kode/Nama Produk">

                      <div class="input-group-btn" style="width: 40%">

                        <input type="text" name="PdNm" id="PdNm" class="form-control input-sm" readonly placeholder="Nama Produk">

                      </div>

                      <div class="input-group-btn" style="width: 20%">

                        <input type="text" name="MrNm" id="MrNm" class="form-control input-sm"  readonly placeholder="Merk">

                      </div>

                      <div class="input-group-btn" style="width: 20%">

                        <input type="text" name="PdSat" id="PdSat" class="form-control input-sm"  readonly placeholder="Satuan">

                      </div>

                      <div class="input-group-btn">

                        <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#PdANo').val(),'_blank');" class="btn-sm btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>

                      </div>

                    </div>

                  </div>

                </div>

                <input type="hidden" name="inseq" id="inseq" value="0">

                <input type="hidden" name="qtylama" id="qtylama" value="0">

                <input type="hidden" id="pdfml" value="N">

                <div class="form-group">

                  <label class="control-label col-sm-1">Seri :</label>

                  <div class="col-sm-2">

                    <input type="text" name="PdSeri" id="PdSeri" class="form-control input-sm">

                  </div>

                  <label class="control-label col-sm-1 text-left">Quantity</label>

                  <div class="col-sm-2">

                    <input type="number" min="1" name="qty" id="qty" class="form-control input-sm">

                    <p class="help-block text-danger msg"></p>

                  </div>

                </div>

              </div>

            </div>



            <div class="table-responsive">

              <table class="table table-bordered " id="tbl_produk">

                <thead>

                  <tr>

                    <th class="text-center">No</th>

                    <th class="text-center">Aksi</th>

                    <th class="text-center">Nomor Produk</th>

                    <th class="text-center">Nama Produk</th>

                    <th class="text-center">Merk</th>

                    <th class="text-center">Satuan</th>

                    <th class="text-center">Seri</th>

                    <th class="text-center">Qty</th>

                  </tr>

                </thead>

                <tbody>

                </tbody>

              </table>

            </div>

          </div>

        </div>

      </div>

      <div class="box-footer">

        <p class="pull-right">

          Akses Terakhir : <?php echo $user.' '.last_tgl($tgl); ?>

        </p>

      </div>

    </div>

  </form>



  <div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">

    <div class="modal-dialog modal-sm" role="document">

      <div class="modal-content">

        <div class="modal-header">

          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

          <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Produk</h4>

        </div>

        <div class="modal-body">

          <p>Yakin hapus produk <strong><span id="hps_pd"></span></strong> dalam Mutasi ini?</p>

          <p class="text-right">

            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>

            <button type="button" id="btnhapus" value="" onclick="hapus_pd_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>

          </p>

        </div>

      </div>

    </div>

  </div>



  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

  <script type="text/javascript">

   var site = "<?php echo site_url();?>";

   var seq = 0;

   var ket="i";

   var action="<?php echo $button ?>";

   var locale = "en-US";

   $(window).keydown(function(e){

    var keyCode = e.keyCode || e.which;

    if (keyCode === 13) { 

      if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){

        e.preventDefault();

        return false;

      }

    }

  });

   var formHasChanged = false;

   var submitted = false;

   $(document).on('change', 'form input, form select, form textarea', function (e) {

    formHasChanged = true;

  });

   $(document).ready(function () {

    $(".select2").select2();

    window.onbeforeunload = function (e) {

      if (formHasChanged && !submitted) {

        var message = "You have not saved your changes.", e = e || window.event;

        if (e) {

          e.returnValue = message;

        }

        return message;

      }

    }

    $("form").submit(function() {

     submitted = true;

   });

    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

    $("input.date").datepicker({

     format: 'dd/mm/yyyy',

     autoclose: true,

     forceParse: true,

     Default: true,

     pickDate: true,

     todayHighlight: true,

   });

    tampil_tempo();

  });

   

   $('#GdKd1').autocomplete({

    serviceUrl: site+'gudang/cari',

    autoSelectFirst:true,

    width:'250px',

    onSelect: function (data){

      $('#GdANo1').val(''+data.id);

      $('#GdKd1').val(''+data.kode);

      $('#GdNama1').val(''+data.nama);

    }

  });

   $('#GdKd2').autocomplete({

    serviceUrl: site+'gudang/cari',

    autoSelectFirst:true,

    width:'250px',

    onSelect: function (data){

      $('#GdANo2').val(''+data.id);

      $('#GdKd2').val(''+data.kode);

      $('#GdNama2').val(''+data.nama);

    }

  });

   $('#PdANo').autocomplete({

    serviceUrl: site+'mutasi/cari/',

    autoSelectFirst:true,

    width: '600px',

    onSelect: function (data){

      $('#PdANo').val(''+data.id);

      $('#PdNm').val(''+data.nama);

      $('#PdSat').val(''+data.satuan);

      $('#MrNm').val(''+data.merk);

      $("#qty").focus();

      $('#pdfml').val(''+data.pdfml);

    }

  });

   if (action=="Update") {

    update_detail();

  }

  valid_det = true;

  function simpan_detail() {

    tbl = $("#tbl_produk tbody tr");

    for (var i = 0; i < tbl.length; i++) {

      id = $($(tbl[i]).find("td")[2]).text();

      if ($('#PdANo').val().trim()==id.trim() && ket=="i") {

        valid_det = false;

        break;

      }

    }

    if (valid_det==false) {

      swal("Konfirmasi","Produk Sudah Ada Dalam Daftar, Yakin Mau Melakukan Insert?",{

        buttons: {

          yes: {

            text: "Yes",

            value: "Y",

          },

          no: {

            text: "No",

            value: "N",

          },

          cancel: "Batal",

        },

      }).then((val) => {

        if (val=="Y") {

          simpan_detail_cek();

        }

      });

    } else {

      simpan_detail_cek();

    }

  }



  function simpan_detail_cek() {

    $('.has-error').removeClass("has-error");

    pdano = $('#PdANo').val();

    pdnm = $('#PdNm').val();

    seri = $('#PdSeri').val();

    qty = $('#qty').val();

    merk = $('#MrNm').val();

    pdsat = $('#PdSat').val();

    seq = $('#inseq').val();

    pdfml = $('#pdfml').val()



    if (pdnm.trim()=="" || pdano.trim()=="") {

      act = function() {

        $('#PdANo').val("");

        $('#PdANo').closest(".form-group").addClass("has-error");

        $('#PdANo').focus();

      }

      showMsg('Peringatan','Produk belum diisi',act);

    } else if(qty<=0){

      act = function() {

        $('#qty').addClass("has-error");

        $('#qty').focus();

      }

      showMsg('Peringatan','QTY Produk belum diisi',act);

    } else{

      if (ket=="i") {

        action = $('#btn').val();

        reset_pd();

      } else if (ket=="u") {

        action = $('#btn').val();

      }

      let fun = pdfml=='N' ? 'insert_detail' : 'insert_detail_fml'

      $.ajax({

        url: site+"mutasi/"+fun+"/",

        type: "post",

        data: {'pdano':pdano,'pdnm':pdnm,'qty':qty, 'seri':seri, 'seq':seq,'merk':merk,'pdsat':pdsat, 'btn':ket, 'act':action}

      })

      .done(function (data){

        if (data.trim()=="edit") {

          ket = "u";

        }else if (data.trim()=="simpan") {

          ket = "i";

        }

        tampil_tempo();

        reset_pd();

      })

      .fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

      });

    }

  }

  function update_detail() {

    MuANo = $('#MuANo').val();

    $.ajax({

      url: site+"mutasi/update_detail",

      type: "post",

      data: {'MuANo':MuANo},

      beforeSend: function() {

        //$("#loading").show();

      }

    })

    .done(function (data){

      tampil_tempo();

    //  $("#loading").hide();

  })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

      $("#loading").hide();

    });

  }

  function tampil_tempo() {

    $.ajax({

      url: site+"mutasi/get_produk_tempo/"+action,

      type: "post",

      data: {},

      beforeSend: function() {

        loading = "<tr><td colspan='8' class='text-center'><i class='fa fa-spinner fa-spin '></i> Loading...</td></tr>";

        $("#tbl_produk tbody").html(loading);

      }

    })

    .done(function (data){

      $("#tbl_produk tbody").html(data);

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

    });

  }



  function edit_pd(a,s){

    ket = "u";

    tr = $(a).closest('tr');

    $('tbody>tr').removeClass("info");

    $(tr).addClass("info");

    $("#PdANo").val("");

    $("#PdANo").attr("disabled",true);

    pdano = $($(tr).find("td")[2]).text();

    pdnm  = $($(tr).find("td")[3]).text();

    pdmr  = $($(tr).find("td")[4]).text();

    pdst  = $($(tr).find("td")[5]).text();

    pdsr  = $($(tr).find("td")[6]).text();

    qty   = $($(tr).find("td")[7]).text();

    $("#PdANo").val(pdano);

    $("#PdNm").val(pdnm);

    $("#MrNm").val(pdmr);

    $("#PdSat").val(pdst);

    $("#qty").val(qty);

    $("#PdSeri").val(pdsr);

    $("#inseq").val(s);

    $("#pdfml").val("N");

  }

  function hapus_ok(kode,seq) {

    $.ajax({

      url: site+"mutasi/hapus_detail",

      type: "post",

      data: {'kode':kode, 'seq':seq}

    }).done(function (data){

      if (data.trim()=="OK") {

        tampil_tempo();

      }else{

        showMsg("Peringatan", data);

      }

      

    }).fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

    });

  }



  function hapus_produk(a,seq){

    ket="i";

    kode = $($(a).closest('tr').find("td")[2]).text();

    nama = $($(a).closest('tr').find("td")[3]).text();

    swal({

      title: "Konfirmasi Hapus Detail",

      text: "Yakin hapus Produk "+kode+" - "+nama+" ini?",

      icon: "warning",

      buttons: true,

      dangerMode: true,

    })

    .then((willDelete) => {

      if (willDelete) {

        hapus_ok(kode,seq);

        reset_pd();

      } 

    });

  }

  function reset_pd() {

    valid_det = true;

    ket="i";

    $('#PdANo').val('');

    $('#qty').val('');

    $('#PdSeri').val('');

    $('#PdNm').val('');

    $('#MrNm').val('');

    $('#PdSat').val('');

    $('.msg').text('');

    $('#PdANo').removeAttr('disabled');

    $('#pdfml').val('N');

  }



  $('#RMuANo').autocomplete({

    serviceUrl: site+'mutasi/cari_pm',

    autoSelectFirst:true,

    onSelect: function (data){

      $('#RMuANo').val(data.id)

      $('#GdANo1').val(data.GdANo1)

      $('#GdKd1').val(data.GdKd1)

      $('#GdNama1').val(data.GdNma)

      $('#GdANo2').val(data.GdANo2)

      $('#GdKd2').val(data.GdKd2)

      $('#GdNama2').val(data.GdNmb)

      $('#MuKet').val(data.RMuKet)

      $('#SaNm').val(data.SaNm)

      pd_to_tmp(data.id)

    }

  })



  function pd_to_tmp(id) {

    $.ajax({

      url: site+"mutasi/pd_to_tmp/"+action,

      type: "post",

      data: {'id':id}

    }).done(function(data) {

      tampil_tempo()

    }).fail(function(jqXHR, textStatus, errorThrown) {

      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

    })

  }



  $('#SaNm').autocomplete({

    serviceUrl: site+'sales/cari',

    autoSelectFirst:true,

    onSelect: function (data){

      $('#SaNm').val(''+data.nama)

    }

  })



</script>