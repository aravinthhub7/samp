<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Membership - SAMP</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <style>
        :root {
            --yellow-400: #fbbf24;
            --yellow-500: #f59e0b;
            --yellow-600: #d97706;
             --custom-blue: #1e40af;
            --custom-purple: #4f46e5;
            --blue-700: #1d4ed8;
            --blue-600: #2563eb;
            --blue-500: #3b82f6;
            --gray-100: #f3f4f6;
            --gray-50: #f9fafb;
            --gray-300: #d1d5db;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --footer-blue: #1e3a8a; /* New variable for footer background */
            --footer-text-light: #bfdbfe; /* New variable for light footer text */
            --footer-copyright-text: #93c5fd; /* New variable for copyright text */
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--gray-50);
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        .hidden {
        display: none !important;
    }

    /* Container Utility */
    .container {
        width: 90%;
        margin-left: auto;
        margin-right: auto;
        margin-top: 5vh; /* Adjusted for better mobile spacing */
        padding: 0 1rem; /* Added horizontal padding for mobile */
        animation: appear linear;
        animation-timeline: view();
        animation-range: entry 0;
    }

    .containerf {
        width: 90%;
        margin-left: auto;
        margin-right: auto;
        margin-top: 5vh; /* Adjusted for better mobile spacing */
        padding: 0 1rem; /* Added horizontal padding for mobile */
    }

    /* Responsive adjustments for containers */
    @media (max-width: 640px) { /* sm */
        .container, .containerf {
            width: 90%;
            margin-top: 8vh;
            animation-range: entry 0;
            animation: appearmobile linear;
            animation-timeline: view();
        }
    }

    @media (min-width: 768px) { /* md */
        .container, .containerf {
            width: 90%;
            margin-top: 10vh;
        }
    }

    /* @media (min-width: 1024px) { 
        .container, .containerf {
            width: 75%;
        } 
    }*/

    /* Header Top Bar */
    

        /* Page hero (exact from about.php) */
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

        .hero-section h1 {
            font-size: 1.875rem; /* Reduced for mobile */
            font-weight: 700; /* font-bold */
            margin-bottom: 1rem; /* mb-4 */
        }

        @media (min-width: 640px) {
            .hero-section h1 {
                font-size: 3rem; /* Desktop */
            }
        }

        .hero-section p {
            font-size: 1rem; /* Reduced for mobile */
        }

        @media (min-width: 768px) {
            .hero-section p {
                font-size: 1.25rem; /* Desktop */
            }
        }

        .hero-section a {
            color: #fff;
            text-decoration: none;
        }

        .hero-section a:hover {
            text-decoration: underline;
        }

        /* Benefits Section */
        .benefits-section {
            padding-top: 80px; /* py-20 */
            padding-bottom: 80px; /* py-20 */
            background-color: #fff;
            display: flex;
            justify-content: center;
        }

        .benefits-section{
            /* padding-left: 1.5rem;
            padding-right: 1.5rem;  */
        }

        .benefits-section h2 {
            font-size: 1rem; /* Reduced for mobile */
            font-weight: 700; /* font-bold */
            text-align: center;
            color: var(--custom-blue);
            margin-bottom: 3rem; /* mb-12 */
        }

        @media (min-width: 1020px) { /* sm */
            .benefits-section h2 {
                font-size: 2.25rem; /* text-5xl */
            }
        }

        .benefits-content {
            display: flex;
            flex-direction: row; /* flex-col */
            align-items: center;
            justify-content: space-between;
            gap: 3rem; /* gap-12 */
            margin-left: 10%;
        }

        @media (max-width: 768px) { /* md:flex-row */
            .benefits-content {
                flex-direction: column;
                margin-left:0;
            }
        }

        .benefits-list {
            width: 100%; /* w-full */
            max-width: 50%; /* md:w-1/2 */
            margin-bottom: 1.5rem; /* space-y-6 */
        }

         @media (max-width: 768px) { /* md:flex-row */
            .benefits-list {
                max-width: 100%;
            }
        }

        .benefits-list ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 1rem; /* space-y-4, this gap will now be combined with line-height for better spacing */
        }

        .benefits-list li {
            display: flex;
            align-items: flex-start;
            font-size: 1rem; /* Reduced for mobile */
            color: var(--gray-700);
            line-height: 1.8; /* Increased line spacing */
        }

        @media (min-width: 1020px) { /* sm */
            .benefits-list li {
                font-size: 1.2rem; /* Reduced for desktop */
            }
        }

        .benefits-list .material-icons {
            color: var(--custom-blue);
            margin-right: 0.75rem; /* mr-3 */
            margin-top: 2%;
        }

        .benefits-image-wrapper {
            width: 100%; /* w-full */
            max-width: 50%; /* md:w-1/2 */
            display: flex;
            justify-content: center;
        }

        .benefits-image {
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-lg */
            width: 100%;
            max-width: 28rem; /* max-w-md */
            height: auto;
            object-fit: cover;
        }

        /* Membership Types Section */
        .membership-types-section {
            padding-top: 80px; /* py-20 */
            padding-bottom: 80px; /* py-20 */
            display: flex;
            justify-content: center;
        }

        /* .membership-types-section{
            padding-left: 1.5rem; 
            padding-right: 1.5rem; 
        } */

        .membership-types-section h2 {
            font-size: 1.875rem; /* Reduced for mobile */
            font-weight: 700; /* font-bold */
            text-align: center;
            color: var(--custom-blue);
            margin-bottom: 3rem; /* mb-12 */
        }

        .membership-grid {
            display: grid;
            grid-template-columns: 1fr; /* grid-cols-1 */
            gap: 3rem; /* Increased gap to 3rem */
            justify-items: center;
        }

        @media (min-width: 768px) { /* md:grid-cols-2 */
            .membership-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) { /* lg:grid-cols-3 */
            .membership-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .membership-card {
            background-color: #fff;
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-lg */
            padding: 1rem;
            transform: scale(1);
            transition: transform 0.3s ease-in-out;
            width: 100%;
            max-width: 24rem; /* max-w-sm */
        }

        .membership-card:hover {
            transform: scale(1.05);
        }

        .membership-card-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem; /* mb-4 */
        }

        .membership-card-header .material-icons {
            color: var(--yellow-500);
            font-size: 2rem; /* Reduced */
            margin-right: 1rem; /* mr-4 */
        }

        .membership-card-header h3 {
            font-size: 1.25rem; /* Reduced */
            font-weight: 700; /* font-bold */
            color: var(--custom-blue);
        }

        .membership-card p {
            color: var(--gray-600);
            margin-bottom: 1rem; /* mb-4 */
        }

        .membership-card .fees {
            font-size: 1rem; /* Reduced */
            font-weight: 600; /* font-semibold */
            color: var(--gray-800);
        }

        /* Call to Action Section */
        .cta-section {
            padding-top: 80px; /* py-20 */
            padding-bottom: 80px; /* py-20 */
            background-color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .cta-section{
            padding-left: 1.5rem; /* px-6 */
            padding-right: 1.5rem; /* px-6 */
            text-align: center;
        }

        @media (min-width: 640px) { /* sm */
            .cta-section {
                /* padding-left: 1rem; /* px-4
                padding-right: 1rem; px-4 */
                display: flex;
                flex-direction: row;
                
            }
        }

        .cta-section h2 {
            font-size: 1.875rem; /* Reduced for mobile */
            font-weight: 700; /* font-bold */
            color: var(--custom-blue);
            margin-bottom: 1.5rem; /* mb-6 */
        }

        .cta-section p {
            font-size: 0.9rem; /* Reduced for mobile */
            color: var(--gray-600);
            margin-bottom: 2rem; /* mb-8 */
            max-width: 48rem; /* max-w-3xl */
            margin-left: auto;
            margin-right: auto;
        }

        @media (min-width: 768px) {
            .cta-section p {
                font-size: 1rem; /* Desktop */
            }
        }

        .cta-card {
            background-color: #fff;
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-lg */
            padding: 2.5rem; /* p-10 */
            display: inline-block;
            border-top: 4px solid var(--yellow-400); /* border-t-4 border-yellow-400 */
        }

        .cta-card h3 {
            font-size: 1.25rem; /* Reduced */
            font-weight: 700; /* font-bold */
            color: var(--custom-blue);
            margin-bottom: 1rem; /* mb-4 */
        }

        .cta-card p {
            color: var(--gray-700);
            margin-bottom: 1.5rem; /* mb-6 */
        }

        .cta-button {
            background-color: var(--yellow-500);
            color: var(--custom-blue);
            font-weight: 700; /* font-bold */
            padding: 0.75rem 2rem; /* py-3 px-8 */
            border-radius: 0.5rem; /* rounded-lg */
            text-decoration: none;
            transition: background-color 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            font-size: 0.875rem; /* Reduced for mobile */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-md */
        }

        @media (min-width: 768px) {
            .cta-button {
                font-size: 1rem; /* Desktop */
            }
        }

        .cta-button:hover {
            background-color: var(--yellow-600);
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
            margin-left: 0.5rem; /* ml-2 */
            margin-right: 0.5rem; /* mr-2 */
            opacity: 0.8; /* opacity-70 */

        }

        .breadcrumb-item {
            font-size: 0.9rem; /* Reduced for mobile */
        }

        @media (min-width: 768px) {
            .breadcrumb-item {
                font-size: 1rem; /* Desktop */
            }
        }

        .about-hero p {
            margin-top: 0.75rem; /* mt-3 */
            font-size: 1rem; /* Reduced */
            opacity: 0.9; /* opacity-90 */
        }

        .about-hero .breadcrumb {
            margin-top: 1.5rem; /* mt-6 */
            font-size: 1rem; /* text-base */
            
        }

        .about-hero .breadcrumb a {
            color: #ffffff;
            text-decoration: none;
            opacity: 0.7; /* opacity-70 */
        }

        .about-hero .breadcrumb span {
            margin-left: 0.5rem; /* ml-2 */
            margin-right: 0.5rem; /* mr-2 */
            opacity: 0.8; /* opacity-70 */

        }

        @keyframes appear {
        from {
            opacity: 0;
            scale: 0.5;
        }
        to {
            opacity: 1;
        }
    }

    .hero-bottom{
            height: 3rem; /* Adjust height as needed for spacing */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-md */
            margin-bottom: 3rem;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
    <main>
        <section class="page-hero">
            <h1>Membership</h1>
            <div class="breadcrumb">
                <a href="index.php" class="breadcrumb-item">Home</a>
                <span class="breadcrumb-item">/ Membership</span>
            </div>
        </section>
        <div class="hero-bottom"></div>
        <section id="benefits" class="benefits-section">
            <div class="container">
                <h2>Benefits of Membership</h2>
                <div class="benefits-content">
                    <div class="benefits-list">
                        <ul>
                            <li>
                                <span class="material-icons">check_circle</span>
                                Access to technical workshops, seminars, and industrial visits.
                            </li>
                            <li>
                                <span class="material-icons">check_circle</span>
                                Networking opportunities with industry experts and researchers.
                            </li>
                            <li>
                                <span class="material-icons">check_circle</span>
                                Priority participation in competitions, internships, and research projects.
                            </li>
                            <li>
                                <span class="material-icons">check_circle</span>
                                Certification and recognition for active involvement.
                            </li>
                            <li>
                                <span class="material-icons">check_circle</span>
                                Regular updates on aerospace and mechanical advancements.
                            </li>
                        </ul>
                    </div>
                    <div class="benefits-image-wrapper">
                        <img alt="A professional from a space research center smiling with a boy in graduation costume holding a certificate from the space research center." class="benefits-image" src="img/benefits.png"/>
                    </div>
                </div>
            </div>
        </section>
        <section id="membership-types" class="membership-types-section">
            <div class="container">
                <h2>Types of Membership</h2>
                <div class="membership-grid">
                    <div class="membership-card" onclick="window.location.href='membership.php#cta'">
                        <div class="membership-card-header">
                            <span class="material-icons">school</span>
                            <h3>Student Member</h3>
                        </div>
                        <p>For undergraduate and postgraduate students.</p>
                        <p class="fees">Fees: ₹300/year</p>
                    </div>
                    <div class="membership-card" onclick="window.location.href='membership.php#cta'">
                        <div class="membership-card-header">
                            <span class="material-icons">work</span>
                            <h3>Professional Member</h3>
                        </div>
                        <p>For working professionals and researchers.</p>
                        <p class="fees">Fees: ₹2000 – Life Time</p>
                    </div>
                    <div class="membership-card" onclick="window.location.href='membership.php#cta'">
                        <div class="membership-card-header">
                            <span class="material-icons">military_tech</span>
                            <h3>Fellow Member</h3>
                        </div>
                        <p>For working professionals and researchers.</p>
                        <p class="fees">Fees: ₹3000 – Life Time</p>
                    </div>
                    <div class="membership-card" onclick="window.location.href='membership.php#cta'">
                        <div class="membership-card-header">
                            <span class="material-icons">emoji_events</span>
                            <h3>Honorary Member</h3>
                        </div>
                        <p>By invitation, for distinguished contributors in the field.</p>
                        <p class="fees">Fees:<a href="#">Know More</a></p>
                    </div>
                    <div class="membership-card" onclick="window.location.href='membership.php#cta'">
                        <div class="membership-card-header">
                            <span class="material-icons">apartment</span>
                            <h3>Institutional Member</h3>
                        </div>
                        <p>For colleges and universities.</p>
                        <p class="fees">Fees: ₹15000/year</p>
                    </div>
                </div>
            </div>
        </section>
        <section id="cta" class="cta-section">
            <div class="container">
                <h2>Become a Member</h2>
                <p>
                    Join a vibrant community of aerospace and mechanical engineering enthusiasts. Enhance your skills, expand your network, and contribute to the future of the industry.
                </p>
                <div class="cta-card">
                    <h3>Ready to Join Us?</h3>
                    <p>Click the button below to start your application process and unlock a world of opportunities.</p>
                    <a class="cta-button" href="Payment-form.php">Join Now</a>
                </div>
            </div>
             <div class="container">
                <h2>Become a Corporate Member</h2>
                <p>
                    Join a vibrant community of aerospace and mechanical engineering enthusiasts. Enhance your skills, expand your network, and contribute to the future of the industry.
                </p>
                <div class="cta-card">
                    <h3>Ready to Join Us? (Honorary Member)</h3>
                    <p>Click the button below to start your application process and unlock a world of opportunities.</p>
                    <a class="cta-button" href="contact.php">Contact US</a>
                </div>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>