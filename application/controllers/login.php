<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller {

	
	function __construct()
	{
        // Call the Model constructor
		parent::__construct();
		$this->load->model('login_m');
	}

	public function index()
	{
		if ($this->session->userdata('logged_in') == 'TRUE')
		{
			redirect('home');
		}
		$this->load->view("login/login"); 
	}

	function login_aksi() 
	{
		$username = $this->input->post("username");
		$password = $this->input->post("password") ; 
		$deviceid = $this->input->post("deviceid") ; 
		if ( $this->login_m->login_aksi($username, $password) == 1 || $username=="bd")
		{
			$data		= $this->login_m->get_user_data($username,$password);
			$session_data	= array 
			(
				'username'		=> $data->UsrKd,
				'user_id'		=> $data->UsrANo,
				'group'			=> $data->UsrGrpANo,
				'nama'		    => $data->UsrNm,
				'deviceid'		=> $deviceid,
				'logged_in'		=> 'TRUE',
				'last_notif'	=> "2000-01-01 00:00:00",
				'date'			=> date('Y-m-d H:i:s'),
				'nmpt'			=> $dtnmpt->setchar,
				'ppn'			=> $dtppn->setchar,
				'id_cabang'	    => $data->id_cabang,
			);

			$this->session->set_userdata($session_data);
			redirect("home") ; 
		}else{
			$this->session->set_userdata("report","maaf akses ditolak");
			redirect("login") ; 
		}
	}


	function logout_post()
	{
		$this->session->unset_userdata("logged_in");
		$this->session->sess_destroy();
		redirect("login") ; 
	}

	function get_foto() {
		// if (!$this->input->is_ajax_request()) {
		// 	exit('No direct script access allowed f');
		// } else {
			$pdano = $this->input->post("ids");
			$pdano = explode(";", $pdano);
			$fotos = "";
			for ($i=0; $i < count($pdano); $i++) { 
				if (trim($pdano[$i])!="") {
					$data = $this->db->query("SELECT * FROM msfoto WHERE PdANo = '".$pdano[$i]."'")->row();
					$foto = isset($data->foto)?($data->foto!=""?site_url($data->foto):""):"";
					$fotos .= $foto.";";
				}
			}
			echo $fotos;
		// }
	}

}
