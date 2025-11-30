<?php include 'db_connect.php' ?>

<div class="container-fluid">
    <div class="col-lg-12">
        <form id="manage-member">
            <div class="form-group">
                <label for="fullname" class="control-label">Full Name</label>
                <input type="text" class="form-control" name="fullname" id="fullname" required>
            </div>
            <div class="form-group">
                <label for="phone_number" class="control-label">Phone Number</label>
                <input type="text" class="form-control" name="phone_number" id="phone_number" required>
            </div>
            <div class="form-group">
                <label for="department" class="control-label">Department</label>
                <select class="form-control" name="department" id="department" required>
                    <option value="">Select Department</option>
                    <?php
                        $result = $conn->query("SELECT id, department_name FROM departments"); // Adjust table and column names
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['department_name'] . "'>" . $row['department_name'] . "</option>";
                        }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="nin" class="control-label">NIN (National Identification Number)</label>
                <input type="text" class="form-control" name="nin" id="nin" required>
            </div>
            <div class="form-group">
                <label for="dob" class="control-label">Date of Birth</label>
                <input type="date" class="form-control" name="dob" id="dob" required>
            </div>
            <div class="form-group">
                <label for="next_of_kin_name" class="control-label">Next of Kin Name</label>
                <input type="text" class="form-control" name="next_of_kin_name" id="next_of_kin_name" required>
            </div>
            <div class="form-group">
                <label for="next_of_kin_contact" class="control-label">Next of Kin Contact</label>
                <input type="text" class="form-control" name="next_of_kin_contact" id="next_of_kin_contact" required>
            </div>
            <div class="form-group">
                <label for="salary_account_number" class="control-label">Salary Account Number</label>
                <input type="text" class="form-control" name="salary_account_number" id="salary_account_number" required>
            </div>
            <div class="form-group">
                <label for="date_joined" class="control-label">Date Joined</label>
                <input type="date" class="form-control" name="date_joined" id="date_joined" required>
            </div>
        </form>
    </div>
</div>

<script>
   $('#manage-member').submit(function(e){
    e.preventDefault();
    start_load();
    
    // Log to console to check if the form is being submitted
    console.log('Form is being submitted to savemember.php');
    
    $.ajax({
        url: 'savemember.php',
        data: $(this).serialize() + '&action=save_member', // Send form data along with action parameter
        method: 'POST',
        success: function(resp) {
            console.log('Response from server: ', resp); // Log the response from PHP
            if(resp == 1){
                alert_toast("Member successfully saved", 'success');
                setTimeout(function(){
                    location.reload();
                }, 1500);
            } else {
                alert_toast("An error occurred", 'danger');
            }
        },
        error: function() {
            console.log('Error in AJAX request');
            alert_toast("An error occurred with the server.", 'danger');
        }
    });
});

</script>
