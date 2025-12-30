<?php
include ('header.php');
?>


<main class="col-md-10 ms-sm-auto px-4">
  <h1 class="h3 mt-3">Edit Category</h1>
  
  <form method="post" action="" enctype="multipart/form-data">
    
    <div class="mb-3">
        <label class="form-label">category Name</label>
        <input type="text" name="category name" value="<?php echo $fetch->category_name; ?>" class="form-control" placeholder="Product name">
    </div>

    <div class="mb-3">
        <label class="form-label">description</label>
        <input type="text" name="description" value="<?php echo $fetch->description; ?>" class="form-control" placeholder="Product description">
    </div>

    <div class="mb-3">
        <label class="form-label">Category Image</label>
        <input type="file" name="category_image" class="form-control" placeholder="category image">
        <img src="assets/images/categories/all categories/<?php echo $fetch->category_image;?>" width="100px" />
    </div>

    <button type="submit" name="update" class="btn btn-primary">Update Category</button>
    </form>


    </main>


