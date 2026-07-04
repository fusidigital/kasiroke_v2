<div class="modal fade bs-example-modal-lg" id="modal_cari_merk" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Merk</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="col-sm-offset-6 col-sm-6">
						<div class="form-group">
							<div class="col-sm-6">
								<select class="form-control input-sm" name="kolom_po" id="kolom_po">
									<option value="MrANo">Kode Merk</option>
									<option value="MrNm">Merk</option>
									<option value="MrLock">Merk Lock</option>
								</select>
							</div>
							<div class="col-sm-6">
								<div class="input-group input-group-sm">
									<input onKeydown="Javascript: if (event.keyCode==13) getData_merk(0);" type="text" placeholder="Search" class="form-control" name="q" value="" id="keyword_m"> 
									<div class="input-group-btn">
										<button class="btn btn-danger" type="button" onclick="getData_merk()"><i class="fa fa-refresh"></i></button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-offset-6">
						<div class="form-group">
							<div class="col-sm-3">
								<label class="pull-right">Lock</label>
							</div>
							<div class="col-sm-9">
								<select class="form-control input-sm" name="select1" onclick="getData_merk()">
									<option></option>
									<option value="Y">Lock</option>
									<option value="N">Tidak Lock</option>
								</select>
							</div>
						</div>
					</div>

					<?php echo $script ?>
					<div class="box-body" style="padding: 6px" id="tbl_data_merk">

					</div>
					<script type="text/javascript">
						$(".table thead th").click(function() {
							getData_merk(0);
						});

						$('#modal_cari_merk').on('show.bs.modal', function () {
							getData_merk(0);
						});
					</script>
				</div>
			</div>
		</div>
	</div>
</div>