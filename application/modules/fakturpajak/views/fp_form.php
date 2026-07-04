<br /><div class="nav-tabs-custom" id="po_tab">
  <ul class="nav nav-tabs">
    <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Dokumen Transaksi</a></li>
    <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Lawan Transaksi</a></li>
    <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Detail Transaksi</a></li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane row active" style="margin: 0" id="tab1">
      <div class="box-header form-horizontal">
        <div class="col-sm-6">
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Detail Transaksi</label>
            <div class="col-sm-9">
                <select name="detTransaksi" class="form-control input-sm" id="detTransaksi">
                  <option value="01">01 - Kepada Pihak yang Bukan Pemungut PPN</option>
                  <option value="02">02 - Kepada Pemungut Bendaharawan</option>
                  <option value="03">03 - Kepada Pemungut Selain Bendaharawan</option>
                  <option value="04">04 - DPP Nilai Lain</option>
                  <option value="06">06 - Penyerahan Lainnya</option>
                  <option value="07">07 - Penyerahan yang PPN-nya Tidak Dipungut</option>
                  <option value="08">08 - Penyerahan yang PPN-nya Dibebaskan</option>
                  <option value="09">09 - Penyerahan Aktiva (Pasal 16D UU PPN)</option>
                </select>
            </div>
          </div>
          
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Jenis Faktur</label>
            
            <div class="col-sm-9">
                <select name="jenFaktur" class="form-control input-sm" id="jenFaktur">
                  <option value="0">0 - Faktur Pajak</option>
                  <option value="1">1 - Faktur Pajak Pengganti</option>
                </select>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Tanggal Dokumen</label>
            <div class="col-sm-9">
              <div class="col-sm-6">
                <input type="text" class="form-control input-sm " name="tglFaktur" value="<?=date('d/m/Y') ?>" id="tglFaktur">
              </div>
              <div class="col-sm-6">
                  (dd/mm/yyyy)
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Laporan SPT</label>
            <div class="col-sm-9">
              <div class="col-sm-6">
                Masa Pajak <input type="text" class="form-control input-sm " name="masa" value="<?=date('n') ?>" id="masa">
              </div>
              <div class="col-sm-6">
                Tahun Pajak <input type="text" class="form-control input-sm " name="tahun" value="<?=date('Y') ?>" id="tahun">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-6 text-left">Masukkan Nomor Seri Faktur Pajak</label>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Nomor Seri Faktur</label>
            <div class="col-sm-2">
              <input type="text" class="form-control input-sm" name="noFaktur1" id="noFaktur1"  value="010" />
            </div>
            <div class="col-sm-2">
              <input type="text" class="form-control input-sm" name="noFaktur2" id="noFaktur2"  value="002" />
            </div>
            <div class="col-sm-2">
              <input type="text" class="form-control input-sm" name="noFaktur3" id="noFaktur3"  value="18" />
            </div>
            <div class="col-sm-3">
              <input type="text" class="form-control input-sm" name="noFaktur4" id="noFaktur4"  value="" />
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Referensi / No. SO</label>
            <div class="col-sm-9">
                <input type="text" class="form-control input-sm " name="refrensi" value="" id="refrensi">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 text-left"></label>
            <div class="col-sm-9">
              
                <button type="button" onclick="lanjutkanLawan()" class="btn btn-success btn-block btn-sm">Lanjutkan</button>
            </div>
          </div>
        </div>
      </div>
      
    </div>
    <div class="tab-pane row" style="margin: 0" id="tab2">
    <div class="box-header form-horizontal">
        <div class="col-sm-6">
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">NPWP</label>
            <div class="col-sm-9">
              <div class="input-group">
                <input type="text" class="form-control input-sm " name="npwp" value="" id="npwp">
                <input type="hidden" class="form-control input-sm " name="npwpget" value="" id="npwpget">
                <div class="input-group-btn">
                  <button type="button"  onclick="tambahLawan()"  class="btn btn-default btn-sm" title="Lawan Transaksi Baru" ><i class="fa fa-plus"></i></button>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Nama</label>
            <div class="col-sm-9">
                <input type="text" class="form-control input-sm " name="namaLawan" value="" id="namaLawan" >
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 text-left">Alamat</label>
            
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Jalan</label>
            <div class="col-sm-9">
                <input type="text" class="form-control input-sm " name="jalan" value="" id="jalan"  >
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Blok</label>
            <div class="col-sm-9">
              <div class="col-sm-3">
                <input type="text" class="form-control input-sm " name="blok" value="" id="blok" >
              </div>
              <div class="col-sm-3">
                  <label class="col-sm-6 control-label text-left">Nomor</label>
                  <div class="col-sm-6">
                      <input type="text" class="form-control input-sm " name="noRumah" value="" id="noRumah" >
                  </div>
              </div>
              <div class="col-sm-3">
                <label class="col-sm-6 control-label text-left">RT</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control input-sm " name="rt" value="" id="rt" >
                </div>
              </div>
              <div class="col-sm-3">
                <label class="col-sm-6 control-label text-left">RW</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control input-sm " name="rw" value="" id="rw" >
                </div>
              </div>
                
              
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Kelurahan</label>
            <div class="col-sm-9">
              <div class="col-sm-4"><input type="text" class="form-control input-sm " name="kelurahan" value="" id="kelurahan" ></div>
              <div class="col-sm-8">
                <div class="form-group">
                  <label class="col-sm-4 control-label text-left">Kecamatan</label>
                  <div class="col-sm-8">
                      <input type="text" class="form-control input-sm " name="kecamatan" value="" id="kecamatan" >
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Kabupaten/Kota</label>
            <div class="col-sm-9">
              <div class="col-sm-4"><input type="text" class="form-control input-sm " name="kabupaten" value="" id="kabupaten"></div>
              <div class="col-sm-8">
                <div class="form-group">
                  <label class="col-sm-4 control-label text-left">Propinsi</label>
                  <div class="col-sm-8">
                      <input type="text" class="form-control input-sm " name="propinsi" value="" id="propinsi" >
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Kode Pos</label>
            <div class="col-sm-4">
                <input type="text" class="form-control input-sm " name="kodepos" value="" id="kodepos" >
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Nomor Telepon</label>
            <div class="col-sm-4">
                <input type="text" class="form-control input-sm " name="notelp" value="" id="notelp" >
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 text-left"></label>
            <div class="col-sm-9">
              <div class="col-sm-6"><button type="button" onclick="backDokumen()" class="btn btn-warning btn-block btn-sm" name="TmbBackDokumen" id="TmbBackDokumen">Kembali</button></div>
              <div class="col-sm-6"><button type="button" onclick="lanjutkanDetail()" class="btn btn-success btn-block btn-sm" name="TmbNextDokumen" id="TmbNextDokumen">Lanjutkan</button></div>
                
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="tab-pane row" style="margin: 0" id="tab3">
      <div class="box-header form-horizontal">
        <div class="col-sm-12" id='det_transaksi'>
          
        </div>
      </div>
    </div>
  </div>
</div>



<script>

  
  
  var npwp_scaned = [];
  var site = "<?php echo site_url();?>";
  var ket="i"
  
  $('#npwp').autocomplete({
    serviceUrl: site+'fakturpajak/cari_npwp',
    minLength: 4,
    autoSelectFirst:true,

    onSelect: function (data){
			$('#npwpget').attr('readonly', true).val(data.id);
			$('#namaLawan').attr('readonly', true).val(data.nama);
			$('#jalan').attr('readonly', true).val(data.jalan);
			$('#blok').attr('readonly', true).val(data.blok);
			$('#noRumah').attr('readonly', true).val(data.noRumah);
			$('#rt').attr('readonly', true).val(data.rt);
			$('#rw').attr('readonly', true).val(data.rw);
			$('#kelurahan').attr('readonly', true).val(data.kelurahan);
			$('#kecamatan').attr('readonly', true).val(data.kecamatan);
			$('#kabupaten').attr('readonly', true).val(data.kabupaten);
			$('#propinsi').attr('readonly', true).val(data.propinsi);
			$('#kodepos').attr('readonly', true).val(data.kodepos);
			$('#notelp').attr('readonly', true).val(data.telp);
			
		}
  });

  var so_scaned = [];

  $('#refrensi').autocomplete({
    serviceUrl: site+'fakturpajak/cari_so',
    minLength: 3,
    autoSelectFirst:true,
    onSelect: function (data){
      if (!so_scaned.includes(data.id)) {
        $.ajax({
          url: site+"fakturpajak/detailtransaksi",
          type: "post",
          data: {'noSo':data.id}
        }).done(function(data) {
          $("#det_transaksi").html(data)
        }).fail(function(jqXHR, textStatus, errorThrown) {
          console.error("The following error occurred: "+textStatus, errorThrown)
          console.log(jqXHR.responseText)
        })
      }
    }
  });

  function tambahLawan() {
    
      $('#npwpget').attr('readonly', false).val("");
      $('#npwp').attr('readonly', false).val("");
      $('#namaLawan').attr('readonly', false).val("");
      $('#jalan').attr('readonly', false).val("");
			$('#blok').attr('readonly', false).val("");
			$('#noRumah').attr('readonly', false).val("");
			$('#rt').attr('readonly', false).val("");
			$('#rw').attr('readonly', false).val("");
			$('#kelurahan').attr('readonly', false).val("");
			$('#kecamatan').attr('readonly', false).val("");
			$('#kabupaten').attr('readonly', false).val("");
			$('#propinsi').attr('readonly', false).val("");
			$('#kodepos').attr('readonly', false).val("");
			$('#notelp').attr('readonly', false).val("");
			
	}

  

</script>
