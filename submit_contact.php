<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Please submit the contact form using the website.';
    exit;
}

function field(string $key, int $maxLength = 2000): string
{
    $value = trim((string)($_POST[$key] ?? ''));
    return substr($value, 0, $maxLength);
}

$name = field('name', 50);
$email = field('email', 254);
$age = filter_var($_POST['age'] ?? null, FILTER_VALIDATE_INT);
$contactNo = field('contact_no', 15);

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $age === false || $age < 10 || $age > 100 || $contactNo === '') {
    http_response_code(400);
    echo '<h2>Submission not accepted</h2><p>Please go back and check your name, email, age and contact number.</p>';
    exit;
}

$education = field('education', 50);
$profession = field('profession', 100);
$hearAbout = field('hear_about', 50);
$visitAgain = field('visit_again', 20);
$comments = field('comments', 2000);
$newsletter = isset($_POST['newsletter']) && $_POST['newsletter'] === 'yes' ? 1 : 0;

try {
    $pdo = getDatabase();
    $stmt = $pdo->prepare(
        'INSERT INTO contact_reviews
        (name, email, age, contact_no, education, profession, hear_about, visit_again, comments, newsletter)
        VALUES
        (:name, :email, :age, :contact_no, :education, :profession, :hear_about, :visit_again, :comments, :newsletter)'
    );
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':age' => $age,
        ':contact_no' => $contactNo,
        ':education' => $education,
        ':profession' => $profession,
        ':hear_about' => $hearAbout,
        ':visit_again' => $visitAgain,
        ':comments' => $comments,
        ':newsletter' => $newsletter,
    ]);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Digital Shield - Review Received</title>
        <style>
            body{font-family:Arial,sans-serif;background:#f4f7fb;margin:0;padding:40px 16px;color:#172033}
            main{max-width:620px;margin:40px auto;background:#fff;padding:32px;border-radius:12px;box-shadow:0 4px 18px #00000012}
            h1{color:#16794b} a{display:inline-block;margin-top:16px;color:#0759a5}
        </style>
    </head>
    <body><main>
        <h1>Thank you!</h1>
        <p>Your review has been submitted successfully to Digital Shield.</p>
        <a href="javascript:history.back()">Return to Digital Shield</a>
    </main></body>
    </html>
    <?php
} catch (Throwable $e) {
    error_log('Digital Shield form error: ' . $e->getMessage());
    http_response_code(500);
    echo '<h2>Sorry, your review could not be saved.</h2><p>Please try again later.</p>';
}
