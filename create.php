<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title)) {
        $errors[] = "Title is required!";
    }
    if (empty($content)) {
        $errors[] = "Content is required!";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (:title, :content)");
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);

        if ($stmt->execute()) {
            header("Location: index.php");
        } else {
            $errors[] = "Failed to add post!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-dark text-white text-center">
                        <h4>Add New Post</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)) { ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error) { ?>
                                    <p><?php echo $error; ?></p>
                                <?php } ?>
                            </div>
                        <?php } ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Content</label>
                                <textarea name="content" class="form-control" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Add Post</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="index.php">Back to Posts</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>