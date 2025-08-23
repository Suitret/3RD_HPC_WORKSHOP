<?php
header('Content-Type: application/json');

// Database connection settings
$host = 'localhost';
$dbname = 'career_quiz_db';
$username = 'root'; // Replace with your MySQL username
$password = ''; // Replace with your MySQL password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q1 = isset($_POST['q1']) ? $_POST['q1'] : '';
    $q2 = isset($_POST['q2']) ? $_POST['q2'] : '';
    $q3 = isset($_POST['q3']) ? $_POST['q3'] : '';

    if (empty($q1) || empty($q2) || empty($q3) || $q1 === '0' || $q2 === '0' || $q3 === '0') {
        echo json_encode(['success' => false, 'message' => 'Please answer all questions!']);
        exit;
    }

    $career = '';

    if ($q1 === 'tech' && $q2 === 'problem-solving' && $q3 === 'impact') {
        $career = 'Software Engineer: Your preference for a fast-paced, innovative environment, problem-solving skills, and desire to make an impact suggest a career in software development.';
    } elseif ($q1 === 'creative' && $q2 === 'creativity' && $q3 === 'expression') {
        $career = 'Graphic Designer: Your love for a creative, flexible environment and passion for creative expression make graphic design a great fit.';
    } elseif ($q1 === 'stable' && $q2 === 'communication' && $q3 === 'stability') {
        $career = 'Human Resources Specialist: Your preference for a structured environment, communication skills, and value for job security align with a career in HR.';
    } else {
        $career = 'Project Manager: Your mix of preferences suggests you’d thrive in a role that balances creativity, problem-solving, and structure, like project management.';
    }

    // Store the responses and recommendation in the database
    try {
        $stmt = $pdo->prepare("INSERT INTO quiz_responses (q1, q2, q3, recommended_career) VALUES (:q1, :q2, :q3, :career)");
        $stmt->execute([
            ':q1' => $q1,
            ':q2' => $q2,
            ':q3' => $q3,
            ':career' => $career
        ]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to save data: ' . $e->getMessage()]);
        exit;
    }

    echo json_encode(['success' => true, 'career' => $career]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>