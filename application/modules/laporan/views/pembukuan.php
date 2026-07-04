<div class="row" style="margin: 0 -5px;">
  <div class="col-sm-6">
    <button onclick="lap_pembukuan()" class="btn btn-info btn-sm btn-block"><i class="fa fa-search"></i> Tampilkan</button>
  </div>
  <div class="col-md-6">
    <button onclick="print_ipage()" class="btn btn-primary btn-sm btn-block"><i class="fa fa-print"></i> Cetak</button>
  </div>
</div>

<div class="col-md-12">
  <div class="radio lap">
    <label><input type="radio" name="pembukuan" value="LABA RUGI" checked="true"> Laba/Rugi</label><br>
    <label><input type="radio" name="pembukuan" value="NERACA"> Neraca</label><br>
  </div>
</div>
<select class="form-control input-sm" name="pb_bulan" id="pb_bulan">
  <?php 
  $bln = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
  for ($i=0; $i < count($bln); $i++) { 
    echo "<option value='".$bln[$i]."'>".$bln[$i]."</option>";
  }
  ?>
</select>
<input type="number" min="2000" max="9999" value="2024" class="form-control input-sm" name="pb_tahun" id="pb_tahun">

<script type="text/javascript">
  function lap_pembukuan() {
    tipe = $('input[name="pembukuan"]:checked').val();
    namauser = $('#namauser').val();
    bulan = $('#pb_bulan').val();
    tahun = $('#pb_tahun').val();
    
    valid = true;
    if(tipe=="LABA RUGI"){
      var uri = site+"laporan/laba_rugi";
    }else if(tipe=="NERACA"){
      var uri = site+"laporan/neraca";
    }
    var dat = {'bulan':bulan,'tahun':tahun, 'namauser':namauser, 'tipe':tipe};

    if (valid) {
      $("#loading").show();
      link = uri+"?"+jQuery.param( dat );
      $('#ipage').show();
      $('#page').hide();
      $('#ipage').attr("src",link);
      $("#filter_pen").modal('hide');
    }
  }
</script>