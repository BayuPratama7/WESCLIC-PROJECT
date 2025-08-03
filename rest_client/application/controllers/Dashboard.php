<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'html'));
        $this->load->library('session');
        
        // Cek session admin
        if ($this->session->userdata('status') !== 'login') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $this->dashboard();
    }

    public function dashboard()
    {
        $username = $this->session->userdata('username');
        $nama = $this->session->userdata('nama');
        
        // Ambil statistik dasar
        $stats = $this->get_stats();
        
        echo "<!DOCTYPE html>";
        echo "<html><head><title>Dashboard Admin - E-Voting HIMSI</title>";
        echo "<meta charset='utf-8'>";
        echo "<style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
                .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #007bff, #0056b3); color: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; }
                .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0; }
                .stat-card { background: #fff; padding: 20px; border-radius: 8px; border-left: 4px solid #007bff; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
                .stat-card h3 { margin: 0 0 10px 0; color: #333; }
                .stat-card .number { font-size: 32px; font-weight: bold; color: #007bff; }
                .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0; }
                .menu-item { background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 20px; text-align: center; border-radius: 10px; text-decoration: none; display: block; transition: transform 0.3s; }
                .menu-item:hover { transform: translateY(-5px); color: white; text-decoration: none; }
                .menu-item .icon { font-size: 40px; display: block; margin-bottom: 10px; }
                .logout-btn { background: #dc3545; color: white; padding: 12px 24px; border: none; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 20px; }
              </style>";
        echo "</head><body>";
        
        echo "<div class='container'>";
        echo "<div class='header'>";
        echo "<h1>🔐 Dashboard Admin E-Voting HIMSI</h1>";
        echo "<p>Selamat datang, <strong>" . $nama . "</strong> (" . $username . ")</p>";
        echo "</div>";
        
        echo "<div class='stats'>";
        echo "<div class='stat-card'><h3>📊 Total Calon</h3><div class='number'>" . $stats['total_calon'] . "</div></div>";
        echo "<div class='stat-card'><h3>👥 Total Pemilih</h3><div class='number'>" . $stats['total_pemilih'] . "</div></div>";
        echo "<div class='stat-card'><h3>✅ Sudah Memilih</h3><div class='number'>" . $stats['sudah_memilih'] . "</div></div>";
        echo "<div class='stat-card'><h3>⏳ Belum Memilih</h3><div class='number'>" . $stats['belum_memilih'] . "</div></div>";
        echo "</div>";
        
        echo "<h2>Menu Administrasi</h2>";
        echo "<div class='menu-grid'>";
        echo "<a href='" . site_url('dashboard/hasil') . "' class='menu-item'>";
        echo "<span class='icon'>📊</span><strong>Hasil Voting</strong><br>Lihat hasil real-time</a>";
        
        echo "<a href='" . site_url('dashboard/calon') . "' class='menu-item'>";
        echo "<span class='icon'>👥</span><strong>Kelola Calon</strong><br>Tambah/Edit kandidat</a>";
        
        echo "<a href='" . site_url('dashboard/pemilih') . "' class='menu-item'>";
        echo "<span class='icon'>🗳️</span><strong>Kelola Pemilih</strong><br>Daftar pemilih</a>";
        
        echo "<a href='" . site_url('dashboard/statistik') . "' class='menu-item'>";
        echo "<span class='icon'>📈</span><strong>Statistik</strong><br>Analisis voting</a>";
        echo "</div>";
        
        echo "<hr style='margin: 40px 0;'>";
        echo "<a href='" . site_url('auth/logout') . "' class='logout-btn'>🚪 Logout Admin</a>";
        echo "</div>";
        echo "</body></html>";
    }

    public function hasil()
    {
        echo "<!DOCTYPE html>";
        echo "<html><head><title>Hasil Voting - Admin</title>";
        echo "<meta charset='utf-8'>";
        echo "<style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
                .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
                th { background: #007bff; color: white; }
                .back-btn { background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
              </style>";
        echo "</head><body>";
        
        echo "<div class='container'>";
        echo "<h1>📊 Hasil Voting E-Voting HIMSI</h1>";
        
        // Ambil data hasil dari API
        $hasil_data = $this->get_hasil_voting();
        
        if (!empty($hasil_data)) {
            echo "<table>";
            echo "<tr><th>No</th><th>Nama Calon</th><th>Jumlah Suara</th><th>Persentase</th></tr>";
            
            $total_suara = array_sum(array_column($hasil_data, 'jumlah_suara'));
            $no = 1;
            
            foreach ($hasil_data as $calon) {
                $persentase = $total_suara > 0 ? round(($calon['jumlah_suara'] / $total_suara) * 100, 2) : 0;
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . (isset($calon['nama']) ? $calon['nama'] : 'N/A') . "</td>";
                echo "<td>" . (isset($calon['jumlah_suara']) ? $calon['jumlah_suara'] : 0) . "</td>";
                echo "<td>" . $persentase . "%</td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "<p><strong>📈 Total Suara Masuk:</strong> " . $total_suara . "</p>";
        } else {
            echo "<div style='background: #fff3cd; padding: 20px; border-radius: 5px; color: #856404;'>";
            echo "<h3>ℹ️ Belum Ada Data Voting</h3>";
            echo "<p>Belum ada pemilih yang melakukan voting atau data belum tersedia.</p>";
            echo "</div>";
        }
        
        echo "<p><a href='" . site_url('dashboard/dashboard') . "' class='back-btn'>← Kembali ke Dashboard</a></p>";
        echo "</div></body></html>";
    }

    public function calon()
    {
        echo "<!DOCTYPE html>";
        echo "<html><head><title>Kelola Calon - Admin</title></head><body>";
        echo "<h1>👥 Kelola Calon</h1>";
        echo "<p>Fitur kelola calon sedang dalam pengembangan.</p>";
        echo "<p><a href='" . site_url('dashboard/dashboard') . "'>← Kembali ke Dashboard</a></p>";
        echo "</body></html>";
    }

    public function pemilih()
    {
        echo "<!DOCTYPE html>";
        echo "<html><head><title>Kelola Pemilih - Admin</title></head><body>";
        echo "<h1>🗳️ Kelola Pemilih</h1>";
        echo "<p>Fitur kelola pemilih sedang dalam pengembangan.</p>";
        echo "<p><a href='" . site_url('dashboard/dashboard') . "'>← Kembali ke Dashboard</a></p>";
        echo "</body></html>";
    }

    public function statistik()
    {
        echo "<!DOCTYPE html>";
        echo "<html><head><title>Statistik - Admin</title></head><body>";
        echo "<h1>📈 Statistik Voting</h1>";
        echo "<p>Fitur statistik sedang dalam pengembangan.</p>";
        echo "<p><a href='" . site_url('dashboard/dashboard') . "'>← Kembali ke Dashboard</a></p>";
        echo "</body></html>";
    }

    private function get_stats()
    {
        $stats = array(
            'total_calon' => 0,
            'total_pemilih' => 0,
            'sudah_memilih' => 0,
            'belum_memilih' => 0
        );

        // Get calon count
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:8001/index.php/api/calon');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        curl_close($ch);

        if ($response) {
            $result = json_decode($response, true);
            if (isset($result['data'])) {
                $stats['total_calon'] = count($result['data']);
            }
        }

        // Get pemilih count
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:8001/index.php/api/pemilih');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        curl_close($ch);

        if ($response) {
            $result = json_decode($response, true);
            if (isset($result['data'])) {
                $stats['total_pemilih'] = count($result['data']);
                
                // Hitung yang sudah memilih
                foreach ($result['data'] as $pemilih) {
                    if (isset($pemilih['status_memilih']) && $pemilih['status_memilih'] == '1') {
                        $stats['sudah_memilih']++;
                    }
                }
                $stats['belum_memilih'] = $stats['total_pemilih'] - $stats['sudah_memilih'];
            }
        }

        return $stats;
    }

    private function get_hasil_voting()
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:8001/index.php/api/calon');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        curl_close($ch);

        if ($response) {
            $result = json_decode($response, true);
            if (isset($result['data'])) {
                return $result['data'];
            }
        }

        return [];
    }
}
