<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Usergroup extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Usergroup_model');
        $this->load->library('form_validation');
        cek_session();
    }
    public function index()
    {
        if(cek_akses('mug')!='1'){ redirect('home','refresh'); };
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        if ($q <> '') {
            $config['base_url'] = base_url() . 'usergroup/index?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'usergroup/index?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'usergroup/index/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'usergroup/index/?q=' . urlencode($q);
        }
        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['total_rows'] = $this->Usergroup_model->total_rows($q);
        $usergroup = $this->Usergroup_model->get_limit_data($config['per_page'], $start, $q);
        $this->load->library('pagination');
        $this->pagination->initialize($config);
        $data = array(
            'usergroup_data' => $usergroup,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('usergroup/msusergroup_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }
    public function read($id) 
    {
        $row = $this->Usergroup_model->get_by_id($id);
        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('usergroup/update_action'),
                'UsrGrpANo' => $row->UsrGrpANo,
                'UsrGrpNm' => $row->UsrGrpNm,
                'UsrGrpKet' => $row->UsrGrpKet,
                'UsrGrpLock' => $row->UsrGrpLock,
                'data_master' => $this->Usergroup_model->getakseslist('Master',$id),
                'data_pembukuan' => $this->Usergroup_model->getakseslist('Pembukuan & Keuangan',$id),
                'data_pembelian' => $this->Usergroup_model->getakseslist('Pembelian',$id),
                'data_penjualan' => $this->Usergroup_model->getakseslist('Penjualan',$id),
                'data_stok' => $this->Usergroup_model->getakseslist('Stok',$id),
                'data_pengiriman' => $this->Usergroup_model->getakseslist('Pengiriman',$id),
                'data_keuangan' => $this->Usergroup_model->getakseslist('Keuangan & Akunting',$id),
                'data_giro' => $this->Usergroup_model->getakseslist('Giro & Trasfer', $id),
                'data_laporan' => $this->Usergroup_model->getakseslist('Laporan',$id),
                'data_crm' => $this->Usergroup_model->getakseslist('crm',$id),
                'data_pajangan' => $this->Usergroup_model->getakseslist('pajangan',$id),
                'data_system' => $this->Usergroup_model->getakseslist('system',$id),
                'data_notif' => $this->Usergroup_model->getakseslist('notifikasi',$id),
            );
            $this->load->view('template');
            $this->load->view('usergroup/msusergroup_read', $data);
            $this->load->view('footer');
            $this->session->unset_userdata('message');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('usergroup'));
        }
    }
    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('usergroup/create_action'),
            'UsrGrpANo' => '',
            'UsrGrpNm' => '',
            'UsrGrpKet' => '',
            'data_master' => $this->Usergroup_model->getakseslist('Master'),
            'data_pembukuan' => $this->Usergroup_model->getakseslist('Pembukuan & Keuangan'),
            'data_pembelian' => $this->Usergroup_model->getakseslist('Pembelian'),
            'data_penjualan' => $this->Usergroup_model->getakseslist('Penjualan'),
            'data_stok' => $this->Usergroup_model->getakseslist('Stok'),
            'data_pengiriman' => $this->Usergroup_model->getakseslist('Pengiriman'),
            'data_keuangan' => $this->Usergroup_model->getakseslist('Keuangan & Akunting'),
            'data_giro' => $this->Usergroup_model->getakseslist('Giro & Trasfer'),
            'data_laporan' => $this->Usergroup_model->getakseslist('Laporan'),
            'data_crm' => $this->Usergroup_model->getakseslist('crm'),
            'data_pajangan' => $this->Usergroup_model->getakseslist('pajangan'),
            'data_system' => $this->Usergroup_model->getakseslist('system'),
            'data_notif' => $this->Usergroup_model->getakseslist('notifikasi'),
            'data_stockdigital' => $this->Usergroup_model->getakseslist('Stock Digital'),
            'data_grade' => $this->Usergroup_model->getakseslist('Grade Produk'),
        );
        $this->load->view('template');
        $this->load->view('usergroup/msusergroup_form', $data);
        $this->load->view('footer');
    }
    public function create_action() 
    {
        $id = $this->Usergroup_model->getnewid();
        $cek = $this->input->post('sub');
        $dt = $this->Usergroup_model->getakseslist();
        $this->Usergroup_model->clear_akses($id);
        foreach ($dt as $row) {
            //akses ke tambah, edit, hapus, lock, cetak
            $akses = array('Tambah', 'Edit', 'Lock', 'Hapus', 'Cetak');
            for ($i=1; $i <= 5; $i++) { 
                if (isset($cek[$row->groupakses.$i])) {
                    $data = array(
                        'UsrGrpANo'     => $id,
                        'UsrGrpAkses'   => $row->groupakses.'-'.$i,
                        'ket'           => $akses[$i-1]."|".$row->ket
                    );
                    $this->Usergroup_model->insert_akses($data);
                }
            }
        }
        //akses ke menu
        $menu = $this->input->post('menu');
        foreach ($menu as $mn) {
            $data = array(
                'UsrGrpANo'     => $id,
                'UsrGrpAkses'   => $mn,
            );
            $this->Usergroup_model->insert_akses($data);
        }
        //inset user group
        $data = array(
          'UsrGrpANo' => $id,
          'UsrGrpNm' => $this->input->post('UsrGrpNm',TRUE),
          'UsrGrpKet' => $this->input->post('UsrGrpKet',TRUE),
          'UsrGrpLock' => 'N',
          'UsrGrpLsUpd' => date('ymdHi'),
          'UsrGrpLsUsr' => $this->session->userdata('user_id'),
      );
        $this->Usergroup_model->insert($data);
        $this->session->set_userdata('message', 'Create Record Success');
        redirect(site_url('usergroup/read/'.$id));
    }
    public function update($id) 
    {
        $row = $this->Usergroup_model->get_by_id($id);
        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('usergroup/update_action'),
                'UsrGrpANo' => $row->UsrGrpANo,
                'UsrGrpNm' => $row->UsrGrpNm,
                'UsrGrpKet' => $row->UsrGrpKet,
                'UsrGrpLock' => $row->UsrGrpLock,
                'data_master' => $this->Usergroup_model->getakseslist('Master',$id),
                'data_pembukuan' => $this->Usergroup_model->getakseslist('Pembukuan & Keuangan',$id),
                'data_pembelian' => $this->Usergroup_model->getakseslist('Pembelian',$id),
                'data_penjualan' => $this->Usergroup_model->getakseslist('Penjualan',$id),
                'data_stok' => $this->Usergroup_model->getakseslist('Stok',$id),
                'data_pengiriman' => $this->Usergroup_model->getakseslist('Pengiriman',$id),
                'data_keuangan' => $this->Usergroup_model->getakseslist('Keuangan & Akunting',$id),
                'data_giro' => $this->Usergroup_model->getakseslist('Giro & Trasfer', $id),
                'data_laporan' => $this->Usergroup_model->getakseslist('Laporan',$id),
                'data_crm' => $this->Usergroup_model->getakseslist('crm',$id),
                'data_pajangan' => $this->Usergroup_model->getakseslist('pajangan',$id),
                'data_system' => $this->Usergroup_model->getakseslist('system',$id),
                'data_notif' => $this->Usergroup_model->getakseslist('notifikasi',$id),
                'data_stockdigital' => $this->Usergroup_model->getakseslist('Stock Digital', $id),
                'data_grade' => $this->Usergroup_model->getakseslist('Grade Produk', $id),
                'checked' => $row->UsrGrpANo,
            );
            $this->load->view('template');
            $this->load->view('usergroup/msusergroup_form', $data);
            $this->load->view('footer');
            $this->session->unset_userdata('message');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('usergroup'));
        }
    }
    public function update_action() 
    {
        $id = $this->input->post('UsrGrpANo',TRUE);
        $cek = $this->input->post('sub');
        $dt = $this->Usergroup_model->getakseslist();
        $this->Usergroup_model->clear_akses($id);
        foreach ($dt as $row) {
            //akses ke tambah, edit, hapus, lock, cetak
            $akses = array('Tambah', 'Edit', 'Lock', 'Hapus', 'Cetak', 'Upload');
            for ($i=1; $i <= 6; $i++) { 
                if (isset($cek[$row->groupakses.$i])) {
                    $data = array(
                        'UsrGrpANo'     => $id,
                        'UsrGrpAkses'   => $row->groupakses.'-'.$i,
                        'ket'           => $akses[$i-1]."|".$row->ket
                    );
                    $this->Usergroup_model->insert_akses($data);
                }
            }
        }
        //akses ke menu
        $menu = $this->input->post('menu');
        foreach ($menu as $mn) {
            $data = array(
                'UsrGrpANo'     => $id,
                'UsrGrpAkses'   => $mn,
            );
            $this->Usergroup_model->insert_akses($data);
        }
        $data = array(
          'UsrGrpANo' => $this->input->post('UsrGrpANo',TRUE),
          'UsrGrpNm' => $this->input->post('UsrGrpNm',TRUE),
          'UsrGrpKet' => $this->input->post('UsrGrpKet',TRUE),
          'UsrGrpLsUpd' => date('ymdHi'),
          'UsrGrpLsUsr' => $this->session->userdata('user_id'),
      );
        $this->Usergroup_model->update($id, $data);
        $this->session->set_userdata('message', 'Update Record Success');
        redirect(site_url('usergroup/read/'.$id));
    }
    public function delete() 
    {
        $id = $this->input->post('hapus');
        $row = $this->Usergroup_model->get_by_id($id);
        if ($row) {
            $this->Usergroup_model->delete($id);
            $this->session->set_userdata('message', 'Delete Record Success');
            redirect(site_url('usergroup/read/'.$id));
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('usergroup'));
        }
    }
    public function lock($r=null) 
    {
        $id = $this->input->post('id_lock');
        $l = $this->input->post('lock');
        $row = $this->Usergroup_model->get_by_id($id);
        if ($row) {
            $this->Usergroup_model->lock($id, $l);
            if ($l=='Y') {
                $ket = 'dilock';
            } else {
                $ket = 'di-unlock';
            }
            $this->session->set_userdata('message', 'Usergroup '.$row->UsrGrpANo.' ('.$row->UsrGrpNm.') berhasil '.$ket);
            if ($r=='read') {
                redirect(site_url('usergroup/read/'.$id));
            } else {
                redirect(site_url('usergroup'));
            }
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('usergroup'));
        }
    }
}