<?php include 'header.php'; ?>
<?php
// Categories - dummy data array
$categories = [
  ['id'=>1,'name'=>'Vegetables','slug'=>'vegetables','count'=>45],
  ['id'=>2,'name'=>'Fruits','slug'=>'fruits','count'=>30],
  ['id'=>3,'name'=>'Herbs','slug'=>'herbs','count'=>12],
];

include_once('header.php');
?>

<!-- <div class="container" style="padding-top:20px;">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Categories</h3>
    <a class="btn btn-success" href="#add">Add Category</a>
  </div>
  <div class="card p-3 mb-3" id="add">
    <form method="post" action="#">
      <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="name" placeholder="Category name" value=""></div>
        <div class="col-md-4"><input class="form-control" name="slug" placeholder="Slug" value=""></div>
        <div class="col-md-4"><button class="btn btn-primary">Save Category</button></div>
      </div>
    </form>
  </div>

  <div class="card p-3">
    <h5>All Categories</h5>
    <div class="table-wrap mt-2">
      <table class="table table-hover table-bordered">
        <thead><tr>
          <th>ID</th>
          <th>Name</th>
          <th>Slug</th>
          <th>Products</th>
          <th>Actions</th>
        </tr>
      </thead>
        <tbody>
        <?php foreach($categories as $c): ?>
          <tr>
            <td><?php echo $c['id']; ?></td>
            <td><?php echo htmlspecialchars($c['name']); ?></td>
            <td><?php echo htmlspecialchars($c['slug']); ?></td>
            <td><?php echo $c['count']; ?></td>
            <td>
              <a class="btn btn-sm btn-outline-primary" href="#"> <i class="fa fa-edit"></i></a>
              <a class="btn btn-sm btn-outline-danger" href="#"> <i class="fa fa-trash"></i></a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div> -->
  
  
<div class="container" style="padding-top:20px;">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Categories</h3>
    <a class="btn btn-success" href='add_categories'>Add Category</a>
  </div>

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
  </div>
 -->


  <div class="card p-3">
    <h5>Manage Categories</h5>
    <div class="table-wrap mt-2">
      <table class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Image</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
           <?php
					  foreach($cate_arr as $value)
					  {
					  ?>

            <tr>
						  <td ><?php echo $value->category_id?></td>
						  <td><?php echo $value->category_name?></td>				  
              <td><?php echo $value->description?></td>
              <td><img width="100px" src="assets/images/categories/all categories/<?php echo $value->category_image?>"/></td>
						  <td class="px-0">
              <a class="btn btn-sm btn-outline-primary" href="edit_cate?edit_cate=<?php echo $value->category_id?>">Edit</a> 
              <a class="btn btn-sm btn-outline-danger" href="delete?del_cate=<?php echo $value->category_id?>">Del</a>
              
							<!-- <a href="" class="btn btn-primary">Edit</a>
							<a href="" class="btn btn-danger">Delete</a> -->
						  </td>
						</tr>

            <?php
					  }
					 ?>


        
          <!-- <?php foreach($categories as $c): ?>
            <tr>
              <td><?php echo $c['id']; ?></td>
              <td><?php echo htmlspecialchars($c['name']); ?></td>
              <td>
                <?php if(!empty($c['image'])): ?>
                  <img src="uploads/<?php echo htmlspecialchars($c['image']); ?>" alt="Category Image" style="width:60px; height:60px; object-fit:cover; border-radius:5px;">
                <?php else: ?>
                  <span class="text-muted">No Image</span>
                <?php endif; ?>
              </td>
              <td><?php echo $c['count']; ?></td>
              <td>
                <a class="btn btn-sm btn-outline-primary" href="#"> <i class="fa fa-edit"></i></a>
                <a class="btn btn-sm btn-outline-danger" href="#"> <i class="fa fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?> -->
        </tbody>
      </table>
    </div>
  </div>
</div>




  <footer class="text-center py-3 mt-4"><small>&copy; 2025 VegeFoods Admin Panel</small></footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
<?php include 'footer_snippet.php'; ?>
