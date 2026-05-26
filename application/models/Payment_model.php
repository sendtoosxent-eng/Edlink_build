<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model {

    public function record_payment($data) {
        // $data: invoice_id, student_id, amount, method, payment_ref, created_by
        if (!empty($data['payment_ref'])) {
            $exists = $this->db->get_where('payments',['payment_ref'=>$data['payment_ref']])->num_rows();
            if ($exists) return ['status'=>false,'message'=>'Duplicate payment_ref'];
        }

        $this->db->trans_start();
        $data['status']  = isset($data['status']) ? $data['status'] : 'completed';
        $data['paid_at'] = date('Y-m-d H:i:s');
        $this->db->insert('payments',$data);
        $payment_id = $this->db->insert_id();

        if (!empty($data['invoice_id'])) {
            $invoice = $this->db->get_where('invoices',['id'=>$data['invoice_id']])->row_array();
            $paid = $this->db->select_sum('amount')
                             ->get_where('payments',['invoice_id'=>$data['invoice_id'],'status'=>'completed'])
                             ->row()->amount;
            $paid = ($paid ?: 0);
            $status = ($paid >= $invoice['total_amount']) ? 'paid' : 'partial';
            $this->db->update('invoices',['status'=>$status],['id'=>$data['invoice_id']]);

            if ($paid > $invoice['total_amount']) {
                $over = $paid - $invoice['total_amount'];
                $this->db->insert('credits',[
                    'student_id'=>$data['student_id'],
                    'amount'=>$over,
                    'reason'=>'Overpayment on invoice '.$invoice['invoice_no']
                ]);
            }
        }

        $this->db->trans_complete();
        return $this->db->trans_status() ? ['status'=>true,'payment_id'=>$payment_id] : ['status'=>false];
    }
}
