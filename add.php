<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Post Mới - VKU</title>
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

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $post_author = $conn->real_escape_string($_POST['post_author']);
        $post_title = $conn->real_escape_string($_POST['post_title']);
        $post_content = $conn->real_escape_string($_POST['post_content']);
        $post_excerpt = $conn->real_escape_string($_POST['post_excerpt']);
        $post_status = $conn->real_escape_string($_POST['post_status']);
        $post_type = $conn->real_escape_string($_POST['post_type']);
        $post_name = sanitize_title($_POST['post_title']);
        
        $post_date = date('Y-m-d H:i:s');
        $post_modified = $post_date;
        
        $query = "INSERT INTO wppk_posts (
            post_author, post_date, post_date_gmt, post_content, post_title, 
            post_excerpt, post_status, comment_status, ping_status, post_name, 
            post_modified, post_modified_gmt, post_type, comment_count
        ) VALUES (
            '{$post_author}', '{$post_date}', '{$post_date}', '{$post_content}', 
            '{$post_title}', '{$post_excerpt}', '{$post_status}', 'open', 'open', 
            '{$post_name}', '{$post_modified}', '{$post_modified}', '{$post_type}', 0
        )";
        
        if ($conn->query($query)) {
            header("Location: index.php?msg=added");
            exit;
        } else {
            $error = "Lỗi: " . $conn->error;
        }
    }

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
                <i class="fas fa-plus-circle"></i> Thêm Post Mới
            </h1>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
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
                    <input type="number" name="post_author" class="form-control" value="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-toggle-on"></i> Trạng thái *</label>
                    <select name="post_status" class="form-select" required>
                        <option value="publish">Publish (Công khai)</option>
                        <option value="draft">Draft (Bản nháp)</option>
                        <option value="pending">Pending (Chờ duyệt)</option>
                        <option value="private">Private (Riêng tư)</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="fas fa-heading"></i> Tiêu đề *</label>
                <input type="text" name="post_title" class="form-control" 
                       placeholder="Nhập tiêu đề bài viết..." required>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="fas fa-file-alt"></i> Nội dung *</label>
                <textarea name="post_content" id="post_content" class="form-control" 
                          rows="10" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="fas fa-align-left"></i> Trích đoạn</label>
                <textarea name="post_excerpt" class="form-control" rows="3" 
                          placeholder="Nhập trích đoạn ngắn..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="fas fa-tag"></i> Loại Post *</label>
                <select name="post_type" class="form-select" required>
                    <option value="post">Post (Bài viết)</option>
                    <option value="page">Page (Trang)</option>
                    <option value="attachment">Attachment (Đính kèm)</option>
                    <option value="revision">Revision (Phiên bản)</option>
                    <option value="product">Product (Sản phẩm)</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-custom btn-lg">
                    <i class="fas fa-save"></i> Lưu Post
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
