<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_boomerang extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Boomerang_model');
        $this->load->model('Templates_model');

        if (!$this->session->userdata('admin_logged_in')) {
            redirect('index.php/Login');
        }
    }

    public function index() {
        $data['boomerangs'] = $this->Boomerang_model->getAll();
        $data['page_title'] = 'Galeri Boomerang & Mentahan';
        $data['nav_active'] = 'boomerang';

        $this->load->view('templates/_header', $data);
        $this->load->view('boomerang/index', $data);
        $this->load->view('templates/_footer');
    }

    public function delete($id) {
        $this->Boomerang_model->delete($id);
        redirect('index.php/Admin_boomerang');
    }

    public function download_raw_zip($id) {
        $item = $this->Boomerang_model->getById($id);
        if (!$item || empty($item->raw_frames)) {
            redirect('index.php/Admin_boomerang');
            return;
        }

        $rawSlots = json_decode($item->raw_frames, true);
        if (!is_array($rawSlots) || empty($rawSlots)) {
            redirect('index.php/Admin_boomerang');
            return;
        }

        $zip = new ZipArchive();
        $zipName = 'boomerang-mentahan-' . ($item->template_slug ?: 'session') . '-' . $item->id . '.zip';
        $zipPath = FCPATH . 'uploads/' . $zipName;

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($rawSlots as $sIdx => $slotFrames) {
                if (is_array($slotFrames)) {
                    foreach ($slotFrames as $fIdx => $filename) {
                        $fullPath = FCPATH . 'uploads/boomerangs_raw/' . $filename;
                        if (file_exists($fullPath)) {
                            $zip->addFile($fullPath, 'slot-' . ($sIdx + 1) . '/' . $filename);
                        }
                    }
                }
            }
            $zip->close();

            if (file_exists($zipPath)) {
                header('Content-Type: application/zip');
                header('Content-Disposition: attachment; filename="' . $zipName . '"');
                header('Content-Length: ' . filesize($zipPath));
                readfile($zipPath);
                @unlink($zipPath);
                exit;
            }
        }

        redirect('index.php/Admin_boomerang');
    }
}
