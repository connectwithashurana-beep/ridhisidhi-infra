<?php
require "../../config/require_login.php";
?>
<?php include "../layout/header.php";   ?>
<?php include "../layout/sidebar.php";   ?>
<?php include "../layout/topbar.php";   ?>
<?php
include "../../config/config.php";
$result = $db->selectData("company_details");
if ($result) {
    foreach ($result as $row) {
    }
}
?>
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Site Configuration</h3>
        </div>

        <div class="row">
            <!-- First row -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Social Links</h4>
                    </div>
                    <div class="card-body">

                        <form id="userForm" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="number0" class="form-label">Your Number</label>
                                        <input value="<?= $row['user_number'] ?>" name="number0" type="number" class="form-control" id="number0" aria-describedby="emailHelp">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="number1" class="form-label">Your Number (Optional)</label>
                                        <input value="<?= $row['usernumber_optional'] ?>" name="number1" type="number" class="form-control" id="number1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="usergmailid0" class="form-label">Gmail</label>
                                        <input value="<?= $row['user_gmail'] ?>" name="usergmailid0" type="gmail" class="form-control" id="usergmailid0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="usergmailid1" class="form-label">Gmail (Optional)</label>
                                        <input value="<?= $row['user_gmail_optional'] ?>" name="usergmailid1" type="gmail" class="form-control" id="usergmailid1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="adress" class="form-label">Address</label>
                                        <input value="<?= $row['short_adress'] ?>" name="adress" type="text" class="form-control" id="adress">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fulladress" class="form-label">Full Address</label>
                                        <input value="<?= $row['long_address'] ?>" name="fulladress" type="text" class="form-control" id="fulladress">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <?php include "../layout/footer.php";   ?>
    <script>
        $(document).ready(function() {
            $('#userForm').on('submit', function(e) {
                 $('#overlay').show();
                 $('#loader').show();
                e.preventDefault(); // Prevent the form from submitting the traditional way

                // Collect form data
                var formData = $(this).serialize();

                $.ajax({
                    url: '../action/save/site-info.php', // Replace with the path to your PHP script
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                         $('#overlay').hide();
                         $('#loader').hide();
                        var jsonResponse = JSON.parse(response);

                        if (jsonResponse.status === 'error') {
                            showWarning(jsonResponse.message); // Show error message
                        } else if (jsonResponse.status === 'success') {
                            showSuccess("Data saved successfully"); // Show success message
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX request failed:', status, error);
                    }
                });
            });



            function showSuccess(message) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: message,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745' // Green button
                });

            }

            function showError(message) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545' // Red button
                });
            }

            function showWarning(message) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    text: message,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ffc107' // Yellow button
                });
            }
        });
    </script>