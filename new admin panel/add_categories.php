
<?php
include_once('header.php');
?>

<!-- <div class="card p-3 mb-3" id="add">
    <form method="post" action="#" enctype="multipart/form-data">
        
      <div class="row g-2">
        <div class="col-md-4">
          <input class="form-control" name="name" placeholder="Category name" value="">
        </div>
        <div class="col-md-4">
          <input type="file" class="form-control" name="image" accept="image/*">
        </div>
        <div class="col-md-4">
          <button class="btn btn-primary">Save Category</button>
        </div>
      </div>
    </form>
  </div> -->

  
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Category</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      max-width: 700px;
      margin: 50px auto;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
    }
    h3 {
      text-align: center;
      margin-bottom: 20px;
      color: #0bad54ff;
      font-weight: 600;
    }
    .btn-primary {
      width: 100%;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="card p-4 mb-3" id="add">
      <h3>Add Category</h3>
      <form method="post" action="#" enctype="multipart/form-data">
        <div class="row g-3">
          <div class="col-md-12">
            <input type="text" class="form-control" name="category_name" placeholder="Category Name" required>
          </div>
          <div class="col-md-12">
            <input type="text" class="form-control" name="description" placeholder="Description" required>
          </div>
          <div class="col-md-12">
            <input type="file" class="form-control" name="category_image" accept="image/*" required>
          </div>
          <!-- <div class="col-md-12">
            <button type="submit" class="btn btn-success">Save Category</button>
          </div> -->
           <!-- Submit Button -->
        <div class="col-md-12">
          <button type="submit"  name='submit' class="btn btn-success w-100">Save Catagory</button>
        </div>

        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<?php include 'footer_snippet.php'; ?>
