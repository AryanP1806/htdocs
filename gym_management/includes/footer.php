            </div> <!-- End Container Fluid -->
        </div> <!-- End Main Content -->
    </div> <!-- End Wrapper -->

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle Script
        document.addEventListener("DOMContentLoaded", function(){
            const toggle = document.getElementById("sidebarToggle");
            if(toggle) {
                toggle.addEventListener("click", function() {
                    document.querySelector('.sidebar').classList.toggle('show');
                });
            }
        });
    </script>
</body>
</html>
