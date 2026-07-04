<style type="text/css">
  .panel.panel-default {
    border: 2px #020202 dotted;
    margin-top: 5px;
  }
  .row {
    padding: 6px;
  }
  .top10{
    margin-top: 4px;
  }
</style>
<form class="form-horizontal" action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button ?>">
  <div class="box box-primary">
    <div class="box-body">
      <div class="col-sm-6">
        <div class="form-group">
          <label class="col-sm-3 control-label text-left">#Diskon</label>
          <div class="col-sm-9 top10">
            <input readonly type="text" class="form-control input-sm" name="DcANo" id="DcANo" value="<?php echo $DcANo; ?>"/>
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-3 control-label text-left">Periode Tgl</label>
          <div class="col-sm-9 top10">
            <div class="input-group">
              <input required type="text" class="form-control input-sm date" name="DcTgl1" id="DcTgl1" value="<?php echo $DcTgl1; ?>"/>
              <span class="input-group-addon" style="font-size: 12px;"><b>Sampai Tgl. :</b></span>
              <input required type="text" class="form-control input-sm date" name="DcTgl2" id="DcTgl2" value="<?php echo $DcTgl2; ?>"/>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-3 control-label text-left checkbox" style="padding-left: 20px;"><input type="checkbox" name="DcIncJam" id="DcIncJam" <?php echo $DcIncJam=="Y"?"checked":""; ?> value="Y">Berlaku di jam</label>
          <div class="col-sm-9 top10">
            <div class="input-group">
              <input type="text" class="form-control input-sm time" name="DcJam1" id="DcJam1" value="<?php echo $DcJam1; ?>" <?php echo $DcIncJam=="Y"?"":"disabled"; ?>/>
              <span class="input-group-addon" style="font-size: 12px;"><b>Sampai Jam :</b></span>
              <input type="text" class="form-control input-sm time" name="DcJam2" id="DcJam2" value="<?php echo $DcJam2; ?>" <?php echo $DcIncJam=="Y"?"":"disabled"; ?>/>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-3 control-label text-left">Keterangan</label>
          <div class="col-sm-9 top10">
            <textarea class="form-control" name="DcKet" id="DcKet"><?php echo $DcKet; ?></textarea>
          </div>
        </div>
      </div>
      <div class="col-sm-6">
        <legend>Tipe Promo Diskon</span></legend>
        <label class="checkbox-inline">
          <input checked  type="radio" name="DcAkum" value="U" <?php if ($umum == 'U') {echo ' checked ';} ?> /> U-Promo Umum
        </label>
        <label class="checkbox-inline">
          <input  type="radio" name="DcAkum" value="A" <?php if ($umum == 'A') {echo ' checked ';} ?> /> A-Member Akumulatif
        </label>
        <label class="checkbox-inline">
          <input  type="radio" name="DcAkum" value="B" <?php if ($umum == 'B') {echo ' checked ';} ?> />B-Utamakan Promo Member
        </label>
        <label class="checkbox-inline">
          <input  type="radio" name="DcAkum" value="C" <?php if ($umum == 'C') {echo ' checked ';} ?> />C-Utamakan Promo Umum
        </label>
      </div>
      <div class="nav-tabs-custom col-sm-12">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Rumus Diskon</a></li>
          <li class=""><a href="#tab2" data-toggle="tab" aria-expanded="false">Item Diskon</a></li>
        </ul>
        <div class="tab-content bg">
          <!-- tab info produk -->
          <div class="tab-pane active" id="tab1">
            <div class="row">
              <div class="col-sm-6">
                <div class="panel panel-default">
                  <div class="panel-heading"><b>Diskon Produk</b> </div>
                  <div class="panel-body">
                    <div class="form-group col-sm-2">
                      <label>%+</label>
                      <input type="text" class="form-control currency" name="dis1" id="dis1" value="<?php echo $DcPrs1==""?"0":$DcPrs1; ?>" />
                    </div>
                    <div class="form-group col-sm-2">
                      <label>%+</label>
                      <input type="text" class="form-control currency" name="dis2" id="dis2" value="<?php echo $DcPrs2==""?"0":$DcPrs2; ?>"  />
                    </div>
                    <div class="form-group col-sm-2">
                      <label>%+</label>
                      <input type="text" class="form-control currency" name="dis3" id="dis3" value="<?php echo $DcPrs3==""?"0":$DcPrs3; ?>"  />
                    </div>
                    <div class="form-group col-sm-2">
                      <label>Rp</label>
                      <input type="text" class="form-control currency" name="disrp" id="disrp" value="<?php echo $DcRp==""?"0":$DcRp; ?>"  />
                    </div>
                  </div>
                </div>
                <div class="panel panel-default">
                  <div class="panel-heading"><b>Diskon HPP</b></div>
                  <div class="panel-body">
                    <div class="col-sm-12">
                      <label><input onchange="cek_hpp()" type="checkbox" name="inchpp" id="inchpp" value="Y" <?php if ($inchpp == 'Y') {echo ' checked ';} ?>> Termasuk Hpp</label>
                    </div>
                    <div class="col-sm-2">
                      <label>%+</label>
                      <input readonly type="text" class="form-control currency" name="dis_hpp1" id="dis_hpp1"  value="<?php echo $DcHPP1==""?"0":$DcHPP1; ?>" />
                    </div>
                    <div class="col-sm-2">
                      <label>%+ </label>
                      <input readonly type="text" class="form-control currency" name="dis_hpp2" id="dis_hpp2"  value="<?php echo $DcHPP2==""?"0":$DcHPP2; ?>" />
                    </div>
                    <div class="col-sm-2">
                      <label>%+ <span class="msg"></span></label>
                      <input readonly type="text" class="form-control currency" name="dis_hpp3" id="dis_hpp3"  value="<?php echo $DcHPP3==""?"0":$DcHPP3; ?>" />
                    </div>
                    <div class="col-sm-2">
                      <label>RP <span class="msg"></span></label>
                      <input readonly type="text" class="form-control currency" name="dis_hpp3rp" id="dis_hpp3rp"  value="<?php echo $DcHPPRp==""?"0":$DcHPPRp; ?>" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="box box-solid">
                  <div class="box-header with-border">
                    <i class="fa fa-text-width"></i>
                    <h3 class="box-title">Contoh</h3>
                  </div>
                  <div class="box-body">
                    <dl>
                      <dt>Perhitungan diskon adalah dari pricelist</dt>
                      <dd>Contoh harga pricelist = 10.000</dd>
                      <dd>Diskon = 10% + 10% + Rp 1.000</dd>
                      <dt>Harga Setelah Diskon 1</dt>
                      <dd>10.000 - (10.000 x 10%) = 9.000 </dd>
                      <dt>Harga Setelah Diskon 1</dt>
                      <dd>9.000 - (9.000 x 10%) = 8.100 </dd>
                      <dt>Harga Setelah Diskon 1</dt>
                      <dd>8.100 - 1.000 = 7.100 </dd>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- tabs 2 -->
          <div class="tab-pane" id="tab2">
            <div style="padding: 8px; background: #eee; float: left;">
              <button type="button" id="btn_tambah_pd" class="btn btn-info" onclick="cari_ref()" title="Pilih Produk/Merk"><i class="fa fa-plus"></i></button>
            </div> 
            <div class="col-sm-4" style="padding: 8px" onchange="reset()">
              <div class="input-group">
                <span class="input-group-addon" style="font-size: 12px; color: #333;"><strong>Jenis Diskon : </strong></span>
                <select class="form-control" id="jenis" name="jenis" onchange="jenis_ganti()">
                  <option <?php echo $DcJns=="P"?"selected":""; ?> value="P">Diskon Per Produk</option>
                  <option <?php echo $DcJns=="M"?"selected":""; ?> value="M">Diskon Per Merk</option>
                </select>
              </div>
            </div>    
            <div class="col-sm-5" style="padding: 8px">
              <div class="form-group">
                <div class="checkbox">
                  <label><input type="checkbox" name="cknofml" value="Y" <?php echo $cknofml=='Y'?'checked':''; ?>>Tidak Termasuk Produk Formula</label>
                </div>
              </div>
            </div>     
            <div class="table-responsive">
              <br>
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th width="20px">No</th>
                    <th width="40px">Action</th>
                    <th>Kode</th>
                    <th>Deskripsi</th>
                    <th class="prod-only">HPP</th>
                    <th class="prod-only">Harga Jual</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
          <!-- end tab -->
        </div>
      </div>
    </div>
  </form>

  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
  <script type='text/javascript'>
    var site = "<?php echo site_url();?>";
    $(document).ready(function() {
      $("input.date").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
      $("input.time").inputmask("hh:mm", {"placeholder": "hh:mm"});
      $("input.date").on('focus',function() {
        $(this).select();
      });
      $("input.date").datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        forceParse: true,
        Default: true,
        pickDate: true,
        todayHighlight: true,
      });
      $(window).keydown(function(e){
        var keyCode = e.keyCode || e.which;
        if (keyCode === 13) { 
          if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){
            e.preventDefault();
            return false;
          }
        }
      });
      jenis_ganti()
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
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else
          return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 0});
      });
    });
    <?php if ($button=="Update") { ?>
      tampil_pd()
      cek_hpp()
    <?php } ?>
    var seq = 0;
    var ket = "i";
    function cari_ref(){
      jns = $('#jenis').val();
      if (jns=="P") {
        cari_produk();
      }else{
        cari_merk();
      }
    }
    function cari_merk(){
      $('#modal_cari_merk').modal('show');
    }
    function cari_produk(){
      $('#modal_cari_produk').modal('show');
      $('#modal_cari_produk #kode').val($("#detail #id_sup").val());
      $('#modal_cari_produk #kode').attr("readonly",false);
      $("#modal_cari_produk #kirim option[value='Y']").remove();
      $("#modal_cari_produk #kirim option[value='']").remove();
      getData_produk(0);
    }

    function pilih_new(tipe=0) {
      var cb = tipe==0 ? $('.cbpd') : $('.cbmr')
      cb.each(function () {
        if(this.checked) {
          if(tipe==0) {
            pilih_produk(this.closest("tr"))
          } else {
            pilih_merk(this.closest("tr"))
          }
        }
      })
      $('#modal_cari_produk').modal('hide')
      $('#modal_cari_merk').modal('hide')
    }

    function pilih_produk(tr) {
      td     = $(tr).find('td');
      PdANo  = $(td[3]).text();
      pdnama = $(td[4]).text();
      merk   = $(td[7]).text();
      satuan = $(td[9]).text();
      hpl    = parseInt($(td[17]).text());
      hbl    = parseInt($(td[18]).text());
      DcANo  = $('#DcANo').val();
      console.log(td)
      seq++;
      if(PdANo!="") {
        $('.has-error').removeClass("has-error");
        tdo = '<tr id="tr-'+PdANo+'">';
        td =  '<td class="text-center">'+seq+'</td>\
        <td class="text-center">\
        <a href="javascript:void(0);" title="Hapus Produk" \
        onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a></td>\
        <td class="text-left">'+PdANo+'</td>\
        <td>\
        <span>'+pdnama+' - '+merk+' '+satuan+'</span>\
        <input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+PdANo+'">\
        <input type="hidden" class="hdhpl" id="hpl-'+PdANo+'" value="'+hpl+'" hbl="'+hbl+'">\
        <input type="hidden" class="vtdhpp" data-pd="'+PdANo+'">\
        <input type="hidden" class="vtdhj" data-pd="'+PdANo+'">\
        </td>\
        <td id="tdhpp-'+PdANo+'" class="text-right"></td>\
        <td id="tdhj-'+PdANo+'" class="text-right"></td>';
        tdc = '</tr>';
        if (ket=="i") {
          $("#tbl_produk tbody").append(tdo+td+tdc);
        } else if (ket=="u") {
          tr = $("#tbl_produk tbody tr.info");
          $(tr).html(td);
          ket ="i";
        }
        urut_seq()
        hitung_hpp_hj()
      }
    }

    function urut_seq() {
      tr = $("#tbl_produk tbody tr");
      for (var i = 0; i < tr.length; i++) {
        nmr = i+1;
        td = $(tr[i]).find("td");
        $(td[0]).html(nmr);
        $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
        $(tr[i]).find("input.inseq").attr("name","inseq["+nmr+"]");
      }
    }

    function hitung_hpp_hj() {
      var hdhpl = $('.hdhpl')
      hdhpl.each(function () {
        let hbl = parseInt($(this).attr('hbl'))
        let hpl = parseInt(this.value)
        let id  = (this.id).replace("hpl-", "")

        let prsa = hpl - (hpl * parseInt($('#dis1').val().replace(/,/g, "")) / 100)
        let prsb = prsa - (prsa * parseInt($('#dis2').val().replace(/,/g, "")) / 100)
        let prsc = prsb - (prsb * parseInt($('#dis3').val().replace(/,/g, "")) / 100)
        let hj   = prsc - parseInt($('#disrp').val().replace(/,/g, ""))
        $('#tdhj-'+id).html(rp(hj))
        $('.vtdhj[data-pd="'+id+'"]').val(hj)

        let hpp = $("#inchpp").prop("checked") ? hpl : hbl
        let hppa = hpp - (hpp * parseInt($('#dis_hpp1').val().replace(/,/g, "")) / 100)
        let hppb = hppa - (hppa * parseInt($('#dis_hpp2').val().replace(/,/g, "")) / 100)
        let hppc = hppb - (hppb * parseInt($('#dis_hpp3').val().replace(/,/g, "")) / 100)
        hpp = hppc - parseInt($('#dis_hpp3rp').val().replace(/,/g, ""))
        $('#tdhpp-'+id).html(rp(hpp))
        $('.vtdhpp[data-pd="'+id+'"]').val(hpp)
      })
    }

    function hapus_produk(a){
      pdno = $($(a).closest('tr').find("td")[3]).text();
      pdnm = $($(a).closest('tr').find("td")[4]).text();
      seqhps  = $($(a).closest('tr').find("td>.seq")).text();
      swal({
        title: "Konfirmasi Hapus Produk",
        text: "Yakin hapus Produk "+pdno+" - "+pdnm+" ini?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $(a).closest('tr').remove();
          urut_seq();
          ket ="i";
          // swal("Produk "+pdno+" - "+pdnm+" berhasil dihapus.", {
          //   icon: "success",
          // });
        } 
      });
    }
    function tampil_pd() {
      DcANo = $('#DcANo').val();
      jenis = $('#jenis').val();
      $.ajax({
        url: site+"promo/get_produk",
        type: "post",
        data: {'DcANo':DcANo,'jenis':jenis}
      })
      .done(function(data){
        $("#tbl_produk tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
      });
    }

// merek
function pilih_merk(tr) {
  td = $(tr).find('td');
  mrano = $(td[2]).text();
  mrnm = $(td[3]).text();
  DcANo = $('#DcANo').val();
  seq++;
  if (mrano!="") {
    $('.has-error').removeClass("has-error");
    tdo = '<tr>';
    td =  '<td class="text-center">'+seq+'</td>'+
    '<td class="text-center">'+
    '<a href="javascript:void(0);" title="Hapus Produk" '+
    'onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+
    '<td class="text-left">'+mrano+'</td>'+
    '<td>'+
    '<span>'+mrnm+'</span>'+
    '<input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+mrano+'">'+
    '</td>';
    tdc = '</tr>';
    if (ket=="i") {
      $("#tbl_produk tbody").append(tdo+td+tdc);
    } else if (ket=="u") {
      tr = $("#tbl_produk tbody tr.info");
      $(tr).html(td);
      ket ="i";
    }
    urut_seq();
  }
}
function reset(){
  $("#tbl_produk tbody tr").remove();
  ket ="i";
}
function cek_hpp() {
  if ($("#inchpp").prop("checked")) {
    $("#dis_hpp1").removeAttr("readonly");
    $("#dis_hpp2").removeAttr("readonly");
    $("#dis_hpp3").removeAttr("readonly");
    $("#dis_hpp3rp").removeAttr("readonly");
  }else{
    $("#dis_hpp1").attr("readonly", true);
    $("#dis_hpp2").attr("readonly", true);
    $("#dis_hpp3").attr("readonly", true);
    $("#dis_hpp3rp").attr("readonly", true);
    $("#dis_hpp1").val("0");
    $("#dis_hpp2").val("0");
    $("#dis_hpp3").val("0");
    $("#dis_hpp3rp").val("0");
  }
  hitung_hpp_hj()
}

$("#DcIncJam").click(function() {
  if($(this).is(":checked")){
    $("#DcJam1").removeAttr("disabled");
    $("#DcJam2").removeAttr("disabled");
  } else {
    $("#DcJam1").attr("disabled",true);
    $("#DcJam2").attr("disabled",true);
  }
});

$('.currency').change(function() { hitung_hpp_hj() })
$('.currency').blur(function() { hitung_hpp_hj() })
$('.currency').keyup(function() { hitung_hpp_hj() })
</script>