<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Cron extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        date_default_timezone_set('Asia/Jakarta');
        $sekarang = time();
        $siki = date('H:i', $sekarang);
        echo $siki;
    }
}