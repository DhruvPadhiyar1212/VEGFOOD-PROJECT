<?php

if(isset($_SESSION['id']))
{
	
}
else
{
	echo "<script>
	window.location='login';
	</script>";
}	

// Updated header.php - collapsible dark sidebar for VegeFoods admin panel
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VegeFoods Admin - Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="d-flex" id="wrapper">

  <!-- Sidebar -->
  <nav id="sidebar" class="bg-dark text-white border-end " >
    <div class="sidebar-header p-3 d-flex align-items-center justify-content-between">
      <h4 class="m-0">VegeFoods</h4>
      <button class="btn btn-sm btn-outline-light d-md-none" id="sidebarClose"><i class="fa fa-times"></i></button>
    </div>
    <div class="list-group list-group-flush">
      <a href="dashboard" class="list-group-item list-group-item-action bg-dark text-white border-0"><i class="fa fa-chart-line me-2"></i> Dashboard</a>

      <a class="list-group-item list-group-item-action bg-dark text-white border-0" data-bs-toggle="collapse" href="#catMenu" role="button" aria-expanded="false" aria-controls="catMenu">
        <i class="fa fa-list me-2"></i> Categories <i class="fa fa-caret-down float-end"></i>
      </a>
      <div class="collapse" id="catMenu">
        <a href="add_categories" class="list-group-item list-group-item-action bg-dark text-white border-0 ps-5">Add Categories</a>
        <a href="categories" class="list-group-item list-group-item-action bg-dark text-white border-0 ps-5">Manage Categories</a>
      </div>

      <a class="list-group-item list-group-item-action bg-dark text-white border-0" data-bs-toggle="collapse" href="#prodMenu" role="button" aria-expanded="false" aria-controls="prodMenu">
        <i class="fa fa-boxes-stacked me-2"></i> Products <i class="fa fa-caret-down float-end"></i>
      </a>
      <div class="collapse" id="prodMenu">
        <a href="add_products" class="list-group-item list-group-item-action bg-dark text-white border-0 ps-5">Add Products</a>
        <a href="products" class="list-group-item list-group-item-action bg-dark text-white border-0 ps-5">Manage Products</a>
      </div>

      <a href="contacts" class="list-group-item list-group-item-action bg-dark text-white border-0"><i class="fa fa-address-book me-2"></i> Contacts</a>
      <a href="customers" class="list-group-item list-group-item-action bg-dark text-white border-0"><i class="fa fa-users me-2"></i> Customers</a>
      <a href="orders" class="list-group-item list-group-item-action bg-dark text-white border-0"><i class="fa fa-receipt me-2"></i> Orders</a>
      <a href="feedback" class="list-group-item list-group-item-action bg-dark text-white border-0"><i class="fa fa-comment-dots me-2"></i> Feedback</a>
      <a href="cart" class="list-group-item list-group-item-action bg-dark text-white border-0"><i class="fa fa-receipt me-2"></i> Cart</a>
    </div>


  </nav>

  <!-- Page content wrapper -->
  <div id="page-content-wrapper" class="w-100">
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
      <div class="container-fluid">
        <button class="btn btn-dark" id="sidebarToggle"><i class="fa fa-bars"></i></button>
        <a class="navbar-brand ms-3" href="#">Admin Panel</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav" aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

       
         <div class="collapse navbar-collapse" id="topNav">
          <ul class="navbar-nav ms-auto mt-2 mt-lg-0">

              <?php
              if(isset($_SESSION['email']))
              {
              ?>
                      <!-- <li><a href="admin_login">Logout</a></li> -->
              <li class="nav-item"><?php echo $_SESSION['email']?></a></li>
              <?php
              }
              ?>   
                <li class="nav-item"><a class="nav-link text-danger" href="admin_logout">
                  <i class="fa fa-sign-out-alt"></i> Logout</a>
              </li>
           </ul> 
          </div>
         
    </div>
    </nav>

    <!-- <div class="container-fluid p-4"> -->
    <!-- START PAGE CONTENT -->

<!-- Original header/body fragment preserved below if present -->
<!--
<!doctype html>
<html lang="en">

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <a class="navbar-brand ms-3" href="index.php"><i class="fa fa-leaf"></i> VegeFoods Admin</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navMenu">
    <ul class="navbar-nav ms-auto me-3">
      <li class="nav-item"><a class="nav-link" href="dashboard">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="categories">Categories</a></li>
      <li class="nav-item"><a class="nav-link" href="products">Products</a></li>  
      <li class="nav-item"><a class="nav-link" href="customers">Customers</a></li>
      <li class="nav-item"><a class="nav-link" href="orders">Orders</a></li>
      <li class="nav-item"><a class="nav-link" href="contacts">Contacts</a></li>
      <li class="nav-item"><a class="nav-link" href="feedback">Feedback</a></li>
      <li class="nav-item"><a class="nav-link" href="cart">Cart</a></li>
    </ul>
  </div>
</nav>
-->

<!-- PAGE CONTENT WILL FOLLOW -->
