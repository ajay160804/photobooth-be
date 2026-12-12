<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_event extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Event_model');
    }

    /** Halaman Pengaturan Event / Wedding Rental di Admin */
    public function index() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('index.php/Login');
        }

        $data['settings'] = $this->Event_model->get_settings();
        $data['page_title'] = 'Mode Event & Wedding Rental';
        $data['nav_active'] = 'event';

        $this->load->view('templates/_header', $data);
        $this->load->view('event/index', $data);
        $this->load->view('templates/_footer');
    }

    /** Simpan Pengaturan Event */
    public function save() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('index.php/Login');
        }

        if ($this->input->method() === 'post') {
            $update = [
                'is_active'      => $this->input->post('is_active') ? 1 : 0,
                'event_title'    => trim($this->input->post('event_title')),
                'event_subtitle' => trim($this->input->post('event_subtitle')),
                'watermark_text' => trim($this->input->post('watermark_text')),
                'bypass_payment' => $this->input->post('bypass_payment') ? 1 : 0,
            ];

            $this->Event_model->update_settings($update);
            $this->session->set_flashdata('success', 'Pengaturan Mode Event berhasil diperbarui!');
        }

        redirect('Admin_event');
    }

    /** Endpoint Publik untuk Kiosk Frontend memeriksa status event */
    public function api_current() {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        header('Content-Type: application/json');

        if ($this->input->method() === 'options') {
            exit;
        }

        $s = $this->Event_model->get_settings();
        echo json_encode([
            'status'         => 'ok',
            'is_active'      => (bool)$s->is_active,
            'event_title'    => $s->event_title,
            'event_subtitle' => $s->event_subtitle,
            'watermark_text' => $s->watermark_text,
            'bypass_payment' => (bool)$s->bypass_payment,
        ]);
    }
}
