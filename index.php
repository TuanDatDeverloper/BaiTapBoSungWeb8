<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Posts - VKU</title>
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
        }
        .page-title {
            color: #667eea;
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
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
        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .action-buttons .btn {
            margin: 0 2px;
        }
        .post-content {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <?php
    require_once 'config.php';

    // Pagination settings
    $records_per_page = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $records_per_page;

    // Search functionality
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $where_clause = '';
    if (!empty($search)) {
        $search_safe = $conn->real_escape_string($search);
        $where_clause = "WHERE post_title LIKE '%{$search_safe}%' OR post_content LIKE '%{$search_safe}%'";
    }

    // Get total records
    $total_query = "SELECT COUNT(*) as total FROM wppk_posts {$where_clause}";
    $total_result = $conn->query($total_query);
    $total_records = $total_result->fetch_assoc()['total'];
    $total_pages = ceil($total_records / $records_per_page);

    // Get posts
    $query = "SELECT ID, post_author, post_date, post_title, post_status, post_type, post_modified 
              FROM wppk_posts 
              {$where_clause}
              ORDER BY post_date DESC 
              LIMIT {$offset}, {$records_per_page}";
    $result = $conn->query($query);
    ?>

    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-file-alt"></i> Quản lý Posts - VKU
        </h1>

        <!-- Search and Add Button -->
        <div class="row mb-4">
            <div class="col-md-6">
                <form method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2" 
                           placeholder="Tìm kiếm theo tiêu đề hoặc nội dung..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-custom">
                        <i class="fas fa-search"></i> Tìm
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="index.php" class="btn btn-secondary ms-2">
                            <i class="fas fa-times"></i> Xóa
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <a href="add.php" class="btn btn-custom btn-lg">
                    <i class="fas fa-plus"></i> Thêm Post Mới
                </a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="alert alert-info">
            <strong><i class="fas fa-info-circle"></i> Thống kê:</strong> 
            Tổng số bài viết: <strong><?php echo number_format($total_records); ?></strong> 
            | Trang: <strong><?php echo $page; ?>/<?php echo $total_pages; ?></strong>
        </div>

        <!-- Posts Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th width="100">Tác giả</th>
                        <th>Tiêu đề</th>
                        <th width="120">Trạng thái</th>
                        <th width="120">Loại</th>
                        <th width="150">Ngày tạo</th>
                        <th width="180" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['post_author']; ?></td>
                                <td><?php echo htmlspecialchars($row['post_title']); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $row['post_status'] == 'publish' ? 'success' : 
                                            ($row['post_status'] == 'draft' ? 'warning' : 'secondary'); 
                                    ?>">
                                        <?php echo $row['post_status']; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['post_type']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['post_date'])); ?></td>
                                <td class="text-center action-buttons">
                                    <a href="view.php?id=<?php echo $row['ID']; ?>" 
                                       class="btn btn-info btn-sm" title="Xem chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo $row['ID']; ?>" 
                                       class="btn btn-warning btn-sm" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo $row['ID']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');"
                                       title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    Không tìm thấy bài viết nào
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">
                            <i class="fas fa-chevron-left"></i> Trước
                        </a>
                    </li>
                    
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if($i == 1 || $i == $total_pages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php elseif($i == $page - 3 || $i == $page + 3): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">
                            Sau <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
