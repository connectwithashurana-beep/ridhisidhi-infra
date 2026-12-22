<?php
require "../../config/require_login.php";
?>
<?php include "../layout/header.php";   ?>
<?php include "../layout/sidebar.php";   ?>
<?php include "../layout/topbar.php";   ?>
<?php
include "../../config/config.php";
$result = $db->selectData("social_links");
if ($result) {
    foreach ($result as $row) {
    }
}
?>
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Social Media</h3>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Social Links</h4>
                    </div>
                    <div class="card-body">
                        <div class="container">
                            <form id="socialForm" method="POST">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Facebook" class="form-label">Facebook</label>
                                            <input value="<?= $row['usre_facebook'] ?>" name="Facebook" type="text" class="form-control" id="Facebook" aria-describedby="FacebookHelp">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Linkdin" class="form-label">LinkedIn</label>
                                            <input value="<?= $row['user_linkdin'] ?>" name="Linkdin" type="text" class="form-control" id="Linkdin">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Instagram" class="form-label">Instagram</label>
                                            <input value="<?= $row['user_instagram'] ?>" name="Instagram" type="text" class="form-control" id="Instagram">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Whatsapp" class="form-label">WhatsApp</label>
                                            <input value="<?= $row['user_whatapps'] ?>" name="Whatsapp" type="text" class="form-control" id="Whatsapp">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Pintrest" class="form-label">Youtube</label>
                                            <input value="<?= $row['user_youtube'] ?>" name="Youtube" type="text" class="form-control" id="Pintrest">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="Twitter" class="form-label">Twitter</label>
                                            <input value="<?= $row['user_twitter'] ?>" name="Twitter" type="text" class="form-control" id="Twitter">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="PaymentGateway" class="form-label">Payment Gateway</label>
                                            <input value="" name="PaymentGateway" Placeholder="Payment Gateway" type="text" class="form-control" id="PaymentGateway">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <?php include "../layout/footer.php";   ?>
    <script>
        $(document).ready(function() {
            $('#socialForm').on('submit', function(e) {
                $('#overlay').show();
                $('#loader').show();
                e.preventDefault(); // Prevent the form from submitting the traditional way

                // Collect form data
                var formData = $(this).serialize();

                $.ajax({
                    url: '../action/save/social-links.php', // Replace with the path to your PHP script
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