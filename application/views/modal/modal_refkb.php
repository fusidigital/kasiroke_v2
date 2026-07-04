<div class="modal fade bs-example-modal-lg" id="modal_cari_refkb" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Referensi Kontrabon</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="col-sm-offset-4 col-sm-8">
						<div class="form-group">
							<label class="control-label col-sm-4" id="kolom">Keyword :</label>
							<div class="col-sm-8">
								<div class="input-group" >
									<input type="text" placeholder="Search" class="form-control input-sm" name="q" id="keyword_refkb" onkeyup="getData_refkb(0)"> 
									<div class="input-group-btn">
										<button class="btn btn-danger btn-sm" type="button" onclick="getData_refkb(0)"><i class="fa fa-refresh"></i></button>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-4 ">Referensi :</label>
							<div class="col-sm-8">
								<select class="form-control input-sm" name="select1" id="select1" onchange="getData_refkb(0); $('#ref').val($(this).val());">
									<option value="B"> BL ref. BM</option>
									<option value="P"> BL ref. PO</option>
									<option value="K"> BL .</option>
									<option value="R"> RB/Retur Beli</option>
								</select>
							</div> 
						</div>
						<div class="form-group">
							<label class="control-label col-sm-4 ">Status KB / Kontra Bon:</label>
							<div class="col-sm-8">
								<input type="text" class="form-control input-sm" value="Belum KB" readonly>
							</div> 
						</div>
						<div class="form-group">
							<label class="control-label col-sm-4 ">Supplier :</label>
							<div class="col-sm-8">
								<div class="input-group">
									<div class="input-group-btn">
										<input type="text" class="form-control input-sm" id="ref_spano" value="" style="min-width:80px; width: 30%" readonly>
									</div>
									<input type="text" class="form-control input-sm" id="ref_spnm" value="" readonly>
								</div>
								<input type="hidden" name="input1" id="input1" value="">
							</div> 
						</div>
					</div>

					<?php echo $script ?>

					<div class="box-body" style="padding: 6px" id="tbl_data_refkb">

					</div>

					<script type="text/javascript">
						$('#modal_cari_refkb').on('show.bs.modal', function () {
							getData_refkb(0);
						});
					</script>
				</div>
			</div>
		</div>
	</div>
</div>