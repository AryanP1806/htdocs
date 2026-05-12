<?php
require_once 'config/config.php';
requireLogin();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: members.php");
    exit;
}

$members = $pdo->query("SELECT m.*, p.name as plan_name FROM members m LEFT JOIN plans p ON m.plan_id = p.id ORDER BY m.id DESC")->fetchAll();

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Members</h2>
    <a href="add_member.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add New Member</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Plan</th>
                        <th>Join Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($members) > 0): ?>
                        <?php foreach($members as $member): ?>
                        <tr>
                            <td>
                                <span class="fw-bold"><?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></span>
                            </td>
                            <td>
                                <div><i class="bi bi-envelope text-muted"></i> <?php echo htmlspecialchars($member['email'] ?: 'N/A'); ?></div>
                                <div><i class="bi bi-telephone text-muted"></i> <?php echo htmlspecialchars($member['phone']); ?></div>
                            </td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($member['plan_name'] ?: 'None'); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($member['join_date'])); ?></td>
                            <td>
                                <?php if($member['status'] == 'Active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="members.php?delete=<?php echo $member['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this member?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">No members found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
