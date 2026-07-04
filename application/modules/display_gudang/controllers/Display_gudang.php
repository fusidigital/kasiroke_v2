<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Display_gudang extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function index()
    {
        $this->load->view('display_gudang/index');
    }

    public function data()
    {
        $limit = (int) $this->input->get('limit');
        if ($limit <= 0) {
            $limit = 100;
        }

        $data = $this->db
            ->select('d.*, p.PdNm, f.*, d.PdANo AS kode_produk')
            ->from('detsq d')
            ->join('msprod p', 'p.PdANo = d.PdANo', 'left')
            ->join('msfoto f', 'f.PdANo = d.PdANo', 'left')
            ->limit($limit)
            ->get()
            ->result();

        foreach ($data as $row) {
            $foto = $this->ambil_foto_produk($row);

            if ($foto == '') {
                $row->foto_url = site_url('assets/images/no_photo_produk.png');
            } elseif (preg_match('/^https?:\/\//i', $foto)) {
                $row->foto_url = $foto;
            } else {
                $row->foto_url = site_url($foto);
            }
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status' => true,
                'data' => $data,
                'generated_at' => date('Y-m-d H:i:s')
            )));
    }

    private function ambil_foto_produk($row)
    {
        $prioritas = array(
            'foto', 'Foto', 'msfoto', 'MsFoto',
            'PdFoto', 'PdFoto1', 'PdFoto2', 'PdFoto3',
            'gambar', 'Gambar', 'image', 'Image',
            'img', 'Img', 'file', 'File',
            'path', 'Path', 'url', 'Url'
        );

        foreach ($prioritas as $field) {
            if (isset($row->$field) && trim($row->$field) != '') {
                return trim($row->$field);
            }
        }

        foreach ($row as $field => $value) {
            if ($value === null || trim($value) == '') {
                continue;
            }

            if (preg_match('/(foto|photo|gambar|image|img|file|path|url)/i', $field)) {
                return trim($value);
            }
        }

        return '';
    }
}
