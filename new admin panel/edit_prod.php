<?php
include ('header.php');
?>


<main class="col-md-10 ms-sm-auto px-4">
  <h1 class="h3 mt-3">Edit Products</h1>
  
  <form method="post" action="" enctype="multipart/form-data">
    
    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="product name" value="<?php echo $fetch->product_name; ?>" class="form-control" placeholder="Product name">
    </div>
    <div class="mb-3">
        <label class="form-label">price</label>
        <input type="text" name="price" value="<?php echo $fetch->price; ?>" class="form-control" placeholder="Product price">
    </div>

    <div class="mb-3">
        <label class="form-label">description</label>
        <input type="text" name="description" value="<?php echo $fetch->description; ?>" class="form-control" placeholder="Product description">
    </div>

    <div class="mb-3">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control" placeholder="Product image">
        <img src="assets/images/products/all categories/<?php echo $fetch->image;?>" width="50px" height="50px" />
    </div>

    <button type="submit" name="update" class="btn btn-primary">Update Product</button>
    </form>


    </main>


