<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Teacher_salary extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function pay()
    {
        $teacher_id = $this->input->post('teacher_id');
        $amount     = $this->input->post('amount');
        $month      = $this->input->post('month');
    $year       = $this->input->post('year');

    // GET ACTIVE TERM
    $active_term = $this->db
        ->get_where('academic_terms', array('status' => 'open'))
        ->row();

    // GET TEACHER
    $teacher = $this->db
        ->get_where('teacher', array('teacher_id' => $teacher_id))
        ->row();

    // =========================
    // SAVE SALARY PAYMENT
    // =========================

    $salary_data = array(
        'teacher_id' => $teacher_id,
        'amount'     => $amount,
        'month'      => $month,
        'year'       => $year,
        'timestamp'  => time()
    );

    $this->db->insert('teacher_salary', $salary_data);

    // =========================
    // SAVE INTO PAYMENT TABLE
    // =========================

    $payment_data = array(
        'title'               => 'Salary Payment - ' . $teacher->name,
        'expense_category_id' => 0,
        'payment_type'        => 'expense',
        'method'              => 'salary',
        'amount'              => $amount,
        'description'         => 'Teacher salary for ' . $month . ' ' . $year,
        'timestamp'           => time(),
        'term_id'             => $active_term->id,
        'year'                => $year
    );

    $this->db->insert('payment', $payment_data);

    // =========================
    // SAVE INTO POOL ACCOUNT
    // =========================

    $pool_data = array(
        'type' => 'expense',
        'source'           => 'teacher_salary',
        'reference_id'     => $teacher_id,
        'title'            => 'Salary Payment - ' . $teacher->name,
        'amount'           => $amount,
        'term_id'          => $active_term->id,
        'timestamp'        => time()
    );

    $this->db->insert('pool_account', $pool_data);

    // SUCCESS
    $this->session->set_flashdata(
        'flash_message',
        'Teacher salary paid successfully'
    );

    redirect($_SERVER['HTTP_REFERER'], 'refresh');
}
}