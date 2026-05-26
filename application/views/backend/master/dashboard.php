<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/entypo.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b, #111827);
            min-height:100vh;
            padding:30px;
            color:#fff;
        }

        .dashboard-wrapper{
            background: rgba(255,255,255,0.06);
            border:1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            border-radius:24px;
            padding:30px;
            box-shadow:0 8px 32px rgba(0,0,0,0.3);
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
            flex-wrap:wrap;
        }

        .topbar h2{
            font-weight:700;
            font-size:30px;
            color:#fff;
        }

        .topbar h2 i{
            color:#38bdf8;
            margin-right:10px;
        }

        .logout-btn{
            background:linear-gradient(135deg,#ef4444,#dc2626);
            border:none;
            padding:12px 20px;
            color:#fff;
            border-radius:12px;
            font-weight:600;
            transition:0.3s ease;
            text-decoration:none;
        }

        .logout-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 6px 20px rgba(239,68,68,0.4);
            color:#fff;
        }

        .alert{
            border-radius:14px;
            border:none;
            padding:15px;
            font-weight:500;
        }

        .custom-table{
            width:100%;
            border-collapse:separate;
            border-spacing:0 14px;
        }

        .custom-table thead th{
            border:none;
            color:#cbd5e1;
            font-size:13px;
            text-transform:uppercase;
            letter-spacing:1px;
            padding:15px;
        }

        .custom-table tbody tr{
            background: rgba(255,255,255,0.05);
            transition:0.3s ease;
            border-radius:18px;
        }

        .custom-table tbody tr:hover{
            transform:scale(1.01);
            background: rgba(255,255,255,0.08);
        }

        .custom-table td{
            padding:18px 15px;
            vertical-align:middle;
            border:none;
            color:#fff;
        }

        .custom-table tr td:first-child{
            border-top-left-radius:18px;
            border-bottom-left-radius:18px;
        }

        .custom-table tr td:last-child{
            border-top-right-radius:18px;
            border-bottom-right-radius:18px;
        }

        .form-control{
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.12);
            color:#fff;
            border-radius:12px;
            height:45px;
        }

        .form-control:focus{
            border-color:#38bdf8;
            box-shadow:0 0 0 3px rgba(56,189,248,0.2);
            background:rgba(255,255,255,0.1);
            color:#fff;
        }

        select.form-control option{
            color:#000;
        }

        .school-number{
            font-weight:700;
            color:#38bdf8;
        }

        .badge-status{
            padding:8px 14px;
            border-radius:50px;
            font-size:12px;
            font-weight:600;
            display:inline-block;
        }

        .active-badge{
            background:rgba(34,197,94,0.2);
            color:#4ade80;
        }

        .expired-badge{
            background:rgba(239,68,68,0.2);
            color:#f87171;
        }

        .warning-row{
            border-left:4px solid #f59e0b;
        }

        .update-btn{
            width:100%;
            border:none;
            padding:12px;
            border-radius:12px;
            background:linear-gradient(135deg,#3b82f6,#2563eb);
            color:#fff;
            font-weight:600;
            transition:0.3s ease;
        }

        .update-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 8px 24px rgba(59,130,246,0.4);
        }

        .empty-state{
            text-align:center;
            padding:50px;
            color:#cbd5e1;
        }

        .empty-state i{
            font-size:60px;
            margin-bottom:15px;
            color:#64748b;
        }

        @media(max-width:768px){

            body{
                padding:15px;
            }

            .dashboard-wrapper{
                padding:20px;
            }

            .topbar{
                gap:15px;
            }

            .topbar h2{
                font-size:24px;
            }

            .custom-table{
                display:block;
                overflow-x:auto;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="dashboard-wrapper">

        <!-- HEADER -->
        <div class="topbar">
            <h2>
                <i class="entypo-globe"></i>
                EdLink Vendor Management
            </h2>

            <a href="<?php echo base_url(); ?>index.php/master/login/logout" class="logout-btn">
                <i class="entypo-logout"></i> Logout
            </a>
        </div>

        <!-- FLASH MESSAGE -->
        <?php if($this->session->flashdata('flash_message')): ?>
            <div class="alert alert-success">
                <i class="entypo-check"></i>
                <?php echo $this->session->flashdata('flash_message'); ?>
            </div>
        <?php endif; ?>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>School Number</th>
                        <th>School Name</th>
                        <th>Status</th>
                        <th>Expiry Date</th>
                        <th>Time Left</th>
                        <th width="170">Action</th>
                    </tr>
                </thead>

                <?php 
                        foreach($schools as $row): 
                            // Calculate days remaining
                            $today = time();
                            $expiry = strtotime($row['expiry_date']);
                            $diff = $expiry - $today;
                            $days_left = round($diff / (60 * 60 * 24));
                            
                            // Highlight if expiring in less than 7 days
                            $warning_class = ($days_left <= 7) ? 'expiry-warning' : '';
                        ?>
                        <tr class="<?php echo $warning_class; ?>">
                            <?php echo form_open(base_url() . 'index.php/master/update_school/' . $row['id']); ?>
                            
                            <td style="vertical-align: middle;">
                                <input type="text" name="school_number" class="form-control" value="<?php echo $row['school_number']; ?>" style="font-weight: bold; color: #1a73e8;">
                            </td>
                            
                            <td style="vertical-align: middle;">
                                <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                            </td>
                            
                            <td style="vertical-align: middle;">
                                <select name="status" class="form-control">
                                    <option value="active" <?php if($row['status'] == 'active') echo 'selected'; ?>>Active</option>
                                    <option value="inactive" <?php if($row['status'] == 'inactive') echo 'selected'; ?>>Suspended</option>
                                </select>
                            </td>
                            
                            <td style="vertical-align: middle;">
                                <input type="date" name="expiry_date" class="form-control" value="<?php echo $row['expiry_date']; ?>" required>
                            </td>

                            <td style="vertical-align: middle;">
                                <?php if($days_left > 0): ?>
                                    <span class="badge badge-info"><?php echo $days_left; ?> Days Left</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">EXPIRED</span>
                                <?php endif; ?>
                            </td>
                            
                            <td style="vertical-align: middle;">
                                <button type="submit" class="btn btn-blue btn-block">
                                    <i class="entypo-check"></i> Update
                                </button>
                            </td>
                            
                            <?php echo form_close(); ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

            </table>
        </div>

        <!-- EMPTY STATE -->
        <?php if(empty($schools)): ?>

            <div class="empty-state">
                <i class="entypo-database"></i>
                <h3>No Schools Found</h3>
                <p>No schools registered in EdLink yet.</p>
            </div>

        <?php endif; ?>

    </div>
</div>

</body>
</html>