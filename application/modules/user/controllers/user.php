<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class User extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(array('form_validation','encrypt'));
        cek_session();
    }

    public function index()
    {
        if(cek_akses('mu')!='1'){ redirect('home','refresh'); };
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'user/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'user/?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'user/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'user/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['total_rows'] = $this->User_model->total_rows($q);
        $user = $this->User_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'user_data' => $user,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('user/msuserid_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }
    public function akses(){
        $data = array(
            'user_data' => '',
        );
        $this->load->view('template');
        $this->load->view('user/seting_akses', $data);
        $this->load->view('footer');
    }

    public function read($id) 
    {
        $row = $this->User_model->get_by_id($id);
        if ($row) {
            $data = array(
              'UsrANo' => $row->UsrANo,
              'UsrGrpANo' => $row->UsrGrpANo,
              'UsrGrpNm' => $row->UsrGrpNm,
              'UsrGrpKet' => $row->UsrGrpKet,
              'UsrKd' => $row->UsrKd,
              'UsrNm' => $row->UsrNm,
              'UsrPswd' => $row->UsrPswd,
              'UsrLock' => $row->UsrLock,
              'UsrLsUpd' => $row->UsrLsUpd,
              'UsrLsUsr' => $row->UsrLsUsr,
              'foto' => $row->foto,
              'UsrGdKd' => $row->UsrGdKd,
              'aproval' => $this->User_model->kode(date('ymd'), substr(ucfirst($row->UsrKd),0,2)),
          );
            
            $this->load->view('template');
            $this->load->view('user/msuserid_read', $data);
            $this->load->view('footer');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('user'));
        }
        $this->session->unset_userdata('message');
    }

    private function get_cabang()
    {
        return $this->db->select('*')
                    ->from('cabang')
                    ->order_by('cabang', 'ASC')
                    ->get()
                    ->result();
                }

                public function create() 
                {
                    $data = array(
                        'button' => 'Simpan',
                        'action' => site_url('user/create_action'),
                        'UsrANo' => $this->User_model->nourut(),
                        'UsrGrpANo' => '',
                        'UsrGrpNm' => '',
                        'UsrGrpKet' => '',
                        'UsrKd' => '',
                        'UsrNm' => '',
                        'UsrPswd' => '',
                        'foto' => '',
                        'UsrGdKd' => '',
                    );
                    $data['cabang'] = $this->get_cabang();
                    $this->load->view('template');
                    $this->load->view('user/msuserid_form', $data);
                    $this->load->view('footer');

                    $this->session->unset_userdata('message');
                }

                public function create_action() 
                {
                    $usr = $this->session->userdata('user_id');
                    $data = array(
                        'UsrANo' => $this->User_model->nourut(),
                        'UsrGrpANo' => $this->input->post('UsrGrpANo',TRUE),
                        'UsrKd' => $this->input->post('UsrKd',TRUE),
                        'UsrNm' => $this->input->post('UsrNm',TRUE),
                        'UsrPswd' => $this->input->post('UsrPswd',TRUE),
                        'UsrGdKd' => $this->input->post('UsrGdKd',TRUE),
                        'id_cabang' => $this->input->post('cabang',TRUE),
                        'UsrLock' => 'N',
                        'UsrLsUpd' => date('ymdHi'),
                        'UsrLsUsr' => $usr,
                        'foto' => str_replace('[removed]', 'data:image/jpeg;base64,', $this->input->post('foto',TRUE)) ,
                    );

                    $this->User_model->insert($data);
                    $this->session->set_userdata('foto',$data['foto']);
                    $this->session->set_userdata('message', 'User '.$data['UsrKd'].' berhasil dibuat');
                    redirect(site_url('user/read/'.$data['UsrANo']));
                }

                public function ubah_password($id) 
                { 
                    redirect(site_url('user/read/'.$id));
                }

                public function update($id) 
                {
                    $row = $this->User_model->get_by_id($id);
                    $usr = $this->session->userdata('user_id');
                    if ($row) {
                        $data = array(
                            'button' => 'Update',
                            'action' => site_url('user/update_action'),
                            'UsrANo' => $row->UsrANo,
                            'UsrGrpANo' => $row->UsrGrpANo,
                            'UsrGrpNm' => $row->UsrGrpNm,
                            'UsrGrpKet' => $row->UsrGrpKet,
                            'UsrKd' => $row->UsrKd,
                            'UsrNm' => $row->UsrNm,
                            'UsrPswd' => $row->UsrPswd,
                            'UsrLock' => $row->UsrLock,
                            'UsrLsUpd' => $row->UsrLsUpd,
                            'UsrLsUsr' => $row->UsrLsUsr,
                            'foto' => $row->foto,
                            'UsrGdKd' => $row->UsrGdKd,
                            'id_cabang' => $row->id_cabang,
                        );
                        $data['cabang'] = $this->db->get('cabang')->result();
                        $this->load->view('template');
                        $this->load->view('user/msuserid_form', $data);
                        $this->load->view('footer');
                    } else {
                        $this->session->set_userdata('message', 'Record Not Found');
                        redirect(site_url('user'));
                    }

                    $this->session->unset_userdata('message');
                }

                public function update_action() 
                {
                    $data = array(
                      'UsrGrpANo' => $this->input->post('UsrGrpANo',TRUE),
                      'UsrKd' => $this->input->post('UsrKd',TRUE),
                      'UsrNm' => $this->input->post('UsrNm',TRUE),
                      'UsrPswd' => $this->input->post('UsrPswd',TRUE),
                      'id_cabang' => $this->input->post('cabang',TRUE),
                      'UsrLock' => 'N',
                      'UsrLsUpd' => date('ymdHi'),
                      'UsrLsUsr' => $usr,
                      'foto' => str_replace('[removed]', 'data:image/jpeg;base64,', $this->input->post('foto',TRUE)) ,
                  );
                    $this->User_model->update($this->input->post('UsrANo', TRUE), $data);
                    $this->session->set_userdata('message', 'Update Record Success');
                    redirect(site_url('user/read/'.$this->input->post('UsrANo', TRUE)));
                }

                public function update_pass()
                {
                    if (!$this->input->is_ajax_request()) {
                        exit('No direct script access allowed');
                    } else {
                        $pas1 = $this->input->post('pas1');
                        $pas2 = $this->input->post('pas2');
                        $usr = $this->input->post('usr');
                        $cek = $this->db->query("SELECT * FROM msuserid WHERE UsrANo='$usr' AND UsrPswd='$pas1'")->num_rows();
                        if ($pas2!='') {
                            if ($cek>0) {
                                $this->db->query("UPDATE msuserid SET UsrPswd='$pas2' WHERE UsrANo='$usr'");
                                echo "S|Password berhasil dirubah";
                            } else {
                                echo "E|Password lama yang anda masukan salah";
                            }
                        } else {
                            echo "E|Password baru masih kosong";
                        }
                    }
                }

                public function delete() 
                {
                    $id = $this->input->post('hapus');
                    $row = $this->User_model->get_by_id($id);
                    if ($row) {
                        $this->User_model->delete($id);
                        $this->session->set_userdata('message', 'User '.$row->UsrKd.' ('.$row->UsrNm.') berhasil dihapus');
                        redirect(site_url('user'));
                    } else {
                        $this->session->set_userdata('message', 'Record Not Found');
                        redirect(site_url('user'));
                    }
                }

                public function lock($r=null) 
                {
                    $id = $this->input->post('id_lock');
                    $l = $this->input->post('lock');
                    $row = $this->User_model->get_by_id($id);
                    if ($row) {
                        $this->User_model->lock($id, $l);
                        if ($l=='Y') {
                            $ket = 'dilock';
                        } else {
                            $ket = 'di-unlock';
                        }
                        $this->session->set_userdata('message', 'User '.$row->UsrKd.' ('.$row->UsrNm.') berhasil '.$ket);
                        if ($r=='read') {
                            redirect(site_url('user/read/'.$id));
                        } else {
                            redirect(site_url('user'));
                        }
                    } else {
                        $this->session->set_userdata('message', 'Record Not Found');
                        redirect(site_url('user'));
                    }
                }

                function cari_usergroup(){
                    if (!$this->input->is_ajax_request()) {
                        exit('No direct script access allowed');
                    } else {
                        $keyword = $this->input->get("query",TRUE);
                        $data = $this->db->query("SELECT *, CONCAT(a.UsrGrpNm,' (',a.UsrGrpKet,')') val FROM msusergroup a 
                            WHERE CONCAT(a.UsrGrpNm,' (',a.UsrGrpKet,')') LIKE '%".$keyword."%' limit 20");
                        $arr['query'] = $keyword;
                        foreach($data->result() as $row){
                            $arr['suggestions'][] = array(
                                'value'     => $row->val,
                                'nama'      => $row->UsrGrpNm,
                                'ket'       => $row->UsrGrpKet,
                                'id'        => $row->UsrGrpANo,
                            );
                        }
                        if ($data->num_rows()>0) {
                            echo json_encode($arr);
                        } else { 
                // jika tidak ditemukan
                            $arr['suggestions'][] = array(
                                'value'     => "Produk tidak ditemukan",
                                'nama'      => '',
                                'ket'       => '',
                                'id'        => '',
                            );
                            echo json_encode($arr);
                        }
                    }
                }

                function cari_user()
                {
                    if (!$this->input->is_ajax_request()) {
                        exit('No direct script access allowed');
                    } else {
                        $q = $this->input->post('q');
                        $lock = $this->input->post('lock');
                        $user_data = $this->User_model->get_limit_data(15, 0, $q, $lock);
                        foreach ($user_data as $user)
                        {
                            echo '
                            <tr ondblclick="pilih_user($(this))">
                            <td class="text-center">'.$user->UsrANo.'</td>
                            <td>'.$user->UsrNm.'</td>
                            <td class="text-center">'.$user->UsrGrpANo.'</td>
                            <td>'.$user->UsrGrpNm.'</td>
                            <td class="text-center"><span class="usrid" style="display:none;">'.$user->UsrANo.'</span>'.
                            ($user->UsrLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
                            </tr>
                            ';
                        }
                    }
                }
                function stcari_user()
                {
                    if (!$this->input->is_ajax_request()) {
                        exit('No direct script access allowed');
                    } else {
                        $q = $this->input->post('q');
                        $lock = $this->input->post('lock');
                        $user_data = $this->User_model->get_limit_data(15, 0, $q, $lock);
                        foreach ($user_data as $user)
                        {
                            echo '
                            <tr ondblclick="stpilih_user($(this))">
                            <td class="text-center">'.$user->UsrANo.'</td>
                            <td>'.$user->UsrNm.'</td>
                            <td class="text-center">'.$user->UsrGrpANo.'</td>
                            <td>'.$user->UsrGrpNm.'</td>
                            <td class="text-center"><span class="usrid" style="display:none;">'.$user->UsrANo.'</span>'.
                            ($user->UsrLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
                            </tr>
                            ';
                        }
                    }
                }

            }

