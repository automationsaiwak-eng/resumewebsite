<?php 
require_once 'includes/admin_header.php'; 

// Handle Project Deletion
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    redirect('manage-projects.php?success=Project deleted!');
}

// Handle Add/Edit Project (Simple Version for now)
$edit_mode = false;
$project = null;
if(isset($_GET['edit'])) {
    $edit_mode = true;
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch();
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_project'])) {
    $title = sanitize($_POST['title']);
    $desc = sanitize($_POST['description']);
    $img = sanitize($_POST['image_url']);
    $link = sanitize($_POST['project_link']);
    $git = sanitize($_POST['github_link']);
    $tech = sanitize($_POST['tech_stack']);
    $cat = sanitize($_POST['category']);

    if($edit_mode) {
        $stmt = $pdo->prepare("UPDATE projects SET title=?, description=?, image_url=?, project_link=?, github_link=?, tech_stack=?, category=? WHERE id=?");
        $stmt->execute([$title, $desc, $img, $link, $git, $tech, $cat, (int)$_POST['project_id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO projects (title, description, image_url, project_link, github_link, tech_stack, category) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$title, $desc, $img, $link, $git, $tech, $cat]);
    }
    redirect('manage-projects.php?success=Project saved!');
}
?>

<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 class="fw-bold"><?php echo $edit_mode ? 'Edit Project' : 'Manage Projects'; ?></h2>
    <?php if($edit_mode): ?>
        <a href="manage-projects.php" class="btn btn-light border">Cancel Edit</a>
    <?php endif; ?>
</div>

<!-- Project Form -->
<div class="card p-4 mb-5">
    <form method="POST">
        <input type="hidden" name="project_id" value="<?php echo $project->id ?? ''; ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Project Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo $project->title ?? ''; ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Category</label>
                <select name="category" class="form-select">
                    <option value="Web" <?php if(($project->category ?? '') == 'Web') echo 'selected'; ?>>Web App</option>
                    <option value="Design" <?php if(($project->category ?? '') == 'Design') echo 'selected'; ?>>Design</option>
                    <option value="App" <?php if(($project->category ?? '') == 'App') echo 'selected'; ?>>Mobile App</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label small fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo $project->description ?? ''; ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Image URL</label>
                <input type="text" name="image_url" class="form-control" value="<?php echo $project->image_url ?? ''; ?>" placeholder="https://unsplash.com/...">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Tech Stack</label>
                <input type="text" name="tech_stack" class="form-control" value="<?php echo $project->tech_stack ?? ''; ?>" placeholder="PHP, MySQL, React">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Live Link</label>
                <input type="text" name="project_link" class="form-control" value="<?php echo $project->project_link ?? ''; ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">GitHub Link</label>
                <input type="text" name="github_link" class="form-control" value="<?php echo $project->github_link ?? ''; ?>">
            </div>
        </div>
        <button type="submit" name="save_project" class="btn btn-primary mt-4 px-4"><?php echo $edit_mode ? 'Update Project' : 'Add Project'; ?></button>
    </form>
</div>

<!-- Project List -->
<div class="card p-4">
    <h5 class="fw-bold mb-4">All Projects</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Tech</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
                while($p = $stmt->fetch()):
                ?>
                <tr>
                    <td><img src="<?php echo $p->image_url; ?>" class="rounded" style="width: 60px; height: 40px; object-fit: cover;"></td>
                    <td><?php echo $p->title; ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo $p->category; ?></span></td>
                    <td class="small text-muted"><?php echo $p->tech_stack; ?></td>
                    <td>
                        <a href="?edit=<?php echo $p->id; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?php echo $p->id; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete project?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
