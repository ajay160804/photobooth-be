<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_settings() {
        $row = $this->db->where('id', 1)->get('event_settings')->row();
        if (!$row) {
            $default = [
                'id'             => 1,
                'is_active'      => 0,
                'event_title'    => 'The Wedding of Sarah & Kevin',
                'event_subtitle' => '26 November 2026 · Grand Ballroom',
                'watermark_text' => 'Sarah & Kevin Wedding ❤️ 2026',
                'bypass_payment' => 1
            ];
            $this->db->insert('event_settings', $default);
            return (object)$default;
        }
        return $row;
    }

    public function update_settings($data) {
        return $this->db->where('id', 1)->update('event_settings', $data);
    }
}
