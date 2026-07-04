<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Setjuoto extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Mssetjuoto_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        if(cek_akses('sjt')!='1'){ redirect('home','refresh'); };
        $data = array(
            'AD1' => $this->Mssetjuoto_model->get_by_id('AD1')->AcPKd,
            'AD1nm' => $this->Mssetjuoto_model->get_by_id('AD1')->AcPNm,
            'AD2' => $this->Mssetjuoto_model->get_by_id('AD2')->AcPKd,
            'AD2nm' => $this->Mssetjuoto_model->get_by_id('AD2')->AcPNm,
            'AK1' => $this->Mssetjuoto_model->get_by_id('AK1')->AcPKd,
            'AK1nm' => $this->Mssetjuoto_model->get_by_id('AK1')->AcPNm,
            'AK2' => $this->Mssetjuoto_model->get_by_id('AK2')->AcPKd,
            'AK2nm' => $this->Mssetjuoto_model->get_by_id('AK2')->AcPNm,
            'AK3' => $this->Mssetjuoto_model->get_by_id('AK3')->AcPKd,
            'AK3nm' => $this->Mssetjuoto_model->get_by_id('AK3')->AcPNm,
            'AK4' => @$this->Mssetjuoto_model->get_by_id('AK4')->AcPKd,
            'AK4nm' => @$this->Mssetjuoto_model->get_by_id('AK4')->AcPNm,
            'BD1' => $this->Mssetjuoto_model->get_by_id('BD1')->AcPKd,
            'BD1nm' => $this->Mssetjuoto_model->get_by_id('BD1')->AcPNm,
            'BD2' => $this->Mssetjuoto_model->get_by_id('BD2')->AcPKd,
            'BD2nm' => $this->Mssetjuoto_model->get_by_id('BD2')->AcPNm,
            'BD3' => @$this->Mssetjuoto_model->get_by_id('BD3')->AcPKd,
            'BD3nm' => @$this->Mssetjuoto_model->get_by_id('BD3')->AcPNm,
            'BK1' => $this->Mssetjuoto_model->get_by_id('BK1')->AcPKd,
            'BK1nm' => $this->Mssetjuoto_model->get_by_id('BK1')->AcPNm,
            'BK2' => $this->Mssetjuoto_model->get_by_id('BK2')->AcPKd,
            'BK2nm' => $this->Mssetjuoto_model->get_by_id('BK2')->AcPNm,
            'CD1' => $this->Mssetjuoto_model->get_by_id('CD1')->AcPKd,
            'CD1nm' => $this->Mssetjuoto_model->get_by_id('CD1')->AcPNm,
            'CD2' => $this->Mssetjuoto_model->get_by_id('CD2')->AcPKd,
            'CD2nm' => $this->Mssetjuoto_model->get_by_id('CD2')->AcPNm,
            'CK1' => $this->Mssetjuoto_model->get_by_id('CK1')->AcPKd,
            'CK1nm' => $this->Mssetjuoto_model->get_by_id('CK1')->AcPNm,
            'CK2' => $this->Mssetjuoto_model->get_by_id('CK2')->AcPKd,
            'CK2nm' => $this->Mssetjuoto_model->get_by_id('CK2')->AcPNm,
            'CK3' => $this->Mssetjuoto_model->get_by_id('CK3')->AcPKd,
            'CK3nm' => $this->Mssetjuoto_model->get_by_id('CK3')->AcPNm,
            'CK4' => $this->Mssetjuoto_model->get_by_id('CK4')->AcPKd,
            'CK4nm' => $this->Mssetjuoto_model->get_by_id('CK4')->AcPNm,
            'CK5' => @$this->Mssetjuoto_model->get_by_id('CK5')->AcPKd,
            'CK5nm' => @$this->Mssetjuoto_model->get_by_id('CK5')->AcPNm,
            'DK3' => $this->Mssetjuoto_model->get_by_id('DK3')->AcPKd,
            'DK3nm' => $this->Mssetjuoto_model->get_by_id('DK3')->AcPNm,
            'DD1' => $this->Mssetjuoto_model->get_by_id('DD1')->AcPKd,
            'DD1nm' => $this->Mssetjuoto_model->get_by_id('DD1')->AcPNm,
            'DD2' => $this->Mssetjuoto_model->get_by_id('DD2')->AcPKd,
            'DD2nm' => $this->Mssetjuoto_model->get_by_id('DD2')->AcPNm,
            'DK1' => $this->Mssetjuoto_model->get_by_id('DK1')->AcPKd,
            'DK1nm' => $this->Mssetjuoto_model->get_by_id('DK1')->AcPNm,
            'DK2' => $this->Mssetjuoto_model->get_by_id('DK2')->AcPKd,
            'DK2nm' => $this->Mssetjuoto_model->get_by_id('DK2')->AcPNm,
            'ED1' => $this->Mssetjuoto_model->get_by_id('ED1')->AcPKd,
            'ED1nm' => $this->Mssetjuoto_model->get_by_id('ED1')->AcPNm,
            'ED2' => @$this->Mssetjuoto_model->get_by_id('ED2')->AcPKd,
            'ED2nm' => @$this->Mssetjuoto_model->get_by_id('ED2')->AcPNm,
            'EK1' => $this->Mssetjuoto_model->get_by_id('EK1')->AcPKd,
            'EK1nm' => $this->Mssetjuoto_model->get_by_id('EK1')->AcPNm,
            'FD1' => $this->Mssetjuoto_model->get_by_id('FD1')->AcPKd,
            'FD1nm' => $this->Mssetjuoto_model->get_by_id('FD1')->AcPNm,
            'FD2' => $this->Mssetjuoto_model->get_by_id('FD2')->AcPKd,
            'FD2nm' => $this->Mssetjuoto_model->get_by_id('FD2')->AcPNm,
            'FD3' => $this->Mssetjuoto_model->get_by_id('FD3')->AcPKd,
            'FD3nm' => $this->Mssetjuoto_model->get_by_id('FD3')->AcPNm,
            'FK1' => $this->Mssetjuoto_model->get_by_id('FK1')->AcPKd,
            'FK1nm' => $this->Mssetjuoto_model->get_by_id('FK1')->AcPNm,
            'FK2' => $this->Mssetjuoto_model->get_by_id('FK2')->AcPKd,
            'FK2nm' => $this->Mssetjuoto_model->get_by_id('FK2')->AcPNm,
            'GD1' => $this->Mssetjuoto_model->get_by_id('GD1')->AcPKd,
            'GD1nm' => $this->Mssetjuoto_model->get_by_id('GD1')->AcPNm,
            'GD2' => $this->Mssetjuoto_model->get_by_id('GD2')->AcPKd,
            'GD2nm' => $this->Mssetjuoto_model->get_by_id('GD2')->AcPNm,
            'GK1' => $this->Mssetjuoto_model->get_by_id('GK1')->AcPKd,
            'GK1nm' => $this->Mssetjuoto_model->get_by_id('GK1')->AcPNm,
            'GK2' => $this->Mssetjuoto_model->get_by_id('GK2')->AcPKd,
            'GK2nm' => $this->Mssetjuoto_model->get_by_id('GK2')->AcPNm,
            'GK3' => $this->Mssetjuoto_model->get_by_id('GK3')->AcPKd,
            'GK3nm' => $this->Mssetjuoto_model->get_by_id('GK3')->AcPNm,
            'GK4' => $this->Mssetjuoto_model->get_by_id('GK4')->AcPKd,
            'GK4nm' => $this->Mssetjuoto_model->get_by_id('GK4')->AcPNm,
            'HD1' => $this->Mssetjuoto_model->get_by_id('HD1')->AcPKd,
            'HD1nm' => $this->Mssetjuoto_model->get_by_id('HD1')->AcPNm,
            'HD2' => $this->Mssetjuoto_model->get_by_id('HD2')->AcPKd,
            'HD2nm' => $this->Mssetjuoto_model->get_by_id('HD2')->AcPNm,
            'HK1' => $this->Mssetjuoto_model->get_by_id('HK1')->AcPKd,
            'HK1nm' => $this->Mssetjuoto_model->get_by_id('HK1')->AcPNm,
            'HK2' => $this->Mssetjuoto_model->get_by_id('HK2')->AcPKd,
            'HK2nm' => $this->Mssetjuoto_model->get_by_id('HK2')->AcPNm,
            'HK3' => @$this->Mssetjuoto_model->get_by_id('HK3')->AcPKd,
            'HK3nm' => @$this->Mssetjuoto_model->get_by_id('HK3')->AcPNm,
            'ID1' => $this->Mssetjuoto_model->get_by_id('ID1')->AcPKd,
            'ID1nm' => $this->Mssetjuoto_model->get_by_id('ID1')->AcPNm,
            'IK1' => $this->Mssetjuoto_model->get_by_id('IK1')->AcPKd,
            'IK1nm' => $this->Mssetjuoto_model->get_by_id('IK1')->AcPNm,
            'JD1' => $this->Mssetjuoto_model->get_by_id('JD1')->AcPKd,
            'JD1nm' => $this->Mssetjuoto_model->get_by_id('JD1')->AcPNm,
            'JD2' => $this->Mssetjuoto_model->get_by_id('JD2')->AcPKd,
            'JD2nm' => $this->Mssetjuoto_model->get_by_id('JD2')->AcPNm,
            'JD3' => @$this->Mssetjuoto_model->get_by_id('JD3')->AcPKd,
            'JD3nm' => @$this->Mssetjuoto_model->get_by_id('JD3')->AcPNm,
            'JK1' => $this->Mssetjuoto_model->get_by_id('JK1')->AcPKd,
            'JK1nm' => $this->Mssetjuoto_model->get_by_id('JK1')->AcPNm,
            'JK2' => $this->Mssetjuoto_model->get_by_id('JK2')->AcPKd,
            'JK2nm' => $this->Mssetjuoto_model->get_by_id('JK2')->AcPNm,
            'KD1' => $this->Mssetjuoto_model->get_by_id('KD1')->AcPKd,
            'KD1nm' => $this->Mssetjuoto_model->get_by_id('KD1')->AcPNm,
            'KD2' => $this->Mssetjuoto_model->get_by_id('KD2')->AcPKd,
            'KD2nm' => $this->Mssetjuoto_model->get_by_id('KD2')->AcPNm,
            'KK1' => $this->Mssetjuoto_model->get_by_id('KK1')->AcPKd,
            'KK1nm' => $this->Mssetjuoto_model->get_by_id('KK1')->AcPNm,
            'KK2' => $this->Mssetjuoto_model->get_by_id('KK2')->AcPKd,
            'KK2nm' => $this->Mssetjuoto_model->get_by_id('KK2')->AcPNm,
            'KK3' => $this->Mssetjuoto_model->get_by_id('KK3')->AcPKd,
            'KK3nm' => $this->Mssetjuoto_model->get_by_id('KK3')->AcPNm,
            'KK4' => $this->Mssetjuoto_model->get_by_id('KK4')->AcPKd,
            'KK4nm' => $this->Mssetjuoto_model->get_by_id('KK4')->AcPNm,
            'LD1' => $this->Mssetjuoto_model->get_by_id('LD1')->AcPKd,
            'LD1nm' => $this->Mssetjuoto_model->get_by_id('LD1')->AcPNm,
            'LD2' => $this->Mssetjuoto_model->get_by_id('LD2')->AcPKd,
            'LD2nm' => $this->Mssetjuoto_model->get_by_id('LD2')->AcPNm,
            'LK1' => $this->Mssetjuoto_model->get_by_id('LK1')->AcPKd,
            'LK1nm' => $this->Mssetjuoto_model->get_by_id('LK1')->AcPNm,
            'LK2' => $this->Mssetjuoto_model->get_by_id('LK2')->AcPKd,
            'LK2nm' => $this->Mssetjuoto_model->get_by_id('LK2')->AcPNm,
            'LK3' => @$this->Mssetjuoto_model->get_by_id('LK3')->AcPKd,
            'LK3nm' => @$this->Mssetjuoto_model->get_by_id('LK3')->AcPNm,
            'LRJ' => $this->Mssetjuoto_model->get_by_id('LRJ')->AcPKd,
            'LRJnm' => $this->Mssetjuoto_model->get_by_id('LRJ')->AcPNm,
            'LRT' => $this->Mssetjuoto_model->get_by_id('LRT')->AcPKd,
            'LRTnm' => $this->Mssetjuoto_model->get_by_id('LRT')->AcPNm,
            'MD1' => $this->Mssetjuoto_model->get_by_id('MD1')->AcPKd,
            'MD1nm' => $this->Mssetjuoto_model->get_by_id('MD1')->AcPNm,
            'MK1' => $this->Mssetjuoto_model->get_by_id('MK1')->AcPKd,
            'MK1nm' => $this->Mssetjuoto_model->get_by_id('MK1')->AcPNm,
            'ND1' => $this->Mssetjuoto_model->get_by_id('ND1')->AcPKd,
            'ND1nm' => $this->Mssetjuoto_model->get_by_id('ND1')->AcPNm,
            'ND2' => $this->Mssetjuoto_model->get_by_id('ND2')->AcPKd,
            'ND2nm' => $this->Mssetjuoto_model->get_by_id('ND2')->AcPNm,
            'ND3' => @$this->Mssetjuoto_model->get_by_id('ND3')->AcPKd,
            'ND3nm' => @$this->Mssetjuoto_model->get_by_id('ND3')->AcPNm,
            'NK1' => $this->Mssetjuoto_model->get_by_id('NK1')->AcPKd,
            'NK1nm' => $this->Mssetjuoto_model->get_by_id('NK1')->AcPNm,
            'NK2' => $this->Mssetjuoto_model->get_by_id('NK2')->AcPKd,
            'NK2nm' => $this->Mssetjuoto_model->get_by_id('NK2')->AcPNm,
            'OD1' => $this->Mssetjuoto_model->get_by_id('OD1')->AcPKd,
            'OD1nm' => $this->Mssetjuoto_model->get_by_id('OD1')->AcPNm,
            'OD2' => $this->Mssetjuoto_model->get_by_id('OD2')->AcPKd,
            'OD2nm' => $this->Mssetjuoto_model->get_by_id('OD2')->AcPNm,
            'OD3' => @$this->Mssetjuoto_model->get_by_id('OD3')->AcPKd,
            'OD3nm' => @$this->Mssetjuoto_model->get_by_id('OD3')->AcPNm,
            'OK1' => $this->Mssetjuoto_model->get_by_id('OK1')->AcPKd,
            'OK1nm' => $this->Mssetjuoto_model->get_by_id('OK1')->AcPNm,
            'OK2' => $this->Mssetjuoto_model->get_by_id('OK2')->AcPKd,
            'OK2nm' => $this->Mssetjuoto_model->get_by_id('OK2')->AcPNm,
            'PD1' => $this->Mssetjuoto_model->get_by_id('PD1')->AcPKd,
            'PD1nm' => $this->Mssetjuoto_model->get_by_id('PD1')->AcPNm,
            'PD2' => $this->Mssetjuoto_model->get_by_id('PD2')->AcPKd,
            'PD2nm' => $this->Mssetjuoto_model->get_by_id('PD2')->AcPNm,
            'PK1' => $this->Mssetjuoto_model->get_by_id('PK1')->AcPKd,
            'PK1nm' => $this->Mssetjuoto_model->get_by_id('PK1')->AcPNm,
            'PK2' => $this->Mssetjuoto_model->get_by_id('PK2')->AcPKd,
            'PK2nm' => $this->Mssetjuoto_model->get_by_id('PK2')->AcPNm,
            'PD3' => $this->Mssetjuoto_model->get_by_id('PD3')->AcPKd,
            'PD3nm' => $this->Mssetjuoto_model->get_by_id('PD3')->AcPNm,
            'QD1' => $this->Mssetjuoto_model->get_by_id('QD1')->AcPKd,
            'QD1nm' => $this->Mssetjuoto_model->get_by_id('QD1')->AcPNm,
            'QD2' => $this->Mssetjuoto_model->get_by_id('QD2')->AcPKd,
            'QD2nm' => $this->Mssetjuoto_model->get_by_id('QD2')->AcPNm,
            'QD3' => $this->Mssetjuoto_model->get_by_id('QD3')->AcPKd,
            'QD3nm' => $this->Mssetjuoto_model->get_by_id('QD3')->AcPNm,
            'QK1' => $this->Mssetjuoto_model->get_by_id('QK1')->AcPKd,
            'QK1nm' => $this->Mssetjuoto_model->get_by_id('QK1')->AcPNm,
            'QK2' => $this->Mssetjuoto_model->get_by_id('QK2')->AcPKd,
            'QK2nm' => $this->Mssetjuoto_model->get_by_id('QK2')->AcPNm,
            'RD1' => $this->Mssetjuoto_model->get_by_id('RD1')->AcPKd,
            'RD1nm' => $this->Mssetjuoto_model->get_by_id('RD1')->AcPNm,
            'RD2' => $this->Mssetjuoto_model->get_by_id('RD2')->AcPKd,
            'RD2nm' => $this->Mssetjuoto_model->get_by_id('RD2')->AcPNm,
            'RK1' => $this->Mssetjuoto_model->get_by_id('RK1')->AcPKd,
            'RK1nm' => $this->Mssetjuoto_model->get_by_id('RK1')->AcPNm,
            'RK2' => $this->Mssetjuoto_model->get_by_id('RK2')->AcPKd,
            'RK2nm' => $this->Mssetjuoto_model->get_by_id('RK2')->AcPNm,
            'RK3' => $this->Mssetjuoto_model->get_by_id('RK3')->AcPKd,
            'RK3nm' => $this->Mssetjuoto_model->get_by_id('RK3')->AcPNm,
            'SD1' => $this->Mssetjuoto_model->get_by_id('SD1')->AcPKd,
            'SD1nm' => $this->Mssetjuoto_model->get_by_id('SD1')->AcPNm,
            'SD2' => $this->Mssetjuoto_model->get_by_id('SD2')->AcPKd,
            'SD2nm' => $this->Mssetjuoto_model->get_by_id('SD2')->AcPNm,
            'SK1' => $this->Mssetjuoto_model->get_by_id('SK1')->AcPKd,
            'SK1nm' => $this->Mssetjuoto_model->get_by_id('SK1')->AcPNm,
            'TD1' => $this->Mssetjuoto_model->get_by_id('TD1')->AcPKd,
            'TD1nm' => $this->Mssetjuoto_model->get_by_id('TD1')->AcPNm,
            'TD2' => $this->Mssetjuoto_model->get_by_id('TD2')->AcPKd,
            'TD2nm' => $this->Mssetjuoto_model->get_by_id('TD2')->AcPNm,
            'TD3' => $this->Mssetjuoto_model->get_by_id('TD3')->AcPKd,
            'TD3nm' => $this->Mssetjuoto_model->get_by_id('TD3')->AcPNm,
            'TD4' => $this->Mssetjuoto_model->get_by_id('TD4')->AcPKd,
            'TD4nm' => $this->Mssetjuoto_model->get_by_id('TD4')->AcPNm,
            'TK1' => $this->Mssetjuoto_model->get_by_id('TK1')->AcPKd,
            'TK1nm' => $this->Mssetjuoto_model->get_by_id('TK1')->AcPNm,
            'TK2' => $this->Mssetjuoto_model->get_by_id('TK2')->AcPKd,
            'TK2nm' => $this->Mssetjuoto_model->get_by_id('TK2')->AcPNm,
            'TK3' => $this->Mssetjuoto_model->get_by_id('TK3')->AcPKd,
            'TK3nm' => $this->Mssetjuoto_model->get_by_id('TK3')->AcPNm,
            'TK4' => $this->Mssetjuoto_model->get_by_id('TK4')->AcPKd,
            'TK4nm' => $this->Mssetjuoto_model->get_by_id('TK4')->AcPNm,
            'UD1' => $this->Mssetjuoto_model->get_by_id('UD1')->AcPKd,
            'UD1nm' => $this->Mssetjuoto_model->get_by_id('UD1')->AcPNm,
            'UD2' => $this->Mssetjuoto_model->get_by_id('UD2')->AcPKd,
            'UD2nm' => $this->Mssetjuoto_model->get_by_id('UD2')->AcPNm,
            'UK1' => $this->Mssetjuoto_model->get_by_id('UK1')->AcPKd,
            'UK1nm' => $this->Mssetjuoto_model->get_by_id('UK1')->AcPNm,
            'UK2' => $this->Mssetjuoto_model->get_by_id('UK2')->AcPKd,
            'UK2nm' => $this->Mssetjuoto_model->get_by_id('UK2')->AcPNm,
            'VD1' => $this->Mssetjuoto_model->get_by_id('VD1')->AcPKd,
            'VD1nm' => $this->Mssetjuoto_model->get_by_id('VD1')->AcPNm,
            'VD2' => $this->Mssetjuoto_model->get_by_id('VD2')->AcPKd,
            'VD2nm' => $this->Mssetjuoto_model->get_by_id('VD2')->AcPNm,
            'VK1' => $this->Mssetjuoto_model->get_by_id('VK1')->AcPKd,
            'VK1nm' => $this->Mssetjuoto_model->get_by_id('VK1')->AcPNm,
            'VK2' => $this->Mssetjuoto_model->get_by_id('VK2')->AcPKd,
            'VK2nm' => $this->Mssetjuoto_model->get_by_id('VK2')->AcPNm,
            // so k
        );
$this->load->view('template');
$this->load->view('setjuoto/mssetjuoto_list', $data);
$this->load->view('footer');
}

public function read($id) 
{
    $row = $this->Mssetjuoto_model->get_by_id($id);
    if ($row) {
        $data = array(
          'SJoTrans' => $row->SJoTrans,
          'AcPKd' => $row->AcPKd,
      );

        $this->load->view('template');
        $this->load->view('setjuoto/mssetjuoto_read', $data);
        $this->load->view('footer');
    } else {
        $this->session->set_userdata('message', 'Record Not Found');
        redirect(site_url('setjuoto'));
    }
}

private function saveACC($id='', $val='')
{
    $data = array('SJoTrans' => $id, 'AcPKd' => $val);
    $this->db->insert("mssetjuoto",$data);
}

public function create_action() 
{
    $this->db->trans_start();
    //delete all
    $this->db->query("DELETE FROM mssetjuoto");
    //laba rugi
    $this->saveACC('AD1', $this->input->post('AD1'));
    $this->saveACC('AD2', $this->input->post('AD2'));
    $this->saveACC('AK1', $this->input->post('AK1'));
    $this->saveACC('AK2', $this->input->post('AK2'));
    $this->saveACC('AK3', $this->input->post('AK3'));
    $this->saveACC('AK4', $this->input->post('AK4'));
    $this->saveACC('BD1', $this->input->post('BD1'));
    $this->saveACC('BD2', $this->input->post('BD2'));
    $this->saveACC('BD3', $this->input->post('BD3'));
    $this->saveACC('BK1', $this->input->post('BK1'));
    $this->saveACC('BK2', $this->input->post('BK2'));
    $this->saveACC('CD1', $this->input->post('CD1'));
    $this->saveACC('CD2', $this->input->post('CD2'));
    $this->saveACC('CK1', $this->input->post('CK1'));
    $this->saveACC('CK2', $this->input->post('CK2'));
    $this->saveACC('CK3', $this->input->post('CK3'));
    $this->saveACC('CK4', $this->input->post('CK4'));
    $this->saveACC('CK5', $this->input->post('CK5'));
    $this->saveACC('DK3', $this->input->post('DK3'));
    $this->saveACC('DD1', $this->input->post('DD1'));
    $this->saveACC('DD2', $this->input->post('DD2'));
    $this->saveACC('DK1', $this->input->post('DK1'));
    $this->saveACC('DK2', $this->input->post('DK2'));
    $this->saveACC('ED1', $this->input->post('ED1'));
    $this->saveACC('ED2', $this->input->post('ED2'));
    $this->saveACC('EK1', $this->input->post('EK1'));
    $this->saveACC('FD1', $this->input->post('FD1'));
    $this->saveACC('FD2', $this->input->post('FD2'));
    $this->saveACC('FD3', $this->input->post('FD3'));
    $this->saveACC('FK1', $this->input->post('FK1'));
    $this->saveACC('FK2', $this->input->post('FK2'));
    $this->saveACC('GD1', $this->input->post('GD1'));
    $this->saveACC('GD2', $this->input->post('GD2'));
    $this->saveACC('GK1', $this->input->post('GK1'));
    $this->saveACC('GK2', $this->input->post('GK2'));
    $this->saveACC('GK3', $this->input->post('GK3'));
    $this->saveACC('GK4', $this->input->post('GK4'));
    $this->saveACC('HD1', $this->input->post('HD1'));
    $this->saveACC('HD2', $this->input->post('HD2'));
    $this->saveACC('HK1', $this->input->post('HK1'));
    $this->saveACC('HK2', $this->input->post('HK2'));
    $this->saveACC('HK3', $this->input->post('HK3'));
    $this->saveACC('ID1', $this->input->post('ID1'));
    $this->saveACC('IK1', $this->input->post('IK1'));
    $this->saveACC('JD1', $this->input->post('JD1'));
    $this->saveACC('JD2', $this->input->post('JD2'));
    $this->saveACC('JD3', $this->input->post('JD3'));
    $this->saveACC('JK1', $this->input->post('JK1'));
    $this->saveACC('JK2', $this->input->post('JK2'));
    $this->saveACC('KD1', $this->input->post('KD1'));
    $this->saveACC('KD2', $this->input->post('KD2'));
    $this->saveACC('KK1', $this->input->post('KK1'));
    $this->saveACC('KK2', $this->input->post('KK2'));
    $this->saveACC('KK3', $this->input->post('KK3'));
    $this->saveACC('KK4', $this->input->post('KK4'));
    $this->saveACC('LD1', $this->input->post('LD1'));
    $this->saveACC('LD2', $this->input->post('LD2'));
    $this->saveACC('LK1', $this->input->post('LK1'));
    $this->saveACC('LK2', $this->input->post('LK2'));
    $this->saveACC('LK3', $this->input->post('LK3'));
    $this->saveACC('LRJ', $this->input->post('LRJ'));
    $this->saveACC('LRT', $this->input->post('LRT'));
    $this->saveACC('MD1', $this->input->post('MD1'));
    $this->saveACC('MK1', $this->input->post('MK1'));
    $this->saveACC('ND1', $this->input->post('ND1'));
    $this->saveACC('ND2', $this->input->post('ND2'));
    $this->saveACC('ND3', $this->input->post('ND3'));
    $this->saveACC('NK1', $this->input->post('NK1'));
    $this->saveACC('NK2', $this->input->post('NK2'));
    $this->saveACC('OD1', $this->input->post('OD1'));
    $this->saveACC('OD2', $this->input->post('OD2'));
    $this->saveACC('OD3', $this->input->post('OD3'));
    $this->saveACC('OK1', $this->input->post('OK1'));
    $this->saveACC('OK2', $this->input->post('OK2'));
    $this->saveACC('PD1', $this->input->post('PD1'));
    $this->saveACC('PD2', $this->input->post('PD2'));
    $this->saveACC('PK1', $this->input->post('PK1'));
    $this->saveACC('PK2', $this->input->post('PK2'));
    $this->saveACC('PD3', $this->input->post('PD3'));
    $this->saveACC('QD1', $this->input->post('QD1'));
    $this->saveACC('QD2', $this->input->post('QD2'));
    $this->saveACC('QD3', $this->input->post('QD3'));
    $this->saveACC('QK1', $this->input->post('QK1'));
    $this->saveACC('QK2', $this->input->post('QK2'));
    $this->saveACC('RD1', $this->input->post('RD1'));
    $this->saveACC('RD2', $this->input->post('RD2'));
    $this->saveACC('RK1', $this->input->post('RK1'));
    $this->saveACC('RK2', $this->input->post('RK2'));
    $this->saveACC('RK3', $this->input->post('RK3'));
    $this->saveACC('SD1', $this->input->post('SD1'));
    $this->saveACC('SD2', $this->input->post('SD2'));
    $this->saveACC('SK1', $this->input->post('SK1'));
    $this->saveACC('TD1', $this->input->post('TD1'));
    $this->saveACC('TD2', $this->input->post('TD2'));
    $this->saveACC('TD3', $this->input->post('TD3'));
    $this->saveACC('TD4', $this->input->post('TD4'));
    $this->saveACC('TK1', $this->input->post('TK1'));
    $this->saveACC('TK2', $this->input->post('TK2'));
    $this->saveACC('TK3', $this->input->post('TK3'));
    $this->saveACC('TK4', $this->input->post('TK4'));
    $this->saveACC('UD1', $this->input->post('UD1'));
    $this->saveACC('UD2', $this->input->post('UD2'));
    $this->saveACC('UK1', $this->input->post('UK1'));
    $this->saveACC('UK2', $this->input->post('UK2'));
    $this->saveACC('VD1', $this->input->post('VD1'));
    $this->saveACC('VD2', $this->input->post('VD2'));
    $this->saveACC('VK1', $this->input->post('VK1'));
    $this->saveACC('VK2', $this->input->post('VK2'));

    echo "simpan";
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE)
    {
        echo "ERROR: ".$this->db->_error_message();
    }
}

}

