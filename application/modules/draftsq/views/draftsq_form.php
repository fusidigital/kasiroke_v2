<style>

  .onsno { display: none; }

</style>



<form method="post">

  <input type="hidden" name="btn" id="btn" value="i">

  <input type="hidden" id="status" value=0>

  <input type="hidden" id="cur_seq" value=0>

  <input type="hidden" id="cur_ons" value=0>

  <div class="box box-danger">



    <div class="box-body">

      <div class="nav-tabs-custom" id="so_tab">

        <ul class="nav nav-tabs">

          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="true">Header</a></li>

          <li class="onsyes"><a href="#tabproduk" data-toggle="tab" aria-expanded="false">Produk</a></li>

          <font size="3" style="float:right; padding-top: 10px; padding-right: 5px;">Status: <span id="info_stat">Draft Baru</span></font>

        </ul>



        <div class="tab-content" style="border: 1px solid #ddd;">

          <div class="tab-pane active" id="tab1">

            <div class="row" style="margin: 0;">

              <div class="col-md-6" style="padding-right: 5px;">

                <div class="form-horizontal">

                  <div class="form-group">

                    <label class="col-sm-4 control-label text-left">Sales</label>

                    <div class="col-sm-8">

                      <div class="input-group" style="width:100%">

                        <div class="input-group-btn" style="width:90px">

                          <input readonly="" type="text" name="SaANo" id="SaANo" class="form-control input-sm" value="">

                        </div>

                        <input type="text" placeholder="Kode/Nama Sales" name="SaNm" id="SaNm" class="form-control input-sm inputable" value="" autocomplete="off">

                        <div class="input-group-btn">

                          <button type="button" onclick="javascript:window.open('<?=base_url()?>sales?q='+$('#SaANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales" style="border-left: none;border-top-left-radius: 0;border-bottom-left-radius: 0;"><i class="fa fa-link"></i></button>

                        </div>

                      </div>

                    </div>

                  </div>



                  <div class="form-group">

                    <label class="col-sm-4 control-label text-left">Keterangan </label>

                    <div class="col-sm-8">

                      <textarea required="" class="form-control input-sm inputable" name="SOKet" id="SOKet" rows="3"></textarea>

                    </div>

                  </div>



                </div>

              </div>



              <div class="col-md-6" style="padding-left: 5px;">

                <div class="form-horizontal">

                  <div class="form-group">

                    <label class="col-sm-4 control-label text-left">Kartu Member</label>

                    <div class="col-sm-8">

                      <div class="input-group" style="width:100%">

                        <div class="input-group-btn" style="width:130px">

                          <input placeholder="No Kartu" type="text" name="CsMbNo" id="CsMbNo" class="form-control input-sm inputable" value="" autocomplete="off">

                        </div>

                        <input type="text" name="CsMbNm" readonly="" id="CsMbNm" class="form-control input-sm" value="">

                        <div class="input-group-btn">

                        </div>

                      </div>

                    </div>

                  </div>



                  <div class="form-group">

                    <label class="col-sm-4 control-label text-left">Customer</label>

                    <div class="col-sm-8">

                      <div class="input-group" style="width:100%">

                        <div class="input-group-btn" style="width:80px">

                          <input required="" readonly="" type="text" placeholder="Ketik Nama" name="csno" id="csno" class="form-control input-sm" value="0000437">

                        </div>

                        <input required="" type="text" name="csnm" id="csnm" class="form-control input-sm inputable" value="CASH PERORANGAN" autocomplete="off">

                        <div class="input-group-btn">

                          <button type="button" onclick="javascript:window.open('<?=base_url()?>konsumen?q='+$('#csno').val(),'_blank');" class="btn btn-sm btn-default" title="Link Customer"><i class="fa fa-link"></i></button>                        

                        </div>

                      </div>

                    </div>

                    <p id="pesancus"></p>

                  </div>



                  <div class="form-group">

                    <label class="col-sm-4 control-label text-left">Alamat</label>

                    <div class="col-sm-8">

                      <textarea class="form-control input-sm inputable" name="so_alamat" id="so_alamat" rows="3"></textarea>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>



          <div class="tab-pane fade" id="tabproduk">

            <div class="panel-action" style="width: 50px; display: block; height: 90px; background: #eee; padding: 2px; float: left;">

              <button type="button" onclick="reset_pd()" class="btn btn-default btn-block btn-sm" title="Tambah Detail"><i class="fa fa-plus-circle "></i></button>

              <button type="button" onclick="tambah_produk()" class="btn btn-success btn-block btn-sm" title="OK"><i class="fa fa-check "></i></button>

            </div>



            <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">

              <div class="col-sm-12 bg-gray" style="padding: 10px;margin-bottom: 5px; display: none;">

                <span class="text-danger" id="msg_pd"></span>

              </div>  



              <div class="form-group">

                <div class="input-group">

                  <span class="input-group-addon"><strong>Produk : </strong></span>

                  <input type="hidden" id="produk_hide"><input type="hidden" id="namaproduk_hide">

                  <input style="width: 15%" type="search" class="form-control input-sm required" name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit" autocomplete="off">

                  <input style="width: 60%" type="search" readonly="" class="form-control input-sm required" name="namaproduk" id="namaproduk">

                  <input style="width: 25%" type="search" readonly="" class="form-control input-sm" name="merk" id="merk">

                  <div class="input-group-btn">

                    <button type="button" onclick="javascript:window.open('<?=base_url()?>produk?q='+$('#produk_hide').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>

                  </div>

                </div>

              </div>



              <div class="form-group">

                <div class="input-group">

                  <span class="input-group-addon"><strong>QTY : </strong></span>

                  <input onchange="hitung()" onkeyup="hitung()" placeholder="Qty" type="number" class="form-control input-sm required enter" name="qty" id="qty" style="width: 100px;" min=1>

                  <input style="width: 100px" type="search" readonly="" class="form-control input-sm" name="satuan" id="satuan">

                  <span class="input-group-addon"><strong>Seri : </strong></span>

                  <input type="text" class="form-control input-sm" name="seri" id="seri" style="width: 130px">

                </div>

              </div>

              <input type="hidden" name="dis1" id="dis1">

              <input type="hidden" name="dis2" id="dis2">

              <input type="hidden" name="dis3" id="dis3">

              <input type="hidden" name="disrp" id="disrp">

              <input type="hidden" name="hjk" id="hjk">

              <input type="hidden" name="hjkmin" id="hjkmin">

              <input type="hidden" name="hpp" id="hpp">

              <input type="hidden" name="gudang" id="gudang">

              <input type="hidden" name="total" id="total">

              <input type="hidden" name="fml" id="fml">

              <input type="hidden" name="nett" id="nett">

              <input type="hidden" name="hjknet" id="hjknet">

              <input type="hidden" name="hpl" id="hpl">

              <input type="hidden" name="qtykirim" id="qtykirim">

              <input type="hidden" name="qtyrj" id="qtyrj">

              <input type="hidden" name="promo" id="promo">

              <input type="hidden" name="GdANo" id="GdANo">

              <input type="hidden" name="GdNm" id="GdNm">

              <input type="hidden" name="kirim" id="kirim">



            </div>

          </div>



          <div class="row" style="padding: 15px; padding-top: 0;">

            <div class="col-sm-12" style="margin-top:15px;">

              <div class="">

                <table class="table table-bordered table-striped" id="tbl_produk">

                  <thead>

                    <tr id="bg-tabel">

                      <th nowrap="" class="text-center">No</th>

                      <th nowrap="" class="text-center onsyes" width="10">Hapus</th>

                      <th nowrap="" class="text-center">No Produk</th>

                      <th nowrap="" class="text-center">Nama Produk</th>

                      <th nowrap="" class="text-center">Merk</th>

                      <th nowrap="" class="text-center">Satn</th>

                      <th nowrap="" class="text-center">Seri</th>

                      <th nowrap="" class="text-center onsno">%1</th>

                      <th nowrap="" class="text-center onsno">%2</th>

                      <th nowrap="" class="text-center onsno">%3</th>

                      <th nowrap="" class="text-center onsno">Disc Rp</th>

                      <th nowrap="" class="text-center onsno">Nett</th>

                      <th nowrap="" class="text-center">Qty</th>

                      <th nowrap="" class="text-center onsno">Total</th>

                      <th nowrap="" class="text-center onsno">Kiriman</th>

                      <th nowrap="" class="text-center kolinfo">Info</th>

                      <th nowrap="" class="text-center kolinfo">Ket</th>

                    </tr>

                  </thead>

                  <tbody id="tb_prod"></tbody>

                  <tfoot></tfoot>

                </table>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

</form>



<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script>

  var formHasChanged = false

  $(document).on('change', 'form input, form select, form textarea', function(e) {

    formHasChanged = true

  })

  // $('#info_stat').html('Sales '+$('#SaNm').val()+' sedang memproses..')



  function tambah_produk() {

    $('.has-error').removeClass("has-error")

    PdANo   = $('#produk_hide').val()

    pdnama  = $('#namaproduk_hide').val()

    seri    = $('#seri').val()

    DSOQty  = $('#qty').val()

    satuan  = $('#satuan').val()

    merk    = $('#merk').val()

    DSOQty  = isNaN(parseFloat(DSOQty))?0:parseFloat(DSOQty)

    trseq   = $('#cur_seq').val()



    if(PdANo.trim()=="") {

      act = function() {

        $('#produk').closest(".form-group").addClass("has-error")

        $('#produk').focus()

      }

      showMsg('Peringatan','Produk belum diisi', act)

    } else if(DSOQty<1) {

      act = function() {

        $('#qty').addClass("has-error")

        $('#qty').focus()

      }

      showMsg('Peringatan','QTY Produk minimal 1', act)

    } else {

      $.ajax({

        url: site+"draftsq/insert_detail",

        type: "post",

        data: { 'pdano': PdANo, 'qty': DSOQty, 'seri': seri, 'pdsat': satuan,

        'pdnm': pdnama, 'merk': merk, 'btn': $('#btn').val(), 'trseq': trseq,

        'hjk': $('#hjk').val(), 'hjkmin': $('#hjkmin').val(), 'hpp': $('#hpp').val(), 

        'total': $('#total').val(), 'nett': $('#nett').val(), 

        'hjknet': $('#hjknet').val(), 'qtykirim': $('#qtykirim').val() }

      }).done(function(data) {

        read(trseq, true)

        reset_pd()

      }).fail(function(jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+ textStatus, errorThrown)

      })

    }

  }



  function reset_pd() {

    $('#btn').val('i')

    $('#produk').val('')

    $('#produk_hide').val('')

    $('#qty').val('')

    $('#namaproduk').val('')

    $('#namaproduk_hide').val('')

    $('#merk').val('')

    $('#satuan').val('')

    $('#seri').val('')

    $("#hjk").val('')

    $("#hjkmin").val('')

    $("#hpp").val('')

    $("#total").val('')

    $('#nett').val('')

    $('#hjknet').val('')

    $('#produk').focus()

  }



  function edit_pd(a, s) {

    $('a[href="#tabproduk"]').trigger('click')

    tr = $(a).closest('tr')

    $('tbody>tr').removeClass("info")

    $(tr).addClass("info")

    pdano = $($(tr).find("td")[2]).text()

    pdnm  = $($(tr).find("td")[3]).text()

    pdmr  = $($(tr).find("td")[4]).text()

    pdst  = $($(tr).find("td")[5]).text()

    seri  = $($(tr).find("td")[6]).text()

    qty   = $($(tr).find("td")[12]).text()

    hjk   = $($(tr).find("td>.hjk")).text()

    hjkmin= $($(tr).find("td>.hjkmin")).text()

    hpp   = $($(tr).find("td>.hpp")).text()

    total = $($(tr).find("td>.total")).text()

    nett  = $($(tr).find("td>.nett")).text()

    hjknet= $($(tr).find("td>.hjknet")).text()



    $("#produk_hide").val(pdano)

    $("#produk").val('')

    $("#namaproduk").val(pdano+' - '+pdnm)

    $("#namaproduk_hide").val(pdnm)

    $("#merk").val(pdmr)

    $("#satuan").val(pdst)

    $('#qty').val(qty)

    $('#seri').val(seri)

    $("#hjk").val(hjk)

    $("#hjkmin").val(hjkmin)

    $("#hpp").val(hpp)

    $("#total").val(total)

    $('#nett').val(nett)

    $('#hjknet').val(hjknet)



    $('#btn').val(s)

  }



  function hapus_produk(a, s) {

    pdno = $($(a).closest('tr').find("td")[2]).text()

    pdnm = $($(a).closest('tr').find("td")[3]).text()

    swal({

      title: "Konfirmasi Hapus Produk",

      text: "Yakin hapus Produk "+pdno+" - "+pdnm+" ini?",

      icon: "warning",

      buttons: true,

      dangerMode: true

    })

    .then((willDelete) => {

      if(willDelete) {

        $.ajax({

          url: site+"draftsq/delete_detail",

          type: "post",

          data: {'seq': s}

        }).done(function(data) {

          read($('#cur_seq').val(), true, false)

        }).fail(function(jqXHR, textStatus, errorThrown) {

          console.error("The following error occurred: "+ textStatus, errorThrown)

        })

      }

    })

  }



  function refreshBtn() {

    var simpan = $('#btn_simpan')

    var hapus  = $('#btn_hapus')

    var proses = $('#btn_proses')



    switch($('#status').val()) {

      case '0':

      simpan.removeAttr('disabled')

      hapus.removeAttr('disabled')

      proses.attr('disabled', true)

      break

      case '1':

      simpan.attr('disabled', true)

      hapus.removeAttr('disabled')

      proses.attr('disabled', true)

      break

      case '2':

      simpan.attr('disabled', true)

      hapus.attr('disabled', true)

      proses.attr('disabled', true)

      break

      case '3':

      simpan.removeAttr('disabled')

      hapus.removeAttr('disabled')

      proses.removeAttr('disabled')

      break

    }

  }



  $('input.enter').keydown(function(e) {

    if(e.keyCode == 13) {

      tambah_produk()

    }

  })



  $('#SaNm').autocomplete({

    serviceUrl: site+'sales/cari',

    autoSelectFirst:true,

    onSelect: function (data){

      $('#SaANo').val(''+data.id)

      $('#SaNm').val(''+data.nama)

    }

  })



  $('#CsMbNo').autocomplete({

    serviceUrl: site+'so/cari_member',

    autoSelectFirst:true,

    width:"391px",

    onSelect: function (data){

      $('#csno').val(''+data.id)

      $('#csnm').val(''+data.nama)

      $('#CsMbNo').val(''+data.CsMbNo)

      $('#CsMbNm').val(''+data.CsMbNm)

      $('#so_alamat').val(''+data.CsAlmt)

    }

  })



  $('#produk').autocomplete({

    serviceUrl: site+'so/cari',

    autoSelectFirst:true,

    width: 'calc(100% - 257px)',

    onSelect: function(data) {

      cekpromo(data)

    }

  })



  function cekpromo(produk) {

    member = $("#CsMbNo").val().trim()==""?"C":"M"

    PdANo = produk.id

    SOTgl = '<?=tgl(date("Ymd"))?>'

    $.ajax({

      url: site+"produk/cekpromo_so/",

      type: "post",

      data: { 'SOTgl':SOTgl, 'PdANo':PdANo, 'member':member},

      beforeSend: function () {

        $("#loading").show()

      }

    })

    .done(function(data) {

      var tipe = $('#SOTipe').val()

      $('#produk').val('')

      $('#produk_hide').val(produk.id)

      $('#namaproduk').val(produk.id+' - '+produk.nama)

      $('#namaproduk_hide').val(produk.nama)

      $('#satuan').val(produk.satuan)

      $('#merk').val(produk.merk)

      $('#pdfml').val(produk.fml)

      $('#pricelist').val(rp(produk.pl))

      if (tipe!="C") {

        $('#hjk').val(rp(produk.hjk))

        $('#hjknet').val(produk.hjk)

      }else{

        $('#hjk').val(rp(produk.hpp))

        $('#hjknet').val(produk.hpp)

      }

      $('#hjkmin').val(rp(produk.hjkmin))

      $('#hpp').val(rp(produk.hpp))

      $('#qtykirim').val(produk.qtykirim)

      $("#qty").focus()



      hrgpromo = produk.hjkmin

      stpromo = "N"



      var row = JSON.parse(data)

      if (row.ket.trim()!= "") {

        // showMsg("Informasi",row.ket)

        $('#hjk').val(rp(row.hrg))

        $('#hpp').val(rp(row.hpp))

        hrgpromo = parseFloat($('#hjk').val().replace(/[^0-9-.]/g,''))

        stpromo = "Y"

      }

      $("#loading").hide()

      hitung()

    })

    .fail(function(jqXHR, textStatus, errorThrown) {

      $("#loading").hide()

      console.error("The following error occurred: "+ textStatus +"\n" + jqXHR.responseText, errorThrown)

    })

  }



  function hitung() {

    hrg   = parseFloat($("#hjk").val().replace(/[^0-9-.]/g,''))

    dis1  = parseFloat($("#dis1").val())

    dis2  = parseFloat($("#dis2").val())

    dis3  = parseFloat($("#dis3").val())

    disrp = parseFloat($("#disrp").val().replace(/[^0-9-.]/g,''))

    qty   = parseFloat($("#qty").val())

    hrg   = isNaN(hrg)?0:hrg

    dis1  = isNaN(dis1)?0:dis1

    dis2  = isNaN(dis2)?0:dis2

    dis3  = isNaN(dis3)?0:dis3

    disrp = isNaN(disrp)?0:disrp

    qty   = isNaN(qty)?0:qty



    hdis1 = hrg - (dis1*hrg/100)

    hdis2 = hdis1 - (dis2*hdis1/100)

    hdis3 = hdis2 - (dis3*hdis2/100)

    nett  = hdis3 - disrp

    total = nett*qty

    $('#nett').val(nett.toLocaleString(locale, {minimumFractionDigits: 2}))

    $('#total').val(total.toLocaleString(locale, {minimumFractionDigits: 2}))

  }





</script>