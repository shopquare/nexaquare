<?php require COMPONENTS_PATH . '/page-banner.php'; ?>

<section class="section">
  <div class="container">
    <div class="grid-2" style="align-items:start;">
      <div class="card">
        <h2>Have a Question, Contact Us!</h2>
        <p>Reach out to discuss white-label development, EduQuare demos, or custom software projects.</p>
        <form id="contactForm" action="<?= e(url('/api/contact')) ?>" method="post">
          <?= csrf_field() ?>
          <div class="form-group">
            <label for="c-name">Your Name *</label>
            <input id="c-name" class="form-control" type="text" name="name" placeholder="Full Name" required>
          </div>
          <div class="form-group">
            <label for="c-email">Email Address *</label>
            <input id="c-email" class="form-control" type="email" name="email" placeholder="you@example.com" required>
          </div>
          <div class="form-group">
            <label for="c-subject">Subject</label>
            <input id="c-subject" class="form-control" type="text" name="subject" placeholder="How can we help?">
          </div>
          <div class="form-group">
            <label for="c-msg">Message *</label>
            <textarea id="c-msg" class="form-control" name="message" rows="5" placeholder="Write your message..." required></textarea>
          </div>
          <button class="btn btn-primary" type="submit">Send Message</button>
          <div class="form-msg" aria-live="polite"></div>
        </form>
      </div>

      <div class="card section-soft">
        <h3>Get In Touch</h3>
        <?php
        $addresses = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($settings['contact_address'] ?? '')) ?: [])));
        ?>
        <p><strong><?= count($addresses) > 1 ? 'Addresses:' : 'Address:' ?></strong><br>
          <?php foreach ($addresses as $idx => $addr): ?>
            <?php if (count($addresses) > 1): ?>
              <strong>Office <?= $idx + 1 ?>:</strong> <?= e($addr) ?><br>
            <?php else: ?>
              <?= e($addr) ?>
            <?php endif; ?>
          <?php endforeach; ?>
        </p>
        <?php $email = $settings['contact_email'] ?? 'hey@nexaquare.com'; ?>
        <?php $phone = $settings['contact_phone'] ?? '+91 8840844737'; ?>
        <?php $careers = $settings['careers_email'] ?? 'careers@nexaquare.com'; ?>
        <p><strong>Email:</strong><br><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
        <p><strong>Phone:</strong><br><a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a></p>
        <p><strong>Careers:</strong><br><a href="mailto:<?= e($careers) ?>"><?= e($careers) ?></a></p>
        <hr style="border:0; border-top:1px solid var(--border); margin:20px 0;">
        <h4>Need a Quick Estimate?</h4>
        <p>Use our instant quote form to share your project scope.</p>
        <a class="btn btn-outline" href="#hrq">Request Quote</a>
      </div>
    </div>
  </div>
</section>
