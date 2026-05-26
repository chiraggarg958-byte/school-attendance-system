<?php

include("db.php");

// Add missing columns to students table
$alterStudents = array(
    "ALTER TABLE students ADD COLUMN photo VARCHAR(255) DEFAULT ''",
    "ALTER TABLE students ADD COLUMN risk_level VARCHAR(50) DEFAULT 'MEDIUM'",
    "ALTER TABLE students ADD COLUMN attendance_percent INT DEFAULT 0",
    "ALTER TABLE students ADD COLUMN usn VARCHAR(50) DEFAULT ''"
);

foreach($alterStudents as $sql) {
    $result = $conn->query($sql);
    if($result) {
        echo "✅ Executed: " . substr($sql, 0, 50) . "...<br>";
    } else {
        if(strpos($conn->error, "Duplicate column") !== false) {
            echo "ℹ️ Column already exists: " . substr($sql, 0, 50) . "...<br>";
        } else {
            echo "❌ Error: " . $conn->error . "<br>";
        }
    }
}

// Create dropout_risk table if not exists
$createTable = "CREATE TABLE IF NOT EXISTS dropout_risk (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    risk_level VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if($conn->query($createTable)) {
    echo "✅ dropout_risk table ready<br>";
} else {
    if(strpos($conn->error, "already exists") !== false) {
        echo "ℹ️ dropout_risk table already exists<br>";
    } else {
        echo "❌ Error: " . $conn->error . "<br>";
    }
}

echo "<br><strong>✅ Database setup complete!</strong><br>";
echo "<a href='dashboard.php'><button style='padding:10px 20px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer;'>Go to Dashboard</button></a>";

?>
