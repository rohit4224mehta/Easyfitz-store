<?php
    include_once('inc/admin-header.php');
    ?>




<div class="container-fluid justify-content-between d-flex mt-8 col-lg-11 mt-lg-4  my-5">
        <div>
        <h1><b style="font-size: xx-large;">ORDERS</b> <br><p class="text-secondary">Easy Fitz Admin panel</p></h1>
        </div>
        <div>
            <a href="dashboard.php" class="text-secondary"><i class="bi bi-house-door-fill bg-light"></i>/Orders</a>
        </div>
    </div>


    <div class="card container mt-5 p-4 border-2 mb-4">
        <div class="card-header fs-3 fw-bold h-font d-flex align-items-center justify-content-between"> Orders
            <a href="#" class="btn btn-danger text-light"><i class="bi bi-trash"></i> Delete all</a>
        </div>

        <div class="table-responsive table-responsive-md table-responsive-sm">
            <div class="container mt-3">
                <table class="table table-striped table-bordered text-center" style="min-width: 1400px;">
                    <thead class="sticky-top">
                        <tr>
                            <th scope="col" class="bg-dark text-white">Order ID</th>
                            <th scope="col" class="bg-dark text-white">Order Image</th>

                            <th scope="col" class="bg-dark text-white">Customer Name</th>
                            <th scope="col" class="bg-dark text-white">Customer Address</th>
                            <th scope="col" class="bg-dark text-white">Phone no.</th>
                            <th scope="col" class="bg-dark text-white">Total Amount</th>
                            <th scope="col" class="bg-dark text-white">Payment Status</th>
                            <th scope="col" class="bg-dark text-white">Delivery Status</th>
                            <th scope="col" class="bg-dark text-white">Date</th>
                            <th scope="col" class="bg-dark text-white">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>1</td>
                        <td><img src="img/products/-473Wx593H-701022059-pink-MODEL.avif" class="img-fluid rounded-start" alt="Product Image" style="height: 80px; object-fit: cover;"></td>
                        <td>Rahul Gupta</td>
                        <td>Rajkot</td>
                        <td>9876543210</td>
                        <td>₹5000</td>
                        <td><span class="badge bg-success"><i class="bi bi-check-lg"></i></span></td>
                        <td>Delivered</td>
                        <td>11-5-2025</td>
                        <td>
                            <button class="btn btn-danger btn-md mx-1"><i class="bi bi-trash"></i> Delete</button>
                            <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users">Edit</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><img src="img/products/man clothes/-473Wx593H-700810029-aqua-MODEL.avif" class="img-fluid rounded-start" alt="Product Image" style="height: 80px; object-fit: cover;"></td>
                        <td>Sumit</td>
                        <td>University Road</td>
                        <td>9067874546</td>
                        <td>₹3500</td>
                        <td><span class="badge bg-success"><i class="bi bi-check-lg"></i></span></td>
                        <td>Delivered</td>
                        <td>11-10-2024</td>
                        <td>
                            <button class="btn btn-danger btn-md mx-1"><i class="bi bi-trash"></i> Delete</button>
                            <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users">Edit</button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><img src="img/products/man clothes/fashion-and-youth-black-sweat-shirts-men-regular-fit-sweatshirt.avif" class="img-fluid rounded-start" alt="Product Image" style="height: 80px; object-fit: cover;"></td>
                        <td>Mohan</td>
                        <td>Kothariya Road</td>
                        <td>9067874546</td>
                        <td>₹2000</td>
                        <td><span class="badge bg-danger"><i class="bi bi-x-lg"></i></span></td>
                        <td>Pending</td>
                        <td>9-6-2024</td>
                        <td>
                            <button class="btn btn-danger btn-md mx-1"><i class="bi bi-trash"></i> Delete</button>
                            <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users">Edit</button>
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td><img src="img/products/-473Wx593H-701022059-pink-MODEL.avif" class="img-fluid rounded-start" alt="Product Image" style="height: 80px; object-fit: cover;"></td>
                        <td>Aunish</td>
                        <td>Nepal</td>
                        <td>9067874546</td>
                        <td>₹4500</td>
                        <td><span class="badge bg-danger"><i class="bi bi-x-lg"></i></span></td>
                        <td>Cancelled</td>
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
                    <label for="team">Choose Photo:</label>
                    <input type="file" name="team" id="team" class="mb-2 col-md-12 form-control"> <br>


                        <label for="name">Customer Name :</label>
                        <input type="text" name="name" placeholder="Enter customer Name :" class="mb-3 form-control col-md-12">

                        <label for="Address" class="form-label mt-2">Customer Address : </label>
                        <input type="Address" id="Address" class="form-control shadow-none" name="Address" shadow-none placeholder="Enter Address :">

                        <label class="form-label mt-2" for="phone">Phone number : </label>
                        <input type="number" name="phone" id="phone" class="form-control shadow-none" shadow-none placeholder="Enter Phone number :">

                        <label class="form-label mt-2" for="Amount">Total Amount : </label>
                        <input type="number" name="Amount" id="Amount" class="form-control shadow-none" shadow-none placeholder="Enter Amount :">


                        <label for="Payment" class="form-label mt-2">Payment Status : </label>
                        <select name="Payment" id="Payment">
                        <option value="">Select</option>
                            <option value="Completed">Completed</option>
                            <option value="Pending">Pending</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                        
                        <br>
                        

                        <label for="date" class="form-label mt-2">Date: </label>
                        <input type="date" id="date" name="date" class="form-control shadow-none">
                    </div>
                    <div class="d-flex align-items-end justify-content-between mb-2">
                        <button type="submit" class="btn btn-success shadow mx-3" name="login">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>


    <!-- <div class="container-fluid justify-content-between d-flex mt-8 col-lg-11 mt-lg-8  my-5">
        <div class="row">
           
            <div class="row-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3>Today's Sales</h3>
                    </div>
                    <div class="card-body">
                        <p class="fs-4 text-success">+ $200.00</p>
                        <p class="text-secondary">Total sales today</p>
                    </div>
                </div>
                
            </div>
        </div>
    </div> -->
<?php 
     include_once('inc/admin-footer.php');
?>