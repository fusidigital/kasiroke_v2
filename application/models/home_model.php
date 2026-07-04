<?php
if (!defined('BASEPATH'))

	exit('No direct script access allowed');



class Home_model extends CI_Model {

	function prod_terlaris($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT c.PdNm, COUNT(b.PdANo) jml, c.PdSat FROM trso a

			LEFT JOIN detso b ON a.SOANo=b.SOANo

			LEFT JOIN msprod c ON c.PdANo=b.PdANo

			WHERE a.SOTgl=DATE_FORMAT(NOW(),'%Y%m%d')

			-- WHERE a.SOTgl='20190102'

			AND c.PdJasa='N'

			GROUP BY a.SOANo ORDER BY jml DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->PdNm, 40) : $data->PdNm;

			array_push($r, ['a'=> $nm, 'b'=> $data->jml.' '.$data->PdSat]);

		}

		$r = $this->fill($r, $limit);

		return $r;

	}



	function slow_moving($limit=5, $div='') {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$div = $div!='' ? 'AND e.`KtgANo`='.$div : '';

		$d = $this->db->query("SELECT a.PdNm, a.PdSat,

			SUM(IFNULL(s.QtyAwal,0)+IFNULL(s.QtyUpdate,0)) stok, mh.PdHrgBeliNet, 

			DATEDIFF(NOW(),DATE(

			IFNULL((SELECT MAX(z.BMTgl) FROM trbmrefpo z INNER JOIN detbmrefpo X ON x.BMANo=z.BMANo WHERE x.PdANo=a.PdANo), '20181231')

			)) umur 

			FROM msprod a 

			LEFT JOIN trstok s ON a.PdANo=s.PdANo AND s.GdANo<>'0000' 

			LEFT JOIN msgud g ON g.`GdANo` = s.`GdANo`

			LEFT JOIN mskategori b ON a.`ktgano_new`=b.`KtgANo`

			LEFT JOIN mskategori c ON b.`KtgParent`=c.`KtgANo`

			LEFT JOIN mskategori d ON c.`KtgParent`=d.`KtgANo`

			LEFT JOIN mskategori e ON d.`KtgParent`=e.`KtgANo` 

			left join mspdhrg mh on mh.PdANo=a.PdANo 

			WHERE g.GdBS = 'N' AND a.PdJasa='N' AND a.PdFormula='N' $div

			GROUP BY a.PdANo HAVING stok > 0 ORDER BY umur DESC, a.PdANo ASC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->PdNm, 40) : $data->PdNm;

			array_push($r, ['a'=> $nm, 'b'=> $data->umur.' hari', 'c'=> rupiah($data->stok).' '.$data->PdSat, 'd'=> rupiah($data->PdHrgBeliNet)]);

		}

		$r = $this->fill($r, $limit); 

		return $r;

	}



	function stok_minimal() {

		$d = $this->db->query("SELECT a.* FROM (

			SELECT p.`PdANo`, p.`PdNm`, SUM(s.`QtyUpdate` + s.`QtyAwal`) stok

			FROM msprod p 

			INNER JOIN trstok s ON p.`PdANo` = s.`PdANo` 

			GROUP BY p.`PdANo`

			) a

			LEFT JOIN msprod b ON a.PdANo = b.`PdANo`

			WHERE a.stok >= 0

			AND a.stok < b.`PdMinStk`

			ORDER BY a.stok ASC LIMIT 0,5"); 

		$r = [];

		foreach($d->result() as $data) {

			array_push($r, ['a'=> $this->ellipsis($data->PdNm, 50), 'b'=> $data->stok]);

		}

		$r = $this->fill($r);

		return $r;

	}



	function po_pending($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT a.POANo, SUM(f.DPOQty * f.DPOHrgSatNet) POTotal 

			FROM trpo a

			LEFT JOIN detpo f ON a.POANo = f.POANo 

			WHERE `a`.`POKonsy` = 'N' and POLock = 'N' 

			AND IF(TRIM(a.POAppUsr) = '', 'N', 'Y') = 'N' 

			GROUP BY a.POANo ORDER BY a.POANo DESC $l"); 

		$r = [];

		foreach($d->result() as $data) {

			array_push($r, ['a'=> $this->ellipsis($data->POANo), 'b'=> 'Rp '.rp($data->POTotal)]);

		}

		$r = $this->fill($r);

		return $r;

	}



	function supp_order($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT a.spano, a.spnm, SUM(c.DBLTotNet) total_bl from mssupp a

			INNER JOIN trbl b ON a.SpANo=b.SpANo

			INNER JOIN detbl c ON c.BLANo=b.BLANo

			WHERE b.BLTgl = DATE_FORMAT(now(),'%Y%m%d')

			-- WHERE b.BLTgl='20190116'

			GROUP BY a.SpANo ORDER BY total_bl DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->spnm, 40) : $data->spnm;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp($data->total_bl)]);

		}

		$r = $this->fill($r);

		return $r;

	}



	function hutang_supp($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT a.SpANo, d.SpNm, SUM(c.DBLTotNet) total_bl FROM trbl a

			LEFT JOIN detkb b ON a.BLANo=b.DKBRefNo

			LEFT JOIN detbl c ON c.BLANo=a.BLANo

			LEFT JOIN mssupp d ON d.SpANo=a.SpANo

			WHERE b.KBANo IS NULL

			GROUP BY a.SpANo

			ORDER BY total_bl DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->SpNm, 40) : $data->SpNm;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp($data->total_bl)]);

		}

		$r = $this->fill($r);

		return $r;

	}



	function top_supp_beli($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		

		$d = $this->db->query("SELECT * from (

			SELECT 'B' jns,a.SpANo,y.DPOHrgSatNet harga, 

				y.DPOQty,sum(y.DPOHrgSatNet*y.DPOQty) as TotHarga,b.SpNm,z.BMTgl 

			FROM trbmrefpo z 

			LEFT JOIN detbmrefpo e ON z.BMANo=e.BMANo 

			INNER JOIN trpo a ON a.POANo=LEFT(z.BMANo,15) 

			INNER JOIN detpo y ON y.poano=a.poano AND y.dposeq=e.dbmseq AND y.pdano=e.pdano 

			LEFT JOIN mssupp b ON a.SpANo=b.SpANo 

			LEFT JOIN msgud c ON z.GdANo=c.GdANo 

			LEFT JOIN msprod f on f.PdANo=e.PdANo 

			LEFT JOIN msjnsprod i on i.JnsAno=f.JnsAno 

			left join msmerk g on f.MrANo=g.MrANo 

			LEFT JOIN trbl h on h.BLANo=z.BMANo 

			WHERE z.BMTgl like '".date('Ym')."%'  

		group by a.SpANo

			UNION ALL

			SELECT 'P' jns,a.SpANo,b.DPOHrgSatNet harga, b.DPOQty,

				sum(b.DPOHrgSatNet*y.DBLQty) as TotHarga, c.SpNm ,z.BLTgl as BMTgl

			FROM trbl z 

				INNER JOIN trporefso a ON z.BLANo=a.PSANo 

				LEFT JOIN detbl y ON z.BLANo=y.BLANo 

				INNER JOIN detporefso b ON a.PSANo=b.PSANo AND y.DBLSeq=b.DPSSeq and y.PdANo=b.PdANo 

				LEFT JOIN mssupp c ON a.SpANo=c.SpANo 

				LEFT JOIN msprod f on f.PdANo=b.PdANo 

				LEFT JOIN msjnsprod j on j.JnsAno=f.JnsAno 

				left join msmerk g on f.MrANo=g.MrANo 

				WHERE z.BLTgl like '".date('Ym')."%' 

			group by a.SpANo) a 

			ORDER BY TotHarga DESC $l");

		

		$dt = $d->result();

		$r = [];

		foreach($dt as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->SpNm, 40) : $data->SpNm;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp(round($data->TotHarga))]);

		}

		$r = $this->fill($r,10);

		return $r;

	}



	function top_supp_jual($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		

		$d = $this->db->query("SELECT s.SpANo,s.SpNm, sum(DSOHrgSatNet*DSOQty) as TotHarga FROM 

		(SELECT t.SOCsNm,'DO' jns,dd.DDOSeq,dd.PdANo,t.CsANo,t.SOTipe,d.DSOSales,td.DOTgl as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP, dd.NoFaktur FROM trdo td 

			LEFT join detdo dd ON td.DOANo=dd.DOANo 

			LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo 

			LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq 

			where td.DOTgl<>'' and td.DOTgl between '".date('Ym')."01' and '".date('Ym')."31' and td.DOTglBK between '".date('Ym')."01' and '".date('Ym')."31' and td.DOTglBK<>'' AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C') 

		UNION ALL 

			SELECT t.SOCsNm,'POS',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur FROM trso t 

			LEFT JOIN detso d ON t.SOANo=d.SOANo 

			WHERE t.SOPOS='Y' AND t.SOTgl between '".date('Ym')."01' and '".date('Ym')."31' 

		UNION ALL 

			SELECT t.SOCsNm,'RJ',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur FROM trretj r 

			LEFT JOIN detretj j ON r.RJANo=j.RJANo 

			LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo 

			LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo AND d.PdANo = j.PdANo AND d.DSOSeq = j.DRJSeq 

			WHERE r.RJTgl between '".date('Ym')."01' and '".date('Ym')."31' and t.SOPOS='N' AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C') and r.RJTglBM between '".date('Ym')."01' and '".date('Ym')."31' and r.RJTglBM<>'' 

		UNION ALL 

			SELECT t.SOCsNm,'RJPOS',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur FROM trretj r 

			LEFT JOIN detretj j ON r.RJANo=j.RJANo 

			LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo 

			LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo AND d.PdANo = j.PdANo AND d.DSOSeq = j.DRJSeq 

			WHERE r.RJTgl between '".date('Ym')."01' and '".date('Ym')."31' and t.SOPOS='Y' AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C') and r.RJTglBM between '".date('Ym')."01' and '".date('Ym')."31' and r.RJTglBM<>'' 

		UNION ALL 

			SELECT r.RJCsNm,'RJTR',j.DRJSeq,j.PdANo,0,'',0,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur FROM trrjtr r 

			LEFT JOIN detrjtr j ON r.RJANo=j.RJANo 

			LEFT JOIN msprod p ON p.PdANo=j.PdANo 

			LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo 

			left join mssupp s on s.SpANo=p.SpANo 

			left join msjnsprod jn on jn.JnsAno=p.JnsAno 

			left join msktgprod k on k.KtgANo=jn.KtgANo 

			LEFT JOIN msmerk m ON m.MrANo=p.MrANo 

			WHERE r.RJTgl between '".date('Ym')."01' and '".date('Ym')."31' and r.RJTglBM between '".date('Ym')."01' and '".date('Ym')."31' and r.RJTglBM<>'' 

		UNION ALL 

			SELECT t.SOCsNm,'PO',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur FROM trporefso a 

			LEFT JOIN detporefso b ON a.PSANo=b.PSANo 

			LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo 

			LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq 

			LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P' 

			WHERE a.POTgl<>'' AND a.POTgl BETWEEN '".date('Ym')."01' AND '".date('Ym')."31' and c.BLTgl between '".date('Ym')."01' and '".date('Ym')."31' AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C') ) a 

	LEFT JOIN msprod p ON p.PdANo=a.PdANo 

	LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo 

	left join mssupp s on s.SpANo=p.SpANo 

	left join msjnsprod jn on jn.JnsAno=p.JnsAno 

	left join msktgprod k on k.KtgANo=jn.KtgANo 

	LEFT JOIN msmerk m ON m.MrANo=p.MrANo 

	left join (SELECT SOANo, GROUP_CONCAT(TgANo) TgANo FROM trsotagpromo GROUP BY SOANo) tg on tg.SOANo=left(a.SOANo,15) 

	LEFT JOIN mskategori ska ON p.KtgANo_new = ska.KtgANo 

	LEFT JOIN mskategori skb ON ska.KtgParent = skb.KtgANo 

	LEFT JOIN mskategori skc ON skb.KtgParent = skc.KtgANo 

	LEFT JOIN mskategori skd ON skc.KtgParent = skd.KtgANo 

	WHERE TRUE AND (a.jns='' OR a.jns='DO' OR a.jns='RJ' OR a.jns='POS' OR a.jns='PO' OR a.jns='RJTR' OR a.jns='RJPOS') 

	group by SpANo ORDER BY TotHarga DESC limit 10");



		

		$dt = $d->result();

		$r = [];

		foreach($dt as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->SpNm, 40) : $data->SpNm;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp(round($data->TotHarga))]);

		}

		$r = $this->fill($r,10);

		return $r;

	}



	function rp_pending($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT * FROM trrp 

			WHERE RPKonsy='N' AND RefPO='' AND RPAppTime=''

			GROUP BY RPANo ORDER BY RPANo ASC $l");

		$r = [];

		foreach($d->result() as $data) {

			$tx = $data->RPANo.' | '.$data->RPKet;

			$nm = $limit!=false ? $this->ellipsis($tx, 45) : $tx;

			array_push($r, ['a'=> $nm, 'b'=> tgl($data->RPTgl)]);

		}

		$r = $this->fill($r);

		return $r;

	}



	function rpkonsi_pending($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT * FROM trrp 

			WHERE RPKonsy='Y' AND RefPO='' AND RPAppTime=''

			GROUP BY RPANo ORDER BY RPANo ASC $l");

		$r = [];

		foreach($d->result() as $data) {

			$tx = $data->RPANo.' | '.$data->RPKet;

			$nm = $limit!=false ? $this->ellipsis($tx, 45) : $tx;

			array_push($r, ['a'=> $nm, 'b'=> tgl($data->RPTgl)]);

		}

		$r = $this->fill($r);

		return $r;

	}



	function budget($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT a.acpkd, b.AcPNm, a.dbgvalue budget, IFNULL(c.used,0) used, (IFNULL(c.used,0)/a.dbgvalue)*100 per

			FROM `detbudget` a

			INNER JOIN msaccper b ON a.acpkd=b.AcPKd

			INNER JOIN trbudget d ON d.bgano=a.bgano

			LEFT JOIN (

			SELECT AcPKd, thn, SUM(dbt-krd) used FROM (

			SELECT a.AcPKd, left(b.JmTgl,4) thn, SUM(a.DJmSaldoD) dbt, SUM(a.DJmSaldoK) krd FROM detjuman a 

			INNER JOIN trjuman b ON a.JmANo=b.JmANo

			WHERE left(b.JmTgl,4)=YEAR(NOW())

			GROUP BY a.AcPKd, left(b.JmTgl,4)

			UNION ALL

			SELECT a.AcPKd,left(b.JoTgl,4) thn, SUM(a.DJoSaldoD) dbt, SUM(a.DJoSaldoK) krd FROM detjuoto a 

			INNER JOIN trjuoto b ON a.JoANo=b.JoANo 

			WHERE left(b.JoTgl,4) = YEAR(NOW())

			GROUP BY a.AcPKd, left(b.JoTgl,4)) c GROUP BY AcPKd, thn) c

			ON a.AcPKd=c.acpkd AND d.bgperiode=c.thn

			WHERE d.bgperiode=YEAR(NOW())

			ORDER BY per DESC $l");

		$r = [];

		// var_dump($d->result()); die;

		foreach($d->result() as $data) {

			$data->used = $data->used > $data->budget ? "<b style='color:red'>".rp(intval($data->used))."</b>" : rp($data->used);

			$nm = $limit!=false ? $this->ellipsis($data->AcPNm, 40) : $data->AcPNm;

			array_push($r, ['a'=> $nm, 'b'=> $data->used.'/'.rp(intval($data->budget)), 'c'=> rp($data->per)."%", 'used' => $data->used, 'bdg'=>rp($data->budget)]);

		}

		$r = $this->fill($r);

		return $r;

	}



	function omzet($limit=10) {

		$date = "DATE_FORMAT(NOW(),'%Y%m%d')";

		// $date = "20200210";

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT g.KtgNm divisi, SUM(IFNULL((DSOQty*DSOHrgSatNet), 0)) 'jml'

			FROM (

			SELECT p.ktgano_new, dd.DDOQty DSOQty,d.DSOHrgSatNet

			FROM trdo td

			LEFT join detdo dd ON td.DOANo=dd.DOANo

			LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

			LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

			LEFT JOIN msprod p ON p.PdANo=dd.PdANo

			where td.DOTglBK = $date

			UNION ALL

			SELECT p.ktgano_new, d.DSOQty,d.DSOHrgSatNet

			FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

			LEFT JOIN msprod p ON p.PdANo=d.PdANo

			WHERE t.SOPOS='Y' and t.SOTgl = DATE_FORMAT(NOW(),'%Y%m%d')

			UNION ALL

			SELECT p.ktgano_new, (-1*j.DRJQty),j.DRJHrgSatNet

			FROM trretj r 

			LEFT JOIN detretj j ON r.RJANo=j.RJANo

			LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

			LEFT JOIN msprod p ON p.PdANo=j.PdANo

			WHERE r.RJTglBM = $date

			UNION ALL

			SELECT p.ktgano_new, (-1*j.DRJQty),j.DRJHrgSatNet

			FROM trrjtr r 

			LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

			LEFT JOIN msprod p ON p.PdANo=j.PdANo

			WHERE r.RJTglBM = $date

			UNION ALL

			SELECT p.ktgano_new, b.DPOQty,d.DSOHrgSatNet

			FROM trporefso a

			LEFT JOIN detporefso b ON a.PSANo=b.PSANo

			LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

			LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

			LEFT JOIN msprod p ON p.PdANo=b.PdANo

			LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

			WHERE a.POTgl = $date

			) a

			LEFT JOIN mskategori d ON a.ktgano_new=d.KtgANo

			LEFT JOIN mskategori e ON d.KtgParent=e.KtgANo

			LEFT JOIN mskategori f ON e.KtgParent=f.KtgANo

			LEFT JOIN mskategori g ON f.KtgParent=g.KtgANo

			GROUP BY g.KtgANo

			ORDER BY jml DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->divisi, 35) : $data->divisi;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp(round($data->jml))]);

		}

		$furn = $this->db->where("dashTgl=".$date)->where('dashTeks', 'Furniture 1')->get('dashboard')->result();

		// $furn = $this->db->where("dashTgl", $date)->where('dashTeks', 'Furniture 1')->get('dashboard')->result();



		if(cek_akses('imo1')) { 

			if(sizeof($furn)>0) {

				array_push($r, ['a'=> $furn[0]->dashTeks, 'b'=> 'Rp '.rp($furn[0]->dashTeks2)]);

				// } elseif(strtotime(date('H:i')) <= strtotime('21:30')) {

			} else {

				array_push($r, ['a'=> '[placeholder_f1]', 'b'=> '']);

			}

		}



		$r = $this->fill($r, $limit);

		return $r;

	}



	function omzet_merk($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT d.`MrNm` divisi, SUM(IFNULL(DSOHrgSatNet*DSOQtyKrm, 0)) jml 

			FROM detso a 

			LEFT JOIN trso b ON a.`SOANo`=b.`SOANo`

			LEFT JOIN msprod c ON a.`PdANo`=c.`PdANo`

			LEFT JOIN msmerk d ON c.MrANo=d.`MrANo`

			-- WHERE b.`SOTgl`='20190102'

			WHERE b.`SOTgl`=DATE_FORMAT(NOW(),'%Y%m%d')

			GROUP BY d.`MrANo`

			ORDER BY jml DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->divisi, 37) : $data->divisi;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp(round($data->jml))]);

		}

		$r = $this->fill($r, $limit);

		return $r;

	}



	function omzet_dept($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT CONCAT(kd.`KtgNm`, ' > ', kc.`KtgNm`) dept,

			SUM(IFNULL(DSOHrgSatNet*DSOQtyKrm, 0)) jml 

			FROM detso a 

			LEFT JOIN trso b ON a.`SOANo`=b.`SOANo`

			LEFT JOIN msprod c ON a.`PdANo`=c.`PdANo`

			LEFT JOIN mskategori ka ON c.`ktgano_new`=ka.`KtgANo`

			LEFT JOIN mskategori kb ON kb.`KtgANo`=ka.`KtgParent`

			LEFT JOIN mskategori kc ON kc.`KtgANo`=kb.`KtgParent`

			LEFT JOIN mskategori kd ON kd.`KtgANo`=kc.`KtgParent`

			-- WHERE b.`SOTgl`='20190102'

			WHERE b.`SOTgl`=DATE_FORMAT(NOW(),'%Y%m%d')

			GROUP BY kc.`KtgANo`

			ORDER BY jml DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->dept, 37) : $data->dept;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp(round($data->jml))]);

		}

		$r = $this->fill($r, $limit);

		return $r;

	}





	function omzet_perhari()

	{

		$qtgl = $this->db->query("SELECT DATE_FORMAT(tgl,'%Y%m%d') tgl from (select adddate('1970-01-01',t4.i*10000 + t3.i*1000 + t2.i*100 + t1.i*10 + t0.i) tgl from(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t0,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t1,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t2,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t3,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t4) v

			where MONTH(tgl) = MONTH(NOW()) AND YEAR(tgl) = YEAR(NOW()) AND tgl<=DATE(NOW())");

		$qselect = "";

		$qomzet = "";

		foreach ($qtgl->result() as $row) {

			$qselect .= "SUM(`".$row->tgl."`) `".$row->tgl."`,";

			$qselect2 = "";

			foreach ($qtgl->result() as $row2) {

				if ($row2->tgl==$row->tgl) {

					$qselect2 .= "IFNULL(b.`".$row2->tgl."`,0) `".$row2->tgl."`,";

				} else {

					$qselect2 .= "0 '".$row2->tgl."',";

				}

			}

			$qomzet .= "SELECT a.KtgANo, a.KtgNm, ".substr($qselect2,0,strlen($qselect2)-1)." FROM (SELECT a.KtgANo, a.KtgNm FROM mskategori a WHERE a.KtgLevel=0

			UNION ALL

			SELECT 0, 'UNCATEGORIZED'

			UNION ALL 

			SELECT dashTeks, dashTeks FROM dashboard GROUP BY dashTeks) a

			LEFT JOIN (

			SELECT IFNULL(g.KtgANo,a.ktgano_new) KtgANo, SUM(IFNULL((DSOQty*DSOHrgSatNet), 0)) '".$row->tgl."'

			FROM (

			SELECT p.ktgano_new, dd.DDOQty DSOQty,d.DSOHrgSatNet

			FROM trdo td

			LEFT join detdo dd ON td.DOANo=dd.DOANo

			LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

			LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

			LEFT JOIN msprod p ON p.PdANo=dd.PdANo

			where td.DOTglBK = '".$row->tgl."'

			UNION ALL

			SELECT p.ktgano_new, d.DSOQty,d.DSOHrgSatNet

			FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

			LEFT JOIN msprod p ON p.PdANo=d.PdANo

			WHERE t.SOPOS='Y' and t.SOTgl = '".$row->tgl."'

			UNION ALL

			SELECT p.ktgano_new, (-1*j.DRJQty),j.DRJHrgSatNet

			FROM trretj r 

			LEFT JOIN detretj j ON r.RJANo=j.RJANo

			LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

			LEFT JOIN msprod p ON p.PdANo=j.PdANo

			WHERE r.RJTglBM = '".$row->tgl."'

			UNION ALL

			SELECT p.ktgano_new, (-1*j.DRJQty),j.DRJHrgSatNet

			FROM trrjtr r 

			LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

			LEFT JOIN msprod p ON p.PdANo=j.PdANo

			WHERE r.RJTglBM = '".$row->tgl."'

			UNION ALL

			SELECT p.ktgano_new, b.DPOQty,d.DSOHrgSatNet

			FROM trporefso a

			LEFT JOIN detporefso b ON a.PSANo=b.PSANo

			LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

			LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

			LEFT JOIN msprod p ON p.PdANo=b.PdANo

			LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

			WHERE a.POTgl = '".$row->tgl."'

			UNION ALL

			SELECT dashTeks, 1 qty, CAST(dashTeks2 as UNSIGNED) nominal 

			FROM dashboard WHERE dashTgl='".$row->tgl."'

			) a

			LEFT JOIN mskategori d ON a.ktgano_new=d.KtgANo

			LEFT JOIN mskategori e ON d.KtgParent=e.KtgANo

			LEFT JOIN mskategori f ON e.KtgParent=f.KtgANo

			LEFT JOIN mskategori g ON f.KtgParent=g.KtgANo

			GROUP BY g.KtgANo) b ON a.KtgANo=b.KtgANo 

			UNION ALL ";

		}

		$qomzet        = substr($qomzet, 0, strlen($qomzet)-10);

		$qselect       = substr($qselect, 0, strlen($qselect)-1);

		$query         = "SELECT a.KtgANo, a.KtgNm, $qselect FROM ($qomzet) a GROUP BY a.KtgANo";

		$data['tgl']   = $qtgl->result();

		$data['omzet'] = $this->db->query($query)->result_array();

		return $data;

	}



	function omzet_merk_perhari()

	{

		$qtgl = $this->db->query("SELECT DATE_FORMAT(tgl,'%Y%m%d') tgl from (select adddate('1970-01-01',t4.i*10000 + t3.i*1000 + t2.i*100 + t1.i*10 + t0.i) tgl from(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t0,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t1,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t2,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t3,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t4) v

			where MONTH(tgl) = MONTH(NOW()) AND YEAR(tgl) = YEAR(NOW()) AND tgl<=DATE(NOW())");

		$qselect = "";

		$qtotal = "";

		$qselect_hpp = "";

		$qtotal_hpp = "";

		$qomzet = "";

		foreach ($qtgl->result() as $row) {

			$qselect .= "SUM(`".$row->tgl."`) `".$row->tgl."`,";

			$qtotal .= "SUM(`".$row->tgl."`)+";

			$qselect_hpp .= "SUM(`hpp_".$row->tgl."`) `hpp_".$row->tgl."`,";

			$qtotal_hpp .= "SUM(`hpp_".$row->tgl."`)+";

			$qselect2 = "";

			$qselect2_hpp = "";

			foreach ($qtgl->result() as $row2) {

				if ($row2->tgl==$row->tgl) {

					$qselect2 .= "IFNULL(b.`".$row2->tgl."`,0) `".$row2->tgl."`,";

					$qselect2_hpp .= "IFNULL(b.`hpp_".$row2->tgl."`,0) `hpp_".$row2->tgl."`,";

				} else {

					$qselect2 .= "0 '".$row2->tgl."',";

					$qselect2_hpp .= "0 'hpp_".$row2->tgl."',";

				}

			}

			$qomzet .= "SELECT a.MrANo, a.MrNm, ".substr($qselect2,0,strlen($qselect2)-1).", ".substr($qselect2_hpp,0,strlen($qselect2_hpp)-1)." FROM (SELECT a.MrANo, a.MrNm FROM msmerk a WHERE mrlock='N') a

			LEFT JOIN (

			SELECT IFNULL(d.MrANo,0) MrANo, SUM(IFNULL(DSOHrgSatNet*DSOQtyKrm, 0)) '".$row->tgl."', SUM(IFNULL(DSOHPP*DSOQtyKrm, 0)) 'hpp_".$row->tgl."'

			FROM detso a 

			LEFT JOIN trso b ON a.SOANo=b.SOANo

			LEFT JOIN msprod c ON a.PdANo=c.PdANo

			LEFT JOIN msmerk d ON c.MrANo=d.MrANo

			WHERE b.SOTgl='".$row->tgl."'

			GROUP BY d.MrANo) b ON a.MrANo=b.MrANo 

			UNION ALL ";

		}

		$qomzet = substr($qomzet, 0, strlen($qomzet)-10);

		$qselect = substr($qselect, 0, strlen($qselect)-1);

		$qtotal = substr($qtotal, 0, strlen($qtotal)-1);

		$qselect_hpp = substr($qselect_hpp, 0, strlen($qselect_hpp)-1);

		$qtotal_hpp = substr($qtotal_hpp, 0, strlen($qtotal_hpp)-1);

		$query = "SELECT a.MrANo, a.MrNm, $qselect, $qselect_hpp, $qtotal as total, $qtotal_hpp total_hpp FROM ($qomzet) a GROUP BY a.MrANo order by total desc";

		$data['tgl'] = $qtgl->result();

		$data['omzet'] = $this->db->query($query)->result_array();

		return $data;

	}



	function omzet_perhari_dept()

	{

		$qtgl = $this->db->query("SELECT DATE_FORMAT(tgl,'%Y%m%d') tgl from (select adddate('1970-01-01',t4.i*10000 + t3.i*1000 + t2.i*100 + t1.i*10 + t0.i) tgl from(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t0,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t1,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t2,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t3,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t4) v

			where MONTH(tgl) = MONTH(NOW()) AND YEAR(tgl) = YEAR(NOW()) AND tgl<=DATE(NOW())");

		$qselect = "";

		$qomzet = "";

		foreach ($qtgl->result() as $row) {

			$qselect .= "SUM(`".$row->tgl."`) `".$row->tgl."`,";

			$qselect2 = "";

			foreach ($qtgl->result() as $row2) {

				if ($row2->tgl==$row->tgl) {

					$qselect2 .= "IFNULL(b.`".$row2->tgl."`,0) `".$row2->tgl."`,";

				} else {

					$qselect2 .= "0 '".$row2->tgl."',";

				}

			}

			$qomzet .= "SELECT a.KtgANo, a.KtgNm, ".substr($qselect2,0,strlen($qselect2)-1)." FROM (SELECT a.KtgANo, CONCAT(a.KtgParent, ' - ', a.KtgNm) KtgNm FROM mskategori a WHERE a.KtgLevel=1

			UNION ALL

			SELECT 0, 'UNCATEGORIZED') a

			LEFT JOIN (

			SELECT IFNULL(f.KtgANo,0) KtgANo, SUM(IFNULL((DSOQty*DSOHrgSatNet), 0)) '".$row->tgl."'

			FROM (

			SELECT p.ktgano_new, dd.DDOQty DSOQty,d.DSOHrgSatNet

			FROM trdo td

			LEFT join detdo dd ON td.DOANo=dd.DOANo

			LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

			LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

			LEFT JOIN msprod p ON p.PdANo=dd.PdANo

			where td.DOTglBK = '".$row->tgl."'

			UNION ALL

			SELECT p.ktgano_new, d.DSOQty,d.DSOHrgSatNet

			FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

			LEFT JOIN msprod p ON p.PdANo=d.PdANo

			WHERE t.SOPOS='Y' and t.SOTgl = '".$row->tgl."'

			UNION ALL

			SELECT p.ktgano_new, (-1*j.DRJQty),j.DRJHrgSatNet

			FROM trretj r 

			LEFT JOIN detretj j ON r.RJANo=j.RJANo

			LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

			LEFT JOIN msprod p ON p.PdANo=j.PdANo

			WHERE r.RJTglBM = '".$row->tgl."'

			UNION ALL

			SELECT p.ktgano_new, (-1*j.DRJQty),j.DRJHrgSatNet

			FROM trrjtr r 

			LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

			LEFT JOIN msprod p ON p.PdANo=j.PdANo

			WHERE r.RJTglBM = '".$row->tgl."'

			UNION ALL

			SELECT p.ktgano_new, b.DPOQty,d.DSOHrgSatNet

			FROM trporefso a

			LEFT JOIN detporefso b ON a.PSANo=b.PSANo

			LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

			LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

			LEFT JOIN msprod p ON p.PdANo=b.PdANo

			LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

			WHERE a.POTgl = '".$row->tgl."'

			) a

			LEFT JOIN mskategori d ON a.ktgano_new=d.KtgANo

			LEFT JOIN mskategori e ON d.KtgParent=e.KtgANo

			LEFT JOIN mskategori f ON e.KtgParent=f.KtgANo

			GROUP BY f.KtgANo) b ON a.KtgANo=b.KtgANo 

			UNION ALL ";

		}

		$qomzet = substr($qomzet, 0, strlen($qomzet)-10);

		$qselect = substr($qselect, 0, strlen($qselect)-1);

		$query = "SELECT a.KtgANo, a.KtgNm, $qselect FROM ($qomzet) a GROUP BY a.KtgANo";

		$data['tgl'] = $qtgl->result();

		$data['omzet'] = $this->db->query($query)->result_array();

		return $data;

	}



	function bl_blm_kb($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT d.SpNm, SUM(b.DBLTotNet) BLTotal, DATEDIFF(NOW(), DATE(a.BLTgl)) hari 

			FROM trbl a

			LEFT JOIN detbl b ON a.BLANo=b.BLANo 

			JOIN trbmrefpo c ON c.BMANo=a.BLANo 

			LEFT JOIN trpo p ON LEFT(c.BMANo,15)=p.POANo 

			LEFT JOIN mssupp d ON p.SpANo=d.SpANo 

			LEFT JOIN detkb k ON k.DKBRefNo=a.BLANo AND k.DKBJnsRef='B' 

			WHERE `a`.`BLJnsRef` = 'B' AND k.KBANo IS NULL AND DATEDIFF(NOW(),DATE(a.BLTgl))>=30 

			GROUP BY d.`SpANo` ORDER BY BLTotal DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->SpNm) : $data->SpNm;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp(round($data->BLTotal))]);

		}

		$r = $this->fill($r, $limit);

		return $r;

	}



	function jm($tipe, $limit=5) {

		if($limit===false) {

			$d = $this->db->query("SELECT t.*, SUM(d.DJmSaldoD) DJmSaldoD, SUM(d.DJmSaldoK) DJmSaldoK, b.UsrNm 

				FROM trjuman t

				LEFT JOIN msuserid b ON t.JmApprUsr = b.UsrANo

				LEFT JOIN detjuman d ON d.JmANo = t.JmANo

				LEFT JOIN msaccper p ON p.AcPKd = d.AcPKd

				WHERE `JmJns` = '$tipe' AND `t`.`JmTgl` <> '' AND `t`.`JmApprTgl` = '00000000'

				GROUP BY t.JmANo ORDER BY t.JmANo DESC");

			return $d->result();

		} else {

			$d = $this->db->query("SELECT t.JmANo, t.JmVouc, SUM(d.DJmSaldoD) DJmSaldoD

				FROM trjuman t

				LEFT JOIN detjuman d ON d.JmANo = t.JmANo

				WHERE `JmJns` = '$tipe' AND `t`.`JmTgl` <> '' 

				AND `t`.`JmApprTgl` = '00000000' 

				GROUP BY t.JmANo ORDER BY t.JmANo DESC LIMIT $limit");

			$r = [];

			foreach($d->result() as $data) {

				$nm = $this->ellipsis($data->JmANo.' ('.$data->JmVouc.')');

				array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp(round($data->DJmSaldoD))]);

			}

			return $this->fill($r, $limit);

		}

	}



	function kasir_today($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT b.`UsrNm`, SUM(a.`BSORp`-a.`BSOKbl`) total

			FROM byrso a

			LEFT JOIN msuserid b ON a.`BSOLsUsr`=b.`UsrANo`

			-- WHERE a.`BSOTgl`='20200807'

			WHERE a.`BSOTgl`=DATE_FORMAT(NOW(),'%Y%m%d')

			GROUP BY a.`BSOLsUsr` ORDER BY total DESC $l");

		$r = []; $t = 0;

		foreach($d->result() as $data) {

			$tot = round($data->total);

			$t = $t + $tot;

			$nm = $limit!=false ? $this->ellipsis($data->UsrNm, 35) : $data->UsrNm;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp($tot)]);

		}

		$re = $this->fill($r, $limit);

		if(sizeof($r)>0) {

			array_push($re, ['a'=>'<b>TOTAL</B>', 'b'=> 'Rp '.rp(round($t))]);

		}

		return $re;

	}



	function masuk_today($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT b.`TBKd`, b.`TBKet`, SUM(a.`BSORp`-a.`BSOKbl`) total

			FROM byrso a

			LEFT JOIN mstpbyr b ON a.`TBANo`=b.`TBANo`

			-- WHERE a.`BSOTgl`='20200807'

			WHERE a.`BSOTgl`=DATE_FORMAT(NOW(),'%Y%m%d')

			GROUP BY a.`TBANo` ORDER BY total DESC $l");

		$r = []; $t = 0;

		foreach($d->result() as $data) {

			$tot = round($data->total);

			$t = $t + $tot;

			$tipe = $data->TBKd.(empty($data->TBKet) ? '' : ' - '.$data->TBKet);

			$nm = $limit!=false ? $this->ellipsis($tipe, 35) : $tipe;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp($tot)]);

		}

		$re = $this->fill($r, $limit);

		if(sizeof($r)>0) {

			array_push($re, ['a'=>'<b>TOTAL</B>', 'b'=> 'Rp '.rp(round($t))]);

		}

		return $re;

	}



	function masuk_yesterday($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT b.`TBKd`, b.`TBKet`, SUM(a.`BSORp`-a.`BSOKbl`) total

			FROM byrso a

			LEFT JOIN mstpbyr b ON a.`TBANo`=b.`TBANo`

			-- WHERE a.`BSOTgl`='20200807'

			WHERE a.`BSOTgl`='".date('Ymd',strtotime("-1 days"))."'

			GROUP BY a.`TBANo` ORDER BY total DESC $l");

		$r = []; $t = 0;

		foreach($d->result() as $data) {

			$tot = round($data->total);

			$t = $t + $tot;

			$tipe = $data->TBKd.(empty($data->TBKet) ? '' : ' - '.$data->TBKet);

			$nm = $limit!=false ? $this->ellipsis($tipe, 35) : $tipe;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp($tot)]);

		}

		if($limit==false) {

			array_push($r, ['a'=>'<b>TOTAL</b>', 'b'=> '<b>Rp '.rp(round($t)).'</b>']);

		} else {

			$r = $this->fill($r, $limit);

		}

		return $r;

	}



	function supp_blm_dibayar($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT b.spano, b.spnm, ROUND(SUM(c.total-IFNULL(d.totbyr,0)),2) curent FROM trkb a

			INNER JOIN mssupp b ON a.SpANo=b.SpANo

			LEFT JOIN (SELECT KBANo, SUM(DKBHrgNet) total FROM detkb GROUP BY KBANo) c ON a.KBANo=c.KBANo

			LEFT JOIN (SELECT LEFT(BKBANo,15) KBANo, SUM(BKBRp-BKBKbl+BKBBiaya) totbyr FROM byrkb GROUP BY LEFT(BKBANo,15)) d ON a.KBANo=d.KBANo

			GROUP BY b.SpANo

			HAVING curent>0

			ORDER BY curent DESC $l");

		$r = []; $t = 0;

		foreach($d->result() as $data) {

			$tot = round($data->curent);

			$t = $t + $tot;

			$nm = $limit!=false ? $this->ellipsis($data->spnm, 35) : $data->spnm;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp($tot)]);

		}

		if($limit==false) {

			array_push($r, ['a'=>'<b>TOTAL</b>', 'b'=> '<b>Rp '.rp(round($t)).'</b>']);

		} else {

			$r = $this->fill($r, $limit);

		}

		return $r;

	}



	function so_dgn_cust($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT a.*, e.DSOQtyKrm, e.DSOHrgSatNet,

			SUM(e.DSOQtyKrm * e.DSOHrgSatNet) krm,

			c.CsMbNo, c.CsMbNm, c.CsANo, c.CsNm,

			GROUP_CONCAT(DISTINCT s.SaNm SEPARATOR ', ') SaNm

			FROM trso a

			JOIN detso e ON a.SOANo = e.SOANo 

			LEFT JOIN msprod f ON e.PdANo = f.PdANo  

			LEFT JOIN mscust c ON a.CsANo = c.CsANo

			LEFT JOIN mssales s ON e.DSOSales = s.SaANo 

			WHERE (a.CsANo = 'yk06730') 

			AND IF(a.SOValue <= a.SOTotByr, 'L', 'B') = 'L' 

			AND `a`.`SOTipe` = 'K' 

			GROUP BY a.SOANo 

			HAVING IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0', '1') = '1' 

			ORDER BY a.SOANo DESC $l");

		if($limit!=false) {

			$r = [];

			foreach($d->result() as $data) {

				// $nm = $limit!=false ? $this->ellipsis($data->SOANo, 35) : $data->SOANo;

				array_push($r, ['a'=> $this->ellipsis($data->SOANo, 35), 'b'=> 'Rp '.rp($data->SOValue)]);

			}

			$r = $this->fill($r, $limit);

		} else {

			$r = $d->result();

		}

		return $r;

	}



	function po_cbd($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT p.POANo, s.`SpNm`, SUM(p.DPOHrgSatNet*p.DPOQty) total

			FROM detpo p

			LEFT JOIN trpo o ON p.`POANo`=o.`POANo`

			LEFT JOIN mssupp s ON o.`SpANo`=s.`SpANo`

			WHERE POCBD='Y' AND POCBDCheck='N'

			GROUP BY p.`POANo`

			ORDER BY o.`POTgl` DESC $l");

		if($limit!=false) {

			$r = [];

			foreach($d->result() as $data) {

				array_push($r, [

					'a'=> '<label class="lbl-cek" style="font-weight: normal; margin: 0;">

					<input type="checkbox" onchange="po_cbd_check(\''.$data->POANo.'\', \''.cek_akses('cbdc').'\')" /> '

					.$this->ellipsis($data->POANo.' | '.$data->SpNm, 37)

					.'</label>', 

					'b'=> 'Rp '.rp($data->total)]);

			} 

		} else {

			$r = $d->result();

		}

		$r = $this->fill($r, $limit);

		return $r;

	}



	function piutang_cust($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT a.csnm, ROUND(a.total-IFNULL(b.total_byr,0),2) total_piutang FROM (

			SELECT d.CsANo, e.csnm, d.socsnm, SUM(b.ddoqty*c.DSOHrgSatNet) total

			FROM trdo a

			INNER JOIN detdo b ON a.doano=b.doano

			INNER JOIN detso c ON c.soano=LEFT(a.doano,15) AND b.DDOSeq=c.dsoseq

			INNER JOIN trso d ON c.soano=d.soano

			LEFT JOIN mscust e ON e.csano=d.csano

			GROUP BY d.CsANo, d.socsnm) a

			LEFT JOIN 

			(SELECT b.csano, e.csnm, b.socsnm, SUM(bsorp-bsokbl) total_byr FROM byrso a

			INNER JOIN trso b ON LEFT(a.bsoano,15)=b.soano

			LEFT JOIN mscust e ON e.csano=b.csano 

			GROUP BY b.csano, b.socsnm

			) b 

			ON a.CsANo=b.CsANo AND a.socsnm=b.socsnm

			GROUP BY a.csano

			HAVING total_piutang<>0

			ORDER BY total_piutang DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->csnm, 35) : $data->csnm;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp($data->total_piutang)]);

		}

		$r = $this->fill($r, $limit);

		return $r;

	}



	function daftar_rb($limit=10) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT a.bkano, a.bktgl, SUM(b.dbkqty*c.DRBHrgSatNet) total FROM trbkrefrb a

			INNER JOIN detbkrefrb b ON a.bkano=b.bkano

			INNER JOIN detretb c ON c.rbano=LEFT(a.bkano,15) AND b.DbkSeq=c.DRBSeq

			GROUP BY a.bkano

			ORDER BY a.bktgl DESC, a.bkano DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->bkano, 35) : $data->bkano;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp($data->total)]);

		}

		$r = $this->fill($r, $limit);

		return $r;

	}



	function daftar_rj($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT a.rjano, a.rjtglbm, SUM(b.drjqty*b.drjhrgsatnet) total FROM trretj a

			INNER JOIN detretj b ON a.rjano=b.rjano

			GROUP BY a.rjano

			ORDER BY a.rjtglbm DESC, a.rjano DESC $l");

		$r = [];

		foreach($d->result() as $data) {

			$nm = $limit!=false ? $this->ellipsis($data->rjano) : $data->rjano;

			array_push($r, ['a'=> $nm, 'b'=> 'Rp '.rp($data->total)]);

		}

		$r = $this->fill($r, $limit);

		return $r;

	}



	function so_minta_fp($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT 'REQUEST', COUNT(DISTINCT a.SOANo) total 

			FROM trso a WHERE a.SOFP='Y'

			UNION ALL

			SELECT 'SUDAH MINTA FP', COUNT(DISTINCT b.NoFaktur) total FROM trso a

			INNER JOIN detdo b ON a.SOANo=LEFT(b.DOANo,15) AND b.NoFaktur<>''

			WHERE a.SOFP='Y'");

		$r = [];

		foreach($d->result() as $data) {

			array_push($r, ['a'=> $this->ellipsis($data->REQUEST), 'b'=> $data->total]);

		}

		if(sizeof($d->result())>1) {

			array_push($r, ['a'=> $this->ellipsis('BELUM MINTA FP'), 'b'=> $d->result()[0]->total-$d->result()[1]->total]);

		}

		$r = $this->fill($r, $limit);

		return $r;

	}



	function supp_blm_tagih_fp($limit=5) {

		$l = $limit!=false ? "LIMIT $limit" : "";

		$d = $this->db->query("SELECT 'DATA',COUNT(DISTINCT a.BLANo) total 

			FROM detbl a 

			LEFT JOIN detkb b ON a.blano=b.dkbrefno

			WHERE b.kbano IS NULL AND a.dblfaktur=''");

		$r = [];

		if(sizeof($d->result())>0) {

			array_push($r, ['a'=> $this->ellipsis('BELUM MINTA FP'), 'b'=> $d->result()[0]->total]);

		}

		$r = $this->fill($r);

		return $r;

	}



	function get_saldo($prd) {

		$d = $this->db->query("SELECT a.AcPKd, a.AcPNm, ROUND(SUM(IFNULL(a.saldoD,0))-SUM(IFNULL(a.saldoK,0)),2) total

			FROM posaccper a

			LEFT JOIN posaccsub b on left(a.AcPKd,5)=b.AcSKd AND b.periode='$prd'

			WHERE (b.AcSKd='10200' OR b.acskd='10100')

			AND a.periode<=$prd

			GROUP BY a.AcPKd ORDER BY a.AcPKd ASC");



		return $d->result();

	}



	function get_hutang($prd) {

		$d = $this->db->query("SELECT a.AcPKd, a.AcPNm, ROUND(SUM(IFNULL(a.saldoD,0))-SUM(IFNULL(a.saldoK,0)),2) total

			FROM posaccper a

			LEFT JOIN posaccsub b on left(a.AcPKd,5)=b.AcSKd AND b.periode='$prd'

			WHERE (b.AcSKd='40100')

			AND a.periode<=$prd

			GROUP BY a.AcPKd ORDER BY a.AcPKd ASC");



		return $d->result();

	}



	function get_ongkir() {

		$d = $this->db->query("SELECT o.OnANo, o.OnHrg, w.nama, g.OgNm

			FROM msongkir o

			LEFT JOIN ms_wilayah w ON w.kode=o.OnANo

			LEFT JOIN msonggrup g ON o.OgANo=g.OgANo

			ORDER BY w.nama DESC

			");



		return $d->result();

	}



	function acc_target($tgl=null) {

		 //$debug  = true; echo "<pre>";

		$days   = isset($debug) ? cal_days_in_month(CAL_GREGORIAN, 3, 2024) : cal_days_in_month(CAL_GREGORIAN, date('m'), date('Y'));

		if(is_null($tgl)) {

			$curday = isset($debug) ? '20' : date('d');

			$dt_st  = isset($debug) ? '20240401' : date('Ym').'01';

			$dt_now = isset($debug) ? '20240415' : date('Ymd');

		} else {

			$curday = substr($tgl, 7);

			$dt_st  = substr($tgl, 0, 6).'01';

			$dt_now = $tgl;

		}



		$i16  = 100/$days;

		$e16  = $i16*$curday;

		$e16d = $this->td($i16*$curday);



		$total_target = $total_now = $total_acc = $tar_living = $now_living = $acc_living = 0;

		$w = new stdClass();

		$w->KtgANo = "8";

		$w->KtgNm  = "HOME LIVING";



		$target = $this->get_target($dt_now);

		foreach ($target as $k => $v) {

			$total_target += $v->DTgTarget;

			if($v->KtgANo=='8' || $v->KtgANo=='1632') {

				$tar_living += $v->DTgTarget;

				unset($target[$k]);

			}

		}

		$x = $w; $x->DTgTarget = $tar_living;

		$target[7] = $x;



		$pc_now = $this->get_pencapaian($dt_now);

		foreach ($pc_now as $k => $v) {

			$total_now += $v->total;

			if($v->KtgANo=='8' || $v->KtgANo=='1632') {

				$now_living += $v->total;

				unset($pc_now[$k]);

			}

		}

		$y = $w; $y->total = $now_living;

		$pc_now[7] = $y;



		$pc_acc = $this->get_pencapaian($dt_st, $dt_now);

		foreach ($pc_acc as $k => $v) {

			$total_acc += $v->total;

			if($v->KtgANo=='8' || $v->KtgANo=='1632') {

				$acc_living += $v->total;

				unset($pc_acc[$k]);

			}

		}

		$z = $w; $z->total = $acc_living;

		$pc_acc[7] = $z;



		$r=[];

		if(is_null($tgl)) {

			$b1 = $total_target==0 || $total_now==0 ? 0 : $this->td($total_now/$total_target);

			$b2 = $total_target==0 || $total_acc==0 ? 0 : $this->td($total_acc/$total_target);

			array_push($r, ['a'=> 'Target Toko', 'b'=> $b1.'/'.$b2.'/'.$e16d]);

			array_push($r, ['a'=> '&nbsp;', 'b'=> '']);

			array_push($r, ['a'=> '<b>MD - Harian/Akm/Target</b>', 'b'=> '']);

			foreach ($target as $k => $v) {

				$dly = $pc_now[$k]->total==0 || $v->DTgTarget==0 ? 0 : $this->td($pc_now[$k]->total / $v->DTgTarget);

				$acc = $pc_acc[$k]->total==0 || $v->DTgTarget==0 ? 0 : $this->td($pc_acc[$k]->total / $v->DTgTarget);

				array_push($r, ['a'=> $v->KtgNm, 'b'=> $dly.'/'.$acc.'/'.$e16d]);

			}

		} else {

			foreach ($target as $k => $v) {

				$dly = $pc_now[$k]->total==0 || $v->DTgTarget==0 ? 0 : $this->td($pc_now[$k]->total / $v->DTgTarget);

				$acc = $pc_acc[$k]->total==0 || $v->DTgTarget==0 ? 0 : $this->td($pc_acc[$k]->total / $v->DTgTarget);

				array_push($r, ['id'=> $v->KtgANo.'-'.$tgl, 'value'=> $dly.'/'.$acc.'/'.$e16d]);

			}

		}



		return $r;

	}



	function td($n) {

		return number_format((float) $n, 2, ',', '');

	}



	function acc_target_detail($param) {

		// $debug     = true;

		$dt_st     = isset($debug) ? '20210401' : date('Ym').'01';

		$dt_now    = isset($debug) ? '20210415' : date('Ymd');

		

		$d['tgls'] = [];

		$dtsint    = (int)$dt_st; $dtnint = (int)$dt_now; 

		for ($i=$dtsint; $i <= $dtnint; $i++) { 

			array_push($d['tgls'], $i);

		}



		$d['div']  = $this->db->query("SELECT KtgANo, KtgNm FROM mskategori WHERE KtgLevel=0 AND KtgANo<>1693 

			AND KtgANo<>1752 AND KtgANo<>8 AND KtgANo<>1632")->result_array();

		$d['div'][7] = ["KtgANo"=>"8", "KtgNm"=>"HOME LIVING"];



		return $d;

	}



	function get_target($date) {

		$tr = $this->db->query("SELECT TgId FROM trtarget WHERE '$date' BETWEEN TgStart AND TgEnd 

			ORDER BY TgLsUpd DESC LIMIT 1")->result();

		$id = @$tr[0]->TgId;

		// $x = $this->db->query("SELECT d.`KtgANo`, k.`KtgNm`, SUM(d.`DTgTarget`) DTgTarget

		return $this->db->query("SELECT d.`KtgANo`, k.`KtgNm`, SUM(d.`DTgTarget`) DTgTarget

			FROM dettarget d

			LEFT JOIN trtarget t ON d.`TgId`=t.`TgId`

			LEFT JOIN mskategori k ON d.`KtgANo`=k.`KtgANo`

			WHERE ('$date' BETWEEN t.TgStart AND t.TgEnd )

			GROUP BY KtgANo ORDER BY t.TgLsUpd DESC")->result();

		 // var_dump($this->db->last_query());die;

	}



	function get_pencapaian($start, $end='') {

		$end = $end=='' ? $start : $end;

		$d = $this->db->query("SELECT e.KtgANo, e.KtgNm, IFNULL(sum(DSOQty*DSOHrgSatNet), 0) total

			FROM (

			SELECT k.KtgNm, jn.JnsNm, t.SOCsNm,d.DSOHPP DSOHPP, 'DO' jns,dd.DDOSeq,dd.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,td.DOTglBK as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen, dd.NoFaktur

			FROM trdo td

			LEFT join detdo dd ON td.DOANo=dd.DOANo

			LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

			LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

			LEFT JOIN msprod p ON p.PdANo=dd.PdANo

			LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

			left join mssupp s on s.SpANo=p.SpANo

			left join msjnsprod jn on jn.JnsAno=p.JnsAno

			left join msktgprod k on k.KtgANo=jn.KtgANo

			LEFT JOIN msmerk m ON m.MrANo=p.MrANo

			where td.DOTglBK<>''

			and td.DOTglBK between '$start' and '$end'

			AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')

			UNION ALL

			SELECT k.KtgNm, jn.JnsNm,t.SOCsNm,d.DSOHPP DSOHPP, 'POS' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur

			FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

			LEFT JOIN msprod p ON p.PdANo=d.PdANo

			LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

			left join mssupp s on s.SpANo=p.SpANo

			left join msjnsprod jn on jn.JnsAno=p.JnsAno

			left join msktgprod k on k.KtgANo=jn.KtgANo

			LEFT JOIN msmerk m ON m.MrANo=p.MrANo

			WHERE t.SOPOS='Y'

			and t.SOTgl between '$start' and '$end'

			UNION ALL

			SELECT k.KtgNm, jn.JnsNm,t.SOCsNm,j.DRJHPP DSOHPP, 'RJ' jns,j.DRJSeq,j.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur

			FROM trretj r 

			LEFT JOIN detretj j ON r.RJANo=j.RJANo

			LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

			LEFT JOIN msprod p ON p.PdANo=j.PdANo

			LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

			left join mssupp s on s.SpANo=p.SpANo

			left join msjnsprod jn on jn.JnsAno=p.JnsAno

			left join msktgprod k on k.KtgANo=jn.KtgANo

			LEFT JOIN msmerk m ON m.MrANo=p.MrANo

			WHERE (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')

			and r.RJTglBM between '$start' and '$end' 

			and r.RJTglBM<>''

			UNION ALL

			SELECT k.KtgNm, jn.JnsNm,r.RJCsNm,j.DRJHPP DSOHPP, 'RJTR' jns,j.DRJSeq,j.PdANo,p.PdNm,0,'',0,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur

			FROM trrjtr r 

			LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

			LEFT JOIN msprod p ON p.PdANo=j.PdANo

			LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

			left join mssupp s on s.SpANo=p.SpANo

			left join msjnsprod jn on jn.JnsAno=p.JnsAno

			left join msktgprod k on k.KtgANo=jn.KtgANo

			LEFT JOIN msmerk m ON m.MrANo=p.MrANo

			WHERE r.RJTglBM between '$start' and '$end' 

			and r.RJTglBM<>''

			UNION ALL

			SELECT k.KtgNm, jn.JnsNm,t.SOCsNm,d.DSOHPP DSOHPP, 'PO' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur

			FROM trporefso a

			LEFT JOIN detporefso b ON a.PSANo=b.PSANo

			LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

			LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

			LEFT JOIN msprod p ON p.PdANo=b.PdANo

			LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

			left join mssupp s on s.SpANo=p.SpANo

			left join msjnsprod jn on jn.JnsAno=p.JnsAno

			left join msktgprod k on k.KtgANo=jn.KtgANo

			LEFT JOIN msmerk m ON m.MrANo=p.MrANo

			LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

			WHERE a.POTgl<>''

			AND a.POTgl BETWEEN '$start' AND '$end'

			AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')

			) z

			RIGHT JOIN msprod a ON z.PdANo=a.PdANo

			LEFT JOIN mskategori b  ON a.ktgano_new=b.KtgANo

			LEFT JOIN mskategori c ON b.KtgParent=c.KtgANo

			LEFT JOIN mskategori d ON c.KtgParent=d.KtgANo

			LEFT JOIN mskategori e ON d.KtgParent=e.KtgANo

			WHERE e.`KtgANo`<>1693 AND e.`KtgANo`<>1752

			GROUP BY e.KtgANo");



		return $d->result();

	}



	private function ellipsis($txt='', $len=35) {

		if(strlen($txt)>$len) {

			$txt = substr($txt, 0, $len).'..';

		}

		return $txt;

	}



	private function fill($d, $n=5) {

		$s = sizeof($d);

		if($s!=0 && $s<$n) {

			for($i=0; $i < $n-$s; $i++) { 

				array_push($d, ['a'=>'&nbsp;', 'b'=>'']);

			}

		}

		return $d;

	}

}

