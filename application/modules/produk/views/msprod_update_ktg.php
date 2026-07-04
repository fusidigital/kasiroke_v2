<form>
<div class="box box-danger">
  <div class="box-header">
    <div class="form-horizontal">
      <input type="hidden" name="action" id="action" value="<?= $action ?>">
      <div class="form-group bg-success" style="padding: 10px 15px; margin: -10px">
        <p>Ubah semua produk yang dicentang di bawah ini menjadi <strong>New Post</strong> : </p>
                <label class="control-label col-sm-2 text-left">New Post</label>
                <div class="col-sm-10">
                  <div class="input-group">
                    <input required readonly type="text" class="form-control input-sm" name="sktgid" id="sktgid" style="width: 100px" value="" />
                    <div class="input-group-btn" style="width: 100%">
                      <input required type="text" autocomplete="off" class="form-control input-sm" name="sktgnm" id="sktgnm" value="" />
                    </div>
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("kategori_baru/level/3") ?>?q='+$('#sktgid').val(),'_blank');" class="btn btn-default btn-sm" title="Link <?= getconfig('kl3') ?>"><i class="fa fa-link"></i></button>
                    </div>
                  </div> 
                  <p class="help-block"><?= getconfig('kl0'); ?> &gt; <?= getconfig('kl1'); ?> &gt; <?= getconfig('kl2'); ?> &gt; <?= getconfig('kl3'); ?></p>
                </div>
              </div>
    <hr>

      <div class="col-sm-4" style="margin-top: 126px;padding-left: 6px;">
        <div class="form-group">
          <label class="checkbox-inline"><input type="checkbox" checked name="ckdesc"> Descending</label>
          <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 40 Data</label>
        </div>
      </div>

  <?php echo $this->ajax_pagination->create_script() ?>
      <div class="col-sm-4">
        <div class="form-group">
          <label class="control-label col-sm-6 ">. :</label>
          <div class="col-sm-6">
            <select class="form-control input-sm" name="kolom_sup" id="kolom_sup" onchange="getData_ktg(0)">
              <option value=""></option>
              <option value="Y">Ya</option>
              <option value="N">Tidak</option>
            </select>
          </div> 
        </div>
        <div class="form-group">
          <label class="control-label col-sm-6 ">Jasa :</label>
          <div class="col-sm-6">
            <select class="form-control input-sm" name="pos" id="f_ktg" onchange="getData_ktg(0)">
              <option value=""></option>
              <option value="Y">Ya</option>
              <option value="N">Tidak</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-6 ">Loked :</label>
          <div class="col-sm-6">
            <select class="form-control input-sm" name="kolom_so" id="kolom_so" onchange="getData_ktg(0)">
              <option value=""></option>
              <option value="Y">Ya</option>
              <option value="N">Tidak</option>
            </select>
          </div>
        </div>

                  <div class="form-group">
                    <label class="control-label col-sm-6 ">New Post :</label>
                    <div class="col-sm-6">
                      <select class="form-control input-sm" name="kolom_tk" id="kolom_tk" onchange="getData_ktg(0)">
                        <option value=""></option>
                        <option value="Y">Sudah</option>
                        <option value="N">Belum</option>
                      </select>
                    </div>
                  </div>
      </div>

      <div class="col-sm-4">
        <div class="form-group">
          <div class="col-sm-5">
            <select class="form-control input-sm" name="kolom1" id="kolom1">
              <option value="p.PdANo">Kode Produk</option>
              <option value="p.PdNm">Nama Produk</option>
              <option value="p.MrANo">Kode Merk</option>
              <option value="m.MrNm">Merk</option>
              <option value="j.JnsNm">Jenis</option>
              <option value="k.KtgNm">Kategori</option>
              <option value="s.SpNm">Supplier</option>
            </select>
          </div>
          <?php 
          $q = "";
          if ($this->input->get('q')) {
            $q = $this->input->get('q');
          }
          ?>

          <div class="input-group input-group-sm col-sm-7" >
            <input type="text" value="<?php echo $q ?>" onKeydown="Javascript: if (event.keyCode==13) getData_ktg(0);" placeholder="Search" class="form-control" name="q" id="keyword_ktg"> 
            <div class="input-group-btn">
              <button class="btn btn-danger" type="button" onclick="getData_ktg(0)"><i class="fa fa-refresh"></i></button>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-5 ">Formula :</label>
          <div class="col-sm-7">
            <select class="form-control input-sm" name="status" id="status" onchange="getData_ktg(0)">
              <option value=""></option>
              <option value="Y">Formula</option>
              <option value="N">Produk Biasa</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-5 ">Supplier :</label>
          <div class="col-sm-7">
            <input onKeydown="Javascript: if (event.keyCode==13) getData_ktg(0);" type="text" placeholder="kode/nama" class="form-control input-sm" name="input1" id="input1"> 
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="box-body" id="tbl_data_ktg" style="padding-top: 0; margin-bottom: 0" >
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th class="text-center">No</th>
            <th class="text-center">Foto</th>
            <th class="text-center">Fml</th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Merk</th>
            <th>Supplier</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Kategori Baru</th>
          </tr>
        </thead>
        <tbody>

        </tbody>
      </table>
    </div>
  </div>
</div>  
</form>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type="text/javascript">
   $('#sktgnm').autocomplete({
      serviceUrl: site+'autocomplete/cari_kategori_baru',
      autoSelectFirst:true,
      onSelect: function (data){
        $('#sktgid').val(data.id);
        $('#sktgnm').val(data.value);
      }
    });
</script>