<?php
/**
 * Configurations for phpMyAdmin
 */

$i = 0;
$i++;

/* Authentication type */
$cfg['Servers'][$i]['auth_type'] = 'cookie';
$cfg['Servers'][$i]['user'] = 'root';
$cfg['Servers'][$i]['password'] = '';
$cfg['Servers'][$i]['Extension'] = 'mysqli';
$cfg['Servers'][$i]['AllowNoPassword'] = true;

/* Enkripsi Cookie (Wajib diisi karakter acak bebas bebas) */
$cfg['blowfish_secret'] = '7b8cb2e13a2ec057f5569012074443b2'; 

/* Default language */
$cfg['DefaultLang'] = 'en';
?>