<style type="text/css">
  .pi-cb { margin-right: 30px; }
  .pi-cb:hover, .pi-rad:hover { cursor: pointer; }
  .disable-select { user-select: none; -moz-user-select: none; }
  <?=$PIPPh=='Y'?'':'.tp { display: none }'?> 
</style>
<form>
  <div class="box box-primary">
    <div class="box-body form-horizontal">
      <div style="padding: 0 15px; margin-top: -10px;">
        <div class="row" style="margin-bottom: 12px;">
          <div class="col-md-4" style="margin-top: 17px; margin-bottom: -17px;">
            <div class="form-group">
              <label class="col-md-4 control-label text-left">Tgl Finalize</label>
              <div class="col-md-8">
                <input type="text" class="form-control input-sm" readonly value="<?php echo $PITglFnlz ?>" />
              </div>
            </div>
          </div>
          <div class="col-md-2">
          </div>
          <div class="col-md-6">
            <div class="input-group">
              <span class="input-group-addon bg-blue text-bold" style="border: 0">Total Rp.</span>
              <input value="0" type="text" readonly id="PITotal" class="form-control input-lg currency text-right bg-blue text-bold" style="border: 0" />
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label class="col-md-4 control-label text-left">No. Invoice</label>
              <div class="col-md-8">
                <input type="text" class="form-control input-sm" readonly name="PIANo" id="PIANo" placeholder="AUTO" value="<?php echo $PIANo ?>" />
              </div>
            </div>
          </div>
          <div class="form-group col-md-8">
            <label class="col-sm-3 control-label text-left">Supplier</label>
            <div class="col-sm-9">
              <div class="input-group" style="width:100%">
                <div style="width:130px">
                  <input readonly type="text" name="SpANo" id="SpANo" class="form-control input-sm" value="<?=$SpANo?>" title="Supplier" />
                </div>
                <div class="input-group">
                  <input type="text" class="form-control input-sm inp-form" id="nama_sup" placeholder="Ketik nama Supplier" value="<?=$SpNm?>" autocomplete="off">
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('http://localhost/all/qhomepro.bjhome/suplier?q='+$('#SpANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label class="col-md-4 control-label text-left">Tanggal Invoice</label>
              <div class="col-md-8">
                <input type="text" class="form-control input-sm date required inp-form" name="PITgl" id="PITgl" value="<?php echo $PITgl ?>" title="Tanggal Invoice" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-4 control-label text-left">No Faktur Pajak</label>
              <div class="col-md-8">
                <input type="text" class="form-control input-sm required inp-form" name="PINoFP" id="PINoFP" value="<?php echo $PINoFP ?>" title="No Faktur Pajak" value="JHB873983476" />
              </div>
            </div>
          </div>
          <div class="form-group col-md-8">
            <label class="col-sm-3 control-label text-left">Alamat</label>
            <div class="col-sm-9">
              <textarea class="form-control inp-form" rows="3" name="PIAlmt" id="PIAlmt" title="Alamat"><?php echo $PIAlmt ?></textarea>
            </div>
          </div>
        </div>

        <div class="row disable-select">
          <label class="control-label pi-cb" style="margin-left: 4px;"><input class="inp-form" type="checkbox" name="PIFP" <?=$PIFP=='Y'?'checked':''?> >&nbsp;Faktur Pajak</label>
          <label class="control-label pi-cb"><input class="inp-form" type="checkbox" name="PIPPh" id="PIPPh" <?=$PIPPh=='Y'?'checked':''?> >&nbsp;PPh 23</label>
          <label class="control-label pi-rad tp">Tarif PPh 23 :&nbsp;</label>
          <label class="control-label pi-rad tp"><input class="inp-form" type="radio" name="PITarifPPh" value="2" <?=$PITarifPPh!='15'?'checked':''?> > 2%</label>
          <label class="control-label pi-cb tp"><input class="inp-form" type="radio" name="PITarifPPh" value="15" <?=$PITarifPPh=='15'?'checked':''?> > 15%</label>
          <label class="control-label pi-cb"><input class="inp-form" type="checkbox" name="PIPPhE" <?=$PIPPhE=='Y'?'checked':''?> >&nbsp;PPh 4 (2)</label>
        </div>
      </div>

      <div class="nav-tabs-custom" id="po_tab" style="margin-top: 20px;">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Detail</a></li>
        </ul>
        <div class="tab-content" style="padding: 20px 30px;">
          <div class="tab-pane row active" style="margin: 0" id="tab1">
            <div class="row">
              <div class="col-md-1">
                <button type="button" id="bt-new-det" onclick="reset_det()" class="btn btn-default btn-sm" title="Tambah Detail"><i class="fa fa-file "></i></button>
              </div>
              <div class="col-md-7">
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Deskripsi</label>
                  <div class="col-md-9">
                    <input type="text" class="form-control input-sm inp-det inp-form" id="detdesc" />
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label class="col-md-4 control-label text-left">Nominal (Rp)</label>
                  <div class="col-md-8">
                    <input type="text" class="form-control input-sm currency text-right inp-det inp-form" id="detnom" />
                  </div>
                </div>
              </div>
              <div class="col-md-1">
                <input type="hidden" id="detseq" value=0>
                <button type="button" id="bt-add-det" onclick="tambah_detail()" class="btn btn-success btn-sm" title="OK" style="float: right;">
                  <i class="fa fa-check "></i>
                </button>
              </div>
            </div>

            <div class="row" style="margin: 20px 50px 0">
              <div class="col-md-12">
                <table class="table table-bordered table-striped" id="tbl_produk">
                  <thead>
                    <tr id="bg-tabel"></tr>
                  </thead>
                  <tbody id="tb-det"><tr><td colspan="4" class="text-center">Belum ada data</td></tr></tbody>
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
<script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";

  $(function() {
    $('#bg-tabel').html('\
      <th nowrap class="text-center" style="width: 50px">No</th>\
      <th nowrap class="text-center" width="10">Hapus</th>\
      <th nowrap class="text-center">Deskripsi</th>\
      <th nowrap class="text-center">Nominal (Rp)</th>\
      ')
    if('<?=$PIANo?>'.trim()==''&&'<?=$is_read?>'=='false') {
      get_tempo()
    } else {
      if('<?=$is_edit?>'=='false') {
        $('#bg-tabel').html('\
          <th nowrap class="text-center" style="width: 50px">No</th>\
          <th nowrap class="text-center">Deskripsi</th>\
          <th nowrap class="text-center">Nominal (Rp)</th>\
          ')
        get_detail('<?=$PIANo?>', '<?=$is_edit?>')
      } else {
        get_tempo()
      }
    }
    if('<?=$is_read?>'=='true') {
      $('#bt-new-det').attr('disabled', 'true')
      $('#bt-add-det').attr('disabled', 'true')
      $('.inp-form').attr('disabled', 'true')
    }

    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

    $("input.date").datepicker({
      format: 'dd/mm/yyyy',
      autoclose: true,
      forceParse: true,
      Default: true,
      pickDate: true,
      todayHighlight: true,
    })

    $('#nama_sup').autocomplete({
      serviceUrl: site+'suplier/cari/non-konsinyasi',
      autoSelectFirst:true,
      width: '300px',
      onSelect: function (data){
        $('#SpANo').val(''+data.id);
        sup = data.id;
        pkp = data.SpPKP;
        $('#nama_sup').val(''+data.nama);
        $('#sp_konsy').val(''+data.konsy);
        if (pkp.trim()=="Y") {
          $('#pajangan').prop('checked',true);
        }else{
          $('#pajangan').removeAttr('checked');
        }
      }
    })

    $("input.date").datepicker({
      format: 'dd/mm/yyyy',
      autoclose: true,
      forceParse: true,
      Default: true,
      pickDate: true,
      todayHighlight: true,
    })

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
    })
    $('input.currency').focus(function() { $(this).select() })

    $('#PIPPh').change(function () {
      if ($('#PIPPh').is(":checked")) {
        $('.tp').fadeIn('fast')
      } else {
        $('.tp').hide()
      }
    })
  })

  function reset_det() {
    $('.inp-det').val('')
    $('#detseq').val(0)
    $('#detdesc').focus()
    $('tr').removeClass('info')
    $('[title="OK"]').removeClass('btn-info')
    $('[title="OK"]').addClass('btn-success')
  }

  async function tambah_detail() {
    var d = $('#detdesc').val()
    var n = $('#detnom').val()
    var s = $('#detseq').val()
    var p = $('#PIANo').val().trim()
    if(d.trim()=='') {
      showMsg('Peringatan', 'Mohon isi Deskripsi', function() {
        $('#detdesc').focus()
      })
    } else if(n.trim()=='') {
      showMsg('Peringatan', 'Mohon isi Nominal', function() {
        $('#detnom').focus()
      })
    } else {
      await ajaxx('tambah_detail', {detdesc: d, detnom: n, s: s, p: p})
      get_tempo()
      reset_det()
    }
  }

  function edit_detail(a, s) {
    $('tr').removeClass('info')
    tr = $(a).closest('tr')
    $(tr).addClass("info")
    desc = $($(tr).find("td")[2]).text()
    nomi = $($(tr).find("td")[3]).text()
    $('#detdesc').val(desc)
    $('#detnom').val(nomi)
    $('#detseq').val(s)
    $('[title="OK"]').removeClass('btn-success')
    $('[title="OK"]').addClass('btn-info')
  }

  function hapus_detail(s) {
    swal({
      title: "Konfirmasi Hapus Detail",
      text: "Yakin hapus detail ini?",
      icon: "warning",
      buttons: true, dangerMode: true
    }).then((y) => {
      if(y) { do_hapus(s) } 
    })
  }

  async function do_hapus(s) {
    await ajaxx('hapus_detail', {s: s})
    get_tempo()
    reset_det()
  }

  async function get_tempo() {
    var p = $('#PIANo').val().trim()
    var x = await ajaxx('get_tempo', {p:p})
    x = JSON.parse(x)
    $('#tb-det').html(x['tb'])
    $('#PITotal').val(x['tot'])
  }

  async function get_detail(id) {
    var x = await ajaxx('get_detail', {id:id})
    x = JSON.parse(x)
    $('#tb-det').html(x['tb'])
    $('#PITotal').val(x['tot'])
  }

</script>