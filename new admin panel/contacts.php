<?php include 'header.php'; ?>
<?php
$contacts = [
  ['id'=>1,'name'=>'Kavita','email'=>'kavita@mail.com','message'=>'When will my order arrive?','date'=>'2025-10-21'],
  ['id'=>2,'name'=>'Manoj','email'=>'manoj@mail.com','message'=>'How to apply coupon?','date'=>'2025-10-24'],
];

include_once('header.php');
?>

<div class="container" style="padding-top:20px;">
  <h3>Contact Messages</h3>
  <div class="card p-3 mb-3">
    <div class="table-wrap">
      <table class="table table-sm table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Action</th>
          </tr>
        </thead>
          <tbody>

           <?php
					  foreach($cont_arr as $value)
					  {
					  ?>

            <tr>
						  <td ><?php echo $value->contact_id?></td>
						  <td><?php echo $value->name?></td>
						  <td><?php echo $value->email?></td>
              <td><?php echo $value->subject?></td>
              <td><?php echo $value->message?></td>
						  <td class="px-0">
							<a class="btn btn-sm btn-outline-primary" href="#">Edit</a> 
              <a class="btn btn-sm btn-outline-danger"  href="delete?del_contact=<?php echo $value->contact_id?>">Del</a>
						  </td>
						</tr>

            <?php
					  }
					 ?>




        <!-- <tbody>
        <?php foreach($contacts as $ct): ?>
          <tr><td><?php echo $ct['id']; ?></td><td><?php echo htmlspecialchars($ct['name']); ?></td><td><?php echo htmlspecialchars($ct['email']); ?></td><td><?php echo htmlspecialchars($ct['message']); ?></td><td><?php echo $ct['date']; ?></td></tr>
        <?php endforeach; ?>
        </tbody> -->
      </table>
    </div>
  </div>

  <div class="card p-3">
    <h5>Contact Report (sample)</h5>
    <p>Total messages this month: <strong>18</strong></p>
    <p>Top topic: Delivery time</p>
  </div>

  <footer class="text-center py-3 mt-4"><small>&copy; 2025 VegeFoods Admin Panel</small></footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
<?php include 'footer_snippet.php'; ?>
