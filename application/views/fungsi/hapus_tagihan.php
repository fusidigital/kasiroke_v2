
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Hapus Tagihan
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php  echo base_url() ?>hapus_tagihan">Hapus Tagihan</a></li>
    </ol>
  </section>
  <section class="content">
    <div class="action-container">
      <div class="action-devider"></div><div class="action-devider"></div>
      
      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus" onclick="hapus()"><i class="fa fa-trash-o "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Tagihan</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
            <div class="box-header form-horizontal" style="padding-bottom: 0;">
              <div class="col-sm-6">
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">No Tagihan</label>
                  <div class="col-md-9">
                    <input type="text" class="form-control" name="no_tagihan" id="no_tagihan" placeholder="Ketik no tagihan..." />
                  </div>
                </div>
                <br>
                <div id="info_tagihan"></div>
                
              </div>
            </div>
          </div>
          
        </div>
      </section>
    </div>
    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
    <script>
       $('#no_tagihan').autocomplete({
          serviceUrl: site+'tagihan/cari_notagihan',
          autoSelectFirst:true,
          onSelect: function (data){
            $('#no_tagihan').val(data.no_tagihan)
             $('#info_tagihan').html(`<div class="card" style="width: 50rem;">
                  <div class="card-header">
                    <b>Informasi Tagihan</b>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">No Tagihan : <b>`+data.no_tagihan+`</b></li>
                    <li class="list-group-item">Supplier   : <b>`+data.nama+ ` - `+data.spano+`</b></li>
                    <li class="list-group-item">Total Tagihan : <b>`+rp(data.tagihan)+ `</b></li>
                  </ul>
                </div>`);
          }

        });


        function hapus(){
          var no_tt = $('#no_tagihan').val();
          if(no_tt == "" || no_tt == null){
              showMsg('Peringatan','Silakan masukan no tagihan dahulu...');
          }else{
            let no = {
              text : "Tidak",
              value : "0"
            }

            let yes = {
              text : "Ya",
              value : "1"
            }
              swal("Konfirmasi","Yakin Hapus No Tagihan "+no_tt,{
                buttons: {
                  cancel: "Batal",
                  no: no,
                  yes: yes,
                },
              }).then((val) => {
                
                if(val == "0"){
                  $('#no_tagihan').val("");
                  $("#info_tagihan").empty();
                  $("#info_tagihan").hide();
                }else if(val == "1"){
                  $.ajax({
                    url  : site+'tagihan/aksi_hapus_tagihan',
                    type : 'post',
                    data : {'notagihan' : $('#no_tagihan').val()},
                    dataType : 'json',
                    beforeSend : function() {
                      $("#loading").show()
                    }
                  }).done(function(data){
                      $("#loading").hide();
                      if(data == 'ok'){
                        showMsg('Informasi','Tagihan berhasil dihapus');
                        $('#no_tagihan').val('');
                        $("#info_tagihan").empty();
                        $("#info_tagihan").hide();
                      }else{
                        showMsg('Peringatan','Tagihan gagal dihapus');
                      }
                  }).fail(function (jqXHR, textStatus, errorThrown){
                    $("#loading").hide()
                    console.error("The following error occurred: "+textStatus, errorThrown)
                    console.log(jqXHR.responseText)
                  })
                }else{
                  showMsg('Peringatan','Dibatalkan');
                }

              })
          }
        }

    </script>
    


