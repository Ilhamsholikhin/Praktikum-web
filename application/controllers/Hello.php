<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hello extends CI_Controller
{
    public function index()
    {
        echo "Hello, Perkenalkan saya NPM 2310010145";
    }

    public function hello_nim_kalian()
    {
        $this->load->model('Hello_model');
        $data = $this->Hello_model->hello_nim();
        echo $data;
    }

    public function hello_view()
    {
        $this->load->view('hello_view');
    }

    public function hello_mvc()
    {
        $this->load->model('Hello_model');
        $data['mvc'] = $this->Hello_model->hello_mvc();
        $this->load->view('hello_view', $data);
    }
}
