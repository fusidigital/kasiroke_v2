<div class="content-wrapper" style="background: #dde2e2;">
	<section class="content-header" style="padding-top: 10px;
    padding-bottom: 10px;">
		<h1>
			Chart Penjualan (Include) per Merk
		</h1>
	</section>
	<section class="content" style="min-height: 100vh; margin-top: 0px;">
		<div class="">
			<div class="col-sm-2" style="margin-top: -38px;">
				<button class="btn btn-danger btn-sm" style="margin-bottom: 7px"><i class="fa fa-arrow-left"></i> Kembali</button>
				<select class="form-control" name="year">
					<?php for ($i=date('Y'); $i > 2009; $i--): ?>
						<option value="<?php echo $i ?>">Tahun <?php echo $i ?></option>
					<?php endfor ?>
				</select>
				<div class="input-group">
					<input type="text" name="cari_merk" id="merk" class="form-control" placeholder="Cari Merk" onkeyup="cari()">
					<div class="input-group-btn">
						<button class="btn btn-default" type="button"><i class="fa fa-search"></i></button>
					</div>
				</div>
				<div class="well well-sm" style="height: 400px;overflow-y: scroll; margin-bottom: 5px; background: #fff;">
					<?php foreach ($merk as $row): ?>
						<div class="checkbox">
							<label>
								<input type="checkbox" name="merk[]" value="<?php echo $row->MrANo ?>"><?php echo $row->MrNm ?>
							</label>
						</div>
					<?php endforeach ?>
				</div>
				<button type="button" class="btn btn-success btn-block" onclick="drawCurveTypes()"><i class="fa fa-line-chart fa-fw"></i> Tampilkan Chart</button>
			</div>
			<div class="col-sm-10">
				<div id="linechart" class=".img-responsive" style="padding: 10px; padding-top: 30px; background: #fff; min-height: 550px; box-shadow: 0px 0px 10px -1px #000"></div>
			</div>
		</div>
	</section>
</div>
<script src="<?php echo site_url("assets/dist/js") ?>/loader.js"></script>
<script src="<?php echo site_url("assets") ?>/plugins/flot/jquery.flot.min.js"></script>
<script src="<?php echo site_url("assets") ?>/plugins/flot/jquery.flot.resize.min.js"></script>
<script src="<?php echo site_url("assets") ?>/plugins/flot/jquery.flot.pie.min.js"></script>
<script src="<?php echo site_url("assets") ?>/plugins/flot/jquery.flot.categories.min.js"></script>

<script>

		google.charts.load('current', {packages: ['corechart', 'line']});

		function cari() {
			mr = $('#merk').val().toLowerCase();
			merk = $("input[name='merk[]']");
			for(i=0; i<merk.length; i++){
				lb = $(merk[i]).closest('label').text().trim().toLowerCase();
				ck = $(merk[i]).closest('div.checkbox');
				if (mr=='') {
					$(ck).show();
				} else if (lb.search(mr)>=0) {
					$(ck).show();
				} else {
					$(ck).hide();
					$(merk[i]).removeAttr('checked');
				}
			}
		}


		function drawCurveTypes() {
			ckmerk = $("input[name='merk[]']");
			merks = []; merk_nama = []; j = 0;
			for (var i = 0; i < ckmerk.length; i++) {
				if ($(ckmerk[i]).is(":checked")) {
					merks[j] = $(ckmerk[i]).val();
					merk_nama[j] = $(ckmerk[i]).closest('label').text().trim();
					j++;
				}
			}
			y1 = $("select[name=year]").val();

			if (merks.length>15) {
				alert("Perbandingan chart SO merk maksimal 15 merk");
			} else {
				$.ajax({
			        method: "POST",
			        url: "<?php echo base_url(); ?>chart/data_merk",
			        data: {year: y1, merk:merks},
			        beforeSend: function(){
			        	$("#loading").show();
			        },
			        success: function(data){
						var dt = new google.visualization.DataTable();
						dt.addColumn('string', 'X');

						for (var i = 0; i < merk_nama.length; i++) {
							dt.addColumn('number', merk_nama[i]);
						}

						chart_data = JSON.parse(data);
						dt.addRows(chart_data);

						var options = {
							height: 500,
							hAxis: {
								title: 'Bulan'
							},
							vAxis: {
								title: 'Penjualan',
								format:'decimal', 
							}
						};

						var chart = new google.charts.Line(document.getElementById('linechart'));
						chart.draw(dt, google.charts.Line.convertOptions(options));

			        	$("#loading").hide();
			        },
			        error: function(jqXHR, exception)
			        {
			        	$("#loading").hide();
			        	console.log(jqXHR.responseText);
			        }
			    });
			}

		}
	//});
</script>
