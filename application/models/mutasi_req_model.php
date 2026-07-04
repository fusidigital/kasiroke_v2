<?php



if (!defined('BASEPATH'))

  exit('No direct script access allowed');



class Mutasi_req_model extends CI_Model {



  function __construct() {

    parent::__construct();

    $this->db->_protect_identifiers=false;

  }

  // get all

  function get_all() {

    $this->db->order_by('RMuANo', 'DESC');

    return $this->db->get('trreqmutasi')->result();

  }

  // get data by id

  function get_by_id($id) {

    $this->db->select('a.*, b.GdKd GdKd1, b.GdANo GdANo1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdANo GdANo2, c.GdNm GdNm2');

    $this->db->join('msgud b','a.GdANo1=b.GdANo','left');

    $this->db->join('msgud c','a.GdANo2=c.GdANo','left');

    $this->db->where('a.RMuANo', $id);

    return $this->db->get('trreqmutasi a')->result();

  }

    // get total rows

  function total_rows($key = NULL,$param=null) {

    $this->db->_protect_identifiers=false;

    $q = $this->db->select('a.*, b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2, d.UsrKd, d.UsrNm')

    ->from('trreqmutasi a')

    ->join('msgud b','a.GdANo1=b.GdANo','left')

    ->join('msgud c','a.GdANo2=c.GdANo','left')

    ->join('msuserid d','a.RMuLsUsr=d.UsrANo','left')

    ->where("a.RMuTgl != ''");



    if ($key!='') {

      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);

    }



    if (isset($param['gd1']) && $param['gd1']!='') {

      $q = $q->where("a.GdANo1",$param['gd1']);

    }



    if (isset($param['gd2']) && $param['gd2']!='') {

      $q = $q->where("a.GdANo2",$param['gd2']);

    }



    if (isset($param['kode_field']) && $param['kode_field']!="") {

      if (isset($param['input2']) && $param['input2']!="") {

        $q = $q->join("detreqmutasi e","a.RMuANo=e.RMuANo","LEFT")

        ->join("msprod f","f.PdANo=e.PdANo","LEFT")

        ->join("msmerk g","f.MrANo=g.MrANo","LEFT")

        ->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);

      }

    }

    if(!empty($param['select2'])) {
      if($param['select2']=='Sudah') {
        $q->where("a.RefMu <>", '');
      } elseif($param['select2'] == 'Belum') {
        $q->where("a.RefMu", '');
      } elseif($param['select2'] == 'apv_satu'){
        $q->where("a.RMApprvSatu <>",'')->where("a.RMApprvDua",null)->where("a.RMApprvTiga",null);
      }elseif($param['select2'] == 'apv_dua'){
        $q->where("a.RMApprvSatu <>",'')->where("a.RMApprvDua <>",'')->where("a.RMApprvTiga",null);
      }elseif($param['select2'] == 'apv_tiga'){
        $q->where("a.RMApprvSatu <>",'')->where("a.RMApprvDua <>",'')->where("a.RMApprvTiga <>",'');
      }
    }




    return $this->db->count_all_results();

  }

    // get data with limit and search

  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="desc") {

    $this->db->_protect_identifiers=false;

    $q = $this->db->select('a.*, b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2, d.UsrKd, d.UsrNm')

    ->from('trreqmutasi a')

    ->join('msgud b','a.GdANo1=b.GdANo','left')

    ->join('msgud c','a.GdANo2=c.GdANo','left')

    ->join('msuserid d','a.RMuLsUsr=d.UsrANo','left')

    ->where("a.RMuTgl != ''")

    ->group_by("a.RMuANo")

    ->limit($limit, $start);

    

    if($key!='') {

      $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);

    }



    if (isset($param['gd1']) && $param['gd1']!='') {

      $q->where("a.GdANo1",$param['gd1']);

    }



    if (isset($param['gd2']) && $param['gd2']!='') {

      $q->where("a.GdANo2",$param['gd2']);

    }



    if(!empty($param['select2'])) {

      if($param['select2']=='Sudah') {

        $q->where("a.RefMu <>", '');

      } else {

        $q->where("a.RefMu", '');

      }

    }



    if (isset($param['kode_field']) && $param['kode_field']!="") {

      if (isset($param['input2']) && $param['input2']!="") {

        $q = $q->join("detreqmutasi e","a.RMuANo=e.RMuANo","LEFT")

        ->join("msprod f","f.PdANo=e.PdANo","LEFT")

        ->join("msmerk g","f.MrANo=g.MrANo","LEFT")

        ->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);

      }

    }



    if(!empty($param['kolom_order'])) {

      $q->order_by($param['kolom_order'], $order);

    }

    if(!empty($param['select2'])) {
      if($param['select2']=='Sudah') {
        $q->where("a.RefMu <>", '');
      } elseif($param['select2'] == 'Belum') {
        $q->where("a.RefMu", '');
      } elseif($param['select2'] == 'apv_satu'){
        $q->where("a.RMApprvSatu <>",'')->where("a.RMApprvDua",null)->where("a.RMApprvTiga",null);
      }elseif($param['select2'] == 'apv_dua'){
        $q->where("a.RMApprvSatu <>",'')->where("a.RMApprvDua <>",'')->where("a.RMApprvTiga",null);
      }elseif($param['select2'] == 'apv_tiga'){
        $q->where("a.RMApprvSatu <>",'')->where("a.RMApprvDua <>",'')->where("a.RMApprvTiga <>",'');
      }
    }
    

    $q->order_by($param['kolom'], $order);



    return $this->db->get()->result();

  }



  function get_produk($RMuANo = '')

  {

    return $this->db->query("SELECT * FROM trreqmutasi d

      left join detreqmutasi a on a.RMuANo=d.RMuANo

      left JOIN msprod b ON b.PdANo=a.PdANo

      left JOIN msmerk c ON c.MrANo=b.MrANo

      WHERE a.RMuANo='$RMuANo'")->result();



  }



  function nourut($p = "PM", $tgl = null) {

    $pre = getconfig("pre");

    $pre = ($pre!=""?$pre:"yk").".".$p;

    if ($tgl==null) {

      $tgl = date('ym');

    }

    $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(RMuANo,6),'/','') AS signed)),1000)+1 new_id 

      FROM trreqmutasi a WHERE SUBSTR(RMuANo,6,4) = '$tgl'")->row();

    $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);

    if(substr($new_id, 2, 3)=="000") {

      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";

    } else {

      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);

    }

    return $new_id;

  }



  function isexist_ID($id){

    $q = $this->db->where("RMuANo",$id)

    ->get("trreqmutasi")

    ->num_rows();

    return ($q>0);

  }



        // insert Nomor PO

  function insert_ID($id = null)

  {

    if ($id!=null) {

      $user = $this->session->userdata('user_id');

      $data = array('RMuANo'   => $id,

        'RMuLsUsr' => $user,

        'RMuLsUpd' => date('ymdhi'));

      $this->db->insert('trreqmutasi',$data);

      return true;

    } else {

      return false;

    }

  }

    // insert data

  function insert($data)

  {

    $this->db->insert('trreqmutasi', $data);

  }

    // update data

  function update($id, $data)

  {

    $this->db->where('RMuANo', $id);

    $this->db->update('trreqmutasi', $data);

  }



    // delete data

  function delete($id)

  {

    if ($id!="") {

      $this->db->where('RMuANo', $id);

      $this->db->delete('detreqmutasi');

      $this->db->where('RMuANo', $id);

      $this->db->delete('trreqmutasi');

    }



  }

  function approve_mutasi($id, $data){
    $this->db->where('RMuANo', $id);
    $this->db->update('trreqmutasi', $data);
    return true;
  }



}

