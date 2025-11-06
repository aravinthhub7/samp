<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Contact Us - SAMP</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <script crossorigin="anonymous" src="https://kit.fontawesome.com/a076d05399.js"></script>
    <style>
        :root {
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
            --yellow-400: #fbbf24;
            --footer-blue: #1e3a8a; /* New variable for footer background */
            --footer-text-light: #bfdbfe; /* New variable for light footer text */
            --footer-copyright-text: #93c5fd; /* New variable for copyright text */
        }

        @media (min-width: 1024px) { /* desktop */
            .page-hero h1 {
                font-size: 5rem;
            }
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--gray-100);
            margin: 0;
            line-height: 1.5;
        }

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

        .page-hero h1 {
            font-size: 2rem; /* text-5xl */
            font-weight: 700; /* font-bold */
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

        .hero-section-content {
            max-width: 80rem;
            margin-left: auto;
            margin-right: auto;
            padding: 0 1rem;
        }

        .hero-section h2 {
            font-size: 3rem; /* Match About.php */
            font-weight: 700;
            margin-bottom: 1rem;
            margin-top: 0;
        }

        @media (min-width: 640px) {
            .hero-section h2 {
                font-size: 3rem; /* Desktop - keep consistent */
            }
        }

        .hero-section p {
            font-size: 1rem; /* Reduced for mobile */
            margin: 0;
            opacity: 0.7; /* opacity-70 */
        }

        @media (min-width: 768px) {
            .hero-section p {
                font-size: 1.25rem; /* Desktop */
            }
        }

        .hero-section p a {
            color: #fff;
            text-decoration: none;
        }

        .hero-section p a:hover {
            text-decoration: underline;
        }

        /* Contact Cards Section */
        .contact-cards-section {
            padding: 5rem 0;
            background-color: var(--gray-50);
        }

        .contact-cards-container {
            max-width: 80rem;
            margin-left: auto;
            margin-right: auto;
            padding: 0 1rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-header h2 {
            font-size: 1rem; /* Reduced */
            color: var(--custom-purple);
            font-weight: 600;
            letter-spacing: 0.025em;
            text-transform: uppercase;
            margin: 0;
        }

        .section-header p.title {
            margin-top: 0.5rem;
            font-size: 1.875rem; /* Reduced for mobile */
            font-weight: 800;
            color: var(--gray-900);
            letter-spacing: -0.025em;
            margin-bottom: 0;
        }

        @media (min-width: 640px) {
            .section-header p.title {
                font-size: 3rem;
                line-height: 1;
            }
        }

        .section-header p.subtitle {
            margin-top: 1rem;
            max-width: 42rem;
            margin-left: auto;
            margin-right: auto;
            font-size: 0.9rem; /* Reduced for mobile */
            color: var(--gray-500);
            margin-bottom: 0;
        }

        @media (min-width: 768px) {
            .section-header p.subtitle {
                font-size: 1rem; /* Desktop */
            }
        }

        .contact-cards-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem;
            justify-items: center; /* Center cards so width adjustments are visible */
        }

        @media (min-width: 768px) {
            .contact-cards-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .contact-card {
                width: 85%; /* Restored previous desktop width */
                min-height: 26rem; /* Slightly taller on desktop */
            }
        }

        .contact-card {
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            transform: translateY(0);
            transition-property: transform;
            transition-duration: 300ms;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            width: 90%; /* Restored previous mobile width */
            min-height: 24rem; /* Increased height */
        }

        .contact-card:hover {
            transform: translateY(-0.5rem);
        }

        .contact-card-content {
            padding: 2rem;
            text-align: center;
        }

        .contact-card-header {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-icon-wrapper {
            background-color: var(--custom-blue);
            border-radius: 9999px;
            padding: 0.75rem;
            color: #fff;
        }

        .contact-icon-wrapper svg {
            height: 1.5rem;
            width: 1.5rem;
        }

        .contact-card-header h3 {
            font-size: 1.2rem; /* Reduced for mobile */
            font-weight: 700;
            color: var(--gray-800);
            margin-left: 1rem;
            margin-top: 0;
            margin-bottom: 0;
        }

        @media (min-width: 1020px) {
            .contact-card-header h3 {
                font-size: 1.5rem; /* Reduced for desktop */
            }
        }

        .contact-details {
            margin-top: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            color: var(--gray-600);
        }

        .contact-details p {
            font-size: 1rem; /* Reduced for mobile */
            font-weight: 600;
            color: var(--gray-900);
            margin: 0;
            text-align: left;
        }

        @media (min-width: 1020px) {
            .contact-details p {
                font-size: 1.25rem; /* Reduced for desktop */
            }
        }

        .contact-details p.secondary {
            color: var(--gray-500);
            font-weight: 400;
        }

        .contact-info-block {
            padding-top: 0.5rem;
        }

        .contact-info-block span {
            font-weight: 600;
            color: var(--gray-800);
        }

        /* Contact Form Section */
        .contact-form-section {
            background-color: #fff;
            padding: 5rem 0;
        }

        .contact-form-container {
            max-width: 48rem;
            margin-left: auto;
            margin-right: auto;
            padding: 0 1rem;
        }

        .contact-form-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .contact-form-header h2 {
            font-size: 1rem;
            color: var(--custom-purple);
            font-weight: 600;
            letter-spacing: 0.025em;
            text-transform: uppercase;
            margin: 0;
        }

        .contact-form-header p.title {
            margin-top: 0.5rem;
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--gray-900);
            letter-spacing: -0.025em;
            margin-bottom: 0;
        }

        @media (min-width: 640px) {
            .contact-form-header p.title {
                font-size: 3rem;
                line-height: 1;
            }
        }

        .contact-form-header p.subtitle {
            margin-top: 1rem;
            max-width: 42rem;
            margin-left: auto;
            margin-right: auto;
            font-size: 1.25rem;
            color: var(--gray-500);
            margin-bottom: 0;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .contact-form label.sr-only {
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

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            background-color: var(--gray-100);
            border: 1px solid transparent;
            transition: border-color 0.15s ease-in-out, background-color 0.15s ease-in-out;
            box-sizing: border-box;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--blue-500);
            background-color: #fff;
            outline: none;
            box-shadow: none;
        }

        .contact-form textarea {
            min-height: 8rem;
            resize: vertical;
        }

        .contact-form-submit-wrapper {
            text-align: center;
        }

        .contact-form-submit-button {
            width: 100%;
            background-color: var(--blue-600);
            color: #fff;
            font-weight: 700;
            padding: 0.75rem 2rem;
            border-radius: 0.5rem;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .contact-form-submit-button:hover {
            background-color: var(--blue-700);
        }

        .contact-form-submit-button:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
        }

        @media (min-width: 768px) {
            .contact-form-submit-button {
                width: auto;
            }
        }

    .hero-bottom{
            height: 3rem; /* Match About.php */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2), 0 2px 4px -1px rgba(0, 0, 0, 0.1); /* shadow-md */
            margin-bottom: 3rem; /* Match About.php */
            background-color: white;
        }

        /* Footer */
       
        /* .contact-item {
            display: flex;
            align-items: center;
            column-gap: 0.5rem;
            font-size: 0.9rem; 
        } */

        /* @media (min-width: 768px) {
            .contact-item {
                font-size: 1rem;
            }
        } */

        /* .contact-item .material-icons {
            font-size: 1.25rem; 
        }

        @media (min-width: 768px) { 
            .contact-item .material-icons {
                font-size: 1.5rem;
            }
        }

        .contact-number,
        .contact-email {
            font-weight: 600;
        }

        .contact-separator {
            font-size: 1rem; 
            font-weight: 700;
        }

        @media (min-width: 768px) { 
            .contact-separator {
                font-size: 1.125rem;
            }
        } */


        
    </style>
    <!-- <script>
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
    </script> -->
</head>
<body>
<?php include 'header.php'; ?>
    <main>
        <section class="page-hero">
            <h1>Contact Us</h1>
            <div class="breadcrumb">
                <a href="index.php" class="breadcrumb-item">Home</a>
                <span class="breadcrumb-item">/ Contact Us</span>
            </div>
        </section>
        <div class="hero-bottom"></div>
        <section class="contact-cards-section">
            <div class="contact-cards-container">
                <div class="section-header">
                    <h2>Our Contacts</h2>
                    <p class="title">We are always in support</p>
                    <p class="subtitle">Get in touch with us for any inquiries.</p>
                </div>
                <div class="contact-cards-grid">
                    <div class="contact-card">
                        <div class="contact-card-content">
                            <div class="contact-card-header">
                                <div class="contact-icon-wrapper">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                </div>
                                <h3>Contact Details</h3>
                            </div>
                            <div class="contact-details">
                                <p>Er. J. Jensin Joshua</p>
                                <p class="secondary">General Secretary</p>
                                <p class="secondary">1/4, VOC, Padur, Chennai - 603 103, Tamil Nadu, India</p>
                                <div class="contact-info-block">
                                    <p><span class="font-semibold">Phone:</span> +91-9791933250, +91-8778586049</p>
                                    <p><span class="font-semibold">E-mail:</span> support@sampindia.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-card-content">
                            <div class="contact-card-header">
                                <div class="contact-icon-wrapper">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                </div>
                                <h3>Membership Queries</h3>
                            </div>
                            <div class="contact-details">
                                <p>Er. J. Jensin Joshua</p>
                                <p class="secondary">General Secretary, Membership In-charge - SAMP</p>
                                <p class="secondary">For any Membership Related-Queries, please contact:</p>
                                <div class="contact-info-block">
                                    <p><span class="font-semibold">Mobile:</span> +91 - 9791933250</p>
                                    <p><span class="font-semibold">E-mail:</span> membershipsamp@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- <section class="contact-form-section">
            <div class="contact-form-container">
                <div class="contact-form-header">
                    <h2>Contact Form</h2>
                    <p class="title">Get In Touch</p>
                    <p class="subtitle">Fill out the form below and we will get back to you as soon as possible.</p>
                </div>
                <form class="contact-form">
                    <div>
                        <label class="sr-only" for="name">Name</label>
                        <input id="name" name="name" placeholder="Your Name" type="text"/>
                    </div>
                    <div>
                        <label class="sr-only" for="email">Email</label>
                        <input id="email" name="email" placeholder="Your Email" type="email"/>
                    </div>
                    <div>
                        <label class="sr-only" for="phone">Phone Number</label>
                        <input id="phone" name="phone" placeholder="Your Phone Number" type="tel"/>
                    </div>
                    <div>
                        <label class="sr-only" for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Your Message" rows="4"></textarea>
                    </div>
                    <div class="contact-form-submit-wrapper">
                        <button class="contact-form-submit-button" type="submit">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </section> -->
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>
