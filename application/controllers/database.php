<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

$active_group = 'linux';
$active_record = TRUE;

$db['linux'] = array(
	'dsn'	=> '',
	'hostname' => 'localhost',
	'username' => 'qhomepr_eks',
	'password' => 'lSXFW_Y!B*o_89',
	'database' => 'qhomepr_2024',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
);

$db['bbmi'] = array(
	'dsn'	=> '',
	'hostname' => 'localhost',
	'username' => 'qhomepr_eks',
	'password' => 'lSXFW_Y!B*o_89',
	'database' => 'qhomepr_bbmi',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'development'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
);

$db['old'] = array(
	'dsn'	=> '',
	'hostname' => '192.168.50.2',
	'username' => 'root',
	'password' => 'suksesmandiri96',
	'database' => 'qhomepro_data',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'development'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
);