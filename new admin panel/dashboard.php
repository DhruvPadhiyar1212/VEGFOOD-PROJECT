<?php include 'header.php'; ?>
<?php
// Dashboard - dummy counts
$products_count = 128;
$categories_count = 12;
$orders_count = 54;
$customers_count = 342;

include_once('header.php');
?>



<div class="container" style="padding-top:20px;">
  <div class="row g-3">
    <div class="col-md-3">
      <div class="card p-3 text-white bg-success">
        <h5><i class="fa fa-box-open"></i> Products</h5>
        <h2><?php echo $products_count; ?></h2>
        <small>Active products</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-white bg-primary">
        <h5><i class="fa fa-list"></i> Categories</h5>
        <h2><?php echo $categories_count; ?></h2>
        <small>Total categories</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-white bg-warning">
        <h5><i class="fa fa-shopping-cart"></i> Orders</h5>
        <h2><?php echo $orders_count; ?></h2>
        <small>New orders (7d)</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 text-white bg-danger">
        <h5><i class="fa fa-users"></i> Customers</h5>
        <h2><?php echo $customers_count; ?></h2>
        <small>Registered users</small>
      </div>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-lg-6">
      <div class="card p-3">
        <h5>Recent Orders</h5>
        <div class="table-wrap mt-2">
          <table class="table table-sm table-striped">
            <thead><tr><th>Order#</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              <tr><td>#1008</td><td>Ravi Kumar</td><td>₹540</td><td><span class="badge bg-success">Delivered</span></td></tr>
              <tr><td>#1009</td><td>Priya Singh</td><td>₹320</td><td><span class="badge bg-warning">Processing</span></td></tr>
              <tr><td>#1010</td><td>Amit Sharma</td><td>₹210</td><td><span class="badge bg-danger">Cancelled</span></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card p-3">
        <h5>Top Categories</h5>
        <ul class="list-group list-group-flush mt-2">
          <li class="list-group-item">Vegetables <span class="badge bg-secondary float-end">45</span></li>
          <li class="list-group-item">Fruits <span class="badge bg-secondary float-end">30</span></li>
          <li class="list-group-item">Herbs <span class="badge bg-secondary float-end">12</span></li>
        </ul>
      </div>
    </div>
  </div>

  <footer class="text-center py-3 mt-4"><small>&copy; 2025 VegeFoods Admin Panel </small></footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'footer_snippet.php'; ?>
