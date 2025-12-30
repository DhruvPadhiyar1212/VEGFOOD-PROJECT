<?php include 'header.php'; ?>
<?php
$customers = [
  ['id'=>201,'name'=>'Ravi Kumar','email'=>'ravi@mail.com','phone'=>'+91 98765 43210','registered'=>'2024-11-12'],
  ['id'=>202,'name'=>'Priya Singh','email'=>'priya@mail.com','phone'=>'+91 91234 56789','registered'=>'2025-01-04'],
];

include_once('header.php');
?>

<div class="container" style="padding-top:20px;">
  <h3>Customers</h3>
  <div class="card p-3">
    <div class="table-wrap">
      <table class="table table-sm table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Action</th>
          </tr>
        </thead>

          <?php
					  foreach($cust_arr as $value)
					  {
					  ?>

            <tr>
						  <td ><?php echo $value->customer_id?></td>
						  <td><?php echo $value->name?></td>
						  <td><?php echo $value->email?></td>
              <td><?php echo $value->phone?></td>
              <td><?php echo $value->address?></td>
            
						  <td class="px-0">
							<a class="btn btn-sm btn-outline-primary" href="admin_status?status_customer=<?php echo $value->customer_id?>"> <?php echo $value->status?></a> 
              <a class="btn btn-sm btn-outline-danger" href="delete?del_customer=<?php echo $value->customer_id?>">Del</a>
						  </td>
						</tr>

            <?php
					  }
					 ?>

        <!-- <tbody>
        <?php foreach($customers as $cu): ?>
          <tr><td><?php echo $cu['id']; ?></td><td><?php echo htmlspecialchars($cu['name']); ?></td><td><?php echo htmlspecialchars($cu['email']); ?></td><td><?php echo htmlspecialchars($cu['phone']); ?></td><td><?php echo $cu['registered']; ?></td></tr>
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
