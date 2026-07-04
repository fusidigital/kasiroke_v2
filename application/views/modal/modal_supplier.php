<div class="modal fade bs-example-modal-lg" id="modal_cari_supp" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Supplier</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="col-sm-6">
						<div class="form-group">
							<div class="col-sm-10">
								<label class="checkbox-inline"><input type="checkbox" name="ckdesc" checked> Descending</label>
								<label class="checkbox-inline"><input type="checkbox" name="cklimit" checked> Maks. 20 data</label>
							</div>
						</div>
					</div>
					<div class="col-sm-6 pull-right">
						<div class="form-group">
							<div class="col-sm-6"> 
								<select class="form-control input-sm" name="kolom_sup" id="kolom_sup">
									<option value=spano>Kode Suppplier</option>
									<option value=spnm>Nama</option>
									<option value=spalmt>Alamat</option>
									<option value=spkota>Kota</option>
									<option value=sptelp>Telpon</option>
									<option value=spfax>Fax</option>
									<option value=spcp>CP</option>
									<option value=spemail>Email</option>
									<option value=spbank>Bank</option>
									<option value=spket>Ket</option>
									<option value=spnpwp>Npwp</option>
									<option value=splock>Lock</option>
									<option value=spkonsy>.</option>
									<option value=sppkp>PKP</option>
									<option value=sptop>TOP</option>
									<option value=splimitpobulanan>Limit</option></select>
								</div>
								<div class="col-sm-6">
									<div class="input-group input-group-sm">
										<input type="text" onKeydown="Javascript: if (event.keyCode==13) getData_sup(0);" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword_sup"> 
										<div class="input-group-btn">
											<button class="btn btn-danger" type="button" onclick="getData_sup(0)"><i class="fa fa-refresh"></i></button>
										</div>
									</div>
								</div>
							</div>
							<div class="form-group">
							</div>
						</div>

						<?php echo $script_sup ?>

						<div class="box-body" style="padding: 6px" id="tbl_data_sup">

						</div>

						<script type="text/javascript">
							$(".table thead th").click(function() {
								getData_sup(0);
							});

							$('#modal_cari_supp').on('show.bs.modal', function () {
								getData_sup(0);
							});
						</script>
					</div>
				</div>
			</div>
		</div>
	</div>