<?php
require_once '../session.php';
require_once '../connect.php';

$error = "";
$success = "";

// Handle return book action
if (isset($_GET['return']) && isset($_GET['loan_id'])) {
    $loan_id = $_GET['loan_id'];
    $return_date = date('Y-m-d');
    
    // Get loan details to calculate fine
    $loan_query = "SELECT * FROM loans WHERE loan_id = '$loan_id'";
    $loan_result = mysqli_query($conn, $loan_query);
    $loan = mysqli_fetch_assoc($loan_result);
    
    if ($loan) {
        $due_date = $loan['due_date'];
        $book_id = $loan['book_id'];
        
        // Calculate fine (1 dollar per day overdue)
        $fine_amount = 0;
        if ($return_date > $due_date) {
            $days_overdue = (strtotime($return_date) - strtotime($due_date)) / (60 * 60 * 24);
            $fine_amount = $days_overdue * 1; // $1 per day
        }
        
        // Update loan record
        $update_loan = "UPDATE loans 
                        SET return_date = '$return_date', 
                            status = 'returned', 
                            fine_amount = '$fine_amount' 
                        WHERE loan_id = '$loan_id'";
        
        if (mysqli_query($conn, $update_loan)) {
            // Increase available quantity
            $update_book = "UPDATE books SET available_quantity = available_quantity + 1 WHERE book_id = '$book_id'";
            mysqli_query($conn, $update_book);
            
            $success = "Book returned successfully!" . ($fine_amount > 0 ? " Fine: $" . number_format($fine_amount, 2) : "");
        } else {
            $error = "Error returning book: " . mysqli_error($conn);
        }
    }
}

// Get all active loans
$loans_query = "SELECT l.*, b.title, b.author, b.isbn, 
                m.first_name, m.last_name, m.email,
                DATEDIFF(CURDATE(), l.due_date) as days_overdue
                FROM loans l
                JOIN books b ON l.book_id = b.book_id
                JOIN members m ON l.member_id = m.member_id
                WHERE l.status = 'active'
                ORDER BY l.loan_date DESC";
$loans_result = mysqli_query($conn, $loans_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Book - Library Admin</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .admin-container {
            max-width: 1200px;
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
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
        }
        
        .alert-success {
            background: #efe;
            color: #060;
            border: 1px solid #cfc;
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
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        tbody tr:hover {
            background: #f9fafb;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .btn-return {
            background: #10b981;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        
        .btn-return:hover {
            background: #059669;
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
        
        .no-loans svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="page-header">
            <h2>📥 Return Books</h2>
            <p>Process book returns and calculate fines for overdue books</p>
            <a href="dashboard.php" class="btn-back" style="margin-top: 15px;">← Back to Dashboard</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <div class="loans-table">
            <?php if (mysqli_num_rows($loans_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Loan ID</th>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Loan Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($loan = mysqli_fetch_assoc($loans_result)): ?>
                            <tr>
                                <td>#<?php echo $loan['loan_id']; ?></td>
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
                                <td><?php echo date('M d, Y', strtotime($loan['due_date'])); ?></td>
                                <td>
                                    <?php if ($loan['days_overdue'] > 0): ?>
                                        <span class="badge badge-danger">
                                            Overdue (<?php echo $loan['days_overdue']; ?> days)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-success">On Time</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="return-book.php?return=1&loan_id=<?php echo $loan['loan_id']; ?>" 
                                       class="btn-return"
                                       onclick="return confirm('Process return for this book?')">
                                        Return Book
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-loans">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3>No Active Loans</h3>
                    <p>There are currently no books on loan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>