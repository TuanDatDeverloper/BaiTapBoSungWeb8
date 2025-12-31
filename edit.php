<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Post - VKU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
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
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        .btn-custom:hover {
            opacity: 0.9;
            color: white;
        }
    </style>
</head>
<body>
    <?php
    require_once 'config.php';

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $post_author = $conn->real_escape_string($_POST['post_author']);
        $post_title = $conn->real_escape_string($_POST['post_title']);
        $post_content = $conn->real_escape_string($_POST['post_content']);
        $post_excerpt = $conn->real_escape_string($_POST['post_excerpt']);
        $post_status = $conn->real_escape_string($_POST['post_status']);
        $post_type = $conn->real_escape_string($_POST['post_type']);
        $post_name = sanitize_title($_POST['post_title']);
        
        $post_modified = date('Y-m-d H:i:s');
        
        $query = "UPDATE wppk_posts SET 
            post_author = '{$post_author}',
            post_title = '{$post_title}',
            post_content = '{$post_content}',
            post_excerpt = '{$post_excerpt}',
            post_status = '{$post_status}',
            post_type = '{$post_type}',
            post_name = '{$post_name}',
            post_modified = '{$post_modified}',
            post_modified_gmt = '{$post_modified}'
            WHERE ID = {$id}";
        
        if ($conn->query($query)) {
            header("Location: index.php?msg=updated");
            exit;
        } else {
            $error = "Lỗi: " . $conn->error;
        }
    }

    // Get post data
    $query = "SELECT * FROM wppk_posts WHERE ID = {$id}";
    $result = $conn->query($query);

    if ($result->num_rows == 0) {
        header("Location: index.php?msg=notfound");
        exit;
    }

    $post = $result->fetch_assoc();

    function sanitize_title($title) {
        $title = strtolower($title);
        $title = preg_replace('/[^a-z0-9\s-]/', '', $title);
        $title = preg_replace('/[\s-]+/', '-', $title);
        $title = trim($title, '-');
        return $title;
    }
    ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title mb-0">
                <i class="fas fa-edit"></i> Sửa Post #<?php echo $id; ?>
            </h1>
            <div>
                <a href="view.php?id=<?php echo $id; ?>" class="btn btn-info me-2">
                    <i class="fas fa-eye"></i> Xem
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-user"></i> ID Tác giả *</label>
                    <input type="number" name="post_author" class="form-control" 
                           value="<?php echo $post['post_author']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-toggle-on"></i> Trạng thái *</label>
                    <select name="post_status" class="form-select" required>
                        <option value="publish" <?php echo $post['post_status'] == 'publish' ? 'selected' : ''; ?>>Publish (Công khai)</option>
                        <option value="draft" <?php echo $post['post_status'] == 'draft' ? 'selected' : ''; ?>>Draft (Bản nháp)</option>
                        <option value="pending" <?php echo $post['post_status'] == 'pending' ? 'selected' : ''; ?>>Pending (Chờ duyệt)</option>
                        <option value="private" <?php echo $post['post_status'] == 'private' ? 'selected' : ''; ?>>Private (Riêng tư)</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="fas fa-heading"></i> Tiêu đề *</label>
                <input type="text" name="post_title" class="form-control" 
                       value="<?php echo htmlspecialchars($post['post_title']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="fas fa-file-alt"></i> Nội dung *</label>
                <textarea name="post_content" id="post_content" class="form-control" 
                          rows="10" required><?php echo htmlspecialchars($post['post_content']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="fas fa-align-left"></i> Trích đoạn</label>
                <textarea name="post_excerpt" class="form-control" rows="3"><?php echo htmlspecialchars($post['post_excerpt']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="fas fa-tag"></i> Loại Post *</label>
                <select name="post_type" class="form-select" required>
                    <option value="post" <?php echo $post['post_type'] == 'post' ? 'selected' : ''; ?>>Post (Bài viết)</option>
                    <option value="page" <?php echo $post['post_type'] == 'page' ? 'selected' : ''; ?>>Page (Trang)</option>
                    <option value="attachment" <?php echo $post['post_type'] == 'attachment' ? 'selected' : ''; ?>>Attachment (Đính kèm)</option>
                    <option value="revision" <?php echo $post['post_type'] == 'revision' ? 'selected' : ''; ?>>Revision (Phiên bản)</option>
                    <option value="product" <?php echo $post['post_type'] == 'product' ? 'selected' : ''; ?>>Product (Sản phẩm)</option>
                </select>
            </div>

            <div class="alert alert-info">
                <strong><i class="fas fa-info-circle"></i> Thông tin:</strong><br>
                Ngày tạo: <strong><?php echo date('d/m/Y H:i:s', strtotime($post['post_date'])); ?></strong><br>
                Cập nhật lần cuối: <strong><?php echo date('d/m/Y H:i:s', strtotime($post['post_modified'])); ?></strong>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-custom btn-lg">
                    <i class="fas fa-save"></i> Cập nhật Post
                </button>
            </div>
        </form>
    </div>

    <script>
        tinymce.init({
            selector: '#post_content',
            height: 400,
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | ' +
                'bold italic forecolor | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'removeformat | help',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
