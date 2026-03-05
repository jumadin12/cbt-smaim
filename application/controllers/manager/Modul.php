<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Modul extends Member_Controller {
    // Kode menu disamakan dengan Topik agar hak akses otomatis ikut
    private $kode_menu = 'modul-topik'; 
    private $kelompok = 'modul';
    private $url = 'manager/modul';
    
    function __construct(){
        parent:: __construct();
        $this->load->model('cbt_modul_model');
        parent::cek_akses($this->kode_menu);
    }
    
    public function index(){
        $data['kode_menu'] = $this->kode_menu;
        $data['url'] = $this->url;
        $this->template->display_admin($this->kelompok.'/modul_view', 'Daftar Modul', $data);
    }

    /**
     * FUNGSI TAMBAH MODUL (PERBAIKAN LOGIKA)
     */
    function tambah(){
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('tambah-nama', 'Nama Modul', 'required|strip_tags');
        
        if($this->form_validation->run() == TRUE){
            $data['modul_nama'] = $this->input->post('tambah-nama', true);
            $data['modul_aktif'] = 1; 
            
            // 1. Jalankan Simpan
            $this->cbt_modul_model->save($data);
            
            // 2. Cek apakah ID berhasil terbentuk?
            $new_id = $this->db->insert_id();

            if($new_id > 0){
                // BERHASIL: Kirim data baru ke browser untuk update dropdown
                $status['status'] = 1;
                $status['pesan'] = 'Modul Mata Pelajaran berhasil ditambahkan';
                $status['modul_id'] = $new_id;
                $status['modul_nama'] = $data['modul_nama'];
            }else{
                // GAGAL
                $status['status'] = 0;
                $status['pesan'] = 'Gagal menyimpan modul atau data duplikat.';
            }
        }else{
            $status['status'] = 0;
            $status['pesan'] = validation_errors();
        }
        
        echo json_encode($status);
    }
    
	function edit(){
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('edit-id', 'ID Modul', 'required|strip_tags');
        // KITA HAPUS REQUIREMENT 'edit-modul' agar saat menghapus tidak error validasi
        // atau kita akali di view dengan mengirim dummy value (sudah saya lakukan di view di atas)
        
        $pilihan = $this->input->post('edit-pilihan', true);
        
        if($pilihan=='simpan'){
             $this->form_validation->set_rules('edit-modul', 'Nama Modul', 'required|strip_tags');
        }

        if($this->form_validation->run() == TRUE){
            $id = $this->input->post('edit-id', true);
            
            if($pilihan=='hapus'){
                // Cek apakah model punya fungsi count_by_kolom untuk mencegah hapus modul yang masih ada topiknya?
                // Jika ingin aman: $this->cbt_modul_model->delete('modul_id', $id); 
                
                // Tapi Model default biasanya langsung delete:
                $this->cbt_modul_model->delete('modul_id', $id);
                
                $status['status'] = 1;
                $status['pesan'] = 'Modul berhasil dihapus';
            }else if($pilihan=='simpan'){
                $data['modul_nama'] = $this->input->post('edit-modul', true);
                $this->cbt_modul_model->update('modul_id', $id, $data);
                $status['status'] = 1;
                $status['pesan'] = 'Modul berhasil diubah';
            }
        }else{
            $status['status'] = 0;
            $status['pesan'] = validation_errors();
        }
        echo json_encode($status);
    }
}