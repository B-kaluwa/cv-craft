<?php
$type = $_GET['type'] ?? 'cv';
$allowed = ['cv','resume','cover'];
if (!in_array($type,$allowed,true)) $type='cv';
$labels = ['cv'=>'Curriculum Vitae','resume'=>'Resume','cover'=>'Cover Letter'];
$title = $labels[$type];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo htmlspecialchars($title); ?> Builder — CVCraft</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="builder-body" data-type="<?php echo htmlspecialchars($type); ?>">
<header class="site-header compact">
  <div class="container nav"><a class="brand" href="index.php">CV<span>Craft</span></a><a class="back" href="index.php">← Home</a></div>
</header>

<main class="builder">
<div class="builder-toolbar">
  <div class="container toolbar-inner">
    <div><span class="pill">NO LOGIN</span><strong id="docLabel"><?php echo htmlspecialchars($title); ?> Builder</strong></div>
    <div class="toolbar-actions">
      <label class="import-btn">Upload existing text <input id="fileInput" type="file" accept=".txt,.md,.text"></label>
      <button class="btn btn-light small" id="saveBtn">Save locally</button>
      <button class="btn btn-dark small" id="printBtn">Print / Save PDF</button>
    </div>
  </div>
</div>

<div class="container editor-layout">
  <aside class="panel controls">
    <div class="panel-head"><h2>Build your document</h2><button class="icon-btn" id="resetBtn" title="Reset">↻</button></div>
    <div class="privacy-inline">Your draft is stored only in this browser. Save/export a copy before closing.</div>

    <div class="template-switch">
      <button class="template active" data-template="classic">Classic</button>
      <button class="template" data-template="modern">Modern</button>
      <button class="template" data-template="minimal">Minimal</button>
    </div>

    <div class="field-group">
      <h3>Document</h3>
      <label>Type
        <select id="docType"><option value="cv">CV</option><option value="resume">Resume</option><option value="cover">Cover Letter</option></select>
      </label>
    </div>

    <section id="cvFields">
      <div class="field-group"><h3>Personal information</h3>
        <label>Full name<input data-key="name" placeholder="e.g. Prince Kaluwa"></label>
        <label>Professional title<input data-key="title" placeholder="e.g. Full Stack Developer"></label>
        <div class="two"><label>Email<input data-key="email" placeholder="you@example.com"></label><label>Phone<input data-key="phone" placeholder="+265 ..."></label></div>
        <div class="two"><label>Location<input data-key="location" placeholder="Lilongwe, Malawi"></label><label>Website<input data-key="website" placeholder="portfolio.example"></label></div>
      </div>
      <div class="field-group"><h3>Profile / objective</h3><textarea data-key="summary" rows="5" placeholder="Write a concise professional summary..."></textarea></div>
      <div class="field-group"><h3>Experience</h3><textarea data-key="experience" rows="8" placeholder="Job title — Company | Dates&#10;• Achievement or responsibility&#10;• Achievement or responsibility"></textarea></div>
      <div class="field-group"><h3>Education</h3><textarea data-key="education" rows="6" placeholder="Degree — Institution | Dates&#10;Relevant coursework, achievements..."></textarea></div>
      <div class="field-group"><h3>Skills</h3><textarea data-key="skills" rows="5" placeholder="PHP, JavaScript, React, MySQL, Git, Technical Support"></textarea></div>
      <div class="field-group"><h3>Projects</h3><textarea data-key="projects" rows="6" placeholder="Project — Description&#10;Technology used and outcome..."></textarea></div>
      <div class="field-group"><h3>Additional sections</h3><textarea data-key="additional" rows="6" placeholder="Certifications&#10;• Certification — Issuer&#10;&#10;Awards / Languages / Volunteer work"></textarea></div>
    </section>

    <section id="coverFields" class="hidden">
      <div class="field-group"><h3>Letter details</h3>
        <label>Applicant name<input data-key="name2" placeholder="Your full name"></label>
        <label>Employer / company<input data-key="company" placeholder="Company name"></label>
        <label>Hiring manager<input data-key="manager" placeholder="Hiring Manager"></label>
        <label>Role applied for<input data-key="role" placeholder="e.g. Junior Software Developer"></label>
        <label>Opening paragraph<textarea data-key="opening" rows="4" placeholder="State the role and why you are interested."></textarea></label>
        <label>Evidence / value<textarea data-key="body" rows="8" placeholder="Explain relevant skills, experience and achievements."></textarea></label>
        <label>Closing<textarea data-key="closing" rows="4" placeholder="Thank the reader and state your interest in an interview."></textarea></label>
      </div>
    </section>
  </aside>

  <section class="preview-area">
    <div class="preview-top"><div><strong>Live preview</strong><span id="status">Unsaved</span></div><div class="zoom"><button id="zoomOut">−</button><span id="zoomText">100%</span><button id="zoomIn">+</button></div></div>
    <div class="paper-wrap"><article id="paper" class="paper template-classic"></article></div>
  </section>
</div>
</main>
<script src="assets/app.js"></script>
</body>
</html>
