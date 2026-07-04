<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mobile extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('mobile_model');
    }

    public function index() {
        $data["content"] = 'mobile/home';
        $this->load->view('head', $data);
    }
    public function po() {
        $data["content"] = 'mobile/input_po';
        $this->load->view('head', $data);
    }
    public function searchcustomer_ajax() {
        $keyword = $this->input->post('keyword');
        $this->db->like('CsNm', $keyword);
        $result = $this->db->limit(10)->get('mscust')->result();
        echo json_encode($result);
    }

    public function searchproduk_ajax() {
        $keyword = $this->input->post('keyword');

        $result = $this->db->query("SELECT a.*,IFNULL(SUM(b.QtyAwal+b.QtyUpdate),0) stok,c.MrNm,IFNULL(d.PdHrgJKNet,0) harga from msprod a
            left join trstok b on a.PdANo=b.PdANo
            left join mspdhrg d on d.PdANo=b.PdANo
            left join msmerk c on a.MrANo=c.MrANo
            where a.PdNm like '%".$keyword."%'
            group by a.pdano limit 10")->result();

        echo json_encode($result);
    }
    public function simpan_po() {
        $data = $this->input->post();
        $produk = json_decode($data['produk']);

    // Simpan ke tabel PO dan detsq
        $po_id = $this->db->insert('po', [
          'customer' => $data['customer'],
          'tanggal' => $data['tanggal'],
          'total' => $data['total'],
          'createAt' => date('Y-m-d H:i:s')
      ]);

        foreach ($produk as $item) {
          $this->db->insert('detsq', [
            'PdANo' => $po_id,
            'PdSeri' => $item->id,
            'DSOPs1' => $item->nama,
            'DSOHrgSatNet' => $item->harga,
            'DSOQty' => $item->qty,
            'DSOHPP' => 0,
            'createAt' => date('Y-m-d H:i:s')
        ]);
      }

      echo 'sukses';
  }

  public function stok() {
     $data['produk'] = $this->mobile_model->get_all_produk();
     $data["content"] = 'mobile/stok';
     $this->load->view('head', $data);
 }
 public function barang() {
   $data['produk'] = $this->mobile_model->get_all_produk();
   $data["content"] = 'mobile/barang';
   $this->load->view('head', $data);
}

}

