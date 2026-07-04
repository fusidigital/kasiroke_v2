<div class="modal fade bs-example-modal-lg" id="modal_cari_bm" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Referensi BM</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="col-sm-offset-6 col-sm-6">
						<div class="form-group">
							<div class="col-sm-3 col-sm-offset-3"> 
								<select class="form-control input-sm" name="kolom" id="kolom">
									<option value="a.BMANo"> BM #</option>
									<option value="a.BMTgl">Tgl BM</option>
									<option value="b.GdKd">Gudang</option>
									<option value="a.BMKet">Keterangan</option>
									<option value="d.SpANo">Kode Supplier</option>
									<option value="d.SpNm">Supplier</option>
									<option value="a.BMSJSupp">Suraj jln suplier</option>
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
									<input type="text" placeholder="Tekan Enter" class="form-control" name="q" value="<?php echo $q ?>" id="keyword_bm" onKeydown="Javascript: if (event.keyCode==13) getData_bm(0);"> 
									<div class="input-group-btn">
										<button class="btn btn-danger" type="button" onclick="getData_bm(0)"><i class="fa fa-refresh"></i></button>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Ref PO</label>
							<div class="col-sm-6">
								<input onKeydown="Javascript: if (event.keyCode==13) getData_bm(0);" class="form-control input-sm" name="input2" id="input2">
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">. :</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="konsy" id="konsy" onchange="getData_bm(0)">
									<option value="N">Tidak</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Status BL :</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="bl" id="bl" onchange="getData_bm(0)">
									<option value=""></option>
									<option value="SUDAH BL">Sudah BL</option>
									<option value="BELUM BL">Belum BL</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Kode/Nama Supplier :</label>
							<div class="col-sm-6">
								<input onKeydown="Javascript: if (event.keyCode==13) getData_bm(0);" class="form-control input-sm" name="input1" id="input1">
							</div>
						</div>
					</div>

					<?php echo $script ?>

					<div class="box-body" id="tbl_data_bm">

					</div>

					<script type="text/javascript">
						$(".table thead th").click(function() {
							$('#row').val($(this).attr('data'));
							$('#kolom').text($(this).text());
							getData_bm(0);
						});

						$('#detail #modal_cari_bm').on('show.bs.modal', function () {
							getData_bm(0);
						});
					</script>
				</div>
			</div>
		</div>
	</div>
</div>