<?php

 if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Setting extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        cek_session();
    }

    function index()
    {
        $byr = $this->db->get_where('mstpbyr',[
            'tbano' => getconfig('byrdefault')
        ])->row();
        $gd = $this->db->get_where('msgud',[
            'gdano' => getconfig('gddefault')
        ])->row();
        $data = array(
            'data'  => NULL,
            'gdkd'  => @$gd->GdKd,
            'gdnm'  => @$gd->GdNm,
            'byrkd'  => @$byr->TBKd,
            'byrnm'  => @$byr->TBKet,
            );
        $this->load->view('template');
        $this->load->view('setting/setting_list', $data);
        $this->load->view('footer');
    }

    function simpan()
    {
        foreach($_POST as $key => $value){
            $inp = $this->input->post($key);
            if ($inp!='') {
                $dt = $this->db->get_where('mssetprog',[
                    'setano' => $key
                ])->row();
                $this->db->query("REPLACE INTO mssetprog VALUE('$key','$inp','".@$dt->setket."')");
            }
        }
        echo 'OK';
    }
}   