<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hello_model extends CI_Model
{
    public function hello_nim()
    {
        return "Hello, Perkenalkan saya NPM 2310010145";
    }

    public function hello_mvc()
    {
        return "Ini menggunakan MVC buatan NPM 2310010145";
    }
}
