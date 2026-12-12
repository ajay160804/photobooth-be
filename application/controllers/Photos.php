<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Photos extends CI_Controller {

    public $drive_debug = null;
    private $drive_folder_url = null;

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

       public function save() {
    set_time_limit(300);

    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');

    if ($this->input->method() === 'options') {
        return;
    }

    $raw = json_decode(file_get_contents('php://input'), true);

    if (empty($raw['image']) || empty($raw['template_slug'])) {
        echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
        return;
    }

    $base64 = explode(',', $raw['image'])[1] ?? $raw['image'];
    $imageData = base64_decode($base64);

    $filename = $raw['template_slug'] . '-' . time() . '-' . uniqid() . '.png';
    $path = FCPATH . 'uploads/photos/' . $filename;

    if (!is_dir(FCPATH . 'uploads/photos/')) {
        mkdir(FCPATH . 'uploads/photos/', 0777, true);
    }

    file_put_contents($path, $imageData);

    $this->db->insert('photos', [
        'filename'      => $filename,
        'template_slug' => $raw['template_slug'],
    ]);

    $nama = strtolower(trim($raw['customer_name'] ?? ''));
    $nama = trim(preg_replace('/[^a-z0-9]+/', '-', $nama), '-');
    $nama = substr($nama, 0, 20) ?: 'tamu';

    $stamp      = pathinfo($filename, PATHINFO_FILENAME);
    $folderName = $nama . '-' . date('Ymd-His') . '-' . substr(uniqid(), -4);

    $driveUrl  = $this->upload_to_drive($path, $nama . '-hasil.png', $folderName);
    $folderUrl = $this->drive_folder_url;
    $mainDebug = $this->drive_debug;

    $rawCount = 0;
    if (!empty($raw['raw_photos']) && is_array($raw['raw_photos'])) {
        $rawDir = FCPATH . 'uploads/photos_raw/';
        if (!is_dir($rawDir)) {
            mkdir($rawDir, 0777, true);
        }
        foreach (array_slice($raw['raw_photos'], 0, 12) as $i => $p) {
            if (!is_string($p) || strpos($p, 'data:image/') !== 0) continue;
            $bin = base64_decode(explode(',', $p)[1] ?? '');
            if (!$bin) continue;

            $rawName = $stamp . '-mentah-' . ($i + 1) . '.jpg';
            file_put_contents($rawDir . $rawName, $bin);
           if ($this->upload_to_drive($rawDir . $rawName, $nama . '-mentah-' . ($i + 1) . '.jpg', $folderName)) {
                $rawCount++;
            }
        }
    }

    if ($driveUrl && preg_match('~/d/([^/]+)~', $driveUrl, $m)) {
        $driveUrl = 'https://drive.google.com/uc?export=download&id=' . $m[1];
    }

    // Simpan data boomerang jika disertakan
    $boomerangSaved = false;
    if (!empty($raw['boomerang_gif']) || !empty($raw['boomerang_video']) || !empty($raw['boomerang_bursts'])) {
        $boomerangFilename = null;

        if (!empty($raw['boomerang_gif'])) {
            $b64Gif = explode(',', $raw['boomerang_gif'])[1] ?? $raw['boomerang_gif'];
            $gifData = base64_decode($b64Gif);
            if ($gifData) {
                $boomerangFilename = $raw['template_slug'] . '-boomerang-' . time() . '-' . uniqid() . '.gif';
                $gifPath = FCPATH . 'uploads/boomerangs/' . $boomerangFilename;
                if (!is_dir(FCPATH . 'uploads/boomerangs/')) {
                    @mkdir(FCPATH . 'uploads/boomerangs/', 0777, true);
                }
                file_put_contents($gifPath, $gifData);

                // Upload Boomerang GIF HD langsung ke folder Google Drive bersama foto hasil & mentah!
                $this->upload_to_drive($gifPath, $nama . '-boomerang.gif', $folderName);
            }
        }

        // Simpan & upload juga file video MP4 jika dikirimkan oleh frontend
        if (!empty($raw['boomerang_video'])) {
            $b64Vid = explode(',', $raw['boomerang_video'])[1] ?? $raw['boomerang_video'];
            $vidData = base64_decode($b64Vid);
            if ($vidData) {
                $vidFilename = $raw['template_slug'] . '-boomerang-' . time() . '-' . uniqid() . '.mp4';
                $vidPath = FCPATH . 'uploads/boomerangs/' . $vidFilename;
                if (!is_dir(FCPATH . 'uploads/boomerangs/')) {
                    @mkdir(FCPATH . 'uploads/boomerangs/', 0777, true);
                }
                file_put_contents($vidPath, $vidData);

                // Upload Boomerang Video MP4 ke Google Drive untuk kemudahan share ke IG Story / WA
                $this->upload_to_drive($vidPath, $nama . '-boomerang.mp4', $folderName);
            }
        }

        $savedRawFrames = [];
        if (!empty($raw['boomerang_bursts']) && is_array($raw['boomerang_bursts'])) {
            $rawBurstDir = FCPATH . 'uploads/boomerangs_raw/';
            if (!is_dir($rawBurstDir)) {
                @mkdir($rawBurstDir, 0777, true);
            }

            foreach ($raw['boomerang_bursts'] as $sIdx => $slotFrames) {
                $savedRawFrames[$sIdx] = [];
                if (is_array($slotFrames)) {
                    foreach ($slotFrames as $fIdx => $frameDataUrl) {
                        if (!is_string($frameDataUrl) || strpos($frameDataUrl, 'data:image/') !== 0) continue;
                        $frameBin = base64_decode(explode(',', $frameDataUrl)[1] ?? '');
                        if (!$frameBin) continue;

                        $frameName = $stamp . '-slot' . ($sIdx + 1) . '-f' . ($fIdx + 1) . '.jpg';
                        file_put_contents($rawBurstDir . $frameName, $frameBin);
                        $savedRawFrames[$sIdx][] = $frameName;
                    }
                }
            }
        }

        $this->db->insert('boomerangs', [
            'customer_name'  => $raw['customer_name'] ?? null,
            'template_slug'  => $raw['template_slug'],
            'boomerang_file' => $boomerangFilename,
            'raw_frames'     => json_encode($savedRawFrames),
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
        $boomerangSaved = true;
    }

    echo json_encode([
        'status'          => true,
        'filename'        => $filename,
        'drive_url'       => $driveUrl,
        'folder_url'      => $folderUrl,
        'raw_uploaded'    => $rawCount,
        'boomerang_saved' => $boomerangSaved,
        'drive_debug'     => $mainDebug,
    ]);
}

public function save_boomerang() {
    set_time_limit(300);

    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');

    if ($this->input->method() === 'options') {
        return;
    }

    $raw = json_decode(file_get_contents('php://input'), true);

    if (empty($raw['template_slug'])) {
        echo json_encode(['status' => false, 'message' => 'Template slug diperlukan']);
        return;
    }

    $stamp = $raw['template_slug'] . '-' . time() . '-' . uniqid();
    $boomerangFilename = null;

    if (!empty($raw['boomerang_gif'])) {
        $b64Gif = explode(',', $raw['boomerang_gif'])[1] ?? $raw['boomerang_gif'];
        $gifData = base64_decode($b64Gif);
        if ($gifData) {
            $boomerangFilename = $stamp . '.gif';
            $gifPath = FCPATH . 'uploads/boomerangs/' . $boomerangFilename;
            if (!is_dir(FCPATH . 'uploads/boomerangs/')) {
                @mkdir(FCPATH . 'uploads/boomerangs/', 0777, true);
            }
            file_put_contents($gifPath, $gifData);
        }
    }

    $savedRawFrames = [];
    if (!empty($raw['boomerang_bursts']) && is_array($raw['boomerang_bursts'])) {
        $rawBurstDir = FCPATH . 'uploads/boomerangs_raw/';
        if (!is_dir($rawBurstDir)) {
            @mkdir($rawBurstDir, 0777, true);
        }

        foreach ($raw['boomerang_bursts'] as $sIdx => $slotFrames) {
            $savedRawFrames[$sIdx] = [];
            if (is_array($slotFrames)) {
                foreach ($slotFrames as $fIdx => $frameDataUrl) {
                    if (!is_string($frameDataUrl) || strpos($frameDataUrl, 'data:image/') !== 0) continue;
                    $frameBin = base64_decode(explode(',', $frameDataUrl)[1] ?? '');
                    if (!$frameBin) continue;

                    $frameName = $stamp . '-slot' . ($sIdx + 1) . '-f' . ($fIdx + 1) . '.jpg';
                    file_put_contents($rawBurstDir . $frameName, $frameBin);
                    $savedRawFrames[$sIdx][] = $frameName;
                }
            }
        }
    }

    $this->db->insert('boomerangs', [
        'customer_name'  => $raw['customer_name'] ?? null,
        'template_slug'  => $raw['template_slug'],
        'boomerang_file' => $boomerangFilename,
        'raw_frames'     => json_encode($savedRawFrames),
        'created_at'     => date('Y-m-d H:i:s'),
    ]);

    echo json_encode([
        'status'         => true,
        'id'             => $this->db->insert_id(),
        'boomerang_file' => $boomerangFilename,
        'raw_count'      => count($savedRawFrames),
    ]);
}
    public function gallery() {
        $data['photos'] = $this->db->order_by('created_at', 'DESC')->get('photos')->result();
        $this->load->view('templates/_header');
        $this->load->view('gallery', $data);
        $this->load->view('templates/_footer');
    }
    
    public function delete($id) {
        $photo = $this->db->where('id', $id)->get('photos')->row();
        if ($photo) {
            $path = FCPATH . 'uploads/photos/' . $photo->filename;
            if (file_exists($path)) unlink($path);
            $this->db->where('id', $id)->delete('photos');
        }
        redirect('index.php/Photos/');
    }

        private function make_drive_jpeg($path)
    {
        if (!function_exists('imagecreatefromstring')) return null;

        $img = @imagecreatefromstring(file_get_contents($path));
        if (!$img) return null;

        // Kecilkan kalau sisi terpanjang lebih dari 2000 px
        $w = imagesx($img);
        $h = imagesy($img);
        $max = 2000;
        if (max($w, $h) > $max) {
            $ratio  = $max / max($w, $h);
            $scaled = imagescale($img, (int)round($w * $ratio), (int)round($h * $ratio));
            imagedestroy($img);
            $img = $scaled;
            $w = imagesx($img);
            $h = imagesy($img);
        }

        // Latar putih supaya bagian transparan tidak jadi hitam di JPEG
        $bg = imagecreatetruecolor($w, $h);
        imagefill($bg, 0, 0, imagecolorallocate($bg, 255, 255, 255));
        imagecopy($bg, $img, 0, 0, 0, 0, $w, $h);
        imagedestroy($img);

        ob_start();
        imagejpeg($bg, null, 95);
        $data = ob_get_clean();
        imagedestroy($bg);

        return $data;
    }

    private function upload_to_drive($path, $filename, $folder = null)
    {
        $url = $this->config->item('gdrive_url');
        if (!$url || !file_exists($path)) return null;

        $this->drive_folder_url = null;

        $isGif = (bool) preg_match('/\.gif$/i', $filename);
        $isMp4 = (bool) preg_match('/\.(mp4|webm)$/i', $filename);
        $isJpg = (bool) preg_match('/\.jpe?g$/i', $filename);

        if ($isGif) {
            $binary = file_get_contents($path);
            $name   = $filename;
            $mime   = 'image/gif';
        } elseif ($isMp4) {
            $binary = file_get_contents($path);
            $name   = preg_replace('/\.webm$/i', '.mp4', $filename);
            $mime   = 'video/mp4';
        } elseif ($isJpg) {
            $binary = file_get_contents($path);
            $name   = $filename;
            $mime   = 'image/jpeg';
        } else {
            $jpeg  = $this->make_drive_jpeg($path);
            if ($jpeg !== null) {
                $binary = $jpeg;
                $name   = preg_replace('/\.png$/i', '.jpg', $filename);
                $mime   = 'image/jpeg';
            } else {
                $binary = file_get_contents($path);
                $name   = $filename;
                $mime   = 'image/png';
            }
        }

            $body = json_encode([
                'secret'   => $this->config->item('gdrive_secret'),
                'filename' => $name,
                'mime'     => $mime,
                'folder'   => $folder,
                'image'    => base64_encode($binary),
            ]);

            $driveUrl = null;
            for ($try = 0; $try < 2; $try++) {
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_POST           => true,
                    CURLOPT_POSTFIELDS     => $body,
                    CURLOPT_HTTPHEADER     => ['Content-Type: text/plain'],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_CONNECTTIMEOUT => 15,
                    CURLOPT_TIMEOUT        => 60,
                ]);
                $res = curl_exec($ch);

                $this->drive_debug = [
                    'try'        => $try + 1,
                    'curl_error' => curl_error($ch),
                    'http'       => curl_getinfo($ch, CURLINFO_HTTP_CODE),
                    'body'       => substr((string)$res, 0, 300),
                ];

                if ($res === false) {
                    log_message('error', 'Drive upload: ' . curl_error($ch));
                }
                curl_close($ch);

                $json = $res ? json_decode($res, true) : null;
                if (!empty($json['url'])) {
                    $driveUrl = $json['url'];
                    if (!empty($json['folder_url'])) {
                        $this->drive_folder_url = $json['folder_url'];
                    }
                    break;
                }
            }

            return $driveUrl;
        }

}