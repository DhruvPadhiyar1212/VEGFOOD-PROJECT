<?php include 'header.php'; ?>

<div class="container" style="padding-top:20px;">
  <h3>Cart Items</h3>
  <div class="card p-3">
    <div class="table-wrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Cart ID</th>
            <th>Customer ID</th>
            <th>Product ID</th>
            <th>Quantity</th>
            <th>Actions</th>
          </tr>
        </thead>

         <?php
					  foreach($cart_arr as $value)
					  {
					  ?>

            <tr>
						  <td ><?php echo $value->cart_id?></td>
						  <td><?php echo $value->customer_id?></td>
						  <td><?php echo $value->product_id?></td>
              <td><?php echo $value->quantity?></td>
						  <td class="px-0">
							<a class="btn btn-sm btn-outline-primary" href="#">Edit</a> 
              <a class="btn btn-sm btn-outline-danger" href="#">Del</a>
						  </td>
						</tr>

            <?php
					  }
					 ?>

        <!-- <tbody>
        <?php foreach($carts as $c): ?>
          <tr><td><?php echo $c['id']; ?></td><td><?php echo htmlspecialchars($c['customer']); ?></td><td><?php echo htmlspecialchars($c['items']); ?></td><td><?php echo $c['total']; ?></td><td><a class="btn btn-sm btn-outline-primary" href="#">View</a></td></tr>
        <?php endforeach; ?>
        </tbody> -->
      </table>
    </div>
  </div>

  <footer class="text-center py-3 mt-4"><small>&copy; 2025 VegeFoods Admin Panel</small></footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
<?php include 'footer_snippet.php'; ?>
