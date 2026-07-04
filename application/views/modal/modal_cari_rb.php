<div class="modal fade bs-example-modal-lg" id="modal_cari_rb" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Referensi Retur Beli</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="col-sm-offset-6 col-sm-6">
						<div class="form-group">
							<div class="col-sm-offset-3 col-sm-3">
								<select class="form-control input-sm" name="kolom_rb" id="kolom_rb">
									<option value="a.RBANo" class="text-center">@RB</option>
									<option value="a.RBTgl" class="text-center">Tanggal</option>
									<option value="a.SpANo" class="text-center">Kode Supplier</option>
									<option value="b.SpNm" class="text-center">Nama Supplier</option>
									<option value="a.RBTag" class="text-center">Tag</option>
									<option value="a.RBUsr" class="text-center">Kode Sales</option>
									<option value="c.SaNm" class="text-center">Nama Sales</option>
									<option value="a.RBKet" class="text-center">Keterangan</option>
									<option value="a.RBKonsy" class="text-center">.</option>
								</select>
							</div>
							<div class="col-sm-6">
								<div class="input-group input-group-sm " >
									<input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData_rb(0);" class="form-control" name="q" id="keyword_rb" value=""> 
									<div class="input-group-btn">
										<button class="btn btn-danger" type="button" onclick="getData_rb(0)">Search</button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-offset-6 col-sm-6">
						<div class="form-group">
							<label class="control-label col-sm-6 ">.</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="select1" id="select1" onchange="getData_rb(0)">
									<option></option>
									<option value="Y">Ya</option>
									<option value="N">Tidak</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Status BK</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="status" id="status" onchange="getData_rb(0)">
									<option value="0">Belum Lengkap</option>
								</select>
							</div> 
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">kode Supplier</label>
							<div class="col-sm-6">
								<input class="form-control input-sm" placeholder="ketik nama/kode..." name="input1" id="input1" onchange="getData_rb(0)" onkeyup="getData_rb(0)"/>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Kode Produk</label>
							<div class="col-sm-6">
								<input type="text" placeholder="ketik ..." class="form-control input-sm" name="input2" id="input2" onchange="getData_rb(0)" onkeyup="getData_rb(0)"> 
							</div>
						</div>
					</div>
				</div>
				<?php echo $script ?>

				<div class="box-body" id="tbl_data_rb">

				</div>

				<script type="text/javascript">
					$(".table thead th").click(function() {
						$('#row').val($(this).attr('data'));
						$('#kolom_rb').text($(this).text());
						getData_rb(0);
					});

					$('#detail #modal_cari_rb').on('show.bs.modal', function () {
						getData_rb(0);
					});
				</script>
			</div>
		</div>
	</div>
</div>
</div>