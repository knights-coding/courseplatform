<?php
// backend.php - CoursePlatform API using PHP and PDO
header('Content-Type: application/json'); 

$host = 'localhost';
$db   = 'CoursePlatform';
$user = 'root'; // Change as needed
$pass = '';    // Change as needed
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

// CREATE FUNCTIONS
function add_student($pdo, $name, $email) {
    $stmt = $pdo->prepare('INSERT INTO Students (Name, Email) VALUES (?, ?)');
    $stmt->execute([$name, $email]);
    return ['success' => true, 'student_id' => $pdo->lastInsertId()];
}

function add_instructor($pdo, $name, $email) {
    $stmt = $pdo->prepare('INSERT INTO Instructors (Name, Email) VALUES (?, ?)');
    $stmt->execute([$name, $email]);
    return ['success' => true, 'instructor_id' => $pdo->lastInsertId()];
}

function add_course($pdo, $title, $description, $start_date, $end_date) {
    $stmt = $pdo->prepare('INSERT INTO Courses (Title, Description, StartDate, EndDate) VALUES (?, ?, ?, ?)');
    $stmt->execute([$title, $description, $start_date, $end_date]);
    return ['success' => true, 'course_id' => $pdo->lastInsertId()];
}
function add_student_to_course($pdo, $student_id, $course_id) {
    $stmt = $pdo->prepare('INSERT INTO Students_Courses (StudentID, CourseID) VALUES (?, ?)');
    $stmt->execute([$student_id, $course_id]);
    return ['success' => true];
}

function add_instructor_to_course($pdo, $instructor_id, $course_id) {
    $stmt = $pdo->prepare('INSERT INTO Instructors_Courses (InstructorID, CourseID) VALUES (?, ?)');
    $stmt->execute([$instructor_id, $course_id]);
    return ['success' => true];
}




// READ FUNCTIONS
function get_all_students($pdo) {
    $stmt = $pdo->query('SELECT StudentID, Name, Email FROM Students');
    return $stmt->fetchAll();
}

function get_student($pdo, $student_id) {
    $stmt = $pdo->prepare('SELECT StudentID, Name, Email FROM Students WHERE StudentID = ?');
    $stmt->execute([$student_id]);
    return $stmt->fetch();
}

function get_all_instructors($pdo) {
    $stmt = $pdo->query('SELECT InstructorID, Name, Email FROM Instructors');
    return $stmt->fetchAll();
}

function get_instructor($pdo, $instructor_id) {
    $stmt = $pdo->prepare('SELECT InstructorID, Name, Email FROM Instructors WHERE InstructorID = ?');
    $stmt->execute([$instructor_id]);
    return $stmt->fetch();
}

function get_all_courses($pdo) {
    $stmt = $pdo->query('SELECT CourseID, Title, Description, StartDate, EndDate FROM Courses');
    return $stmt->fetchAll();
}

function get_course($pdo, $course_id) {
    $stmt = $pdo->prepare('SELECT CourseID, Title, Description, StartDate, EndDate FROM Courses WHERE CourseID = ?');
    $stmt->execute([$course_id]);
    return $stmt->fetch();
}

function get_students_in_course($pdo, $course_id) {
    $stmt = $pdo->prepare('SELECT s.StudentID, s.Name, s.Email FROM Students s JOIN Students_Courses sc ON s.StudentID = sc.StudentID WHERE sc.CourseID = ?');
    $stmt->execute([$course_id]);
    return $stmt->fetchAll();
}

function get_courses_for_instructor($pdo, $instructor_id) {
    $stmt = $pdo->prepare('SELECT c.CourseID, c.Title, c.Description, c.StartDate, c.EndDate FROM Courses c JOIN Instructors_Courses ic ON c.CourseID = ic.CourseID WHERE ic.InstructorID = ?');
    $stmt->execute([$instructor_id]);
    return $stmt->fetchAll();
}

function get_courses_for_student($pdo, $student_id) {
    $stmt = $pdo->prepare('SELECT c.CourseID, c.Title, c.Description, c.StartDate, c.EndDate FROM Courses c JOIN Students_Courses sc ON c.CourseID = sc.CourseID WHERE sc.StudentID = ?');
    $stmt->execute([$student_id]);
    return $stmt->fetchAll();
}

function get_instructors_for_course($pdo, $course_id) {
    $stmt = $pdo->prepare('SELECT i.InstructorID, i.Name, i.Email FROM Instructors i JOIN Instructors_Courses ic ON i.InstructorID = ic.InstructorID WHERE ic.CourseID = ?');
    $stmt->execute([$course_id]);
    return $stmt->fetchAll();
}



// UPDATE FUNCTIONS
function update_student($pdo, $student_id, $name, $email) {
    $stmt = $pdo->prepare('UPDATE Students SET Name = ?, Email = ? WHERE StudentID = ?');
    $stmt->execute([$name, $email, $student_id]);
    return ['success' => true];
}

function update_instructor($pdo, $instructor_id, $name, $email) {
    $stmt = $pdo->prepare('UPDATE Instructors SET Name = ?, Email = ? WHERE InstructorID = ?');
    $stmt->execute([$name, $email, $instructor_id]);
    return ['success' => true];
}

function update_course($pdo, $course_id, $title, $description, $start_date, $end_date) {
    $stmt = $pdo->prepare('UPDATE Courses SET Title = ?, Description = ?, StartDate = ?, EndDate = ? WHERE CourseID = ?');
    $stmt->execute([$title, $description, $start_date, $end_date, $course_id]);
    return ['success' => true];
}



// DELETE FUNCTIONS
function delete_student($pdo, $student_id) {
    // Delete from Students_Courses first
    $stmt = $pdo->prepare('DELETE FROM Students_Courses WHERE StudentID = ?');
    $stmt->execute([$student_id]);
    // Delete from Students
    $stmt = $pdo->prepare('DELETE FROM Students WHERE StudentID = ?');
    $stmt->execute([$student_id]);
    return ['success' => true];
}

function delete_instructor($pdo, $instructor_id) {
    // Set InstructorID to NULL in Instructors_Courses
    $stmt = $pdo->prepare('UPDATE Instructors_Courses SET InstructorID = NULL WHERE InstructorID = ?');
    $stmt->execute([$instructor_id]);
    // Delete from Instructors
    $stmt = $pdo->prepare('DELETE FROM Instructors WHERE InstructorID = ?');
    $stmt->execute([$instructor_id]);
    return ['success' => true];
}

function delete_course($pdo, $course_id) {
    // Delete from Students_Courses
    $stmt = $pdo->prepare('DELETE FROM Students_Courses WHERE CourseID = ?');
    $stmt->execute([$course_id]);
    // Delete from Instructors_Courses
    $stmt = $pdo->prepare('DELETE FROM Instructors_Courses WHERE CourseID = ?');
    $stmt->execute([$course_id]);
    // Delete from Courses
    $stmt = $pdo->prepare('DELETE FROM Courses WHERE CourseID = ?');
    $stmt->execute([$course_id]);
    return ['success' => true];
}

function remove_student_from_course($pdo, $student_id, $course_id) {
    $stmt = $pdo->prepare('DELETE FROM Students_Courses WHERE StudentID = ? AND CourseID = ?');
    $stmt->execute([$student_id, $course_id]);
    return ['success' => true];
}

function remove_instructor_from_course($pdo, $instructor_id, $course_id) {
    $stmt = $pdo->prepare('DELETE FROM Instructors_Courses WHERE InstructorID = ? AND CourseID = ?');
    $stmt->execute([$instructor_id, $course_id]);
    return ['success' => true];
}


// The 'endpoint' query parameter in the URL (e.g., backend.php?endpoint=students) determines which API function to run.
// $_GET['endpoint'] grabs the value after 'endpoint=' from the URL.
$endpoint = $_GET['endpoint'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($endpoint) {
    case 'students':
        echo json_encode(get_all_students($pdo));
        break;
    case 'instructors':
        echo json_encode(get_all_instructors($pdo));
        break;
    case 'courses':
        echo json_encode(get_all_courses($pdo));
        break;
    case 'students_in_course':
        $course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
        echo json_encode(get_students_in_course($pdo, $course_id));
        break;
    case 'courses_for_instructor':
        $instructor_id = isset($_GET['instructor_id']) ? intval($_GET['instructor_id']) : 0;
        echo json_encode(get_courses_for_instructor($pdo, $instructor_id));
        break;
    case 'delete_student':
        if ($method === 'POST') {
            $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
            echo json_encode(delete_student($pdo, $student_id));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'delete_instructor':
        if ($method === 'POST') {
            $instructor_id = isset($_POST['instructor_id']) ? intval($_POST['instructor_id']) : 0;
            echo json_encode(delete_instructor($pdo, $instructor_id));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'delete_course':
        if ($method === 'POST') {
            $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
            echo json_encode(delete_course($pdo, $course_id));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'update_student':
        if ($method === 'POST') {
            $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            echo json_encode(update_student($pdo, $student_id, $name, $email));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'update_instructor':
        if ($method === 'POST') {
            $instructor_id = isset($_POST['instructor_id']) ? intval($_POST['instructor_id']) : 0;
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            echo json_encode(update_instructor($pdo, $instructor_id, $name, $email));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'update_course':
        if ($method === 'POST') {
            $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $start_date = $_POST['start_date'] ?? '';
            $end_date = $_POST['end_date'] ?? '';
            echo json_encode(update_course($pdo, $course_id, $title, $description, $start_date, $end_date));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'add_student_to_course':
        if ($method === 'POST') {
            $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
            $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
            echo json_encode(add_student_to_course($pdo, $student_id, $course_id));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'add_instructor_to_course':
        if ($method === 'POST') {
            $instructor_id = isset($_POST['instructor_id']) ? intval($_POST['instructor_id']) : 0;
            $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
            echo json_encode(add_instructor_to_course($pdo, $instructor_id, $course_id));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'add_student':
        if ($method === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            echo json_encode(add_student($pdo, $name, $email));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'add_instructor':
        if ($method === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            echo json_encode(add_instructor($pdo, $name, $email));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'add_course':
        if ($method === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $start_date = $_POST['start_date'] ?? '';
            $end_date = $_POST['end_date'] ?? '';
            echo json_encode(add_course($pdo, $title, $description, $start_date, $end_date));
        } else {
            echo json_encode(['error' => 'POST required']);
        }
        break;
    case 'get_student':
        $student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
        echo json_encode(get_student($pdo, $student_id));
        break;
    case 'get_instructor':
        $instructor_id = isset($_GET['instructor_id']) ? intval($_GET['instructor_id']) : 0;
        echo json_encode(get_instructor($pdo, $instructor_id));
        break;
    case 'get_course':
        $course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
        echo json_encode(get_course($pdo, $course_id));
        break;
    case 'get_courses_for_student':
        $student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
        echo json_encode(get_courses_for_student($pdo, $student_id));
        break;
    case 'get_instructors_for_course':
        $course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
        echo json_encode(get_instructors_for_course($pdo, $course_id));
        break;
    default:
        echo json_encode(['error' => 'Invalid endpoint']);
        break;
}
?>
