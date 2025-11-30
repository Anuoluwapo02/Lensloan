<?php
include 'db_connect.php';

// Get the member data (replace with actual member id)
$member_id = $_GET['id'];  // For example, member id is passed in the URL

// Fetch member details
$query = $conn->query("SELECT * FROM members WHERE id = $member_id");
$member = $query->fetch_assoc();
?>

<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <b>Agreement for Monthly Deduction</b>
            </div>
            <div class="card-body">
                <h5>Member: <?php echo $member['fullname']; ?></h5>
                <p><strong>Department:</strong> <?php echo $member['department']; ?></p>
                <p><strong>Phone Number:</strong> <?php echo $member['phone_number']; ?></p>
                
                <!-- Agreement Details -->
                <form id="agreement_form">
                    <div class="form-group">
                        <label for="deduction_amount">Monthly Deduction Amount (₦):</label>
                        <input type="number" class="form-control" name="deduction_amount" id="deduction_amount" required>
                    </div>
                    <div class="form-group">
                        <label for="agreement_date">Agreement Date:</label>
                        <input type="date" class="form-control" name="agreement_date" id="agreement_date" required>
                    </div>

                    <div class="form-group">
                        <label for="status">Do you agree to the monthly deduction?</label><br>
                        <input type="radio" name="status" value="agreed" required> Agree
                        <input type="radio" name="status" value="declined"> Decline
                    </div>

                    <button type="submit" class="btn btn-primary">Submit Agreement</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
 $('#agreement_form').submit(function(e) {
    e.preventDefault(); // Prevent form default behavior

    let formData = $(this).serialize(); // Use serialize for form data

    $.ajax({
        url: 'save_agreement.php?id=<?php echo $member_id; ?>', // Pass the member ID via GET
        method: 'POST',
        data: formData, // Send serialized form data
        success: function(response) {
            if (response == 1) {
                alert("Agreement saved successfully.");
                location.reload(); // Reload the page
            } else {
                alert("Error saving agreement: " + response); // Display error for debugging
            }
        },
        error: function(xhr, status, error) {
            alert("AJAX Error: " + xhr.responseText); // Catch AJAX errors
        }
    });
});

</script>
