<div id="quoteModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="quoteModalTitle">
  <div class="modal-box">
    <button class="modal-close" aria-label="Close modal">&times;</button>
    <h3 id="quoteModalTitle">Request a Quote</h3>
    <p style="font-size:14.5px; color:var(--muted);">Tell us about your project and our team will get back to you within 24 hours.</p>
    <form id="quoteForm" action="<?= e(url('/api/quotes')) ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="q-name">Your Name *</label>
        <input id="q-name" class="form-control" type="text" name="name" placeholder="John Doe" required>
      </div>
      <div class="form-group">
        <label for="q-email">Email Address *</label>
        <input id="q-email" class="form-control" type="email" name="email" placeholder="you@company.com" required>
      </div>
      <div class="form-group">
        <label for="q-service">Service / Product</label>
        <select id="q-service" class="form-control" name="service">
          <option>White-Label Web Development</option>
          <option>EduQuare School Management ERP</option>
          <option>Custom Software &amp; Automation</option>
          <option>Data Analytics &amp; Managed IT</option>
        </select>
      </div>
      <div class="form-group">
        <label for="q-details">Project Details</label>
        <textarea id="q-details" class="form-control" name="details" rows="3" placeholder="Briefly describe your goals..."></textarea>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Submit Request</button>
      <div class="form-msg" aria-live="polite"></div>
    </form>
  </div>
</div>
