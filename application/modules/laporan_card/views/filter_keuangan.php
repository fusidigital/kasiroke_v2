<!-- FILTER BUKU BESAR -->
<div class="modal fade" id="modal_filter_keuangan" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Filter Laporan Keuangan</h4>
      </div>
      <div class="modal-body">
        <div class="nav-tabs-custom col-md-12">
          <ul class="nav nav-tabs">
            <li class="active"><a href="#keutab1" data-toggle="tab" aria-expanded="false"> Bank</a></li>
            <li><a href="#keutab2" data-toggle="tab" aria-expanded="false"> Giro</a></li>
            <li><a href="#keutab3" data-toggle="tab" aria-expanded="false"> Transfer</a></li>
            <li><a href="#keutab4" data-toggle="tab" aria-expanded="false"> Tanggal</a></li>
            <li><a href="#keutab5" data-toggle="tab" aria-expanded="false"> Customer</a></li>
            <li><a href="#keutab6" data-toggle="tab" aria-expanded="false"> Status Bayar SO</a></li>
            <li><a href="#keutab7" data-toggle="tab" aria-expanded="false"> Jenis SO</a></li>
            <li><a href="#keutab9" data-toggle="tab" aria-expanded="false"> Tanggal </a></li>
            <li><a href="#keutab8" data-toggle="tab" aria-expanded="false"> Vendor </a></li>
          </ul>
          <div class="tab-content bg">
            <div class="tab-pane active" id="keutab1">
              <div class="panel panel-default filter" style="margin-bottom: 10px;">
                <div class="panel-heading">
                  <h3 class="panel-title">Rekening Bank</h3>
                </div>
                <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">
                  <div class="radio"><label><input type="radio" name="keu_rekbank" id="keu_rekbank_all" checked value="ALL">ALL</label></div>
                  <div class="radio">
                    <label style="width: 100%">
                      <input type="radio" name="keu_rekbank" id="keu_rekbank_hanya" value="">Rek. Bank
                      <input type="hidden" name="keu_rekbank_id" id="keu_rekbank_id">
                      <input type="text" name="keu_rekbank" id="keu_rekbank" class="form-control input-sm" placeholder="Ketik minimal 2 huruf">
                    </label>
                  </div>
                </div>
              </div>
              <!-- panel -->
            </div>
            <div class="tab-pane" id="keutab2">
              <div class="panel panel-default filter" style="margin-bottom: 10px;">
                <div class="panel-heading">
                  <h3 class="panel-title">Giro</h3>
                </div>
                <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">
                  <div class="form-group">
                    <label>Status Cair Giro</label>
                    <select class="form-control input-sm" id="keu_gircair">
                      <option value=""> SEMUA</option>
                      <option value="Y"> YA</option>
                      <option value="N"> TIDAK</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label><input type="checkbox" name="keu_tglcair_cek" id="keu_tglcair_cek"> Tanggal Cair</label>
                    <div class="input-group">
                      <input type="text" name="keu_tgl_cair1" id="keu_tgl_cair1" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                      <div class="input-group-addon"> s.d. </div>
                      <input type="text" name="keu_tgl_cair2" id="keu_tgl_cair2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label><input checked type="checkbox" name="keu_tgltr_cek" id="keu_tgltr_cek"> Tanggal Transaksi</label>
                    <div class="input-group">
                      <input type="text" name="keu_tgltr1" id="keu_tgltr1" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                      <div class="input-group-addon"> s.d. </div>
                      <input type="text" name="keu_tgltr2" id="keu_tgltr2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label><input type="checkbox" name="keu_tgltmp_cek" id="keu_tgltmp_cek"> Tanggal Jatuh Tempo</label>
                    <div class="input-group">
                      <input type="text" name="keu_tgltmp1" id="keu_tgltmp1" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                      <div class="input-group-addon"> s.d. </div>
                      <input type="text" name="keu_tgltmp2" id="keu_tgltmp2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Sisa Value</label>
                    <select class="form-control input-sm" id="keu_sisa">
                      <option value=">=0"> >=0</option>
                      <option value=">0"> >0</option>
                      <option value="=0"> =0</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Digunakan</label>
                    <select class="form-control input-sm" id="keu_used">
                      <option value=">=0"> >= 0</option>
                      <option value=">0"> >0</option>
                      <option value="=0"> =0</option>
                    </select>
                  </div>

                </div>
              </div>
            </div>
            <div class="tab-pane" id="keutab3">
              <div class="panel panel-default filter" style="margin-bottom: 10px;">
                <div class="panel-heading">
                  <h3 class="panel-title">Transfer</h3>
                </div>
                <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">
                  <div class="form-group">
                    <label><input type="checkbox" name="keu_tgltf_cek" id="keu_tgltf_cek"> Tanggal Transfer</label>
                    <div class="input-group">
                      <input type="text" name="keu_tgltf1" id="keu_tgltf1" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                      <div class="input-group-addon"> s.d. </div>
                      <input type="text" name="keu_tgltf2" id="keu_tgltf2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                      <div class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Sisa Value</label>
                    <select class="form-control input-sm" id="keu_sisa_tf">
                      <option value=">=0"> >=0</option>
                      <option value=">0"> >0</option>
                      <option value="=0"> =0</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Digunakan</label>
                    <select class="form-control input-sm" id="keu_used_tf">
                      <option value=">=0"> >= 0</option>
                      <option value=">0"> >0</option>
                      <option value="=0"> =0</option>
                    </select>
                  </div>

                </div>
              </div>
            </div>
            <div class="tab-pane" id="keutab4">
              <div class="form-group">
                <label>Tanggal :</label>
                <div class="input-group">
                  <input type="text" name="keu_tgl1" id="keu_tgl1" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                  <div class="input-group-btn">
                    <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                  </div>
                  <div class="input-group-addon"> s.d. </div>
                  <input type="text" name="keu_tgl2" id="keu_tgl2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                  <div class="input-group-btn">
                    <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label> Tanggal Jatuh Tempo</label>
                <input type="text" name="keu_tgl_tempo" id="keu_tgl_tempo" class="form-control date" value="<?php echo date('d/m/Y') ?>">
              </div>
            </div>
            <div class="tab-pane" id="keutab5">
              <div class="panel panel-default">
                <div class="panel-heading">
                  <h3 class="panel-title">Customer</h3>
                </div>
                <div class="panel-body" style="padding-top: 0; padding-bottom: 0;">
                  <div class="radio"><label><input type="radio" name="keu_cus" id="keu_cus" checked value="all">ALL</label></div>
                  <div class="radio">
                    <label style="width: 100%">
                      <input type="radio" name="keu_cus" value="ok">Hanya Customer
                      <input type="hidden" name="keu_cus_id" id="keu_cus_id">
                      <input type="text" name="keu_cusnm" id="keu_cusnm" class="form-control input-sm" placeholder="Ketik minimal 2 huruf">
                    </label>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="keutab6">
              <h3 class="panel-title">Status Pembayaran SO</h3>
              <div><label><input type="radio" name="keu_byr_so" checked value="all"> All</label></div>
              <div><label><input type="radio" name="keu_byr_so" value="Y"> Lunas</label></div>
              <div><label><input type="radio" name="keu_byr_so" value="N"> Belum Lunas</label></div>
            </div>
            <div class="tab-pane" id="keutab7">
              <h3 class="panel-title">Jenis SO</h3>
              <div><label><input type="checkbox" name="keu_jns_so" checked value="K"> Konsumen</label></div>
              <div><label><input type="checkbox" name="keu_jns_so" checked value="C"> Toko</label></div>
              <div><label><input type="checkbox" name="keu_jns_so" checked value="D"> Distribusi</label></div>
            </div>
            <div class="tab-pane" id="keutab8">
              <h3 class="panel-title">Vendor</h3>
              <div class="radio"><label><input type="radio" name="keu_sup" id="keu_sup" checked value="all">ALL</label></div>
                <div class="radio">
                  <label style="width: 100%">
                    <input type="radio" name="keu_sup" value="ok">Pilih Vendor
                    <input type="text" name="keu_vendor" id="keu_vendor" class="form-control input-sm" placeholder="Ketik kode vendor..">
                    <input type="text" name="keu_supnm" id="keu_supnm" class="form-control input-sm" style="margin-top:3px;" placeholder="Vendor" readonly>
                  </label>
                </div>
                <div class="radio">
                  <label style="width: 100%">
                    <input type="radio" name="keu_sup" id="keu_sup" value="noju">No Jurnal
                    <input type="text" name="keu_nojurnal" id="keu_nojurnal" class="form-control input-sm" placeholder="Masukan No Jurnal..">
                  </label>
                </div>
            </div>

            <div class="tab-pane" id="keutab9">
              <div class="form-group">

                <div class="input-group">
                  <input type="text" name="keu_tgls1" id="keu_tgls1" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                  <div class="input-group-btn">
                    <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                  </div>
                  <div class="input-group-addon"> s.d. </div>
                  <input type="text" name="keu_tgls2" id="keu_tgls2" class="form-control date" value="<?php echo date('d/m/Y') ?>">
                  <div class="input-group-btn">
                    <button class="btn btn-default"><i class="fa fa-calendar"></i></button>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" onclick="keuangan()" class="btn btn-danger" data-dismiss="modal"> Tampilkan</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  // Filter Buku Besar
  $('#keu_cusnm').autocomplete({
    serviceUrl: site+'autocomplete/cari_customer',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#keu_cus_id').val(''+data.id);
      $('#keu_cusnm').val(''+data.nama);
    }
  });

  $('#keu_rekbank').autocomplete({
    serviceUrl: site+'autocomplete/cari_bank',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#keu_rekbank_id').val(''+data.id);
      $('#keu_rekbank').val(''+data.nama);
      $('#keu_rekbank_hanya').val(''+data.nama);
    }
  });

  $('#keu_vendor').autocomplete({
    serviceUrl : site+'autocomplete/cari_supp_api',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#keu_vendor').val(''+data.SpANo);
      $('#keu_supnm').val(''+data.SpNm);
    }
  });

  $('#keu_nojurnal').autocomplete({
    serviceUrl : site+'autocomplete/cari_nojurnal',
    autoSelectFirst:true,
    onSelect : function(data){
      $('#keu_nojurnal').val('' +data.JmANo);
    }
  });



</script>
