<div class="modal fade bs-example-modal-lg" id="modal_cari_produk" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Cari Produk</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="pull-left col-md-5">
						<div class="form-group">
							<label class="control-label col-sm-6 ">.</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="tipe" id="tipe" onchange="getData_produk(0)">
									<option value=""></option>
									<option value="Y">Ya</option>
									<option value="N">Tidak</option>
								</select>
							</div> 
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Jasa</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="f" id="f" onchange="getData_produk(0)">
									<option value=""></option>
									<option value="Y">Ya</option>
									<option value="N">Tidak</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-sm-6 ">Loked</label>
							<div class="col-sm-6">
								<select class="form-control input-sm" name="kirim" id="kirim" onchange="getData_produk(0)">
									<!-- <option value=""></option> -->
									<!-- <option value="Y">Ya</option> -->
									<option value="N" selected>Tidak</option>
								</select>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-6 pull-right" style="margin-right: 15px;">
							<div class="form-group">
								<div class="col-sm-6">
									<select class="form-control input-sm" name="kolom_sup" id="kolom_sup">
										<option value="p.PdANo">Kode Produk</option>
										<option value="p.PdNm">Nama Produk</option>
										<option value="s.SpNm">Supplier</option>
										<option value="j.JnsNm">Jenis</option>
										<option value="m.MrANo">Kode Merk</option>
										<option value="m.MrNm">Merk</option>
										<option value="p.PdNoAlter">Kode Alternatif</option>
										<option value="p.PdSat">Satuan</option>
										<option value="p.PdKw">KW</option>
										<option value="p.PdIsi">Isi</option>
										<option value="p.PdUkrn">Ukuran</option> 
										<option value="p.PdKonsy">.</option> 
										<option value="p.PdPajak">Pajangan</option> 
										<option value="p.PdJasa">Jasa</option>  
										<option value="p.PdLock">Lock</option> 
										<option value="p.PdFormula">Formula</option> 
									</select>
								</div>
								<?php 
								$q = "";
								if ($this->input->get('q')) {
									$q = $this->input->get('q');
								}
								?>

								<div class="input-group input-group-sm col-sm-6" >
									<input type="text" value="<?php echo $q ?>" onKeydown="Javascript: if (event.keyCode==13) getData_produk(0);" placeholder="Search" class="form-control" name="q" id="keyword_p"> 
									<div class="input-group-btn">
										<button class="btn btn-danger" type="button" onclick="getData_produk(0)">Search</button>
									</div>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-sm-6 ">Formula</label>
								<div class="col-sm-6">
									<select class="form-control input-sm" name="lunas" id="lunas" onchange="getData_produk(0)">
										<option value=""></option>
										<option value="Y">Formula</option>
										<option value="N">Produk Biasa</option>
									</select>
								</div>
							</div>
							<div class="form-group">
								<label class="control-label col-sm-6 ">Kode Supplier</label>
								<div class="col-sm-6">
									<input type="text" placeholder="" class="form-control input-sm" name="input1" id="input1" onkeyup="getData_produk(0)"> 
								</div>
							</div>
						</div>
					</div>
					<?php echo $script ?>

					<div class="box-body" style="padding: 6px" id="tbl_data_produk">

					</div>
					<script type="text/javascript">
						$(".table thead th").click(function() {
							getData_produk(0);
						});

						$('#modal_cari_produk').on('show.bs.modal', function () {
							$('#modal_cari_produk #input1').val($('#detail #id_sup').val());
							getData_produk(0);
						});
					</script>
				</div>
			</div>
		</div>
	</div>
</div>