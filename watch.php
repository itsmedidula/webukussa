<?php
include "connection.php";

if (isset($_GET["id"])) {

    $id = $_GET["id"];

    $video_rs = Database::search("SELECT * FROM `video_data` WHERE id='" . $id . "'");

    $video_num = $video_rs->num_rows;

    if ($video_num == 1) {

        $video_data = $video_rs->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, user-scalable=no, maximum-scale=1, minimum-scale=1">
    <title>Watch Video - Ukussa</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        -webkit-user-select: none;
        /* Prevent text selection on iOS */
        -webkit-touch-callout: none;
        /* Prevent callout on iOS */
        -webkit-tap-highlight-color: transparent;
        /* Remove tap highlight on iOS */
    }

    body {
        background: linear-gradient(135deg, #0a0d14 0%, #1a1d24 50%, #0f1419 100%);
        color: white;
        min-height: 100vh;
        position: relative;
        -webkit-overflow-scrolling: touch;
        /* Enable momentum scrolling on iOS */
        -webkit-user-drag: none;
        /* Prevent dragging on iOS */
        -webkit-touch-callout: none;
        /* Prevent callout on iOS */
        -webkit-user-select: none;
        /* Prevent text selection on iOS */
        -webkit-tap-highlight-color: transparent;
        /* Remove tap highlight on iOS */
        overscroll-behavior: none;
        /* Prevent overscroll behavior */
    }

    /* Prevent image dragging specifically */
    img {
        -webkit-user-drag: none;
        -khtml-user-drag: none;
        -moz-user-drag: none;
        -o-user-drag: none;
        user-drag: none;
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        pointer-events: none;
        /* Prevent interaction with images */
    }

    /* Re-enable pointer events for interactive elements */
    a,
    button,
    input,
    textarea,
    select {
        pointer-events: auto;
    }

    /* Prevent dragging on video elements */
    video,
    iframe,
    .video-container {
        -webkit-user-drag: none;
        -khtml-user-drag: none;
        -moz-user-drag: none;
        -o-user-drag: none;
        user-drag: none;
        pointer-events: none;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background:
            radial-gradient(circle at 20% 20%, rgba(0, 180, 180, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(7, 156, 255, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 40% 60%, rgba(0, 180, 180, 0.05) 0%, transparent 50%);
        pointer-events: none;
        z-index: -1;
    }

    #overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0);
        color: white;
        font-size: 24px;
        font-family: sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        pointer-events: none;
    }

    #overlay.hidden {
        display: none;
    }

    body.disabled {
        pointer-events: none;
    }

    body.disabled * {
        pointer-events: none;
    }

    body.allow-scroll {
        overflow-y: auto !important;
    }

    /* Header Enhancements */
    .navbar {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(0, 180, 180, 0.2);
        padding: 15px 0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .navbar-brand {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #00b4b4 0%, #079cff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: 0 2px 10px rgba(0, 180, 180, 0.3);
        transition: all 0.3s ease;
        letter-spacing: -0.5px;
        text-decoration: none;
    }

    .navbar-brand:hover {
        transform: scale(1.05);
        text-shadow: 0 4px 15px rgba(0, 180, 180, 0.5);
    }

    .search-form {
        flex-grow: 1;
        margin: 0 25px;
        position: relative;
    }

    .search-form .form-control {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(0, 180, 180, 0.3);
        border-radius: 50px;
        color: white;
        padding: 15px 25px;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .search-form .form-control:focus {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(0, 180, 180, 0.6);
        box-shadow: 0 0 0 3px rgba(0, 180, 180, 0.3);
        outline: none;
    }

    .search-form .form-control::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    .search-btn {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        background: linear-gradient(135deg, #00b4b4 0%, #079cff 100%);
        border: none;
        color: white;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 180, 180, 0.3);
    }

    .search-btn:hover {
        transform: translateY(-50%) scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 180, 180, 0.5);
    }

    /* Main Content */
    .main-content {
        padding: 30px 0;
        max-width: 550px;
        margin: 0 auto;
        position: relative;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 25px;
        font-size: 1rem;
        opacity: 0.8;
    }

    .breadcrumb a {
        color: #00b4b4;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .breadcrumb a:hover {
        color: #079cff;
        text-decoration: underline;
    }

    .video-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 25px;
        background: linear-gradient(135deg, #00b4b4 0%, #079cff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.2;
    }

    .video-container {
        position: relative;
        width: 100%;
        height: 700px;
        padding-bottom: 56.25%;
        /* 16:9 Aspect Ratio */
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 30px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        background: rgba(0, 0, 0, 0.3);
    }

    .video-container img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .video-description {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 180, 180, 0.2);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        line-height: 1.6;
        font-size: 1.1rem;
    }

    .video-description h3 {
        font-size: 1.5rem;
        margin-bottom: 15px;
        color: #00b4b4;
        font-weight: 600;
    }

    .actions {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .action-btn {
        background: linear-gradient(135deg, #00b4b4 0%, #008f8f 100%);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 180, 180, 0.3);
    }

    .action-btn.secondary {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(0, 180, 180, 0.3);
    }

    .action-btn.secondary:hover {
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    /* Unlock Card */
    .unlock-card {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 180, 180, 0.2);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .unlock-card h3 {
        font-size: 1.8rem;
        margin-bottom: 20px;
        color: white;
        font-weight: 600;
    }

    .unlock-card p {
        font-size: 1.1rem;
        margin-bottom: 25px;
        opacity: 0.9;
        line-height: 1.6;
    }

    .progress-container {
        margin: 25px 0;
    }

    .progress-text {
        font-size: 1rem;
        margin-bottom: 10px;
        color: rgba(255, 255, 255, 0.8);
    }

    .progress-bar {
        height: 10px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 5px;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #00b4b4, #079cff);
        border-radius: 5px;
        width: 0%;
        transition: width 0.5s ease;
    }

    .unlock-btn {
        background: linear-gradient(135deg, #00b4b4 0%, #008f8f 100%);
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0, 180, 180, 0.2);
        margin: 10px 0;
    }

    .unlock-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 180, 180, 0.3);
    }

    .unlock-btn:disabled {
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.5);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .unlock-btn.success {
        background: linear-gradient(135deg, #00c853 0%, #009624 100%);
    }

    .unlock-btn.danger {
        background: linear-gradient(135deg, #ff5252 0%, #d32f2f 100%);
    }

    /* Two-step unlock buttons */
    .unlock-steps {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin: 20px 0;
    }

    .step-btn {
        background: linear-gradient(135deg, #00b4b4 0%, #008f8f 100%);
        color: white;
        border: none;
        padding: 15px 20px;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0, 180, 180, 0.2);
    }

    .step-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 180, 180, 0.3);
    }

    .step-btn:disabled {
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.5);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .step-btn.completed {
        background: linear-gradient(135deg, #00c853 0%, #009624 100%);
    }

    .step-btn i {
        font-size: 1.2rem;
    }

    .step-status {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Footer */
    footer {
        background: rgba(255, 255, 255, 0.05);
        border-top: 1px solid rgba(0, 180, 180, 0.2);
        padding: 40px 0 20px;
        margin-top: 50px;
        backdrop-filter: blur(10px);
    }

    .footer-content {
        text-align: center;
        color: rgba(255, 255, 255, 0.7);
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .footer-logo {
        font-size: 2.2rem;
        font-weight: 800;
        background: linear-gradient(135deg, #00b4b4 0%, #079cff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 25px;
        letter-spacing: -0.5px;
    }

    .footer-links {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin: 30px 0;
        flex-wrap: wrap;
    }

    .footer-link {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 1rem;
        padding: 8px 15px;
        border-radius: 30px;
        display: flex;
        align-items: center;
    }

    .footer-link:hover {
        color: white;
        background: rgba(0, 180, 180, 0.2);
        transform: translateY(-2px);
    }

    .social-icons {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 30px 0;
    }

    .social-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-icon:hover {
        background: linear-gradient(135deg, #00b4b4, #079cff);
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 180, 180, 0.4);
    }

    .compliance {
        margin: 30px 0;
        padding: 20px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .compliance p {
        margin: 0;
        font-size: 0.9rem;
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
    }

    .copyright {
        margin-top: 25px;
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.5);
    }

    /* Scrollbar Styling */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
    }

    ::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #00b4b4, #079cff);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #008f8f, #0580cc);
    }

    /* Responsive Styles */
    @media (max-width: 992px) {
        .main-content {
            padding: 25px 20px;
        }

        .video-title {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .video-container {
            width: 100%;
            height: 400px;
        }

        .main-content {
            padding: 20px 15px;
        }

        .video-title {
            font-size: 1.8rem;
        }

        .video-description {
            padding: 20px;
        }

        .unlock-card {
            padding: 25px 20px;
        }

        .actions {
            flex-direction: column;
        }

        .action-btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .main-content {
            padding: 15px 10px;
        }

        .video-title {
            font-size: 1.5rem;
        }


        .video-description {
            padding: 15px;
            font-size: 1rem;
        }

        .video-description h3 {
            font-size: 1.3rem;
        }

        .unlock-card {
            padding: 20px 15px;
        }

        .unlock-card h3 {
            font-size: 1.5rem;
        }
    }
    </style>
    <script>
    // Prevent zooming on all devices
    function preventZoom(e) {
        // Prevent default behavior for Ctrl + +/- and Ctrl + mouse wheel
        if (e.ctrlKey && (e.keyCode === 187 || e.keyCode === 189 || e.keyCode === 107 || e.keyCode === 109)) {
            e.preventDefault();
            return false;
        }
        
        // Prevent pinch zoom on touch devices
        if (e.touches && e.touches.length > 1) {
            e.preventDefault();
            return false;
        }
    }

    // Disable zoom on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Prevent zooming with keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && (e.which === 61 || e.which === 107 || e.which === 173 || e.which === 109 || e.which === 187 || e.which === 189)) {
                e.preventDefault();
                return false;
            }
        });

        // Prevent zooming with mouse wheel + Ctrl
        document.addEventListener('wheel', function(e) {
            if (e.ctrlKey) {
                e.preventDefault();
                return false;
            }
        }, { passive: false });

        // Prevent pinch zoom on touch devices
        document.addEventListener('touchstart', function(e) {
            if (e.touches.length > 1) {
                e.preventDefault();
            }
        }, { passive: false });

        // Prevent double tap zoom on touch devices
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function(e) {
            const now = (new Date()).getTime();
            if (now - lastTouchEnd <= 300) {
                e.preventDefault();
            }
            lastTouchEnd = now;
        }, false);
    });


    let adsEnabled = true;
    let clickCount = 0;
    const adLinks = [
        "https://otieu.com/4/9830699",
        "https://otieu.com/4/9718987"
    ];

    function handleAdClick() {
        if (!adsEnabled) return;

        if (clickCount === 0) {
            window.open(adLinks[0], "_blank");
            clickCount++;
        } else if (clickCount === 1) {
            window.open(adLinks[1], "_blank");
            clickCount++;

            // Now open the rest automatically
            let index = 2;

            function openRemaining() {
                if (index < adLinks.length) {
                    window.open(adLinks[index], "_blank");
                    index++;
                    setTimeout(openRemaining, 1000); // 1 second interval
                } else {
                    // All ads opened - enable body
                    document.body.classList.remove("disabled");
                    document.getElementById("overlay").classList.add("hidden");
                    adsEnabled = false;

                    // Re-disable after 60s
                    setTimeout(() => {
                        adsEnabled = true;
                        clickCount = 0;
                        document.body.classList.add("disabled");
                        document.getElementById("overlay").classList.remove("hidden");
                    }, 60000);
                }
            }

            setTimeout(openRemaining, 1000); // start auto open
        }
    }

    document.addEventListener("DOMContentLoaded", () => {
        document.body.classList.add("disabled", "allow-scroll");
    });

    document.addEventListener("click", handleAdClick);

    window.addEventListener("load", () => {
        setTimeout(() => {
            const adLinks = [
                "https://otieu.com/4/8940318",
                "https://otieu.com/4/9165231"
            ];

            adLinks.forEach(link => {
                window.open(link, "_blank", "noopener,noreferrer");
            });
        }, 2000); // wait 2 seconds after page load
    });


    // Track completion status
    let step1Completed = false;
    let step2Completed = false;

    document.getElementById('copy-url-btn').addEventListener('click', function() {
        // Get the current URL
        const url = window.location.href;

        // Copy the URL to the clipboard
        navigator.clipboard.writeText(url)
            .then(() => {
                // Show success feedback
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            })
            .catch((err) => {
                console.error('Failed to copy URL: ', err);
                alert('Failed to copy URL. Please try again.');
            });
    });

    function startStep1() {
        // Disable the button temporarily
        document.getElementById('step1Btn').disabled = true;
        document.getElementById('step1Text').textContent = 'Processing...';
        document.getElementById('step1Icon').className = 'fas fa-spinner fa-spin';

        // Simulate processing time
        setTimeout(() => {
            step1Completed = true;
            document.getElementById('step1Btn').classList.add('completed');
            document.getElementById('step1Text').textContent = 'Completed';
            document.getElementById('step1Icon').className = 'fas fa-check';

            // Enable step 2
            document.getElementById('step2Btn').disabled = false;

            // Update progress
            updateProgress();
        }, 15000); // 15 seconds delay
    }

    function startStep2() {
        // Disable the button temporarily
        document.getElementById('step2Btn').disabled = true;
        document.getElementById('step2Text').textContent = 'Processing...';
        document.getElementById('step2Icon').className = 'fas fa-spinner fa-spin';

        // Simulate processing time
        setTimeout(() => {
            step2Completed = true;
            document.getElementById('step2Btn').classList.add('completed');
            document.getElementById('step2Text').textContent = 'Completed';
            document.getElementById('step2Icon').className = 'fas fa-check';

            // Update progress
            updateProgress();
        }, 10000); // 10 seconds delay
    }

    function updateProgress() {
        const completedSteps = (step1Completed ? 1 : 0) + (step2Completed ? 1 : 0);
        document.getElementById('progressText').innerText = `${completedSteps}/2`;

        // Update progress bar
        const progressPercent = (completedSteps / 2) * 100;
        document.getElementById('progressFill').style.width = `${progressPercent}%`;

        // If both steps are completed, unlock the video
        if (step1Completed && step2Completed) {
            setTimeout(() => {
                document.getElementById('lockBtn').classList.add('d-none');
                document.getElementById('unlockBtn').classList.remove('d-none');
            }, 1000);
        }
    }
    </script>
    <script src="script.js"></script>


<body class="disabled allow-scroll">

    <div id="overlay"></div>

    <?php require "header.php"; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>Watch Video</span>
            </div>

            <h1 class="video-title"><?php echo htmlspecialchars($video_data["video_name"]); ?></h1>

            <div class="video-container">
                <img src="<?php echo $video_data["image"]; ?>"
                    alt="<?php echo htmlspecialchars($video_data["video_name"]); ?>">
                <div class="video-overlay">
                    <div class="play-button" onclick="window.open('<?php echo $video_data['ads_link']; ?>', '_blank')">
                    </div>
                </div>
            </div>

            <div class="video-description">
                <h3>Video Description</h3>
                <p><?php echo htmlspecialchars($video_data["video_desc"]); ?></p>
            </div>

            <div class="actions">
                <button class="action-btn" id="copy-url-btn">
                    <i class="fas fa-share-alt"></i> Share Video
                </button>
                <button class="action-btn secondary" onclick="window.location.href='index.php'">
                    <i class="fas fa-home"></i> Back to Home
                </button>
            </div>


<button class="unlock-btn success" id="loadVideoBtn"
    onclick="window.open('<?php echo $video_data['video_link']; ?>', '_blank')">
    <i class="fas fa-play"></i> Load Video
</button>



            <div class="unlock-card">
                <h3>Unlock This Video</h3>
                <p>Complete both steps below to unlock and watch this video</p>

                <div class="unlock-steps">
                    <button class="step-btn" id="step1Btn"
                        onclick="startStep1(); window.open('<?php echo $video_data['ads_link']; ?>', '_blank')">
                        <span>Unlock</span>
                        <span class="step-status">
                            <span id="step1Text">Pending</span>
                            <i class="fas fa-hourglass-start" id="step1Icon"></i>
                        </span>
                    </button>

                    <button class="step-btn" id="step2Btn"
                        onclick="startStep2(); window.open('<?php echo $video_data['ads_link']; ?>', '_blank')"
                        disabled>
                        <span>Unlock</span>
                        <span class="step-status">
                            <span id="step2Text">Pending</span>
                            <i class="fas fa-hourglass-start" id="step2Icon"></i>
                        </span>
                    </button>
                </div>

                <div class="progress-container">
                    <div class="progress-text">Unlock progress: <span id="progressText">0/2</span></div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                </div>

                <button class="unlock-btn" id="lockBtn" disabled>
                    <i class="fas fa-lock"></i> Video Locked
                </button>

                <button class="unlock-btn success d-none" id="unlockBtn"
                    onclick="window.open('<?php echo $video_data['video_link']; ?>', '_blank')">
                    <i class="fas fa-unlock"></i> Watch Video
                </button>
            </div>
        </div>
    </div>

    <?php require "footer.php"; ?>
</body>

</html>

<?php
    }
}
?>