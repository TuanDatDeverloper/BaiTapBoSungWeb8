<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xóa Post - VKU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 30px;
            max-width: 700px;
        }
        .page-title {
            color: #dc3545;
            font-weight: bold;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <?php
    require_once 'config.php';

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    // Get post data
    $query = "SELECT ID, post_title, post_type, post_status FROM wppk_posts WHERE ID = {$id}";
    $result = $conn->query($query);

    if ($result->num_rows == 0) {
        header("Location: index.php?msg=notfound");
        exit;
    }

    $post = $result->fetch_assoc();

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
        // Delete related data first (if needed)
        // $conn->query("DELETE FROM wppk_postmeta WHERE post_id = {$id}");
        // $conn->query("DELETE FROM wppk_term_relationships WHERE object_id = {$id}");
        
        // Delete the post
        $delete_query = "DELETE FROM wppk_posts WHERE ID = {$id}";
        
        if ($conn->query($delete_query)) {
            header("Location: index.php?msg=deleted");
            exit;
        } else {
            $error = "Lỗi khi xóa: " . $conn->error;
        }
    }
    ?>

    <div class="container">
        <h1 class="page-title text-center">
            <i class="fas fa-exclamation-triangle"></i> Xác nhận xóa Post
        </h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-danger">
            <h5><i class="fas fa-warning"></i> Cảnh báo!</h5>
            <p class="mb-0">Bạn có chắc chắn muốn xóa bài viết này? Hành động này không thể hoàn tác!</p>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Thông tin Post sẽ bị xóa</h5>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> <?php echo $post['ID']; ?></p>
                <p><strong>Tiêu đề:</strong> <?php echo htmlspecialchars($post['post_title']); ?></p>
                <p><strong>Loại:</strong> <?php echo $post['post_type']; ?></p>
                <p class="mb-0"><strong>Trạng thái:</strong> 
                    <span class="badge bg-<?php 
                        echo $post['post_status'] == 'publish' ? 'success' : 
                            ($post['post_status'] == 'draft' ? 'warning' : 'secondary'); 
                    ?>">
                        <?php echo $post['post_status']; ?>
                    </span>
                </p>
            </div>
        </div>

        <form method="POST" action="">
            <div class="row g-2">
                <div class="col-6">
                    <button type="submit" name="confirm_delete" class="btn btn-danger btn-lg w-100">
                        <i class="fas fa-trash"></i> Xác nhận Xóa
                    </button>
                </div>
                <div class="col-6">
                    <a href="index.php" class="btn btn-secondary btn-lg w-100">
                        <i class="fas fa-times"></i> Hủy bỏ
                    </a>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
