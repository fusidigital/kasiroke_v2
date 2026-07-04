<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mail extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        if(cek_akses('cse')!='1'){ redirect('home','refresh'); };
        $q = $this->db->query("select * from kontak where email<>''")->result();
        $data = array(
            'kontak' => $q,
            'html' => $this->load->view("mail/mail_template",'', true),
        );
        $this->load->view("template");
        $this->load->view("mail/mail",$data);
        $this->load->view("footer");
    }

    public function get_date()
    {
        echo date("d/m/Y H:i:s");
    }

    public function ultah()
    {
        $q = $this->db->query("SELECT CsNm nama, CsEmail email, CsTglLhr, YEAR(NOW()) - LEFT(CsTglLhr,4) umur 
            FROM mscust WHERE CsEmail<>'' AND RIGHT(CsTglLhr,4)=DATE_FORMAT(NOW(), '%m%d')")->result();
        $data['kontak'] = $q;
        $data['last_send'] = $this->db->query("SELECT MAX(waktu) tgl FROM hissendemail_det")->row();
        $this->load->view("template");
        $this->load->view("mail/mail_ultah",$data);
        $this->load->view("footer");
    }

    public function send_mail()
    {
        $config = Array(
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.gmail.com',
            'smtp_port' =>  465,
            'smtp_user' => 'promobj@bjhomejogja.com',
            'smtp_pass' => 'SuksesMandiripromo18',
            'mailtype'  => 'html', 
            'charset'   => 'iso-8859-1'
        );
        
        $this->load->library('email', $config);
        $this->email->set_newline("\r\n");

        $this->email->from('promobj@bjhomejogja.com', "BJ Home Jogja");

        $e = $this->input->post("email",TRUE);
        $s = $this->input->post("subject",TRUE);
        $isi = $this->input->post("pesan");
        $i=0;

        $this->email->to($e); 
        $this->email->subject($s);
        //$this->email->set_mailtype("html");
        $isi = '<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8" />

    <title>BJ HOME Jogja</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

</head>

<body>
'.$isi.'</body>

</html>';
        $isi = str_replace(base_url(),"http://homemart.id/",$isi); 
        $this->email->message($isi); 
        $send = $this->email->send();
        if ($send==1) {
            echo $send;
            $this->save_his_det($s, $isi, "PROMO", $e, "SUKSES", NULL);
        } else {
            $ip = $this->input->ip_address();
            $error = $this->email->print_debugger();
            $this->db->query("INSERT INTO qapp_sr.error_log (time,ip,page,error_msg,fixed)
                VALUES (now(),
                '$ip',
                'mail',
                '$error','N')");
            echo $error;
        }
    }

    function upload_banner()
    {
        //getfilename
        $q = $this->db->query("select IFNULL(MAX(id_email),0)+1 id FROM hissendemail")->row();
        $nama_file = $_FILES['userfile']['name'];
        $ext = explode(".", $nama_file);
        $ext = $ext[count($ext)-1];
        $config['upload_path'] = 'upload/promo/';
        $config['allowed_types'] = '*';
        $config['file_name'] = 'mail_promo-'.$q->id.".".$ext;
        $config['max_size'] = '10000';
        $config['overwrite'] = 'true';
        $pesan = "";
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('userfile')) {
            echo "ERROR|".$this->upload->display_errors();
        } else {
            $upload_data = $this->upload->data();
            echo "OK|".site_url('upload/promo/mail_promo-'.$q->id.".".$ext);
        }
    }

    public function send_mail_ultah()
    {
        $config = Array(
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.gmail.com',
            'smtp_port' =>  465,
            'smtp_user' => 'promobj@bjhomejogja.com',
            'smtp_pass' => 'SuksesMandiripromo18',
            'mailtype'  => 'html', 
            'charset'   => 'iso-8859-1'
        );
        $this->load->library('email', $config);
        $this->email->set_newline("\r\n");

        $this->email->from('promobj@bjhomejogja.com', "BJ Home Jogja");

        $e = $this->input->post("email",TRUE);
        $nama = $this->input->post("nama",TRUE);
        $umur = $this->input->post("umur",TRUE);
        $s = $this->input->post("subject",TRUE);
        $isi = $this->load->view("mail/mailultah_template", '', TRUE);
        $i=0;

        $this->email->to($e); 
        $this->email->subject($s." ".$nama);
        $tmp_isi = $isi;
        $isi = str_replace("[NAMA_CUSTOMER]",$nama,$isi);
        $isi = str_replace("[UMUR]",$umur,$isi);
        $isi = str_replace(base_url(),"http://103.105.252.233/",$isi);

        $this->email->message($isi); 
        $send = $this->email->send();
        if ($send==1) {
            echo $send;
            $this->save_his_det($s, $tmp_isi, "ULTAH", $e, "SUKSES", NULL);
        } else {
            $error = $this->email->print_debugger();
            $this->save_his_det($s, $tmp_isi, "ULTAH", $e, "ERROR", $error);
            echo $error;
        }
    }

    private function save_his($subject, $pesan, $jenis)
    {
        $data = array(
            'subject' => $subject,
            'pesan' => $pesan,
            'waktu' => date('Y/m/d h:i:s'),
            'jenis' => $jenis,
        );
        $kondisi = array(
            'subject' => $subject,
            'pesan' => $pesan,
            'jenis' => $jenis,
        );
        $cek = $this->db->get_where("hissendemail",$kondisi);
        if($cek->num_rows()<=0){
            $this->db->insert("hissendemail",$data);
            return $this->db->insert_id();
        } else {
            $dt = $cek->row();
            return $dt->id_email;
        }
    }

    private function save_his_det($subject, $pesan, $jenis, $email, $status, $ket)
    {
        $id_email = $this->save_his($subject, $pesan, $jenis);
        $data = array(
            'id_email' => $id_email,
            'csemail' => $email,
            'waktu' => date('Y/m/d h:i:s'),
            'status' => $status,
            'ket' => $ket,
        );
        $this->db->insert("hissendemail_det",$data);
    }

    function tmp()
    {
        $this->load->view("mail/mailultah_template");
    }

    function tmp_broadcast()
    {
        $this->load->view("mail/mail_template");
    }


}

