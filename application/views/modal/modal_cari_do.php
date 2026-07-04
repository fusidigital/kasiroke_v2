<div class="modal fade bs-example-modal-lg" id="modal_cari_do" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Referensi DO</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-3 col-sm-offset-3"> 
                    <select class="form-control input-sm" name="kolom_do" id="kolom_do">
                      <option value="a.DOANo"> DO #</option>
                      <option value="a.DOTgl">Tgl DO</option>
                      <option value="c.SOTipe">Tipe SO</option>
                      <option value="b.GdKd">Gudang</option>
                      <option value="a.DOKet">Keterangan</option>
                      <option value="s.DOTglBK">Tanggal BK</option>
                      <option value="a.DONmSopir">Sopir</option>
                      <option value="IF(a.DOBookTgl='','N','Y')">Booking</option>
                      <option value="a.DOBookTgl">Tanggal Booking</option>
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
                      <input type="text" onKeydown="Javascript: if (event.keyCode==13) getData_do(0);" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword_do"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData_do(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-6 control-label">Referensi SO # :</label>
                  <div class="col-sm-6">
                    <input type="text" name="input1" class="form-control input-sm">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status BK / Barang Keluar :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="bk" id="bk" onchange="getData_do(0)">
                      <option value=""></option>
                      <option value="SUDAH BK">Sudah BK</option>
                      <option value="BELUM BK">Belum BK</option>
                    </select>
                  </div>
                </div>
              </div>

					<?php echo $script ?>

					<div class="box-body" id="tbl_data_do">

					</div>

					<script type="text/javascript">
						$('#modal_cari_do').on('show.bs.modal', function () {
							getData_do(0);
						});
					</script>

				</div>
			</div>
		</div>
	</div>
</div>