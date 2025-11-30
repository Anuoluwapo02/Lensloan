<?php include('db_connect.php'); ?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="row">
            <!-- FORM Panel -->
            <div class="col-md-4">
                <form action="" id="manage-department">
                    <div class="card">
                        <div class="card-header">
                            Department Form
                        </div>
                        <div class="card-body">
                            <input type="hidden" name="id">
                            <div class="form-group">
                                <label class="control-label">Department Name</label>
                                <textarea name="department_name" id="" cols="30" rows="2" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Description</label>
                                <textarea name="description" id="" cols="30" rows="2" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-md-12">
                                    <button class="btn btn-primary col-sm-4 offset-md-2"> Save</button>
                                    <button class="btn btn-default col-sm-4" type="button" onclick="_reset()"> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- FORM Panel -->

            <!-- Table Panel -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">Department</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $i = 1;
                                $departments = $conn->query("SELECT * FROM departments ORDER BY id ASC");
                                while($row = $departments->fetch_assoc()):
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $i++ ?></td>
                                    <td class="">
                                        <p>Department Name: <b><?php echo $row['department_name'] ?></b></p>
                                        <p>Description: <b><?php echo $row['description'] ?></b></p>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-primary edit_department" type="button" data-id="<?php echo $row['id'] ?>" data-department_name="<?php echo $row['department_name'] ?>" data-description="<?php echo $row['description'] ?>"><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-danger delete_department" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Table Panel -->
        </div>
    </div>
</div>

<style>
    td {
        vertical-align: middle !important;
    }
    td p {
        margin: unset;
    }
</style>

<script>
    function _reset() {
        $('[name="id"]').val('');
        $('#manage-department').get(0).reset();
    }
    
    $('#manage-department').submit(function(e) {
        e.preventDefault();
        start_load();
        $.ajax({
            url: 'add_dept.php?action=save_department',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Data successfully added", 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else if (resp == 2) {
                    alert_toast("Data successfully updated", 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                }
            }
        });
    });

    $('.edit_department').click(function() {
        start_load();
        var form = $('#manage-department');
        form.get(0).reset();
        form.find("[name='id']").val($(this).attr('data-id'));
        form.find("[name='department_name']").val($(this).attr('data-department_name'));
        form.find("[name='description']").val($(this).attr('data-description'));
        end_load();
    });

    $('.delete_department').click(function() {
        _conf("Are you sure to delete this department?", "delete_department", [$(this).attr('data-id')]);
    });

    function delete_department(id) {
        start_load();
        $.ajax({
            url: 'add_dept.php?action=delete_department',
            method: 'POST',
            data: { id: id },
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Data successfully deleted", 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                }
            }
        });
    }
</script>
