<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class So_approval extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Log_model');
        cek_session();
        $this->ensure_table();
    }

    private function ensure_table()
    {
        if ($this->db->table_exists('trso_approval')) {
            return;
        }

        $this->load->dbforge();
        $this->dbforge->add_field(array(
            'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE),
            'request_key' => array('type' => 'VARCHAR', 'constraint' => 80, 'null' => TRUE),
            'SOANo' => array('type' => 'VARCHAR', 'constraint' => 30, 'null' => TRUE),
            'approval_type' => array('type' => 'VARCHAR', 'constraint' => 30),
            'approval_access' => array('type' => 'VARCHAR', 'constraint' => 20),
            'reason' => array('type' => 'TEXT', 'null' => TRUE),
            'payload' => array('type' => 'MEDIUMTEXT', 'null' => TRUE),
            'status' => array('type' => 'CHAR', 'constraint' => 1, 'default' => 'P'),
            'request_usr' => array('type' => 'VARCHAR', 'constraint' => 20),
            'request_time' => array('type' => 'DATETIME'),
            'approval_usr' => array('type' => 'VARCHAR', 'constraint' => 20, 'null' => TRUE),
            'approval_time' => array('type' => 'DATETIME', 'null' => TRUE),
            'reject_reason' => array('type' => 'TEXT', 'null' => TRUE),
            'id_cabang' => array('type' => 'VARCHAR', 'constraint' => 20, 'null' => TRUE),
        ));
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('trso_approval', TRUE);
    }

    private function allowed_access()
    {
        $akses = array();
        foreach (array('apso1', 'apso2', 'aptdp') as $a) {
            if (cek_akses($a)) {
                $akses[] = $a;
            }
        }
        return $akses;
    }

    private function can_open()
    {
        return count($this->allowed_access()) > 0;
    }

    private function must_open()
    {
        if (!$this->can_open()) {
            redirect('home', 'refresh');
        }
    }

    public function index()
    {
        $this->must_open();
        $akses = $this->allowed_access();
        $status = $this->input->get('status') ? $this->input->get('status') : 'P';

        $this->db->select('a.*, u.UsrNm request_name, c.cabang');
        $this->db->from('trso_approval a');
        $this->db->join('msuserid u', 'u.UsrANo=a.request_usr', 'LEFT');
        $this->db->join('cabang c', 'c.id=a.id_cabang', 'LEFT');
        $this->db->where_in('a.approval_access', $akses);
        if ($status != '') {
            $this->db->where('a.status', $status);
        }
        $this->db->order_by('a.id', 'DESC');
        $data = array(
            'rows' => $this->db->get()->result(),
            'status' => $status,
        );

        $this->load->view('template');
        $this->load->view('so_approval/list', $data);
        $this->load->view('footer');
    }

    public function detail($id = null)
    {
        $this->must_open();
        $row = $this->db->select('a.*, u.UsrNm request_name, au.UsrNm approval_name, c.cabang')
            ->from('trso_approval a')
            ->join('msuserid u', 'u.UsrANo=a.request_usr', 'LEFT')
            ->join('msuserid au', 'au.UsrANo=a.approval_usr', 'LEFT')
            ->join('cabang c', 'c.id=a.id_cabang', 'LEFT')
            ->where('a.id', $id)
            ->get()
            ->row();

        if (!$row || !in_array($row->approval_access, $this->allowed_access())) {
            redirect('so_approval', 'refresh');
        }

        $payload = json_decode($row->payload, TRUE);
        if (!is_array($payload)) {
            $payload = array();
        }

        $data = array(
            'row' => $row,
            'payload' => $payload,
        );

        $this->load->view('template');
        $this->load->view('so_approval/detail', $data);
        $this->load->view('footer');
    }

    public function approve()
    {
        $this->update_status('A');
    }

    public function reject()
    {
        $this->update_status('R');
    }

    private function update_status($status)
    {
        $this->must_open();
        $id = $this->input->post('id');
        $row = $this->db->where('id', $id)->get('trso_approval')->row();
        if (!$row || !in_array($row->approval_access, $this->allowed_access())) {
            redirect('so_approval', 'refresh');
        }

        if ($row->status != 'P') {
            redirect('so_approval/detail/'.$id, 'refresh');
        }

        $data = array(
            'status' => $status,
            'approval_usr' => $this->session->userdata('user_id'),
            'approval_time' => date('Y-m-d H:i:s'),
            'reject_reason' => $status == 'R' ? $this->input->post('reject_reason') : '',
        );
        $this->db->update('trso_approval', $data, array('id' => $id));
        $this->Log_model->log(($status == 'A' ? 'APPROVE' : 'REJECT').' OWNER SO APPROVAL #'.$id.' '.$row->approval_type);
        redirect('so_approval/detail/'.$id, 'refresh');
    }
}
