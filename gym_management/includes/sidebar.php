<nav class="sidebar bg-dark text-white">
    <div class="sidebar-header border-bottom border-secondary p-4">
        <h4 class="mb-0 text-uppercase fw-bold text-primary"><i class="bi bi-activity me-2"></i>Gym System</h4>
    </div>
    
    <div class="sidebar-menu mt-4">
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
        <ul class="nav flex-column px-2">
            <li class="nav-item mb-2">
                <a href="index.php" class="nav-link text-white <?php echo $current_page == 'index.php' ? 'active bg-primary rounded' : ''; ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="members.php" class="nav-link text-white <?php echo ($current_page == 'members.php' || $current_page == 'add_member.php') ? 'active bg-primary rounded' : ''; ?>">
                    <i class="bi bi-people me-2"></i> Members
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="plans.php" class="nav-link text-white <?php echo ($current_page == 'plans.php' || $current_page == 'add_plan.php') ? 'active bg-primary rounded' : ''; ?>">
                    <i class="bi bi-tags me-2"></i> Plans
                </a>
            </li>
        </ul>
    </div>
</nav>
