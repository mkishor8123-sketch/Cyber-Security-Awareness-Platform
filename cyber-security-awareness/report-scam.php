<?php
$pageTitle='Report a Scam';
require __DIR__.'/includes/header.php';
require __DIR__.'/config/database.php';

$errors=[]; $success='';
$name=$email=$category=$description=$incidentDate='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) { $errors[]='Your session is invalid. Refresh the page and try again.'; }
    $name=cleanText((string)($_POST['name'] ?? ''),100);
    $email=trim((string)($_POST['email'] ?? ''));
    $category=cleanText((string)($_POST['category'] ?? ''),100);
    $description=cleanText((string)($_POST['description'] ?? ''),2000);
    $incidentDate=(string)($_POST['incident_date'] ?? '');
    if (!isValidEmail($email)) $errors[]='Enter a valid email address or leave it blank.';
    if ($category==='') $errors[]='Select a scam category.';
    if (strlen($description)<20) $errors[]='Description must contain at least 20 characters.';
    $dateObj=DateTime::createFromFormat('Y-m-d',$incidentDate);
    if (!$dateObj || $dateObj->format('Y-m-d') !== $incidentDate || $dateObj > new DateTime()) $errors[]='Enter a valid past or present incident date.';
    if (!$errors) {
        try {
            $pdo=databaseConnection();
            $stmt=$pdo->prepare('INSERT INTO scam_reports (name,email,category,description,incident_date) VALUES (?,?,?,?,?)');
            $stmt->execute([$name ?: null,$email ?: null,$category,$description,$incidentDate]);
            $success='Thank you. Your report was submitted securely to this platform.';
            $name=$email=$category=$description=$incidentDate='';
        } catch (Throwable $e) { $errors[]='The report could not be saved. Please check the database connection and try again.'; }
    }
}
?>
<section class="page-hero"><div class="container"><span>Community reporting</span><h1>Report a Scam</h1><p>Submit details that may help an administrator understand a reported scam.</p></div></section>
<section class="section"><div class="container form-layout"><div>
<?php if($success): ?><div class="alert success" role="status"><?=e($success)?></div><?php endif; ?>
<?php if($errors): ?><div class="alert error" role="alert"><ul><?php foreach($errors as $error): ?><li><?=e($error)?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="safety-notice"><strong>Do not enter passwords, OTPs, PINs, banking credentials, or full payment card details.</strong></div>
<form class="form-card" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>">
<div class="form-row"><div class="field"><label for="name">Name (optional)</label><input id="name" name="name" maxlength="100" value="<?=e($name)"></div><div class="field"><label for="email">Email (optional)</label><input id="email" name="email" type="email" maxlength="190" value="<?=e($email)"></div></div>
<div class="field"><label for="category">Scam category</label><select id="category" name="category" required><option value="">Choose a category</option><?php foreach(['Phishing','Digital arrest scam','Malicious application','Fake investment','Online shopping scam','Other'] as $option): ?><option value="<?=e($option)?>" <?= $category=== $option?'selected':'' ?>><?=e($option)?></option><?php endforeach; ?></select></div>
<div class="field"><label for="incident_date">Date of incident</label><input id="incident_date" name="incident_date" type="date" max="<?=date('Y-m-d')?>" required value="<?=e($incidentDate)"></div>
<div class="field"><label for="description">Description</label><textarea id="description" name="description" minlength="20" maxlength="2000" required><?=e($description)?></textarea></div>
<button class="btn primary" type="submit">Submit report</button></form></div><aside class="info-card"><h2>Need urgent help?</h2><p>In India, report cybercrime at <strong>cybercrime.gov.in</strong> or call <strong>1930</strong>. For immediate danger, contact local police.</p><p>This website stores reports for educational administration and is not an official investigation channel.</p></aside></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
