<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    public function index($student_id = null) {
        // 1. Get the open term from academic_terms
        $active_term = $this->db->get_where('academic_terms', array('status' => 'open'))->row();
        
         // 2. Handle Payment Submission
if ($this->input->post('operation') == 'pay') {

    $insert_data = array(
        'student_id' => $this->input->post('student_id'),
        'term_id'    => $active_term->id,
        'amount'     => $this->input->post('amount'),
        'method'     => $this->input->post('method'),
        'reference_number'=> $this->input->post('reference_number'),
        'timestamp'  => time()
    );

    $this->db->insert('payment', $insert_data);
    $payment_id = $this->db->insert_id();

$pool_data = array(
    'type'        => 'income',
    'amount'      => $this->input->post('amount'),
    'description'  => 'Student Fee Payment',
    'student_id'   => $this->input->post('student_id'),
    'payment_id'   => $payment_id,
    'term_id'      => $active_term->id,
    'reference'    => $this->input->post('reference_number'),
    'created_at'   => time()
);

$this->db->insert('pool_account', $pool_data);

    $this->session->set_flashdata('flash_message', 'Student Payment Successful');

    redirect(base_url() . 'index.php/payment/index/' . $insert_data['student_id'], 'refresh');
}
        // 3. Prepare data for view
        $page_data['active_term'] = $active_term;
        $page_data['student']     = ($student_id) ? $this->db->get_where('student', array('student_id' => $student_id))->row() : null;
        
        $page_data['page_name']   = 'fees_payment';
        $page_data['page_title']  = 'Student Fee Payment';
        
        // This is usually how EdLink/CreativeItem templates load
        $this->load->view('backend/index', $page_data);
    }
    public function close_term($term_id) {
    // 1. Get all students
    $students = $this->db->get('student')->result_array();
    $class = $this->db->get('class')->result_array();

    foreach ($students as $row) {
        // 2. Get the fee for this student's class
        $class = $this->db->get_where('class', array('class_id' => $row['class_id']))->row();
        $fee_required = ($class) ? $class->fees : 0;

        // 3. Get total paid by student for the term we are closing
        $this->db->select_sum('amount');
        $this->db->where('student_id', $row['student_id']);
        $this->db->where('term_id', $term_id);
        $paid_row = $this->db->get('payment')->row();
        $total_paid = ($paid_row->amount) ? $paid_row->amount : 0;

        // 4. Calculate: (Current Class Fee + Old Arrears) - What they paid
        $new_arrears = ($fee_required + $row['arrears']) - $total_paid;

        // 5. Save this as the new "Arrears" for the student
        $this->db->where('student_id', $row['student_id']);
        $this->db->update('student', array('arrears' => ($new_arrears > 0 ? $new_arrears : 0)));
    }

    // 6. Set the term status to closed
    $this->db->where('id', $term_id);
    $this->db->update('academic_terms', array('status' => 'closed'));

    $this->session->set_flashdata('flash_message', 'Arrears successfully carried forward.');
    redirect(base_url() . 'index.php/payment', 'refresh');
}
// Add this new function to handle the actual receipt layout
public function print_receipt($payment_id) {
    $data['payment'] = $this->db->get_where('payment', array('payment_id' => $payment_id))->row();
    $data['student'] = $this->db->get_where('student', array('student_id' => $data['payment']->student_id))->row();
    $data['term']    = $this->db->get_where('academic_terms', array('id' => $data['payment']->term_id))->row();
    
    // Retrieve System Settings from the database
    $data['system_name']  = $this->db->get_where('settings', array('type' => 'system_name'))->row()->description;
    $data['system_phone'] = $this->db->get_where('settings', array('type' => 'phone'))->row()->description;
    $data['system_email'] = $this->db->get_where('settings', array('type' => 'system_email'))->row()->description;
    $data['address']      = $this->db->get_where('settings', array('type' => 'address'))->row()->description;

    $this->load->view('backend/admin/payment_receipt_print', $data);
}
public function financial_report($term_id = null)
{
    if (!$term_id) {
        $term = $this->db->get_where('academic_terms', ['status' => 'open'])->row();
        $term_id = $term->id;
    }

    // 1. Get all students
    $students = $this->db->get('student')->result_array();

    // 2. Calculate expected fees
    $expected = 0;

    foreach ($students as $student) {
        $class = $this->db->get_where('class', [
            'class_id' => $student['class_id']
        ])->row();

        if ($class) {
            $expected += $class->fees;
        }
    }

    // 3. Total collected from pool_account
    $this->db->select_sum('amount');
    $this->db->where('type', 'income');
    $this->db->where('term_id', $term_id);
    $collected = $this->db->get('pool_account')->row()->amount;
    $collected = $collected ?: 0;

    // 4. Expenses (future use)
    $this->db->select_sum('amount');
    $this->db->where('type', 'expense');
    $this->db->where('term_id', $term_id);
    $expenses = $this->db->get('pool_account')->row()->amount;
    $expenses = $expenses ?: 0;

    // 5. Arrears
    $arrears = $expected - $collected;

    // 6. Send to view
    $page_data['expected']  = $expected;
    $page_data['collected'] = $collected;
    $page_data['expenses']  = $expenses;
    $page_data['arrears']   = $arrears;
    $page_data['term_id']   = $term_id;

    $page_data['page_name']  = 'financial_report';
    $page_data['page_title'] = 'Financial Report';

    $this->load->view('backend/index', $page_data);
}
public function add_expense()
{
    if ($this->input->post('operation') == 'expense') {

        $data = array(
            'title'       => $this->input->post('title'),
            'amount'      => $this->input->post('amount'),
            'description' => $this->input->post('description'),
            'term_id'     => $this->input->post('term_id'),
            'created_at'  => time()
        );

        $this->db->insert('expenses', $data);
        $active_term = $this->db->get_where('academic_terms', ['status' => 'open'])->row();
        $expense_id = $this->db->insert_id();

        // ALSO PUSH TO POOL ACCOUNT (OUTFLOW)
        $pool_data = array(
            'type'        => 'expense',
            'amount'      => $data['amount'],
            'description' => $data['title'],
            'expense_id'  => $expense_id,
            'term_id'     => $data['term_id'],
            'created_at'  => time()
        );

        $this->db->insert('pool_account', $pool_data);

        $this->session->set_flashdata('flash_message', 'Expense Recorded Successfully');

        redirect(base_url() . 'index.php/payment/financial_report', 'refresh');
    }
}
/**
     * Action Destination Endpoint mapped directly from your view button
     * Route: base_url()index.php/payment/test_parent_email/{student_id}
     */
    /**
     * Action Destination Endpoint mapped directly from your view button
     * Route: base_url()index.php/payment/test_parent_email/{student_id}
     */
    public function test_parent_email($student_id = '') {
        // 1. Fetch real student metadata along with current financials
        $query = "SELECT s.sname AS student_name, s.arrears, p.email, p.sname AS parent_name, s.class_id 
                  FROM student s 
                  JOIN parent p ON s.parent_id = p.parent_id 
                  WHERE s.student_id = ?";
        
        $record = $this->db->query($query, array($student_id))->row_array();

        if ($record && !empty($record['email'])) {
            
            // Safe fallback defaults to prevent 500 calculation crashes
            $class_fees = 0;
            $total_paid = 0;

            // 2. Fetch class parameters safely
            if (!empty($record['class_id'])) {
                $class_row = $this->db->get_where('class', array('class_id' => $record['class_id']))->row();
                if ($class_row) {
                    $class_fees = $class_row->fees;
                }
            }
            
            // Fetch payment sum safely
            $this->db->select_sum('amount');
            $payment_row = $this->db->get_where('payment', array('student_id' => $student_id))->row();
            if ($payment_row && isset($payment_row->amount)) {
                $total_paid = $payment_row->amount;
            }
            
            // Math match matching your view framework: (Class Fees + Arrears) - Paid
            $calculated_balance = ($class_fees + $record['arrears']) - $total_paid;

            // 3. Load Notification Manager Library Node safely
            require_once APPPATH . 'libraries/NotificationManager.php';
            $notifier = new NotificationManager($this->db);

            // 4. Fire delivery dispatch
            $status = $notifier->sendSingleTestEmail($record['email'], $record['student_name'], $record['parent_name'], $calculated_balance);

            if ($status) {
                $this->session->set_flashdata('flash_message', 'Statement successfully emailed to ' . $record['email']);
            } else {
                $this->session->set_flashdata('error_message', 'SMTP Error. PHPMailer failed to authenticate.');
            }
        } else {
            $this->session->set_flashdata('error_message', 'Could not send: Recipient does not have a valid email address in records.');
        }

        // Return safely back to the fees panel view dashboard reload state
        redirect(base_url() . 'index.php/payment/index/' . $student_id, 'refresh');
    }
    public function get_student_assigned_fee($student_id) {
        // Look up the student's current class and category group mapping
        $student = $this->db->get_where('student', array('student_id' => $student_id))->row();
        
        if ($student) {
            $class_id = $student->class_id;
            $category_id = $student->student_category_id;

            // Fetch pricing matching their exact class and category setup
            $fee_lookup = $this->db->get_where('fee_structures', array(
                'class_id' => $class_id,
                'student_category_id' => $category_id
            ))->row();

            if ($fee_lookup) {
                return $fee_lookup->amount;
            }
        }
        return 0.00; // Fallback if no fee structure has been set up yet
    }
}