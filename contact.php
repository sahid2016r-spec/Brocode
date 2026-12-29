<?php
$page = 'contact'; require __DIR__.'/includes/bootstrap.php';
$services = ['website' => 'Custom website', 'ecommerce' => 'E-commerce store', 'pos' => 'Custom POS system', 'both' => 'Website + POS system', 'webapp' => 'Custom web application', 'other' => 'Something else / not sure yet'];
$budgets = ['discuss' => 'Let’s discuss the right budget', 'under100' => 'Under LKR 100,000', '100to250' => 'LKR 100,000–250,000', '250to500' => 'LKR 250,000–500,000', '500plus' => 'LKR 500,000+'];
$values = ['name'=>'', 'email'=>'', 'phone'=>'', 'service'=>isset($_GET['service']) && is_string($_GET['service']) && isset($services[$_GET['service']]) ? $_GET['service'] : 'website', 'budget'=>'discuss', 'message'=>''];
$errors = []; $success = $_SESSION['enquiry_success'] ?? null; unset($_SESSION['enquiry_success']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $default) $values[$key] = isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
    $token = isset($_POST['csrf']) && is_string($_POST['csrf']) ? $_POST['csrf'] : '';
    if (!hash_equals($_SESSION['csrf'], $token)) { $errors['form'] = 'Your form session expired. Please submit again.'; http_response_code(403); }
    if (strlen($values['name']) < 2 || strlen($values['name']) > 100) $errors['name'] = 'Enter your name (2–100 characters).';
    if (strlen($values['email']) > 254 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
    if ($values['phone'] !== '' && !preg_match('/^[+0-9 ()-]{7,25}$/', $values['phone'])) $errors['phone'] = 'Enter a valid phone number or leave this blank.';
    if (!isset($services[$values['service']])) $errors['service'] = 'Choose a project type.';
    if (!isset($budgets[$values['budget']])) $errors['budget'] = 'Choose a budget option.';
    if (strlen($values['message']) < 20 || strlen($values['message']) > 5000) $errors['message'] = 'Tell us a little more (20–5,000 characters).';
    if (($_POST['consent'] ?? '') !== 'yes') $errors['consent'] = 'Please agree to the use of your details to respond to this enquiry.';
    if (!empty($_POST['company_url'])) $errors['form'] = 'We couldn’t accept this submission. Please contact us by phone.';
    if (!$errors) {
        $db = null;
        try {
            $db = enquiries_db();
            $db->exec('BEGIN IMMEDIATE');
            $client = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            $check = $db->prepare('SELECT submitted_at FROM rate_limits WHERE client_hash = ?'); $check->execute([$client]);
            $last = $check->fetchColumn();
            if ($last !== false && time() - (int)$last < 60) {
                $db->exec('ROLLBACK'); http_response_code(429); $errors['form'] = 'Please wait one minute before sending another enquiry.';
            } else {
                $insert = $db->prepare('INSERT INTO enquiries (name,email,phone,service,budget,message,created_at) VALUES (?,?,?,?,?,?,?)');
                $insert->execute([$values['name'],$values['email'],$values['phone'],$values['service'],$values['budget'],$values['message'],gmdate('c')]);
                $id = $db->lastInsertId();
                $db->prepare('INSERT OR REPLACE INTO rate_limits (client_hash,submitted_at) VALUES (?,?)')->execute([$client,time()]);
                $db->prepare('DELETE FROM rate_limits WHERE submitted_at < ?')->execute([time()-86400]);
                $db->exec('COMMIT');
                $_SESSION['enquiry_success'] = 'BC-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
                header('Location: contact.php#enquiry-form', true, 303); exit;
            }
        } catch (Throwable $exception) {
            if ($db && $db->inTransaction()) $db->rollBack();
            error_log('Bro Code enquiry storage error: ' . $exception->getMessage());
            http_response_code(503); $errors['form'] = 'We couldn’t save your enquiry just now. Please try again or contact us by phone or WhatsApp.';
        }
    } elseif (http_response_code() !== 403) { http_response_code(422); }
}
require __DIR__.'/includes/header.php';
?>
<section class="container page-hero contact-hero"><span class="pill"><?= icon('mail') ?> LET’S MAKE SOMETHING GOOD</span><h1>It starts with<br><span>a conversation.</span></h1><p>A clear plan or a spark of an idea — we’d love to hear it.</p></section>
<section class="container contact-layout section"><div class="contact-copy"><span class="eyebrow">YOUR NEXT CHAPTER STARTS HERE</span><h2>Tell us what<br>you have in mind.</h2><p>Share a little about your business and what you want to build. We’ll use these details to discuss your requirements and the next steps.</p><div class="contact-direct clay-card"><span class="icon-tile blue"><?= icon('mail') ?></span><h3>More of a conversation person?</h3><a class="contact-phone" href="tel:+94750257785">075 025 7785</a><p>Call us or start a chat on WhatsApp.</p><a class="text-link" href="https://wa.me/<?= e($config['whatsapp']) ?>?text=Hi%20Bro%20Code%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer">Chat on WhatsApp <?= icon('diagonal') ?></a><?php if ($config['email']): ?><a class="text-link" href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a><?php endif; ?></div><div class="next-steps"><h3>What happens next?</h3><p><b>01</b> We review your idea and requirements.</p><p><b>02</b> We discuss scope and any open questions.</p><p><b>03</b> You get a proposed plan and project quote.</p></div></div>
<div class="clay-card enquiry-card" id="enquiry-form"><h2>A little about your project.</h2><p>Fields marked * are required.</p>
<?php if ($success): ?><div class="form-alert success" role="status"><strong>Your enquiry has been saved.</strong><p>Your reference is <?= e($success) ?>. You can also send us a WhatsApp message with this reference to start the conversation.</p><a class="text-link" href="https://wa.me/<?= e($config['whatsapp']) ?>?text=<?= rawurlencode('Hi Bro Code, I submitted project enquiry '.$success.'. I would like to discuss the next steps.') ?>" target="_blank" rel="noopener noreferrer">Continue on WhatsApp <?= icon('diagonal') ?></a></div><?php endif; ?>
<?php if ($errors): ?><div class="form-alert" role="alert"><strong>Please check your enquiry.</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="contact.php#enquiry-form">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><div class="honeypot" aria-hidden="true"><label>Leave this blank<input name="company_url" type="text" tabindex="-1" autocomplete="off"></label></div>
<div class="form-row"><label>Your name *<input name="name" autocomplete="name" required minlength="2" maxlength="100" placeholder="How should we call you?" value="<?= e($values['name']) ?>" <?= isset($errors['name']) ? 'aria-invalid="true"' : '' ?>></label><label>Email address *<input type="email" name="email" autocomplete="email" required maxlength="254" placeholder="you@yourbusiness.com" value="<?= e($values['email']) ?>" <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>></label></div>
<label>Phone / WhatsApp number<input type="tel" name="phone" autocomplete="tel" maxlength="25" placeholder="Your contact number (optional)" value="<?= e($values['phone']) ?>" <?= isset($errors['phone']) ? 'aria-invalid="true"' : '' ?>></label>
<div class="form-row"><label>What would you like to build? *<select name="service" required><?php foreach($services as $key=>$label): ?><option value="<?= $key ?>" <?= $values['service'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></label><label>Budget in mind<select name="budget"><?php foreach($budgets as $key=>$label): ?><option value="<?= $key ?>" <?= $values['budget'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></label></div>
<label>Tell us about your idea *<textarea name="message" rows="6" required minlength="20" maxlength="5000" placeholder="A little about your business, the features you need, and any timeline you have in mind…" <?= isset($errors['message']) ? 'aria-invalid="true"' : '' ?>><?= e($values['message']) ?></textarea></label>
<label class="consent"><input type="checkbox" name="consent" value="yes" required <?= ($_POST['consent'] ?? '') === 'yes' ? 'checked' : '' ?>><span>I agree to Bro Code using my details to respond to this enquiry, as described in the <a href="privacy.php">privacy policy</a>. *</span></label>
<button type="submit" class="button">Send my project enquiry <?= icon('diagonal') ?></button><p class="form-footnote"><?= icon('shield') ?> Just a conversation. No commitment to a project.</p>
</form></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
