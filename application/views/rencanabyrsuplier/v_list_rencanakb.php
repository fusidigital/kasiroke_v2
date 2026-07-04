<style>
 
</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <div class="content-header">
    <h1>RENCANA PEMBAYARAN SUPLIER</h1>
    
    <ol class="breadcrumb">
    <li><a href="<?=base_url()?>"><i class="fa fa-dashboard"></i>Home</a></li>
    <li><a href="<?=base_url()?>rencanabyrsuplier">Rencana Pembayaran Suplier</a></li>
    </ol>
  </div>
  <div class="content-header">
    <div class="box box-danger col-lg-12" id="detail" style="padding:10px;">
      <div style="border-bottom:1px solid #ddd;overflow: auto;">
      <?php if(cek_akses('rps')){ ?>
        <div class="col-lg-12">
          <div class="col-lg-3">
            <div class="form-group">
              <label >KONTRABON</label>
              <div >
                  <input type="text" class="form-control input-sm " name="kontrabon" value="" id="kontrabon" autocomplete="off" style="margin-bottom:5px;">
                  <input type="radio" name="statusByr" id="statusByrBelum" value="BelumLunas" checked>
                  <label for="statusByrBelum">Belum Lunas</label>&nbsp;&nbsp;
                  <input type="radio" name="statusByr"  id="statusByrLunas" value="Lunas">
                  <label for="statusByrLunas">Lunas</label>
                  <input type="hidden" class="form-control input-sm " readonly name="noKB" value="" id="noKB">
              </div>
            </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group">
              <label >NOMINAL</label>
              <div >
                  <input type="text" class="form-control input-sm " readonly name="nominal" value="" id="nominal">
                  <input type="hidden" class="form-control input-sm " readonly name="sisa" value="" id="sisa">
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label >NAMA SUPPLIER</label>
              <div >
                  <input type="text" class="form-control input-sm " readonly name="nmsuplier" value="" id="nmsuplier">
              </div>
            </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group">
              <label >JATUH TEMPO</label>
              <div >
                  <input type="text" class="form-control input-sm date" name="tgltempo" value="" id="tgltempo">
              </div>
            </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group">
              <label >TANGGAL BAYAR</label>
              <div >
                  <input type="text" class="form-control input-sm date" name="tglbayar" value="" id="tglbayar" style="margin-bottom:5px;">
                  <input type="hidden" class="form-control input-sm" name="status" value="baru" id="status">
                  <input type="hidden" class="form-control input-sm" name="idPerencanaan" value="" id="idPerencanaan">
                  <button class="btn btn-primary btn-sm" name="btn_simpan" onclick="simpanRencana()" id="btnSimpan"><i class="fa fa-save"></i>&nbsp;Simpan</button>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
        <!-- <div class="col-lg-12 text-right">
          <div class="form-group">
            <label ></label>
            <div >
                <input type="hidden" class="form-control input-sm" name="status" value="baru" id="status">
                <input type="hidden" class="form-control input-sm" name="idPerencanaan" value="" id="idPerencanaan">
                <button class="btn btn-primary btn-sm" name="btn_simpan" onclick="simpanRencana()" id="btnSimpan"><i class="fa fa-save"></i>&nbsp;Simpan</button>
            </div>
          </div>
        </div> -->

      </div>
      
      <div class="col-lg-12" style="padding:15px;" id="mainRencana">
        <table class="table table-bordered table-striped" id="dataRencana">
          <thead>
            <tr>
              <th  class="text-center bg-primary">NO</th>
              <th  class="text-center bg-primary">NAMA SUPLIER</th>
              <th  class="text-center bg-primary">KONTRA BON</th>
              <th  class="text-center bg-primary">NOMINAL</th>
              <th  class="text-center bg-primary">JATUH TEMPO</th>
              <th  class="text-center bg-primary">TANGGAL BAYAR</th>
              <th  class="text-center bg-primary"></th>
            </tr>
          </thead>
          <tbody>
           
          </tbody>
        </table>
      </div>
    </div>
  </div>    
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type="text/javascript">
  var no_kontrabon = [];
  var table;
  var stBayar='BelumLunas';
  $(document).ready( function () {
    table = $('#dataRencana').DataTable({ 
 
        "processing": true, 
        "serverSide": true, 
        "iDisplayLength": 50,
        "order": [], 
        "ajax": {
            "url": "<?php echo base_url('rencanabyrsuplier/getdatatable')?>",
            "type": "POST"
        },
 
        "columnDefs": [
        { 
            "targets": [ 0 ], 
            "orderable": false,
        },
        { 
            "targets": [ 1], 
            "orderable": true,
        },
        { 
            "targets": [ 2], 
            "className": "text-center"
        },
        { 
            "targets": [ 3], 
            "className": "text-right"
        },
        { 
            "targets": [ 4], 
            "className": "text-center"
        },
        { 
            "targets": [ 5], 
            "className": "text-center"
        },
        ],
 
    });

    $('#dataRencana tbody').on( 'click', '.edit', function () {
        var data = table.row( $(this).parents('tr') ).data();
        $('#kontrabon').val(data[2]+' - '+data[1]);
        $('#noKB').val(data[2]);
        $('#nominal').val(formatMoney(data[3].replaceAll(',',''), ",", "."));
        $('#sisa').val(data[3].replace(',',''));
        $('#nmsuplier').val(data[1]);
        $('#tgltempo').val(data[4]);
        $('#tglbayar').val(data[5]);
        $('#status').val('edit');
        $('#idPerencanaan').val($(this).attr('data-idperencanaan'));
        $('#btnSimpan').html('<i class="fa fa-edit"></i>&nbsp;Update');
    } );

    $('#statusByrBelum').change(function () {
      stBayar = 'BelumLunas';
      siteKontra = site+'rencanabyrsuplier/cari_kb/'+stBayar+'/';
      console.log(siteKontra);
    });

    $('#statusByrLunas').change(function () {
      stBayar = 'Lunas';
      siteKontra = site+'rencanabyrsuplier/cari_kb/'+stBayar+'/';
      console.log(siteKontra);
    });

  });


  $('#kontrabon').autocomplete({
    serviceUrl: site+'rencanabyrsuplier/cari_kb/'+stBayar+'/',
    dataType:"json",
    minLength: 3,
    autoSelectFirst:true,
    onSearchStart: function () {
      var input = $(this),
      instance = input.data('autocomplete');
      instance.options.serviceUrl = site+'rencanabyrsuplier/cari_kb/'+stBayar+'/';
    },
    onSelect: function (data){
      if (!no_kontrabon.includes(data.id)) {
        $('#noKB').val(data.id);
        $('#nominal').val(formatMoney(data.sisa, ",", "."));
        $('#sisa').val(data.sisa);
        $('#nmsuplier').val(data.SpNm);
        $('#status').val('baru');
        $('#btnSimpan').html('<i class="fa fa-save"></i>&nbsp;Simpan');
      }
    }
  });

  

  function delRencana(id,kontrabon){
    swal("Konfirmasi","Apakah anda ingin menghapus data rencana pembayaran kontrabon "+kontrabon+"?",{
      buttons: {
        yes: {
          text: "Ya, Hapus",
          value: "hapus",
        },
        cancel: "Batal",
      },
    }).then((val) => {
      if (val=='hapus') {
        $.ajax({
          url : site+"rencanabyrsuplier/delete",
          type: "post",
          data: 'idRencana='+id,
          beforeSend: function() {
            $("#loading").show()
          },
          success: function(data) {
            $("#loading").hide()
            if(data.code=='1'){  
              showMsg('Informasi','Data rencana pembayaran kontrabon '+kontrabon+' berhasil dihapus.');
              table.ajax.reload();
            }else{
              showMsg('Peringatan','Anda tidak diperbolehkan hapus data.');
            }
          },
          error: function(jqXHR, exception) {
            $("#loading").hide()
            console.log(jqXHR.responseText)
          }
        })
      }
    });
  }

  function simpanRencana(){
    if($('#kontrabon').val()==''){
      showMsg("Peringatan","Kontrabon belum diisi");
      $("#loading").hide();
    }else if($('#sisa').val()==''){
      showMsg("Peringatan","Kontrabon belum dipilih");
      $("#loading").hide();
    }else if($('#tgltempo').val()==''){
      showMsg("Peringatan","Tanggal jatuh tempo belum diisi");
      $("#loading").hide();
    }else{
      form = $('#detail');
      inp = $(form).find('input')
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val()
      }
      $.ajax({
        url : site+"rencanabyrsuplier/create_action",
        type: "post",
        data: post,
        beforeSend: function() {
          $("#loading").show()
        },
        success: function(data) {
          if(data.code=='1'){
            if(data.tipe=='baru'){
              showMsg('Informasi','Data rencana pembayaran kontrabon '+$('#noKB').val()+' <br />untuk suplier '+$('#nmsuplier').val()+' berhasil dibuat.');
            }else{
              showMsg('Informasi','Data rencana pembayaran kontrabon '+$('#noKB').val()+' <br />untuk suplier '+$('#nmsuplier').val()+' berhasil diupdate.')
            }
            
            $('#kontrabon').val('');
            $('#sisa').val('');
            $('#tgltempo').val('');
            $('#tglbayar').val('');
            $('#nmsuplier').val('');
            $('#noKB').val('');
            $('#nominal').val('');
            $('#idPerencanaan').val('');
            $('#status').val('baru');
            table.ajax.reload();
            $("#loading").hide();
          }else{
            if(data.tipe=='baru'){
              showMsg("Peringatan","Gagal membuat rencana pembayaran");
            }else{
              showMsg("Peringatan","Gagal update rencana pembayaran");
            }
            
            $("#loading").hide();
          }
        },
        error: function(jqXHR, exception) {
          $("#loading").hide()
          console.log(jqXHR.responseText)
        }
      })
    }
  }

  function formatMoney(amount, decimalCount = 2, decimal = ".", thousands = ",") {
    try {
      decimalCount = Math.abs(decimalCount);
      decimalCount = isNaN(decimalCount) ? 2 : decimalCount;

      const negativeSign = amount < 0 ? "-" : "";

      let i = parseInt(amount = Math.abs(Number(amount) || 0).toFixed(decimalCount)).toString();
      let j = (i.length > 3) ? i.length % 3 : 0;
      uang=negativeSign +
        (j ? i.substr(0, j) + thousands : '') +
        i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + thousands) +
        (decimalCount ? decimal + Math.abs(amount - i).toFixed(decimalCount).slice(2) : "");
      return uang;
    } catch (e) {
      console.log(e)
    }
  };
  
</script>