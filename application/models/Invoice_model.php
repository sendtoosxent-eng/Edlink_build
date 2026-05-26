<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice_model extends CI_Model {

    public function create_invoice_with_lines($student_id, $lines, $due_date = null, $created_by = null) {
        $this->db->trans_start();

        $total = 0;
        foreach ($lines as $l) {
            $total += floatval($l['amount']);
        }

        $invoice = [
            'student_id'   => $student_id,
            'invoice_no'   => 'INV'.date('YmdHis').rand(100,999),
            'total_amount' => $total,
            'due_date'     => $due_date,
            'created_by'   => $created_by
        ];
        $this->db->insert('invoices', $invoice);
        $invoice_id = $this->db->insert_id();

        foreach ($lines as $l) {
            $l['invoice_id'] = $invoice_id;
            $this->db->insert('invoice_lines', $l);
        }

        $this->db->trans_complete();
        return $this->db->trans_status() ? $invoice_id : false;
    }

    public function get_invoice($id) {
        $invoice = $this->db->get_where('invoices', ['id'=>$id])->row_array();
        if (!$invoice) return null;

        $invoice['lines'] = $this->db->get_where('invoice_lines', ['invoice_id'=>$id])->result_array();
        $paid = $this->db->select_sum('amount')
                         ->get_where('payments', ['invoice_id'=>$id,'status'=>'completed'])
                         ->row()->amount;
        $invoice['paid_amount'] = $paid ?: 0;
        $invoice['balance']     = $invoice['total_amount'] - $invoice['paid_amount'];

        return $invoice;
    }

    public function get_balance($invoice_id) {
        $invoice = $this->db->get_where('invoices',['id'=>$invoice_id])->row_array();
        if (!$invoice) return null;
        $paid = $this->db->select_sum('amount')
                         ->get_where('payments',['invoice_id'=>$invoice_id,'status'=>'completed'])
                         ->row()->amount;
        $paid = $paid ?: 0;
        return $invoice['total_amount'] - $paid;
    }
}
