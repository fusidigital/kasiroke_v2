<div class="modal fade bs-example-modal-lg" id="modal_cari_reftk" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Transfer Keluar</h4>
			</div>
			<div class="modal-body">
				<div class="col-sm-offset-6 col-sm-6">
					<div class="form-group">
						<div class="col-sm-3">
							<select class="form-control input-sm" name="kolom_tk" id="kolom_tk">
								<option value="g.TfANo">TfANo</option>
								<option value="g.TfRp">Nominal</option>
								<option value="g.TfUsed">Digunakan</option>
								<option value="g.TfTgl">Tgl Transaksi</option>
								<option value="g.BnANo">kode Bank</option>
								<option value="g.TfNmBank">Rekening</option>
								<option value="g.TfKet">Keterangan</option>
								<option value="g.TfLock">Lock</option>
							</select>
						</div>
						<div class="col-sm-9">
							<div class="input-group input-group-sm " >
								<input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData_tk(0);" class="form-control" name="q" id="keyword_tk"> 
								<div class="input-group-btn">
									<button class="btn btn-danger" type="button" onclick="getData_tk(0)">Search</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<?php echo $script ?>
					<div class="box-body" style="padding: 6px" id="tbl_data_tk">
					</div>

					<script type="text/javascript">
						$(".table thead th").click(function() {
							getData_tk(0);
						});
						$('#modal_cari_reftk').on('show.bs.modal', function () {
							getData_tk(0);
						});
					</script>
				</div>
			</div>
		</div>
	</div>
</div>