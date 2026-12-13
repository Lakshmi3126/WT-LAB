<?php
declare(strict_types=1);
session_start();

function clean(string $key): string {
    return trim((string)($_POST[$key] ?? ''));
}
function fail(string $message): never {
    http_response_code(422);
    $_SESSION['form_error'] = $message;
    header('Location: index.php');
    exit;
}
function validDate(string $value): bool {
    $d = DateTime::createFromFormat('Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

$required = ['full_name','dob','gender','email','phone','address','city','state','pincode',
'school10','board10','year10','max10','marks10','college12','board12','stream12','year12','max12','marks12',
'college','university','degree','department','study_year','semester','cgpa','grad_year','domain','duration','work_mode'];
foreach ($required as $key) if (clean($key) === '') fail('Please complete all required fields.');

$name = clean('full_name');
$email = clean('email');
$phone = clean('phone');
$dob = clean('dob');
$age = 0;
if (!preg_match("/^[A-Za-z][A-Za-z .'-]{2,49}$/", $name)) fail('Enter a valid name (3–50 characters; letters only).');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) fail('Enter a valid email address.');
if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) fail('Enter a valid 10-digit Indian mobile number.');
if (!validDate($dob)) fail('Enter a valid date of birth.');
$birth = new DateTime($dob);
$today = new DateTime('today');
$age = $birth->diff($today)->y;
if ($birth > $today || $age < 18 || $age > 60) fail('Applicants must be at least 18 years old.');
if (!preg_match('/^[1-9][0-9]{5}$/', clean('pincode'))) fail('Enter a valid 6-digit PIN code.');

foreach (['10','12'] as $level) {
    $max = filter_var(clean('max'.$level), FILTER_VALIDATE_FLOAT);
    $marks = filter_var(clean('marks'.$level), FILTER_VALIDATE_FLOAT);
    $year = filter_var(clean('year'.$level), FILTER_VALIDATE_INT);
    if ($max === false || $max <= 0 || $marks === false || $marks < 0 || $marks > $max) fail("Check your {$level}th marks and maximum marks.");
    if ($year === false || $year < 2000 || $year > (int)date('Y')) fail("Enter a valid {$level}th passing year.");
}
if ((int)clean('year10') >= (int)clean('year12')) fail('10th passing year must be earlier than 12th / PUC passing year.');
if ((int)clean('year12') > (int)clean('grad_year')) fail('Graduation year cannot be earlier than 12th passing year.');
$cgpa = filter_var(clean('cgpa'), FILTER_VALIDATE_FLOAT);
if ($cgpa === false || $cgpa < 0 || $cgpa > 10) fail('CGPA must be between 0 and 10.');
if ((int)clean('grad_year') < (int)date('Y') || (int)clean('grad_year') > (int)date('Y') + 9) fail('Enter a valid expected graduation year.');
$allowedSkills = ['C','C++','Java','Python','JavaScript','TypeScript','C#','PHP','Kotlin','Swift','Go','R','HTML','CSS','Sass','React','Angular','Vue.js','Next.js','Bootstrap','Tailwind CSS','Node.js','Express.js','Spring Boot','Django','Flask','FastAPI','REST APIs','GraphQL','Microservices','MySQL','PostgreSQL','MongoDB','SQLite','Redis','Firebase','Oracle Database','Flutter','Dart','Android','React Native','Machine Learning','Deep Learning','NLP','Generative AI','LLMs','TensorFlow','PyTorch','Pandas','NumPy','Data Visualization','AWS','Microsoft Azure','Google Cloud','Docker','Kubernetes','Jenkins','Git','GitHub','Linux','Network Security','Ethical Hacking','Penetration Testing','OWASP','TCP/IP','UI/UX Design','Figma','Manual Testing','Automation Testing','Selenium','Agile'];
$submittedSkills = $_POST['skills'] ?? [];
if (!is_array($submittedSkills)) fail('Invalid skills selection.');
$selectedSkills = array_values(array_intersect($allowedSkills, array_map('strval', $submittedSkills)));
if (count($selectedSkills) < 1) fail('Select at least one technical skill.');
if (clean('linkedin') !== '' && (!filter_var(clean('linkedin'), FILTER_VALIDATE_URL) || !preg_match('~^https?://(www\.)?linkedin\.com/in/~i', clean('linkedin')))) fail('Enter a valid LinkedIn profile URL.');
if (clean('github') !== '' && (!filter_var(clean('github'), FILTER_VALIDATE_URL) || !preg_match('~^https?://(www\.)?github\.com/~i', clean('github')))) fail('Enter a valid GitHub profile URL.');
if (clean('cover_letter') !== '' && (mb_strlen(clean('cover_letter')) < 50 || mb_strlen(clean('cover_letter')) > 1000)) fail('Cover letter must contain 50–1000 characters.');
if (clean('declaration') !== 'yes' || clean('terms') !== 'yes') fail('Please accept both declarations.');

if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) fail('Please upload your resume in PDF format.');
$file = $_FILES['resume'];
if ($file['size'] > 2 * 1024 * 1024) fail('Resume must be 2 MB or smaller.');
$finfo = new finfo(FILEINFO_MIME_TYPE);
if ($finfo->file($file['tmp_name']) !== 'application/pdf') fail('Only PDF resumes are accepted.');

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) fail('Could not prepare the upload folder.');
$storedName = bin2hex(random_bytes(12)) . '.pdf';
if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $storedName)) fail('Resume upload failed.');

$applicationId = 'IH-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$data = [
 'application_id'=>$applicationId, 'submitted_at'=>date('d M Y, h:i A'),
 'full_name'=>$name, 'dob'=>$dob, 'age'=>$age, 'gender'=>clean('gender'), 'email'=>$email, 'phone'=>$phone,
 'address'=>clean('address'), 'city'=>clean('city'), 'state'=>clean('state'), 'pincode'=>clean('pincode'),
 'school10'=>clean('school10'), 'board10'=>clean('board10'), 'year10'=>clean('year10'), 'max10'=>clean('max10'), 'marks10'=>clean('marks10'),
 'percent10'=>round(((float)clean('marks10')/(float)clean('max10'))*100,2),
 'college12'=>clean('college12'), 'board12'=>clean('board12'), 'stream12'=>clean('stream12'), 'year12'=>clean('year12'), 'max12'=>clean('max12'), 'marks12'=>clean('marks12'),
 'percent12'=>round(((float)clean('marks12')/(float)clean('max12'))*100,2),
 'college'=>clean('college'), 'university'=>clean('university'), 'usn'=>clean('usn'), 'degree'=>clean('degree'), 'department'=>clean('department'),
 'study_year'=>clean('study_year'), 'semester'=>clean('semester'), 'cgpa'=>clean('cgpa'), 'grad_year'=>clean('grad_year'),
 'domain'=>clean('domain'), 'duration'=>clean('duration'), 'work_mode'=>clean('work_mode'),
 'preferred_location'=>clean('preferred_location'), 'skills'=>$selectedSkills,
 'linkedin'=>clean('linkedin'), 'github'=>clean('github'), 'cover_letter'=>clean('cover_letter'), 'resume_name'=>basename($file['name']), 'resume_file'=>$storedName
];

// Optional MySQL persistence. The form still works without MySQL configured.
$configFile = __DIR__ . '/config.php';
if (file_exists($configFile)) {
    $config = require $configFile;
    try {
        $pdo = new PDO($config['dsn'], $config['username'], $config['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        $stmt = $pdo->prepare('INSERT INTO applications (application_id, full_name, email, phone, payload, resume_file) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$applicationId, $name, $email, $phone, json_encode($data, JSON_UNESCAPED_UNICODE), $storedName]);
    } catch (Throwable $e) {
        // Keep the successful application available in the session if DB setup is not complete.
        $data['database_note'] = 'Database storage was not available; this demo submission is shown for this session only.';
    }
}
$_SESSION['application'] = $data;
header('Location: success.php');
exit;
