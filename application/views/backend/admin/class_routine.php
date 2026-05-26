<div class="row" style="padding: 10px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    
    <div class="col-md-4" style="margin-bottom: 20px;">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <h3 style="margin: 0 0 5px 0; font-weight: 700; color: #011b42; font-size: 18px;">✨ Create Schedule Block</h3>
            <p style="color: #64748b; font-size: 12px; margin-bottom: 20px;">Add a fresh lesson mapping target row securely to the database matrix.</p>
            
            <?php echo form_open(base_url() . 'index.php?admin/class_routine/create'); ?>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 5px;">Select Class</label>
                    <select name="class_id" style="width: 100%; height: 40px; border-radius: 6px; border: 1px solid #cbd5e1; padding: 0 10px;" required>
                        <option value="">-- Choose Class --</option>
                        <?php 
                        $classes = $this->db->get('class')->result_array();
                        foreach($classes as $c): ?>
                            <option value="<?php echo $c['class_id']; ?>"><?php echo $c['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 5px;">Select Subject</label>
                    <select name="subject_id" style="width: 100%; height: 40px; border-radius: 6px; border: 1px solid #cbd5e1; padding: 0 10px;" required>
                        <option value="">-- Choose Subject --</option>
                        <?php 
                        $subjects = $this->db->get('subject')->result_array();
                        foreach($subjects as $s): ?>
                            <option value="<?php echo $s['subject_id']; ?>"><?php echo $s['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 5px;">Target Weekday</label>
                    <select name="day" style="width: 100%; height: 40px; border-radius: 6px; border: 1px solid #cbd5e1; padding: 0 10px;" required>
                        <option value="">-- Choose Day --</option>
                        <option value="monday">Monday</option>
                        <option value="tuesday">Tuesday</option>
                        <option value="wednesday">Wednesday</option>
                        <option value="thursday">Thursday</option>
                        <option value="friday">Friday</option>
                        <option value="saturday">Saturday</option>
                    </select>
                </div>

                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label style="display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 5px;">Start Time</label>
                        <input type="time" name="time_start" style="width: 100%; height: 40px; border-radius: 6px; border: 1px solid #cbd5e1; padding: 0 10px;" required />
                    </div>
                    <div style="flex: 1;">
                        <label style="display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 5px;">End Time</label>
                        <input type="time" name="time_end" style="width: 100%; height: 40px; border-radius: 6px; border: 1px solid #cbd5e1; padding: 0 10px;" required />
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 5px;">Classroom / Room Label</label>
                    <input type="text" name="room_id" placeholder="e.g. Rm 4B" style="width: 100%; height: 40px; border-radius: 6px; border: 1px solid #cbd5e1; padding: 0 10px;" />
                </div>

                <button type="submit" style="width: 100%; height: 44px; background: #011b42; color: #ffffff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
                    💾 Save Assignment Slot
                </button>

            <?php echo form_close(); ?>
        </div>
    </div>

    <div class="col-md-8" style="margin-bottom: 20px;">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <h3 style="margin: 0 0 5px 0; font-weight: 700; color: #011b42; font-size: 18px;">📋 Active Institutional Matrix</h3>
            <p style="color: #64748b; font-size: 12px; margin-bottom: 20px;">Live master roster display tracking system running logs sorted by day rows.</p>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0; background: #f8fafc;">
                            <th style="padding: 12px; color: #475569; font-weight: 700; font-size: 12px; text-transform: uppercase; width: 20%;">Day</th>
                            <th style="padding: 12px; color: #475569; font-weight: 700; font-size: 12px; text-transform: uppercase; width: 80%;">Scheduled Lessons Blocks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $weekdays = array('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday');
                        foreach($weekdays as $day):
                        ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 15px; font-weight: 700; color: #011b42; text-transform: capitalize; vertical-align: top;">
                                <?php echo $day; ?>
                            </td>
                            <td style="padding: 15px; vertical-align: middle;">
                                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                    <?php 
                                    // Fetch base configurations cleanly without problematic SQL JOIN hooks
                                    $this->db->where('day', $day);
                                    $this->db->order_by('time_start', 'ASC');
                                    $entries = $this->db->get('class_routine')->result_array();

                                    if(!empty($entries)):
                                        foreach($entries as $row):
                                            // Safe explicit queries fallback variables
                                            $sub = $this->db->get_where('subject', array('subject_id' => $row['subject_id']))->row();
                                            $cls = $this->db->get_where('class', array('class_id' => $row['class_id']))->row();
                                            
                                            $s_name = isset($sub) ? $sub->name : 'Unknown Subject';
                                            $c_name = isset($cls) ? $cls->name : 'N/A';
                                    ?>
                                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; min-width: 160px; position: relative;">
                                            <div style="font-weight: 700; color: #011b42; font-size: 13px; display: flex; justify-content: space-between;">
                                                <span><?php echo $s_name; ?></span>
                                                <a href="<?php echo base_url(); ?>index.php?admin/class_routine/delete/<?php echo $row['class_routine_id']; ?>" onclick="return confirm('Delete record?')" style="color: #ef4444; text-decoration: none; font-size: 11px;">✕</a>
                                            </div>
                                            <div style="font-size: 11px; color: #64748b; margin: 2px 0 6px 0;">
                                                Class: <strong><?php echo $c_name; ?></strong>
                                                <?php if(!empty($row['room_id'])): ?> | Rm: <?php echo $row['room_id']; ?><?php endif; ?>
                                            </div>
                                            <span style="display: inline-block; font-size: 10px; font-weight: 700; color: #2563eb; background: #eff6ff; padding: 2px 6px; border-radius: 4px;">
                                                <?php echo date("g:i A", strtotime($row['time_start'])); ?> - <?php echo date("g:i A", strtotime($row['time_end'])); ?>
                                            </span>
                                        </div>
                                    <?php 
                                        endforeach;
                                    else: 
                                    ?>
                                        <span style="color: #94a3b8; font-size: 12px; font-style: italic;">No classes allocated...</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>