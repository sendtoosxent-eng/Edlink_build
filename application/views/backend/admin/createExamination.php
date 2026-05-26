<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

<div class="row bg-title no-print" style="margin-bottom: 20px;">
    <div class="col-md-12">
        <h4 class="page-title">📅 Academic Examination Sessions Manager</h4>
    </div>
</div>

<div class="row">
    <div class="col-sm-5 no-print">
        <div class="white-box" style="border-top: 3px solid #011b42;">
            <h3 class="box-title" style="color: #011b42; font-weight: 700; margin-bottom: 20px;">
                <i class="ti-plus p-r-5"></i> Create New Exam Term
            </h3>

            <?php echo form_open(base_url() . 'index.php/admin/createExamination/create', array('class' => 'form-material form-horizontal validate'));?>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="col-md-12" style="font-weight: 600; color: #011b42; padding-left: 0;">
                        <?php echo get_phrase('Title / Exam Session Name');?>
                    </label>
                    <div class="col-sm-12" style="padding-left: 0; padding-right: 0;">
                        <input name="name" type="text" class="form-control" placeholder="e.g. End of Term I Exams" required style="height: 38px;">
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="col-md-12" style="font-weight: 600; color: #011b42; padding-left: 0;">
                        <?php echo get_phrase('Description / Directives');?>
                    </label>
                    <div class="col-sm-12" style="padding-left: 0; padding-right: 0;">
                        <textarea rows="3" class="form-control" name="comment" placeholder="Provide context comments or targets..." required></textarea>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 25px;">
                    <label class="col-md-12" style="font-weight: 600; color: #011b42; padding-left: 0;">
                        <?php echo get_phrase('Date of Commencement');?>
                    </label>
                    <div class="col-sm-12" style="padding-left: 0; padding-right: 0;">
                        <input class="form-control" name="timestamp" type="date" value="<?php echo date('Y-m-d');?>" required style="height: 38px;">
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 0;">
                    <button type="submit" class="btn btn-success btn-block" style="background-color: #011b42; border-color: #011b42; font-weight: 700; height: 40px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="fa fa-plus p-r-5"></i> <?php echo get_phrase('Save Exam Session');?>
                    </button>
                </div>
            <?php echo form_close();?>
        </div>
    </div>
    
    <div class="col-sm-7">
        <div class="white-box" style="border-top: 3px solid #f0ad4e;">
            <h3 class="box-title" style="color: #011b42; font-weight: 700; margin-bottom: 20px;">
                <i class="ti-list p-r-5"></i> Registered Examination Terms
            </h3>

            <div class="table-responsive">
                <table id="examinationSystemTable" class="table table-striped table-bordered layman-table" style="width:100%">
                    <thead>
                        <tr style="background: #011b42; color: #ffffff;">
                            <th style="color: #fff; width: 8%;" class="text-center">#</th>
                            <th style="color: #fff; width: 30%;"><?php echo get_phrase('Title');?></th>
                            <th style="color: #fff;"><?php echo get_phrase('Description');?></th>
                            <th style="color: #fff; width: 18%;"><?php echo get_phrase('Date');?></th>
                            <th style="color: #fff; width: 15%;" class="text-center no-print"><?php echo get_phrase('Options');?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $count = 1; 
                        $exams = $this->db->get('exam')->result_array();
                        foreach ($exams as $row): 
                        ?>
                        <tr>
                            <td class="text-center" style="font-weight: 700; vertical-align: middle;"><?php echo $count++;?></td>
                            <td style="font-weight: 600; color: #011b42; text-transform: uppercase; vertical-align: middle;">
                                <?php echo $row['name'];?>
                            </td>
                            <td style="vertical-align: middle; font-size: 13px; color: #555;">
                                <?php echo $row['comment'];?>
                            </td>
                            <td style="vertical-align: middle; font-weight: 600;">
                                <span class="text-muted"><i class="ti-calendar p-r-5"></i></span>
                                <?php echo date('d-M-Y', strtotime($row['timestamp']));?>
                            </td>
                            <td class="text-center no-print" style="vertical-align: middle;">
                                <button type="button" onclick="showAjaxModal('<?php echo base_url();?>index.php/modal/popup/edit_exam/<?php echo $row['exam_id'];?>')" class="btn btn-info btn-outline btn-sm" style="padding: 4px 8px; margin-right: 2px;" title="Edit Module">
                                    <i class="ti-pencil"></i>
                                </button>
                                <a href="<?php echo base_url();?>index.php/admin/createExamination/delete/<?php echo $row['exam_id'];?>" onclick="return confirm('Are you completely sure you want to delete this examination ledger? All connected marks data will be unlinked!');" class="btn btn-danger btn-outline btn-sm" style="padding: 4px 8px;" title="Remove Records">
                                    <i class="ti-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs4@1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#examinationSystemTable')) {
        $('#examinationSystemTable').DataTable().destroy();
    }

    $('#examinationSystemTable').DataTable({
        "paging": true,
        "ordering": true,
        "info": true,
        "searching": true,
        "pageLength": 10,
        "dom": "<'row no-print'<'col-sm-12'f>>" +
               "<'row'<'col-sm-12'tr>>" +
               "<'row no-print'<'col-sm-5'i><'col-sm-7'p>>",
        "language": {
            "search": "🔍 Search Exams: "
        }
    });
});
</script>

<style>
/* Dashboard Framework Design Polish Elements */
.white-box {
    background: #ffffff;
    padding: 25px;
    margin-bottom: 25px;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.layman-table th {
    padding: 12px 10px !important;
    font-size: 13px;
    letter-spacing: 0.3px;
}
.layman-table td {
    padding: 10px !important;
}

/* Form input styling tweaks */
.form-control:focus {
    border-color: #011b42 !important;
    box-shadow: none;
}

@media print {
    .no-print {
        display: none !important;
    }
    .white-box {
        box-shadow: none !important;
        padding: 0 !important;
    }
}
</style>