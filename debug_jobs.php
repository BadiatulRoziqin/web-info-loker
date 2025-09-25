<?php

// Simple debug script to check job salary values
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web_loker";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== SALARY DEBUG FOR PUBLIC JOBS ===\n\n";
    
    $stmt = $pdo->prepare("
        SELECT j.id, j.title, j.salary, j.status, c.name AS company_name, j.created_at 
        FROM jobs j 
        LEFT JOIN companies c ON j.company_id = c.id 
        WHERE j.status = 'aktif' 
        ORDER BY j.created_at DESC 
        LIMIT 10
    ");
    
    $stmt->execute();
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($jobs as $job) {
        echo "ID: " . $job['id'] . "\n";
        echo "Title: " . $job['title'] . "\n";
        echo "Company: " . $job['company_name'] . "\n";
        echo "Salary Raw: '" . $job['salary'] . "'\n";
        echo "Salary Length: " . strlen($job['salary']) . "\n";
        echo "Salary as Float: " . (float)$job['salary'] . "\n";
        echo "Formatted: Rp " . number_format((float)$job['salary'], 0, ',', '.') . "\n";
        echo "Status: " . $job['status'] . "\n";
        echo "Created: " . $job['created_at'] . "\n";
        echo "---\n\n";
    }
    
    // Check if there are any jobs with normal salary values
    echo "=== CHECKING FOR JOBS WITH LARGE SALARY VALUES ===\n\n";
    
    $stmt2 = $pdo->prepare("
        SELECT COUNT(*) as count, MIN(CAST(salary AS UNSIGNED)) as min_salary, MAX(CAST(salary AS UNSIGNED)) as max_salary
        FROM jobs 
        WHERE status = 'aktif' AND salary REGEXP '^[0-9]+$'
    ");
    
    $stmt2->execute();
    $stats = $stmt2->fetch(PDO::FETCH_ASSOC);
    
    echo "Total numeric salaries: " . $stats['count'] . "\n";
    echo "Min salary: " . $stats['min_salary'] . "\n";
    echo "Max salary: " . $stats['max_salary'] . "\n";
    
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
