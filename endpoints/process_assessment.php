<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // 1. Process Marks Data
        $age = $_POST['age'] ?? 0;
        $class_level = $_POST['class_level'] ?? '';
        $tenth_marks = $_POST['tenth_marks'] ?? 0;
        $stream = $_POST['stream'] ?? 'None';
        $twelfth_marks = $_POST['twelfth_marks'] ?? null;

        $subject_marks = [];
        // Capture dynamic subjects based on stream
        if ($stream === 'Science-PCM') {
            $subject_marks['physics'] = $_POST['physics'] ?? 0;
            $subject_marks['chemistry'] = $_POST['chemistry'] ?? 0;
            $subject_marks['math'] = $_POST['math'] ?? 0;
        } elseif ($stream === 'Science-PCB') {
            $subject_marks['physics'] = $_POST['physics_b'] ?? 0;
            $subject_marks['chemistry'] = $_POST['chemistry_b'] ?? 0;
            $subject_marks['biology'] = $_POST['biology'] ?? 0;
        } elseif ($stream === 'Commerce') {
            $subject_marks['accounts'] = $_POST['accounts'] ?? 0;
            $subject_marks['business'] = $_POST['business'] ?? 0;
            $subject_marks['economics'] = $_POST['economics'] ?? 0;
        } elseif ($stream === 'Arts') {
            $subject_marks['arts_avg'] = $_POST['arts_subjects'] ?? 0;
        }

        $stmt = $pdo->prepare("INSERT INTO marks (user_id, age, current_class, tenth_marks, twelfth_marks, stream, subject_marks) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $age, $class_level, $tenth_marks, $twelfth_marks, $stream, json_encode($subject_marks)]);

        // 2. Process Aptitude Answers
        $q_data = [];
        $score_tech = 0;
        $score_business = 0;
        $score_science = 0;

        for ($i = 1; $i <= 10; $i++) {
            $key = "q" . $i;
            if (isset($_POST[$key])) {
                $val = $_POST[$key]; // format: "tech_4"
                $q_data[$key] = $val;
                
                $parts = explode('_', $val);
                if (count($parts) == 2) {
                    $type = $parts[0];
                    $points = (int)$parts[1];
                    if ($type === 'tech') $score_tech += $points;
                    if ($type === 'business') $score_business += $points;
                    if ($type === 'science') $score_science += $points;
                }
            }
        }

        $stmt = $pdo->prepare("INSERT INTO answers (user_id, question_data, score_tech, score_business, score_science) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, json_encode($q_data), $score_tech, $score_business, $score_science]);

        // 3. Recommendation Logic Algorithm
        $suggested_course = "";
        $suggested_career = "";

        // Graduation vs PG logic
        $pg_preference = $_POST['pg_preference'] ?? '';

        if ($class_level === 'Graduate') {
            if ($pg_preference === 'PG') {
                if ($score_tech > $score_business && $score_tech > $score_science) {
                    $suggested_course = "MTech / MCA / MS in Data Science";
                    $suggested_career = "Senior Software Engineer / Data Scientist";
                } elseif ($score_business >= $score_tech) {
                    $suggested_course = "MBA (Finance/Marketing/HR)";
                    $suggested_career = "Management Consultant / Business Manager";
                } else {
                    $suggested_course = "MSc in Science specializations";
                    $suggested_career = "Research Scientist / Lead Researcher";
                }
            } else {
                if ($score_tech > 8) {
                    $suggested_course = "Tech Bootcamp / Certifications";
                    $suggested_career = "Junior Software Developer / IT Support";
                } else {
                    $suggested_course = "Professional Soft Skills Training";
                    $suggested_career = "Sales Associate / Administrative Roles";
                }
            }
        } else {
            // 10th or 12th logic
            if ($stream === 'Science-PCM' || ($stream === 'None' && $score_tech >= max($score_business, $score_science))) {
                if ($score_tech >= 10 || ($stream === 'Science-PCM' && ($subject_marks['math'] ?? 0) > 75)) {
                    $suggested_course = "BTech (Computer Science) / BCA";
                    $suggested_career = "Software Engineer / Web Developer";
                } else {
                    $suggested_course = "BSc (IT) / Diploma in Engineering";
                    $suggested_career = "IT Support / Network Engineer";
                }
            } elseif ($stream === 'Commerce' || ($stream === 'None' && $score_business >= max($score_tech, $score_science))) {
                if ($score_business >= 10 || ($stream === 'Commerce' && ($subject_marks['accounts'] ?? 0) > 75)) {
                    $suggested_course = "BCom (Hons) / BBA / CA Foundation";
                    $suggested_career = "Chartered Accountant / Financial Analyst / HR Manager";
                } else {
                    $suggested_course = "BCom (General)";
                    $suggested_career = "Accountant / Office Administrator";
                }
            } elseif ($stream === 'Science-PCB' || ($stream === 'None' && $score_science >= max($score_tech, $score_business))) {
                if ($score_science >= 10 || ($stream === 'Science-PCB' && ($subject_marks['biology'] ?? 0) > 80)) {
                    $suggested_course = "MBBS / BDS / B.Pharm";
                    $suggested_career = "Doctor / Pharmacist / Medical Professional";
                } else {
                    $suggested_course = "BSc (Biology/Chemistry/Nursing)";
                    $suggested_career = "Lab Technician / Nurse / Researcher";
                }
            } else {
                $suggested_course = "BA / BFA";
                $suggested_career = "Journalist / Designer / Teacher";
            }
        }

        // Save Recommendation
        $stmt = $pdo->prepare("INSERT INTO recommendations (user_id, suggested_course, suggested_career) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $suggested_course, $suggested_career]);

        $pdo->commit();

        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
