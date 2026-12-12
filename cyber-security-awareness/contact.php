<?php
$pageTitle='Contact'; require __DIR__.'/includes/header.php'; require __DIR__.'/config/database.php';
$errors=[];$success='';$name=$email=$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verifyCsrf()) $errors[]='Your session is invalid. Refresh and try again.';
 $name=cleanText((string)($_POST['name']??''),100);$email=trim((string)($_POST['email']??''));$message=cleanText((string)($_POST['message']??''),2000);
 if(!isValidEmail($email)) $errors[]='Enter a valid email address or leave it blank.';
 if(strlen($message)<10) $errors[]='Please enter at least 10 characters of feedback.';
 if(!$errors){try{$pdo=databaseConnection();$stmt=$pdo->prepare('INSERT INTO feedback (name,email,message) VALUES (?,?,?)');$stmt->execute([$name?:null,$email?:null,$message]);$success='Thank you. Your feedback was submitted.';$name=$email=$message='';}catch(Throwable $e){$errors[]='Feedback could not be saved. Please check the database connection.';}}
}
?>
<section class="page-hero"><div class="container"><span>Get in touch</span><h1>Contact & Feedback</h1><p>Share suggestions for improving cybersecurity awareness.</p></div></section>
<section class="section"><div class="container form-layout"><div><?php if($success):?><div class="alert success" role="status"><?=e($success)?></div><?php endif;?><?php if($errors):?><div class="alert error"><ul><?php foreach($errors as $error):?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;
?><form class="form-card" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrfToken())?>"><div class="form-row"><div class="field"><label for="name">Name (optional)</label><input id="name" name="name" maxlength="100" value="<?=e($name)?>"></div><div class="field"><label for="email">Email (optional)</label><input id="email" name="email" type="email" maxlength="190" value="<?=e($email)?>"></div></div><div class="field"><label for="message">Feedback</label><textarea id="message" name="message" minlength="10" maxlength="2000" required><?=e($message)?></textarea></div><button class="btn primary" type="submit">Send feedback</button></form></div><aside class="info-card"><h2>Contact information</h2><p><strong>Email:</strong> awareness@example.com</p><p><strong>Reporting:</strong> Use cybercrime.gov.in or call 1930 in India.</p></aside></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
