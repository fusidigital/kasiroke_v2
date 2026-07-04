<div class="modal fade bs-example-modal-lg" id="modal_cari_po" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Referensi PO</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="col-md-6">
            <div class="form-group">
              <div class="col-sm-6"> 
                <select class="form-control input-sm text-right" name="kolom_po" id="kolom_po">
                  <option value="a.POANo"> nomor pembelian</option>
                  <option value="a.POTgl">Tgl</option>
                  <option value="b.SPANo">Kode Supplier</option>
                  <option value="b.SPNm">Nama Supplier</option>
                  <option value="c.GdNm">Gudang</option>
                  <option value="a.POAlmt">Alamat</option>
                  <option value="a.POKet">Keterangan</option>
                </select>
              </div>
              <div class="col-sm-6">
                <div class="input-group input-group-sm">
                  <?php 
                  $q = "";
                  if ($this->input->get('q')) {
                    $q = $this->input->get('q');
                    $q = str_replace_first("_","/",$q);
                  }
                  ?>
                  <input type="text" onKeydown="Javascript: if (event.keyCode==13) getData_po(0);" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword_po"> 
                  <div class="input-group-btn">
                    <button class="btn btn-primary" type="button" onclick="getData_po(0)"> Proses</button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="col-sm-6">
               <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                <option value="d.PdANo">Kode Produk</option>
                <option value="e.PdNm">Nama Produk</option>
                <option value="e.MrANo">Kode Merk</option>
                <option value="f.MrNm">Nama Merk</option>
              </select>
            </div>
            <div class="col-sm-6">
              <input type="text" class="form-control input-sm" name="input2" id="input2" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData_po(0);"> 
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label col-sm-6 ">Locked :</label>
            <div class="col-sm-6">
              <select  class="form-control input-sm" name="locked" id="locked" onchange="getData_po(0)">
                <option value=""></option>
                <option value="Y">Ya</option>
                <option value="N" selected>Tidak</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-6 ">Status :</label>
            <div class="col-sm-6">
              <select class="form-control input-sm" name="bm" id="bm" onchange="getData_po(0)">
                <option value=""></option>
                <option value="BELUM BM">Belum Kirim</option>
                <option value="SUDAH BM">Sudah Kirim</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-6 ">Konsy :</label>
            <div class="col-sm-6">
              <select class="form-control input-sm" name="select1" id="select1" onchange="getData_po(0)">
                <option value="N" selected>Tidak</option>
                <option value="Y">Ya</option>
              </select>
            </div>
          </div>
        </div>

        <div class="col-sm-12" style="padding: 15px; padding-bottom: 10px;">
          <label class="checkbox-inline"><input type="checkbox" checked="true" name="mdl_ckdesc"> Descending</label>
        </div>

        <?php echo $script ?>

        <div class="box-body" id="tbl_data_po">

        </div>

        <script type="text/javascript">
          $('#modal_cari_po').on('show.bs.modal', function () {
           getData_po(0);
         });
       </script>

     </div>
   </div>
 </div>
</div>
</div>