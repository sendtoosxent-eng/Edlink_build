<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Expense_model extends CI_Model {

    function __construct()
    {
        parent::__construct();
    }

    // =========================
    // EXPENSE CATEGORY
    // =========================

    function insertExpenseCategory(){

        $page_data = array(
            'name' => $this->input->post('name'),
        );

        $this->db->insert('expense_category', $page_data);
    }

    function updateExpenseCategory($param2){

        $page_data = array(
            'name' => $this->input->post('name'),
        );

        $this->db->where('expense_category_id', $param2);
        $this->db->update('expense_category', $page_data);
    }

    function deleteExpenseCategory($param2){

        $this->db->where('expense_category_id', $param2);
        $this->db->delete('expense_category');
    }

    // =========================
    // INSERT EXPENSE
    // =========================

    function insertExpense(){

        // GET ACTIVE TERM
        $active_term = $this->db
            ->get_where('academic_terms', array('status' => 'open'))
            ->row();

        $page_data['title']               = $this->input->post('title');
        $page_data['expense_category_id'] = $this->input->post('expense_category_id');
        $page_data['description']         = $this->input->post('description');
        $page_data['payment_type']        = 'expense';
        $page_data['method']              = $this->input->post('method');
        $page_data['amount']              = $this->input->post('amount');

        // FIXED TIMESTAMP
        $page_data['timestamp']           = strtotime($this->input->post('timestamp'));

        // ADD TERM ID
        $page_data['term_id']             = $active_term->id;

        $page_data['year']                = $this->db
            ->get_where('settings', array('type' => 'session'))
            ->row()
            ->description;

        // SAVE EXPENSE INTO PAYMENT TABLE
        $this->db->insert('payment', $page_data);

        $payment_id = $this->db->insert_id();

        // =========================
        // SAVE INTO POOL ACCOUNT
        // =========================

        $pool_data = array(
            'type'        => 'expense',
            'amount'      => $page_data['amount'],
            'description' => $page_data['title'],
            'payment_id'  => $payment_id,
            'term_id'     => $page_data['term_id'],
            'created_at'  => $page_data['timestamp']
        );

        $this->db->insert('pool_account', $pool_data);
    }

    // =========================
    // UPDATE EXPENSE
    // =========================

    function updateExpense($param2){

        $page_data['title']               = $this->input->post('title');
        $page_data['expense_category_id'] = $this->input->post('expense_category_id');
        $page_data['description']         = $this->input->post('description');
        $page_data['payment_type']        = 'expense';
        $page_data['method']              = $this->input->post('method');
        $page_data['amount']              = $this->input->post('amount');
        $page_data['timestamp']           = strtotime($this->input->post('timestamp'));

        $this->db->where('payment_id', $param2);
        $this->db->update('payment', $page_data);
    }

    // =========================
    // DELETE EXPENSE
    // =========================

    function deleteExpense($param2){

        // REMOVE FROM POOL ACCOUNT
        $this->db->where('payment_id', $param2);
        $this->db->delete('pool_account');

        // REMOVE FROM PAYMENT TABLE
        $this->db->where('payment_id', $param2);
        $this->db->delete('payment');
    }
}