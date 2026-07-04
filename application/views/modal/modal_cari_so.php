<div class="modal fade bs-example-modal-lg" id="modal_cari_so" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Referensi SO</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="col-sm-6">
						<div class="form-group">
							<div class="col-sm-4">
								<select class="form-control input-sm" name="kolom" id="kolom">
									<option value="a.SOANo"> No. SO</option>
									<option value="a.SOTglFnlz">Tgl Final</option>
									<option value="a.SOPOS">POS</option>
									<option value="a.SOTipe">Tipe</option>
									<option value="a.SOTgl">Tanggal</option>
									<option value="s.SaNm">Sales</option>
									<option value="a.SOUsr">Kasir</option>
									<option value="a.SOValue">Total</option>
									<option value="(a.SOValue-a.SOTotByr)">Sisa Bayar</option>
									<option value="a.SOCsNm">Customer</option>
									<option value="a.SOAlmt">Alamat</option>
									<option value="a.SOKet">Keterangan</option>
									<option value="a.SOHK">HK</option>
								</select>
							</div>
							<div class="col-sm-8">
								<div class="input-group" >
									<input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getData_so(0);" class="form-control input-sm" name="q" id="keyword_so"> 
									<div class="input-group-btn">
										<button class="btn btn-danger btn-sm" type="button" onclick="getData_so(0)"><i class="fa fa-refresh"></i></button>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-4 ">Tipe SO :</label>
							<div class="col-sm-8">
								<select class="form-control input-sm" name="tipe" id="tipe" onchange="getData_so(0)">
									<option value=""></option>
									<option value="K">Konsumen</option>
									<option value="D">Distributor</option>
									<option value="C">Toko</option>
								</select>
							</div> 
						</div>
						<div class="form-group">
							<label class="control-label col-sm-4 ">POS :</label>
							<div class="col-sm-8">
								<select class="form-control input-sm" name="pos" id="pos" onchange="getData_so(0)" disabled>
									<option value=""></option>
									<option value="Y">Ya</option>
									<option value="N" selected>Bukan</option>
								</select>
							</div>
						</div>
					</div>

					<div class="col-sm-6">
						<div class="form-group">
							<label class="control-label col-sm-6 ">Status Finalize :</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="f" id="f" onchange="getData_so(0)" disabled>
									<option value=""></option>
									<option value="1">Sudah Finalize</option>
									<option value="0" selected>Belum Finalize</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Status Kirim :</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="kirim" id="kirim" onchange="getData_so(0)" disabled>
									<option value=""></option>
									<option value="1">Sudah Lengkap</option>
									<option value="0" selected>Belum Lengkap</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Status Lunas :</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="lunas" id="lunas" onchange="getData_so(0)">
									<option value=""></option>
									<option value="L">Sudah Lunas</option>
									<option value="B">Belum Lunas</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Kode Produk :</label>
							<div class="col-sm-6">
								<input type="text" placeholder="ketik ..." class="form-control input-sm" name="kode" id="kode"> 
							</div>
						</div>
					</div>
					<?php echo $this->ajax_pagination->create_script() ?>
					<div class="box-body" id="tbl_data_so">

					</div>

					<script type="text/javascript">
						$(".table thead th").click(function() {
							$('#row').val($(this).attr('data'));
							$('#kolom').text($(this).text());
							getData_so(0);
						});

						$('#tdetail #modal_cari_so').on('show.bs.modal', function () {
							getData_so(0);
						});
					</script>
				</div>
			</div>
		</div>
	</div>
</div>