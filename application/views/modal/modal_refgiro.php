<div class="modal fade bs-example-modal-lg" id="modal_cari_refgiro" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Giro Keluar</h4>
			</div>
			<div class="modal-body">
				<div class="col-sm-offset-6 col-sm-6">
					<div class="form-group">
						<div class="col-sm-3">
							<select class="form-control input-sm" name="kolom_giro" id="kolom_giro">
								<option value="g.GiNo">GiNo</option>
								<option value="g.GiRp">Nominal</option>
								<option value="g.GiUsed">Digunakan</option>
								<option value="g.GiTglTrans">Tgl Transaksi</option>
								<option value="g.GiTglTmpo">Tgl Jatuh Tempo</option>
								<option value="g.GiTglCair">Tgl Cair</option>
								<option value="g.BnANo">kode Bank</option>
								<option value="g.GiNmBank">Rekening</option>
								<option value="g.GiKet">Keterangan</option>
								<option value="g.GiLock">Lock</option>
							</select>
						</div>
						<div class="col-sm-9">
							<div class="input-group input-group-sm " >
								<input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData_giro(0);" class="form-control" name="q" id="keyword_giro"> 
								<div class="input-group-btn">
									<button class="btn btn-danger" type="button" onclick="getData_giro(0)">Search</button>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-sm-3">Status Cair</label>
						<div class="col-sm-9">
							<select class="form-control input-sm" name="status" id="status" onchange="getData_giro(0)">
								<option value="0">Belum Cair</option>
							</select>
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<?php echo $script ?>
					<div class="box-body" style="padding: 6px" id="tbl_data_giro">
					</div>

					<script type="text/javascript">
						$(".table thead th").click(function() {
							getData_giro(0);
						});
						$('#modal_cari_refgiro').on('show.bs.modal', function () {
							getData_giro(0);
						});
					</script>
				</div>
			</div>
		</div>
	</div>
</div>