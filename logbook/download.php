<?php
header("Content-Type: application/vnd.ms-word; charset=utf-8");
header('Content-Disposition: attachment; filename="BIT3208_Logbook.doc"');
header("Pragma: no-cache");
header("Expires: 0");
?><!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>BIT3208 Logbook</title>
<!--[if gte mso 9]>
<xml>
  <w:WordDocument>
    <w:View>Print</w:View>
    <w:Zoom>100</w:Zoom>
    <w:DoNotOptimizeForBrowser/>
  </w:WordDocument>
</xml>
<![endif]-->
<style>
  @page {
    size: A4;
    margin: 2.5cm 2cm 2cm 2.5cm;
  }
  body {
    font-family: 'Calibri', sans-serif;
    font-size: 11pt;
    color: #1a1a2e;
    line-height: 1.5;
  }

  /* ---- PAGE BREAK ---- */
  .page-break { page-break-after: always; }

  /* ---- COVER ---- */
  .cover-header {
    text-align: center;
    border-bottom: 3pt solid #1565c0;
    padding-bottom: 12pt;
    margin-bottom: 18pt;
  }
  .cover-header .uni { font-size: 10pt; color: #1565c0; font-weight: bold; letter-spacing: 1pt; text-transform: uppercase; }
  .cover-header .code { font-size: 28pt; font-weight: bold; color: #1a1a2e; margin: 4pt 0; }
  .cover-header .name { font-size: 13pt; color: #555; }
  .cover-header .type {
    display: inline-block; background: #1565c0; color: #fff;
    padding: 4pt 16pt; border-radius: 20pt;
    font-size: 9pt; font-weight: bold; letter-spacing: 1pt; text-transform: uppercase;
    margin-top: 8pt;
  }

  .section-label {
    font-size: 8pt; font-weight: bold; letter-spacing: 1pt; text-transform: uppercase;
    color: #1565c0; margin: 14pt 0 6pt; border-bottom: 1pt solid #c5cae9; padding-bottom: 3pt;
  }

  /* ---- TABLES ---- */
  .info-table { width: 100%; border-collapse: collapse; }
  .info-table td { padding: 6pt 8pt; border-bottom: 1pt solid #e8eaf6; font-size: 10.5pt; }
  .info-table td:first-child { font-weight: bold; color: #444; width: 45%; }
  .fill { display: inline-block; border-bottom: 1pt solid #bbb; min-width: 180pt; }

  .toc-table { width: 100%; border-collapse: collapse; margin-top: 10pt; }
  .toc-table th { background: #1565c0; color: #fff; padding: 8pt 10pt; font-size: 10pt; text-align: left; }
  .toc-table td { padding: 7pt 10pt; font-size: 10pt; border-bottom: 1pt solid #e8eaf6; }
  .toc-table tr:nth-child(even) td { background: #f5f7ff; }
  .toc-table td:last-child { text-align: right; color: #888; }

  /* ---- WEEK BANNER ---- */
  .week-banner {
    background: #1565c0; color: #fff;
    padding: 12pt 16pt; margin-bottom: 16pt;
  }
  .week-banner .wlabel { font-size: 8pt; font-weight: bold; letter-spacing: 2pt; text-transform: uppercase; opacity: .85; }
  .week-banner .wtitle { font-size: 18pt; font-weight: bold; margin: 2pt 0; }
  .week-banner .wsub { font-size: 10pt; }

  .week-banner.alt { background: #283593; }
  .week-banner.dark { background: #37474f; }

  /* ---- FIGURES ---- */
  .fig-box {
    border: 1.5pt dashed #90a4ae;
    background: #f8f9ff;
    margin-bottom: 8pt;
    width: 100%;
  }
  .fig-space {
    height: 120pt;
    text-align: center;
    vertical-align: middle;
    color: #b0bec5;
    font-size: 9pt;
    padding-top: 48pt;
  }
  .fig-caption {
    background: #e8eaf6; padding: 5pt 8pt;
    font-size: 9pt; color: #283593; font-weight: bold;
    border-top: 1pt solid #c5cae9;
  }
  .fig-caption span { font-weight: normal; color: #444; }

  /* ---- REFLECTION ---- */
  .reflect-box {
    border: 1pt solid #c5cae9; padding: 10pt 12pt; background: #fafbff; margin-top: 6pt;
  }
  .reflect-note { font-size: 8.5pt; color: #888; font-style: italic; margin-bottom: 6pt; }
  .reflect-prompts { margin: 0 0 8pt 0; padding-left: 14pt; }
  .reflect-prompts li { font-size: 9.5pt; color: #444; margin-bottom: 3pt; }
  .write-line { border-bottom: 1pt solid #c5cae9; height: 16pt; margin-bottom: 4pt; }

  /* ---- EXAMPLE ---- */
  .example {
    background: #e8f5e9; border-left: 4pt solid #43a047;
    padding: 8pt 10pt; margin-top: 8pt; font-size: 9.5pt; color: #1b5e20; font-style: italic;
  }
  .ex-label { font-weight: bold; font-style: normal; font-size: 8pt; text-transform: uppercase; color: #2e7d32; margin-bottom: 3pt; }

  /* ---- GITHUB BOX ---- */
  .github-box {
    border: 2pt dashed #1565c0; padding: 10pt; background: #e8f0fe; margin-top: 10pt;
  }
  .github-box p { font-size: 10pt; color: #1a237e; font-weight: bold; margin-bottom: 6pt; }
  .github-row { font-size: 10pt; margin: 4pt 0; color: #444; }
  .github-row b { color: #1565c0; }

  /* ---- CHECKLIST / TOOLS ---- */
  .check-list { list-style: none; padding: 0; margin: 6pt 0; }
  .check-list li { font-size: 10pt; padding: 2pt 0; }

  .tools-table { width: 100%; border-collapse: collapse; margin-top: 6pt; }
  .tools-table th { background: #1565c0; color: #fff; padding: 7pt 10pt; font-size: 9.5pt; text-align: left; }
  .tools-table td { padding: 6pt 10pt; font-size: 9.5pt; border-bottom: 1pt solid #e8eaf6; }
  .tools-table tr:nth-child(even) td { background: #f5f7ff; }

  .notice { padding: 8pt 10pt; margin: 8pt 0; font-size: 9.5pt; }
  .warn { background: #fff3e0; border-left: 4pt solid #ef6c00; color: #bf360c; }
  .info { background: #e3f2fd; border-left: 4pt solid #1565c0; color: #0d47a1; }
  .n-lbl { font-weight: bold; font-size: 8pt; text-transform: uppercase; margin-bottom: 3pt; }

  .page-num { text-align: right; font-size: 9pt; color: #999; margin-top: 10pt; border-top: 1pt solid #eee; padding-top: 4pt; }
</style>
</head>
<body>

<!-- ═══════════════ PAGE 1: COVER ═══════════════ -->
<div class="cover-header">
  <div class="uni">School of Computing and Informatics</div>
  <div class="code">BIT3208</div>
  <div class="name">Advanced Web Design and Development</div><br>
  <div class="type">Student Practical Logbook</div>
</div>

<div class="section-label">Student Details</div>
<table class="info-table">
  <tr><td>Student Name</td><td><span class="fill">&nbsp;</span></td></tr>
  <tr><td>Admission Number</td><td><span class="fill">&nbsp;</span></td></tr>
  <tr><td>Course / Class</td><td><span class="fill">&nbsp;</span></td></tr>
  <tr><td>Unit Code</td><td>BIT3208</td></tr>
  <tr><td>Unit Name</td><td>Advanced Web Design and Development</td></tr>
  <tr><td>Lecturer Name</td><td><span class="fill">&nbsp;</span></td></tr>
  <tr><td>Semester / Academic Year</td><td><span class="fill">&nbsp;</span></td></tr>
</table>

<div class="section-label">Project Details</div>
<table class="info-table">
  <tr><td>Project Title</td><td><span class="fill" style="min-width:220pt">&nbsp;</span></td></tr>
  <tr><td>Selected Technologies</td><td><span class="fill" style="min-width:220pt">&nbsp;</span></td></tr>
</table>

<div class="section-label">Online Portfolio / GitHub Link</div>
<div class="github-box">
  <p>Students MUST provide one of the following:</p>
  <div class="github-row">🔗 <b>GitHub Repository:</b> <span class="fill" style="min-width:220pt">&nbsp;</span></div>
  <div class="github-row">🌐 <b>Online Portfolio:</b>&nbsp;&nbsp; <span class="fill" style="min-width:220pt">&nbsp;</span></div>
  <div class="github-row">🚀 <b>Live Hosting Link:</b>&nbsp;&nbsp; <span class="fill" style="min-width:220pt">&nbsp;</span></div>
</div>

<div class="page-num">Page 1</div>
<div class="page-break"></div>

<!-- ═══════════════ PAGE 2: TOC ═══════════════ -->
<h2 style="color:#1565c0;font-size:18pt;margin-bottom:16pt;border-bottom:2pt solid #e8eaf6;padding-bottom:8pt;">Table of Contents</h2>
<table class="toc-table">
  <thead><tr><th>Week</th><th>Topic / Title</th><th>Page</th></tr></thead>
  <tbody>
    <tr><td>Week 1</td><td>Local Environment Setup</td><td>3</td></tr>
    <tr><td>Week 2</td><td>Wireframes and GUI Design</td><td>5</td></tr>
    <tr><td>Week 3</td><td>JavaScript and PHP Basics</td><td>7</td></tr>
    <tr><td>Week 4</td><td>User Authentication (Login &amp; Registration)</td><td>9</td></tr>
    <tr><td>Week 5</td><td>CRUD Operations and Database Management</td><td>11</td></tr>
    <tr><td>Week 6</td><td>Session Management and Access Control</td><td>13</td></tr>
    <tr><td>Week 7</td><td>File Uploads and Media Handling</td><td>15</td></tr>
    <tr><td>Week 8</td><td>Responsive Design and CSS Frameworks</td><td>17</td></tr>
    <tr><td>Week 9</td><td>AJAX and Dynamic Content Loading</td><td>19</td></tr>
    <tr><td>Week 10</td><td>APIs and External Integrations</td><td>21</td></tr>
    <tr><td>Week 11</td><td>System Testing and Debugging</td><td>23</td></tr>
    <tr><td>Week 12</td><td>Deployment and Project Presentation</td><td>25</td></tr>
  </tbody>
</table>
<div class="page-num">Page 2</div>
<div class="page-break"></div>

<!-- ═══════════════ WEEK 1 ═══════════════ -->
<div class="week-banner">
  <div class="wlabel">Week 1</div>
  <div class="wtitle">Local Environment Setup</div>
  <div class="wsub">Installation and Testing of Local Development Environment</div>
</div>

<div class="section-label">Required Evidence – Screenshots</div>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 1: <span>Installation of XAMPP / WAMP / Laragon – showing installation success</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 2: <span>Apache and MySQL Running – XAMPP Control Panel</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 3: <span>Localhost Test Page – browser running localhost</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 4: <span>Hello World Test – first PHP or HTML page running</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 5: <span>Database Connection Test – successful connection to MySQL</span></td></tr></table>

<div class="section-label">Student Reflection <span style="font-weight:normal;font-size:8pt;text-transform:none;">(Maximum 100 Words)</span></div>
<div class="reflect-box">
  <div class="reflect-note">Explain: what you learned | technologies used | challenges encountered | what each screenshot demonstrates</div>
  <ul class="reflect-prompts">
    <li>What did you learn this week?</li>
    <li>Which technologies were used and why?</li>
    <li>What challenges did you encounter?</li>
    <li>What does each figure demonstrate about your setup?</li>
  </ul>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
</div>
<div class="example">
  <div class="ex-label">✅ Strong Reflection Example</div>
  Fig 5 shows successful connection between PHP and MySQL using <b>mysqli_connect()</b>. This confirmed that Apache and MySQL services were properly configured in XAMPP. The main challenge was ensuring the correct port (3306) was used after a port conflict with another application.
</div>
<div class="page-num">Page 3</div>
<div class="page-break"></div>

<!-- ═══════════════ WEEK 2 ═══════════════ -->
<div class="week-banner">
  <div class="wlabel">Week 2</div>
  <div class="wtitle">Wireframes and GUI Design</div>
  <div class="wsub">User Interface Planning and System Design</div>
</div>

<div class="section-label">Required Evidence – Screenshots</div>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 1: <span>Hand-drawn Wireframe – Login / Homepage layout</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 2: <span>Dashboard Layout Design – component arrangement</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 3: <span>Mobile View Mockup – responsive layout design</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 4: <span>Color Theme and Navigation Structure</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 5: <span>GUI Prototype in Figma / Canva / Draw.io</span></td></tr></table>

<div class="section-label">Student Reflection <span style="font-weight:normal;font-size:8pt;text-transform:none;">(Maximum 100 Words)</span></div>
<div class="reflect-box">
  <div class="reflect-note">Explain: why the design was selected | UX considerations | navigation flow planning | intended users</div>
  <ul class="reflect-prompts">
    <li>Why was this particular design/layout chosen?</li>
    <li>What user experience considerations guided your design?</li>
    <li>How was the navigation flow planned?</li>
    <li>Who are the intended users of this system?</li>
  </ul>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
</div>
<div class="example">
  <div class="ex-label">✅ Strong Reflection Example</div>
  The dashboard layout was designed to reduce user clicks and improve accessibility. The navigation menu was positioned on the left for easier scalability as more modules are added. A mobile-first approach was taken since the target users primarily access the system via smartphones.
</div>
<div class="page-num">Page 5</div>
<div class="page-break"></div>

<!-- ═══════════════ WEEK 3 ═══════════════ -->
<div class="week-banner">
  <div class="wlabel">Week 3</div>
  <div class="wtitle">JavaScript and PHP Basics</div>
  <div class="wsub">Frontend Interaction and Backend Foundations</div>
</div>

<div class="section-label">Required Evidence – Screenshots</div>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 1: <span>JavaScript Form Validation – preventing empty/invalid input</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 2: <span>Password Strength Checker – real-time feedback</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 3: <span>PHP Syntax Practice – basic script output</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 4: <span>Database Connection Script – PHP connecting to MySQL</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 5: <span>Dynamic User Input Handling – PHP processing and displaying form data</span></td></tr></table>

<div class="section-label">Student Reflection <span style="font-weight:normal;font-size:8pt;text-transform:none;">(Maximum 100 Words)</span></div>
<div class="reflect-box">
  <div class="reflect-note">Explain: how frontend and backend interact | purpose of validation | why DB connection matters | technologies used</div>
  <ul class="reflect-prompts">
    <li>How do JavaScript (frontend) and PHP (backend) interact?</li>
    <li>Why is client-side validation important even when server-side exists?</li>
    <li>Why is a database connection fundamental to the system?</li>
    <li>What technologies were applied and what did each contribute?</li>
  </ul>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
</div>
<div class="example">
  <div class="ex-label">✅ Strong Reflection Example</div>
  The login validation prevents users from submitting empty forms. PHP was used to process form data while MySQL stored the records. JavaScript improved user interaction before data reached the server, reducing unnecessary server requests and improving response time.
</div>
<div class="page-num">Page 7</div>
<div class="page-break"></div>

<!-- ═══════════════ WEEK 4 ═══════════════ -->
<div class="week-banner alt">
  <div class="wlabel">Week 4</div>
  <div class="wtitle">User Authentication</div>
  <div class="wsub">Login, Registration, and Password Hashing</div>
</div>

<div class="section-label">Required Evidence – Screenshots</div>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 1: <span>Login Form – HTML/CSS design</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 2: <span>Registration Form – input fields and validation</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 3: <span>PHP Authentication Script – session-based login</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 4: <span>Database – Users table with hashed passwords</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 5: <span>Successful Login Redirect – user dashboard after authentication</span></td></tr></table>

<div class="section-label">Student Reflection <span style="font-weight:normal;font-size:8pt;text-transform:none;">(Maximum 100 Words)</span></div>
<div class="reflect-box">
  <div class="reflect-note">Explain: authentication flow | password hashing method | session usage | security considerations</div>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
  <div class="write-line"></div><div class="write-line"></div>
</div>
<div class="page-num">Page 9</div>
<div class="page-break"></div>

<!-- ═══════════════ WEEKS 5–12: BLANK TEMPLATE ═══════════════ -->
<?php
$weeks = [
  5  => ['CRUD Operations and Database Management',   'Create, Read, Update, Delete with PHP &amp; MySQL'],
  6  => ['Session Management and Access Control',     'User Sessions, Cookies, and Role-Based Access'],
  7  => ['File Uploads and Media Handling',           'Image Upload, Validation, and Storage'],
  8  => ['Responsive Design and CSS Frameworks',      'Bootstrap / Tailwind Integration and Mobile Views'],
  9  => ['AJAX and Dynamic Content Loading',          'Asynchronous Requests and Real-Time Updates'],
  10 => ['APIs and External Integrations',            'REST APIs, Fetch, and Third-Party Services'],
  11 => ['System Testing and Debugging',              'Unit Testing, Browser Testing, and Bug Fixes'],
  12 => ['Deployment and Project Presentation',       'Live Hosting, GitHub Pages, and Final Demo'],
];
$page = 11;
foreach($weeks as $wk => $info):
  $bannerClass = ($wk >= 10) ? 'week-banner dark' : 'week-banner alt';
?>
<div class="<?= $bannerClass ?>">
  <div class="wlabel">Week <?= $wk ?></div>
  <div class="wtitle"><?= $info[0] ?></div>
  <div class="wsub"><?= $info[1] ?></div>
</div>

<div class="section-label">Required Evidence – Screenshots</div>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 1: <span>Description of evidence</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 2: <span>Description of evidence</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 3: <span>Description of evidence</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 4: <span>Description of evidence</span></td></tr></table>
<table class="fig-box"><tr><td class="fig-space">[ Insert Screenshot Here ]</td></tr>
<tr><td class="fig-caption">Fig 5: <span>Description of evidence</span></td></tr></table>

<div class="section-label">Student Reflection <span style="font-weight:normal;font-size:8pt;text-transform:none;">(Maximum 100 Words)</span></div>
<div class="reflect-box">
  <div class="reflect-note">Explain: what you built | technologies used | challenges | what the screenshots demonstrate</div>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
  <div class="write-line"></div><div class="write-line"></div><div class="write-line"></div>
  <div class="write-line"></div><div class="write-line"></div>
</div>
<div class="page-num">Page <?= $page ?></div>
<div class="page-break"></div>
<?php $page += 2; endforeach; ?>

<!-- ═══════════════ STANDARDS REFERENCE ═══════════════ -->
<div class="week-banner dark">
  <div class="wlabel">Reference</div>
  <div class="wtitle">Logbook Standards &amp; Requirements</div>
  <div class="wsub">Academic and Industry Guidelines</div>
</div>

<div class="section-label">Screenshot Requirements</div>
<ul class="check-list">
  <li>✅ Every screenshot must have a figure number</li>
  <li>✅ Every screenshot must have a meaningful caption</li>
  <li>✅ Screenshots must show actual work done</li>
  <li>✅ Images must be clear and visible</li>
  <li>✅ Screenshots must match the week's topic</li>
</ul>

<div class="notice warn">
  <div class="n-lbl">⚠ Avoid</div>
  Generic captions like "This is my system." — Always explain what the figure demonstrates technically, referencing specific functions or tools used.
</div>

<div class="section-label">Recommended Tools</div>
<table class="tools-table">
  <thead><tr><th>Activity</th><th>Suggested Tools</th></tr></thead>
  <tbody>
    <tr><td>Coding</td><td>VS Code</td></tr>
    <tr><td>Design / Wireframes</td><td>Figma, Canva, Draw.io</td></tr>
    <tr><td>Backend Server</td><td>XAMPP, WAMP, Laragon</td></tr>
    <tr><td>Database</td><td>phpMyAdmin, MongoDB Compass</td></tr>
    <tr><td>Version Control</td><td>GitHub</td></tr>
    <tr><td>Deployment</td><td>Netlify, Vercel, Render</td></tr>
  </tbody>
</table>

<div class="section-label">Industry-Oriented Reminder</div>
<div class="notice info">
  <div class="n-lbl">ℹ Industry Expectation</div>
  Modern web developers are expected to document progress professionally, use GitHub consistently, explain workflows clearly, demonstrate UI/UX thinking, show backend understanding, and build portfolio-ready systems. This logbook acts as a <b>progress tracker</b>, a <b>portfolio draft</b>, and <b>evidence of practical competence</b>.
</div>

<div class="page-num">Standards Reference</div>

</body>
</html>
