<?php
// InternHub – Internship Application Portal
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InternHub | Internship Application</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">i</span> intern<span>hub</span></a>
  <span class="top-note">EARLY CAREERS · APPLICATION PORTAL</span>
</header>

<main class="page-shell">
  <section class="intro">
    <div class="eyebrow"><span class="live-dot"></span> APPLICATIONS OPEN</div>
    <h1>Make your next move<br><span>count.</span></h1>
    <p>Tell us a little about yourself. Share your journey, your skills, and the kind of work you’re excited to do.</p>
    <div class="intro-points">
      <span>✦ Real-world experience</span><span>✦ Mentorship</span><span>✦ Room to grow</span>
    </div>
    <div class="side-note"><strong>YOUR FUTURE ISN’T A TEMPLATE.</strong><br>Make this application yours.</div>
  </section>

  <section class="form-panel">
    <div class="form-heading">
      <div><div class="eyebrow muted">INTERNHUB / 2026 INTAKE</div><h2>Internship application</h2><p>Fields marked <b>*</b> are required.</p></div>
      <div class="step-count"><strong>01</strong><span>/ 04</span></div>
    </div>
    <div class="progress-track"><span id="progressBar"></span></div>
    <form id="applicationForm" action="submit.php" method="POST" enctype="multipart/form-data" novalidate>
      <section class="form-section">
        <div class="section-title"><span>01</span><div><h3>Personal details</h3><p>Let’s start with the basics.</p></div></div>
        <div class="field-grid">
          <div class="field full"><label for="full_name">Full name <b>*</b></label><input id="full_name" name="full_name" type="text" placeholder="e.g. Aanya Sharma" minlength="3" maxlength="50" pattern="[A-Za-z][A-Za-z .'-]{2,49}" required><small class="error"></small></div>
          <div class="field"><label for="dob">Date of birth <b>*</b></label><input id="dob" name="dob" type="date" required><small class="hint">You must be at least 18 years old.</small><small class="error"></small></div>
          <div class="field"><label for="age">Age</label><input id="age" name="age" type="text" placeholder="Auto-calculated" readonly><small class="hint">Calculated from your date of birth.</small></div>
          <div class="field"><label>Gender <b>*</b></label><div class="choice-row"><label class="choice"><input type="radio" name="gender" value="Female" required><span>Female</span></label><label class="choice"><input type="radio" name="gender" value="Male"><span>Male</span></label><label class="choice"><input type="radio" name="gender" value="Non-binary"><span>Non-binary</span></label><label class="choice"><input type="radio" name="gender" value="Prefer not to say"><span>Prefer not to say</span></label></div><small class="error"></small></div>
          <div class="field"><label for="email">Email address <b>*</b></label><input id="email" name="email" type="email" placeholder="you@example.com" maxlength="120" required><small class="error"></small></div>
          <div class="field"><label for="phone">Mobile number <b>*</b></label><div class="phone-input"><span>+91</span><input id="phone" name="phone" type="tel" inputmode="numeric" placeholder="9876543210" pattern="[6-9][0-9]{9}" maxlength="10" required></div><small class="error"></small></div>
          <div class="field full"><label for="address">Address <b>*</b></label><textarea id="address" name="address" rows="2" maxlength="250" placeholder="House number, street, area..." required></textarea><small class="error"></small></div>
          <div class="field"><label for="city">City <b>*</b></label><input id="city" name="city" type="text" maxlength="60" required><small class="error"></small></div>
          <div class="field"><label for="state">State <b>*</b></label><select id="state" name="state" required><option value="">Select state</option><option>Karnataka</option><option>Andhra Pradesh</option><option>Telangana</option><option>Tamil Nadu</option><option>Kerala</option><option>Maharashtra</option><option>Delhi</option><option>Other</option></select><small class="error"></small></div>
          <div class="field"><label for="pincode">PIN code <b>*</b></label><input id="pincode" name="pincode" type="text" inputmode="numeric" pattern="[1-9][0-9]{5}" maxlength="6" placeholder="560001" required><small class="error"></small></div>
        </div>
      </section>

      <section class="form-section">
        <div class="section-title"><span>02</span><div><h3>Academic background</h3><p>Your education journey, from school to college.</p></div></div>
        <div class="subsection"><h4>10th standard</h4><div class="field-grid">
          <div class="field full"><label for="school10">School name <b>*</b></label><input id="school10" name="school10" type="text" maxlength="120" required><small class="error"></small></div>
          <div class="field"><label for="board10">Board <b>*</b></label><select id="board10" name="board10" required><option value="">Select board</option><option>CBSE</option><option>ICSE</option><option>State Board</option><option>Other</option></select><small class="error"></small></div>
          <div class="field"><label for="year10">Year of passing <b>*</b></label><input id="year10" name="year10" type="number" min="2000" max="2026" placeholder="2020" required><small class="error"></small></div>
          <div class="field"><label for="max10">Maximum marks <b>*</b></label><input id="max10" name="max10" type="number" min="1" max="10000" step="1" placeholder="600" required><small class="error"></small></div>
          <div class="field"><label for="marks10">Marks obtained <b>*</b></label><input id="marks10" name="marks10" type="number" min="0" step="0.01" placeholder="540" required><small class="error"></small></div>
          <div class="field full calculated"><span>Calculated percentage</span><strong id="percent10">—</strong></div>
        </div></div>
        <div class="subsection"><h4>12th / PUC / Diploma</h4><div class="field-grid">
          <div class="field full"><label for="college12">Institution name <b>*</b></label><input id="college12" name="college12" type="text" maxlength="120" required><small class="error"></small></div>
          <div class="field"><label for="board12">Board / qualification <b>*</b></label><select id="board12" name="board12" required><option value="">Select option</option><option>Karnataka PUC</option><option>CBSE</option><option>ISC</option><option>State Board</option><option>Diploma</option><option>Other</option></select><small class="error"></small></div>
          <div class="field"><label for="stream12">Stream <b>*</b></label><select id="stream12" name="stream12" required><option value="">Select stream</option><option>Science</option><option>Commerce</option><option>Arts</option><option>Diploma</option><option>Other</option></select><small class="error"></small></div>
          <div class="field"><label for="year12">Year of passing <b>*</b></label><input id="year12" name="year12" type="number" min="2000" max="2026" placeholder="2022" required><small class="error"></small></div>
          <div class="field"><label for="max12">Maximum marks <b>*</b></label><input id="max12" name="max12" type="number" min="1" max="10000" step="1" placeholder="600" required><small class="error"></small></div>
          <div class="field"><label for="marks12">Marks obtained <b>*</b></label><input id="marks12" name="marks12" type="number" min="0" step="0.01" placeholder="510" required><small class="error"></small></div>
          <div class="field full calculated"><span>Calculated percentage</span><strong id="percent12">—</strong></div>
        </div></div>
        <div class="subsection"><h4>Undergraduate education</h4><div class="field-grid">
          <div class="field full"><label for="college">College name <b>*</b></label><input id="college" name="college" type="text" maxlength="120" required><small class="error"></small></div>
          <div class="field"><label for="university">University <b>*</b></label><input id="university" name="university" type="text" maxlength="120" required><small class="error"></small></div>
          <div class="field"><label for="usn">USN / Student ID</label><input id="usn" name="usn" type="text" maxlength="20" placeholder="1XX22CS000"><small class="hint">Enter your university USN if applicable.</small><small class="error"></small></div>
          <div class="field"><label for="degree">Degree <b>*</b></label><select id="degree" name="degree" required><option value="">Select degree</option><option>BE</option><option>BTech</option><option>BSc</option><option>BCA</option><option>BCom</option><option>BA</option><option>Other</option></select><small class="error"></small></div>
          <div class="field"><label for="department">Department <b>*</b></label><select id="department" name="department" required><option value="">Select department</option><option>Computer Science</option><option>Information Science</option><option>Electronics & Communication</option><option>Electrical & Electronics</option><option>Mechanical</option><option>Civil</option><option>Other</option></select><small class="error"></small></div>
          <div class="field"><label for="study_year">Current year <b>*</b></label><select id="study_year" name="study_year" required><option value="">Select year</option><option>1st year</option><option>2nd year</option><option>3rd year</option><option>4th year</option></select><small class="error"></small></div>
          <div class="field"><label for="semester">Current semester <b>*</b></label><select id="semester" name="semester" required><option value="">Select semester</option><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option><option>6</option><option>7</option><option>8</option></select><small class="error"></small></div>
          <div class="field"><label for="cgpa">Current CGPA <b>*</b></label><input id="cgpa" name="cgpa" type="number" min="0" max="10" step="0.01" placeholder="8.75" required><small class="error"></small></div>
          <div class="field"><label for="grad_year">Expected graduation year <b>*</b></label><input id="grad_year" name="grad_year" type="number" min="2026" max="2035" placeholder="2027" required><small class="error"></small></div>
        </div></div>
      </section>

      <section class="form-section">
        <div class="section-title"><span>03</span><div><h3>Internship preferences</h3><p>Help us understand what you’re looking for.</p></div></div>
        <div class="field-grid">
          <div class="field"><label for="domain">Preferred domain <b>*</b></label><select id="domain" name="domain" required><option value="">Choose a domain</option><option>Web Development</option><option>App Development</option><option>AI / Machine Learning</option><option>Data Science</option><option>Cybersecurity</option><option>Cloud Computing</option><option>Backend Development</option><option>UI / UX Design</option></select><small class="error"></small></div>
          <div class="field"><label for="duration">Duration <b>*</b></label><select id="duration" name="duration" required><option value="">Choose duration</option><option>1 month</option><option>2 months</option><option>3 months</option><option>6 months</option></select><small class="error"></small></div>
          <div class="field"><label>Work mode <b>*</b></label><div class="choice-row"><label class="choice"><input type="radio" name="work_mode" value="Remote" required><span>Remote</span></label><label class="choice"><input type="radio" name="work_mode" value="On-site"><span>On-site</span></label><label class="choice"><input type="radio" name="work_mode" value="Hybrid"><span>Hybrid</span></label></div><small class="error"></small></div>
          <div class="field full hidden" id="locationField"><label for="preferred_location">Preferred on-site location</label><input id="preferred_location" name="preferred_location" type="text" maxlength="100" placeholder="e.g. Bengaluru"><small class="error"></small></div>
        </div>
      </section>

      <section class="form-section">
        <div class="section-title"><span>04</span><div><h3>Skills & documents</h3><p>Show us what you can bring to the team.</p></div></div>
        <div class="field-grid">
          <div class="field full">
            <label for="skillSearch">Technical skills <b>*</b></label>
            <p class="field-description">Choose all skills you have worked with. You can select multiple skills across different areas.</p>
            <div class="skill-toolbar">
              <input type="search" id="skillSearch" placeholder="Search skills (e.g. Java, React, AWS)...">
              <span id="selectedSkillCount" class="skill-count">0 selected</span>
            </div>
            <div class="skill-groups" id="skillGroups">
              <div class="skill-group">
                <h4>Programming languages</h4>
                <div class="check-grid">
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="C"><span>C</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="C++"><span>C++</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Java"><span>Java</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Python"><span>Python</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="JavaScript"><span>JavaScript</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="TypeScript"><span>TypeScript</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="C#"><span>C#</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="PHP"><span>PHP</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Kotlin"><span>Kotlin</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Swift"><span>Swift</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Go"><span>Go</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="R"><span>R</span></label>
                </div>
              </div>
              <div class="skill-group">
                <h4>Frontend development</h4>
                <div class="check-grid">
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="HTML"><span>HTML</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="CSS"><span>CSS</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Sass"><span>Sass</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="React"><span>React</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Angular"><span>Angular</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Vue.js"><span>Vue.js</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Next.js"><span>Next.js</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Bootstrap"><span>Bootstrap</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Tailwind CSS"><span>Tailwind CSS</span></label>
                </div>
              </div>
              <div class="skill-group">
                <h4>Backend development & APIs</h4>
                <div class="check-grid">
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Node.js"><span>Node.js</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Express.js"><span>Express.js</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Spring Boot"><span>Spring Boot</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Django"><span>Django</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Flask"><span>Flask</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="FastAPI"><span>FastAPI</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="REST APIs"><span>REST APIs</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="GraphQL"><span>GraphQL</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Microservices"><span>Microservices</span></label>
                </div>
              </div>
              <div class="skill-group">
                <h4>Databases & data storage</h4>
                <div class="check-grid">
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="MySQL"><span>MySQL</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="PostgreSQL"><span>PostgreSQL</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="MongoDB"><span>MongoDB</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="SQLite"><span>SQLite</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Redis"><span>Redis</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Firebase"><span>Firebase</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Oracle Database"><span>Oracle Database</span></label>
                </div>
              </div>
              <div class="skill-group">
                <h4>Mobile app development</h4>
                <div class="check-grid">
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Flutter"><span>Flutter</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Dart"><span>Dart</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Android"><span>Android</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="React Native"><span>React Native</span></label>
                </div>
              </div>
              <div class="skill-group">
                <h4>AI, machine learning & data science</h4>
                <div class="check-grid">
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Machine Learning"><span>Machine Learning</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Deep Learning"><span>Deep Learning</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="NLP"><span>NLP</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Generative AI"><span>Generative AI</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="LLMs"><span>LLMs</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="TensorFlow"><span>TensorFlow</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="PyTorch"><span>PyTorch</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Pandas"><span>Pandas</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="NumPy"><span>NumPy</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Data Visualization"><span>Data Visualization</span></label>
                </div>
              </div>
              <div class="skill-group">
                <h4>Cloud, DevOps & tools</h4>
                <div class="check-grid">
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="AWS"><span>AWS</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Microsoft Azure"><span>Microsoft Azure</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Google Cloud"><span>Google Cloud</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Docker"><span>Docker</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Kubernetes"><span>Kubernetes</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Jenkins"><span>Jenkins</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Git"><span>Git</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="GitHub"><span>GitHub</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Linux"><span>Linux</span></label>
                </div>
              </div>
              <div class="skill-group">
                <h4>Cybersecurity & networking</h4>
                <div class="check-grid">
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Network Security"><span>Network Security</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Ethical Hacking"><span>Ethical Hacking</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Penetration Testing"><span>Penetration Testing</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="OWASP"><span>OWASP</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="TCP/IP"><span>TCP/IP</span></label>
                </div>
              </div>
              <div class="skill-group">
                <h4>Design, testing & other</h4>
                <div class="check-grid">
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="UI/UX Design"><span>UI/UX Design</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Figma"><span>Figma</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Manual Testing"><span>Manual Testing</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Automation Testing"><span>Automation Testing</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Selenium"><span>Selenium</span></label>
                  <label class="check-chip"><input type="checkbox" name="skills[]" value="Agile"><span>Agile</span></label>
                </div>
              </div>
            </div>
            <small class="error" id="skillsError"></small>
          </div>
          <div class="field"><label for="linkedin">LinkedIn profile</label><input id="linkedin" name="linkedin" type="url" placeholder="https://linkedin.com/in/username" maxlength="200"><small class="error"></small></div>
          <div class="field"><label for="github">GitHub profile</label><input id="github" name="github" type="url" placeholder="https://github.com/username" maxlength="200"><small class="error"></small></div>
          <div class="field full"><label for="resume">Resume (PDF) <b>*</b></label><div class="upload-box"><input id="resume" name="resume" type="file" accept=".pdf,application/pdf" required onchange="previewResume(this)"><span class="upload-icon">↑</span><span><strong>Choose your resume</strong><small>PDF only · Maximum size 2 MB</small></span></div><small class="error"></small></div>
          <div class="field full"><label for="cover_letter">Cover letter <span class="optional">OPTIONAL</span></label><textarea id="cover_letter" name="cover_letter" rows="4" minlength="50" maxlength="1000" placeholder="Tell us why this internship interests you (50–1000 characters)..."></textarea><div class="textarea-meta"><small class="hint">If entered, write between 50 and 1000 characters.</small><small id="coverCount">0 / 1000</small></div><small class="error"></small></div>
        </div>
      </section>
      <div class="declaration">
        <label class="check-line"><input type="checkbox" name="declaration" value="yes" required><span>I confirm that the information provided is accurate and complete. <b>*</b></span></label>
        <label class="check-line"><input type="checkbox" name="terms" value="yes" required><span>I agree to the application terms and privacy notice. <b>*</b></span></label>
        <small class="error" id="declarationError"></small>
      </div>
      <div class="form-footer"><span><b>*</b> Required fields</span><button class="submit-btn" type="submit">Submit application <span>↗</span></button></div>
    </form>
  </section>
</main>
<footer class="footer"><span>© 2026 InternHub</span><span>Built for the next generation of builders.</span></footer>
<script src="assets/script.js"></script>

<script>
function previewResume(input) {
    const file = input.files && input.files[0];
    const box = input.closest('.upload-box');
    if (!file || !box) return;

    const name = box.querySelector('strong');
    const info = box.querySelector('small');
    const icon = box.querySelector('.upload-icon');

    const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
    if (!isPdf) {
        alert('Please choose a PDF file.');
        input.value = '';
        name.textContent = 'Choose your resume';
        info.textContent = 'PDF only · Maximum size 2 MB';
        return;
    }
    if (file.size > 2 * 1024 * 1024) {
        alert('Your resume must be 2 MB or smaller.');
        input.value = '';
        name.textContent = 'Choose your resume';
        info.textContent = 'PDF only · Maximum size 2 MB';
        return;
    }

    name.textContent = file.name;
    info.textContent = '✓ PDF selected · ' + (file.size / 1024).toFixed(1) + ' KB';
    icon.textContent = '✓';
    box.classList.add('file-selected');
}
</script>

</body>
</html>
