<?php
declare(strict_types=1);
/**
 * Section 9: Contact / Get Support (Frontend & PHP Validation Demonstration)
 */
?>
<section id="contact" class="section section-contact" tabindex="-1" aria-labelledby="contact-heading">
  <div class="container">
    <div class="contact-layout">
      <div class="contact-info reveal-item">
        <p class="section-eyebrow">Contact &amp; Get Support</p>
        <h2 id="contact-heading" class="section-title">You Are Not Alone</h2>
        <p class="section-lead">
          Whether you have questions about safety resources, want to suggest an awareness topic, or are exploring community workshops, reach out using the form.
        </p>

        <div class="contact-reassurance-cards">
          <div class="reassurance-item">
            <span class="reassurance-icon" aria-hidden="true">
              <?= lucide_icon('phone-call', 'icon') ?>
            </span>
            <div>
              <h3>Need Immediate Help?</h3>
              <p>Do not wait for a form reply in an urgent situation. Call <a href="tel:112">112</a> (Emergency) or <a href="tel:181">181</a> (Women Helpline).</p>
            </div>
          </div>

          <div class="reassurance-item">
            <span class="reassurance-icon" aria-hidden="true">
              <?= lucide_icon('shield-check', 'icon') ?>
            </span>
            <div>
              <h3>Demonstration Notice</h3>
              <p>This contact form is a <strong>frontend &amp; local PHP validation demonstration</strong>. No external email server or live helpline inbox is connected—submitted messages are validated locally and never transmitted externally.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="contact-form-card reveal-item">
        <form
          id="sheild-contact-form"
          class="contact-form"
          action="/api/contact.php"
          method="POST"
          aria-labelledby="contact-heading"
          novalidate
        >
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

          <!-- Honeypot field for bot deterrence, hidden from users and assistive tech -->
          <div class="visually-hidden" aria-hidden="true">
            <label for="contact-website">Leave this field empty</label>
            <input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-field">
            <label for="contact-name">
              Full Name <span class="required-mark" aria-hidden="true">*</span>
            </label>
            <input
              type="text"
              id="contact-name"
              name="name"
              required
              minlength="2"
              maxlength="100"
              autocomplete="name"
              enterkeyhint="next"
              aria-invalid="false"
              data-error="contact-name-error"
              placeholder="e.g., Ananya Sharma"
            >
            <div id="contact-name-error" class="error-msg">
              <span role="img" aria-label="Error">&#9888;</span> Please enter your name (at least 2 characters).
            </div>
          </div>

          <div class="form-field">
            <label for="contact-email">
              Email Address <span class="required-mark" aria-hidden="true">*</span>
            </label>
            <span id="contact-email-hint" class="field-hint">Format: you@example.com</span>
            <input
              type="email"
              id="contact-email"
              name="email"
              required
              maxlength="160"
              autocomplete="email"
              autocorrect="off"
              autocapitalize="none"
              spellcheck="false"
              enterkeyhint="next"
              aria-describedby="contact-email-hint"
              aria-invalid="false"
              data-error="contact-email-error"
              placeholder="you@example.com"
            >
            <div id="contact-email-error" class="error-msg">
              <span role="img" aria-label="Error">&#9888;</span> Enter a valid email address in the format you@example.com.
            </div>
          </div>

          <div class="form-field">
            <label for="contact-subject">
              Subject <span class="required-mark" aria-hidden="true">*</span>
            </label>
            <select
              id="contact-subject"
              name="subject"
              required
              aria-invalid="false"
              data-error="contact-subject-error"
            >
              <option value="">Select a topic…</option>
              <?php foreach ($contactSubjects as $subjectOption): ?>
                <option value="<?= htmlspecialchars($subjectOption, ENT_QUOTES, 'UTF-8') ?>">
                  <?= htmlspecialchars($subjectOption, ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div id="contact-subject-error" class="error-msg">
              <span role="img" aria-label="Error">&#9888;</span> Please choose a subject topic.
            </div>
          </div>

          <div class="form-field">
            <label for="contact-message">
              Message <span class="required-mark" aria-hidden="true">*</span>
            </label>
            <span id="contact-message-hint" class="field-hint">Share your question or feedback (minimum 10 characters). Avoid sharing sensitive personal data.</span>
            <textarea
              id="contact-message"
              name="message"
              rows="4"
              required
              minlength="10"
              maxlength="1500"
              enterkeyhint="done"
              aria-describedby="contact-message-hint"
              aria-invalid="false"
              data-error="contact-message-error"
              placeholder="Write your message here…"
            ></textarea>
            <div id="contact-message-error" class="error-msg">
              <span role="img" aria-label="Error">&#9888;</span> Please enter a message of at least 10 characters.
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" id="contact-submit-btn" class="btn btn-form-submit">
              <?= lucide_icon('send', 'btn-icon') ?>
              <span>Send Message (Demo)</span>
            </button>
          </div>

          <div
            id="contact-feedback"
            class="form-feedback"
            role="status"
            aria-live="polite"
            hidden
          ></div>
        </form>
      </div>
    </div>
  </div>
</section>
