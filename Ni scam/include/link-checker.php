
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Link Checker | NI SCAM?</title>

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
            <a href="index.php#checker">Check Message</a>
            <a href="link-checker.php">Link Checker</a>
            <a href="index.php#how-it-works">How It Works</a>
            <a href="index.php#reports">Community Reports</a>
        </div>
    </nav>

    <main class="checker-page">
        <section class="checker-section">

            <div class="section-heading">
                <span class="eyebrow">LINK SECURITY ANALYSIS</span>

                <h1>Check a Suspicious Link</h1>

                <p>
                    Paste a website address below to identify
                    common warning signs before visiting it.
                </p>
            </div>

            <div class="checker-card">

                <label for="websiteLink">Website URL</label>

                <input
                    type="text"
                    id="websiteLink"
                    placeholder="https://example.com"
                    autocomplete="off"
                >

                <button type="button" id="checkLinkButton">
                    Analyse Website Link →
                </button>

                <div id="linkResult"></div>

            </div>

            <p class="safety-disclaimer">
                This tool checks common URL warning signs.
                It cannot guarantee that a website is safe or malicious.
            </p>

        </section>
    </main>

    <script src="../assets/js/script.js"></script>
</body>
</html>
