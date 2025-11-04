<?php
    include_once('inc/admin-header.php');
    ?>
    <div class="container-fluid justify-content-between d-flex mt-8 col-lg-11 mt-lg-4  my-5">
        <div>
        <h1><b style="font-size: xx-large;">PRODUTS</b> <br><p class="text-secondary">Easy Fitz Admin panel</p></h1>
        </div>
        <div>
            <a href="dashboard.php" class="text-secondary"><i class="bi bi-house-door-fill bg-light"></i>/products</a>
        </div>
    </div>


    <div class="card container mt-5 p-4 border-2 mb-4">
        <div class="card-header fs-3 fw-bold h-font d-flex align-items-center justify-content-between"> Products
            <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#edit_room">
                Add
            </button>
        </div>
        <!-- product-1 -->


        <div class="card mb-2 border-0 shadow mt-4 ">
            <div class="row g-0 p-3 align-items-center">
                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3 h-100 position-relative">
                    <img src="img/products/-473Wx593H-466486676-wine-MODEL.avif" class="img-fluid rounded-start"  alt="..." style="height: 300px; object-fit: cover;">
                </div>
                <div class="col-md-5 px-lg-3 px-md-3 px-0">
                    <h5 class="mb-3">ICHAA</h5>
                    <h4 class="mb-3">Floral Print To & Pyjamas Set</h4>
                    <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹537</span>
                                <del class="ms-2 text-muted">₹1,990</del><i class="text-secondary">(73% off)</i>
                            </div>
                    <div class="features mb-3">
                        <h6 class="mb-1">Size : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            xxl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          xl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          lg
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          sm
                        </span>
                    </div>
                    <div class="facilities mb-3">
                        <h6>Quantity : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            1
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            2                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           3
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            4
                        </span>
                    </div>
                    <div class="guests44 mb-3">
                        <h6>colors : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Black
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           White
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Red
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Brown
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Blue
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          yellogreen
                        </span>
                    </div>
                </div>
                <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                    <button class="btn btn-danger"> <i class="bi bi-trash"></i> Delete</button>
                    <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#edit_room">
                        Edit
                    </button>
                </div>
            </div>
        </div>

        <!-- form of edit_product.modal  -->

        <div class="modal fade" id="edit_room" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title d-flex align-items-center h-font">
                            <i class="bi bi-person-circle fs-3 me-2"></i> Products
                        </h5>
                        <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal"
                            aria-label="Close">
                        </button>
                    </div>
                    
                    <form id="edit_room_form" method="post" enctype="multipart/form-data" novalidate>
                        <div class="modal-body">
                            <label for="team">Choose Photo:</label>
                            <input type="file" name="team" id="team" class="mb-2 col-md-12 form-control"> <br>

                            <label for="brand_name" class="mt-1">Brand Name:</label>
                            <input type="text" name="brand_name" id="brand_name" placeholder="Enter Brand Name:" class="form-control col-md-12"> <br>

                            <label for="product_name" class="mt-1">Name the type of product:</label>
                            <input type="text" name="product_name" id="product_name" placeholder="Enter Type Name:" class="form-control col-md-12"> <br>

                            <label for="price" class="mt-1">Price of product:</label>
                            <input type="text" name="price" id="price" placeholder="Enter price:" class="form-control col-md-12"> <br>

                            <label for="disc_price" class="mt-1">Discount price of product:</label>
                            <input type="text" name="disc_price" id="disc_price" placeholder="Enter Discount price:" class="form-control col-md-12"> <br>

                            <label for="disc_persent" class="mt-1">Discount persent(%) of product:</label>
                            <input type="text" name="disc_persent" id="disc_persent" placeholder="Enter Discount persent(%):" class="form-control col-md-12"> <br>

                            <label for="feature_name" class="mt-1">Sizes:</label>
                            <input type="text" name="size" id="size" class="form-control col-md-12" placeholder="Enter size:"> <br>

                            <label for="facilities_name" class="mt-2">Quantity:</label>
                            <input type="select" name="quantity" id="quantity" placeholder="Enter Quantity:" class="form-control col-md-12"> <br>

                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label for="adults_number">Colors:</label>
                                    <input type="select" name="colors" id="colors" placeholder="Enter colors:" class="form-control col-md-6"> <br>
                                </div>
                               
                            </div>
                            <div class="d-flex align-items-end justify-content-between mt-2">
                                <button type="submit" class="btn btn-info shadow" name="login">Save Changes</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        <!-- product-2 -->

        <div class="card mb-2 border-0 shadow mt-4">
            <div class="row g-0 p-3 align-items-center">
                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                    <img src="img/products/-473Wx593H-700989710-khaki-MODEL2.avif" class="img-fluid rounded-start" alt="..." style="height: 300px; object-fit: cover;">
                </div>
                <div class="col-md-5 px-lg-3 px-md-3 px-0">
                    <h5 class="mb-3"  style="color:chocolate;">PARALIANS</h5>
                    <h4 class="mb-3 text-secondary">Men Track Pants</h4>
                    <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹338</span>
                                <del class="ms-2 text-muted">₹1,299</del><i class="text-secondary">(74% off)</i>
                            </div>
                    <div class="features mb-3">
                        <h6 class="mb-1">Size : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            xxl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          xl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          lg
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          sm
                        </span>
                    </div>
                    <div class="facilities mb-3">
                        <h6>Quantity : </h6>
                        
                        <span class="badge rounded-pill bg-light text-dark text-wrap bg-secondary">
                            4 left
                        </span>
                    </div>
                    <div class="guests44 mb-3">
                        <h6>colors : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Black
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           White
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Red
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Brown
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Blue
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          yellogreen
                        </span>
                    </div>
                </div>
                <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                    <button class="btn btn-danger"> <i class="bi bi-trash"></i> Delete</button>
                    <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#edit_room">
                        Edit
                    </button>
                </div>
            </div>
        </div>

        <!-- product-3  -->
        <div class="card mb-2 border-0 shadow mt-4">
            <div class="row g-0 p-3 align-items-center">
                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                    <img src="img/products/fashion-and-youth-black-sweat-shirts-men-regular-fit-sweatshirt.avif" class="img-fluid rounded-start" alt="..." style="height: 300px; object-fit: cover;">
                </div>
                <div class="col-md-5 px-lg-3 px-md-3 px-0">
                <h5 style="color:chocolate;">FASHION AND YOUTH</h5>
                            <h6 class="card-title text-secondary">Men Regular Fit Sweatshirt</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹498</span>
                                <del class="ms-2 text-muted">₹1,999 
                                </del><i class="text-secondary">(75% off)</i>
                            </div>
                    <div class="features mb-3">
                        <h6 class="mb-1">Size : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            xxl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          xl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          lg
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          sm
                        </span>
                    </div>
                    <div class="facilities mb-3">
                        <h6>Quantity : </h6>
                        
                        <span class="badge rounded-pill bg-light text-dark text-wrap bg-secondary">
                            4 left
                        </span>
                    </div>
                    <div class="guests44 mb-3">
                        <h6>colors : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Black
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           White
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Red
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Brown
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Blue
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          yellogreen
                        </span>
                    </div>
                </div>
                <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                    <button class="btn btn-danger"> <i class="bi bi-trash"></i> Delete</button>
                    <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#edit_room">
                        Edit
                    </button>
                </div>
            </div>
        </div>

        <!-- product-4   -->
        <div class="card mb-2 border-0 shadow mt-4">
            <div class="row g-0 p-3 align-items-center">
                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                    <img src="img/products/-473Wx593H-700810029-aqua-MODEL.avif" class="img-fluid rounded-start" alt="..." style="height: 300px; object-fit: cover;">
                </div>
                <div class="col-md-5 px-lg-3 px-md-3 px-0">
                <h5 style="color:chocolate;">QUELEA</h5>
                            <h6 class="card-title text-secondary">Men Shirt with Band Collar</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹549</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(75% off)</i>
                            </div>
                    <div class="features mb-3">
                        <h6 class="mb-1">Size : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            xxl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          xl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          lg
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          sm
                        </span>
                    </div>
                    <div class="facilities mb-3">
                        <h6>Quantity : </h6>
                        
                        <span class="badge rounded-pill bg-light text-dark text-wrap bg-secondary">
                            4 left
                        </span>
                    </div>
                    <div class="guests44 mb-3">
                        <h6>colors : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Black
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           White
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Red
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Brown
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Blue
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          yellogreen
                        </span>
                    </div>
                </div>
                <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                    <button class="btn btn-danger"> <i class="bi bi-trash"></i> Delete</button>
                    <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#edit_room">
                        Edit
                    </button>
                </div>
            </div>
        </div>

        <!-- product-5  -->
        <div class="card mb-2 border-0 shadow mt-4">
            <div class="row g-0 p-3 align-items-center">
                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                    <img src="img/products/-473Wx593H-701022059-pink-MODEL.avif" class="img-fluid rounded-start" alt="..." style="height: 300px; object-fit: cover;">
                </div>
                <div class="col-md-5 px-lg-3 px-md-3 px-0">
                <h5 style="color:chocolate;">PANICIA</h5>
                            <h6 class="card-title text-secondary">Girls Fit and Flare Dress</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,999 </del><i class="text-secondary">(87% off)</i>
                            </div>
                    <div class="features mb-3">
                        <h6 class="mb-1">Size : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            xxl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          xl
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          lg
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          sm
                        </span>
                    </div>
                    <div class="facilities mb-3">
                        <h6>Quantity : </h6>
                        
                        <span class="badge rounded-pill bg-light text-dark text-wrap bg-secondary">
                            4 left
                        </span>
                    </div>
                    <div class="guests44 mb-3">
                        <h6>colors : </h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Black
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           White
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                           Red
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Brown
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          Blue
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                          yellogreen
                        </span>
                    </div>
                </div>
                <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                    <button class="btn btn-danger"> <i class="bi bi-trash"></i> Delete</button>
                    <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#edit_room">
                        Edit
                    </button>
                </div>
            </div>
        </div>

        
    </div>


    <?php
    include_once('inc/admin-footer.php');
    ?>