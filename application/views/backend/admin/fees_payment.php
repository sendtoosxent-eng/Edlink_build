<?php 
    // Fetch active term configurations cleanly first
    $active_term = $this->db->get_where('academic_terms', array('status' => 'open'))->row();
    $active_term_id = $active_term ? $active_term->id : 0;

    // 1. Fetch 3 random students who actually owe money based on category pricing matrices
    // Sub-query compilation to match student payments against expected class_id + student_category_id costs
    $debtors_query = "
        SELECT s.*, 
               (COALESCE(fs.amount, 0) + s.arrears) - COALESCE(pa.total_paid, 0) AS calculated_balance
        FROM student s
        JOIN fee_structures fs ON s.class_id = fs.class_id AND s.student_category_id = fs.student_category_id
        LEFT JOIN (
            SELECT student_id, SUM(amount) AS total_paid 
            FROM pool_account 
            WHERE type = 'income' AND term_id = ?
            GROUP BY student_id
        ) pa ON s.student_id = pa.student_id
         WHERE s.enrollment_status = 'active'
        HAVING calculated_balance > 0
        ORDER BY RAND()
        LIMIT 3
    ";
    $random_debtors = $this->db->query($debtors_query, array($active_term_id))->result_array();

    if(!empty($random_debtors)):
?>
<div class="row no-print">
    <div class="col-md-12">
        <div class="alert alert-danger" style="background-color: #f2dede; border-color: #ebccd1; color: #a94442;">
            <h4 style="margin-top:0;"><i class="entypo-attention"></i> <strong>Follow-up Needed:</strong> Random Debtor Spotlight</h4>
            <ul style="list-style: none; padding-left: 0;">
                <?php foreach($random_debtors as $debtor): 
                    $d_class = $this->db->get_where('class', array('class_id' => $debtor['class_id']))->row();
                ?>
                    <li style="margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between; max-width: 600px;">
                        <div>
                            <i class="entypo-dot"></i> 
                            <strong><?php echo strtoupper($debtor['sname'].' '.$debtor['lname']); ?></strong> 
                            (<?php echo $d_class ? $d_class->name : 'Unassigned'; ?>) 
                            is in arrears of <strong>UGX <?php echo number_format($debtor['calculated_balance']); ?></strong>.
                        </div>
                        <div>
                            <a href="<?php echo base_url(); ?>index.php/payment/index/<?php echo $debtor['student_id']; ?>" class="btn btn-xs btn-default">Go to Account</a>
                            <a href="<?php echo base_url(); ?>index.php/payment/test_parent_email/<?php echo $debtor['student_id']; ?>" class="btn btn-xs btn-primary" style="margin-left:5px;" onclick="return confirm('Send automated statement email to this parent?');"><i class="entypo-mail"></i> Email</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-primary" data-collapsed="0">
            <div class="panel-heading">
                <div class="panel-title">
                    <i class="entypo-plus-circled"></i>
                    <?php echo get_phrase('student_fees_administration');?>
                </div>
            </div>
            <div class="panel-body">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label"><?php echo get_phrase('select_student');?></label>
                            <select name="student_id" class="form-control select2" onchange="window.location.href='<?php echo base_url();?>index.php/payment/index/'+this.value">
                                <option value=""><?php echo get_phrase('search_student_name');?></option>
                                <?php 
                                    $this->db->select('student.*, class.name as class_name');
                                    $this->db->from('student');
                                    $this->db->join('class', 'class.class_id = student.class_id', 'left');
                                    $this->db->where('student.enrollment_status', 'active');
                                    $students = $this->db->get()->result_array();
                                    
                                    foreach($students as $row):
                                ?>
                                <option value="<?php echo $row['student_id'];?>" <?php if(isset($student) && $student->student_id == $row['student_id']) echo 'selected';?>>
                                    <?php echo strtoupper($row['sname'].' '.$row['mname'].' '.$row['lname']);?> 
                                    [<?php echo $row['class_name'] ?: 'No Class'; ?>] 
                                    - ID: <?php echo $row['student_id'];?>
                                </option>
                                <?php endforeach;?>
                            </select>
                        </div>

                        <?php if(isset($student)): ?>
                            <hr/>
                            <?php echo form_open(base_url() . 'index.php/payment/index' , array('class' => 'form-groups-bordered validate'));?>
                                <input type="hidden" name="student_id" value="<?php echo $student->student_id;?>">
                                <input type="hidden" name="operation" value="pay">

                                <div class="form-group">
                                    <label class="control-label"><?php echo get_phrase('amount_to_pay');?></label>
                                    <input type="number" class="form-control" name="amount" required autofocus placeholder="Enter amount in UGX" />
                                </div>
                                <div class="form-group">
                                    <label class="control-label"><?php echo get_phrase('payment_method');?></label>
                                    <select name="method" id="payment_method" class="form-control selectboxit" onchange="toggleReferenceField()">
                                        <option value="cash">Cash</option>
                                        <option value="bank">Bank Slip</option>
                                        <option value="mobile_money">Mobile Money</option>
                                    </select>
                                </div>

                                <div class="form-group" id="reference_field" style="display:none;">
                                    <label class="control-label" id="reference_label">Reference Number</label>
                                    <input type="text" class="form-control" name="reference_number" id="reference_input" placeholder="Enter reference number" />
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-info btn-block"><i class="entypo-check"></i> <?php echo get_phrase('post_payment');?></button>
                                </div>
                            <?php echo form_close();?>
                        <?php endif; ?>
                    </div>

                    <?php if(isset($student)): 
                        // Fetch the specialized custom fee value for this student's class and distinct assignment category
                        $fee_structure = $this->db->get_where('fee_structures', array(
                            'class_id' => $student->class_id,
                            'student_category_id' => $student->student_category_id
                        ))->row();

                        $category_fee = $fee_structure ? $fee_structure->amount : 0;

                        // Pull term specific collection sums directly from the pool_account
                        $this->db->select_sum('amount');
                        $paid = $this->db->get_where('pool_account', array(
                            'student_id' => $student->student_id, 
                            'type' => 'income',
                            'term_id' => $active_term_id
                        ))->row()->amount;
                        
                        $total_paid = $paid ?? 0;
                        $balance = ($category_fee + $student->arrears) - $total_paid;
                    ?>
                    <div class="col-md-6" style="background: #f9f9f9; padding: 20px; border-radius: 5px; border: 1px solid #eee;">
                        <h4 class="text-primary" style="margin-top: 0; display: flex; align-items: center; justify-content: space-between;">
                            <span><?php echo get_phrase('account_summary');?></span>
                        </h4>
                        <table class="table" style="margin-bottom: 15px;">
                            <tr>
                                <td><?php echo get_phrase('assigned_category_fee');?></td>
                                <td class="text-right"><strong><?php echo number_format($category_fee);?></strong></td>
                            </tr>
                            <tr>
                                <td><?php echo get_phrase('previous_arrears');?></td>
                                <td class="text-right text-danger"><strong><?php echo number_format($student->arrears);?></strong></td>
                            </tr>
                            <tr style="border-top: 2px solid #ddd;">
                                <td><strong><?php echo get_phrase('total_expected');?></strong></td>
                                <td class="text-right"><strong><?php echo number_format($category_fee + $student->arrears);?></strong></td>
                            </tr>
                            <tr>
                                <td><?php echo get_phrase('total_paid_this_term');?></td>
                                <td class="text-right text-success"><strong><?php echo number_format($total_paid);?></strong></td>
                            </tr>
                            <tr style="font-size: 1.2em; background: #fff;">
                                <td><strong><?php echo get_phrase('balance_due');?></strong></td>
                                <td class="text-right text-danger"><strong>UGX <?php echo number_format($balance);?></strong></td>
                            </tr>
                        </table>

                        <div style="margin-top: 15px;">
                            <a href="<?php echo base_url(); ?>index.php/payment/test_parent_email/<?php echo $student->student_id; ?>" 
                               class="btn btn-primary btn-block" 
                               style="background-color: #2563eb; border-color: #2563eb; font-weight: bold; text-transform: uppercase; letter-spacing: 0.3px;"
                               onclick="return confirm('Do you want to send the statement layout notice via Email to this recipient?');">
                                <i class="entypo-mail"></i> Send Email Balance Notice
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <i class="entypo-list"></i> Recent Payments
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Method</th>
                <th>Amount (UGX)</th>
                <th>Action</th> 
            </tr>
        </thead>
        <tbody>
            <?php 
            if(isset($student) && !empty($student->student_id)):
                $this->db->order_by('payment_id', 'DESC'); 
                $history = $this->db->get_where('payment', array('student_id' => $student->student_id), 10)->result_array();
                
                if(!empty($history)):
                    foreach($history as $p): ?>
                        <tr>
                            <td><?php echo date('d-M-Y', $p['timestamp']); ?></td>
                            <td>
                                <span class="label label-info">
                                    <?php 
                                        echo ucfirst(str_replace('-', ' ', $p['method']));
                                        if(!empty($p['reference_number'])){
                                            echo ' (' . $p['reference_number'] . ')';
                                        }
                                    ?>
                                </span>
                            </td>
                            <td><strong><?php echo number_format($p['amount']); ?></strong></td>
                            <td>
                                <a href="javascript:void(0)" 
                                   onclick="window.open('<?php echo base_url(); ?>index.php/payment/print_receipt/<?php echo $p['payment_id']; ?>', 'receipt', 'width=400,height=600');" 
                                   class="btn btn-default btn-xs">
                                   <i class="entypo-print"></i> Receipt
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; 
                else: ?>
                    <tr>
                        <td colspan="4" class="text-center">No payment history found for this student.</td>
                    </tr>
                <?php endif; 
            else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">Please select a student to view payment history.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script type="text/javascript">
    <?php if(isset($_GET['print'])): ?>
        window.onload = function() {
            var payment_id = "<?php echo $_GET['print']; ?>";
            var url = "<?php echo base_url(); ?>index.php/payment/print_receipt/" + payment_id;
            window.open(url, 'receipt', 'width=400,height=600');
        };
    <?php endif; ?>
</script>

<script>
function toggleReferenceField() {
    var method = document.getElementById("payment_method").value;
    var field = document.getElementById("reference_field");
    var label = document.getElementById("reference_label");
    var input = document.getElementById("reference_input");

    if(method === "bank") {
        field.style.display = "block";
        label.innerHTML = "Bank Slip Number";
        input.placeholder = "Enter bank slip number";
    } 
    else if(method === "mobile_money") {
        field.style.display = "block";
        label.innerHTML = "Transaction ID";
        input.placeholder = "Enter mobile money transaction ID";
    } 
    else {
        field.style.display = "none";
    }
}

// Fixed multiple window.onload collisions by combining behaviors cleanly
window.addEventListener('DOMContentLoaded', function () {
    toggleReferenceField();
});
</script>