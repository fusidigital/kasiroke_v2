<?php 
	if(!empty($dataLawan)){
		foreach ($dataLawan as $keyLawan => $valLawan) {
			echo '<tr>
							<td>'.substr($valLawan->npwp,0,2).'.'.substr($valLawan->npwp,2,3).'.'.substr($valLawan->npwp,5,3).'.'.substr($valLawan->npwp,8,1).'-'.substr($valLawan->npwp,9,3).'.'.substr($valLawan->npwp,12,3).'</td>
							<td>'.$valLawan->nama.'</td>
							<td>'.$valLawan->jalan.' Blok '.$valLawan->blok.' No.'.$valLawan->no_rumah.' RT:'.$valLawan->rt.' RW:'.$valLawan->rw.' Kel.'.$valLawan->kelurahan.' Kec.'.$valLawan->kecamatan.' Kota/kab.'.$valLawan->kabupaten.' '.$valLawan->propinsi.' '.$valLawan->kode_pos.'</td>
							<td>'.$valLawan->no_telp.'</td>
							<td>'.$valLawan->create_at.'</td>
					</tr>';
		}
	}else{
		echo '<tr>
							<td colspan="5" class="text-center">Data tidak ditemukan</td>
					</tr>';
	}
	
?>
