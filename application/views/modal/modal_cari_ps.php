<div class="modal fade bs-example-modal-lg" id="modal_cari_ps" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Referensi PO ref SO</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="col-sm-offset-6 col-sm-6">
						<div class="form-group">
							<label class="control-label col-sm-4" id="kolom">#SO :</label>
							<div class="col-sm-8">
								<div class="input-group" >
									<input onKeydown="Javascript: if (event.keyCode==13) getData_ps(0);" type="text" placeholder="Search" class="form-control input-sm" name="q" id="keyword_ps"> 
									<input value="a.SOANo" type="hidden" class="form-control" name="row" id="row">
									<div class="input-group-btn">
										<button class="btn btn-danger btn-sm" type="button" onclick="getData_ps(0)"><i class="fa fa-refresh"></i></button>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-4 ">Status BL:</label>
							<div class="col-sm-8">
								<select class="form-control input-sm" name="bl" id="bl" onchange="getData_ps(0)">
									<option value=""></option>
									<option value="SUDAH BL" <?php echo isset($bl)?($bl=="Y"?"selected":""):""; ?>>Sudah BL</option>
									<option value="BELUM BL" <?php echo isset($bl)?($bl=="N"?"selected":""):""; ?>>Belum BL</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-4 ">Kode Produk :</label>
							<div class="col-sm-8">
								<input onKeydown="Javascript: if (event.keyCode==13) getData_ps(0);" type="text" placeholder="ketik ..." class="form-control input-sm" name="kode" id="kode"> 
							</div>
						</div>
					</div>

					<?php echo $script ?>

					<div class="box-body" id="tbl_data_ps">

					</div>

					<script type="text/javascript">
						$(".table thead th").click(function() {
							$('#row').val($(this).attr('data'));
							$('#kolom').text($(this).text());
							getData_ps(0);
						});

						$('#detail #modal_cari_ps').on('show.bs.modal', function () {
							getData_ps(0);
						});
					</script>
				</div>
			</div>
		</div>
	</div>
</div>