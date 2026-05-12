<?php
require_once 'config/config.php';
requireLogin();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Check if any member is using this plan
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM members WHERE plan_id = ?");
    $stmt->execute([$id]);
    if ($stmt->fetchColumn() > 0) {
        $error = "Cannot delete plan. Members are currently subscribed to it.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM plans WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: plans.php");
        exit;
    }
}

$plans = $pdo->query("SELECT * FROM plans ORDER BY id DESC")->fetchAll();

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Plans</h2>
    <a href="add_plan.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add New Plan</a>
</div>

<?php if(isset($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plan Name</th>
                        <th>Duration (Months)</th>
                        <th>Price ($)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($plans) > 0): ?>
                        <?php foreach($plans as $plan): ?>
                        <tr>
                            <td><?php echo $plan['id']; ?></td>
                            <td><span class="fw-bold"><?php echo htmlspecialchars($plan['name']); ?></span></td>
                            <td><?php echo $plan['duration_months']; ?> Month(s)</td>
                            <td>$<?php echo number_format($plan['price'], 2); ?></td>
                            <td>
                                <a href="plans.php?delete=<?php echo $plan['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this plan?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">No plans found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
