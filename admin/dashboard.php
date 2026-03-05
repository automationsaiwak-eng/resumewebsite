<?php require_once 'includes/admin_header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold">Welcome, <?php echo $_SESSION['admin_user']; ?>!</h2>
        <p class="text-muted">Here is an overview of your portfolio performance.</p>
    </div>
    <a href="../index.php" target="_blank" class="btn btn-outline-primary rounded-pill px-4">View Website <i class="fas fa-external-link-alt ms-1"></i></a>
</div>

<div class="row g-4">
    <?php
    $counts = [
        'Projects' => $pdo->query("SELECT count(*) FROM projects")->fetchColumn(),
        'Messages' => $pdo->query("SELECT count(*) FROM messages")->fetchColumn(),
        'Unread' => $pdo->query("SELECT count(*) FROM messages WHERE is_read = 0")->fetchColumn(),
        'Skills' => $pdo->query("SELECT count(*) FROM skills")->fetchColumn()
    ];
    
    $icons = ['Projects' => 'fa-folder', 'Messages' => 'fa-envelope', 'Unread' => 'fa-bell', 'Skills' => 'fa-code'];
    foreach($counts as $label => $val):
    ?>
    <div class="col-md-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1"><?php echo $label; ?></h6>
                    <h3 class="fw-bold mb-0"><?php echo $val; ?></h3>
                </div>
                <div class="bg-primary-subtle p-3 rounded-3">
                    <i class="fas <?php echo $icons[$label]; ?> text-primary fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row mt-5">
    <div class="col-lg-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Recent Messages</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
                        while($msg = $stmt->fetch()):
                        ?>
                        <tr>
                            <td><?php echo $msg->name; ?></td>
                            <td><?php echo $msg->subject; ?></td>
                            <td class="small text-muted"><?php echo date('M d, Y', strtotime($msg->created_at)); ?></td>
                            <td><a href="messages.php?id=<?php echo $msg->id; ?>" class="btn btn-sm btn-light border">View</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
