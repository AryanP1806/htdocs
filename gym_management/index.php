<?php
require_once 'config/config.php';
requireLogin();

// Get basic stats
$total_members = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$active_members = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'Active'")->fetchColumn();
$total_plans = $pdo->query("SELECT COUNT(*) FROM plans")->fetchColumn();

// Recent members
$recent_members = $pdo->query("SELECT m.*, p.name as plan_name FROM members m LEFT JOIN plans p ON m.plan_id = p.id ORDER BY m.id DESC LIMIT 5")->fetchAll();

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard</h2>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-2">Total Members</h6>
                        <h2 class="mb-0 fw-bold"><?php echo $total_members; ?></h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-2">Active Members</h6>
                        <h2 class="mb-0 fw-bold"><?php echo $active_members; ?></h2>
                    </div>
                    <i class="bi bi-person-check fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-2">Available Plans</h6>
                        <h2 class="mb-0 fw-bold"><?php echo $total_plans; ?></h2>
                    </div>
                    <i class="bi bi-tags fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Recent Members</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Plan</th>
                                <th>Join Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($recent_members) > 0): ?>
                                <?php foreach($recent_members as $member): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle p-2 me-2">
                                                <i class="bi bi-person text-secondary"></i>
                                            </div>
                                            <?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($member['email'] ?: 'N/A'); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($member['plan_name'] ?: 'None'); ?></span></td>
                                    <td><?php echo date('M d, Y', strtotime($member['join_date'])); ?></td>
                                    <td>
                                        <?php if($member['status'] == 'Active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">No members found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
