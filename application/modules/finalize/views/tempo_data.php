<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Finalize Otomatis
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"> Finalize Otomatis</li>
    </ol>
  </section>
  <form>
    <section class="content">
      <div class="box box-primary">
        <div class="box-header form-horizontal">
          <div class="col-sm-6">
            <div class="form-group">
              <b>Data Siap Final</b>
            </div>
            <a class="btn btn-danger" href="<?php echo base_url('finalize') ?>"><i class="fa fa-arrow-left"></i> Back</a>
            <button class="btn btn-success" type="button" onclick="javascript:$('#modalfinal').modal('show')"><i class="fa fa-refresh"></i> Finalize Data</button>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <b>User : <?php echo $this->session->userdata("username"); ?></b><br>
              <b>IP : <?php echo $this->input->ip_address(); ?></b>
            </div>
          </div>
        </div>
        <div class="box-body" id="tbl_data">
          <div class="table-responsive">
            <table class="table table-bordered table-responsive" id="tbl_produk">
              <thead>
                <tr>
                  <th>No</th>
                  <th>No SO</th>
                  <th>Total</th>
                  <th>Bayar</th>
                </tr>
              </thead>
              <tbody>
                <?php $seq=0;
                foreach ($final_data as $final)
                  { $seq++; ?>
                    <tr>
                      <td width="20px"><?php echo $seq ?></td>
                      <td><a target="_blank" href="<?php echo base_url('so').'?q='.$final->SOANo ?>"><?php echo $final->SOANo ?></a></td>
                      <td><?php echo rp($final->Value) ?></td>
                      <td><?php echo rp($final->TotByr) ?></td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>
    </div>
    <div class="modal fade bs-example-modal-sm" id="modalfinal" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Pilih Tanggal Final</h4>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label class="control-label text-left">Tanggal Finalize</label>
              <input type="text" class="form-control date date2" name="tglfinal" id="tglfinal" value="<?php echo date('d/m/Y') ?>"> 
            </div>
            <div class="form-group">
              <button class="btn btn-success" type="button" onclick="final()"><i class="fa fa-check"></i> Proses</button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script type="text/javascript">
      var site = "<?php echo site_url();?>";
      function final() {
        tgl = $('#tglfinal').val();
        $.ajax({
          url: site+"finalize/set_final",
          type: "post",
          data: {'tgl':tgl}
        })
        .done(function(data){
         if (data.trim()=="OK") {
          showMsg('Informasi','Finalize Otomatis Berhasil');
          $('#modalfinal').modal('hide');
          $("#tbl_produk tbody").html("");
        } else {
          showMsg('Gagal Finalize',data);
        }
      })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ jqXHR.responseText, errorThrown);
        });
      }
    </script>