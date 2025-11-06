<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>SAMP - Society for Aerospace and Mechanical Professionals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <!-- <link href="about.php" rel="prefetch"/> -->
    <style>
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

        }
    }

    @media (min-width: 768px) { /* md */
        .container, .containerf {
            width: 90%;
            /* margin-top: 10vh; */
        }
    }

    /* @media (min-width: 1024px) { 
        .container, .containerf {
            width: 75%;
        } 
    }*/

    /* Header Top Bar */
    .header-top-bar {
        background-color: #1e40af;
        color: #ffffff;
        font-size: 1rem; /* Default for mobile */
        padding-top: 0.2rem;
        padding-bottom: 0.2rem;
    }

    .header-top-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-left: 1rem; /* Adjusted for mobile */
        padding-right: 1rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for header top bar */
    @media (max-width: 400px) {
        .header-top-bar {
            font-size: 1rem; /* Smaller font for very small screens */
            padding: 0.3rem 0;
        }
        .header-top-content {
            flex-direction: column; /* Stack contact info and social links */
            align-items: flex-start;
            gap: 0.25rem;
            padding: 0.5rem 1rem;
        }
        .contact-info span + span {
            margin-left: 0.5rem; /* Reduce gap for small screens */
        }
        .social-links {
            justify-content: flex-start;
            width: 100%;
        }
    }

    @media (min-width: 768px) { /* md */
        .header-top-bar {
            font-size: 0.75rem;
        }
        .header-top-content {
            flex-direction: row;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    }

    .contact-info span + span {
        margin-left: 1rem;
    }

    .contact-icon {
        font-size: 0.875rem; /* text-sm */
        vertical-align: middle;
    }

    .social-links {
        display: flex;
        align-items: center;
        column-gap: 0.75rem; /* space-x-3 */
    }

    .social-icon {
        color: #ffffff;
        transition-property: color;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
    }

    .social-icon:hover {
        color: #facc15;
    }

    .icon-size {
        width: 2rem;
        height: 2rem;
    }

    /* Header Main Nav */
    .main-header {
        background-color: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        position: sticky;
        top: 0;
        z-index: 50;
    }

    .main-nav-content {
        /* padding-top: 0.75rem; Adjusted for mobile */
        /* padding-bottom: 0.75rem; Adjusted for mobile */
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-left: 0.5rem; /* Adjusted for mobile */
        padding-right: 0.5rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for main nav */
    @media (min-width: 768px) { /* md */
        .main-nav-content {
            /* padding-top: 1rem; */
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }

    .logo-area {
        display: flex;
        align-items: center;
        column-gap: 0.5rem; /* space-x-2 */
        gap: 0.5rem; /* space-x-2 */
        height: 80px;
    }

    .logo-image{
        width: 4rem;
        height: 4rem;
    }

    .logo-text {

        color: #1e40af;
        font-weight: 700;
        font-size: 1.7rem; 
        /* letter-spacing: 0.05em; */
    }

    /* Responsive adjustments for logo text */

    .logo-samp {
        position: relative;
        /* font-size: 1.5rem; Adjusted for mobile */
    }


    .logo-text {
        display: block;
        
    }

    .logo-text2{
        display: none;
        color: #1e40af;
        font-weight: 700;
        font-size: 2rem;
        padding:0
        /*letter-spacing: 0.05em;  */
    }

    @media (max-width:400px){
        .logo-text{
            display: none;
        }

        .logo-text2{
            display:block;
        }
    }

    @media (max-width: 900px) { /* md */
        .logo-text{
            display: none;
        }

        .logo-text2{
            display:block;
        }
    }

    .logo-dot {
        position: absolute;
        top: 1rem;
        right: -0.5rem;
        height: 0.5rem;
        width: 0.5rem;
        background-color: #facc15;
        border-radius: 9999px;
    }

    /* @media (max-width: 400px) {
        .logo-dot {
            top: 4rem;
            right: 1rem;
        }
    } */

    @media (max-width: 1024px) { /* md */
        .logo-dot {
            top: 8.5rem;
            right: 14rem;
        }
    }

    .nav-links {
        display: none; /* hidden by default (mobile-first) */
        align-items: center;
        column-gap: 1rem; /* Adjusted for mobile */
        font-size: 0.4rem;
        font-weight: 500;
        color: #374151;
    }

    /* Responsive adjustments for nav links */
    @media (max-width: 768px) { /* md */
        .nav-links {
            display: none; /* Show on desktop */
            column-gap: 2rem;
        }
    }

    @media (max-width: 1020px) { /* lg */
        .nav-links {
            display: none; /* Show on desktop */
            column-gap: 2rem;
        }
    }

    .nav-item {
        color: #1e40af;
        transition-property: color;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
        background-color: transparent; /* Ensure no background color */
        border: none; /* Ensure no border */
        font-size: 1.3rem; /* Adjusted for mobile */
        font-weight: bold;
        transition: color 0.3s ease, transform 0.3s ease; /* Smooth transition for hover */
        cursor: pointer;
    }

    .nav-item:hover {
        color: #6a81cdff;
        transform: translateY(-2px);
    }

    /* Responsive adjustments for nav item */
    @media (max-width: 768px) { /* md */
        .nav-item {
            font-size: 1.2rem;
        }
    }

    /* Dropdown Menu */
    .group {
        position: relative;
    }

    .group .dropdown-menu {
        display: none; /* hidden */
        position: absolute;
        background-color: #ffffff;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        border-radius: 0.375rem;
        margin-top: 0rem;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        width: 10rem; /* Adjusted for mobile */
        z-index: 10; /* Ensure it appears above other content */
    }

    /* Responsive adjustments for dropdown menu */
    @media (min-width: 768px) { /* md */
        .group .dropdown-menu {
            width: 12rem;
        }
    }

    .group:hover .dropdown-menu {
        display: block;
    }

    .nav-dropdown-toggle {
        display: flex;
        align-items: center;
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        color: inherit;
        font-size: inherit;
        font-weight: inherit;
        line-height: inherit;
    }

    .dropdown-icon {
        font-size: 1rem;
        margin-left: 0.25rem;
    }

    .dropdown-item {
        display: block;
        padding: 0.5rem 1rem;
        font-size: 1.2rem;
        color: #374151;
        text-decoration: none;
        transition-property: background-color;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
    }

    .dropdown-item:hover {
        background-color: #eff6ff;
    }

    .mobile-menu-button {
        display: flex; /* Show by default for mobile-first */
        align-items: center;
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        color: #374151; /* Default gray text */
        font-size: 1.5rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for mobile menu button */
    @media (min-width: 1024px) { /* md */
        .mobile-menu-button {
            display: none; /* Hide on desktop */
        }
    }



    .mobile-menu-button {
            display: block; /* visible on small screens */
            padding: 0.5rem; /* p-2 */
            color: #4b5563; /* text-gray-700 */
            border: none;
            background: none;
            cursor: pointer;
            outline: none;
            border-radius: 0.375rem; /* rounded-md */
            transition: color 0.2s ease-in-out;
        }

        .mobile-menu-button:hover {
            color: #2563eb; /* hover:text-blue-600 */
        }

        .mobile-menu-button .material-icons {
            font-size: 1.875rem; /* text-3xl */
        }


        /* Mobile Menu Overlay */
        #mobile-menu-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5); bg-black bg-opacity-50
            z-index: 40; /* z-40 */
            display: none; /* hidden by default */
        }

        /* Mobile Menu Content */
        #mobile-menu-content {
            position: absolute;
            top: 80%; /* top-full */
            right: 1rem; /* right-4 */
            margin-top: 0.5rem; /* mt-2 */
            width: 16rem; /* w-64 */
            background-color: #ffffff;
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); /* shadow-xl */
            padding: 0.5rem 0; /* py-2 */
            z-index: 50; /* z-50 */
            display: none; /* hidden by default */
            flex-direction:column;
        }

        /* Mobile Menu Links */
        #mobile-menu-content a {
            display: block;
            padding: 0.75rem 1rem; /* px-4 py-3 */
            color: #374151; /* text-gray-800 */
            font-weight: 500; /* font-medium */
            border-radius: 0.375rem; /* rounded-md */
            transition: background-color 0.2s ease-in-out, color 0.2s ease-in-out;
        }

        #mobile-menu-content a:hover {
            background-color: #eff6ff; /* hover:bg-blue-50 */
            color: #2563eb; /* hover:text-blue-600 */
        }

        /* Mobile Dropdown Toggle Button */
        #mobile-dropdown-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            text-align: left;
            padding-right: 0.75rem;
            padding-left: 0.75rem; /* px-4 py-3 */
            padding-top: 0; /* px-4 py-3 */
            color: #374151; /* text-gray-800 */
            font-weight: 500; /* font-medium */
            background: none;
            border: none;
            cursor: pointer;
            outline: none;
            border-radius: 0.375rem; /* rounded-md */
            transition: background-color 0.2s ease-in-out, color 0.2s ease-in-out;
        }

        #mobile-dropdown-toggle:hover {
            background-color: #eff6ff; /* hover:bg-blue-50 */
            color: #2563eb; /* hover:text-blue-600 */
        }

        #mobile-dropdown-toggle .dropdown-icon {
            font-size: 1rem; /* text-base */
            margin-left: 0.25rem; /* ml-1 */
            transition: transform 0.2s ease-in-out;
        }

        /* Mobile Dropdown Menu */
        #mobile-dropdown-menu {
            padding-left: 1.5rem; /* pl-6 */
            border-left: 2px solid #bfdbfe; /* border-l-2 border-blue-200 */
            margin-left: 1rem; /* ml-4 */
            padding-bottom: 0.5rem; /* Add some bottom padding for spacing */
        }

        /* Mobile Dropdown Items */
        #mobile-dropdown-menu a {
            display: block;
            padding: 0.5rem 1rem; /* px-4 py-2 */
            color: #4b5563; /* text-gray-700 */
            border-radius: 0.375rem; /* rounded-md */
            transition: background-color 0.2s ease-in-out, color 0.2s ease-in-out;
        }

        #mobile-dropdown-menu a:hover {
            background-color: #eff6ff; /* hover:bg-blue-50 */
            color: #2563eb; /* hover:text-blue-600 */
        }

        /* Media Query for Desktop View (md breakpoint: 768px) */
        /* @media (min-width: 768px) {
            .nav-links {
                display: flex;
            }

            .mobile-menu-button {
                display: none; 
            }

            #mobile-menu-content {
                display: none !important;
                flex-wrap: wrap;
            }

            #mobile-menu-overlay {
                display: none !important;
            }
        } */

         @media (min-width: 1024px) {
            .nav-links {
                display: flex; /* visible on medium and up screens */
            }

            .mobile-menu-button {
                display: none; /* hidden on medium and up screens */
            }

            #mobile-menu-content {
                display: none !important; /* ensure mobile menu is hidden on desktop */
                flex-wrap: wrap;
            }

            #mobile-menu-overlay {
                display: none !important; /* ensure overlay is hidden on desktop */
            }
        }
        
        .hidden{
            display: none !important; /* Utility class to hide elements */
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
<header class="main-header">
        <div class="header-top-bar">
            <div class="header-top-content">
                <div class="contact-info">
                    <span>President: <i class="material-icons contact-icon">call</i>+91 99447 79402</span>
                    <span class="ml-4">General Secretary: <i class="material-icons contact-icon">call</i>+91 99403 85988</span>
                </div>
                <div class="social-links">
                    <a class="social-icon" href="#"><svg aria-hidden="true" class="icon-size" fill="currentColor" viewBox="0 0 24 24"><path clip-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" fill-rule="evenodd"></path></svg></a>
                    <a class="social-icon" href="#"><svg aria-hidden="true" class="icon-size" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.71v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg></a>
                    <a class="social-icon" href="#"><svg aria-hidden="true" class="icon-size" fill="currentColor" viewBox="0 0 24 24"><path clip-rule="evenodd" d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H6.332C3.943 1 2 2.943 2 5.332v13.336C2 21.058 3.943 23 6.332 23h11.336C20.058 23 22 21.058 22 18.668V5.332C22 2.943 20.058 1 17.668 1z" fill-rule="evenodd"></path></svg></a>
                </div>
            </div>
        </div>
<nav class="main-nav-content">
        <!-- Logo Area -->
        <div class="logo-area">
            <img class="logo-image" src="img/logo-image.png"/>
            <div class="logo-text">
                <span class="logo-samp"><p class="logo-title1"><pre style="margin-block: 0;margin-inline: 0;">SOCIETY FOR AEROSPACE & MECHANICAL PROFESSIONALS</pre></p>
                    <!-- Small blue dot next to SAMP -->
                    <span class="logo-dot"></span>
                </span>
            </div>
            <div class="logo-text2">
                <span class="logo-samp2"><p class="logo-title2"><pre>SAMP</pre>
                    <!-- Small blue dot next to SAMP -->
                    <span class="logo-dot"></span>
                </span>
            </div>
        </div>

        <!-- Desktop Navigation Links (hidden on small screens, visible on medium and up) -->
        <div class="nav-links">
            <a href="index.php"><button class="nav-item">Home</button></a>
            <a href="about.php"><button class="nav-item">About Us</button></a>
            <a href="office-bearers.php"><button class="nav-item">Office Bearers</button></a>
            
            
            <!-- Membership Dropdown for Desktop -->
            <div class="relative group">
                <button class="nav-item">
                    Membership &#9207;
                </button>
                <!-- Dropdown Menu Content (hidden by default, shown on hover) -->
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="membership.php#benefits">Benefits</a>
                    <a class="dropdown-item" href="membership.php#membership-types">Types of Membership</a>
                    <a class="dropdown-item" href="membership.php#cta">Become a Member</a>
                    <a class="dropdown-item" href="membership.php#cta">Become a Corporate Member</a>
                </div>
            </div>
            <a href="activities.php"><button class="nav-item">Activities</button></a>
            <a href="contact.php"><button class="nav-item">Contact Us</button></a>
        </div>


        <!-- Mobile Menu Button (visible on small screens, hidden on medium and up) -->
        <button id="mobile-menu-button" class="mobile-menu-button" onclick="toggleMobileMenu()">
            <span class="material-icons" id="material-icons" onclick="toggleMobileMenu()">menu</span>
        </button>

        <!-- Mobile Menu Overlay (for closing menu when clicking outside) -->
        <div id="mobile-menu-overlay"></div>

        <!-- Mobile Menu Content (hidden by default, appears on mobile menu button click) -->
        <div id="mobile-menu-content" >
            <a class="block" href="index.php"><button class="nav-item">Home</button></a>
            <a class="block" href="about.php"><button class="nav-item">About Us</button></a>
            <a class="block" href="office-bearers.php"><button class="nav-item">Office Bearers</button></a>

            <!-- Membership Dropdown for Mobile -->
            <div class="relative">
                <button id="mobile-dropdown-toggle" class="nav-item">
                    <pre> <b class="nav-item">Membership</b></pre><span class="material-icons dropdown-icon">expand_more</span>
                </button>
                <!-- Mobile Dropdown Menu Content (hidden by default, shown on click) -->
                <div id="mobile-dropdown-menu" class="hidden">
                    <a class="dropdown-item" href="membership.php#benefits">Benefits</a>
                    <a class="dropdown-item" href="membership.php#membership-types">Types of Membership</a>
                    <a class="dropdown-item" href="membership.php#cta">Become a Member</a>
                    <a class="dropdown-item" href="membership.php#cta">Become a Corporate Member</a>
                </div>
            </div>
            <a class="block" href="activities.php"><button class="nav-item">Activities</button></a>
            <a class="block" href="contact.php"><button class="nav-item">Contact Us</button></a>
        </div>
    </nav>
    </header>