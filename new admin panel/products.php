<?php include 'header.php'; ?>
<?php
// Products - dummy array
$products = [
  ['id'=>101,'image'=>'https://via.placeholder.com/48','name'=>'Organic Spinach','category'=>'Vegetables','price'=>'₹40/kg','stock'=>120],
  ['id'=>102,'image'=>'https://via.placeholder.com/48','name'=>'Banana (kg)','category'=>'Fruits','price'=>'₹60/kg','stock'=>80],
  ['id'=>103,'image'=>'https://via.placeholder.com/48','name'=>'Coriander Bundle','category'=>'Herbs','price'=>'₹25/bunch','stock'=>50],
];

include_once('header.php');
?>

<div class="container" style="padding-top:20px;">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Products</h3>
    <a class="btn btn-success" href='add_products'>Add Product</a>
  </div>
  <!-- <div class="card p-3 mb-3" id="add">
    <form method="post" action="#">
      <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="name" placeholder="Product name" value="Organic Spinach"></div>
        <div class="col-md-3"><input class="form-control" name="price" placeholder="Price" value="₹40/kg"></div>
        <div class="col-md-3"><select class="form-select" name="category"><option>Vegetables</option><option>Fruits</option></select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
      </div>
    </form>
  </div> -->

  <div class="card p-3">
    <h5>Manage Product </h5>
    <div class="table-wrap mt-2">
      <table class="table table-sm table-striped">
        <thead>
          <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Category ID</th>
            <th>Price</th>
            <th>Description</th>
            <th>Image</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>

        <?php
					  foreach($prod_arr as $value)
					  {
					  ?>

            <tr>
						  <td ><?php echo $value->product_id?></td>	  
						  <td ><?php echo $value->product_name?></td>
              <td ><?php echo $value->category_id?></td>
						  <td><?php echo $value->price?></td>
						  <td><?php echo $value->description?></td>
              <td><img width="100px" src="assets/images/products/all categories/<?php echo $value->image?>"/></td>
              <!-- <td><?php echo $value->STATUS?></td> -->
              
						  <td class="px-0">
							  <a class="btn btn-sm btn-outline-primary" href="edit_prod?edit_prod=<?php echo $value->product_id?>"">Edit</a> 
                <a class="btn btn-sm btn-outline-danger"href="delete?del_prod=<?php echo $value->product_id?>">Del</a>
                <a class="btn btn-sm btn-outline-success"href="admin_status?status_product=<?php echo $value->product_id?>">
                  <?php echo $value->STATUS?>
                </a>

						  </td>
						</tr>

            <?php
					  }
					 ?> 







        <!-- <?php foreach($products as $p): ?>
          <tr>
            <td><?php echo $p['id']; ?></td>
            <td><img src="<?php echo $p['image']; ?>" class="logo-small"></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo htmlspecialchars($p['category']); ?></td>
            <td><?php echo $p['price']; ?></td>
            <td><?php echo $p['stock']; ?></td>
            <td><a class="btn btn-sm btn-outline-primary" href="#">Edit</a> <a class="btn btn-sm btn-outline-danger" href="#">Del</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div> -->

  <!-- <footer class="text-center py-3 mt-4"><small>&copy; 2025 VegeFoods Admin Panel </small></footer> -->
<!-- </div> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
<?php include 'footer_snippet.php'; ?>
