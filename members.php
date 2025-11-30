<?php include 'db_connect.php' ?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <large class="card-title">
                    <b>Members List</b>
                    <button class="btn btn-primary col-md-2 float-right" type="button" id="new_member"><i class="fa fa-plus"></i> New Member</button>
                </large>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="member-list">
                        <colgroup>
                            <col width="5%">
                            <col width="15%"> <!-- Add Contribution Button -->
                            <col width="20%"> <!-- Full Name -->
                            <col width="15%">
                            <col width="10%">
                            <col width="15%">
                            <col width="20%">
                            <col width="10%">
                            <col width="5%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Add Contribution</th>
                                <th class="text-center">Full Name</th>
                                <th class="text-center">Department</th>
                                <th class="text-center">Phone Number</th>
                                <th class="text-center">NIN</th>
                                <th class="text-center">Date of Birth</th>
                                <th class="text-center">Next of Kin Details</th>
                                <th class="text-center">Date Joined</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $i = 1;
                                $qry = $conn->query("SELECT * FROM members ORDER BY id ASC");
                                while($row = $qry->fetch_assoc()):
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $i++ ?></td>
                                <td class="text-center">
                                    <button class="btn btn-info add_contribution" type="button" data-id="<?php echo $row['id'] ?>">
                                        <i class="fa fa-wallet"></i> Add Contribution
                                    </button>
                                </td>
                                <td><?php echo $row['fullname'] ?></td>
                                <td><?php echo $row['department'] ?></td>
                                <td><?php echo $row['phone_number'] ?></td>
                                <td><?php echo $row['nin'] ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['dob'])) ?></td>
                                <td>
                                    <p><b>Name:</b> <?php echo $row['next_of_kin_name'] ?></p>
                                    <p><b>Contact:</b> <?php echo $row['next_of_kin_contact'] ?></p>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['date_joined'])) ?></td>
                                <td class="text-center">
                                    <button class="btn btn-success agreement" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-check-square"></i></button> 
                                    <button class="btn btn-primary edit_member" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-danger delete_member" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    td p {
        margin: unset;
    }
    td {
        vertical-align: middle !important;
    }
</style>

<script>
    $('#member-list').dataTable();

    $('#new_member').click(function() {
        uni_modal("New Member", "manage_member.php", 'mid-large');
    });

    $('.edit_member').click(function() {
        uni_modal("Edit Member", "manage_member.php?id=" + $(this).attr('data-id'), 'mid-large');
    });

    $('.delete_member').click(function() {
        _conf("Are you sure to delete this member?", "delete_member", [$(this).attr('data-id')]);
    });

    $('.add_contribution').click(function() {
        let memberId = $(this).attr('data-id');
        uni_modal("Add Contribution", "add_contributions.php?id=" + memberId, 'mid-large');
    });

    $('.agreement').click(function() {
        let memberId = $(this).attr('data-id');
        uni_modal("Member Agreement", "member_agreements.php?id=" + memberId, 'mid-large');
    });

    function delete_member(id) {
        start_load();
        $.ajax({
            url: 'delete_member.php',
            method: 'POST',
            data: { id: id },
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Member successfully deleted", 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                }
            }
        });
    }
</script>
