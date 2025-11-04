

    <?php
    include_once('inc/admin-header.php');
    ?>
    <div class="container-fluid justify-content-between d-flex mt-8 col-lg-11 mt-lg-4  my-5">
        <div>
        <h1><b style="font-size: xx-large;">DASHBOARD</b> <br><p class="text-secondary">Easy Fitz Admin panel</p></h1>
        </div>
        <div>
            <a href="dashboard.php" class="text-secondary"><i class="bi bi-house-door-fill bg-light"></i>/dashboard</a>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
                    <div class="row">  <i data-feather="navigation" class="font-warning"></i>
                                            </div>
                        <div class="col-xxl-3 col-md-6 xl-50">
                            <div class="card o-hidden">
                                <div class="warning-box card-body">
                                    <div class="media static-top-widget align-items-center">
                                        <div class="icns-widgets">
                                            <div class="align-oself-center text-center">
                                              
                                        </div>
                                        <div class="media-body media-doll ">
                                        <i class=" btn bi bi-cursor bg-warning er">
                                        <div class="icons-widgets d-flex p-2text-light mt-4 my-4" type=""></i>
                                            <div class="align-self-center p-6 text-warning">
                                            <span class="m-0">Earnings</span>
                                            <h2 class="mb-0">$ <span class="counter">6659</span><small> This
                                                    Month</small>
                                            </h2>
                                            </div>
                                        </div>
                                            
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-md-6 xl-50">
                            <div class="card o-hidden">
                                <div class="secondary-box card-body">
                                    <div class="media static-top-widget align-items-center">
                                        <div class="icons-widgets">
                                            <div class="align-self-center text-center">
                                                <i data-feather="box" class="font-secondary"></i>
                                            </div>
                                        </div>
                                        <div class="media-body media-doller">
                                        <div class="icons-widgets d-flex p-2 ">
                                        <i class="btn bi bi-box bg-info text-light mt-4 my-4"></i>
                                            <div class="align-self-center p-6 text-info">
                                            <span class="m-0">Products</span>
                                            <h2 class="mb-0">$ <span class="counter">9856</span><small> This
                                                    Month</small>
                                            </h2>
                                            </div>
                                        </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-md-6 xl-50">
                            <div class="card o-hidden">
                                <div class="primary-box card-body">
                                    <div class="media static-top-widget align-items-center">
                                        <div class="icons-widgets">
                                            <div class="align-self-center text-center"><i data-feather="message-square"
                                                    class="font-primary"></i></div>
                                        </div>
                                        <div class="media-body media-doller">
                                        <div class="icons-widgets d-flex p-2 ">
                                        <i class="btn bi bi-chat-left bg-danger text-light mt-4 my-4"></i>
                                            <div class="align-self-center p-6 text-danger">
                                            <span class="m-0">Messages</span>
                                            <h2 class="mb-0">$ <span class="counter">893</span><small> This
                                            Month</small>
                                            </h2>
                                            </div>
                                        </div>    
                                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-md-6 xl-50">
                            <div class="card o-hidden">
                                <div class="danger-box card-body">
                                    <div class="media static-top-widget align-items-center">
                                        <div class="icons-widgets">
                                            <div class="align-self-center text-center"><i data-feather="users"
                                                    class="font-danger"></i></div>
                                        </div>
                                        <div class="media-body media-doller">
                                        <div class="icons-widgets d-flex p-2 ">
                                        <i class="btn bi bi-people bg-secondary text-light mt-4 my-4"></i>
                                            <div class="align-self-center p-6 text-secondary">
                                            <span class="m-0">New Vendors</span>
                                            <h2 class="mb-0">$ <span class="counter">5631</span><small> This
                                            Month</small>
                                            </h2>
                                            </div>
                                        </div>    
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- market value chart  -->
                         <div class="col-xxl-6 col-lg-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <h5>Market Value</h5>
                                    <div class="card-options">
                                        <a href="#" class="card-options-item" data-toggle="card-collapse"><i
                                                class="bi bi-chevron-double-down"></i></a>
                                        <a href="#" class="card-options-item" data-toggle="card-reload"><i
                                                class="bi bi-arrow-repeat"></i></a>
                                        <a href="#" class="card-options-item" data-toggle="card-remove"><i
                                                class="bi bi-x"></i></a>
                                    </div>
                                </div>
                                <div class="card-body">
                                <canvas id="marketValueChart" width="600" height="300"></canvas>
                                </div>
                            </div>
                            

    <!-- Bootstrap JS and dependencies -->
   
    <script>
        var ctx = document.getElementById('marketValueChart').getContext('2d');
        var marketValueChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['100', '200', '300', '400', '500', '600', '700'],
                datasets: [{
                    
                    data: [4.5, 4, 3.5, 3, 2.5, 2, 1.5],
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>


<?php 
     include_once('inc/admin-footer.php');
?>