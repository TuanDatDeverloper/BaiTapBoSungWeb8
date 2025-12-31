<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết Post - VKU</title>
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
            max-width: 900px;
        }
        .page-title {
            color: #667eea;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .info-label {
            font-weight: bold;
            color: #667eea;
        }
        .post-content-box {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            background: #f8f9fa;
            max-height: 500px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <?php
    require_once 'config.php';

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $query = "SELECT * FROM wppk_posts WHERE ID = {$id}";
    $result = $conn->query($query);

    if ($result->num_rows == 0) {
        header("Location: index.php?msg=notfound");
        exit;
    }

    $post = $result->fetch_assoc();
    ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title mb-0">
                <i class="fas fa-eye"></i> Chi tiết Post #<?php echo $id; ?>
            </h1>
            <div>
                <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-warning me-2">
                    <i class="fas fa-edit"></i> Sửa
                </a>
                <a href="delete.php?id=<?php echo $id; ?>" class="btn btn-danger me-2"
                   onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');">
                    <i class="fas fa-trash"></i> Xóa
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Thông tin cơ bản</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <span class="info-label">ID:</span> <?php echo $post['ID']; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <span class="info-label">ID Tác giả:</span> <?php echo $post['post_author']; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <span class="info-label">Trạng thái:</span> 
                        <span class="badge bg-<?php 
                            echo $post['post_status'] == 'publish' ? 'success' : 
                                ($post['post_status'] == 'draft' ? 'warning' : 'secondary'); 
                        ?>">
                            <?php echo $post['post_status']; ?>
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <span class="info-label">Loại:</span> <?php echo $post['post_type']; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <span class="info-label">Ngày tạo:</span> 
                        <?php echo date('d/m/Y H:i:s', strtotime($post['post_date'])); ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <span class="info-label">Ngày sửa:</span> 
                        <?php echo date('d/m/Y H:i:s', strtotime($post['post_modified'])); ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <span class="info-label">Comment Status:</span> <?php echo $post['comment_status']; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <span class="info-label">Số comment:</span> <?php echo $post['comment_count']; ?>
                    </div>
                    <?php if (!empty($post['post_name'])): ?>
                        <div class="col-12 mb-3">
                            <span class="info-label">Slug:</span> <?php echo htmlspecialchars($post['post_name']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-heading"></i> Tiêu đề</h5>
            </div>
            <div class="card-body">
                <h3><?php echo htmlspecialchars($post['post_title']); ?></h3>
            </div>
        </div>

        <?php if (!empty($post['post_excerpt'])): ?>
            <div class="card mb-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-align-left"></i> Trích đoạn</h5>
                </div>
                <div class="card-body">
                    <?php echo nl2br(htmlspecialchars($post['post_excerpt'])); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-file-alt"></i> Nội dung</h5>
            </div>
            <div class="card-body">
                <div class="post-content-box">
                    <?php echo $post['post_content']; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($post['post_password'])): ?>
            <div class="alert alert-warning">
                <i class="fas fa-lock"></i> <strong>Bài viết này được bảo vệ bằng mật khẩu.</strong>
            </div>
        <?php endif; ?>

        <?php if (!empty($post['post_parent'])): ?>
            <div class="alert alert-info">
                <i class="fas fa-sitemap"></i> <strong>Parent Post ID:</strong> <?php echo $post['post_parent']; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
