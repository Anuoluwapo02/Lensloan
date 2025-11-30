<?php include 'db_connect.php'; ?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <large class="card-title">
                    <b>Loans List</b>
                    <button class="btn btn-primary col-md-2 float-right" type="button" id="new_loan">
                        <i class="fa fa-plus"></i> New Loan
                    </button>
                </large>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="loan-list">
                        <colgroup>
                            <col width="5%">
                            <col width="20%">
                            <col width="10%">
                            <col width="10%">
                            <col width="10%">
                            <col width="10%">
                            <col width="10%">
                            <col width="15%">
                            <col width="10%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Member</th>
                                <th class="text-center">Loan Amount</th>
                                <th class="text-center">Interest (%)</th>
                                <th class="text-center">Total Repayment</th>
                                <th class="text-center">Amount Repaid</th>
                                <th class="text-center">Balance</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Repayment (Months)</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $qry = $conn->query("SELECT l.*, m.fullname FROM loans l 
                                                 INNER JOIN members m ON l.account_number = m.salary_account_number 
                                                 ORDER BY l.loan_id ASC");
                            while ($row = $qry->fetch_assoc()):
                                $total_repaid = $conn->query("SELECT SUM(repayment_amount) AS total_repaid FROM loan_repayments WHERE loan_id = '{$row['loan_id']}'")
                                                      ->fetch_assoc()['total_repaid'] ?? 0;
                                $remaining_balance = $row['total_amount'] - $total_repaid;
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $i++; ?></td>
                                <td><?php echo $row['fullname']; ?></td>
                                <td><?php echo number_format($row['amount'], 2); ?></td>
                                <td><?php echo $row['interest']; ?>%</td>
                                <td><?php echo number_format($row['total_amount'], 2); ?></td>
                                <td><?php echo number_format($total_repaid, 2); ?></td>
                                <td><?php echo number_format($remaining_balance, 2); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['application_date'])); ?></td>
                                <td><?php echo $row['repayment_period']; ?></td>
                                <td class="text-center">
                                    <button class="btn btn-info repay_loan" type="button" data-id="<?php echo $row['loan_id']; ?>">
                                        <i class="fa fa-wallet"></i> Repay Loan
                                    </button>
                                    <button class="btn btn-danger delete_loan" type="button" data-id="<?php echo $row['loan_id']; ?>">
                                        <i class="fa fa-trash"></i>
                                    </button>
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
    $('#loan-list').dataTable();

    $('#new_loan').click(function () {
        uni_modal("New Loan Application", "memberloan.php", 'max');
    });

    $('.repay_loan').click(function () {
        let loanId = $(this).attr('data-id');
        uni_modal("Repay Loan", "loan_repayment.php?id=" + loanId, 'max');
    });

    $('.delete_loan').click(function () {
        _conf("Are you sure you want to delete this loan?", "delete_loan", [$(this).attr('data-id')]);
    });

    function delete_loan(id) {
        start_load();
        $.ajax({
            url: 'delete_loan.php',
            method: 'POST',
            data: { id: id },
            success: function (resp) {
                if (resp == 1) {
                    alert_toast("Loan successfully deleted", 'success');
                    setTimeout(function () {
                        location.reload();
                    }, 1500);
                }
            }
        });
    }
</script>
