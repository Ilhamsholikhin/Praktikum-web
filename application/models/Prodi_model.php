<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi_model extends CI_Model
{
    public function lihatData()
    {
        return $this->db->get('prodi')->result();
    }
}
