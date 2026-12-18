<?php
// A cookie-backed CSRF token also works across serverless instances.
$token = $_COOKIE['registration_token'] ?? '';
if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) {
    $token = bin2hex(random_bytes(32));
    setcookie('registration_token', $token, [
        'expires' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || getenv('VERCEL') === '1',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
$groups = [
    'Personal information' => [
        'name' => ['label' => 'Full name', 'type' => 'text', 'autocomplete' => 'name', 'max' => 100],
        'email' => ['label' => 'Email address', 'type' => 'email', 'autocomplete' => 'email', 'max' => 254],
        'phone' => ['label' => 'Phone number', 'type' => 'tel', 'autocomplete' => 'tel', 'max' => 16],
        'city' => ['label' => 'City', 'type' => 'text', 'autocomplete' => 'address-level2', 'max' => 100],
        'address' => ['label' => 'Street address (optional)', 'type' => 'text', 'autocomplete' => 'street-address', 'max' => 200, 'optional' => true],
    ],
    'Academic details' => [
        'qualification' => ['label' => 'Current education', 'options' => ['Secondary school', 'Higher secondary', 'Undergraduate', 'Graduate', 'Other']],
        'institution' => ['label' => 'School or college (optional)', 'type' => 'text', 'autocomplete' => 'organization', 'max' => 150, 'optional' => true],
    ],
    'Interests and submission' => [
        'course' => ['label' => 'Course', 'options' => ['Web Development', 'Data Science', 'Cybersecurity', 'Mobile Development']],
        'mode' => ['label' => 'Study mode', 'options' => ['Online', 'In person', 'Hybrid']],
        'session' => ['label' => 'Preferred session', 'options' => ['Weekday mornings', 'Weekday evenings', 'Weekends']],
    ],
];
$fields = array_merge(...array_values($groups));
$values = array_fill_keys(array_keys($fields), '');
$errors = [];
$submitted = false;
function escapeHtml($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $key => $field) {
        $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    }
    if (!is_string($_COOKIE['registration_token'] ?? null) || !is_string($_POST['token'] ?? null) || !hash_equals($token, $_POST['token'])) {
        $errors[] = 'Your session expired. Refresh and try again.';
    }
    foreach ($fields as $key => $field) {
        $value = $values[$key];
        if ($value === '' && empty($field['optional'])) {
            $errors[] = $field['label'] . ' is required.';
        } elseif (isset($field['options']) && !in_array($value, $field['options'], true)) {
            $errors[] = 'Select a valid ' . strtolower($field['label']) . '.';
        } elseif (isset($field['max']) && strlen($value) > $field['max']) {
            $errors[] = $field['label'] . ' is too long.';
        }
    }
    if ($values['name'] !== '' && strlen($values['name']) < 2) {
        $errors[] = 'Enter at least two characters for your name.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!preg_match('/^[+]?[0-9]{10,15}$/', $values['phone'])) {
        $errors[] = 'Enter 10 to 15 phone digits, optionally starting with +.';
    }
    $consent = ($_POST['consent'] ?? '') === 'yes';
    if (!$consent) {
        $errors[] = 'Confirm that your details are correct.';
    }
    $submitted = count($errors) === 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Form</title>
    <meta name="theme-color" content="#111222">
    <link rel="icon" href="assets/mark.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/jquery.min.js" defer></script>
    <script src="assets/app.js" defer></script>
    <script src="assets/students.js" defer></script>
</head>
<body>
<div class="ambient" aria-hidden="true"></div>
<header class="topbar">
    <div class="brand"><img src="assets/mark.svg" alt="" width="38" height="38"><span>Registration Form</span></div>
    <button class="students-trigger top-students" type="button">Registered students</button>
</header>
<main class="card">
    <?php if ($submitted): ?>
        <section class="summary" aria-labelledby="success-title">
            <span class="badge">Submission successful</span>
            <h2 id="success-title">Registration details</h2>
            <?php foreach ($groups as $title => $group): ?>
                <h3><?= escapeHtml($title) ?></h3>
                <dl>
                <?php foreach ($group as $key => $field): ?>
                    <?php if ($values[$key] !== ''): ?>
                    <div><dt><?= escapeHtml($field['label']) ?></dt><dd><?= escapeHtml($values[$key]) ?></dd></div>
                    <?php endif; ?>
                <?php endforeach; ?>
                </dl>
            <?php endforeach; ?>
            <a class="button" href="/">Register another student</a>
        </section>
    <?php else: ?>
        <?php if ($errors): ?>
            <div class="errors" role="alert"><ul>
            <?php foreach ($errors as $error): ?><li><?= escapeHtml($error) ?></li><?php endforeach; ?>
            </ul></div>
        <?php endif; ?>
        <div class="wizard-layout">
        <aside class="journey">
            <div class="journey-top"><span class="eyebrow">STUDENT REGISTRATION</span></div>
            <div class="orbit-art" aria-hidden="true">
                <svg viewBox="0 0 340 220" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <radialGradient id="halo"><stop stop-color="#a18aff" stop-opacity=".55"/><stop offset="1" stop-color="#7959f1" stop-opacity="0"/></radialGradient>
                        <linearGradient id="ring" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#e7ff88"/><stop offset=".48" stop-color="#b69aff"/><stop offset="1" stop-color="#6043c7"/></linearGradient>
                        <radialGradient id="orb"><stop stop-color="#e5ff9b"/><stop offset=".32" stop-color="#a4a3eb"/><stop offset=".75" stop-color="#6045b3"/><stop offset="1" stop-color="#30245c"/></radialGradient>
                    </defs>
                    <ellipse cx="170" cy="110" rx="160" ry="105" fill="url(#halo)"/>
                    <g class="orbit-rings" fill="none" stroke="url(#ring)">
                        <ellipse cx="170" cy="110" rx="138" ry="54" transform="rotate(-28 170 110)" stroke-width="1.3"/>
                        <ellipse cx="170" cy="110" rx="126" ry="48" transform="rotate(-28 170 110)" opacity=".6"/>
                        <ellipse cx="170" cy="110" rx="113" ry="42" transform="rotate(-28 170 110)" opacity=".45"/>
                    </g>
                    <circle cx="170" cy="110" r="39" fill="url(#orb)"/>
                    <g fill="none" stroke="#e3d9ff" stroke-width=".7" opacity=".45" transform="rotate(-24 170 110)">
                        <ellipse cx="170" cy="110" rx="25" ry="39"/><ellipse cx="170" cy="110" rx="12" ry="39"/>
                        <ellipse cx="170" cy="110" rx="39" ry="13"/><ellipse cx="170" cy="110" rx="39" ry="27"/>
                    </g>
                    <circle class="satellite" cx="63" cy="145" r="4" fill="#e4ff83"/>
                    <path d="M277 38v14m-7-7h14M53 63v8m-4-4h8M269 173v10m-5-5h10" stroke="#c5b3ff" stroke-width="1.2"/>
                </svg>
            </div>
            <h1>Registration Form<span class="title-dot">.</span></h1>
            <p class="journey-intro">Your path to your next course begins here.</p>
            <nav class="steps" aria-label="Registration steps">
                <?php $descriptions = ['Your contact information', 'Your education background', 'Your course preferences']; ?>
                <?php foreach (array_keys($groups) as $i => $title): ?>
                <div class="step" data-step="<?= $i ?>">
                    <span class="step-number"><?= sprintf('%02d', $i + 1) ?></span>
                    <div><strong><?= escapeHtml($title) ?></strong><small><?= escapeHtml($descriptions[$i]) ?></small></div>
                </div>
                <?php endforeach; ?>
            </nav>
            <button type="button" class="students-trigger side-students">
                <span aria-hidden="true">☷</span> Registered students <span aria-hidden="true">↗</span>
            </button>
        </aside>
        <form method="post" action="/" id="registration">
            <div class="form-heading">
                <div class="form-kicker"><span class="kicker-line"></span> REGISTRATION</div>
                <h2 id="phase-title">Personal information</h2>
                <p id="phase-description">Tell us about yourself to get started.</p>
                <div class="phase-meter" aria-label="Registration progress">
                    <span class="meter-label">Step 1 of 3</span>
                    <div class="meter-bars"><i></i><i></i><i></i></div>
                </div>
            </div>
            <input type="hidden" name="token" value="<?= escapeHtml($token) ?>">
            <?php foreach ($groups as $title => $group): ?>
            <fieldset class="phase">
                <legend><?= escapeHtml($title) ?></legend>
                <div class="grid">
                <?php foreach ($group as $key => $field): ?>
                    <div class="field">
                        <label for="<?= $key ?>"><?= escapeHtml($field['label']) ?></label>
                        <?php if (isset($field['options'])): ?>
                            <select id="<?= $key ?>" name="<?= $key ?>" required>
                                <option value="">Select an option</option>
                                <?php foreach ($field['options'] as $option): ?>
                                <option value="<?= escapeHtml($option) ?>" <?= $values[$key] === $option ? 'selected' : '' ?>><?= escapeHtml($option) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input id="<?= $key ?>" name="<?= $key ?>" type="<?= $field['type'] ?>"
                                autocomplete="<?= $field['autocomplete'] ?>" maxlength="<?= $field['max'] ?>"
                                <?= empty($field['optional']) ? 'required' : '' ?>
                                <?= $key === 'phone' ? 'pattern="[+]?[0-9]{10,15}" title="Enter 10 to 15 digits, optionally starting with +"' : '' ?>
                                value="<?= escapeHtml($values[$key]) ?>">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                </div>
            </fieldset>
            <?php endforeach; ?>
            <div class="final-controls"><label class="consent"><input type="checkbox" name="consent" value="yes" required <?= ($_POST['consent'] ?? '') === 'yes' ? 'checked' : '' ?>> I confirm that the information provided is correct.</label></div>
            <p id="feedback" role="alert" hidden></p>
            <div class="wizard-nav" hidden>
                <button type="button" class="back">Back</button>
                <button type="button" class="next">Next step</button>
            </div>
            <button type="submit">Submit registration</button>
            <button type="reset" class="secondary">Clear form</button>
        </form>
        </div>
    <?php endif; ?>
</main>
<?php if ($submitted): ?>
<script type="application/json" id="student-record"><?= json_encode([
    'id' => hash('sha256', $token . json_encode($values)),
    'name' => $values['name'],
    'course' => $values['course'],
    'qualification' => $values['qualification'],
    'mode' => $values['mode'],
    'session' => $values['session'],
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
<p id="save-status" class="save-status" role="status"></p>
<?php endif; ?>
<dialog id="students-dialog" aria-labelledby="students-title">
    <div class="students-heading">
        <div><div class="form-kicker"><span class="kicker-line"></span> STUDENT DIRECTORY</div>
        <h2 id="students-title">Registered students</h2></div>
        <button type="button" class="close-students" aria-label="Close student directory">×</button>
    </div>
    <p class="directory-note">This list is saved only in this browser on this device. It is not shared with other devices.</p>
    <label for="student-search">Search by name or course</label>
    <input id="student-search" type="search" placeholder="Search students">
    <p id="student-count" class="directory-count" aria-live="polite"></p>
    <div id="student-list" class="student-list"></div>
</dialog>

</body>
</html>
