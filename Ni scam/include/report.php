
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SERVER["HTTP_HOST"]) && $_SERVER["HTTP_HOST"] === "niscam.x10.mx") {
    require_once __DIR__ . "/database.production.php";
} else {
    require_once __DIR__ . "/database.php";
}

// Redirect users to the Community Reports section.
function redirectReportStatus($status) {
    header(
        "Location: index.php?report=" . urlencode($status) . "#reports",
        true,
        303
    );
    exit;
}

// Accept POST requests only.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirectReportStatus("invalid");
}

// Verify CSRF token.
$submittedToken = $_POST["csrf_token"] ?? "";
$sessionToken = $_SESSION["report_csrf_token"] ?? "";

if (
    !is_string($submittedToken) ||
    !is_string($sessionToken) ||
    $sessionToken === "" ||
    !hash_equals($sessionToken, $submittedToken)
) {
    redirectReportStatus("invalid");
}

// Collect submitted information.
$report_type = trim($_POST["report_type"] ?? "");
$reported_item = trim($_POST["reported_item"] ?? "");
$description = trim($_POST["description"] ?? "");
$consent = $_POST["report_consent"] ?? "";

// Allowed report categories.
$allowedTypes = [
    "M-PESA Scam",
    "Fake Job Offer",
    "Suspicious Phone Number",
    "Suspicious Website",
    "Online Shopping Scam",
    "Investment Scam",
    "Other"
];

// Validate required fields.
if (
    $report_type === "" ||
    $description === "" ||
    $consent !== "yes"
) {
    redirectReportStatus("required");
}

// Validate category.
if (!in_array($report_type, $allowedTypes, true)) {
    redirectReportStatus("category");
}

// Validate input lengths.
if (
    strlen($reported_item) > 255 ||
    strlen($description) > 2000
) {
    redirectReportStatus("length");
}

// Insert report using a prepared statement.
$sql = "INSERT INTO scam_reports (report_type, reported_item, description)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $conn->close();
    redirectReportStatus("server");
}

$stmt->bind_param("sss", $report_type, $reported_item, $description);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    redirectReportStatus("success");
}

$stmt->close();
$conn->close();

redirectReportStatus("server");

?>
