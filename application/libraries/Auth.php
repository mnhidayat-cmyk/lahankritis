<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth {

    protected $ci;

    public function __construct()
    {
        $this->ci =& get_instance();
    }

    public function is_logged_in()
    {
        if($this->ci->session->userdata('is_logged_in')){
            return true;
        }

        $token = $this->ci->input->cookie('remember_token');
        if($token){
            $hashed = hash('sha256', $token);
            $user = $this->ci->db->get_where('users', ['remember_me_token' => $hashed])->row_array();
            if($user){
                $this->ci->session->set_userdata('is_logged_in', true);
                $this->ci->session->set_userdata('user', $user);
                return true;
            }
        }

        return false;
    }
}
