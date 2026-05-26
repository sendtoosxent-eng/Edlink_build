<div class="row">

    <div class="col-md-4">

        <div class="panel panel-primary">

            <div class="panel-heading" style="padding:15px;">
                <i class="fa fa-calendar-plus-o"></i>
                <strong> <?php echo get_phrase('create_new_event'); ?></strong>
            </div>

            <div class="panel-body">

                <?php echo form_open(
                    base_url().'admin/circular/insert',
                    array(
                        'class' => 'form-horizontal form-groups-bordered validate'
                    )
                );?>

                <div class="form-group" style="padding: 0 15px;">

                    <label class="control-label" style="margin-bottom: 5px;">
                        <?php echo get_phrase('event_title'); ?>
                    </label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        placeholder="Enter Event Title"
                        required
                    >

                </div>

                <div class="form-group" style="padding: 0 15px;">

                    <label class="control-label" style="margin-bottom: 5px;">
                        <?php echo get_phrase('reference_no'); ?>
                    </label>

                    <input
                        type="text"
                        name="reference"
                        class="form-control"
                        placeholder="Enter Reference Number"
                        required
                    >

                </div>

                <div class="form-group" style="padding: 0 15px;">

                    <label class="control-label" style="margin-bottom: 5px;">
                        <?php echo get_phrase('event_content'); ?>
                    </label>

                    <textarea
                        name="content"
                        class="form-control"
                        rows="7"
                        placeholder="Write event details here..."
                        required
                    ></textarea>

                </div>

                <div class="form-group" style="padding: 0 15px;">

                    <label class="control-label" style="margin-bottom: 5px;">
                        <?php echo get_phrase('event_date'); ?>
                    </label>

                    <input
                        type="date"
                        name="date"
                        class="form-control"
                        value="<?php echo date('Y-m-d');?>"
                        required
                    >

                </div>

                <div class="form-group" style="padding: 0 15px; margin-top:20px;">

                    <button
                        type="submit"
                        class="btn btn-primary btn-block"
                        style="padding:12px;font-size:14px;font-weight:bold;border-radius:5px;"
                    >
                        <i class="fa fa-plus-circle"></i>
                        <?php echo get_phrase('publish_event'); ?>
                    </button>

                </div>

                <?php echo form_close();?>

            </div>

        </div>

    </div>



    <div class="col-md-8">

        <div class="panel panel-default">

            <div class="panel-heading" style="padding:15px;">

                <i class="fa fa-bullhorn"></i>
                <strong> <?php echo get_phrase('school_events'); ?></strong>

            </div>

            <div class="panel-body table-responsive">

                <table
                    id="example23"
                    class="table table-striped table-bordered"
                >

                    <thead style="background:#f5f5f5;">

                        <tr>

                            <th width="5%">#</th>

                            <th width="20%">
                                <?php echo get_phrase('title'); ?>
                            </th>

                            <th width="15%">
                                <?php echo get_phrase('reference'); ?>
                            </th>

                            <th width="35%">
                                <?php echo get_phrase('details'); ?>
                            </th>

                            <th width="10%">
                                <?php echo get_phrase('date'); ?>
                            </th>

                            <th width="15%">
                                <?php echo get_phrase('actions'); ?>
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $count = 1;

                        foreach($select_circular as $key => $circular):
                        ?>

                        <tr>

                            <td>
                                <?php echo $count++;?>
                            </td>

                            <td>
                                <strong>
                                    <?php echo $circular['title'];?>
                                </strong>
                            </td>

                            <td>
                                <span class="label label-info">
                                    <?php echo $circular['reference'];?>
                                </span>
                            </td>

                            <td style="line-height:1.7;">

                                <?php
                                echo substr(
                                    strip_tags($circular['content']),
                                    0,
                                    120
                                );

                                if(strlen($circular['content']) > 120){
                                    echo '...';
                                }
                                ?>

                            </td>

                            <td>

                                <span class="badge badge-success">
                                    <?php echo date(
                                        'd M Y',
                                        strtotime($circular['date'])
                                    );?>
                                </span>

                            </td>

                            <td>

                                <div style="display: flex; gap: 4px;">

                                    <a
                                        onclick="showAjaxModal('<?php echo base_url();?>modal/popup/edit_circular/<?php echo $circular['circular_id'];?>')"
                                        class="btn btn-info btn-xs"
                                        title="Edit"
                                    >
                                        <i class="fa fa-pencil"></i>
                                    </a>

                                    <a
                                        href="<?php echo base_url();?>admin/circular/delete/<?php echo $circular['circular_id'];?>"
                                        onclick="return confirm('Are you sure you want to delete this event?');"
                                        class="btn btn-danger btn-xs"
                                        title="Delete"
                                    >
                                        <i class="fa fa-trash"></i>
                                    </a>

                                    <a
                                        href="<?php echo base_url();?>admin/send_event_email/<?php echo $circular['circular_id'];?>"
                                        onclick="return confirm('Send this event notification to all parents?');"
                                        class="btn btn-success btn-xs"
                                        title="Send Email"
                                    >
                                        <i class="fa fa-envelope"></i>
                                    </a>

                                </div>

                            </td>

                        </tr>

                        <?php endforeach;?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>