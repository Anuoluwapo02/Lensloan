<?php include 'db_connect.php' ?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <large class="card-title">
                    <b>Member Contributions</b>
                </large>
                <div>
                    <!-- Filters -->
                    <select id="filter-department" class="form-control form-control-sm d-inline-block" style="width: 200px;">
                        <option value="">All Departments</option>
                        <?php
                        $deptQry = $conn->query("SELECT DISTINCT department FROM members");
                        while ($dept = $deptQry->fetch_assoc()):
                        ?>
                            <option value="<?php echo $dept['department']; ?>">
                                <?php echo $dept['department']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <input type="month" id="filter-month" class="form-control form-control-sm d-inline-block" style="width: 150px;" />
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5>Total Contributions: ₦<span id="total-contributions">0.00</span></h5>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="contributions-list">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Full Name</th>
                                <th class="text-center">Department</th>
                                <th class="text-center">Phone Number</th>
                                <th class="text-center">Contributed Amount (₦)</th>
                                <th class="text-center">Month</th>
                                <th class="text-center">Total Contributions (₦)</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $totalContributions = 0;

                            $qry = $conn->query("
                                SELECT 
                                    c.id AS contribution_id,
                                    m.fullname AS member_name,
                                    m.department AS member_department,
                                    m.phone_number AS member_phone,
                                    c.contribution_amount AS contribution_amount,
                                    c.month AS contribution_month,
                                    c.salary_account_number AS salary_account_number,
                                    SUM(c.contribution_amount) AS total_contribution
                                FROM contributions c
                                JOIN members m ON m.id = c.member_id
                                GROUP BY c.id
                                ORDER BY m.fullname ASC
                            ");

                            while ($row = $qry->fetch_assoc()):
                                $totalContributions += $row['total_contribution'];
                            ?>
                                <tr 
                                    data-id="<?php echo $row['contribution_id']; ?>" 
                                    data-department="<?php echo strtolower($row['member_department']); ?>" 
                                    data-month="<?php echo $row['contribution_month']; ?>" 
                                    data-amount="<?php echo $row['contribution_amount']; ?>" 
                                    data-account="<?php echo $row['salary_account_number']; ?>">
                                    <td class="text-center"><?php echo $i++; ?></td>
                                    <td><?php echo $row['member_name']; ?></td>
                                    <td><?php echo $row['member_department']; ?></td>
                                    <td><?php echo $row['member_phone']; ?></td>
                                    <td class="text-right"><?php echo number_format($row['contribution_amount'], 2); ?></td>
                                    <td class="text-center"><?php echo $row['contribution_month']; ?></td>
                                    <td class="text-right"><?php echo number_format($row['total_contribution'], 2); ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-danger btn-sm delete-contribution"><i class="fa fa-trash"></i> Delete</button>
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
$(document).ready(function () {
    let table = $('#contributions-list').DataTable();

    $('#total-contributions').text('<?php echo number_format($totalContributions, 2); ?>');

    // Custom search filter
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        let selectedDept = $('#filter-department').val().toLowerCase();
        let selectedMonth = $('#filter-month').val();

        let rowDept = $(table.row(dataIndex).node()).data('department'); // Access using .data()
        let rowMonth = $(table.row(dataIndex).node()).data('month');

        let deptMatch = selectedDept === "" || rowDept === selectedDept;
        let monthMatch = selectedMonth === "" || rowMonth === selectedMonth;

        return deptMatch && monthMatch;
    });

    // Apply filters
    $('#filter-department, #filter-month').on('change', function () {
        table.draw();
    });

    // Delete contribution
    $('#contributions-list').on('click', '.delete-contribution', function () {
        let row = $(this).closest('tr');
        let contribution_id = row.data('id'); // Using .data() instead of attr()
        let amount = row.data('amount');
        let salary_account_number = row.data('account');

        if (confirm("Are you sure you want to delete this contribution?")) {
            $.ajax({
                url: 'delete_contribution.php',
                method: 'POST',
                data: { id: contribution_id, amount: amount, salary_account_number: salary_account_number },
                success: function (response) {
                    if (response == 1) {
                        alert("Contribution deleted successfully.");
                        table.row(row).remove().draw(); // Properly remove row
                    } else {
                        alert("Failed to delete contribution.");
                    }
                }
            });
        }
    });
});
</script>
