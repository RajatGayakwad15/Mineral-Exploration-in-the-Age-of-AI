<?php
/** @var string $theme */
$googleForm = get_google_form_config();
$c = theme_register($theme);
$countries = get_countries();
$fields = $googleForm['fields'];
?>
<section id="register" class="px-6 py-20 sm:py-32 <?= h($c['section']) ?>">
  <div class="max-w-[720px] mx-auto flex flex-col gap-10">
    <div class="flex flex-col gap-4 sm:gap-6">
      <p class="eyebrow <?= h($c['eyebrow']) ?>">Register</p>
      <h2 class="display-xl">Reserve your seat</h2>
      <p class="body-lg <?= h($c['sub']) ?>">International attendees welcome. We'll confirm your spot by email.</p>
    </div>

    <form id="reg-form" class="flex flex-col gap-5" novalidate
      action="<?= h($googleForm['action']) ?>" method="POST" target="hidden_gform">

      <div class="flex flex-col gap-2">
        <label class="eyebrow <?= h($c['label']) ?>" for="name">Full name</label>
        <input class="<?= h($c['field']) ?>" id="name" name="<?= h($fields['name']) ?>" type="text" autocomplete="name" required />
        <p class="body-xs <?= h($c['err']) ?>" data-err="name" role="alert"></p>
      </div>

      <div class="flex flex-col gap-2">
        <label class="eyebrow <?= h($c['label']) ?>" for="email">Email</label>
        <input class="<?= h($c['field']) ?>" id="email" name="<?= h($fields['email']) ?>" type="email" autocomplete="email" required />
        <p class="body-xs <?= h($c['err']) ?>" data-err="email" role="alert"></p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="flex flex-col gap-2">
          <label class="eyebrow <?= h($c['label']) ?>" for="countryCode">Country code</label>
          <select class="<?= h($c['field']) ?>" id="countryCode" name="<?= h($fields['countryCode']) ?>" required>
            <option value="">Select code</option>
            <?php foreach ($countries as $co): ?>
              <option value="<?= h($co['dial']) ?>" data-country="<?= h($co['name']) ?>"><?= h($co['name']) ?> (<?= h($co['dial']) ?>)</option>
            <?php endforeach; ?>
          </select>
          <p class="body-xs <?= h($c['err']) ?>" data-err="countryCode" role="alert"></p>
        </div>
        <div class="flex flex-col gap-2">
          <label class="eyebrow <?= h($c['label']) ?>" for="phone">Phone number</label>
          <input class="<?= h($c['field']) ?>" id="phone" name="<?= h($fields['phone']) ?>" type="tel" inputmode="tel" autocomplete="tel" required />
          <p class="body-xs <?= h($c['err']) ?>" data-err="phone" role="alert"></p>
        </div>
      </div>

      <div class="flex flex-col gap-2">
        <label class="eyebrow <?= h($c['label']) ?>" for="expertise">Expertise</label>
        <input class="<?= h($c['field']) ?>" id="expertise" name="<?= h($fields['expertise']) ?>" type="text" placeholder="e.g. Geospatial analytics, ML in exploration" required />
        <p class="body-xs <?= h($c['err']) ?>" data-err="expertise" role="alert"></p>
      </div>

      <div class="flex flex-col gap-2">
        <label class="eyebrow <?= h($c['label']) ?>" for="designation">Designation</label>
        <input class="<?= h($c['field']) ?>" id="designation" name="<?= h($fields['designation']) ?>" type="text" autocomplete="organization-title" placeholder="e.g. Senior Geologist, Director" required />
        <p class="body-xs <?= h($c['err']) ?>" data-err="designation" role="alert"></p>
      </div>

      <button type="submit"
        class="group text-sm font-mono uppercase rounded-[24px] hover:rounded-none flex items-center justify-center transition-all duration-300 ease-out hover:scale-102 active:scale-[0.98] relative hover:pl-8 px-6 py-3 w-full sm:w-auto min-h-11 disabled:opacity-60 <?= h($c['btn']) ?>">
        <span class="w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 <?= h($c['pixel']) ?>"></span>
        <span data-btn-label>Submit Registration</span>
      </button>

      <div class="hidden p-5 sm:p-6 <?= h($c['ok']) ?>" data-success>
        <p class="headline-sm">You're registered.</p>
        <p class="body-md <?= h($c['sub']) ?>">Thanks — we've recorded your details and will email confirmation.</p>
      </div>
      <p class="hidden body-sm <?= h($c['err']) ?>" data-fail role="alert">Something went wrong sending your registration. Please try again.</p>
    </form>
  </div>

  <iframe name="hidden_gform" title="hidden" style="display:none" aria-hidden="true"></iframe>
</section>

<script>
(function () {
  const form = document.getElementById("reg-form");
  if (!form) return;

  const keys = ["name", "email", "countryCode", "phone", "expertise", "designation"];

  function get(id) {
    return form.querySelector("#" + id);
  }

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
    keys.forEach(function (k) {
      setErr(k, result.errors[k] || "");
    });

    if (!result.valid) {
      e.preventDefault();
      return;
    }

    if (submitting) {
      e.preventDefault();
      return;
    }

    if (phoneEl && dial) {
      phoneEl.value = dial + " " + localPhone;
    }

    submitting = true;
    const btn = form.querySelector("[data-btn-label]");
    if (btn) btn.textContent = "Submitting…";

    const iframe = document.querySelector('iframe[name="hidden_gform"]');
    const done = function () {
      form.querySelector("[data-success]")?.classList.remove("hidden");
      form.querySelectorAll("input,select,button").forEach(function (el) {
        el.disabled = true;
      });
      clearTimeout(failTimer);
    };

    if (iframe) {
      iframe.addEventListener("load", done, { once: true });
    }

    const failTimer = setTimeout(function () {
      form.querySelector("[data-fail]")?.classList.remove("hidden");
      submitting = false;
      if (btn) btn.textContent = "Submit Registration";
      if (phoneEl) phoneEl.value = localPhone;
    }, 12000);
  });
})();
</script>
