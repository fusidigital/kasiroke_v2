<div class="box box-primary">
  <div class="box-body form-horizontal">
    <form action="<?php echo $action; ?>" method="post">
      <input type="hidden" name="btn" value="<?php echo $button; ?>" />
      <div class="box-header with-border">
      </div>

<!--       <div class="form-group col-md-9">
        <label for="wilnm">Wilayah:</label>
        <input required type="search" class="form-control required" id="wilnm" value="<?=$wilnm?>" placeholder="Ketik nama Provinsi/Kabupaten/Kota/Kecamatan/Kelurahan" autocomplete="off">
        <input required type="hidden" name="OnANo" id="OnANo" value="<?=$OnANo?>">
      </div>

      <div class="form-group col-md-3">
        <label for="email">Tipe:</label>
        <input type="text" class="form-control" id="tipe" value="<?=$tipe?>" disabled>
      </div>
    -->

    <?php if($type!='read') { ?>
      <div class="form-group col-md-3">
        <label for="prov">Provinsi:</label>
        <input type="search" class="form-control required timwil" id="prov" value="<?=$prov?>">
        <input type="hidden" class="timwil" id="idprov" value="<?=$idprov?>">
      </div>

      <div class="form-group col-md-3">
        <label for="prov">Kota/Kabupaten:</label>
        <input type="search" class="form-control required timwil" id="kota" value="<?=$kota?>">
        <input type="hidden" class="timwil" id="idkota" value="<?=$idkota?>">
      </div>

      <div class="form-group col-md-3">
        <label for="prov">Kecamatan:</label>
        <input type="search" class="form-control required timwil" id="keca" value="<?=$keca?>">
        <input type="hidden" class="timwil" id="idkeca" value="<?=$idkeca?>">
      </div>

      <div class="form-group col-md-3">
        <div class="form-group col-md-10">
          <label for="prov">Kelurahan:</label>
          <input type="search" class="form-control required timwil" id="kelu" value="<?=$kelu?>">
          <input type="hidden" class="timwil" id="idkelu" value="<?=$idkelu?>">
        </div>
        <div class="form-group col-md-2">
          <input type="button" class="btn btn-danger" id="bt-reset" value="X" style="float: right; margin-top: 22px;" onclick="reset_wil()" />
        </div>
      </div>
    <?php } ?>

    <div class="form-group col-md-4">
      <label for="save">Wilayah (yg disimpan):</label>
      <input required type="text" class="form-control required timwil" id="save" value="<?=$save?>" readonly>
      <input required type="hidden" name="idsave" class="timwil" id="idsave" value="<?=$idsave?>">
    </div>

    <div class="form-group col-md-4">
      <label for="OnHrg">Biaya kirim:</label>
      <input required type="text" name="OnHrg" class="form-control required currency text-right" id="OnHrg" value="<?=$OnHrg?>">
    </div>

    <div class="form-group col-md-4">
      <label for="grup">Grup:</label>
      <input required type="text" name="grup" class="form-control required" id="grup" value="<?=$grup?>" placeholder="Pilih grup atau ketikkan untuk menambah" autocomplete="off">
    </div>
  </form>
</div>
<div class="box-footer">
  <i>Terakhir diakses oleh : <strong><?= $OnLsUsrNm ?></strong> Pada <strong><?= last_tgl($OnLsUpd) ?></strong></i>
</div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script>
  $(function() {
    uppercase()
    <?php if($type=='read') { ?>
      $('#detail input').attr('disabled', true)
    <?php } else { ?>
      // $('#detail input#wilnm').focus()
      $('#detail input#prov').focus()
    <?php } ?>
  })

  // $('#wilnm').autocomplete({
  //   serviceUrl: site+'ongkir/cari_wil',
  //   autoSelectFirst:true,
  //   width: 'calc(100% - 257px)',
  //   onSelect: function(data) {
  //     $('#OnANo').val(data.id)
  //     $('#wilnm').val(data.nama)
  //     $('#tipe').val(data.tipe)
  //     $('#OnHrg').focus()
  //   }
  // })

  $('#prov').autocomplete({
    serviceUrl: site+'ongkir/cari_wila/',
    autoSelectFirst:true,
    params: {'parent': ''},
    width: 'calc(100% - 257px)',
    onSelect: function(data) {
      $('#idprov, #idsave').val(data.id)
      $('#prov, #save').val(data.value)
      // $('#kota').focus()

      $('#kota').autocomplete({
        serviceUrl: site+'ongkir/cari_wila/',
        autoSelectFirst:true,
        params: {'parent': $('#idprov').val()},
        width: 'calc(100% - 257px)',
        onSelect: function(data) {
          $('#idkota, #idsave').val(data.id)
          $('#kota, #save').val(data.value)
          // $('#keca').focus()

          $('#keca').autocomplete({
            serviceUrl: site+'ongkir/cari_wila/',
            autoSelectFirst:true,
            params: {'parent': $('#idkota').val()},
            width: 'calc(100% - 257px)',
            onSelect: function(data) {
              $('#idkeca, #idsave').val(data.id)
              $('#keca, #save').val(data.value)
              // $('#kelu').focus()

              $('#kelu').autocomplete({
                serviceUrl: site+'ongkir/cari_wila/',
                autoSelectFirst:true,
                params: {'parent': $('#idkeca').val()},
                width: 'calc(100% - 257px)',
                onSelect: function(data) {
                  $('#idkelu, #idsave').val(data.id)
                  $('#kelu, #save').val(data.value)
                  $('#OnHrg').focus()
                }
              })
            }
          })
        }
      })
    }
  })

  $('#grup').autocomplete({
    serviceUrl: site+'ongkir/cari_grup',
    autoSelectFirst:true,
    width: 'calc(100% - 257px)',
    onSelect: function(data) {
      $('#grup').val(data.value)
    }
  })


  $('input.currency').bind("keyup change", function() {
    rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''))
    rpp = isNaN(rpp)?0:rpp
    b = $(this).val()
    if (b.substr(b.length - 1)!=".") {
      if ((rpp % 1)<0) {
        $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}))
      } else {
        if (b.substr(b.length - 2)!=".0") {
          $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}))
        }
      }
    }
  })

  $('input.currency').focus(function(){
    $(this).select()
  })

  function reset_wil() {
    swal({
      title: "Reset input wilayah?",
      // text: message, 
      icon: "warning",
      buttons: true,
      dangerMode: true,
    }).then((willDelete) => {
      if (willDelete) {
        $('.timwil').val('')
        $('#prov').focus()
      }
    })
  }
</script>