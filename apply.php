<?php
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

$errors = $_SESSION["form_errors"] ?? [];
$old = $_SESSION["form_old_input"] ?? [];
unset($_SESSION["form_errors"], $_SESSION["form_old_input"]);

if (!is_array($errors)) {
    $errors = [];
}
if (!is_array($old)) {
    $old = [];
}

function form_value(array $old, string $key): string
{
    return htmlspecialchars((string) ($old[$key] ?? ""), ENT_QUOTES, "UTF-8");
}

function form_checked_value(array $old, string $key, string $value): string
{
    return (string) ($old[$key] ?? "") === $value ? " checked" : "";
}

function form_checked_skill(array $old, string $value): string
{
    $skills = $old["skills"] ?? [];
    return is_array($skills) && in_array($value, $skills, true)
        ? " checked"
        : "";
}

function form_selected(array $old, string $key, string $value): string
{
    return (string) ($old[$key] ?? "") === $value ? " selected" : "";
}

$pageTitle = "CLAZITERIUM | Apply";
$pageStyles = ["apply-style.css"];
$inlineStyle = ".site-header nav a { text-wrap: balance; }";

include __DIR__ . "/includes/head.inc";
include __DIR__ . "/includes/header.inc";
?>

  <main class="application-page">
    <header class="application-heading">
      <div>
        <h1>MAKE YOUR MOVE</h1>
        <p class="application-intro">Interested in a front-end developer or designer role? Tell us a little about yourself.</p>
      </div>
    </header>

    <?php if ($errors !== []): ?>
      <ul class="form-errors" role="alert">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars((string) $error, ENT_QUOTES, "UTF-8") ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <aside class="inclusive-employment">
      <h2 id="inclusive-employment-heading">Inclusive applications</h2>
      <p>CLAZITERIUM welcomes applications from Aboriginal and Torres Strait Islander peoples. We are committed to treating applicants respectfully throughout the recruitment process. Contact us if you have questions or need support when applying.</p>
    </aside>

    <form action="process_eoi.php" method="post" novalidate>
      <section class="form-section">
        <h2 id="personal-heading"><span>01</span> Personal details</h2>
        <div class="form-grid">
          <div class="form-field">
            <label for="job-reference">Job reference number <span>*</span></label>
            <input id="job-reference" name="job_reference" type="text" autocomplete="off" value="<?= form_value(
                $old,
                "job_reference",
            ) ?>">
            <small>Exactly 5 letters or numbers</small>
          </div>
          <div class="form-field">
            <label for="first-name">First name <span>*</span></label>
            <input id="first-name" name="first_name" type="text" autocomplete="given-name" value="<?= form_value(
                $old,
                "first_name",
            ) ?>">
          </div>
          <div class="form-field">
            <label for="last-name">Last name <span>*</span></label>
            <input id="last-name" name="last_name" type="text" autocomplete="family-name" value="<?= form_value(
                $old,
                "last_name",
            ) ?>">
          </div>
          <div class="form-field">
            <label for="date-of-birth">Date of birth <span>*</span></label>
            <input id="date-of-birth" name="date_of_birth" type="date" autocomplete="bday" value="<?= form_value(
                $old,
                "date_of_birth",
            ) ?>">
          </div>
          <fieldset class="form-field gender-field">
            <legend>Gender <span>*</span></legend>
            <div class="choice-list">
              <label><input name="gender" type="radio" value="female"<?= form_checked_value(
                  $old,
                  "gender",
                  "female",
              ) ?>> Female</label>
              <label><input name="gender" type="radio" value="male"<?= form_checked_value(
                  $old,
                  "gender",
                  "male",
              ) ?>> Male</label>
              <label><input name="gender" type="radio" value="non-binary"<?= form_checked_value(
                  $old,
                  "gender",
                  "non-binary",
              ) ?>> Non-binary</label>
              <label><input name="gender" type="radio" value="prefer-not-to-say"<?= form_checked_value(
                  $old,
                  "gender",
                  "prefer-not-to-say",
              ) ?>> Prefer not to say</label>
            </div>
          </fieldset>
        </div>
      </section>

      <section class="form-section">
        <h2 id="contact-heading"><span>02</span> Contact details</h2>
        <div class="form-grid">
          <div class="form-field form-field-wide">
            <label for="street-address">Street address <span>*</span></label>
            <input id="street-address" name="street_address" type="text" autocomplete="street-address" value="<?= form_value(
                $old,
                "street_address",
            ) ?>">
          </div>
          <div class="form-field">
            <label for="suburb">Suburb / town <span>*</span></label>
            <input id="suburb" name="suburb" type="text" autocomplete="address-level2" value="<?= form_value(
                $old,
                "suburb",
            ) ?>">
          </div>
          <div class="form-field">
            <label for="state">State <span>*</span></label>
            <select id="state" name="state" autocomplete="address-level1">
              <option value="" disabled<?= ($old["state"] ?? "") === ""
                  ? " selected"
                  : "" ?>>Select a state</option>
              <?php foreach ([
                  "VIC",
                  "NSW",
                  "QLD",
                  "NT",
                  "WA",
                  "SA",
                  "TAS",
                  "ACT",
              ] as $stateOption): ?>
                <option value="<?= $stateOption ?>"<?= form_selected(
                    $old,
                    "state",
                    $stateOption,
                ) ?>><?= $stateOption ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <label for="postcode">Postcode <span>*</span></label>
            <input id="postcode" name="postcode" type="text" inputmode="numeric" autocomplete="postal-code" value="<?= form_value(
                $old,
                "postcode",
            ) ?>">
            <small>Exactly 4 digits</small>
          </div>
          <div class="form-field">
            <label for="email">Email <span>*</span></label>
            <input id="email" name="email" type="text" autocomplete="email" value="<?= form_value(
                $old,
                "email",
            ) ?>">
          </div>
          <div class="form-field">
            <label for="phone">Phone number <span>*</span></label>
            <input id="phone" name="phone" type="text" inputmode="numeric" autocomplete="tel" value="<?= form_value(
                $old,
                "phone",
            ) ?>">
            <small>8â12 digits, no spaces</small>
          </div>
        </div>
      </section>

      <section class="form-section">
        <h2 id="skills-heading"><span>03</span> Your skills</h2>
        <div class="form-grid">
          <fieldset class="form-field form-field-wide skills-field">
            <legend>Skill list <span>*</span></legend>
            <div class="choice-list skill-list">
              <label><input name="skills[]" type="checkbox" value="ux-research"<?= form_checked_skill(
                  $old,
                  "ux-research",
              ) ?>> UX research</label>
              <label><input name="skills[]" type="checkbox" value="prototyping"<?= form_checked_skill(
                  $old,
                  "prototyping",
              ) ?>> Prototyping</label>
              <label><input name="skills[]" type="checkbox" value="ui-design"<?= form_checked_skill(
                  $old,
                  "ui-design",
              ) ?>> UI design</label>
              <label><input name="skills[]" type="checkbox" value="html-css"<?= form_checked_skill(
                  $old,
                  "html-css",
              ) ?>> HTML / CSS</label>
              <label><input name="skills[]" type="checkbox" value="javascript"<?= form_checked_skill(
                  $old,
                  "javascript",
              ) ?>> JavaScript</label>
              <label><input name="skills[]" type="checkbox" value="motion-graphics"<?= form_checked_skill(
                  $old,
                  "motion-graphics",
              ) ?>> Motion graphics</label>
            </div>
          </fieldset>
          <div class="form-field form-field-wide">
            <label for="other-skills">Other skills <span class="optional">OPTIONAL</span></label>
            <textarea id="other-skills" name="other_skills" rows="5" placeholder="Anything else you'd like us to know?"><?= form_value(
                $old,
                "other_skills",
            ) ?></textarea>
          </div>
        </div>
      </section>

      <div class="form-actions">
        <p><span>*</span> Required fields</p>
        <button type="submit">Send application -></button>
      </div>
    </form>
  </main>

<?php include __DIR__ . "/includes/footer.inc"; ?>
