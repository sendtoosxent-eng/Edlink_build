<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 1. Define the base path to your PHPMailer folder inside third_party
$base_mail_path = APPPATH . 'third_party/PHPMailer/';

// 2. Automatically find and load the files, even if the folder structure varies slightly
if (file_exists($base_mail_path . 'src/Exception.php')) {
    // If it's standard: third_party/PHPMailer/src/
    require_once $base_mail_path . 'src/Exception.php';
    require_once $base_mail_path . 'src/PHPMailer.php';
    require_once $base_mail_path . 'src/SMTP.php';
} elseif (file_exists($base_mail_path . '_lib/src/Exception.php')) {
    // If it's hidden under _lib: third_party/PHPMailer/_lib/src/
    require_once $base_mail_path . '_lib/src/Exception.php';
    require_once $base_mail_path . '_lib/src/PHPMailer.php';
    require_once $base_mail_path . '_lib/src/SMTP.php';
} else {
    // Ultimate Fallback: Just let us know visually on screen if the folder name is typed wrong
    die("PHPMailer source files could not be found. Please check that the folder name inside application/third_party/ matches exactly.");
}


    // ... rest of your code remains exactly the same
class NotificationManager {
    
    private $db;
    private $mail;

    public function __construct($database_instance) {
        $this->db = $database_instance; // Access to your database context
        $this->initializeMailer();
    }

    /**
     * Master Config: sendtoosxent@gmail.com serves as the ONLY outgoing sender channel
     */
    private function initializeMailer() {
        $this->mail = new PHPMailer(true);
        
        $this->mail->isSMTP();
        $this->mail->Host       = 'smtp.gmail.com';
        $this->mail->SMTPAuth   = true;
        
        $this->mail->Username   = 'sendtoosxent@gmail.com';
        
        // PASTE YOUR NEW 16-CHARACTER CODE HERE WITHOUT SPACES:
        $this->mail->Password   = 'hjdftfcnyowikqlz'; 
        
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port       = 587;

        $this->mail->setFrom('sendtoosxent@gmail.com', 'Spotnet Academy Administration');
        $this->mail->isHTML(true);

        // Add this inside initializeMailer() right before the end of the function if authentication still fails
        $this->mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
    }

    /**
     * TARGET ROUTE 1: Dynamically pull and email parents/students who owe fees
     */
    public function emailFeesDefaulters($subject, $custom_message) {
        // Query targets: Pulls real distinct email channels from the system
        $query = "SELECT DISTINCT p.email, p.sname, p.lname, s.sname AS student_name, i.amount_due 
                  FROM invoice i 
                  JOIN student s ON i.student_id = s.student_id
                  JOIN parent p ON s.parent_id = p.parent_id
                  WHERE i.status != 'paid' AND i.amount_due > 0";
                  
        $defaulters = $this->db->query($query)->result_array();
        $success_count = 0;

        foreach ($defaulters as $row) {
            // Safety check: Skip if database field is empty or missing an '@'
            if (empty($row['email']) || !strpos($row['email'], '@')) continue;

            try {
                $this->mail->clearAddresses(); 
                
                // SYSTEM PICKS TARGET EMAIL HERE:
                $this->mail->addAddress($row['email']); 
                
                $this->mail->Subject = $subject;

                $this->mail->Body = "
                <div style='font-family: Arial, sans-serif; padding: 25px; border: 1px solid #e2e8f0; border-radius: 12px; max-width: 600px; margin: 0 auto;'>
                    <div style='background: #1e293b; color: #ffffff; padding: 15px; border-radius: 8px 8px 0 0; font-weight: bold;'>
                         FEES OUTSTANDING NOTIFICATION
                    </div>
                    <div style='padding: 20px; border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 8px 8px; background: #ffffff;'>
                        <p>Dear Mr./Ms. <strong>{$row['sname']} {$row['lname']}</strong>,</p>
                        <p>This is an administrative reminder regarding the pending financial balance for your child, <strong>{$row['student_name']}</strong>.</p>
                        <div style='background: #fafafa; padding: 15px; border-left: 4px solid #2563eb; font-size: 16px; font-weight: bold; color: #1e293b; margin: 15px 0;'>
                            Outstanding Balance: UGX " . number_format($row['amount_due']) . "
                        </div>
                        <p style='color: #475569; line-height: 1.5;'>{$custom_message}</p>
                        <hr style='border: none; border-top: 1px solid #f1f5f9; margin: 20px 0;'>
                        <span style='font-size: 11px; color: #94a3b8; text-transform: uppercase;'>Sent automatically via Spotnet School System Portal</span>
                    </div>
                </div>";

                $this->mail->send();
                $success_count++;
            } catch (Exception $e) {
                log_message('error', "Failed to send to: " . $row['email']);
            }
        }
        return $success_count;
    }

    /**
     * TARGET ROUTE 2: Dynamically pull and email class parents about an Event
     */
    public function emailEventAnnouncement($class_id, $event_title, $event_details) {
        // Pulls target emails only belonging to students registered under the selected class ID
        $query = "SELECT DISTINCT p.email, p.sname, p.lname 
                  FROM student s 
                  JOIN parent p ON s.parent_id = p.parent_id 
                  WHERE s.class_id = ?";
        
        $recipients = $this->db->query($query, array($class_id))->result_array();
        $success_count = 0;

        foreach ($recipients as $row) {
            if (empty($row['email']) || !strpos($row['email'], '@')) continue;

            try {
                $this->mail->clearAddresses();
                
                // SYSTEM PICKS TARGET EMAIL HERE:
                $this->mail->addAddress($row['email']); 
                
                $this->mail->Subject = $event_title;
                
                $this->mail->Body = "
                <div style='font-family: Arial, sans-serif; padding: 25px; border: 1px solid #e2e8f0; border-radius: 12px; max-width: 600px; margin: 0 auto;'>
                    <div style='background: #2563eb; color: #ffffff; padding: 15px; border-radius: 8px 8px 0 0; font-weight: bold;'>
                        UPCOMING SCHOOL EVENT NOTICE
                    </div>
                    <div style='padding: 20px; border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 8px 8px; background: #ffffff;'>
                        <p>Dear Parent,</p>
                        <div style='background: #f8fafc; border: 1px dashed #cbd5e1; padding: 15px; border-radius: 6px; margin: 15px 0;'>
                            {$event_details}
                        </div>
                        <p style='font-size: 11px; color: #64748b; margin-top: 20px;'>Please reply to administration if you have any questions.</p>
                    </div>
                </div>";
                
                $this->mail->send();
                $success_count++;
            } catch (Exception $e) {
                continue;
            }
        }
        return $success_count;
    }

    /**
     * TARGET ROUTE 3: Sends an isolated balance update notice to a single parent
     */
    public function sendSingleTestEmail($recipient_email, $student_name, $parent_name, $balance) {
        try {
            $this->mail->clearAddresses();
            
            // SYSTEM SETS TARGET RECIPIENT DYNAMICALLY:
            $this->mail->addAddress($recipient_email);
            
            $this->mail->Subject = "Outstanding School Fees Statement Update";

            // Premium HTML Email Statement Template
            $this->mail->Body = "
            <div style='font-family: \"Segoe UI\", Tahoma, Geneva, Verdana, sans-serif; padding: 30px; border: 1px solid #cbd5e1; border-radius: 12px; max-width: 550px; margin: 20px auto; background-color: #ffffff;'>
                <div style='border-bottom: 2px solid #ef4444; padding-bottom: 15px; margin-bottom: 20px;'>
                    <h2 style='color: #1e293b; margin: 0; font-size: 20px;'>💳 Account Balance Update</h2>
                    <span style='color: #ef4444; font-size: 11px; font-weight: bold; letter-spacing: 0.5px; text-transform: uppercase;'>Spotnet Fees Administration Portal</span>
                </div>
                
                <p style='color: #334155; font-size: 14px; line-height: 1.6;'>Hello <strong>Mr./Ms. {$parent_name}</strong>,</p>
                
                <p style='color: #334155; font-size: 14px; line-height: 1.6;'>This is an administrative statement notification generated regarding the outstanding school fees account balance for your child, <strong>{$student_name}</strong>.</p>
                
                <div style='background-color: #fdf2f2; border: 1px dashed #f87171; padding: 18px; border-radius: 8px; margin: 20px 0; color: #991b1b; font-size: 15px;'>
                    <strong>Current Balance Due:</strong> 
                    <span style='font-size: 18px; font-weight: bold; color: #b91c1c; display: block; margin-top: 5px;'>UGX " . number_format($balance) . "</span>
                </div>
                
                <p style='color: #475569; font-size: 13px; line-height: 1.5;'>Please make arrangements to clear this outstanding amount at your earliest convenience to avoid any academic disruption.</p>
                
                <hr style='border: none; border-top: 1px solid #f1f5f9; margin: 25px 0;'>
                <span style='font-size: 11px; color: #94a3b8; text-transform: uppercase; display: block; text-align: center;'>Automated System Output via sendtoosxent@gmail.com</span>
            </div>";

            return $this->mail->send();
        } catch (Exception $e) {
            log_message('error', "Single statement email dispatch failed: " . $this->mail->ErrorInfo);
            return false;
        }
    }
}