<?php
require_once '../session.php';
require_once '../connect.php';

$error = "";
$success = "";

// Get available books and active members for dropdowns
$books_query = "SELECT book_id, title, author, available_quantity FROM books WHERE available_quantity > 0 ORDER BY title";
$books_result = mysqli_query($conn, $books_query);

$members_query = "SELECT member_id, first_name, last_name, email FROM members WHERE status='active' ORDER BY first_name";
$members_result = mysqli_query($conn, $members_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_id = $_POST['book_id'];
    $member_id = $_POST['member_id'];
    $librarian_id = $_SESSION['librarian_id']; // From session
    $due_days = $_POST['due_days'];
    
    // Calculate dates
    $loan_date = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime("+$due_days days"));
    
    if (empty($book_id) || empty($member_id)) {
        $error = "Please select both book and member!";
    } else {
        // Insert into loans table
        $sql = "INSERT INTO loans (book_id, member_id, librarian_id, loan_date, due_date, status) 
                VALUES ('$book_id', '$member_id', '$librarian_id', '$loan_date', '$due_date', 'active')";
        
        if (mysqli_query($conn, $sql)) {
            // Decrease available quantity
            $update_sql = "UPDATE books SET available_quantity = available_quantity - 1 WHERE book_id = '$book_id'";
            mysqli_query($conn, $update_sql);
            
            $success = "Book issued successfully!";
            
            // Refresh page to update available books
            header("Location: issue-book.php?success=issued");
            exit();
        } else {
            $error = "Error issuing book: " . mysqli_error($conn);
        }
    }
}

// Check for success message
if (isset($_GET['success'])) {
    $success = "Book issued successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book - Library Admin</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .admin-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }
        
        .form-card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .form-header {
            margin-bottom: 30px;
        }
        
        .form-header h2 {
            color: #2563eb;
            margin-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 15px;
        }
        
        .form-group select,
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 5px;
            font-size: 15px;
        }
        
        .form-group select:focus,
        .form-group input:focus {
            outline: none;
            border-color: #2563eb;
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
        
        .btn-submit {
            background: #2563eb;
            color: white;
            padding: 14px 35px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
        }
        
        .btn-submit:hover {
            background: #1e40af;
        }
        
        .btn-back {
            background: #6b7280;
            color: white;
            padding: 14px 35px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin-left: 10px;
        }
        
        .btn-back:hover {
            background: #4b5563;
        }
        
        .info-box {
            background: #dbeafe;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
            border-left: 4px solid #2563eb;
        }
        
        .info-box p {
            margin: 5px 0;
            color: #1e40af;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="form-card">
            <div class="form-header">
                <h2>📚 Issue Book to Member</h2>
                <p>Select a member and an available book to issue</p>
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
            
            <div class="info-box">
                <p><strong>📅 Today's Date:</strong> <?php echo date('F d, Y'); ?></p>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Select Member *</label>
                    <select name="member_id" required>
                        <option value="">-- Choose a Member --</option>
                        <?php while($member = mysqli_fetch_assoc($members_result)): ?>
                            <option value="<?php echo $member['member_id']; ?>">
                                <?php echo $member['first_name'] . ' ' . $member['last_name'] . ' (' . $member['email'] . ')'; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Select Book *</label>
                    <select name="book_id" required>
                        <option value="">-- Choose a Book --</option>
                        <?php while($book = mysqli_fetch_assoc($books_result)): ?>
                            <option value="<?php echo $book['book_id']; ?>">
                                <?php echo $book['title'] . ' by ' . $book['author'] . ' (Available: ' . $book['available_quantity'] . ')'; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Loan Period (Days) *</label>
                    <select name="due_days" required>
                        <option value="7">7 Days (1 Week)</option>
                        <option value="14" selected>14 Days (2 Weeks)</option>
                        <option value="21">21 Days (3 Weeks)</option>
                        <option value="30">30 Days (1 Month)</option>
                    </select>
                </div>
                
                <div style="margin-top: 30px;">
                    <button type="submit" class="btn-submit">Issue Book</button>
                    <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>