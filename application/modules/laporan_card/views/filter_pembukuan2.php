<!-- FILTER BUKU BESAR -->
<div class="modal fade" id="modal_filter_pmb2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Filter Laporan Pembukuan 2</h4>
      </div>
      <div class="modal-body">
        <div class="form-group filter filter_buku_besar filter_jurnal">
          <label>Tanggal :</label>
          <div class="input-group">
            <input type="text" name="pb_tgl1" id="pb_tgl1" class="form-control date" value="<?php echo date('d/m/Y') ?>">
            <div class="input-group-btn">
              <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
            </div>
            <div class="input-group-addon"> s.d. </div>
            <input type="text" name="pb_tgl2" id="pb_tgl2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
            <div class="input-group-btn">
              <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
            </div>
          </div>
        </div>
        <div class="form-group filter filter_neraca_saldo">
          <label>Periode :</label>
          <div class="row" style="padding: 13px;">
            <div class="col-md-6">
              <select class="form-control input-sm" name="pb2_bulan" id="pb2_bulan">
                <?php 
                $bln = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                for ($i=0; $i < count($bln); $i++) { 
                  echo "<option value='".$bln[$i]."'>".$bln[$i]."</option>";
                }
                ?>
              </select>
            </div>
            <div class="col-md-6">
              <input type="number" min="2000" max="9999" value="2010" class="form-control input-sm" name="pb2_tahun" id="pb2_tahun">
            </div>
          </div>
        </div>
        <div class="panel panel-default filter filter_buku_besar filter_neraca_saldo filter_jurnal" style="margin-bottom: 10px;">
          <div class="panel-heading">
            <h3 class="panel-title">Akun Perkiraan</h3>
          </div>
          <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">
            <div class="radio"><label onclick="javascript:$('#pb_acp').val('');$('#pb_acs').val('');$('#pb_acg').val('')"><input type="radio" name="pb_jns_acp" checked value="all">ALL</label></div>
            <div class="radio">
              <label style="width: 100%">
                <input onclick="javascript:$('#pb_acs').val('');$('#pb_acg').val('')" type="radio" name="pb_jns_acp" value="acp">Hanya Akun Perkiraan
                <input type="hidden" name="pb_acp_id" id="pb_acp_id" value="acc" onclick="reset_acc()">
                <input type="text" name="pb_acp" id="pb_acp" class="form-control input-sm" placeholder="Ketik minimal 2 huruf">
              </label>
            </div>
            <div class="radio">
              <label style="width: 100%">
                <input onclick="javascript:$('#pb_acp').val('');$('#pb_acg').val('')" type="radio" name="pb_jns_acp" value="acs">Hanya Sub Akun Perkiraan
                <input type="hidden" name="pb_acs_id" id="pb_acs_id" value="acc" onclick="reset_acc()">
                <input type="text" name="pb_acs" id="pb_acs" class="form-control input-sm" placeholder="Ketik minimal 2 huruf">
              </label>
            </div>
            <div class="radio">
              <label style="width: 100%">
                <input onclick="javascript:$('#pb_acp').val('');$('#pb_acs').val('');" type="radio" name="pb_jns_acp" value="acg">Hanya Group Akun Perkiraan
                <input type="hidden" name="pb_acg_id" id="pb_acg_id" value="acc" onclick="reset_acc()">
                <input type="text" name="pb_acg" id="pb_acg" class="form-control input-sm" placeholder="Ketik minimal 2 huruf">
              </label>
            </div>
          </div>
        </div>

        <div class="panel panel-default filter filter_buku_besar filter_jurnal">
          <div class="panel-heading">
            <h3 class="panel-title">Departement</h3>
          </div>
          <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">
            <div class="radio"><label><input type="radio" name="pb_pil_dep" checked value="all">ALL</label></div>
            <div class="radio">
              <label style="width: 100%">
                <input type="radio" name="pb_pil_dep" value="dep">Hanya Departement
                <input type="hidden" name="pb_dep_id" id="pb_dep_id">
                <input type="text" name="pb_dep" id="pb_dep" class="form-control input-sm" placeholder="Ketik minimal 2 huruf">
              </label>
            </div>
          </div>
        </div>

        <div class="panel panel-default filter filter_jurnal">
          <div class="panel-heading">
            <h3 class="panel-title">Jenis Jurnal</h3>
          </div>
          <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">
            <div class="radio"><label><input type="radio" name="pb_jns_jurnal" checked value="all">ALL</label></div>
            <div class="radio"><label><input type="radio" name="pb_jns_jurnal" checked value="juman">Hanya Jurnal Manual</label></div>
            <div class="radio"><label><input type="radio" name="pb_jns_jurnal" checked value="juoto">Hanya Jurnal Otomatis</label></div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="lap_pembukuan2()" class="btn btn-primary" data-dismiss="modal">Tampilkan</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  // Filter Buku Besar
  $('#pb_acp').autocomplete({
    serviceUrl: site+'filter_laporan/cari_acp',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      if (data.id!="") {
        $('#pb_acp_id').val(data.id);
      } else {
        $('#pb_acp_id').val("");
        $('#pb_acp').val("");
      }
    }
  });

  $('#pb_acs').autocomplete({
    serviceUrl: site+'filter_laporan/cari_acs',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      if (data.id!="") {
        $('#pb_acs_id').val(data.id);
      } else {
        $('#pb_acs_id').val("");
        $('#pb_acs').val("");
      }
    }
  });

  $('#pb_acg').autocomplete({
    serviceUrl: site+'filter_laporan/cari_acg',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      if (data.id!="") {
        $('#pb_acg_id').val(data.id);
      } else {
        $('#pb_acg_id').val("");
        $('#pb_acg').val("");
      }
    }
  });

  function reset_acc(){
    $('#pb_acp_id').val("acc");
    $('#pb_acs_id').val("acc");
    $('#pb_acg_id').val("acc");
  }
</script>