<?php
require 'activity_logger.php';

// Example of logging a login activity
logActivity($pdo, $userId, 'login', 'User logged in successfully.');

// Other actions...
?> 