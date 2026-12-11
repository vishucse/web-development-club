<?php
$submitted = $_SERVER["REQUEST_METHOD"] === "POST";
function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}
if ($submitted) {
    $name = clean($_POST["name"]);
    $email = clean($_POST["email"]);
    $phone = clean($_POST["phone"]);
    $college = clean($_POST["college"]);
    $year = clean($_POST["year"]);
    $branch = clean($_POST["branch"]);
    $level = clean($_POST["level"]);
    $interests = isset($_POST["interests"]) ? array_map("clean", $_POST["interests"]) : [];
    $reason = clean($_POST["reason"]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Development Club Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<main class="container">
    <header class="heading">
        <p class="eyebrow">STUDENT COMMUNITY</p>
        <h1>Web Development Club</h1>
        <p class="subtitle">Join us to learn, build and create for the web.</p>
    </header>

    <?php if ($submitted): ?>
        <section class="card result-card">
            <div class="success">✓</div>
            <h2>Application Submitted!</h2>
            <p class="sub">Thank you for applying to the Web Development Club.</p>
            <div class="details">
                <div><span>Full Name</span><strong><?= $name ?></strong></div>
                <div><span>Email</span><strong><?= $email ?></strong></div>
                <div><span>Phone</span><strong><?= $phone ?></strong></div>
                <div><span>College</span><strong><?= $college ?></strong></div>
                <div><span>Year of Study</span><strong><?= $year ?></strong></div>
                <div><span>Department</span><strong><?= $branch ?></strong></div>
                <div><span>Experience Level</span><strong><?= $level ?></strong></div>
                <div><span>Areas of Interest</span><strong><?= htmlspecialchars(implode(", ", $interests), ENT_QUOTES, "UTF-8") ?></strong></div>
                <div class="wide"><span>Why do you want to join?</span><strong><?= nl2br($reason) ?></strong></div>
            </div>
            <div class="actions">
                <button type="button" class="primary" id="print">Print Application</button>
                <a href="index.php" class="secondary">Back to Form</a>
            </div>
        </section>
    <?php else: ?>
        <form class="card" id="club-form" method="POST" action="index.php">
            <h2>Club Membership Form</h2>
            <p class="form-intro">Fill in the details below to apply for membership.</p>

            <div class="grid">
                <div class="field">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>
                <div class="field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="name@example.com" required>
                </div>
                <div class="field">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="10-digit phone number" maxlength="10" required>
                </div>
                <div class="field">
                    <label for="college">College Name</label>
                    <input type="text" id="college" name="college" placeholder="Enter your college name" required>
                </div>
                <div class="field">
                    <label for="year">Year of Study</label>
                    <select id="year" name="year" required>
                        <option value="">Select year</option>
                        <option>1st Year</option>
                        <option>2nd Year</option>
                        <option>3rd Year</option>
                        <option>4th Year</option>
                    </select>
                </div>
                <div class="field">
                    <label for="branch">Department</label>
                    <input type="text" id="branch" name="branch" placeholder="e.g. Computer Science" required>
                </div>
                <div class="field">
                    <label for="level">Web Development Experience</label>
                    <select id="level" name="level" required>
                        <option value="">Select your level</option>
                        <option>Beginner</option>
                        <option>Intermediate</option>
                        <option>Experienced</option>
                    </select>
                </div>
                <fieldset class="field interests">
                    <legend>Areas of Interest</legend>
                    <label class="check"><input type="checkbox" name="interests[]" value="Frontend Development"> Frontend Development</label>
                    <label class="check"><input type="checkbox" name="interests[]" value="Backend Development"> Backend Development</label>
                    <label class="check"><input type="checkbox" name="interests[]" value="UI/UX Design"> UI/UX Design</label>
                    <label class="check"><input type="checkbox" name="interests[]" value="Full Stack Development"> Full Stack Development</label>
                </fieldset>
                <div class="field wide">
                    <label for="reason">Why do you want to join the club?</label>
                    <textarea id="reason" name="reason" rows="4" placeholder="Tell us briefly about your interest..." required></textarea>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="primary">Submit Application</button>
                <button type="reset" class="secondary">Clear Form</button>
            </div>
        </form>
    <?php endif; ?>

    <footer>Web Development Club · Membership Registration</footer>
</main>
<script src="script.js"></script>
</body>
</html>
