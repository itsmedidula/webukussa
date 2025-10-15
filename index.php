<?php require "connection.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="google-site-verification" content="vrW08ej2UoibQNeu-JSk6WQym0TMm9fkVj8qX9yRcvk" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title>Home - Ukussa</title>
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
        max-width: 1400px;
        margin: 0 auto;
        position: relative;
    }

    .welcome-section {
        text-align: center;
        margin-bottom: 40px;
        padding: 0 20px;
    }

    .welcome-title {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #00b4b4 0%, #079cff 50%, #00b4b4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        background-size: 200% 200%;
        animation: gradientShift 4s ease-in-out infinite;
        margin-bottom: 15px;
        text-shadow: 0 0 30px rgba(0, 180, 180, 0.3);
    }

    @keyframes gradientShift {

        0%,
        100% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }
    }

    .welcome-subtitle {
        font-size: 1.2rem;
        opacity: 0.8;
        font-weight: 400;
        color: rgba(255, 255, 255, 0.9);
        max-width: 700px;
        margin: 0 auto 25px;
        line-height: 1.6;
    }

    .section-title {
        font-size: 1.8rem;
        margin: 30px 0 25px;
        font-weight: 600;
        display: flex;
        align-items: center;
        color: white;
        position: relative;
        padding-bottom: 15px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100px;
        height: 3px;
        background: linear-gradient(90deg, #00b4b4, #079cff);
        border-radius: 3px;
    }

    /* Category Pills */
    .category-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px 0;
        justify-content: center;
    }

    .category-pill {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(20px);
        color: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(0, 180, 180, 0.2);
        border-radius: 50px;
        padding: 10px 25px;
        font-size: 1rem;
        font-weight: 500;
        white-space: nowrap;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    .category-pill::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(0, 180, 180, 0.2), rgba(7, 156, 255, 0.2));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .category-pill:hover,
    .category-pill.active {
        background: rgba(255, 255, 255, 0.12);
        color: white;
        transform: translateY(-3px);
        /* box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.3),
            0 0 30px rgba(0, 180, 180, 0.2);
        border-color: rgba(0, 180, 180, 0.4); */
    }

    .category-pill:hover::before,
    .category-pill.active::before {
        opacity: 1;
    }

    /* Video Cards */
    .video-card {
        position: relative;
        /*margin-bottom: 30px;*/
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(0, 180, 180, 0.2);
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(20px);
    }

    .video-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(180deg, #00b4b4, #079cff);
        transform: scaleY(0);
        transform-origin: bottom;
        transition: transform 0.3s ease;
    }

    .video-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow:
            0 25px 50px rgba(0, 0, 0, 0.4),
            0 0 40px rgba(0, 180, 180, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        border-color: rgba(0, 180, 180, 0.5);
        background: rgba(255, 255, 255, 0.12);
    }

    .video-card:hover::before {
        transform: scaleY(1);
    }

    .video-thumbnail {
        position: relative;
        width: 100%;
        height: 180px;
        padding-bottom: 56.25%;
        overflow: hidden;
    }

    .video-thumbnail img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .video-card:hover .video-thumbnail img {
        transform: scale(1.05);
    }

    .video-id {
        background: linear-gradient(135deg, rgba(0, 180, 180, 0.2), rgba(7, 156, 255, 0.2));
        color: #00b4b4;
        padding: 0.4rem 0.8rem;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid rgba(0, 180, 180, 0.3);
        position: absolute;
        top: 0.75rem;
        right: 1rem;
        z-index: 2;
    }

    .video-name {
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        position: absolute;
        top: 0.75rem;
        right: 6rem;
        z-index: 2;
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .play-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0.8);
        width: 65px;
        height: 65px;
        background: linear-gradient(135deg, #00b4b4, #079cff);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 3;
        box-shadow: 0 5px 20px rgba(0, 180, 180, 0.5);
    }

    .play-icon i {
        color: white;
        font-size: 1.8rem;
        margin-left: 5px;
    }

    .video-card:hover .play-icon {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }

    .category-tag {
        position: absolute;
        top: 15px;
        left: 15px;
        background: linear-gradient(135deg, #00b4b4, #079cff);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        z-index: 2;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 180, 180, 0.3);
    }

    .video-info {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .video-title {
        color: white;
        font-size: 1rem;
        margin: 0 0 12px 0;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-height: 1.4;
        flex-grow: 1;
    }

    .video-meta {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .video-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Load More Button */
    .load-more-container {
        text-align: center;
        margin: 40px 0;
    }

    .load-more-btn {
        background: linear-gradient(135deg, #00b4b4 0%, #008f8f 100%);
        color: white;
        border: none;
        padding: 15px 40px;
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
    }

    .load-more-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 180, 180, 0.3);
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

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .video-card {
        animation: fadeInUp 0.6s ease forwards;
    }

    .video-card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .video-card:nth-child(2) {
        animation-delay: 0.2s;
    }

    .video-card:nth-child(3) {
        animation-delay: 0.3s;
    }

    .video-card:nth-child(4) {
        animation-delay: 0.4s;
    }

    .video-card:nth-child(5) {
        animation-delay: 0.5s;
    }

    .video-card:nth-child(6) {
        animation-delay: 0.6s;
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

        .welcome-title {
            font-size: 2.5rem;
        }

        .navbar-brand {
            font-size: 2.2rem;
        }

        .video-id {
            top: 0.5rem;
            right: 0.75rem;
            font-size: 0.7rem;
            padding: 0.3rem 0.6rem;
        }

        .video-name {
            top: 0.5rem;
            left: 0.8rem;
            font-size: 0.7rem;
            padding: 0.3rem 0.6rem;
            max-width: 100px;
        }
    }

    @media (max-width: 768px) {
        .main-content {
            padding: 20px 15px;
        }

        .welcome-title {
            font-size: 2rem;
        }

        .welcome-subtitle {
            font-size: 1rem;
        }

        .section-title {
            font-size: 1.5rem;
        }

        .category-pills {
            gap: 8px;
        }

        .category-pill {
            padding: 8px 20px;
            font-size: 0.9rem;
        }

        .video-info {
            padding: 15px;
        }

        .video-title {
            font-size: 0.8rem;
        }

        .footer-links {
            flex-direction: column;
            gap: 15px;
        }

        .footer-link {
            justify-content: center;
        }

        .video-id {
            top: 0.5rem;
            right: 0.75rem;
            font-size: 0.7rem;
            padding: 0.3rem 0.6rem;
        }

        .video-name {
            top: 0.5rem;
            left: 0.8rem;
            font-size: 0.7rem;
            padding: 0.3rem 0.6rem;
            max-width: 100px;
        }
    }

    @media (max-width: 480px) {
        .main-content {
            padding: 15px 10px;
        }

        .welcome-title {
            font-size: 1.8rem;
        }

        .navbar-brand {
            font-size: 2rem;
        }

        .search-form {
            margin: 10px 15px;
        }

        .search-form .form-control {
            padding: 12px 20px;
            font-size: 0.9rem;
        }

        /* Make category pills horizontally scrollable on mobile */
        .category-pills {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding: 15px 0;
            justify-content: flex-start;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            /* For Firefox */
        }

        .category-pills::-webkit-scrollbar {
            display: none;
            /* For Chrome, Safari, and Opera */
        }

        .category-pill {
            flex: 0 0 auto;
            margin-right: 10px;
        }

        .video-id,
        .category-tag {
            font-size: 0.8rem;
            padding: 4px 10px;
        }

        .video-meta {
            font-size: 0.8rem;
        }

        .load-more-btn {
            padding: 12px 30px;
            font-size: 1rem;
        }

        .social-icons {
            gap: 15px;
        }

        .social-icon {
            width: 45px;
            height: 45px;
            font-size: 1rem;
        }

        .video-id {
            top: 0.4rem;
            right: 0.5rem;
            font-size: 0.65rem;
            padding: 0.25rem 0.5rem;
        }

        .video-name {
            top: 0.4rem;
            left: 0.8rem;
            font-size: 0.65rem;
            padding: 0.25rem 0.5rem;
            max-width: 80px;
        }
    }

    @media (max-width: 320px) {
        .main-content {
            padding: 10px;
        }

        .welcome-title {
            font-size: 1.5rem;
        }

        .video-id,
        .category-tag {
            font-size: 0.7rem;
            padding: 3px 8px;
        }

        .video-meta {
            font-size: 0.75rem;
        }

        .load-more-btn {
            padding: 10px 25px;
            font-size: 0.9rem;
        }

        .social-icon {
            width: 40px;
            height: 40px;
        }

        .video-id {
            top: 0.3rem;
            right: 0.4rem;
            font-size: 0.6rem;
            padding: 0.2rem 0.4rem;
        }

        .video-name {
            top: 0.3rem;
            left: 0.8rem;
            font-size: 0.6rem;
            padding: 0.2rem 0.4rem;
            max-width: 60px;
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


    // Ad functionality with click handling
    let adOpened = false;
    let adTimer = null;

    // Function to open ad
    function openAd() {
        if (adOpened) return;

        adOpened = true;

        // Open the first ad
        const adLinks = [
            "https://otieu.com/4/8940318",
            "https://otieu.com/4/9165231"
        ];

        window.open(adLinks[0], "_blank", "noopener,noreferrer");

        // Enable body clicks after ad opens
        document.body.classList.remove("disabled");
        document.getElementById("overlay").classList.add("hidden");

        // Set timer to disable body clicks after 60 seconds
        if (adTimer) clearTimeout(adTimer);
        adTimer = setTimeout(() => {
            document.body.classList.add("disabled");
            document.getElementById("overlay").classList.remove("hidden");
            adOpened = false;
        }, 60000); // 60 seconds
    }

    // Handle document click
    document.addEventListener("click", function(e) {
        // If body is disabled, open ad on first click
        if (document.body.classList.contains("disabled")) {
            e.preventDefault();
            e.stopPropagation();
            openAd();
        }
    });

    // Initialize page with body disabled
    document.addEventListener("DOMContentLoaded", () => {
        document.body.classList.add("disabled", "allow-scroll");
    });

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
    </script>
    <script src="script.js"></script>

</head>

<body class="disabled allow-scroll">

    <div id="overlay"></div>

    <?php require "header.php"; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">

            <!-- Top Categories Pills -->
            <div class="category-pills">
                <a href="index.php" class="category-pill">All</a>
                <?php
                $category_rs = Database::search("SELECT * FROM `category`");
                $category_num = $category_rs->num_rows;

                for ($z = 0; $z < $category_num; $z++) {
                    $category_data = $category_rs->fetch_assoc();
                ?>
                <a href="<?php echo "category.php?id=" . ($category_data['c_id']); ?>"
                    class="category-pill"><?php echo $category_data["c_name"]; ?></a>
                <?php
                }
                ?>
            </div>

            <h2 class="section-title">Most Popular Videos</h2>

            <div class="row g-4 mt-2" id="video-grid">
                <?php
                $video_rs = Database::search("SELECT * FROM `video_data` 
                INNER JOIN `category` ON video_data.category_id=category.c_id   
                ORDER BY `date` DESC LIMIT 20");
                $video_num = $video_rs->num_rows;

                for ($z = 0; $z < $video_num; $z++) {
                    $video_data = $video_rs->fetch_assoc();
                ?>
                <!-- Video Card -->
               <div class="col-12 mb-4">
                    <a href="<?php echo "watch.php?id=" . ($video_data['id']); ?>" class="video-card"
                        style="text-decoration: none;" onclick="views('<?php echo $video_data['id']; ?>')">
                        <div class="video-thumbnail">
                            <img src="<?php echo $video_data["image"]; ?>" alt="Video thumbnail">
                            <div class="play-icon">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <span class="category-tag"><?php echo $video_data["c_name"]; ?></span>
                        <div class="video-info">
                            <h3 class="video-title"><?php echo $video_data["video_name"]; ?></h3>
                            <div class="video-meta">
                                <span><i class="fas fa-thumbs-up"></i> <?php echo $video_data["like"]; ?>%</span>
                                <span><i class="fas fa-eye"></i> <?php echo $video_data["views"]; ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php
                }
                ?>
            </div>

            <div class="load-more-container">
                <button class="load-more-btn" id="load-more">
                    <i class="fas fa-sync-alt"></i> Load More Videos
                </button>
            </div>
        </div>
    </div>

    <?php require "footer.php"; ?>

</body>

</html>