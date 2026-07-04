<?php
class User_cabang extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_cabang_model');
    }

    // 🔥 List cabang per user
    public function index($user_id = null)
    {
        if (!$user_id) {
            show_error("User ID tidak boleh kosong");
        }
        $data['user']   = $this->User_cabang_model->get_by_id($user_id);
        $data['list']   = $this->User_cabang_model->get_by_user($user_id);
        $data['cabang'] = $this->db->get('cabang')->result();

        $this->load->view('template');
        $this->load->view('user_cabang/index', $data);
        $this->load->view('footer');

    }

    // 🔥 Simpan cabang (replace all)
    public function save()
    {
        $user_id = $this->input->post('user_id');
        $cabang  = $this->input->post('cabang'); // array

        // Hapus semua dulu
        $this->User_cabang_model->delete_by_user($user_id);

        if (!empty($cabang)) {
            foreach ($cabang as $c) {
                $this->User_cabang_model->insert([
                    'user_id'   => $user_id,
                    'cabang_id' => $c
                ]);
            }
        }

        $this->session->set_flashdata('success', 'Akses cabang berhasil disimpan');
        redirect('user_cabang/index/'.$user_id);
    }

    // 🔥 Delete satu baris
    public function delete($id, $user_id)
    {
        $this->User_cabang_model->delete($id);
        redirect('user_cabang/index/'.$user_id);
    }
}
