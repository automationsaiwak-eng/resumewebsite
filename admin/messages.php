<?php 
require_once 'includes/admin_header.php'; 

// Mark as read
if(isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?")->execute([$id]);
}

// Delete message
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);
    redirect('messages.php');
}
?>

<div class="mb-5">
    <h2 class="fw-bold">Contact Messages</h2>
    <p class="text-muted">Stay in touch with your audience.</p>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Status</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
                        while($m = $stmt->fetch()):
                        ?>
                        <tr class="<?php echo $m->is_read ? 'text-muted' : 'fw-bold'; ?>">
                            <td>
                                <?php if($m->is_read): ?>
                                    <span class="badge bg-success-subtle text-success rounded-pill">Read</span>
                                <?php else: ?>
                                    <span class="badge bg-primary rounded-pill">New</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $m->name; ?></td>
                            <td><?php echo $m->email; ?></td>
                            <td><?php echo $m->subject; ?></td>
                            <td class="small"><?php echo date('M d, Y', strtotime($m->created_at)); ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#msgModal<?php echo $m->id; ?>" onclick="fetch('?read=<?php echo $m->id; ?>')">
                                    View
                                </button>
                                <a href="?delete=<?php echo $m->id; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete message?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>

                        <!-- Message Modal -->
                        <div class="modal fade" id="msgModal<?php echo $m->id; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold">Message from <?php echo $m->name; ?></h5>
                                        <button type="button" class="btn-close" data-bs-close="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Subject</small>
                                            <span class="fw-bold fs-5"><?php echo $m->subject; ?></span>
                                        </div>
                                        <div class="p-3 bg-light rounded-3">
                                            <?php echo nl2br($m->message); ?>
                                        </div>
                                        <div class="mt-3 text-end">
                                            <small class="text-muted"><?php echo $m->email; ?> • <?php echo $m->created_at; ?></small>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <a href="mailto:<?php echo $m->email; ?>" class="btn btn-primary rounded-pill px-4">Reply via Email</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
