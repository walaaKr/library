<?php
require_once '../session.php';
require_once '../connect.php';

// Get member ID from URL
if (isset($_GET['id'])) {
    $member_id = $_GET['id'];
    
    // Delete the member
    $sql = "DELETE FROM members WHERE member_id = '$member_id'";
    
    if (mysqli_query($conn, $sql)) {
        // Success - redirect back to members page
        header("Location: members.php?success=deleted");
        exit();
    } else {
        // Error
        die("Error deleting member: " . mysqli_error($conn));
    }
} else {
    // No ID provided
    header("Location: members.php?error=no_id");
    exit();
}
?>