<?php
require_once '../session.php';
require_once '../connect.php';

// Get filter from URL
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// Build query based on filter
$where_clause = "";
if ($filter == 'active') {
    $where_clause = "WHERE l.status = 'active'";
} elseif ($filter == 'returned') {
    $where_clause = "WHERE l.status = 'returned'";
} elseif ($filter == 'overdue') {
    $where_clause = "WHERE l.status = 'active' AND l.due_date < CURDATE()";
}

// Get all loans with details
$loans_query = "SELECT l.*, 
                b.title, b.author, b.isbn,
                m.first_name, m.last_name, m.email,
                lib.first_name as lib_fname, lib.last_name as lib_lname,
                DATEDIFF(CURDATE(), l.due_date) as days_overdue
                FROM loans l
                JOIN books b ON l.book_id = b.book_id
                JOIN members m ON l.member_id = m.member_id
                LEFT JOIN librarians lib ON l.librarian_id = lib.librarian_id
                $where_clause
                ORDER BY l.loan_date DESC";
$loans_result = mysqli_query($conn, $loans_query);

// Get statistics
$total_loans = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM loans"));
$active_loans = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM loans WHERE status='active'"));
$returned_loans = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM loans WHERE status='returned'"));
$overdue_loans = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM loans WHERE status='active' AND due_date < CURDATE()"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Loans - Library Admin</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 20px;
        }
        
        .page-header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .page-header h2 {
            color: #2563eb;
            margin-bottom: 10px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 14px;
        }
        
        .stat-card:nth-child(1) .stat-number { color: #2563eb; }
        .stat-card:nth-child(2) .stat-number { color: #10b981; }
        .stat-card:nth-child(3) .stat-number { color: #6b7280; }
        .stat-card:nth-child(4) .stat-number { color: #ef4444; }
        
        .filter-tabs {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        
        .filter-tab {
            padding: 10px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 5px;
            text-decoration: none;
            color: #374151;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .filter-tab:hover {
            border-color: #2563eb;
            color: #2563eb;
        }
        
        .filter-tab.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }
        
        .loans-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #2563eb;
            color: white;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }
        
        tbody tr:hover {
            background: #f9fafb;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .badge-active {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-returned {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-overdue {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .btn-back {
            background: #6b7280;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-back:hover {
            background: #4b5563;
        }
        
        .no-loans {
            text-align: center;
            padding: 60px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="page-header">
            <h2>📋 All Loans</h2>
            <p>View and manage all book loans (active and past)</p>
            <a href="dashboard.php" class="btn-back" style="margin-top: 15px;">← Back to Dashboard</a>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_loans; ?></div>
                <div class="stat-label">Total Loans</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $active_loans; ?></div>
                <div class="stat-label">Active Loans</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $returned_loans; ?></div>
                <div class="stat-label">Returned</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $overdue_loans; ?></div>
                <div class="stat-label">Overdue</div>
            </div>
        </div>
        
        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="loans.php?filter=all" class="filter-tab <?php echo ($filter == 'all') ? 'active' : ''; ?>">
                All Loans
            </a>
            <a href="loans.php?filter=active" class="filter-tab <?php echo ($filter == 'active') ? 'active' : ''; ?>">
                Active
            </a>
            <a href="loans.php?filter=returned" class="filter-tab <?php echo ($filter == 'returned') ? 'active' : ''; ?>">
                Returned
            </a>
            <a href="loans.php?filter=overdue" class="filter-tab <?php echo ($filter == 'overdue') ? 'active' : ''; ?>">
                Overdue
            </a>
        </div>
        
        <!-- Loans Table -->
        <div class="loans-table">
            <?php if (mysqli_num_rows($loans_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Loan Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Fine</th>
                            <th>Issued By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($loan = mysqli_fetch_assoc($loans_result)): ?>
                            <tr>
                                <td><strong>#<?php echo $loan['loan_id']; ?></strong></td>
                                <td>
                                    <strong><?php echo $loan['first_name'] . ' ' . $loan['last_name']; ?></strong>
                                    <br>
                                    <small style="color: #6b7280;"><?php echo $loan['email']; ?></small>
                                </td>
                                <td>
                                    <strong><?php echo $loan['title']; ?></strong>
                                    <br>
                                    <small style="color: #6b7280;">by <?php echo $loan['author']; ?></small>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($loan['loan_date'])); ?></td>
                                <td>
                                    <?php echo date('M d, Y', strtotime($loan['due_date'])); ?>
                                    <?php if ($loan['status'] == 'active' && $loan['days_overdue'] > 0): ?>
                                        <br>
                                        <small style="color: #ef4444; font-weight: 600;">
                                            <?php echo $loan['days_overdue']; ?> days overdue
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($loan['return_date']) {
                                        echo date('M d, Y', strtotime($loan['return_date']));
                                    } else {
                                        echo '<span style="color: #6b7280;">Not returned</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($loan['status'] == 'returned'): ?>
                                        <span class="badge badge-returned">Returned</span>
                                    <?php elseif ($loan['days_overdue'] > 0): ?>
                                        <span class="badge badge-overdue">Overdue</span>
                                    <?php else: ?>
                                        <span class="badge badge-active">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($loan['fine_amount'] > 0) {
                                        echo '<strong style="color: #ef4444;">$' . number_format($loan['fine_amount'], 2) . '</strong>';
                                        if (!$loan['fine_paid']) {
                                            echo '<br><small style="color: #6b7280;">Unpaid</small>';
                                        }
                                    } else {
                                        echo '<span style="color: #10b981;">$0.00</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($loan['lib_fname']) {
                                        echo $loan['lib_fname'] . ' ' . $loan['lib_lname'];
                                    } else {
                                        echo '<span style="color: #6b7280;">N/A</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-loans">
                    <h3>No Loans Found</h3>
                    <p>No loans match the selected filter.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>