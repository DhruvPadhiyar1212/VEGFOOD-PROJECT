<?php include 'header.php'; ?>
<?php
$feedbacks = [
  ['name'=>'Sanjay','msg'=>'Great quality.','date'=>'2025-10-20'],
  ['name'=>'Neha','msg'=>'Delivery late by 1 day.','date'=>'2025-10-25'],
  ['name'=>'Arjun','msg'=>'Packaging very good.','date'=>'2025-10-27'],
];

include_once('header.php');
?>


<div class="container" style="padding-top:20px;">
  <h3>Feedbacks</h3>
  <div class="card p-3">
    <div class="table-wrap">
      <table class="table table-sm table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Customer ID</th>
            <th>Message</th>
            <th>Rating</th>
            <th>Action</th>
          </tr>
        </thead>
      <?php
					  foreach($feed_arr as $value)
					  {
					  ?>

            <tr>
						  <td ><?php echo $value->feedback_id?></td>
						  <td><?php echo $value->customer_id?></td>
						  <td><?php echo $value->message?></td>
              <td><?php echo $value->rating?></td>
						  <td class="px-0">
							<a class="btn btn-sm btn-outline-primary" href="#">Edit</a> 
              <a class="btn btn-sm btn-outline-danger" href="#">Del</a>
						  </td>
						</tr>

            <?php
					  }
					 ?>

      <!-- <?php foreach($feedbacks as $f): ?>
        <li class="list-group-item"><strong><?php echo htmlspecialchars($f['name']); ?></strong> — <?php echo htmlspecialchars($f['msg']); ?> <span class="float-end"><?php echo $f['date']; ?></span></li>
      <?php endforeach; ?> -->
      </table>
    </div>
  </div>

  <footer class="text-center py-3 mt-4"><small>&copy; 2025 VegeFoods Admin Panel</small></footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
<?php include 'footer_snippet.php'; ?>
