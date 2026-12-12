<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Boomerang_model extends CI_Model {

    private $table = 'boomerangs';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function getAll() {
        return $this->db->order_by('created_at', 'DESC')->get($this->table)->result();
    }

    public function getById($id) {
        return $this->db->where('id', (int) $id)->get($this->table)->row();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function delete($id) {
        $item = $this->getById($id);
        if ($item) {
            // Hapus file template boomerang jika ada
            if (!empty($item->boomerang_file)) {
                $path = FCPATH . 'uploads/boomerangs/' . $item->boomerang_file;
                if (file_exists($path)) {
                    @unlink($path);
                }
            }

            // Hapus file frame mentahan jika ada
            if (!empty($item->raw_frames)) {
                $rawSlots = json_decode($item->raw_frames, true);
                if (is_array($rawSlots)) {
                    foreach ($rawSlots as $slotFrames) {
                        if (is_array($slotFrames)) {
                            foreach ($slotFrames as $frameFile) {
                                if (is_string($frameFile)) {
                                    $framePath = FCPATH . 'uploads/boomerangs_raw/' . $frameFile;
                                    if (file_exists($framePath)) {
                                        @unlink($framePath);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $this->db->where('id', (int) $id)->delete($this->table);
        }
    }
}
