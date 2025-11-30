<?php include 'db_connect.php'; ?>

<?php
// Get the member's ID from the URL or request
if (isset($_GET['id'])) {
    $member_id = $_GET['id'];

    // Fetch member details
    $qry = $conn->query("SELECT * FROM members WHERE id = $member_id");
    $member = $qry->fetch_assoc();

    // Fetch the member's agreement details to get the deduction amount
    $agreementQry = $conn->query("SELECT * FROM member_agreements WHERE member_id = $member_id ORDER BY agreement_date DESC LIMIT 1");
    $agreement = $agreementQry->fetch_assoc();
} else {
    echo "Invalid Member ID!";
    exit;
}
?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <b>Add Contribution</b>
            </div>
            <div class="card-body">
                <h5>Member Details:</h5>
                <p><strong>Full Name:</strong> <?php echo $member['fullname']; ?></p>
                <p><strong>Department:</strong> <?php echo $member['department']; ?></p>
                <p><strong>Phone Number:</strong> <?php echo $member['phone_number']; ?></p>
                <p><strong>Account Number:</strong> <?php echo $member['salary_account_number']; ?></p>
                <hr>

                <form id="add-contribution-form">
                    <input type="hidden" name="member_id" value="<?php echo $member_id; ?>">
                    <input type="hidden" name="salary_account_number" value="<?php echo $member['salary_account_number']; ?>">
                    <div class="form-group">
                        <label for="contribution_amount">Contribution Amount (₦):</label>
                        <!-- Set the contribution amount to the agreement amount -->
                        <input type="number" class="form-control" name="contribution_amount" id="contribution_amount" value="<?php echo $agreement['deduction_amount']; ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="month">Month:</label>
                        <select class="form-control" name="month" id="month" required>
                            <option value="01">January</option>
                            <option value="02">February</option>
                            <option value="03">March</option>
                            <option value="04">April</option>
                            <option value="05">May</option>
                            <option value="06">June</option>
                            <option value="07">July</option>
                            <option value="08">August</option>
                            <option value="09">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="contribution_date">Contribution Date:</label>
                        <input type="date" class="form-control" name="contribution_date" id="contribution_date" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea class="form-control" name="description" id="description" rows="3" placeholder="Optional"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Contribution</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Handle the form submission
    $('#add-contribution-form').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: 'save_contribution.php', // PHP script to save contribution
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
               
                if (response == 1) {
                    alert("Contribution successfully added!");
                    location.href = "index.php?page=contributions"; // Redirect to contributions page
                } else {
                    alert("Error adding contribution.");
                }
            }
        });
    });
</script>
