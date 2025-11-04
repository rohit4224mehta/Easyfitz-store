<?php
include('header.php');
?>
<link href="css/tailwind.min.css" rel="stylesheet">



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

                            <th scope="col" class="bg-dark text-white">Product Name</th>
                            <th scope="col" class="bg-dark text-white">Customer Address</th>
                            <th scope="col" class="bg-dark text-white">Total Amount</th>
                            <th scope="col" class="bg-dark text-white">Delivery Status</th>
                            <th scope="col" class="bg-dark text-white">Delivery Date</th>
                            <th scope="col" class="bg-dark text-white">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>1</td>
                        <td><img src="img/products/-473Wx593H-701022059-pink-MODEL.avif" class="img-fluid rounded-start" alt="Product Image" style="height: 80px; object-fit: cover;"></td>
                        <td>Rahul Gupta</td>
                        <td>Rajkot</td>
                        <td>₹5000</td>
                        <td>Delivered</td>
                        <td>11-5-2025</td>
                        <td>
                        <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users"><i class="bi bi-eye-fill me-2"></i>View</button>
                        <button class="btn btn-danger btn-md mx-1"><i class="bi bi-x-octagon-fill me-2"></i>Cancel </button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><img src="img/products/man clothes/-473Wx593H-700810029-aqua-MODEL.avif" class="img-fluid rounded-start" alt="Product Image" style="height: 80px; object-fit: cover;"></td>
                        <td>Sumit</td>
                        <td>University Road</td>
                        <td>₹3500</td>
                        <td>Delivered</td>
                        <td>11-10-2024</td>
                        <td>
                        <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users"><i class="bi bi-eye-fill me-2"></i>View</button>
                        <button class="btn btn-danger btn-md mx-1"><i class="bi bi-x-octagon-fill me-2"></i>Cancel </button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><img src="img/products/man clothes/fashion-and-youth-black-sweat-shirts-men-regular-fit-sweatshirt.avif" class="img-fluid rounded-start" alt="Product Image" style="height: 80px; object-fit: cover;"></td>
                        <td>Mohan</td>
                        <td>Kothariya Road</td>
                        <td>₹2000</td>
                        <td>Pending</td>
                        <td>9-6-2024</td>
                        <td>
                        <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users"><i class="bi bi-eye-fill me-2"></i>View</button>
                        <button class="btn btn-danger btn-md mx-1"><i class="bi bi-x-octagon-fill me-2"></i>Cancel </button>
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td><img src="img/products/-473Wx593H-701022059-pink-MODEL.avif" class="img-fluid rounded-start" alt="Product Image" style="height: 80px; object-fit: cover;"></td>
                        <td>Aunish</td>
                        <td>Nepal</td>
                        <td>₹4500</td>
                        <td>Cancelled</td>
                        <td>3-6-2023</td>
                        <td>
                        <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#users"><i class="bi bi-eye-fill me-2"></i>View</button>
                        <button class="btn btn-danger btn-md mx-1"><i class="bi bi-x-octagon-fill me-2"></i>Cancel </button>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>




   

<?php
  include('footer.php');

  ?>