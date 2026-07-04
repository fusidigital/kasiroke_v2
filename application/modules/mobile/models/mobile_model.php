<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mobile_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

  public function get_all_produk() {
    return $this->db->query('SELECT a.*,IFNULL(SUM(b.QtyAwal+b.QtyUpdate),0) stok,c.MrNm from msprod a
        left join trstok b on a.PdANo=b.PdANo
        left join msmerk c on a.MrANo=c.MrANo
        group by a.pdano')->result();
  }

}