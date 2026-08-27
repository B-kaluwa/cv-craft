<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="CVCraft creates CVs, resumes and cover letters privately in your browser.">
<title>CVCraft — CV & Resume Builder</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="brand" href="index.php">CV<span>Craft</span></a>
    <nav>
      <a href="#guide">CV vs Resume</a>
      <a href="builder.php?type=cv">Build a CV</a>
      <a href="builder.php?type=resume">Build a Resume</a>
      <a href="builder.php?type=cover">Cover Letter</a>
    </nav>
  </div>
</header>

<main>
<section class="hero">
  <div class="container hero-grid">
    <div>
      <p class="eyebrow">PRIVATE • NO ACCOUNT • BROWSER-BASED</p>
      <h1>Create a professional <span>CV, resume or cover letter.</span></h1>
      <p class="hero-copy">Build application documents from scratch, choose a template, preview them as you edit, or load an existing text document. Your information stays on your device unless you choose to export or print it.</p>
      <div class="actions">
        <a class="btn btn-dark" href="builder.php?type=cv">Create a CV</a>
        <a class="btn btn-light" href="builder.php?type=resume">Create a Resume</a>
        <a class="btn btn-light" href="builder.php?type=cover">Create a Cover Letter</a>
      </div>
      <div class="trust-row">
        <span>✓ No login</span><span>✓ No cloud profile</span><span>✓ Print / PDF</span><span>✓ Autosave on device</span>
      </div>
    </div>
    <div class="hero-card">
      <div class="paper mini-paper">
        <div class="paper-head"><div class="avatar"></div><div><div class="skel lg"></div><div class="skel sm"></div></div></div>
        <div class="skel line"></div><div class="skel line"></div><div class="skel short"></div>
        <div class="paper-columns"><div><div class="skel title"></div><div class="skel line"></div><div class="skel line"></div></div><div><div class="skel title"></div><div class="skel line"></div><div class="skel line"></div></div></div>
      </div>
    </div>
  </div>
</section>

<section id="guide" class="section">
<div class="container">
  <div class="section-heading"><p class="eyebrow">MAKE AN INFORMED CHOICE</p><h2>CV, resume, or cover letter?</h2><p>They are related, but they serve different purposes. The right document depends on the country, industry and opportunity.</p></div>
  <div class="choice-grid">
    <article class="choice-card"><div class="choice-tag">CV</div><h3>Curriculum Vitae</h3><p>A detailed record of your academic and professional journey. It can include education, research, publications, presentations, projects, awards and professional experience.</p><strong>Best for:</strong><p>Academic, research, teaching, medical and some international applications.</p></article>
    <article class="choice-card featured"><div class="choice-tag">RESUME</div><h3>Resume</h3><p>A targeted summary of your most relevant experience, skills, achievements and education. It is usually shorter and adapted to a particular job.</p><strong>Best for:</strong><p>Most private-sector, technology, business and general job applications.</p></article>
    <article class="choice-card"><div class="choice-tag">LETTER</div><h3>Cover Letter</h3><p>A tailored letter explaining why you are interested in a specific role and how your experience can help the employer. It complements—not replaces—your CV or resume.</p><strong>Best for:</strong><p>Applications where you need to connect your experience to the employer and role.</p></article>
  </div>
  <div class="note"><strong>Tip:</strong> Terminology varies by country. If an employer explicitly asks for a “CV” or “resume”, follow their wording and any stated length or format requirements.</div>
</div>
</section>

<section class="section muted">
<div class="container">
  <div class="section-heading"><p class="eyebrow">HOW IT WORKS</p><h2>From blank page to application-ready.</h2></div>
  <div class="steps">
    <div><b>01</b><h3>Choose</h3><p>Select CV, resume or cover letter and pick a template.</p></div>
    <div><b>02</b><h3>Build</h3><p>Start from scratch or import an existing text document.</p></div>
    <div><b>03</b><h3>Preview</h3><p>See a live document preview while you edit.</p></div>
    <div><b>04</b><h3>Export</h3><p>Print to PDF or save your editable information locally.</p></div>
  </div>
</div>
</section>

<section class="section">
<div class="container privacy">
  <div><p class="eyebrow">IMPORTANT PRIVACY NOTICE</p><h2>Your information is not stored online.</h2><p>This site does not require an account. Draft information is saved in your browser's local storage so you can continue on the same device and browser. Clearing browser data can remove it. We recommend exporting or printing your finished document and keeping a copy.</p></div>
  <div class="privacy-box"><strong>Before you leave</strong><ul><li>Download/print your finished PDF.</li><li>Keep your source document.</li><li>Do not clear site data until you are finished.</li></ul></div>
</div>
</section>
</main>
<footer><div class="container footer-inner"><span>© <?php echo date('Y'); ?> CVCraft</span><span>Built for private, practical document creation.</span></div></footer>
</body>
</html>
