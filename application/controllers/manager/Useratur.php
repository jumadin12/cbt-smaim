<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Useratur extends Member_Controller {
    private $url = 'manager/useratur';

    function __construct(){
		parent:: __construct();
        $this->load->model('cbt_modul_model');
        $this->load->model('cbt_topik_model');
		$this->load->model('cbt_soal_model');
        $this->load->model('users_model');
	}
    
    public function index($page=null, $id=null){
        $data['kode_menu'] = 'user_atur';
        $data['url'] = $this->url;
        $data['select_modul'] = $this->get_select_modul();
        
        if($page=="add"){
            parent::cek_akses_crud($data['kode_menu'], 0);
            $this->load->helper('form');
            $this->load->model('userlevel_model');
            $query = $this->userlevel_model->get_level();
            $level_opsi = '<select name="level" id="level" class="form-control input-sm">';
            foreach($query->result() as $temp){
                $level_opsi .= '<option value="'.$temp->level.'">'.$temp->level.'</option>';
            }
            $level_opsi .= '</select>';
            $data['level_opsi'] = $level_opsi; 
            $this->template->display_admin('pengaturan/user/add_view', 'Tambah User', $data);
        }else if($page=="edit"){
            parent::cek_akses_crud($data['kode_menu'], 1);
            $this->load->helper('form');
            $query_user = $this->users_model->get_user_by_id($id);
            if($query_user->num_rows()>0){
                $temp = $query_user->row();
                $data['username'] = $temp->username;
                $data['nama_lengkap'] = $temp->nama;
                $data['level_user'] = $temp->level;
                $data['keterangan'] = $temp->keterangan;
                $this->load->model('userlevel_model');
                $query = $this->userlevel_model->get_level();
                $level_opsi = '<select name="level" id="level" class="form-control input-sm">';
                foreach($query->result() as $lv){
                    $selected = ($lv->level==$temp->level) ? 'selected' : '';
                    $level_opsi .= '<option value="'.$lv->level.'" '.$selected.'>'.$lv->level.'</option>';
                }
                $level_opsi .= '</select>';
                $data['level_opsi'] = $level_opsi;
                $this->template->display_admin('pengaturan/user/edit_view', 'Edit User', $data);
            }
        }else{
            parent::cek_akses($data['kode_menu']);
            $this->template->display_admin('pengaturan/user/list_view', 'Daftar User', $data);
        }
    }

    // FUNGSI DOWNLOAD TEMPLATE
    public function download_template(){
        $this->load->library('excel');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->getActiveSheet()->setCellValue('A1', 'username');
        $objPHPExcel->getActiveSheet()->setCellValue('B1', 'password');
        $objPHPExcel->getActiveSheet()->setCellValue('C1', 'nama');
        $objPHPExcel->getActiveSheet()->setCellValue('D1', 'level');
        $objPHPExcel->getActiveSheet()->setCellValue('E1', 'keterangan');
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="template_user.xlsx"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
    }

    // FUNGSI HAPUS BANYAK
    public function hapus_pilih(){
        $pilih = $this->input->post('check', TRUE);
        if(!empty($pilih)){
            foreach($pilih as $id){
                $this->db->where('id', $id)->delete('user');
            }
            $status['status'] = 1;
            $status['pesan'] = 'User terpilih berhasil dihapus';
        }else{
            $status['status'] = 0;
            $status['pesan'] = 'Pilih user terlebih dahulu';
        }
        echo json_encode($status);
    }

    public function import(){
        $data['url'] = $this->url;
        $this->template->display_admin('pengaturan/user/import_view', 'Import User', $data);
    }

    public function import_proses(){
        if (isset($_FILES["userfile"]["name"])) {
            $path = $_FILES["userfile"]["tmp_name"];
            $this->load->library('excel'); 
            $object = PHPExcel_IOFactory::load($path);
            foreach($object->getWorksheetIterator() as $worksheet){
                $highestRow = $worksheet->getHighestRow();
                for($row=2; $row<=$highestRow; $row++){
                    $username = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                    if(empty($username)) break;
                    $data_user = array(
                        'username' => $username,
                        'password' => sha1($worksheet->getCellByColumnAndRow(1, $row)->getValue()),
                        'nama'     => $worksheet->getCellByColumnAndRow(2, $row)->getValue(),
                        'level'    => $worksheet->getCellByColumnAndRow(3, $row)->getValue(),
                        'keterangan'=> $worksheet->getCellByColumnAndRow(4, $row)->getValue()
                    );
                    if($this->users_model->get_user_by_username($username)->num_rows() == 0){
                        $this->users_model->save($data_user);
                    }
                }
            }
            $status['status'] = 1;
            $status['pesan'] = 'Import Selesai';
        }
        echo json_encode($status);
    }

    function get_all_user(){
        $search = (isset($_GET['sSearch'])) ? $_GET['sSearch'] : "";
		$start = $this->get_start();
		$rows = $this->get_rows();
		$query = $this->users_model->get_all_user($start, $rows, $search);
		$iTotal=$this->users_model->get_all_user_count($search)->row()->hasil;
		$output = array("sEcho" => intval($_GET['sEcho']), "iTotalRecords" => $iTotal, "iTotalDisplayRecords" => $iTotal, "aaData" => array());
		$i=$start;
	    foreach ($query->result() as $temp) {			
			$record = array();
			$record[] = ++$i;
            $record[] = '<input type="checkbox" name="check[]" value="'.$temp->id.'">';
            $record[] = $temp->username;
			$record[] = $temp->nama;
            $record[] = $temp->level;
            $record[] = $temp->keterangan;
            $record[] = '<a href="'.site_url('manager/useratur/index/edit/'.$temp->id).'" class="btn btn-default btn-xs">Edit</a>';
			$output['aaData'][] = $record;
		}
		echo json_encode($output);
	}

    function get_start() { $start = 0; if (isset($_GET['iDisplayStart'])) { $start = intval($_GET['iDisplayStart']); } return $start; }
    function get_rows() { $rows = 10; if (isset($_GET['iDisplayLength'])) { $rows = intval($_GET['iDisplayLength']); } return $rows; }
    function get_select_modul(){ return ''; }
}