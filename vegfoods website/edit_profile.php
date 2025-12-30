<?php
include_once('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - VegFoods</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <!-- <a class="navbar-brand fw-bold text-primary" href="index">VEGFOODS</a> -->
    <div class="d-flex ms-auto">
      <a href="profile" class="btn btn-outline-primary">Profie</a>
    </div>
  </div>
</nav>

<!-- Registration Form -->
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="text-center mb-4">Edit Profile</h3>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
          <?php endif; ?>

          <form method="POST" action="">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="Enter Your Name" name="name" class="form-control" value="<?php echo $fetch->name; ?>"  placeholder="Name" >
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?php echo $fetch->email; ?>"  placeholder="Email" >
            </div>

            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="number" name="phone" class="form-control" value="<?php echo $fetch->phone; ?>" placeholder="Phone" >
            </div>

            <div class="mb-3">
              <label class="form-label">Address</label>
              <input type="Enter Your Adress" name="address" class="form-control" value="<?php echo $fetch->address; ?>"  placeholder="Address">
            </div>

            
             <button type="submit" name="save" class="btn btn-primary w-100">Save Changes</button>
          </form>



        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
z