<?php

// Script to fix existing salary data in database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web_loker";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== FIXING SALARY DATA ===\n\n";
    
    // Get all jobs with formatted salary (containing dots)
    $stmt = $pdo->prepare("SELECT id, title, salary FROM jobs WHERE salary LIKE '%.%'");
    $stmt->execute();
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Found " . count($jobs) . " jobs with formatted salary values:\n\n";
    
    foreach ($jobs as $job) {
        $oldSalary = $job['salary'];
        $newSalary = preg_replace('/\D/', '', $oldSalary); // Remove all non-digits
        
        echo "Job ID " . $job['id'] . " - " . $job['title'] . "\n";
        echo "  Old: '" . $oldSalary . "'\n";
        echo "  New: '" . $newSalary . "'\n";
        
        // Update the salary
        $updateStmt = $pdo->prepare("UPDATE jobs SET salary = ? WHERE id = ?");
        $updateStmt->execute([$newSalary, $job['id']]);
        
        echo "  ✅ Updated!\n\n";
    }
    
    echo "=== VERIFICATION ===\n\n";
    
    // Verify the changes
    $verifyStmt = $pdo->prepare("
        SELECT id, title, salary, 
               CAST(salary AS UNSIGNED) as salary_numeric
        FROM jobs 
        WHERE id IN (" . implode(',', array_column($jobs, 'id')) . ")
    ");
    $verifyStmt->execute();
    $updated = $verifyStmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($updated as $job) {
        echo "Job ID " . $job['id'] . " - " . $job['title'] . "\n";
        echo "  Salary: '" . $job['salary'] . "'\n";
        echo "  As Number: " . $job['salary_numeric'] . "\n";
        echo "  Formatted: Rp " . number_format($job['salary_numeric'], 0, ',', '.') . "\n\n";
    }
    
    echo "✅ All salary data has been fixed!\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
