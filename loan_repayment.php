<?php
include 'db_connect.php';

// Fetch loans available for repayment
$loans_query = $conn->query("SELECT * FROM loans WHERE total_amount > 0");
?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <large class="card-title">
                    <b>Loan Repayment</b>
                </large>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Left Column: Loan Selection -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="loan_id">Select Loan</label>
                            <select class="form-control" id="loan_id">
                                <option value="">-- Select Loan --</option>
                                <?php
                                while ($row = $loans_query->fetch_assoc()):
                                ?>
                                    <option value="<?php echo $row['loan_id'] ?>">
                                        Loan ID: <?php echo $row['loan_id'] ?> - 
                                        Amount: <?php echo number_format($row['total_amount'], 2) ?>-
                                        <?php echo ($row['account_number']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Right Column: Repayment Form -->
                    <div class="col-md-8">
                        <form id="repayment_form">
                            <div class="form-group">
                                <label for="repayment_amount">Repayment Amount</label>
                                <input type="number" class="form-control" name="repayment_amount" required>
                            </div>
                            <input type="hidden" name="loan_id" id="loan_id_hidden">
                            <button type="submit" class="btn btn-primary">Make Repayment</button>
                        </form>
                    </div>
                </div>

                <!-- Loan Details and Repayment History Section -->
                <div id="loan_details" class="row mt-4">
                    <!-- This section will be dynamically populated with loan details and repayment history -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Fetch loan details when loan is selected
        $('#loan_id').change(function() {
            let loan_id = $(this).val();
            if (loan_id !== "") {
                $.ajax({
                    url: 'fetch_loan_details.php',
                    method: 'POST',
                    data: { loan_id: loan_id },
                    success: function(response) {
                        $('#loan_details').html(response);
                        $('#loan_id_hidden').val(loan_id); // Set hidden field for loan_id
                    }
                });
            } else {
                $('#loan_details').html('');
            }
        });

        // Submit repayment form
        $('#repayment_form').submit(function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: 'process_repayment.php',
                method: 'POST',
                data: formData,
                success: function(response) {
                    alert(response);
                    location.reload();
                }
            });
        });
    });
</script>
