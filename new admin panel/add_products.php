
<?php
include_once('header.php');
?>
<!-- 
<div class="card p-3 mb-3" id="add">
    <form method="post" action="#">
      <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="name" placeholder="Product name" value="Organic Spinach"></div>
        <div class="col-md-3"><input class="form-control" name="price" placeholder="Price" value="₹40/kg"></div>
        <div class="col-md-3"><select class="form-select" name="category"><option>Vegetables</option><option>Fruits</option></select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
      </div>
    </form>
  </div> -->

  <div class="container d-flex justify-content-center" style="padding-top:30px;" >
  <div class="card p-4" style="max-width:700px; width:100%;">
    <h3 class="text-center mb-4" style='color: #0bad54ff'>Add Products</h3>

    <form method="post" action="#" enctype="multipart/form-data">
      <div class="row g-3">
        
        <!-- Product Name -->
        <div class="col-md-12">
          <input type="text" class="form-control" name="product_name" placeholder="Product Name" required>
        </div>

        <!-- Category Name -->
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Select Categories</label>
					
					  <select name="category_id" class="form-control">
						<?php
						foreach($cate_arr as $data)
						{
						?>
						<option value="<?php echo $data->category_id;?>">
							<?php echo $data->category_name;?>
						</option>
						<?php
						}
						?>
					  </select>	
					 
                    </div>
            <!-- <option value="Vegetables">Vegetables</option>
            <option value="Fruits">Fruits</option>
            <option value="Dairy">Dairy</option>
            <option value="Grains">Grains</option> -->
         
        <!-- Product Price -->
         <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Product Price</label>
            <input type="number" name="price" class="form-control" >
          </div>
        <!-- <div class="col-md-12">
          <input type="text" class="form-control" name="price" placeholder="Product Price (₹)" required>
        </div> -->

        <!-- Product Description -->
        <div class="col-md-12">
          <textarea class="form-control" name="description" rows="4" placeholder="Product Description"></textarea>
        </div>

        <!-- Product Image -->
         <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Categories Image</label>
            <input type="file" name="image" class="form-control" >
          </div>
                   
        <!-- <div class="col-md-12">
          <input type="file" class="form-control" name="image" accept="image/*" required>
        </div> -->

        <!-- Submit Button -->
        <div class="col-md-12">
          <button type="submit" name='submit' class="btn btn-success w-100">Add Product</button>
        </div>

      </div>
    </form>
  </div>
</div>


  
<?php include 'footer_snippet.php'; ?>
