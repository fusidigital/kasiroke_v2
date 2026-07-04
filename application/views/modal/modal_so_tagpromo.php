<div class="modal fade bs-example-modal-lg" id="modal_cari_tagpromo" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        	<h4 class="modal-title">Cari Tag Promo SO</h4>
		</div>
		<div class="modal-body">
			<div class="form-horizontal">
				<div class="col-sm-6 col-offset-6">
					<div class="form-group">
						<div class="col-sm-4">
		                  <select class="form-control input-sm" name="kolom_tagpromo" id="kolom_tagpromo">
		                    <option value="a.TgANo">Kode Tag</option>
		                    <option value="a.TgNm">Nama Tag Promo</option>
		                    <option value="a.TgKet">Keterangan</option>
		                  </select>
		                 </div>
						<div class="col-sm-8">
						<div class="input-group" >
							<input type="text" onKeydown="Javascript: if (event.keyCode==13) getData_tagpromo(0);" class="form-control input-sm" name="q" id="keyword_tagpromo"> 
							<div class="input-group-btn">
								<a href="#" class="btn btn-danger btn-sm" onclick="getData_tagpromo(0)"><i class="fa fa-refresh"></i></a>
							</div>
						</div>
						</div>
					</div>
				</div>

      			<?php echo $this->ajax_pagination->create_script() ?>

				<div class="box-body" id="tbl_data_tagpromo">

				</div>

				<script type="text/javascript">
				$("#tbl_data_tagpromo .table thead th").click(function() {
				  $('#kolom_tagpromo').val($(this).attr('data'));
				  getData_tagpromo(0);
				});
				
				$('#modal_cari_so').on('show.bs.modal', function () {
				  getData_tagpromo(0);
				});
				getData_tagpromo(0);

				</script>
			</div>
			</div>
		</div>
	</div>
</div>