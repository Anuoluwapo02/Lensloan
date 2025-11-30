<?php include 'db_connect.php'; ?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <large class="card-title">
                    <b>Member Agreements</b>
                </large>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="agreement-list">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Full Name</th>
                                <th class="text-center">Department</th>
                                <th class="text-center">Phone Number</th>
                                <th class="text-center">Deduction Amount (₦)</th>
                                <th class="text-center">Agreement Date</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $i = 1;
                                $qry = $conn->query("SELECT ma.id AS agreement_id, m.id AS member_id, m.fullname AS member_name, m.department AS member_department, m.phone_number AS member_phone, ma.deduction_amount, ma.agreement_date, ma.status FROM member_agreements ma INNER JOIN members m ON ma.member_id = m.id;");
                                while($row = $qry->fetch_assoc()):
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $i++; ?></td>
                                <td><?php echo $row['member_name']; ?></td>
                                <td><?php echo $row['member_department']; ?></td>
                                <td><?php echo $row['member_phone']; ?></td>
                                <td class="text-right"><?php echo number_format($row['deduction_amount'], 2); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['agreement_date'])); ?></td>
                                <td class="text-center">
                                    <?php if ($row['status'] == 'agreed'): ?>
                                        <span class="badge badge-success">Agreed</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Declined</span>
                                    <?php endif; ?>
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

<script>
    // Initialize DataTable for better table UI
    $('#agreement-list').dataTable();
</script>
