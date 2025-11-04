<!DOCTYPE html>
<html lang="en">

<head>
    <title>Admin Panel</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="css/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>




    <script src="js/jquery-3.5.1.slim.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="script/bootstrap.min.js"></script>
    <!-- Chart.js -->
    <script src="js/chart.js"></script>
    <script src="script/scripts.js"></script>
    <script src="script/charts.js"></script>
    <link rel="stylesheet" href="css/common.css">


  
</head>

<body>
    <div class="offcanvas offcanvas-start text-bg-dark" id="demo" style="width: 300px;">
        <div class="offcanvas-header">
            <a class="navbar-brand text-center" href="#">
                <u class=""><b class="text-danger h3" style="text-shadow: 2px 2px 8px rgb(243, 1, 1);">Easy</b> <b class="logo h3" style="text-shadow: 2px 2px 8px rgb(0, 0, 0);">Fitz</b></u>
                <p class="h6 text-info" style="font-family: 'Comic Sans MS', cursive, sans-serif; font-weight: 400;">Casual Store</p>
            </a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_dashbord.php"><i class="btn bi bi-house text-light "></i>Dashboard</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_products.php"><i class="btn bi bi-box  text-light "></i>products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_orders.php"><i class="btn bi bi-archive text-light "></i> Orders</a>
                </li>
                

                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_sales.php"><i class=" btn bi bi-currency-rupee text-light"></i>Sales</a>
                </li>
                




               
               
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_User-query.php"><i class="btn bi bi-patch-question text-light"></i>User-query</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_settings.php"><i class="btn bi bi-gear text-light"></i>Settings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="admin_users.php"><i class="btn bi bi-person-add text-light"></i>Users</a>
                </li>
            </ul>
            
        </div>
    </div>

    <div class="container-fluid bg-light d-flex align-items-center p-2 justify-content-between navbar-secondary  sticky-header">
        <button class="btn btn-dark me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#demo">
            <i class="bi bi-list fs-3"></i>
        </button>
        <form class="d-flex align-items-center">
            <input class="form-control me-2" type="search" placeholder="Search">
            <button class="btn btn-light fw-bold hover-effect" type="submit"><i class="bi bi-search"></i></button>
        </form>
        <ul class="navbar-nav d-flex flex-row ms-3 col-lg-1 mt-lg-2">
        <li class="nav-item ">
                <a class="nav-link" href="#"><i class="bi bi-bell-fill"></i></a>
            </li>
            <li class="nav-item ms-4 p-lg-8">
                <a class="nav-link" href="#"><i class="bi bi-chat-left-dots-fill"></i></a>
            </li>
            <li class="nav-item dropdown ms-4 p-lg-8">
                <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-lines-fill"></i>
                </a>
                <ul class="dropdown-menu" aria-labelledby="accountDropdown">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-people"></i>  Edit profile</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-chat-right"></i>  Inbox</a></li>
                    <hr>
                    <li><a class="dropdown-item" href="admin_settings.php"><i class="bi bi-gear-fill"></i> Setting</a></li>
                    <li><a class="dropdown-item" href="admin_index.php"><i class="bi bi-door-open-fill"></i>  Logout</a></li>
                   
                </ul>
            </li>
            
        </ul>
    </div>
