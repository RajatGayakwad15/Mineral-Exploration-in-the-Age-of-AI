<?php
$googleForm = get_google_form_config();
$countries = get_countries();
$fields = $googleForm['fields'];
?>
<section id="register" class="px-6 py-20 sm:py-32 bg-beige text-ink">
  <div class="max-w-[860px] mx-auto flex flex-col gap-10">

    <div class="flex flex-col gap-4 sm:gap-6">
      <div class="flex items-center gap-3">
        <span class="h-px w-8 bg-berry-500"></span>
        <p class="eyebrow text-berry-600">Register</p>
      </div>
      <h2 class="display-xl">Reserve your seat.</h2>
      <p class="body-lg text-muted max-w-[600px]">International attendees welcome. We'll confirm your spot by email within five working days.</p>
    </div>

    <form id="reg-form" class="form-card" novalidate
      action="<?= h($googleForm['action']) ?>" method="POST" target="hidden_gform">

      <div class="form-field">
        <label class="form-label" for="name">Full name</label>
        <input class="field-line" id="name" name="<?= h($fields['name']) ?>" type="text" autocomplete="name" placeholder="Your name" required />
        <p class="form-error" data-err="name" role="alert"></p>
      </div>

      <div class="form-field">
        <label class="form-label" for="email">Email address</label>
        <input class="field-line" id="email" name="<?= h($fields['email']) ?>" type="email" autocomplete="email" placeholder="organisation@gmail.com" required />
        <p class="form-error" data-err="email" role="alert"></p>
      </div>

      <div class="form-row">
        <div class="form-field">
          <label class="form-label" id="countryCode-label" for="countryCode-trigger">Country code</label>
          <div class="combo" data-combo data-open="false">
            <button type="button" class="combo-trigger" id="countryCode-trigger"
              aria-haspopup="listbox" aria-expanded="false" aria-labelledby="countryCode-label">
              <span class="combo-value" data-placeholder>Select code</span>
              <svg viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
            <input type="hidden" id="countryCode" name="<?= h($fields['countryCode']) ?>" required />
            <ul class="combo-listbox" role="listbox" tabindex="-1" hidden>
              <?php foreach ($countries as $co): ?>
                <li role="option" class="combo-opt"
                    data-value="<?= h($co['dial']) ?>"
                    data-label="<?= h($co['name']) ?>">
                  <span><?= h($co['name']) ?></span>
                  <span class="dial"><?= h($co['dial']) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <p class="form-error" data-err="countryCode" role="alert"></p>
        </div>
        <div class="form-field">
          <label class="form-label" for="phone">Phone number</label>
          <input class="field-line" id="phone" name="<?= h($fields['phone']) ?>" type="tel" inputmode="tel" autocomplete="tel" placeholder="98765 43210" required />
          <p class="form-error" data-err="phone" role="alert"></p>
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="expertise">Area of expertise</label>
        <input class="field-line" id="expertise" name="<?= h($fields['expertise']) ?>" type="text" placeholder="Geospatial analytics, ML in exploration…" required />
        <p class="form-error" data-err="expertise" role="alert"></p>
      </div>

      <div class="form-field">
        <label class="form-label" for="designation">Designation</label>
        <input class="field-line" id="designation" name="<?= h($fields['designation']) ?>" type="text" autocomplete="organization-title" placeholder="Senior Geologist, Director…" required />
        <p class="form-error" data-err="designation" role="alert"></p>
      </div>

      <div class="form-submit flex flex-col gap-4">
        <button type="submit" class="btn btn-dark btn-arrow self-start disabled:opacity-60">
          <span data-btn-label>Submit registration</span>
          <svg viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M1 6h21M17.5 1.5L22 6l-4.5 4.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
        <p class="body-xs text-muted">By submitting you agree to be contacted by the workshop organisers.</p>
      </div>

      <div class="hidden p-6 bg-berry-100 border-l border-berry-500 mt-4" data-success>
        <p class="headline-sm text-berry-900">You're registered.</p>
        <p class="body-md text-muted mt-2">Thanks. We've recorded your details and will email confirmation.</p>
      </div>
      <p class="hidden body-sm text-berry-700 mt-4" data-fail role="alert">Something went wrong sending your registration. Please try again.</p>
    </form>
  </div>

  <iframe name="hidden_gform" title="hidden" style="display:none" aria-hidden="true"></iframe>
</section>

<script>
// Custom combobox driver
(function () {
  document.querySelectorAll('[data-combo]').forEach(function (combo) {
    var trigger = combo.querySelector('.combo-trigger');
    var listbox = combo.querySelector('.combo-listbox');
    var valueEl = combo.querySelector('.combo-value');
    var hidden  = combo.querySelector('input[type="hidden"]');
    var opts    = Array.from(combo.querySelectorAll('.combo-opt'));

    function open()  { combo.setAttribute('data-open', 'true');  trigger.setAttribute('aria-expanded', 'true');  listbox.hidden = false; }
    function close() { combo.setAttribute('data-open', 'false'); trigger.setAttribute('aria-expanded', 'false'); listbox.hidden = true; }

    function selectOpt(opt) {
      hidden.value = opt.dataset.value;
      valueEl.textContent = opt.dataset.label + ' (' + opt.dataset.value + ')';
      valueEl.removeAttribute('data-placeholder');
      opts.forEach(function (o) { o.removeAttribute('aria-selected'); });
      opt.setAttribute('aria-selected', 'true');
      close();
      hidden.dispatchEvent(new Event('change', { bubbles: true }));
    }

    trigger.addEventListener('click', function () {
      combo.getAttribute('data-open') === 'true' ? close() : open();
    });
    opts.forEach(function (opt) {
      opt.addEventListener('click', function () { selectOpt(opt); });
    });
    document.addEventListener('click', function (e) {
      if (!combo.contains(e.target)) close();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && combo.getAttribute('data-open') === 'true') {
        close();
        trigger.focus();
      }
    });
  });
})();

(function () {
  const form = document.getElementById("reg-form");
  if (!form) return;

  const keys = ["name", "email", "countryCode", "phone", "expertise", "designation"];

  function get(id) { return form.querySelector("#" + id); }

  function setErr(key, msg) {
    const p = form.querySelector('[data-err="' + key + '"]');
    if (p) p.textContent = msg || "";
  }

  function validate(data) {
    const errors = {};
    const req = function (v) { return String(v || "").trim().length > 0; };
    const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!req(data.name)) errors.name = "Please enter your full name.";
    if (!req(data.email)) errors.email = "Please enter your email.";
    else if (!emailRe.test(data.email.trim())) errors.email = "Enter a valid email address.";
    if (!req(data.countryCode)) errors.countryCode = "Select your country code.";
    if (!req(data.phone)) errors.phone = "Enter your phone number.";
    else if (data.phone.replace(/\D/g, "").length < 6) errors.phone = "Enter a valid phone number.";
    if (!req(data.expertise)) errors.expertise = "Enter your area of expertise.";
    if (!req(data.designation)) errors.designation = "Enter your designation.";

    return { valid: Object.keys(errors).length === 0, errors: errors };
  }

  let submitting = false;

  form.addEventListener("submit", function (e) {
    const phoneEl = get("phone");
    const codeEl = get("countryCode");
    const dial = codeEl ? codeEl.value : "";
    const localPhone = phoneEl ? phoneEl.value.trim() : "";

    const data = {
      name: get("name") ? get("name").value : "",
      email: get("email") ? get("email").value : "",
      countryCode: dial,
      phone: localPhone,
      expertise: get("expertise") ? get("expertise").value : "",
      designation: get("designation") ? get("designation").value : ""
    };

    const result = validate(data);
    keys.forEach(function (k) { setErr(k, result.errors[k] || ""); });

    if (!result.valid) { e.preventDefault(); return; }
    if (submitting) { e.preventDefault(); return; }

    submitting = true;
    const btn = form.querySelector("[data-btn-label]");
    if (btn) btn.textContent = "Submitting…";

    const iframe = document.querySelector('iframe[name="hidden_gform"]');
    const done = function () {
      form.querySelector("[data-success]")?.classList.remove("hidden");
      form.querySelectorAll("input,select,button").forEach(function (el) { el.disabled = true; });
      clearTimeout(failTimer);
    };

    if (iframe) { iframe.addEventListener("load", done, { once: true }); }

    const failTimer = setTimeout(function () {
      form.querySelector("[data-fail]")?.classList.remove("hidden");
      submitting = false;
      if (btn) btn.textContent = "Submit registration";
      if (phoneEl) phoneEl.value = localPhone;
    }, 12000);
  });
})();
</script>
