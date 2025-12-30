<?php
class Provinces_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // get all provinces (Include count of cities)
    public function get_provinces()
    {
        $this->db->select('PROVINCES.ID, PROVINCES.NAME, PROVINCES.CODE, PROVINCES.SLUG, COUNT(CITIES.ID) AS CITY_COUNT', false);
        $this->db->from('PROVINCES');
        $this->db->join('CITIES', 'CITIES.PROVINCE_ID = PROVINCES.ID', 'left');
        $this->db->group_by('PROVINCES.ID, PROVINCES.NAME, PROVINCES.CODE, PROVINCES.SLUG');
        $this->db->order_by('PROVINCES.NAME', 'ASC');
        return $this->db->get()->result();
    }
    
    // get all cities
    public function get_cities($province_id = null)
    {
        $this->db->select('ID, NAME, SLUG, CODE');
        $this->db->from('CITIES');
        if ($province_id) {
            $this->db->where('PROVINCE_ID', $province_id);
        }
        $this->db->order_by('PROVINCE_ID', 'ASC');
        $this->db->order_by('NAME', 'ASC');
        return $this->db->get()->result();
    }

    // get province by id/slug/code (Include count of cities)
    public function get_province($key, $value)
    {
        $this->db->select('PROVINCES.ID, PROVINCES.NAME, PROVINCES.CODE, PROVINCES.SLUG, COUNT(CITIES.ID) AS CITY_COUNT', false);
        $this->db->from('PROVINCES');
        $this->db->join('CITIES', 'CITIES.PROVINCE_ID = PROVINCES.ID', 'left');
        $this->db->group_by('PROVINCES.ID, PROVINCES.NAME, PROVINCES.CODE, PROVINCES.SLUG');
        if ($key === 'id') {
            $this->db->where('PROVINCES.ID', $value);
        } else if ($key === 'code') {
            $this->db->where('PROVINCES.CODE', $value);
        } else {
            $this->db->where('PROVINCES.SLUG', $value);
        }
        return $this->db->get()->row();
    }

    // get city by id/slug/code
    public function get_city($key, $value)
    {
        $this->db->select('ID, NAME, SLUG');
        $this->db->from('CITIES');
        if ($key === 'id') {
            $this->db->where('ID', $value);
        } else if ($key === 'code') {
            $this->db->where('CODE', $value);
        } else {
            $this->db->where('SLUG', $value);
        }
        return $this->db->get()->row();
    }
}
