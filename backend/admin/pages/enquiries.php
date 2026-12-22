<?php
require "../../config/require_login.php";
?>
<?php include "../layout/header.php";   ?>
<?php include "../layout/sidebar.php";   ?>
<?php include "../layout/topbar.php";   ?>

<style>#multi-filter-select th, #multi-filter-select td { padding: 8px !important; }</style>
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Enquiries</h3>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>People who contacted you</div>
                            <!--<div><a href="#" class="btn btn-primary btn-sm openmodel" data-bs-toggle="modal" data-action="AddData" data-bs-target="#exampleModal">Add Data</a></div>-->
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="multi-filter-select" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Number</th>
                                        <th>Email</th>
                                        <th>City</th><th>Property</th><th>Message</th><th>Date</th><th>Done</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                         <th>ID</th>
                                        <th>Name</th>
                                        <th>Number</th>
                                        <th>Email</th>
                                        <th>City</th><th>Property</th><th>Message</th><th>Date</th><th>Done</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" style="background-color: #0807076b;" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="responseContainer" style="max-height: 70vh; overflow-y: auto;">
                <!-- Your content here -->
                <!-- This will scroll if the content exceeds 70% of the viewport height -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitForm">Save changes</button>
            </div>
        </div>
    </div>
</div>


<?php include "../layout/footer.php";   ?>
<script>
    $(document).ready(function() {
        // ======================================== LoadTable Funcations =========================================
        function loadDataIntoDataTable() {
             $('#overlay').show();
            $('#loader').show();
            if ($.fn.DataTable.isDataTable('#multi-filter-select')) {
                // Destroy existing DataTable instance
                $('#multi-filter-select').DataTable().destroy();
            }
            var table = $('#multi-filter-select').DataTable({
                "processing": true,
                "serverSide": false, "order": [[0, "desc"]],
            });
        
            $.ajax({
                url: '../action/list/enquiry.php',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#overlay').hide();
                    $('#loader').hide();
                    table.clear().rows.add(data).draw();
                },
                error: function(xhr, status, error) {
                    $('#loaderOverlay').hide();
                    console.error('Error fetching data:', error);
                }
            });
        }

        loadDataIntoDataTable();
        // ================================== Close LoadTable Funcations =========================================



        // ===================================== Add Data Open Model =========================================
        $('.openmodel').click(function() {
            var id = $(this).data('id');
            var action = $(this).data('action');
            var dataToSend = {
                id: id,
                action: action
            };

            $.ajax({
                url: '../action/form/location.php', // Replace with your server endpoint
                method: 'POST', // Use POST or GET as needed
                data: dataToSend,
                success: function(response) {
                    console.log(response);
                    $('#responseContainer').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX request failed:', status, error);
                }
            });
        });
        // ================================= Close  Add Data Open Model  =========================================



        // ===================================== Edit Data Open Model =========================================
        // Function to load data into DataTable
        $('#multi-filter-select').on('click', '.openmodel', function() {
             $('#overlay').show();
            $('#loader').show();
            var id = $(this).data('id');
            var action = $(this).data('action');
            var dataToSend = {
                id: id,
                action: action
            };

            $.ajax({
                url: '../action/form/location.php', // Replace with your server endpoint
                method: 'POST', // Use POST or GET as needed
                data: dataToSend,
                success: function(response) {
                    $('#overlay').hide();
                    $('#loader').hide();
                    $('#responseContainer').html(response);
                    $('#exampleModal').modal('show'); // Show modal after loading content
                },
                error: function(xhr, status, error) {
                    console.error('AJAX request failed:', status, error);
                }
            });
        });
        // =====================================Close  Edit Data Open Model =========================================




        // ======================================== Edit And Add Data =================================
        $('#submitForm').click(function(e) {
            e.preventDefault(); // Prevent default form submission
            $('#overlay').show();
            $('#loader').show();
            // Append CKEditor data to form data
            var form = $('#responseContainer form')[0]; // Select the form element
            var formData = new FormData(form);
           


            // Send the form data to the server via AJAX
            $.ajax({
                url: '../action/save/location.php', // Server endpoint
                type: 'POST',
                data: formData,
                processData: false, // Prevent jQuery from automatically converting data to a query string
                contentType: false, // Set to false to prevent jQuery from setting the content type header
                success: function(response) {
                    $('#overlay').hide();
                    $('#loader').hide();
                    try {
                        var jsonResponse = JSON.parse(response);

                        if (jsonResponse.status === 'error') {
                            showWarning(jsonResponse.message); // Show error message
                        } else if (jsonResponse.status === 'success') {
                            loadDataIntoDataTable();
                            showSuccess("Data saved successfully"); // Show success message
                        }
                    } catch (e) {
                        console.error('Failed to parse response:', e);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX request failed:', status, error);
                    // Optionally handle errors
                }
            });
        });
        // ======================================== Close Edit And Add Data =================================


        // ============================================ Delete =================================================
        $('#multi-filter-select').on('click', '.deletebtn', function() {
            var id = $(this).data('id');
            var action = $(this).data('action');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#overlay').show();
                    $('#loader').show();
                    // User confirmed the deletion
                    var dataToSend = {
                        id: id,
                        action: action
                    };

                    $.ajax({
                        url: '../action/save/enquiry.php', // Replace with your server endpoint
                        method: 'POST',
                        data: dataToSend,
                        success: function(response) {
                             $('#overlay').hide();
                             $('#loader').hide();
                            try {
                                var jsonResponse = JSON.parse(response);

                                if (jsonResponse.status === 'error') {
                                    showWarning(jsonResponse.message); // Show error message
                                } else if (jsonResponse.status === 'success') {
                                    showSuccess(jsonResponse.message); // Show success message
                                    loadDataIntoDataTable();
                                }
                            } catch (e) {
                                console.error('Failed to parse response:', e);
                            }
                        },
                        error: function(xhr, status, error) {
                            showWarning('AJAX request failed:', status, error);
                        }
                    });
                } else {
                    // User canceled the deletion
                    Swal.fire(
                        'Cancelled',
                        'Your data is safe :)',
                        'info'
                    );
                }
            });
        });
        // ============================================ close Delete =================================================



        // ======================================= Stets ===================================
        $('#multi-filter-select').on('click', '.flexSwitchCheckDefault', function() {
            var action = $(this).data('action');
            var id = $(this).data('id');
            console.log(action);
            console.log(id);
            Swal.fire({
                title: 'Are you sure?',
                text: "This only marks the enquiry for you.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, change it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                     $('#overlay').show();
                    $('#loader').show();
                    // User confirmed the deletion
                    var dataToSend = {
                        id: id,
                        action: action
                    };

                    $.ajax({
                        url: '../action/save/enquiry.php', // Replace with your server endpoint
                        method: 'POST',
                        data: dataToSend,
                        success: function(response) {
                             $('#overlay').hide();
                             $('#loader').hide();
                            try {
                                var jsonResponse = JSON.parse(response);
                                if (jsonResponse.status === 'error') {
                                    showWarning(jsonResponse.message); // Show error message
                                } else if (jsonResponse.status === 'success') {
                                    showSuccess(jsonResponse.message); // Show success message
                                    $('#exampleModal').modal('hide'); // Close the modal
                                }
                            } catch (e) {
                                console.error('Failed to parse response:', e);
                            }
                        },
                        error: function(xhr, status, error) {
                            showWarning('AJAX request failed:', status, error);
                        }
                    });
                } else {
                    // User canceled the deletion
                    Swal.fire(
                        'Cancelled',
                        'Your data is safe :)',
                        'info'
                    );
                    loadDataIntoDataTable();
                }
            });
        });
        // ======================================= Stets ===================================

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