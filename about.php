<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect"/>
    <link as="style" href="https://fonts.googleapis.com/css2?display=swap&amp;family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&amp;family=Space+Grotesk%3Awght%40400%3B500%3B700" onload="this.rel='stylesheet'" rel="stylesheet"/>
    <title>SAMP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <style>
        /* Color Variables (converted from Tailwind's --primary-xxx) */
        :root {
            --primary-50: #eef6ff;
            --primary-100: #d9eaff;
            --primary-200: #badfff;
            --primary-300: #8cc6ff;
            --primary-400: #57a5ff;
            --primary-500: #2e7eff;
            --primary-600: #1873dc;
            --primary-700: #1158b3;
            --primary-800: #134991;
            --primary-900: #153f76;
            --primary-950: #0d2749;
        }

        /* Base Styles */
        body {
            font-family: "Space Grotesk", "Noto Sans", sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            color: #1f2937; /* text-gray-900 */
        }

        .body-wrapper {
            position: relative;
            display: flex;
            width: 100%;
            min-height: 100vh;
            flex-direction: column;
            background-color: #ffffff;
            overflow-x: hidden;
            
        }

        .layout-container {
            display: flex;
            height: 100%;
            flex-grow: 1;
            flex-direction: column;
        }

        /* Header */
        

        /* Main Content */
        .main-content {
            display: flex;
            flex: 1;
            justify-content: center;
            padding-top: 5rem; /* Increased from 4rem */
            padding-bottom: 5rem; /* Increased from 4rem */
        }

        .main-layout-container {
            display: flex;
            flex-direction: column;
            width: 80%;
            padding-left:5%;
            /* max-width: 70rem; Increased from 64rem */
        }

        /* Section Spacing */
        .section-spacing {
            padding-left: 0rem; /* Reduced from 1.5rem */
            padding-right: 1.5rem; /* Increased from 1rem */
            padding-top: 2rem; /* Increased from 0.5rem */
            animation: appear linear;
            animation-timeline: view();
            animation-range: entry 0;
        }

        /* Intro Section */
        .intro-header {
            display: flex;
            flex-direction: column; /* Stack vertically on small screens */
            align-items: center;
            text-align: center;
            gap: 2rem; /* Adjusted from 3rem */
            animation: appear linear;
            animation-timeline: view();
            animation-range: entry 0;
        }

        @media (min-width: 1020px) {
            .intro-header {
                flex-direction: row; /* Horizontal on larger screens */
                text-align: left;
                align-items: center;
                column-gap: 3rem; /* Revert to original gap for desktop */
            }
        }

        .intro-icon-wrapper {
            flex-shrink: 0;
        }

        .intro-icon {
            height: 12rem; /* Increased from 5rem */
            width: 12rem; /* Increased from 6rem */
            color: var(--primary-600);
        }

        .section-heading {
            font-size: 1rem; /* Reduced for deployment optimization */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-900 */
        }

        

        .section-subheading {
            margin-top: 0.75rem; /* Increased from 0.5rem */
            color: #4b5563; /* text-gray-600 */
            font-size: 0.95rem; /* Reduced for deployment optimization */
        }

        .section-quote {
            margin-top: 1.25rem; /* Increased from 1rem */
            font-size: 0.9rem; /* Reduced for deployment optimization */
            color: #374151; /* text-gray-700 */
            font-style: italic;
        }

        @media (min-width: 768px) {
            .section-heading {
                font-size: 2.25rem; /* Reduced for deployment optimization */
            }

            .section-subheading {
            margin-top: 0.75rem; /* Increased from 0.5rem */
            color: #4b5563; /* text-gray-600 */
            font-size: 1.2rem; /* Reduced for deployment optimization */
        }

        .section-quote {
            margin-top: 1.25rem; /* Increased from 1rem */
            font-size: 1.125rem; /* Reduced for deployment optimization */
            color: #374151; /* text-gray-700 */
            font-style: italic;
        }
        }


        /* Introduction Text Section */
        .content-image-wrapper {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            margin-top: 3rem; /* Added margin-top to separate from previous section */
        }

        @media (min-width: 1020px) {
            .content-image-wrapper {
                flex-direction: row;
                align-items: flex-start; /* Align items to the top */
                gap: 3rem; /* Increased gap for desktop */
            }
        }

        .text-content-column {
            flex: 1; /* Allow text to take available space */
            width: 100%; /* Default to full width on mobile */
        }

        @media (min-width: 1020px) {
            .text-content-column {
                width: 50%; /* Take half width on desktop */
            }
        }

        .image-column {
            flex: 1; /* Allow image to take available space */
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%; /* Default to full width on mobile */
        }

        @media (min-width: 1020px) {
            .image-column {
                width: 50%; /* Take half width on desktop */
            }
        }

        .section-image {
            max-width: 80%;  
            height: 50%;
            border-radius: 0.75rem; /* Rounded corners for the image */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* Add shadow */
        }

        .heading-underline {
            width: 6rem; /* Increased from 5rem */
            height: 0.375rem; /* Increased from 0.25rem */
            background-color: var(--primary-600);
            margin-top: 0.75rem; /* Increased from 0.5rem */
        }

        .section-paragraph {
            margin-top: 1.75rem; /* Increased from 1.5rem */
            font-size: 0.95rem; /* Reduced for deployment optimization */
            line-height: 1.75; /* Increased from 1.625 */
            color: #374151; /* text-gray-700 */
        }

        @media (min-width: 768px) {
            .section-paragraph {
                font-size: 1.2rem; /* Reduced for deployment optimization */
                line-height: 1.75; /* Further increased for desktop */
            }
        }

        /* Objectives Section */
        .objectives-list {
            margin-top: 1.75rem; /* Increased from 1.5rem */
            list-style: none; /* Remove default list style */
            padding: 0; /* Remove default padding */
            display: flex;
            flex-direction: column;
            row-gap: 1.25rem; /* Increased from 1rem */
            font-size: 1.2rem; /* Reduced for deployment optimization */
            color: #374151; /* text-gray-700 */
        }

        .objective-item {
            display: flex;
            align-items: flex-start;
        }

        .objective-item span{
            font-size: 0.9rem;
        }

        @media (min-width: 768px) {
            .objective-item span{
                font-size: 1.2rem;
                line-height: 1.75;
            }
        }

        .objective-icon {
            flex-shrink: 0;
            margin-top: 0.375rem; /* Increased from 0.25rem */
            margin-right: 1rem; /* Increased from 0.75rem */
            height: 1.5rem; /* Increased from 1.25rem */
            width: 1.5rem; /* Increased from 1.25rem */
            color: var(--primary-500);
        }

        /* President's Message Section */
        .president-message-section {
            margin-top: 6rem; /* Increased from 5rem */
            padding-left: 0rem; /* Reduced from 1.5rem */
            padding-right: 1.5rem; /* px-4 */
            background-color: #f9fafb; /* bg-gray-50 */
            padding-top: 5rem; /* py-16 */
            padding-bottom: 5rem; /* py-16 */
            border-radius: 0.75rem; /* rounded-lg */
            animation: appear linear;
            animation-timeline: view();
            animation-range: entry 0;
        }

        .president-message-section .section-title {
            text-align: center;
        }

        .president-message-section .heading-underline {
            margin-left: auto;
            margin-right: auto;
        }

        .president-message-content {
            margin-top: 3rem; /* mt-10 */
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3rem; /* gap-10 */
        }

        @media (min-width: 1020px) { /* md */
            .president-message-content {
                flex-direction: row;
            }
        }

        .president-image-wrapper {
            flex-shrink: 0;
            margin-left: 5%;
        }

        @media (min-width: 1020px) { /* md */
            .president-image-wrapper {
                margin-left: 5%;
                margin-top: -5%;
            }
        }

        .president-image {
            width: 12rem; /* w-40 */
            height: 12rem; /* h-40 */
            border-radius: 9999px; /* rounded-full */
            object-fit: cover;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-lg */
            border: 5px solid #ffffff; /* border-4 border-white */
        }

        .quote-container {
            position: relative;
            /* Removed text-align: right; from here as it was affecting the quote text */
        }

        .quote-icon {
            position: absolute;
            top: 0;
            left: 0;
            margin-top: -2.5rem; /* -mt-4 */
            margin-left: 1rem; /* -ml-4 */
            width: 3rem; /* w-16 */
            height: 3rem; /* h-16 */
            color: #e5e7eb; /* text-gray-200 */
        }

        @media (min-width: 768px) { /* md */
            .quote-icon {
                width: 6rem; /* md:w-20 */
                height: 6rem; /* md:h-20 */
                /* margin-top: -1.25rem; -mt-4 */
                margin-left: -1.25rem; /* -ml-4 */
                width: 5rem; /* w-16 */
                height: 5rem; /* h-16 */
            }
        }

        .president-quote {
            font-size: 0.9rem; /* Reduced for deployment optimization */
            color: #374151; /* text-gray-700 */
            font-style: italic;
            line-height: 2.2; /* leading-loose */
            text-align: left; /* Added to align the quote text to the left */
        }

        @media (min-width: 768px) {
            .president-quote {
                font-size: 1.2rem; /* Reduced for deployment optimization */
                line-height: 2.25; /* Further increased for desktop */
            }
        }

        .president-name {
            margin-top: 1.75rem; /* mt-6 */
            font-size: 1.125rem; /* Reduced for deployment optimization */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-900 */
            text-align: right; /* Aligned to the right */
        }

        .president-title {
            font-size: 1rem; /* Reduced for deployment optimization */
            color: #4b5563; /* text-gray-600 */
            text-align: right; /* Aligned to the right */
        }

        /* Our Associations Section */
        .associations-grid {
            margin-top: 3rem; /* mt-10 */
            display: grid;
            grid-template-columns: 1fr; /* grid-cols-1 */
            gap: 2.5rem; /* gap-8 */
            animation: appear linear;
            animation-timeline: view();
            animation-range: entry 0;
        }

        @media (min-width: 1020px) { /* md */
            .associations-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)); /* md:grid-cols-2 */
            }
        }

        .association-card {
            display: flex;
            align-items: flex-start;
            column-gap: 1.75rem; /* gap-6 */
            padding: 1.75rem; /* p-6 */
            background-color: #ffffff;
            border-radius: 0.75rem; /* rounded-lg */
            border: 1px solid #e5e7eb; /* border border-gray-200 */
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); /* shadow-sm */
            transition-property: box-shadow;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }

        .association-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* hover:shadow-lg */
        }

        .association-icon-wrapper {
            color: var(--primary-600);
            background-color: var(--primary-50);
            padding: 1rem; /* p-3 */
            border-radius: 9999px; /* rounded-full */
        }

        .association-icon-wrapper svg {
            height: 2.5rem; /* 32px */
            width: 2.5rem; /* 32px */
        }

        .association-title {
            font-size: 1.5rem; /* Reduced for deployment optimization */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-900 */
        }

        .association-description {
            margin-top: 0.75rem; /* mt-2 */
            color: #374151; /* text-gray-700 */
            font-size: 1.2rem; /* Reduced for deployment optimization */
        }

        @media (max-width: 767px) { /* For screens smaller than md (768px) */
            .association-title {
                font-size: 1rem; /* Reduced for deployment optimization */
            }

            .association-description {
                font-size: 0.8rem; /* Reduced for deployment optimization */
            }
        }

        /* Awards & Certifications Section */
        .awards-list {
            margin-top: 3rem; /* mt-10 */
            display: flex;
            flex-direction: column;
            row-gap: 4.5rem; /* space-y-16 */
            animation: appear linear;
            animation-timeline: view();
            animation-range: entry 0;
        }

        .award-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2.5rem; /* gap-8 */
        }

        @media (min-width: 768px) { /* md */
            .award-item {
                flex-direction: row;
            }
            .award-item:nth-child(even) { /* even:md:flex-row-reverse */
                flex-direction: row-reverse;
            }
        }

        .award-text-col,
        .award-image-col {
            width: 100%; /* Default to full width */
        }

        @media (min-width: 768px) { /* md */
            .award-text-col,
            .award-image-col {
                width: 50%; /* md:w-1/2 */
            }
        }

        .award-title {
            font-size: 1.375rem; /* text-xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-900 */
        }

        .award-description {
            margin-top: 0.75rem; /* mt-2 */
            color: #374151; /* text-gray-700 */
            font-size: 1.125rem; /* Increased from default */
        }

        .award-image {
            width: 100%;
            height: auto;
            border-radius: 0.75rem; /* rounded-lg */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-lg */
            object-fit: cover;
        }

        /* Stay Connected Section (Newsletter) */
        .newsletter-section {
            margin-top: 6rem; /* mt-20 */
            padding-left: 0rem; /* Reduced from 1.5rem */
            padding-right: 1.5rem; /* px-4 */
            background-color: var(--primary-50);
            padding-top: 5rem; /* py-16 */
            padding-bottom: 5rem; /* py-16 */
            border-radius: 0.75rem; /* rounded-lg */
            animation: appear linear;
            animation-timeline: view();
            animation-range: entry 0;
        }

        .newsletter-section .section-title {
            text-align: center;
        }

        .newsletter-section .heading-underline {
            margin-left: auto;
            margin-right: auto;
        }

        .newsletter-subtitle {
            margin-top: 1.25rem; /* mt-4 */
            font-size: 1.25rem; /* text-lg */
            color: #4b5563; /* text-gray-600 */
            text-align: center;
        }

        .newsletter-form {
            margin-top: 2.5rem; /* mt-8 */
            max-width: 38rem; /* max-w-lg */
            margin-left: auto;
            margin-right: auto;
            display: flex;
            column-gap: 1.25rem; /* gap-4 */
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }

        .newsletter-input {
            flex: 1 1 0%; /* flex-auto */
            border-radius: 0.375rem; /* rounded-md */
            border: 1px solid #d1d5db; /* border-gray-300 */
            padding-left: 1.25rem; /* px-4 */
            padding-right: 1.25rem; /* px-4 */
            padding-top: 1rem; /* py-3 */
            padding-bottom: 1rem; /* py-3 */
            font-size: 1.125rem; /* text-base */
            color: #1f2937; /* text-gray-900 */
            outline: 2px solid transparent; /* focus-visible:outline */
            outline-offset: 2px; /* focus-visible:outline-offset-2 */
        }

        .newsletter-input::placeholder {
            color: #6b7280; /* placeholder-gray-500 */
        }

        .newsletter-input:focus {
            border-color: var(--primary-500); /* focus:border-[var(--primary-500)] */
            box-shadow: 0 0 0 3px var(--primary-500); /* focus:ring-[var(--primary-500)] */
        }

        .newsletter-button {
            flex-shrink: 0; /* flex-none */
            border-radius: 0.375rem; /* rounded-md */
            background-color: var(--primary-600);
            padding-left: 1.75rem; /* px-6 */
            padding-right: 1.75rem; /* px-6 */
            padding-top: 1rem; /* py-3 */
            padding-bottom: 1rem; /* py-3 */
            font-size: 1.125rem; /* text-base */
            font-weight: 600; /* font-semibold */
            color: #ffffff;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); /* shadow-sm */
            transition-property: background-color;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
            border: none;
            cursor: pointer;
        }

        .newsletter-button:hover {
            background-color: var(--primary-700);
        }

        .newsletter-button:focus-visible {
            outline: 2px solid var(--primary-600);
            outline-offset: 2px;
        }

        /* Footer from index.php */
        .containerf {
            width: 90%;
            margin-left: auto;
            margin-right: auto;
            margin-top: 5vh; /* Adjusted for better mobile spacing */
            padding: 0 1rem; /* Added horizontal padding for mobile */
        }

        .page-hero {
            background-color: #1e40af; /* bg-blue-800 */
            color: #ffffff;
            padding-top: 2rem; /* Adjusted padding */
            padding-bottom: 2rem; /* Adjusted padding */
            /* padding-right: 1rem; Adjusted for mobile */
            text-align: center;
            justify-content: center;
            margin-bottom: 0; /* Remove margin-bottom from here */
            
        }

        @media (min-width: 768px) { /* md */
            .page-hero {
                padding-top: 4rem;
                /* padding-right: 6rem; */
                padding-bottom: 6rem;
            }
        }

        .page-hero h1 {
            font-size: 2rem; /* text-5xl */
            font-weight: 700; /* font-bold */
        }

        @media (min-width: 1024px) { /* desktop */
            .page-hero h1 {
                font-size: 5rem;
            }
        }

        .page-hero p {
            /* margin-top: 0.75rem; mt-3 */
            font-size: 1.25rem; /* text-lg */
            opacity: 0.9; /* opacity-90 */
        }

        .page-hero .breadcrumb {
            /* margin-top: 1.5rem; mt-6 */
            font-size: 1rem; /* text-base */
        }

        .page-hero .breadcrumb a {
            color: #ffffff;
            text-decoration: none;
            opacity: 0.7; /* opacity-70 */
        }

        .page-hero .breadcrumb span {
            /* margin-left: 0.5rem; ml-2 */
            /* margin-right: 0.5rem; mr-2 */
            opacity: 0.7; /* opacity-70 */
            font-size: 1.2rem; /* text-sm */
        }

        a{
            font-size: 1.2rem; /* text-sm */
        }

        .hero-bottom{
            height: 3rem; /* Adjust height as needed for spacing */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-md */
            margin-bottom: 3rem;
        }

        .section-after-hero {
            background-color: #ffffff; /* Light blue color from the image */
            height: 3rem; /* Adjust height as needed for spacing */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-md */
            margin-bottom: 3rem; /* Add margin-bottom to separate from the next section */
        }


        /* Main Content Sections */
        .section-padding {
            padding-top: 4rem; /* py-16 */
            padding-bottom: 4rem; /* py-16 */
            background-color: #ffffff; /* bg-white */
        }

        @media (min-width: 768px) { /* md */
            .section-padding {
                padding-top: 6rem; /* md:py-24 */
                padding-bottom: 6rem; /* md:py-24 */
            }
        }

        .section-container {
            max-width: 1280px; /* container mx-auto */
            margin-left: auto;
            margin-right: auto;
            padding-left: 1.5rem; /* px-6 */
            padding-right: 1.5rem; /* px-6 */
            text-align: center; /* text-center */
        }

        /* Animate all sections on scroll (like office-bearers), except the hero */
        section:not(.page-hero) {
            animation: appear linear;
            animation-timeline: view();
            animation-range: entry 0;
        }

        .section-title {
            font-size: 1.875rem; /* text-3xl */
            font-weight: 700; /* font-bold */
            color: var(--samp-blue); /* text-[var(--samp-blue)] */
            margin-bottom: 1rem; /* mb-4 */
        }

        @media (min-width: 768px) { /* md */
            .section-title {
                font-size: 2.25rem; /* md:text-4xl */
            }
        }

        @keyframes appear {
        from {
            opacity: 0;
            scale: 0.5;
        }
        to {
            opacity: 1;
            scale: 1;
        }
    }
        
    </style>
    <script>
            function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu-button');
        const icon = document.getElementById('material-icons');
        const mobileMenuContent = document.getElementById('mobile-menu-content');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        let menuopen = false;
        
        menu.addEventListener('click',()=>{
            if (menuopen == false){
                mobileMenuContent.style.display = "flex";
                mobileMenuOverlay.style.display = "flex";
                // mobileMenuContent.style.flex-direction = "row";
                // mobileMenuOverlay.style.flex-direction = "row";
                menuopen = true;

            }

            else if(menuopen == true){
                mobileMenuContent.style.display = "none";
                mobileMenuOverlay.style.display = "none";
                menuopen = false;
            }
        })
    

    icon.addEventListener('click',()=>{
            if (menuopen == false){
                mobileMenuContent.style.display = "flex";
                mobileMenuOverlay.style.display = "flex";
                // mobileMenuContent.style.flex-wrap = "wrap";
                // mobileMenuOverlay.style.flex-direction = "row";
                menuopen = true;

            }

            else if(menuopen == true){
                mobileMenuContent.style.display = "none";
                mobileMenuOverlay.style.display = "none";
                menuopen = false;
            }
        })
    

    mobileMenuOverlay.addEventListener('click',()=>{
            if(menuopen == true){
                mobileMenuContent.style.display = "none";
                mobileMenuOverlay.style.display = "none";
                menuopen = false;
            }
        })
    }

    document.addEventListener('DOMContentLoaded', function () {
    const mobileDropdownToggle = document.getElementById('mobile-dropdown-toggle');
    const mobileDropdownMenu = document.getElementById('mobile-dropdown-menu');
    if (mobileDropdownToggle && mobileDropdownMenu) {
        mobileDropdownToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            mobileDropdownMenu.classList.toggle('hidden');
            // Optionally rotate the arrow icon
            const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
            if (icon) {
                icon.style.transform = mobileDropdownMenu.classList.contains('hidden') ? '' : 'rotate(180deg)';
            }
        });
        // Optional: close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!mobileDropdownMenu.classList.contains('hidden')) {
                if (!mobileDropdownMenu.contains(e.target) && !mobileDropdownToggle.contains(e.target)) {
                    mobileDropdownMenu.classList.add('hidden');
                    const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
                    if (icon) icon.style.transform = '';
                }
            }
        });
    }
    });
    </script>
</head>
<?php include 'header.php'; ?>
<section class="page-hero">
                <h1>About us</h1>
                <div class="breadcrumb">
                    <a href="index.php" class="breadcrumb-item">Home</a>
                    <span class="breadcrumb-item">/ About us</span>
                </div>
                
            </section>
            <div class="hero-bottom"></div>
<body>
<div class="body-wrapper">
<div class="layout-container">

<main class="main-content">
<div class="main-layout-container">
<section class="section-spacing">
<div class="intro-header">
<div class="intro-icon-wrapper">
<img class="intro-icon" src="img/logo.png" alt="SAMP Logo"/>
<!-- Removed the SVG path that was incorrectly nested under img -->
</div>
<div>
<h2 class="section-heading">Society for Aerospace and Mechanical Professionals</h2>
<p class="section-subheading">Registered on: January 1, 2005</p>
<p class="section-quote">"To be a premier society advancing aerospace and mechanical engineering for the benefit of humanity."</p>
</div>
</div>
</section>
<section class="section-spacing">
    <div class="content-image-wrapper">
        <div class="text-content-column">
            <h2 class="section-heading">Introduction</h2>
            <div class="heading-underline"></div>
            <p class="section-paragraph">
                The Society for Aerospace and Mechanical Professionals (SAMP) was established in 2005 with the aim of fostering the growth of aerospace and mechanical
                engineering in India. Our mission is to unite professionals, researchers, and students in these fields, providing a platform for knowledge exchange,
                collaboration, and innovation. We are dedicated to promoting excellence in engineering practices and contributing to the technological advancement of the
                nation.
            </p>
        </div>
        <div class="image-column">
            <img class="section-image" src="img/intro.png" alt="Introduction Image"/>
        </div>
    </div>
</section>
<section class="section-spacing">
    <div class="content-image-wrapper">
        <div class="text-content-column">
            <h2 class="section-heading">Our Objectives</h2>
            <div class="heading-underline"></div>
            <ul class="objectives-list">
                <li class="objective-item">
                    <svg class="objective-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path>
                    </svg>
                    <span>Promote knowledge and research in aerospace and mechanical sciences.</span>
                </li>
                <li class="objective-item">
                    <svg class="objective-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path>
                    </svg>
                    <span>Bridge the gap between academia and industry.</span>
                </li>
                <li class="objective-item">
                    <svg class="objective-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path>
                    </svg>
                    <span>Recognize and honor the work of researchers and professionals.</span>
                </li>
                <li class="objective-item">
                    <svg class="objective-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path>
                    </svg>
                    <span>Facilitate professional development and networking opportunities.</span>
                </li>
            </ul>
        </div>
        <div class="image-column">
            <img class="section-image" src="img/obj.png" alt="Objectives Image"/>
        </div>
    </div>
</section>
<section class="president-message-section">
<h2 class="section-title">President's Message</h2>
<div class="heading-underline"></div>
<div class="president-message-content">
<div class="president-image-wrapper">
<img alt="Dr. Vikram Sharma" class="president-image" src="img/president3.png"/>
</div>
<div class="quote-container">
<svg class="quote-icon" fill="currentColor" viewBox="0 0 32 32">
<path d="M9.333 22.667h-4c-1.833 0-3.333-1.5-3.333-3.333v-10c0-1.833 1.5-3.333 3.333-3.333h10c1.833 0 3.333 1.5 3.333 3.333v4h-10v-4h-3.333v10h4v-2.667h3.333v2.667zM26.667 22.667h-4c-1.833 0-3.333-1.5-3.333-3.333v-10c0-1.833 1.5-3.333 3.333-3.333h10c1.833 0 3.333 1.5 3.333 3.333v4h-10v-4h-3.333v10h4v-2.667h3.333v2.667z"></path>
</svg>
<blockquote class="president-quote">
                    "At SAMP, we are committed to nurturing talent and driving innovation in aerospace and mechanical engineering. Our society serves as a vital platform for
                    professionals and students to connect, learn, and contribute to the advancement of these fields. We believe in the power of collaboration and knowledge
                    sharing to shape a brighter future for engineering in India."
</blockquote>
<p class="president-name"> - Dr. Vikram Sharma</p>
<p class="president-title">President, SAMP</p>
</div>
</div>
</section>
<section class="section-spacing">
<h2 class="section-heading">Our Associations</h2>
<div class="heading-underline"></div>
<div class="associations-grid">
<div class="association-card">
<div class="association-icon-wrapper">
<svg fill="currentColor" height="32px" viewBox="0 0 256 256" width="32px" xmlns="http://www.w3.org/2000/svg">
<path d="M176,232a8,8,0,0,1-8,8H88a8,8,0,0,1,0-16h80A8,8,0,0,1,176,232Zm40-128a87.55,87.55,0,0,1-33.64,69.21A16.24,16.24,0,0,0,176,186v6a16,16,0,0,1-16,16H96a16,16,0,0,1-16-16v-6a16,16,0,0,0-6.23-12.66A87.59,87.59,0,0,1,40,104.49C39.74,56.83,78.26,17.14,125.88,16A88,88,0,0,1,216,104Zm-16,0a72,72,0,0,0-73.74-72c-39,.92-70.47,33.39-70.26,72.39a71.65,71.65,0,0,0,27.64,56.3A32,32,0,0,1,96,186v6h64v-6a32.15,32.15,0,0,1,12.47-25.35A71.65,71.65,0,0,0,200,104Zm-16.11-9.34a57.6,57.6,0,0,0-46.56-46.55,8,8,0,0,0-2.66,15.78c16.57,2.79,30.63,16.85,33.44,33.45A8,8,0,0,0,176,104a9,9,0,0,0,1.35-.11A8,8,0,0,0,183.89,94.66Z"></path>
</svg>
</div>
<div>
<h3 class="association-title">Edison Innovation Lab</h3>
<p class="association-description">A hub for innovative projects and research in engineering.</p>
</div>
</div>
<div class="association-card">
<div class="association-icon-wrapper">
<svg fill="currentColor" height="32px" viewBox="0 0 256 256" width="32px" xmlns="http://www.w3.org/2000/svg">
<path d="M237.2,151.87v0a47.1,47.1,0,0,0-2.35-5.45L193.26,51.8a7.82,7.82,0,0,0-1.66-2.44,32,32,0,0,0-45.26,0A8,8,0,0,0,144,55V80H112V55a8,8,0,0,0-2.34-5.66,32,32,0,0,0-45.26,0,7.82,7.82,0,0,0-1.66,2.44L21.15,146.4a47.1,47.1,0,0,0-2.35,5.45v0A48,48,0,1,0,112,168V96h32v72a48,48,0,1,0,93.2-16.13ZM76.71,59.75a16,16,0,0,1,19.29-1v73.51a47.9,47.9,0,0,0-46.79-9.92ZM64,200a32,32,0,1,1,32-32A32,32,0,0,1,64,200ZM160,58.74a16,16,0,0,1,19.29,1l27.5,62.58A47.9,47.9,0,0,0,160,132.25ZM192,200a32,32,0,1,1,32-32A32,32,0,0,1,192,200Z"></path>
</svg>
</div>
<div>
<h3 class="association-title">SAMP Astronomy Club</h3>
<p class="association-description">Exploring the wonders of the universe through astronomy.</p>
</div>
</div>
<div class="association-card">
<div class="association-icon-wrapper">
<svg fill="currentColor" height="32px" viewBox="0 0 256 256" width="32px" xmlns="http://www.w3.org/2000/svg">
<path d="M240,112H229.2L201.42,49.5A16,16,0,0,0,186.8,40H69.2a16,16,0,0,0-14.62,9.5L26.8,112H16a8,8,0,0,0,0,16h8v80a16,16,0,0,0,16,16H64a16,16,0,0,0,16-16V192h96v16a16,16,0,0,0,16,16h24a16,16,0,0,0,16-16V128h8a8,8,0,0,0,0-16ZM69.2,56H186.8l24.89,56H44.31ZM64,208H40V192H64Zm128,0V192h24v16Zm24-32H40V128H216ZM56,152a8,8,0,0,1,8-8H80a8,8,0,0,1,0,16H64A8,8,0,0,1,56,152Zm112,0a8,8,0,0,1,8-8h16a8,8,0,0,1,0,16H176A8,8,0,0,1,168,152Z"></path>
</svg>
</div>
<div>
<h3 class="association-title">SAMP Otto Club</h3>
<p class="association-description">Dedicated to automotive engineering and design.</p>
</div>
</div>
<div class="association-card">
<div class="association-icon-wrapper">
<svg fill="currentColor" height="32px" viewBox="0 0 256 256" width="32px" xmlns="http://www.w3.org/2000/svg">
<path d="M235.58,128.84,160,91.06V48a32,32,0,0,0-64,0V91.06L20.42,128.84A8,8,0,0,0,16,136v32a8,8,0,0,0,9.57,7.84L96,161.76v18.93L82.34,194.34A8,8,0,0,0,80,200v32a8,8,0,0,0,11,7.43l37-14.81,37,14.81A8,8,0,0,0,176,232V200a8,8,0,0,0-2.34-5.66L160,180.69V161.76l70.43,14.08A8,8,0,0,0,240,168V136A8,8,0,0,0,235.58,128.84ZM224,158.24l-70.43-14.08A8,8,0,0,0,144,152v32a8,8,0,0,0,2.34,5.66L160,203.31v16.87l-29-11.61a8,8,0,0,0-5.94,0L96,220.18V203.31l13.66-13.65A8,8,0,0,0,112,184V152a8,8,0,0,0-9.57-7.84L32,158.24v-17.3l75.58-37.78A8,8,0,0,0,112,96V48a16,16,0,0,1,32,0V96a8,8,0,0,0,4.42,7.16L224,140.94Z"></path>
</svg>
</div>
<div>
<h3 class="association-title">SAMP RC Flying Club</h3>
<p class="association-description">Engaging in the exciting world of remote-controlled aircraft.</p>
</div>
</div>
</div>
</section>
<!-- <section class="section-spacing">
<h2 class="section-heading">Awards &amp; Certifications</h2>
<div class="heading-underline"></div>
<div class="awards-list">
<div class="award-item">
<div class="award-text-col">
<h3 class="award-title">Life-Time Achievement Award</h3>
<p class="award-description">
                    Recognizing outstanding contributions to aerospace and mechanical engineering over a distinguished career.
</p>
</div>
<div class="award-image-col">
<img alt="Life-Time Achievement Award Certificate" class="award-image" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCr_KoNC9Mj4H-gQD3a5FZTM9N-yb2BPeJYgaDX4omuM38mpL1hNIkCx6ncrg_pjhtdPuZg6HXdFsCfarFqZJuO1vX6P0Z7rIH3JC0N-pvDXkdHqMTlXFSyUlAvDJ-E8Mhtx-QmaZqTGIY9U4bmFvWDLZ_GlPIoelLzQ-VEVKupovoiIf7Jk1juq3a_xxrMLeKsewpC9_HGHtjfHm9fElwGKMWBh3vDSskV5_xt9hfFKhaov6Xnc642yyHj__DrxFwyQwIGS5s6btRM"/>
</div>
</div>
<div class="award-item">
<div class="award-text-col">
<h3 class="award-title">Sir. C.V Raman Award</h3>
<p class="award-description">Honoring exceptional research and innovation in physics and engineering.</p>
</div>
<div class="award-image-col">
<img alt="Sir. C.V Raman Award Certificate" class="award-image" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxjZRoiP--AsE-ffdRov-zd-SORssEVzSNemHTtQzt35nbL1JWX0Fpo2iN1IeoeSetA_8O7iPRlMadVZx2LNMrbpGEVmaEdViYBHv_eb2GhLQtx9krmVPKL-EhrmAArWRF9GU2-uiz9YBw9YDTZq7KlFqI-dV8NXTktgaVLfG1bU-euGi0UUU4hEUfZfDut6nFaC00DWwOnIuNOzncquNSxxyJbkSpofVNAZ9MlXuHvhWnoYEIwmhzCpruOGBGlEQhyOgFAO94gQ"/>
</div>
</div>
<div class="award-item">
<div class="award-text-col">
<h3 class="award-title">Dr. Radhakrishnan Award</h3>
<p class="award-description">Celebrating excellence in education and leadership in the engineering field.</p>
</div>
<div class="award-image-col">
<img alt="Dr. Radhakrishnan Award Certificate" class="award-image" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB9VP90z7W7fT1UGt5m0Sh-KVT1Z0t2y15-IMrb5HOxpp9leOJnDznOBxeWdCfkLxv5DvuUT0d-6dXR9pT3Hregego4MHHhE1sGEy9bDCd63UztOty64neqVxPQoahtDA_3SQVpqmaItVQHGNhUU0reAcnCJL9KRTff6CcdqqrBgIYC4e0nh-NAotxE_1Rju3EL1_HRqUOa1lUr1B7WCGxtV6UmbxCLFzfAFpzrPN4NB8xGVEc63ozOuMG0ir1JXRbOAmA_SXYCB0M"/>
</div>
</div>
<div class="award-item">
<div class="award-text-col">
<h3 class="award-title">Subramanyan Chandrasekhar Award</h3>
<p class="award-description">Acknowledging significant advancements in astrophysics and related engineering disciplines.</p>
</div>
<div class="award-image-col">
<img alt="Subramanyan Chandrasekhar Award Certificate" class="award-image" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCY5-p2nlJ1u8SZBFx5odoXur_tggjRqt3_SEqGGpdQ3d62ex1m5SSp-9QxTmWlvIDJmMvVNxBEn7zkoUXjG3dZs8DbiY1oIIAzXer_Vn9LPQ03yKlw68D5iROxdumRDSsqV-7xxTO9QRjfWLyZ6balpnFpYZZkTMlmgPKaCODTd8aURw7eUR3On7dJYK9YhlZ7kTkHY4m1Ixq_4AMh5NWkAzruIYCzWqFBZ970jpPbzv3Yxsyh32ol3Z0AsvEL3gdtJKQTVc7lh4s"/>
</div>
</div>
<div class="award-item">
<div class="award-text-col">
<h3 class="award-title">Dr. A. P. J. Abdul Kalam Award</h3>
<p class="award-description">Recognizing visionary leadership and contributions to aerospace technology and national development.</p>
</div>
<div class="award-image-col">
<img alt="Dr. A. P. J. Abdul Kalam Award Certificate" class="award-image" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB0BdKShxDQaTwR1cVS3wAcqzG6aDC7EmdvvDWb4zA4uy9d71efy1tMxIK3Ld1n8mkIac2KMzSdtaNh9sFp35IzQ4P0Hl6DJ-X00Bzjs8uB_90Sc0ezCyI6AG93o1bylKk0K1lV3711NBTCcs_nbDyeNCeoURUrcLabBoH7UnMVzjOPbXG5fsj-TBOyMcorlW5QHTORsVtSgZFqXBdU3ysOOz-Qgv2yXJVfUjxhHfs12E2yrpupGdCH1KwXwtqX7eeLmCwks99022Y"/>
</div>
</div>
<div class="award-item">
<div class="award-text-col">
<h3 class="award-title">Young Innovator Award</h3>
<p class="award-description">Encouraging and celebrating innovative projects and ideas from young engineers and researchers.</p>
</div>
<div class="award-image-col">
<img alt="Young Innovator Award Certificate" class="award-image" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCQgurtF6k9R_GNhVvMBEpgRR7lhpPvt696B_VM3EPt7jvX8nYeUXMxYtrKt1jJY9FZAkIvhqqTK_mv8NY3wHRp8YIkEDL0-uSpuS2FaeBvRGYTJzmkyx3wVmXmFcI-i_vr2ssn6TIOFsSeHwv8mpV4M89cP_n_nNyVv_eFsSuGb9_lFcTxUZhRqy8lZVBiC3JLf0Npysu5CFC0gS3X7tHui7DQYqt1FmqB1-kFXVOFneQ8eq33SozyaYT34WPI1cI58KMnU925ro"/>
</div>
</div>
<div class="award-item">
<div class="award-text-col">
<h3 class="award-title">Best Chapter Award</h3>
<p class="award-description">Recognizing the most active and impactful chapter of the Society for Aerospace and Mechanical Professionals.</p>
</div>
<div class="award-image-col">
<img alt="Best Chapter Award Certificate" class="award-image" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWQdxLDyhRNcPMiWF1BZWWYh0GoGRyqJkx3zl7eupkN6ce6riIqWbGgD9togceDuvL4LU6Bx8Ul6Bhrgv68ak9b30WW6HVsoMGQ3-NvdLVu6eWLGCJSaPWsBmi0E9q3Hpm2i3uZBB2nWU5S0-F1FT2WYo75Ggiy1vZLJrgOREcfWELj0V6pPa1-FEfiM3iKv0ABt6dOjj78wnvgGM-hmjDFJP_6NFFAHg9-aQka0H6bWZZQYJeg7eM1WuWTMThyN7_KjcDN7qJGAs"/>
</div>
</div>
</div>
</section> -->
<!-- <section class="newsletter-section">
<h2 class="section-title">Stay Connected</h2>
<p class="newsletter-subtitle">Subscribe to our newsletter for the latest updates.</p>
<form class="newsletter-form">
<label class="sr-only" for="email-address">Email address</label>
<input autocomplete="email" class="newsletter-input" id="email-address" name="email" placeholder="Enter your email" required="" type="email"/>
<button class="newsletter-button" type="submit">
                Subscribe
</button>
</form>
</section> -->
</div>
</main>
    <?php include 'footer.php'; ?>
</div>
</div>
<script>
    

    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu-button');
        const icon = document.getElementById('material-icons');
        const mobileMenuContent = document.getElementById('mobile-menu-content');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        let menuopen = false;
        
        menu.addEventListener('click',()=>{
            if (menuopen == false){
                mobileMenuContent.style.display = "flex";
                mobileMenuOverlay.style.display = "flex";
                // mobileMenuContent.style.flex-direction = "row";
                // mobileMenuOverlay.style.flex-direction = "row";
                menuopen = true;

            }

            else if(menuopen == true){
                mobileMenuContent.style.display = "none";
                mobileMenuOverlay.style.display = "none";
                menuopen = false;
            }
        })
    

    icon.addEventListener('click',()=>{
            if (menuopen == false){
                mobileMenuContent.style.display = "flex";
                mobileMenuOverlay.style.display = "flex";
                // mobileMenuContent.style.flex-wrap = "wrap";
                // mobileMenuOverlay.style.flex-direction = "row";
                menuopen = true;

            }

            else if(menuopen == true){
                mobileMenuContent.style.display = "none";
                mobileMenuOverlay.style.display = "none";
                menuopen = false;
            }
        })
    

    mobileMenuOverlay.addEventListener('click',()=>{
            if(menuopen == true){
                mobileMenuContent.style.display = "none";
                mobileMenuOverlay.style.display = "none";
                menuopen = false;
            }
        })
    }

    document.addEventListener('DOMContentLoaded', function () {
    const mobileDropdownToggle = document.getElementById('mobile-dropdown-toggle');
    const mobileDropdownMenu = document.getElementById('mobile-dropdown-menu');
    if (mobileDropdownToggle && mobileDropdownMenu) {
        mobileDropdownToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            mobileDropdownMenu.classList.toggle('hidden');
            // Optionally rotate the arrow icon
            const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
            if (icon) {
                icon.style.transform = mobileDropdownMenu.classList.contains('hidden') ? '' : 'rotate(180deg)';
            }
        });
        // Optional: close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!mobileDropdownMenu.classList.contains('hidden')) {
                if (!mobileDropdownMenu.contains(e.target) && !mobileDropdownToggle.contains(e.target)) {
                    mobileDropdownMenu.classList.add('hidden');
                    const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
                    if (icon) icon.style.transform = '';
                }
            }
        });
    }
    });

</script>
</body>
</html>
