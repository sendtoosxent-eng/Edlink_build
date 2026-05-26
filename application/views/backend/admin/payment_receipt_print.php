<!DOCTYPE html>
<html>
<head>
    <title>Receipt_<?php echo $payment->payment_id; ?></title>
    <style>
        @page { size: auto;  margin: 0mm; }
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            width: 350px; 
            margin: 20px auto; 
            color: #333;
            padding: 15px;
            border: 1px solid #eee;
        }
        .header { text-align: center; margin-bottom: 20px; }
        .logo { width: 60px; height: auto; margin-bottom: 5px; }
        .school-name { font-size: 18px; font-weight: bold; margin: 0; color: #000; text-transform: uppercase; }
        .contact-info { font-size: 11px; margin: 2px 0; color: #666; }
        
        .receipt-title { 
            background: #f8f9fa; 
            padding: 5px; 
            margin: 15px 0; 
            font-weight: bold; 
            text-align: center;
            border-top: 1px solid #333;
            border-bottom: 1px solid #333;
        }
        
        .details-table { width: 100%; font-size: 12px; margin-bottom: 15px; }
        .details-table td { padding: 4px 0; }
        
        .payment-summary { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px;
        }
        .payment-summary th, .payment-summary td { 
            padding: 8px; 
            text-align: left; 
            border-bottom: 1px solid #eee; 
        }
        .total-row { font-size: 16px; font-weight: bold; background: #eee; }
        
        .footer { text-align: center; margin-top: 25px; font-size: 10px; color: #888; border-top: 1px dashed #ccc; padding-top: 10px; }
        .stamp-box { height: 60px; width: 100px; border: 1px dashed #ccc; margin: 10px auto; line-height: 60px; font-size: 10px; color: #ccc; }
        
        @media print {
            .no-print { display: none; }
            body { border: none; }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="header">
        <img src="<?php echo base_url(); ?>uploads/logo.png" class="logo" onerror="this.style.display='none'">
    
    <h1 class="school-name"><?php echo $system_name; ?></h1>
    
    <p class="contact-info"><?php echo $address; ?></p>
    
    <p class="contact-info">Tel: <?php echo $system_phone; ?></p>
    <p class="contact-info">Email: <?php echo $system_email; ?></p>
</div>
    </div>

    <div class="receipt-title">OFFICIAL PAYMENT RECEIPT</div>

    <table class="details-table">
        <tr>
            <td><strong>Receipt No:</strong> <?php echo sprintf("%06d", $payment->payment_id); ?></td>
            <td align="right"><strong>Date:</strong> <?php echo date('d/m/Y', strtotime($payment->timestamp)); ?></td>
        </tr>
        
        <tr>
            <td colspan="2"><strong>Student:</strong> <?php echo strtoupper($student->sname.' '.$student->mname.' '.$student->lname); ?></td>
        </tr>
        <tr>
            <td><strong>Student-ID:</strong> <?php echo $student->student_id; ?></td>
            <td align="right"><strong>Term:</strong> <?php echo $term->term_name; ?> (<?php echo $term->academic_year; ?>)</td>
        </tr>
    </table>

    <table class="payment-summary">
        <thead>
            <tr>
                <th>Description</th>
                <th align="right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>School Fees Payment (<?php echo ucfirst($payment->method); ?>)</td>
                <td align="right"><?php echo number_format($payment->amount); ?></td>
            </tr>
            <tr class="total-row">
                <td>TOTAL PAID</td>
                <td align="right">UGX <?php echo number_format($payment->amount); ?></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 15px; font-size: 11px;">
        <strong>Balance Remaining:</strong> 
        <?php 
            $class = $this->db->get_where('class', array('class_id' => $student->class_id))->row();
            $this->db->select_sum('amount');
            $paid = $this->db->get_where('payment', array('student_id' => $student->student_id, 'term_id' => $term->id))->row()->amount;
            $balance = ($class->fees + $student->arrears) - ($paid ?? 0);
            echo 'UGX ' . number_format($balance);
        ?>
    </div>

    <div class="footer">
        <div class="stamp-box">OFFICIAL STAMP</div>
        <p>Issued by: <?php echo $this->session->userdata('name'); ?></p>
        <p><em>"Quality Education for a Brighter Future"</em></p>
        <div style="margin-top:10px; font-weight:bold; color:#000;">
            System Developed by Spotnet Technologies
        </div>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Print Again</button>
    </div>

</body>
</html>