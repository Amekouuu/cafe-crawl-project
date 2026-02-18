<?php
session_start();

// Return the user_id as JSON if logged in, otherwise return null
if (isset($_SESSION['user_id'])) {
    echo json_encode(['user_id' => $_SESSION['user_id']]);
} else {
    echo json_encode(['user_id' => null]);
}
?>