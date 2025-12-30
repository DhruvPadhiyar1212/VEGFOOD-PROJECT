<?php include 'header.php'; ?>
<?php
$orders = [
  ['order'=>'#1008','customer'=>'Ravi Kumar','items'=>'Spinach x2','total'=>'₹80','date'=>'2025-10-26','status'=>'Delivered'],
  ['order'=>'#1009','customer'=>'Priya Singh','items'=>'Banana x2','total'=>'₹120','date'=>'2025-10-28','status'=>'Processing'],
];

include_once('header.php');
?>

<div class="container" style="padding-top:20px;">
  <h3>Orders</h3>
  <div class="card p-3">
    <div class="table-wrap">
      <table class="table table-sm table-bordered">
        <thead>
          <tr>
            <th>Order#</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Order Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>

        <?php
					  foreach($ord_arr as $value)
					  {
					  ?>

            <tr>
						  <td ><?php echo $value->order_id?></td>
						  <td><?php echo $value->customer_id?></td>
						  <td><?php echo $value->total_amount?></td>
              <td><?php echo $value->order_date?></td>
              <td><?php echo $value->status?></td>
						  <td class="px-0">
							<a class="btn btn-sm btn-outline-primary" href="#">Edit</a> 
              <a class="btn btn-sm btn-outline-danger" href="#">Del</a>
						  </td>
						</tr>

            <?php
					  }
					 ?>




        <!-- <tbody>
        <?php foreach($orders as $o): ?>
          <tr>
            <td><?php echo $o['order']; ?></td>
            <td><?php echo htmlspecialchars($o['customer']); ?></td>
            <td><?php echo htmlspecialchars($o['items']); ?></td>
            <td><?php echo $o['total']; ?></td>
            <td><?php echo $o['date']; ?></td>
            <td><?php if($o['status']=='Delivered') echo '<span class="badge bg-success">Delivered</span>'; else echo '<span class="badge bg-warning">Processing</span>'; ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody> -->
      </table>
    </div>
  </div>

  <footer class="text-center py-3 mt-4"><small>&copy; 2025 VegeFoods Admin Panel </small></footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
<?php include 'footer_snippet.php'; ?>
