

    <?php require('inc/admin-header.php'); ?>

    <div class="card container mt-5 p-4 border-2 mb-4">
        <div class="card-header fs-3 fw-bold h-font d-flex align-items-center justify-content-between"> Users
            <a href="#" class="btn btn-danger text-light"><i class="bi bi-trash"></i> Delete all</a>
        </div>

        <div class="table-responsive table-responsive-md table-responsive-sm">
            <div class="container mt-3">
                <table class="table table-striped table-bordered text-center" style="min-width: 1400px;">
                    <thead class="sticky-top">
                        <tr>
                            <th scope="col" class="bg-dark text-white">#</th>
                            <th scope="col" class="bg-dark text-white">Name</th>
                            <th scope="col" class="bg-dark text-white">Email</th>
                            <th scope="col" class="bg-dark text-white">Phone no.</th>
                            <th scope="col" class="bg-dark text-white">Address</th>
                            <th scope="col" class="bg-dark text-white">DOB</th>
                            <th scope="col" class="bg-dark text-white">varified</th>
                            <th scope="col" class="bg-dark text-white">Date</th>
                            <th scope="col" class="bg-dark text-white">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Rohit</td>
                            <td>rohit@example.com</td>
                            <td>9067874546</td>
                            <td>Nepal</td>
                            <td>17-08-2007</td>
                            <td><span class="badge bg-success"><i class="bi bi-check-lg"></i></span></td>
                            <td>11-5-2025</td>
                            <td>
                                <button class="btn btn-danger btn-md mx-1"><i class="bi bi-trash"></i> Delete</button>
                                <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users">Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>sumit</td>
                            <td>sumit@example.com</td>
                            <td>9067874546</td>
                            <td>University road</td>
                            <td>7-11-2006</td>
                            <td><span class="badge bg-success"><i class="bi bi-check-lg"></i></span></td>
                            <td>11-10-2024</td>
                            <td>
                                <button class="btn btn-danger btn-md mx-1"><i class="bi bi-trash"></i> Delete</button>
                                <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users">Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>mohan</td>
                            <td>mohan@example.com</td>
                            <td>9067874546</td>
                            <td>Kothariya road</td>
                            <td>10-5-2008</td>
                            <td><span class="badge bg-danger"><i class="bi bi-x-lg"></i></span></td>
                            <td>9-6-2024</td>
                            <td>
                                <button class="btn btn-danger btn-md mx-1"><i class="bi bi-trash"></i> Delete</button>
                                <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users">Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Aunish</td>
                            <td>aunish@example.com</td>
                            <td>9067874546</td>
                            <td>Nepal</td>
                            <td>1-7-2008</td>
                            <td><span class="badge bg-danger"><i class="bi bi-x-lg"></i></span></td>
                            <td>3-6-2023</td>
                            <td>
                                <button class="btn btn-danger btn-md mx-1"><i class="bi bi-trash"></i> Delete</button>
                                <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users">Edit</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="users" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title d-flex align-items-center h-font">
                        <i class="bi bi-person-circle fs-3 me-2"></i> Users
                    </h5>
                    <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="users" method="post">
                    <div class="modal-body">
                        <label for="name">Name :</label>
                        <input type="text" name="name" placeholder="Enater Name :" class="mb-3 form-control col-md-12">

                        <label for="email" class="form-label mt-2">Email : </label>
                        <input type="email" id="email" class="form-control shadow-none" name="email" shadow-none placeholder="Enter Email :">

                        <label class="form-label mt-2" for="phone">Phone number : </label>
                        <input type="number" name="phone" id="phone" class="form-control shadow-none" shadow-none placeholder="Enter Phone number :">

                        <label for="address" class="form-label mt-2">Address : </label>
                        <textarea class="form-control shadow-none" id="address" name="address"
                            rows="2" placeholder="Enter Address :"></textarea>

                        <label for="dob" class="form-label mt-2">Date of Birth : </label>
                        <input type="date" id="dob" name="dob" class="form-control shadow-none">
                    </div>
                    <div class="d-flex align-items-end justify-content-between mb-2">
                        <button type="submit" class="btn btn-success shadow mx-3" name="login">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>



<script>
    $(document).ready(function() {

        $("#user_query").validate({
            rules: {
                msg: {
                    required: true,
                    minlength: 10,
                    maxlength: 50,
                },
            },
            messages: {
                msg: {
                    required: "Message is required.",
                    minlength: "Minimum length is 10.",
                    maxlength: "Maximum length is 50.",
                }
            }
        })
    });
</script>

<?php 
     include_once('inc/admin-footer.php');
?>