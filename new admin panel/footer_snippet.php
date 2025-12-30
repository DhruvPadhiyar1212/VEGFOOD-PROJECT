
    <!-- END PAGE CONTENT -->
    <!-- </div>
    <footer class="bg-light text-center py-3 mt-4">
      <div class="container">© VegeFoods Admin</div>
    </footer>
  </div> //page-content-wrapper 
</div> wrapper -->

<!-- Bootstrap JS and dependencies -->
<!-- </div> <!-- container -->
</div> <!-- page-content -->
</div> <!-- wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleMenu(){
  const menu = document.getElementById("profileMenu");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

document.addEventListener("click", function(e){
  const menu = document.getElementById("profileMenu");
  if(!e.target.closest(".position-relative")){
    menu.style.display = "none";
  }
});
</script>

</body>
</html>
