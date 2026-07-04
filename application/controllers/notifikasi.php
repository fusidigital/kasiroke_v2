<?php

 if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Notifikasi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        cek_session();
    }

    function cek_notif()
    {
        if (!$this->input->is_ajax_request()) 
            exit('No direct script access allowed');

        $ln = $this->session->userdata('last_notif');
        $dt1 = new DateTime($ln==""?"2000-01-01 00:00:00":$ln);
        $dt2 = new DateTime(date('Y-m-d H:i:s'));
        $interval = $dt1->diff($dt2);
        $json = [];
        if ($interval->format('%i') >= getconfig('notif_expired')) {
            if (cek_akses('ntfbl')) {
                $data['pesan'] = $this->cek_bl30h();
                $data['url'] = site_url('blrefbm/expired');
                $json[] = $data;
            }
            if (cek_akses('ntfso')) {
                $data['pesan'] = $this->cek_soumurp();
                $data['url'] = site_url('so/jatuhtempo');
                $json[] = $data;
            }
            if(cek_akses('mdnotif')){
                $data['pesan'] = $this->cek_mdnotif();
                $data['url'] = site_url('rp');
                $json[] = $data;
            }
            $this->session->set_userdata('last_notif',date('Y-m-d H:i:s'));
        }
        echo json_encode($json);

    }

    function cek_mdnotif(){
        $q= $this->db->query("SELECT RPANo from trrp where RPAppUsr=''")->result();
        $i=0;
        if(count($q)>0){
            $pesan = "RP Dengan Nomor ";
            foreach ($q as $row) {
                if ($i++ < 5) {
                    $pesan .= "<b>".$row->RPANo."</b>, ";
                }
            }
            $pesan = substr($pesan, 0, strlen($pesan)-2);
            $pesan .= " dan ".count($q)." RP Lainnya belum diaprove";
            return $pesan;
        }
        return '';
    }

    function cek_soumurp()
    {
        if (!$this->input->is_ajax_request()) 
            exit('No direct script access allowed');

        $q = $this->db->query("SELECT a.SOANo, IFNULL(DATEDIFF(NOW(),DATE(a.SOTglFnlz)),0) umur, ROUND(a.SOValue-a.SOTotByr) sis
            FROM trso a
            WHERE a.SOTgl != '' AND a.SOTglFnlz != ''
            AND ROUND(a.SOValue-a.SOTotByr)>0
            ORDER BY umur DESC")->result();

        $i = 0;
        if (count($q)>0) {
            $pesan = "SO Dengan Nomor ";
            foreach ($q as $row) {
                if ($i++ < 5) {
                    $pesan .= "<b>".$row->SOANo."</b>, ";
                }
            }
            $pesan = substr($pesan, 0, strlen($pesan)-2);
            $pesan .= " dan ".count($q)." SO Lainnya sudah lebih dari 30 Hari belum dilunasi";
            return $pesan;
        }
        return '';
    }

    function cek_bl30h()
    {
        if (!$this->input->is_ajax_request()) 
            exit('No direct script access allowed');

        $q = $this->db->query("SELECT a.BLANo, DATE(a.BLTgl) tgl, a.BLTgl, DATEDIFF(NOW(),DATE(a.BLTgl)) hari FROM trbl a
            LEFT JOIN detkb b ON b.DKBRefNo=a.BLANo and b.DKBJnsRef=a.BLJnsRef
            WHERE b.KBANo IS NULL AND DATEDIFF(NOW(),DATE(a.BLTgl))>=30
            AND a.BLJnsRef='B'
            ORDER BY hari DESC")->result();

        $i = 0;
        if (count($q)>0) {
            $pesan = "BL Dengan Nomor ";
            foreach ($q as $row) {
                if ($i++ < 5) {
                    $pesan .= "<b>".$row->BLANo."</b>, ";
                }
            }
            $pesan = substr($pesan, 0, strlen($pesan)-2);
            $pesan .= " dan ".count($q)." BL ref BM Lainnya sudah lebih dari 30 Hari tidak diproses ke kontrabon";
            return $pesan;
        }
        return '';
    }

    private function send_email($to='', $subject='', $content='')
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
        $this->email->from('promobj@bjhomejogja.com', "Qhomemart");
        $this->email->to($to); 
        $this->email->subject($subject);

        $content = '<!DOCTYPE html>
        <html>
        <head>
        <meta charset="utf-8" />
        <title>QHOMEMART BJ HOME Jogja</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        </head>
        <body>
        '.$content.'</body>
        </html>';
        $this->email->message($content); 
        $send = $this->email->send();
        return $send==1?$send:$this->email->print_debugger();
    }
}   
