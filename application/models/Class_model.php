<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class   Class_model extends CI_Model { 
	
	function __construct()
    {
        parent::__construct();
    }



    // The function below insert into class table //
    function createClassFunction(){

        $page_data = array(
            'name' => $this->input->post('name'),
            'name_numeric' => $this->input->post('name_numeric'),
            'teacher_id' => $this->input->post('teacher_id'),
            'fees'=> $this ->input->post('fees')
			);

        $this->db->insert('class', $page_data);
    }

// The function below update class table //
    public function updateClassFunction($class_id) {
    $data['name']         = $this->input->post('name');
    $data['name_numeric'] = $this->input->post('name_numeric');
    $data['teacher_id']   = $this->input->post('teacher_id');
    
    // REMOVE OR COMMENT OUT THIS OLD LINE IF IT'S THERE:
    // $data['fees']       = $this->input->post('fees'); 

    $this->db->where('class_id', $class_id);
    $this->db->update('class', $data);
}

    // The function below delete from class table //
    function deleteClassFunction($param2){
        $this->db->where('class_id', $param2);
        $this->db->delete('class');
    }
    public function get_all_classes()
    {
        return $this->db->get('class')->result();
    }

}


	
	


