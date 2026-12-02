alert("NI SCAM JavaScript is connected!");

/* =========================================
   NI SCAM? - SCAM DETECTION ENGINE
========================================= */

const scamPatterns = [
    {
        name: "M-PESA reversal trick",
        description: "This message may be claiming that money was sent to you by mistake.",
        phrases: [
            "sent money by mistake",
            "nimekutumia pesa kimakosa",
            "nimerudisha pesa kimakosa",
            "rudisha pesa",
            "reverse the transaction"
        ],
        score: 30
    },
   {
    name: "PIN or OTP theft attempt",
    description: "Legitimate services should never ask you to reveal your PIN or OTP. Messages threatening to block your account may also be fraudulent.",
    phrases: [
        "send your pin",
        "share your pin",
        "mpesa pin",
        "bank pin",
        "weka pin yako",
        "send your otp",
        "share your otp",
        "enter your otp",
        "give me your otp",
        "verification code",
        "account has been blocked",
        "account will be blocked",
        "restore access",
        "immediately"
    ],
    score: 40
},
    {
        name: "OTP theft attempt",
        description: "Someone may be trying to obtain your private verification code.",
        phrases: [
            "send otp",
            "share your otp",
            "verification code",
            "one time password",
            "nitumie code",
            "nitumie otp"
        ],
        score: 40
    },
    {
        name: "Fake employment offer",
        description: "The offer may require payment before you can receive a job.",
        phrases: [
            "registration fee",
            "job application fee",
            "pay to get a job",
            "lipa registration",
            "lipa kwanza",
            "employment fee"
        ],
        score: 30
    },
    {
        name: "Fake Fuliza or loan offer",
        description: "This message may be promising an unusual loan or Fuliza limit increase.",
        phrases: [
            "increase your fuliza limit",
            "fuliza limit boost",
            "guaranteed loan approval",
            "ongeza fuliza",
            "loan limit increase"
        ],
        score: 25
    },
    {
        name: "Fake prize or competition",
        description: "You may be told that you won a prize in a competition you never entered.",
        phrases: [
            "you have won",
            "claim your prize",
            "congratulations winner",
            "umeshinda zawadi",
            "umebahatika kushinda",
            "claim your reward"
        ],
        score: 25
    },
    {
        name: "Impersonation attempt",
        description: "A message may be pretending to represent a trusted organisation.",
        phrases: [
            "safaricom customer care",
            "kra officer",
            "police officer",
            "bank security department",
            "your account will be blocked",
            "akaunti yako itafungwa"
        ],
        score: 25
    },
    {
        name: "Suspicious shortened link",
        description: "Shortened links can hide the actual website destination.",
        phrases: [
            "bit.ly/",
            "tinyurl.com/",
            "t.co/",
            "cutt.ly/",
            "shorturl.at/"
        ],
        score: 20
    },
    {
        name: "Guaranteed investment returns",
        description: "Guaranteed or unusually high returns are a common investment warning sign.",
        phrases: [
            "double your money",
            "guaranteed returns",
            "100% profit",
            "earn money instantly",
            "ongeza pesa mara mbili",
            "pata faida ya uhakika"
        ],
        score: 30
    },
    {
        name: "Urgent payment pressure",
        description: "Scammers may pressure people to make payments quickly without checking.",
        phrases: [
            "pay immediately",
            "urgent payment",
            "act now or lose",
            "lipa haraka",
            "tuma pesa sasa hivi"
        ],
        score: 15
    },
    {
        name: "Suspicious account verification",
        description: "Unexpected account verification requests may be attempts to steal account information.",
        phrases: [
            "verify your account",
            "click to verify",
            "confirm your details",
            "thibitisha akaunti yako",
            "update your account details"
        ],
        score: 20
    },
    {
        name: "Advance payment request",
        description: "An unexpected request for advance payment deserves careful verification.",
        phrases: [
            "pay processing fee",
            "send money to unlock",
            "activation fee",
            "lipa ada ya kufungua",
            "send deposit first"
        ],
        score: 25
    },
    {
        name: "Suspicious website link",
    description: "A link using unusual or misleading wording may lead to a fake website.",
    phrases: [
        "free money link",
        "claim here",
        "click this link now",
        "bonus link",
        "bonyeza hapa upate pesa"
    ],
    score: 20
},
{
    name: "Investment promotion",
    description: "Be cautious of unsolicited investment promotions promising daily earnings.",
    phrases: [
        "invest and earn daily",
        "earn daily interest",
        "daily interest",
        "invest & earn",
        "guaranteed daily income"
    ],
    score: 30
},
{
    name: "Unfamiliar shortened link",
    description: "This shortened or unfamiliar link hides the website's full destination. Verify it independently.",
    phrases: [
        "saf.cx/",
        "bit.ly/",
        "tinyurl.com/",
        "cutt.ly/"
    ],
    score: 25
}
];


/* =========================================
   ANALYSE MESSAGE
========================================= */

function analyseMessage(message) {

    const text = message.toLowerCase();

    let totalScore = 0;
    const warnings = [];

    scamPatterns.forEach(pattern => {

        const matchedPhrases = pattern.phrases.filter(phrase =>
            text.includes(phrase.toLowerCase())
        );

        if (matchedPhrases.length > 0) {

            totalScore += pattern.score;

            warnings.push({
                name: pattern.name,
                description: pattern.description,
                matched: matchedPhrases
            });

        }

    });

    // Check for web links
    const hasLink = /https?:\/\/|www\./i.test(message);

    if (hasLink && !warnings.some(w => w.name === "Suspicious shortened link" ||
        w.name === "Suspicious website link")) {

        warnings.push({
            name: "Contains a website link",
            description: "Check the website address carefully before opening it.",
            matched: ["Website link detected"]
        });

        totalScore += 10;
    }

    totalScore = Math.min(totalScore, 100);

    let level;
    let color;

    if (totalScore >= 60) {
        level = "High Risk";
        color = "high";
    } else if (totalScore >= 25) {
        level = "Suspicious";
        color = "medium";
    } else {
        level = "Low Risk";
        color = "low";
    }

    return {
        score: totalScore,
        level: level,
        color: color,
        warnings: warnings
    };

}


/* =========================================
   DISPLAY RESULTS
========================================= */

const checkButton = document.getElementById("checkButton");

if (checkButton) {
    
    checkButton.addEventListener("click", function() {

        const message = document.getElementById("message").value.trim();

        const resultBox = document.getElementById("result");

        if (message.length === 0) {
            resultBox.style.display = "block";
            resultBox.innerHTML = "<strong>Please paste a message first.</strong>";
            return;
        }

        const result = analyseMessage(message);
      
        let warningHTML = "";

        if (result.warnings.length > 0) {

            warningHTML = result.warnings.map(warning => `
                <div class="warning-item">
                    <h4>⚠ ${warning.name}</h4>
                    <p>${warning.description}</p>
                    <small>Matched: ${warning.matched.map(escapeHTML).join(", ")}</small>
                </div>
            `).join("");

        } else {

            warningHTML = `
                <p>No known warning patterns were detected.</p>
            `;

        }

        resultBox.style.display = "block";

        resultBox.innerHTML = `
            <div class="risk-result ${result.color}">
                <h3>${result.level}</h3>
                <div class="risk-score">${result.score}<small>/100</small></div>
                <p>Risk assessment based on detected warning signs.</p>
            </div>

            <h3 class="warning-title">Analysis results</h3>

            ${warningHTML}

            <p class="safety-disclaimer">
                Important: This is an automated pattern-based assessment.
                A low score does not prove that a message is safe.
                Verify suspicious requests through official channels.
            </p>
        `;

        resultBox.scrollIntoView({
            behavior: "smooth",
            block: "nearest"
        });

    });

}


/* =========================================
   SAFE TEXT DISPLAY
========================================= */

function escapeHTML(value) {
    return value.replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}



/* =========================================
   WEBSITE LINK CHECKER
========================================= */

function initializeLinkChecker() {

    const button = document.getElementById("checkLinkButton");
    const input = document.getElementById("websiteUrl");
    const resultBox = document.getElementById("linkResult");

    if (!button || !input || !resultBox) {
        console.error("Link Analysis: Required HTML elements not found.");
        return;
    }

    button.addEventListener("click", function () {

        const rawLink = input.value.trim();

resultBox.innerHTML = "";
resultBox.style.display = "block";

        if (!rawLink) {
            resultBox.textContent = "Please enter a website link.";
            return;
        }

        let url;

        try {
            url = new URL(
                /^https?:\/\//i.test(rawLink)
                    ? rawLink
                    : "https://" + rawLink
            );

            if (!url.hostname.includes(".")) {
                throw new Error("Invalid address");
            }

        } catch (error) {
            resultBox.textContent = "Please enter a valid website address.";
            return;
        }

        const hostname = url.hostname.toLowerCase();
        let score = 0;
        const warnings = [];

        if (url.protocol === "http:") {
            score += 15;
            warnings.push("This website uses HTTP instead of HTTPS.");
        }

        if (hostname.includes("xn--")) {
            score += 30;
            warnings.push("This domain uses encoded characters.");
        }

        if (url.username || url.password) {
            score += 25;
            warnings.push("The link contains unusual login information.");
        }

        if (/^(\d{1,3}\.){3}\d{1,3}$/.test(hostname)) {
            score += 20;
            warnings.push("The website uses an IP address.");
        }

        score = Math.min(score, 100);

        let riskLevel = "Low Risk";
        let riskClass = "low";

        if (score >= 60) {
            riskLevel = "High Risk";
            riskClass = "high";
        } else if (score >= 25) {
            riskLevel = "Suspicious";
            riskClass = "medium";
        }

        const result = document.createElement("div");
        result.className = "risk-result " + riskClass;

        result.innerHTML = "";

        const heading = document.createElement("h3");
        heading.textContent = riskLevel;

        const scoreText = document.createElement("p");
        scoreText.textContent = "Risk score: " + score + "/100";

        const domainText = document.createElement("p");
        domainText.textContent = "Website: " + hostname;

        result.append(heading, scoreText, domainText);

        const warningHeading = document.createElement("h4");
        warningHeading.textContent = "Analysis results";
        result.appendChild(warningHeading);

        if (warnings.length === 0) {
            const message = document.createElement("p");
            message.textContent = "No common URL warning signs were detected.";
            result.appendChild(message);
        } else {
            warnings.forEach(function (warning) {
                const item = document.createElement("p");
                item.textContent = "⚠ " + warning;
                result.appendChild(item);
            });
        }

        const disclaimer = document.createElement("p");
        disclaimer.className = "safety-disclaimer";
        disclaimer.textContent =
            "This is an automated URL assessment, not a live security scan. A low score does not prove a website is safe.";

        result.appendChild(disclaimer);
        resultBox.appendChild(result);
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeLinkChecker);
} else {
    initializeLinkChecker();
}
// Prevent duplicate Community Reports submissions.
const communityReportForm = document.getElementById("communityReportForm");

if (communityReportForm) {
    communityReportForm.addEventListener("submit", function () {
        const submitButton = document.getElementById("submitReportButton");

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = "Submitting...";
        }
    });
}