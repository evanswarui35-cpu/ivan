<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SERVER["HTTP_HOST"]) && $_SERVER["HTTP_HOST"] === "niscam.x10.mx") {
    require_once __DIR__ . "/database.production.php";
} else {
    require_once __DIR__ . "/database.php";
}

// Generate CSRF token for community report submissions.
if (empty($_SESSION["report_csrf_token"])) {
    $_SESSION["report_csrf_token"] = bin2hex(random_bytes(32));
}

// Retrieve community reports with all moderation statuses.
$communityReports = $conn->query(
    "SELECT report_type, status, created_at
     FROM scam_reports
     ORDER BY created_at DESC
     LIMIT 20"
);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Check suspicious SMS, WhatsApp messages and job offers before you trust them.">
    <title>NI SCAM? | Think Before You Trust</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">
            <span class="logo-icon">N</span>
            <span>NI <strong>SCAM?</strong></span>
        </a>

      <div class="nav-links">
    <a href="#dashboard">Dashboard</a>
    <a href="#checker">Scam Detection</a>
    <a href="#alerts">Scam Alerts</a>
    <a href="#reports">Community Reports</a>
    <a href="#academy">Cyber Academy</a>
</div>

        <a href="#checker" class="nav-button">Check a Message ↗</a>
    </nav>

    <main>
        <section class="dashboard-section" id="dashboard">
    <div class="section-heading">
        <span class="eyebrow">NI SCAM? INTELLIGENCE</span>
        <h2>Security Dashboard</h2>
        <p>Your central view of online safety and scam intelligence.</p>
    </div>


<div class="dashboard-grid">

    <a href="#checker" class="dashboard-card">
        <div class="dashboard-icon">⌕</div>
        <h3>Message Analysis</h3>
        <p>Analyse suspicious SMS and WhatsApp messages.</p>
        <span class="dashboard-status">AVAILABLE</span>
    </a>

    <a href="#link-checker" class="dashboard-card">
        <div class="dashboard-icon">↗</div>
        <h3>Link Analysis</h3>
        <p>Examine website addresses for suspicious signs.</p>
        <span class="dashboard-status">AVAILABLE</span>
    </a>

    <a href="#reports" class="dashboard-card">
        <div class="dashboard-icon">⚠</div>
        <h3>Community Reports</h3>
        <p>Explore suspicious activity reported by users.</p>
        <span class="dashboard-status">AVAILABLE</span>
    </a>

    <a href="#alerts" class="dashboard-card">
        <div class="dashboard-icon">◈</div>
        <h3>Kenyan Scam Alerts</h3>
        <p>Learn about emerging scams targeting Kenyans.</p>
        <span class="dashboard-status">AVAILABLE</span>
    </a>

</div>

</section>
        <section class="hero">
            <div class="hero-content">
                <div class="status-pill">
                    <span class="status-dot"></span>
                    YOUR DIGITAL SAFETY STARTS HERE
                </div>

                <h1>
                    Before You Trust.<br>
                    <span>Check First.</span>
                </h1>

                <p>
                    Received a suspicious SMS, WhatsApp message or job offer?
                    Check it before you take action.
                </p>

                <div class="hero-actions">
                    <a href="#checker" class="primary-button">
                        Check a Message <span>→</span>
                    </a>
                    <a href="#how-it-works" class="secondary-button">
                        Learn More
                    </a>
                </div>

                <div class="trust-note">
                    <span>✓</span> Simple &nbsp;
                    <span>✓</span> Fast &nbsp;
                    <span>✓</span> Community powered
                </div>
            </div>

            <div class="hero-visual">
                <div class="glow"></div>

                <div class="security-card">
                    <div class="shield-icon">⌑</div>
                    <div class="security-label">YOUR SECURITY MATTERS</div>
                    <h2>Stay one step ahead.</h2>
                    <p>Recognise suspicious messages before they become a problem.</p>
                    <div class="security-line">
                        <span></span>
                    </div>
                    <div class="security-footer">
                        <span>NI SCAM?</span>
                        <span>PROTECTION FIRST</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- KENYAN SCAM ALERTS -->
<section class="alerts-section" id="alerts">

    <div class="section-heading">
        <span class="eyebrow">STAY INFORMED • STAY PROTECTED</span>
        <h2>Kenyan Scam Alerts</h2>
        <p>Learn about common scams targeting people across Kenya.</p>
    </div>

    <div class="alerts-grid">

        <article class="alert-card">
            <span class="alert-tag">M-PESA SCAMS</span>
            <h3>Fake M-PESA Reversal Messages</h3>
            <p>Scammers may claim they sent money to you by mistake and pressure you to return it.</p>
            <span class="alert-advice">Always confirm transactions in your official M-PESA messages.</span>
        </article>

        <article class="alert-card">
            <span class="alert-tag">JOB SCAMS</span>
            <h3>Fake Online Job Offers</h3>
            <p>Fraudulent recruiters may promise easy jobs with unusually high salaries and request registration fees.</p>
            <span class="alert-advice">Verify the employer before sharing information or paying fees.</span>
        </article>

        <article class="alert-card">
            <span class="alert-tag">LOAN SCAMS</span>
            <h3>Fake Fuliza and Loan Offers</h3>
            <p>Suspicious messages may promise instant loans in exchange for your PIN, OTP or an upfront payment.</p>
            <span class="alert-advice">Use official financial service channels only.</span>
        </article>

        <article class="alert-card">
            <span class="alert-tag">ONLINE SHOPPING</span>
            <h3>Fake Online Shops</h3>
            <p>Fraudulent sellers may advertise attractive deals but disappear after receiving payment.</p>
            <span class="alert-advice">Check seller credibility and reviews before purchasing.</span>
        </article>

    </div>

</section>
<!-- CYBER ACADEMY -->
<section class="academy-section" id="academy">

    <div class="section-heading">
        <span class="eyebrow">LEARN • IDENTIFY • PROTECT</span>
        <h2>Cyber Security Academy</h2>
        <p>Build the knowledge you need to stay safe in the digital world.</p>
    </div>

    <div class="academy-grid">

        <article class="academy-card">
            <div class="academy-icon">🎣</div>
            <h3>Recognising Phishing</h3>
            <p>Learn how to identify fake emails, suspicious links and messages designed to steal your information.</p>
            <span class="academy-level">BEGINNER</span>
        </article>

        <article class="academy-card">
            <div class="academy-icon">🔐</div>
            <h3>Password Security</h3>
            <p>Understand strong passwords, two-factor authentication and how to protect your accounts.</p>
            <span class="academy-level">BEGINNER</span>
        </article>

        <article class="academy-card">
            <div class="academy-icon">📱</div>
            <h3>M-PESA Safety</h3>
            <p>Learn how to recognise payment tricks and protect your PIN and transaction information.</p>
            <span class="academy-level">BEGINNER</span>
        </article>

        <article class="academy-card">
            <div class="academy-icon">🛒</div>
            <h3>Safe Online Shopping</h3>
            <p>Discover how to check online sellers and recognise suspicious deals before making payments.</p>
            <span class="academy-level">BEGINNER</span>
        </article>

    </div>

</section>


<!-- MESSAGE ANALYSIS -->
<section class="checker-section" id="checker">

    <div class="section-heading">
        <span class="eyebrow">THE SCAM CHECKER</span>
        <h2>Is this a scam?</h2>
        <p>Paste the suspicious message below. Let's examine it.</p>
    </div>

    <div class="checker-card">
        <label for="message">YOUR SUSPICIOUS MESSAGE</label>

        <textarea
            id="message"
            placeholder="Paste your SMS, WhatsApp message or job offer here..."
        ></textarea>

        <div class="checker-bottom">
            <span>Keep your PINs and passwords private.</span>
            <button type="button" id="checkButton">
                Analyse Message →
            </button>
        </div>

        <div id="result" class="result"></div>
    </div>

</section>

<!-- LINK ANALYSIS -->
<section class="checker-section" id="link-checker">

    <div class="section-heading">
        <span class="eyebrow">WEBSITE SECURITY CHECK</span>
        <h2>Is this website suspicious?</h2>
        <p>Enter a website address to check for common warning signs.</p>
    </div>

    <div class="checker-card">

        <label for="websiteUrl">WEBSITE ADDRESS</label>

        <input
            type="text"
            id="websiteUrl"
            placeholder="https://example.com"
        >

        <div class="checker-bottom">
            <span>Never enter passwords or private information.</span>
            <button type="button" id="checkLinkButton">
                Analyse Link →
            </button>
        </div>

        <div id="linkResult" class="result"></div>

    </div>

</section>



        <section class="info-section" id="how-it-works">
            <div class="section-heading">
                <span class="eyebrow">SIMPLE. SMART. SAFER.</span>
                <h2>How it works</h2>
                <p>Three simple steps towards safer decisions online.</p>
            </div>

            <div class="feature-grid">
                <article class="feature-card">
                    <span class="feature-number">01</span>
                    <h3>Paste your message</h3>
                    <p>Copy a suspicious message and paste it into our checker.</p>
                </article>

                <article class="feature-card">
                    <span class="feature-number">02</span>
                    <h3>Analyse the warning signs</h3>
                    <p>Our detection system looks for known suspicious patterns.</p>
                </article>

                <article class="feature-card">
                    <span class="feature-number">03</span>
                    <h3>Make an informed decision</h3>
                    <p>Understand the risks and learn what steps to take next.</p>
                </article>
            </div>
        </section>
<!-- COMMUNITY REPORTS -->

<!-- COMMUNITY REPORTS -->
<section class="community-section" id="reports">

    <div class="section-heading">
        <span class="eyebrow">STRONGER TOGETHER</span>
        <h2>Protect the Community</h2>
        <p>Share suspicious activity to help others recognise potential scams.</p>
    </div>
   <?php
$reportMessages = [
    "success" => [
        "title" => "Report submitted successfully!",
        "message" => "Your report has been received and is awaiting review.",
        "class" => "report-success-message"
    ],
    "invalid" => [
        "title" => "Invalid submission",
        "message" => "Please refresh the page and try again.",
        "class" => "report-error-message"
    ],
    "required" => [
        "title" => "Missing information",
        "message" => "Please complete all required fields and confirm consent.",
        "class" => "report-error-message"
    ],
    "category" => [
        "title" => "Invalid category",
        "message" => "Please select a valid report category.",
        "class" => "report-error-message"
    ],
    "length" => [
        "title" => "Submission too long",
        "message" => "Please shorten your report and try again.",
        "class" => "report-error-message"
    ],
    "server" => [
        "title" => "Submission unsuccessful",
        "message" => "We could not process your report. Please try again later.",
        "class" => "report-error-message"
    ]
];

$reportStatus = $_GET["report"] ?? "";
?>

<?php if (isset($reportMessages[$reportStatus])): ?>

    <div class="<?= htmlspecialchars($reportMessages[$reportStatus]["class"], ENT_QUOTES, "UTF-8") ?>">
        <strong><?= htmlspecialchars($reportMessages[$reportStatus]["title"], ENT_QUOTES, "UTF-8") ?></strong>
        <p><?= htmlspecialchars($reportMessages[$reportStatus]["message"], ENT_QUOTES, "UTF-8") ?></p>
    </div>

<?php endif; ?>

    <div class="report-container">

        <div class="report-intro">
            <h3>Submit a Scam Report</h3>
            <p>Seen a suspicious message, phone number or online offer? Share the details below.</p>

            <div class="report-note">
                <strong>Community safety notice</strong>
                <p>Reports will need moderation before being displayed publicly. Do not include passwords, PINs, OTPs or private personal information.</p>
            </div>
        </div>

        <form class="report-form" id="communityReportForm" action="report.php" method="POST">
            <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['report_csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <label for="reportType">What are you reporting?</label>
            <select id="reportType" name="report_type" required>
                <option value="">Select report category</option>
                <option value="M-PESA Scam">M-PESA Scam</option>
                <option value="Fake Job Offer">Fake Job Offer</option>
                <option value="Suspicious Phone Number">Suspicious Phone Number</option>
                <option value="Suspicious Website">Suspicious Website</option>
                <option value="Online Shopping Scam">Online Shopping Scam</option>
                <option value="Investment Scam">Investment Scam</option>
                <option value="Other">Other</option>
            </select>

            <label for="reportedItem">Suspicious phone number or website (optional)</label>
            <input type="text" id="reportedItem" name="reported_item" placeholder="Enter phone number or website" maxlength="255">

            <label for="reportDescription">Describe what happened</label>
            <textarea id="reportDescription" name="description" rows="5" required maxlength="2000" placeholder="Explain why you think this activity is suspicious..."></textarea>

            <label class="report-consent">
                <input type="checkbox" id="reportConsent" name="report_consent" value="yes" required>
                I confirm that this report is accurate to the best of my knowledge.
            </label>

            <button type="submit" class="primary-button" id="submitReportButton">
                Submit Report →
            </button>

        </form>

    </div>

    <!-- PUBLIC COMMUNITY REPORTS -->
    <div class="public-reports">

        <h3>Community Scam Reports</h3>
        <p>See suspicious activities shared and reviewed by our community.</p>

       <?php if ($communityReports && $communityReports->num_rows > 0): ?>

    <?php while ($report = $communityReports->fetch_assoc()): ?>

        <?php
        $status = $report['status'];

        $statusLabels = [
            'Pending' => 'Pending Review',
            'Approved' => 'Approved',
            'Rejected' => 'Rejected'
        ];

        $statusClasses = [
            'Pending' => 'status-pending',
            'Approved' => 'status-approved',
            'Rejected' => 'status-rejected'
        ];

        $statusLabel = $statusLabels[$status] ?? 'Unknown';
        $statusClass = $statusClasses[$status] ?? '';
        ?>

        <div class="public-report-card">

            <span class="report-category">
                <?= htmlspecialchars($report['report_type'], ENT_QUOTES, 'UTF-8') ?>
            </span>

            <p>
                Community-submitted report. Details are reviewed by our moderation team.
            </p>

            <small>
                <span class="report-status <?= $statusClass ?>">
                    <?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?>
                </span>

                | <?= htmlspecialchars($report['created_at'], ENT_QUOTES, 'UTF-8') ?>
            </small>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No community reports yet. Be the first to contribute.</p>

<?php endif; ?>

    </div>

</section>

    </main>

    <footer>
        <a href="index.php" class="logo">
            <span class="logo-icon">N</span>
            <span>NI <strong>SCAM?</strong></span>
        </a>
        <p>Think before you trust. Check before you act.</p>
        <span>© 2026 NI SCAM? All rights reserved.</span>
    </footer>

    <script src="../assets/js/script.js"></script>
</body>
</html>
