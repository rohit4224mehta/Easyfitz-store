<?php
include('header.php');
?>

<style>
  /* products section style   */
  .image-container:hover .overlay {
    opacity: 1;
    transition: opacity 0.3s ease-in-out;
  }

  .hover-effect:hover {
    background-color: white !important;
    color: black !important;
    border: 1px solid black;
    border-color: black;
  }
  
  .card {
    transition: transform 0.3s ease;
  }

  .card:hover {
    transform: translateY(-10px);
  }
</style>
 <!-- Shop Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <!-- Shop Sidebar Start -->
        <div class="col-lg-3 col-md-12">
               
               <!-- Price Start -->
               <div class="border-bottom mb-4 pb-4">
                 <h5 class="font-weight-bold mb-4">Filter by Price</h5>
                 <form>
 <div class="mb-3">
   <label for="min-price" class="form-label">Minimum Price</label>
   <div class="input-group">
     <button class="btn btn-outline-secondary" type="button" id="btn-decrease-min">-</button>
     <input type="number" class="form-control text-center" id="min-price" value="0" min="0" step="10">
     <button class="btn btn-outline-secondary" type="button" id="btn-increase-min">+</button>
   </div>
 </div>
 <div class="mb-3">
   <label for="max-price" class="form-label">Maximum Price</label>
   <div class="input-group">
     <button class="btn btn-outline-secondary" type="button" id="btn-decrease-max">-</button>
     <input type="number" class="form-control text-center" id="max-price" value="500" min="0" step="10">
     <button class="btn btn-outline-secondary" type="button" id="btn-increase-max">+</button>
   </div>
 </div>
 <button type="submit" class="btn btn-dark text-light mt-2 w-100">Apply Filter</button>
</form>
</div>
<!-- Price End -->


<!-- Price Range End -->

             <!-- Color Start -->
             <div class="border-bottom mb-4 pb-4">
                 <h5 class="font-weight-semi-bold mb-4">Filter by color</h5>
                 <form>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" checked id="color-all">
                         <label class="custom-control-label" for="price-all">All Color</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" id="color-1">
                         <label class="custom-control-label" for="color-1">Black</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" id="color-2">
                         <label class="custom-control-label" for="color-2">White</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" id="color-3">
                         <label class="custom-control-label" for="color-3">Red</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" id="color-4">
                         <label class="custom-control-label" for="color-4">Blue</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
                         <input type="checkbox" class="custom-control-input" id="color-5">
                         <label class="custom-control-label" for="color-5">Green</label>
                     </div>
                 </form>
             </div>
             <!-- Color End -->

             <!-- Size Start -->
             <div class="mb-5">
                 <h5 class="font-weight-semi-bold mb-4">Filter by size</h5>
                 <form>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" checked id="size-all">
                         <label class="custom-control-label" for="size-all">All Size</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" id="size-1">
                         <label class="custom-control-label" for="size-1">XS</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" id="size-2">
                         <label class="custom-control-label" for="size-2">S</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" id="size-3">
                         <label class="custom-control-label" for="size-3">M</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                         <input type="checkbox" class="custom-control-input" id="size-4">
                         <label class="custom-control-label" for="size-4">L</label>
                     </div>
                     <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
                         <input type="checkbox" class="custom-control-input" id="size-5">
                         <label class="custom-control-label" for="size-5">XL</label>
                     </div>
                 </form>
             </div>
             <!-- Size End -->
         </div>
         <!-- Shop Sidebar End -->

        <!-- Shop Product Start -->
        <div class="col-lg-9 col-md-12">
            <div class="row pb-3">
                <div class="col-12 pb-1">
                <h1 class="text-center font-weight-bold" style="text-shadow: 2px 2px 8px rgb(0, 0, 0);">Latest Collection</h1>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <form action="">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search by name">
                                <div class="input-group-append">
                                    <span class="input-group-text bg-transparent text-primary">
                                        <i class="fa fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </form>
                        <div class="dropdown ml-4">
                           <button class="btn border dropdown-toggle" type="button" id="triggerId" data-bs-toggle="dropdown"
                             aria-expanded="false">
                              Sort by
                           </button>
                          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="triggerId">
                             <li><a class="dropdown-item" href="#">Latest</a></li>
                            <li><a class="dropdown-item" href="#">Popularity</a></li>
                             <li><a class="dropdown-item" href="#">Best Rating</a></li>
                            </ul>
                        </div>

                    </div>
                </div>

                <!-- product-1  -->
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/-473Wx593H-700989710-khaki-MODEL2.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">PARALIANS</h5>
                            <h6 class="card-title text-secondary">Men Track Pants</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹338</span>
                                <del class="ms-2 text-muted">₹1,299</del><i class="text-secondary">(74% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>
                        <!-- product-2  -->


                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/man clothes/fashion-and-youth-black-sweat-shirts-men-regular-fit-sweatshirt.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">FASHION AND YOUTH</h5>
                            <h6 class="card-title text-secondary">Men Regular Fit Sweatshirt</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹498</span>
                                <del class="ms-2 text-muted">₹1,999 
                                </del><i class="text-secondary">(75% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>
                        <!-- product-3  -->


                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/man clothes/-473Wx593H-700810029-aqua-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">QUELEA</h5>
                            <h6 class="card-title text-secondary">Men Shirt with Band Collar</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹549</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(75% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>
                        <!-- product-4  -->

                      

                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Women clothes/-473Wx593H-466486676-wine-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">ICHAA</h5>
                            <h6 class="card-title text-secondary">Floral Print To & Pyjamas Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹537</span>
                                <del class="ms-2 text-muted">₹1,990</del><i class="text-secondary">(73% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>
                        <!-- product-5  -->

                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Women clothes/-473Wx593H-700316242-white-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">RED TAPE</h5>
                            <h6 class="card-title text-secondary">Men Round-Toe Lace-Up Sneakers</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹1,280</span>
                                <del class="ms-2 text-muted">₹6,399 </del><i class="text-secondary">(80% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>
                        <!-- product-6  -->


                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-701022059-pink-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">PANICIA</h5>
                            <h6 class="card-title text-secondary">Girls Fit and Flare Dress</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,999 </del><i class="text-secondary">(87% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- product-7  -->

                      

                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-700871848-offwhite-MODEL6.avif" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">FASHION DREAM</h5>
                            <h6 class="card-title text-secondary">Women Embroidery Kurta Suit Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹1,311</span>
                                <del class="ms-2 text-muted">₹3,449</del><i class="text-secondary">(62% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- product-8  -->


                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-701027553-multi-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">J & JP</h5>
                            <h6 class="card-title text-secondary">Boys Camouflage Pants and T-shirt Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(80% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>

                 <!-- product-9  -->


                 <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-701027553-multi-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">J & JP</h5>
                            <h6 class="card-title text-secondary">Boys Camouflage Pants and T-shirt Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(80% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>


                 <!-- product-10  -->


                 <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-701027553-multi-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">J & JP</h5>
                            <h6 class="card-title text-secondary">Boys Camouflage Pants and T-shirt Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(80% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>


                 <!-- product-11  -->


                 <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-701027553-multi-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">J & JP</h5>
                            <h6 class="card-title text-secondary">Boys Camouflage Pants and T-shirt Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(80% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>


                 <!-- product-12  -->


                 <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-701027553-multi-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">J & JP</h5>
                            <h6 class="card-title text-secondary">Boys Camouflage Pants and T-shirt Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(80% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>


                 <!-- product-13  -->


                 <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-701027553-multi-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">J & JP</h5>
                            <h6 class="card-title text-secondary">Boys Camouflage Pants and T-shirt Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(80% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>

                 <!-- product-14  -->


                 <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-701027553-multi-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">J & JP</h5>
                            <h6 class="card-title text-secondary">Boys Camouflage Pants and T-shirt Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(80% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>


                 <!-- product-15  -->


                 <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow rounded">
                        <div class="image-container position-relative">
                            <img src="Images/Kids clothes/-473Wx593H-701027553-multi-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants"
                                style="height: 300px; object-fit: cover;">
                            <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
                            </div>
                        </div>

                        <div class="card-body text-center">
                            <h5 style="color:chocolate;">J & JP</h5>
                            <h6 class="card-title text-secondary">Boys Camouflage Pants and T-shirt Set</h6>
                            <div class="price d-inline-flex align-items-center text-success fw-bold">
                                <span>₹399</span>
                                <del class="ms-2 text-muted">₹2,197
                                </del><i class="text-secondary">(80% off)</i>
                            </div>
                            <div class="rating mt-2 text-danger">
                              <i class="fas fa-star" data-value="1"></i>
                                 <i class="fas fa-star" data-value="2"></i>
                                <i class="fas fa-star" data-value="3"></i>
                               <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                            </div>

                            <a href="#" class="btn btn-dark  mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add to Cart</a>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <!-- start js of rating view  -->
        <script>
    // JavaScript to make the star rating dynamic
    document.querySelectorAll('.rating i').forEach(star => {
        star.addEventListener('click', function () {
            const value = parseInt(this.getAttribute('data-value')); // Get the star value
            updateStars(value); // Update the star rating visually
        });
    });

    function updateStars(rating) {
        document.querySelectorAll('.rating i').forEach(star => {
            const value = parseInt(star.getAttribute('data-value'));
            if (value <= rating) {
                star.classList.add('text-danger'); // Highlight the star
                star.classList.remove('text-muted');
                star.classList.replace('far', 'fas'); // Filled star
            } else {
                star.classList.add('text-muted'); // Unhighlight the star
                star.classList.remove('text-danger');
                star.classList.replace('fas', 'far'); // Outline star
            }
        });
    }

    // Initialize with a default rating (e.g., 3 stars)
    updateStars(3);
</script>
<!-- End js of rating view  -->
        <!-- Shop Product End -->
    </div>
</div>
<!-- Shop End -->



<?php
  include('footer.php');

  ?>