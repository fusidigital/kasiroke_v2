    <form action="<?php echo $action; ?>" method="post">

      <input type="hidden" name="btn" id="btn" value="<?php echo $button; ?>" />

      <div class="box box-primary">

        <div class="box-header with-border">

        </div>

        <div class="box-body">

          <div class="col-md-6">

           <div class="col-md-6">

             <label for="char">Jurnal #</label>

             <input readonly type="text" class="form-control input-sm" name="JmANo" id="JmANo" placeholder="AUTO" value="<?php echo $JmANo; ?>" />

           </div>

           <div class="col-md-6">

            <label for="char">Tanggal</label>

            <input required type="text" class="form-control date input-sm" name="JmTgl" id="JmTgl" placeholder="Tanggal" value="<?php echo $JmTgl==''? date('d/m/Y'):$JmTgl; ?>" />

          </div>

          <div class="col-md-6">

            <label for="varchar">Voucher </label>

            <input required type="text" class="form-control input-sm" name="JmVouc" id="JmVouc" placeholder="Voucher" value="<?php echo $JmVouc; ?>" />

          </div>

          <div class="col-md-6">

            <label>Tag </label>

            <input type="text" class="form-control input-sm" name="JmTag" id="JmTag" maxlength="3" placeholder="Tag" value="<?php echo $JmTag; ?>" />

          </div>

          <div class="col-md-6">

            <label for="varchar">#PO ASSET </label>

            <input type="search" class="form-control input-sm" name="poapi" id="poapi" onchange="rem_po()" placeholder="Ketik"/ value="<?php

            if($JmPOANo==""){

              echo "";

            }else{

              echo $JmPOANo;

            }

            

            ?>">

          </div>

          <div class="col-md-6">

            <label>Vendor </label>

            <input readonly type="text" class="form-control" name="vendorapi" id="vendorapi" value="" />

          </div>



          <div class="col-md-6">

            <label>Total Harga PO </label>

           <input readonly type="text" class="form-control" name="totHrg" id="totHrg" value=""/>

           </div>

        </div>



        <div class="col-md-6">

          <div class="col-md-12">

            <div class="col-md-6">

              <label>Tgl Approval</label>

              <input readonly type="text" class="form-control input-sm" id="JmApprTgl" />

            </div>

            <div class="col-md-6">

              <label class="red">&nbsp;</label>

              <input readonly type="text" class="form-control input-sm" id="JmApprUsr" />

            </div>

          </div>

          <div class="col-md-12">

            <div class="form-group">

              <label>Keterangan</label>

              <textarea class="form-control input-sm" name="JmKet" rows="1" id="JmKet"><?php echo $JmKet; ?></textarea>

            </div>

          </div>

          <div class="col-md-12">

            <div class="col-md-1">

              <label for="varchar">Debet</label>

            </div>

            <div class="col-md-5">

              <input readonly type="text" class="form-control input-sm" name="totdebet" id="totdebet" value="<?php echo $d; ?>" />

            </div>



            <div class="col-md-1">

              <label for="varchar">Kredit</label>

            </div>

            <div class="col-md-5">

              <input readonly type="text" class="form-control input-sm" name="totkredit" id="totkredit" value="<?php echo $k; ?>" />

              <input type="hidden" name="totkredit_lama" id="totkredit_lama" value="<?php echo $k; ?>" />

            </div>

          </div>



        </div>

        <label for="" style="margin-top : 220px;"></label>

        <!-- tabs -->

        <div class="nav-tabs-custom">



          <ul class="nav nav-tabs">

            <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>

            <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Detail Jurnal</a></li>

          </ul>

          <div class="tab-content bg">

            <!-- tab info produk -->

            <div class="tab-pane" id="tab1">

              <legend>Setting Akun Perkiraan Dan Departemen</legend>

              <div class="row">

                <div class="col-md-3">

                  <label>Akun Perkiraan</label>

                  <input type="search" class="form-control input-sm" name="skodeakun" id="skodeakun"  readonly value="<?=$AccPerkiraan->acc ?>" placeholder="Ketik"/>

                </div>

                <div class="col-md-8">

                  <label>Nama Perkiraan</label>

                  <div class="input-group">

                    <input type="search" readonly class="form-control input-sm" name="sakun" id="sakun" value="<?=$AccPerkiraan->acc_name ?>"  />

                    <div class="input-group-btn">

                      <button type="button" onclick="javascript:window.open('<?php echo site_url("perkiraan") ?>?q='+$('#skodeakun').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>

                    </div>

                  </div>

                </div>

              </div>

              <div class="row">

                <div class="col-md-3">

                  <label>Departemen</label>

                  <input placeholder="Ketik" type="text" class="form-control input-sm" name="sdep" id="sdep" readonly value="<?=$AccDepartemen->acc ?>"  />

                </div>

                <div class="col-md-8">

                  <label>Nama Departemen</label>

                  <div class="input-group">

                    <input type="search" readonly class="form-control input-sm" name="snamadep" id="snamadep" value="<?=$AccDepartemen->acc_name ?>"  />

                    <div class="input-group-btn">

                      <button type="button" onclick="javascript:window.open('<?php echo site_url("departemen") ?>?q='+$('#sdep').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>

                    </div>

                  </div>

                </div>

              </div>



              <div class="row">

                <div class="col-md-6 panel panel-default" style="border: 2px #212020 dotted;">

                  <div class="panel-heading">

                    <h3 class="panel-title text-center">Referensi Transfer</h3>

                  </div>

                  <div class="panel-body form-horizontal">

                    <div class="form-group">

                      <label>Transfer</label>

                      <div class="input-group">

                        <input <?php echo $button=="Update"?"readonly":""; ?> type="text" name="tf" id="tf" class="form-control" value="<?php echo $JmRef; ?>"> 

                        <div class="input-group-btn">

                          <button type="button" onclick="javascript:window.open('<?php echo site_url("transfer_masuk") ?>?q='+$('#tf').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>

                        </div>

                      </div>

                    </div>

                    <div class="form-group">

                      <label>Sisa Nominal</label>

                      <input readonly type="text" name="sisa_nominal" id="sisa_nominal" class="form-control" value="<?php echo $sisa; ?>"> 

                    </div>

                    <div class="form-group">

                      <textarea readonly class="form-control" id="ketgiro"><?php echo $ket; ?></textarea>

                    </div>



                  </div>

                </div>

              </div>



            </div>

            <!-- tab 1 -->

            <div class="tab-pane active" id="tab2">

             <div class="col-md-1 bg-gray" style="margin-top: 12px;">

              <p class="text-center" style="margin-top: 8px;"><strong>Aksi</strong></p>

              <p class="text-center">

                <button type="button" id="tambah" class="btn btn-sm btn-success" onclick="tambah_det()" title="Tambah"><i class="icon fa fa-check"></i></button>

              </p>

            </div>   



            <div class="col-md-3">

              <label>Akun Perkiraan</label>

              <input type="search" class="form-control" name="kodeakun" id="kodeakun" placeholder="Ketik"/>

            </div>

            <div class="col-md-8">

              <label>Nama Perkiraan</label>

              <div class="input-group">

                <input type="search" readonly class="form-control" name="akun" id="akun" />

                <div class="input-group-btn">

                  <button type="button" onclick="javascript:window.open('<?php echo site_url("perkiraan") ?>?q='+$('#kodeakun').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>

                </div>

              </div>

            </div>



            <div class="col-md-3">

              <label>Departemen <span class="msg"></span></label>

              <input placeholder="Ketik" type="text" class="form-control" name="dep" id="dep"  value="" />

            </div>

            <div class="col-md-8">

              <label>Nama Departemen</label>

              <div class="input-group">

                <input type="search" readonly class="form-control" name="namadep" id="namadep" />

                <div class="input-group-btn">

                  <button type="button" onclick="javascript:window.open('<?php echo site_url("departemen") ?>?q='+$('#dep').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>

                </div>

              </div>

            </div>

            <div class="row">

              <div class="col-md-3">

                <label>Debit</label>

                <input readonly type="text" class="form-control currency text-right" name="DJmSaldoD" id="DJmSaldoD"  value="0" />

              </div>

              <div class="col-md-3">

                <label>Kredit</label>

                <input type="text" class="form-control currency text-right" name="DJmSaldoK" id="DJmSaldoK"  value="0" />

              </div>

              <div class="col-md-6">

                <label for="varchar">Keterangan</label>

                <textarea class="form-control input-sm" name="DJmKet" id="DJmKet"></textarea>

              </div>

            </div>

            

            <div class="table-responsive" style="margin-top: 5px">

              <br>

              <table class="table table-bordered " id="tbl_produk">

                <thead>

                  <tr>

                    <th>No.</th>

                    <th>Action</th>

                    <th>Akun Perkiraan</th>

                    <th>Nama Perkiraan</th>

                    <th>Dept.</th>

                    <th>Nama Departemen</th>

                    <th>Debet</th>

                    <th>Kredit</th>

                    <th>Keterangan</th>

                  </tr>

                </thead>

                <tbody>

                </tbody>

              </table>

            </div>

          </div>

        </div>

        <!-- tab 2 end -->

        <div class="box-footer">

        </div>

      </div>

    </div>

  </form>

  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

  <script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>



  <script type='text/javascript'>

    var site = "<?php echo site_url();?>";



    $(document).ready(function() {

      $(window).keydown(function(event){

        if(event.keyCode == 13) {

          event.preventDefault();

          return false;

        }

      });

      $("input.date").datepicker({

       format: 'dd/mm/yyyy',

       autoclose: true,

       forceParse: true,

       Default: true,

       pickDate: true,

       todayHighlight: true,

     });

    });



    var formHasChanged = false;

    var submitted = false;

    $(document).on('change', 'form input, form select, form textarea', function (e) {

      formHasChanged = true;

    });

    $(document).ready(function () {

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

    });

    var locale = "en-US";

    var ket = "i";

    $('input.currency').bind("keyup change",function (){

      rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''));

      rpp = isNaN(rpp)?0:rpp;

      b = $(this).val();

      if (b.substr(b.length - 1)!=".") {

        if ((rpp % 1)<0) {

          $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}));

        } else {

          if (b.substr(b.length - 2)!=".0") {

            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}));

          }

        }

      }

    });

    function init() {

      $('input.currency').change(function(event) {

        if(event.which >= 37 && event.which <= 40) return;

        $(this).val(function(index, value) {

          if (value=='') {return '0';}

          else

            return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});

        });

      });

    }

    <?php if ($button=="Update") { ?>

      hitung_total();

    <?php  } ?>

    init();

    ambil_setting();

    tampil_pd();

    var seq = 0;

    $('#kodeakun').autocomplete({

      serviceUrl: site+'jm_transfer_masuk/cari',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#kodeakun').val(''+data.id);

        $('#akun').val(''+data.nama);

      }

    });

    $('#dep').autocomplete({

      serviceUrl: site+'jm_transfer_masuk/cari_dep',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#dep').val(''+data.id);

        $('#namadep').val(''+data.nama);

      }

    });

    $('#skodeakun').autocomplete({

      serviceUrl: site+'jm_transfer_masuk/cari',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#skodeakun').val(''+data.id);

        $('#sakun').val(''+data.nama);

      }

    });

    $('#sdep').autocomplete({

      serviceUrl: site+'jm_transfer_masuk/cari_dep',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#sdep').val(''+data.id);

        $('#snamadep').val(''+data.nama);

      }

    });

    <?php if ($button=="Simpan") { ?>

      $('#tf').autocomplete({

        serviceUrl: site+'jm_transfer_masuk/cari_transfer',

        autoSelectFirst:true,

        width: 'auto',

        onSelect: function (data){

          $('#tf').val(''+data.kode);

          $('#sisa_nominal').val(''+data.nominal);

          $('#ketgiro').val(''+data.ket);

        }

      });

    <?php } ?>





    // from api po

    $('#poapi').autocomplete({

      serviceUrl: site+'jm_transfer_masuk/cari_po_api',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

      var myarr = this.value.split("-");

      $.ajax({

        type : 'POST',

        url: site+'jurnalumum/totHrgProd',

        data : {

          'keyword' : myarr[0]

        },

        dataType : 'json',

        success : function(data){

            $('#poapi').val(''+data.suggestions[0].POANo);

            $('#vendorapi').val(data.suggestions[0].SpANo);

            $('#totHrg').val(data.suggestions[0].totHrg);

        }

      })

      }

    });



    $(document).ready(function(){

      var poread = $('#poapi').val();

      $.ajax({

        type : 'post',

        url : site+'jm_transfer_masuk/totHrgProd',

        data : {

          'keyword' : poread

        },

        dataType : 'json',

        success : function(data){

          $('#totHrg').val(data.suggestions[0].totHrg)

          $('#vendorapi').val(data.suggestions[0].SpANo)

        }

      });

    })



    function rem_po(){

      var poget = $('#poapi').val();

      $.ajax({

        type : 'post',

        url : site + 'jm_transfer_masuk/rem_po',

        data : {

          'porem' : poget

        },

        dataType : 'json',

        success : function(data){

         $('#vendorapi').val(data.SpANo);

         $('#totHrg').val(data.totHrg)

        }

      })

    }



    function update_det() {

      JmANo = $('#JmANo').val();

      AcPKd = $('#kodeakun').val();

      SAcPKd = $('#skodeakun').val();

      DpKd = $('#dep').val();

      d = $('#DJmSaldoD').val();

      k = $('#DJmSaldoK').val();

      DJmKet = $('#DJmKet').val();

      if (AcPKd!="" && DpKd!="") {

       $.ajax({

        url : site+"jm_transfer_masuk/update_detail",

        type:"post",

        data: {

          'JmANo':JmANo, 'd':d, 'k':k, 'DpKd':DpKd, 'AcPKd':AcPKd, 'DJmKet':DJmKet, 'SAcPKd':SAcPKd

        }                     

      })

       .done(function (data){  

         $("#tbl_produk tbody").html(data);

         $(".sp").show();

         reset_pd();

         seq = 0;



       })

       .fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

      });   

     }

   }



   function tambah_detail_cek() {

    $('.has-error').removeClass("has-error");

    AcPKd = $('#kodeakun').val();

    AcPNm = $('#akun').val();

    DpKd = $('#dep').val();

    DpNm = $('#namadep').val();

    k = $('#DJmSaldoK').val();

    DJmKet = $('#DJmKet').val();

    JmKet = $('#JmKet').val();

    dep = $('#sdep').val();

    depnm = $('#snamadep').val();

    acp = $('#skodeakun').val();

    acnm = $('#sakun').val();

    if (AcPKd.trim()=="" || k.trim()=="0" || k.trim()=="") {

      act = function() {

        $('#produk').closest(".form-group").addClass("has-error");

      }

      showMsg('Peringatan','Akun Perkiraan belum diisi',act);

    } else if(k==0 || k <= 0 || k == -0){
      showMsg('Peringatan','Debit atau Kredit tidak boleh 0');
    } else{

      // valid data dan simpan

      seq++;

      tdo = '<tr onclick="edit_detjm($(this),'+seq+')">';

      td =  '<td class="text-center">'+seq+'</td>'+

      '<td class="text-center">'+

      '<a href="javascript:void(0);" title="Hapus Detail" '+

      'onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+

      '<td>'+AcPKd+'</td>'+

      '<td>'+AcPNm+'</td>'+

      '<td>'+DpKd+'</td>'+

      '<td>'+DpNm+'</td>'+

      '<td>0</td>'+

      '<td>'+k+'</td>'+

      '<td class="text-right">'+

      '<span class="dket">'+DJmKet+'</span>'+

      '<span class="seq" style="display:none">'+seq+'</span>'+

      '<input type="hidden" class="inDJmSeq" name="DJmSeq['+seq+']" value="'+seq+'">'+

      '<input type="hidden" class="inAcPKd" name="AcPKd['+seq+']" value="'+AcPKd+'">'+

      '<input type="hidden" class="inDpKd" name="DpKd['+seq+']" value="'+DpKd+'">'+

      '<input type="hidden" class="inkredit" name="kredit['+seq+']" value="'+k+'">'+

      '<input type="hidden" name="debit" value="'+k+'">'+

      '<input type="hidden" name="ketdet" value="'+DJmKet+'">'+

      '<input type="hidden" name="seqdet" value="'+seq+'">'+

      '<input type="hidden" class="inket" name="ket['+seq+']" value="'+DJmKet+'">'+

      '</td>';

      tdc = '</tr>';

      if (ket=="i") {

        $("#tbl_produk tbody").append(tdo+td+tdc);

      } else if (ket=="u") {

        tr = $("#tbl_produk tbody tr.info");

        $(tr).html(td);

        ket ="i";

      }

      reset_pd();

      hitung_total_d();

      urut_seq();

    }

  }





  function urut_seq() {

    tr = $("#tbl_produk tbody tr");

    for (var i = 0; i < tr.length; i++) {

      nmr = i+1;

      td = $(tr[i]).find("td");

      $(tr[i]).attr("onclick","edit_detjm($(this),"+nmr+")");

      $(td[0]).html(nmr);

      $(tr[i]).find("input.inDJmSeq").attr("name","DJmSeq["+nmr+"]");

      $(tr[i]).find("input.inAcPKd").attr("name","AcPKd["+nmr+"]");

      $(tr[i]).find("input.inDpKd").attr("name","DpKd["+nmr+"]");

      $(tr[i]).find("input.inkredit").attr("name","kredit["+nmr+"]");

      $(tr[i]).find("input.ind").attr("name","d["+nmr+"]");

      $(tr[i]).find("input.inket").attr("name","ket["+nmr+"]");

    }

  }



  function hapus_produk(a){

    ket = "i";

    kode = $($(a).closest('tr').find("td")[2]).text();

    nama = $($(a).closest('tr').find("td")[3]).text();

    seqhps  = $($(a).closest('tr').find("td>.seq")).text();



    swal({

      title: "Konfirmasi Hapus Detail",

      text: "Yakin hapus Produk "+kode+" - "+nama+" ini?",

      icon: "warning",

      buttons: true,

      dangerMode: true,

    })

    .then((willDelete) => {

      if (willDelete) {

        $(a).closest('tr').remove();

        ket = "i";

        reset_pd();

        hitung_total_d();

        urut_seq();

        swal("Detail "+kode+" - "+nama+" berhasil dihapus.", {

          icon: "success",

        });

      } 

    });

  }

  

  function tambah_det() {

    tambah_detail_cek();

  }



  function tampil_pd() {

    acc = $('#detail #tab1 #skodeakun').val();

    JmANo = $('#JmANo').val();

    btn = $('#btn').val();

    $.ajax({

      url: site+"jm_transfer_masuk/get_produk",

      type: "post",

      data: {'JmANo':JmANo, 'acc':acc, 'btn':btn}

    })

    .done(function(data){

      $("#tbl_produk tbody").html(data);

      $(".edt").hide();

      hitung_total_d();



    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

    });

  }



  function hapus_det(a){

    kode = $($(a).closest('tr').find("td")[2]).text();

    nama = $($(a).closest('tr').find("td")[3]).text();

    seqhps  = $($(a).closest('tr').find("td>.seq")).text();



    swal({

      title: "Konfirmasi Hapus Detail",

      text: "Yakin hapus Produk "+kode+" - "+nama+" ini?",

      icon: "warning",

      buttons: true,

      dangerMode: true,

    })

    .then((willDelete) => {

      if (willDelete) {

        $(a).closest('tr').remove();

        reset_pd();

        hitung_total_d();

        urut_seq();

        swal("Detail "+kode+" - "+nama+" berhasil dihapus.", {

          icon: "success",

        });

      } 

    });

  }

  

  function ambil_setting() {

    $.ajax({

      url: site+"jm_transfer_masuk/get_setting",

      type: "post",

      data: {}

    })

    .done(function(data){

      var obj = JSON.parse(data);

      $('#skodeakun').val(obj.AcPKd);

      $('#sakun').val(obj.AcPNm);

      $('#sdep').val(obj.DpANo);

      $('#snamadep').val(obj.DpNm);

      tampil_pd();

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

    });

  }



  function hitung_total(){

    row = $('#tbl_produk tbody>tr');

    for (var i = 0; i < row.length; i++) {

      k = $($(row[i]).find("td")[7]).text();

      k = parseFloat(k.replace(/[^0-9-.]/g,''));

      totalk += isNaN(k)?0:k;

    }

    $("#totkredit_lama").val(parseFloat(totalk).toLocaleString(locale, {minimumFractionDigits: 2}));

  }



  function hitung_total_d(){

    $("#totkredit").val('0.00');

    $("#totdebet").val('0.00');

    row = $('#tbl_produk tbody>tr');

    totald = 0;

    totalk =0;

    for (var i = 0; i < row.length; i++) {

      hrg = $($(row[i]).find("td")[6]).text();

      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));



      k = $($(row[i]).find("td")[7]).text();

      k = parseFloat(k.replace(/[^0-9-.]/g,''));



      totalk += isNaN(k)?0:k;

      totald += isNaN(hrg)?0:hrg;

    }

    $("#totkredit").val(parseFloat(totalk).toLocaleString(locale, {minimumFractionDigits: 2}));

    $("#totdebet").val(parseFloat(totald).toLocaleString(locale, {minimumFractionDigits: 2}));

  }





  function edit_detjm(a,s){

    ket = "u";

    seq = s;

    tr = $(a).closest('tr');

    $('tbody>tr').removeClass("info");

    $(tr).addClass("info");

    $("#tambah").html('<i class="fa fa-check"></i>');

    $("#tambah").attr("title",'Simpan Perubahan');

    kodeakun = $($(tr).find("td")[2]).text();

    akun  = $($(tr).find("td")[3]).text();

    dep  = $($(tr).find("td")[4]).text();

    namadep  = $($(tr).find("td")[5]).text();

    DJmKet  = $(a).closest('tr').find(".dket").text();

    DJmSaldoK  = $($(tr).find("td")[7]).text();

    DJmSaldoD  = $($(tr).find("td")[6]).text();



    $("#kodeakun").val(kodeakun);

    $("#akun").val(akun);

    $("#dep").val(dep);

    $("#namadep").val(namadep);

    $("#DJmKet").val(DJmKet.trim());

    $('#DJmSaldoK').val(DJmSaldoK);

    $('#DJmSaldoD').val(DJmSaldoD);

  }



  function reset_pd() {

    $('#kodeakun').val('');

    $('#akun').val('');

    $('#dep').val('');

    $('#namadep').val('');

    $('#DJmSaldoK').val('');

    $('#DJmSaldoD').val('');

  }







</script>

