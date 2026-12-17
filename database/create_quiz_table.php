<?php
// Login wali db.php se connection aur database (login_db) lena
require "db.php";

$sql = "CREATE TABLE IF NOT EXISTS quiz (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    option1 VARCHAR(255) NOT NULL,
    option2 VARCHAR(255) NOT NULL,
    option3 VARCHAR(255) NOT NULL,
    correct_option TINYINT NOT NULL
)";

if ($conn->query($sql)) {
    echo "Quiz table ban gaya (ya pehle se maujood hai).";
} else {
    
}
?>