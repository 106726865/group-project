<?php
declare(strict_types=1);

session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

if (empty($_SESSION["last_eoi_number"])) {
    header("Location: apply.php");
    exit();
}

$pageTitle = "CLAZITERIUM | Application received";
$pageStyles = ["apply-style.css"];
$inlineStyle = "";
$bodyClass = "";

$eoiNumber = (int) $_SESSION["last_eoi_number"];
$firstName = (string) ($_SESSION["last_eoi_first_name"] ?? "");

include __DIR__ . "/includes/head.inc";
include __DIR__ . "/includes/header.inc";
?>
  <main class="application-page">
    <header class="application-heading">
      <h1>APPLICATION RECEIVED</h1>
      <p class="application-intro">Thanks, <?= htmlspecialchars(
          $firstName,
          ENT_QUOTES,
          "UTF-8",
      ) ?>. Your expression of interest has been saved.</p>
    </header>
    <section class="form-section">
      <h2>Your EOI number</h2>
      <p style="font-size: 2.5rem; font-weight: 700;"><?= $eoiNumber ?></p>
      <p>Quote this number if you contact us about your application.</p>
      <p><a href="apply.php">Submit another application</a></p>
    </section>
  </main>

<?php include __DIR__ . "/includes/footer.inc"; ?>
