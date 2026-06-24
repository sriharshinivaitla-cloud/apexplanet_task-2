<?php
require_once 'db.php';
session_start();

// Redirect user to login page if they are not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch all posts from the database to display (Read operation)
try {
    $stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching posts: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - My Blog</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f4; }
        .header { display: flex; justify-content: space-between; align-items: center; background: white; padding: 10px 20px; border-radius: 5px; box-shadow: 0 0 10px #ccc; }
        .btn { padding: 8px 12px; text-decoration: none; border-radius: 4px; color: white; font-weight: bold; }
        .btn-create { background-color: #28a745; }
        .btn-logout { background-color: #dc3545; }
        .btn-edit { background-color: #ffc107; color: black; padding: 4px 8px; font-size: 14px; }
        .btn-delete { background-color: #dc3545; padding: 4px 8px; font-size: 14px; }
        .post-table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; box-shadow: 0 0 10px #ccc; border-radius: 5px; overflow: hidden; }
        .post-table th, .post-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .post-table th { background-color: #343a40; color: white; }
    </style>
</head>
<body>

<div class="header">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h2>
    <div>
        <a href="create.php" class="btn btn-create">+ Create New Post</a>
        <a href="logout.php" class="btn btn-logout">Logout</a>
    </div>
</div>

<h3>Blog Posts</h3>

<table class="post-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Content</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($posts) > 0): ?>
            <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?php echo $post['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($post['title']); ?></strong></td>
                    <td><?php echo htmlspecialchars(substr($post['content'], 0, 100)); ?>...</td>
                    <td><?php echo $post['created_at']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="delete.php?id=<?php echo $post['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align: center; color: #777;">No posts found. Create your first post above!</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>