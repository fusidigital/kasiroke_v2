<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Produk_model extends CI_Model
{

    public $table = 'msprod';
    public $id = 'PdANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    // get all
    function get_all()
    {
        $this->db->order_by($this->id, $this->order);
        return $this->db->get($this->table)->result();
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where($this->id, $id);
        return $this->db->get($this->table)->row();
    }

function his_hrg($idd)
    {
        $this->db->select('*');
        $this->db->from('mshispdhrg');
        $this->db->where('PdANo', $idd); 
        return $this->db->get()->result_array();
    }

function stok($idd)
    {
        $this->db->select('trstok.*,msgud.GdANo,msgud.GdKd,sum(trstok.QtyUpdate)+sum(trstok.QtyAwal) as QtyUpdate');
        $this->db->from('trstok');
        $this->db->join('msgud', 'msgud.GdANo=trstok.GdANo');
        $this->db->group_by('msgud.GdANo');
        $this->db->where('PdANo', $idd); 
        return $this->db->get()->result_array();
    }
function totalstok($idd){
        $query = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='$idd'),0) AS totalstok
        FROM trstok WHERE PdANo='$idd' AND GdANo<>'0000'");
        return $query->row();
    }
function promo($idd){
            $query = $this->db->query("SELECT * FROM trstok WHERE PdANo='$idd' AND GdANo<>'0000'");
        return $query->result();
}

function datastok($idd){
        $query = $this->db->query("SELECT PdSeri AS seri,GdANo AS gd,
        IFNULL((SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0)-IFNULL((SELECT QtyAwal+QtyUpdate FROM trstok WHERE GdANo='0000' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0)
        FROM trstok WHERE PdANo='$idd' AND GdANo<>'0000' AND PdSeri=seri GROUP BY PdSeri),0) AS total,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS booking,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0001' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G01,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0001' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G02,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0002' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G03,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0003' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G04,

        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0004' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G05,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0005' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G06,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0006' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G07,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0007' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G08,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk01' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G09,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk02' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G10,
        IFNULL((SELECT SUM(`QtyAwal`+`QtyUpdate`) FROM `trstok` WHERE `GdANo`='yk03' AND PdANo='00000032' AND PdSeri=seri GROUP BY PdSeri),0) AS G11,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk04' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G12,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk05' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G131,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk06' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G14,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk07' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G15,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk08' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G16,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk09' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G17,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk10' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G18,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk12' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G19,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk13' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G20,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk14' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS G21

        FROM trstok WHERE PdANo='$idd' GROUP BY PdSeri");
        return $query->result();
}

function total_stok($idd) {
    
    }

function ambil_brg($idd)
    {
        $sql="  SELECT h.*,p.*,m.MrNm,j.JnsNm,k.KtgNm,s.SpNm FROM msprod p 
                LEFT JOIN msmerk m ON m.MrANo=p.MrANo
                LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
                LEFT JOIN msktgprod k ON k.KtgANo=j.KtgANo
                LEFT JOIN mssupp s ON s.SpANo=p.SpANo
                LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
                where p.PdANo='$idd'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    // get total rows
function total_rows($q = NULL) {
        $this->db->like('PdANo', $q);
	$this->db->or_like('PdNm', $q);
	$this->db->or_like('JnsANo', $q);
	$this->db->or_like('SpANo', $q);
	$this->db->or_like('MrANo', $q);
	$this->db->or_like('PdSat', $q);
	$this->db->or_like('PdKw', $q);
	$this->db->or_like('PdIsi', $q);
	$this->db->or_like('PdUkrn', $q);
	$this->db->or_like('PdWarna', $q);
	$this->db->or_like('PdKet', $q);
	$this->db->or_like('PdLock', $q);
	$this->db->or_like('PdLsUpd', $q);
	$this->db->or_like('PdLsUsr', $q);
	$this->db->or_like('PdKonsy', $q);
	$this->db->or_like('PdJasa', $q);
	$this->db->or_like('PdPajak', $q);
	$this->db->or_like('PdHrgLepas', $q);
	$this->db->or_like('PdMinStk', $q);
	$this->db->or_like('PdFormula', $q);
	$this->db->or_like('PdNoAlter', $q);
	$this->db->or_like('Pdketerangan', $q);
	$this->db->from($this->table);
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by($this->id, $this->order);
        $this->db->like('PdANo', $q);
	$this->db->or_like('PdNm', $q);
	$this->db->or_like('JnsANo', $q);
	$this->db->or_like('SpANo', $q);
	$this->db->or_like('MrANo', $q);
	$this->db->or_like('PdSat', $q);
	$this->db->or_like('PdKw', $q);
	$this->db->or_like('PdIsi', $q);
	$this->db->or_like('PdUkrn', $q);
	$this->db->or_like('PdWarna', $q);
	$this->db->or_like('PdKet', $q);
	$this->db->or_like('PdLock', $q);
	$this->db->or_like('PdLsUpd', $q);
	$this->db->or_like('PdLsUsr', $q);
	$this->db->or_like('PdKonsy', $q);
	$this->db->or_like('PdJasa', $q);
	$this->db->or_like('PdPajak', $q);
	$this->db->or_like('PdHrgLepas', $q);
	$this->db->or_like('PdMinStk', $q);
	$this->db->or_like('PdFormula', $q);
	$this->db->or_like('PdNoAlter', $q);
	$this->db->or_like('Pdketerangan', $q);
	$this->db->limit($limit, $start);
        return $this->db->get($this->table)->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert($this->table, $data);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update($this->table, $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where($this->id, $id);
        $this->db->delete($this->table);
    }

}

/* End of file Produk_model.php */
/* Location: ./application/models/Produk_model.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2016-11-28 07:06:56 */
/* http://harviacode.com */