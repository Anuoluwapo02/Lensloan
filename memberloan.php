<?php include 'db_connect.php'; ?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <large class="card-title">
                    <b>Loan Application</b>
                </large>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Left Column: Member Selection and Details -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="account_number">Select Account Number</label>
                            <select class="form-control" id="account_number">
                                <option value="">-- Select Member --</option>
                                <?php
                                $qry = $conn->query("SELECT * FROM members ORDER BY fullname ASC");
                                while ($row = $qry->fetch_assoc()):
                                    ?>
                                    <option value="<?php echo $row['salary_account_number'] ?>">
                                        <?php echo $row['fullname'] ?> (<?php echo $row['salary_account_number'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div id="member_details"></div>
                    </div>

                    <!-- Right Column: Loan Application Form -->
                    <div class="col-md-8">
                        <form id="loan_application">
                            <div class="form-group">
                                <label for="amount">Loan Amount</label>
                                <input type="number" class="form-control" name="amount" required>
                            </div>
                            <div class="form-group">
                                <label for="repayment_period">Repayment Period (Months)</label>
                                <input type="number" class="form-control" name="repayment_period" required>
                            </div>
                            <div class="form-group">
                                <label for="loan_purpose">Purpose of Loan</label>
                                <textarea class="form-control" name="loan_purpose" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="interest">Interest (in %)</label>
                                <input type="number" class="form-control" name="interest"
                                    placeholder="Enter Interest Percentage (Optional)">
                            </div>
                            <div class="form-group">
                                <label for="total_repayment">Total Repayment Amount</label>
                                <input type="text" class="form-control" id="total_repayment" disabled>
                            </div>
                            <button type="submit" class="btn btn-primary">Apply for Loan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


   <script>
    $(document).ready(function () {
        $('.select2').select2();

        // Fetch and display member details (including balance) when account number is selected
        $('#account_number').change(function () {
            let account_number = $(this).val();
            if (account_number !== "") {
                $.ajax({
                    url: 'fetch_member_balance.php',
                    method: 'POST',
                    data: { account_number: account_number },
                    success: function (response) {
                        $('#member_details').html(response);
                    }
                });
            } else {
                $('#member_details').html('');
            }
        });

        // Loan amount and repayment calculation
        $('input[name="amount"], input[name="repayment_period"], input[name="interest"]').on('input', function () {
            calculateRepayment();
        });

        function calculateRepayment() {
            let loanAmount = parseFloat($('input[name="amount"]').val());
            let repaymentPeriod = parseInt($('input[name="repayment_period"]').val());
            let interest = parseFloat($('input[name="interest"]').val()) || 0;

            if (loanAmount > 0 && repaymentPeriod > 0) {
                // Interest as percentage, divide by 100
                let totalAmount = loanAmount * (1 + (interest / 100));
                let monthlyRepayment = totalAmount / repaymentPeriod;

                $('#total_repayment').val(monthlyRepayment.toFixed(2));
            }
        }

        $('#loan_application').submit(function (e) {
            e.preventDefault();
            let accountNumber = $('#account_number').val();

            if (!accountNumber) {
                alert("Please select a member before applying for a loan.");
                return;
            }

            // First, check if the member has an active loan
            $.ajax({
                url: 'check_existing_loan.php',
                method: 'POST',
                data: { account_number: accountNumber },
                success: function (response) {
                    if (response.trim() === 'exists') {
                        alert("Error: You already have an active loan that needs to be repaid.");
                    } else {
                        // If no active loan, proceed with loan application
                        let formData = $('#loan_application').serialize() + "&account_number=" + accountNumber;
                        
                        $.ajax({
                            url: 'apply_loan.php',
                            method: 'POST',
                            data: formData,
                            success: function (response) {
                                alert(response);
                                location.reload();
                            },
                            error: function (xhr, status, error) {
                                console.error('AJAX Error:', status, error);
                                alert('There was an error submitting the form.');
                            }
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    alert('Error checking existing loan status.');
                }
            });
        });

    });

</script>