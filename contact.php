<?php
$pageTitle = 'Contact Us';
require_once 'includes/header.php';
$db = getDB();

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (!$name) $errors[] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if (!$message) $errors[] = 'Message is required';

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        $stmt->execute();
        $success = "Thank you for reaching out, $name! We'll get back to you within 24 hours.";
    }
}
?>

<div class="page-hero">
    <div class="container page-hero-content">
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="breadcrumb-sep">›</span>
            <span>Contact Us</span>
        </div>
        <span class="section-label">We'd Love to Hear from You</span>
        <h1 class="section-title">Get in Touch</h1>
    </div>
</div>

<section>
    <div class="container">
        <div class="contact-layout">
            <!-- INFO -->
            <div>
                <div class="contact-info">
                    <div>
                        <span class="section-label">Contact Information</span>
                        <h2 class="section-title" style="font-size:2rem">Let's Talk Flowers</h2>
                        <div class="divider-gold"></div>
                        <p style="color:var(--text-muted);font-family:var(--font-accent);font-size:1.05rem;margin-top:1rem">Whether you're planning a wedding, looking for the perfect gift, or simply want to brighten someone's day — we're here to help craft the perfect floral experience.</p>
                    </div>

                    <?php
                    $contacts = [
                        ['fas fa-map-marker-alt','Visit Our Boutique','12 Nile Corniche, Zamalek<br>Cairo, Egypt 11211'],
                        ['fas fa-phone','Call Us','<a href="tel:+201000000000">+20 100 000 0000</a><br><a href="tel:+201000000001">+20 100 000 0001</a>'],
                        ['fas fa-envelope','Email Us','<a href="mailto:hello@florista.com">hello@florista.com</a><br><a href="mailto:weddings@florista.com">weddings@florista.com</a>'],
                        ['fas fa-clock','Opening Hours','Mon–Sat: 9:00 AM – 10:00 PM<br>Sunday: 10:00 AM – 8:00 PM'],
                    ];
                    foreach ($contacts as $c):
                    ?>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="<?= $c[0] ?>"></i></div>
                        <div class="contact-text">
                            <strong><?= $c[1] ?></strong>
                            <p><?= $c[2] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div>
                        <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.8rem">Follow our garden journey</p>
                        <div style="display:flex;gap:0.8rem">
                            <?php foreach ([['fab fa-instagram','#'],['fab fa-facebook-f','#'],['fab fa-pinterest-p','#'],['fab fa-tiktok','#']] as $s): ?>
                            <a href="<?= $s[1] ?>" style="width:40px;height:40px;border-radius:50%;background:var(--dark3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);transition:all 0.3s" onmouseover="this.style.color='var(--gold)'" onmouseout="this.style.color='var(--text-muted)'">
                                <i class="<?= $s[0] ?>"></i>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM -->
            <div class="contact-form-card">
                <h3 style="font-family:var(--font-display);font-size:1.4rem;margin-bottom:1.5rem">Send a Message</h3>

                <?php if ($success): ?>
                <div class="flash-msg flash-success" style="position:static;margin-bottom:1.5rem">
                    <i class="fas fa-check-circle"></i> <?= $success ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                <div class="flash-msg flash-error" style="position:static;margin-bottom:1.5rem">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul style="margin:0;padding-left:1rem"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
                </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Your Name *</label>
                            <input type="text" name="name" class="form-input" placeholder="Ahmed Mohamed" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-input" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Subject</label>
                            <select name="subject" class="form-select">
                                <option value="">Select a topic</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Order Question">Order Question</option>
                                <option value="Wedding Consultation">Wedding Consultation</option>
                                <option value="Corporate Order">Corporate Order</option>
                                <option value="Custom Arrangement">Custom Arrangement</option>
                                <option value="Complaint">Complaint</option>
                            </select>
                        </div>
                        <div class="form-group full">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-textarea" rows="5" placeholder="Tell us how we can help you..." required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group full">
                            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </div>
                </form>

                <div class="map-frame">
                    <i class="fas fa-map-marker-alt" style="margin-right:0.5rem;color:var(--gold)"></i>
                    12 Nile Corniche, Zamalek, Cairo
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; $db->close(); ?>