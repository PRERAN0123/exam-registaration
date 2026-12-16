<?php
header('Content-Type: application/json; charset=utf-8');

function respond(int $code, array $body): void {
    http_response_code($code);
    echo json_encode($body);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['message' => 'Use POST.']);
}

$fields = [
    'name' => 'Full name', 'email' => 'Email', 'phone' => 'Mobile number',
    'dob' => 'Date of birth', 'gender' => 'Gender', 'course' => 'Course',
    'qualification' => 'Highest qualification', 'address' => 'Address',
];
$limits = ['name' => 60, 'email' => 100, 'phone' => 15, 'qualification' => 80, 'address' => 250];

$input = [];
$errors = [];
foreach ($fields as $key => $label) {
    $value = $_POST[$key] ?? '';
    $input[$key] = is_string($value) ? trim($value) : '';
    if ($input[$key] === '') {
        $errors[$key] = 'Fill in this field.';
    } elseif (isset($limits[$key]) && mb_strlen($input[$key]) > $limits[$key]) {
        $errors[$key] = "Use {$limits[$key]} characters or fewer.";
    }
}

if ($input['email'] !== '' && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address.';
}
if ($input['phone'] !== '' && !preg_match('/^\+?\d{10,14}$/', $input['phone'])) {
    $errors['phone'] = 'Enter 10 to 14 digits, no spaces.';
}
$date = DateTime::createFromFormat('!Y-m-d', $input['dob']);
if ($input['dob'] !== '' && (!$date || $date->format('Y-m-d') !== $input['dob'] || $date >= new DateTime('today'))) {
    $errors['dob'] = 'Enter a date in the past.';
}
if ($input['gender'] !== '' && !in_array($input['gender'], ['Female', 'Male', 'Other', 'Prefer not to say'], true)) {
    $errors['gender'] = 'Choose an option from the list.';
}
if ($input['course'] !== '' && !in_array($input['course'], ['Web Development', 'Data Science', 'Cloud Computing', 'Cyber Security'], true)) {
    $errors['course'] = 'Choose a course from the list.';
}
if (($_POST['consent'] ?? '') !== 'yes') {
    $errors['consent'] = 'Tick this box to continue.';
}

if ($errors) {
    respond(422, ['errors' => $errors]);
}

$data = [];
foreach ($fields as $key => $label) {
    $data[$label] = $input[$key];
}
$now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
respond(200, [
    'reference' => 'REG-' . strtoupper(bin2hex(random_bytes(4))),
    'submittedAt' => $now->format('d M Y, h:i A') . ' IST',
    'data' => $data,
]);
