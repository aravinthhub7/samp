<head>
    <meta charset="utf-8"/>
    <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect"/>
    <link as="style" href="https://fonts.googleapis.com/css2?display=swap&amp;family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&amp;family=Space+Grotesk%3Awght%40400%3B500%3B700" onload="this.rel='stylesheet'" rel="stylesheet"/>
    <title>Stitch Design</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <style>
        .containerf {
            width: 90%;
            margin-left: auto;
            margin-right: auto;
            margin-top: 5vh; /* Adjusted for better mobile spacing */
            padding: 0 1rem; /* Added horizontal padding for mobile */
        }

        .main-footer {
            background-color: #1e3a8a; /* Color from index.php */
            color: #ffffff;
            padding-bottom: 2rem; /* Adjusted for mobile */
        }


        .footer-promo-box {
            background-color: #facc15;
            color: #1e3a8a;
            border-radius: 0.75rem;
            padding: 1.5rem; /* Adjusted for mobile */
            margin-top: -4rem; /* Adjusted for mobile */
            margin-bottom: 2rem; /* Adjusted for mobile */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 20;
            display: flex;
            flex-direction: column; /* Stack vertically on mobile */
            justify-content: space-around;
            align-items: center;
            text-align: center;
        }

        @media (min-width: 768px) { /* md */
            .footer-promo-box {
                padding: 2rem;
                margin-top: -6rem;
                margin-bottom: 3rem;
                flex-direction: row; /* Side-by-side on desktop */
                text-align: left;
            }
        }

        .footer-promo-content {
            margin-bottom: 1rem; /* Adjusted for mobile */
        }

        }

        .footer-promo-title {
            font-weight: 700;
            font-size: 1.1rem; /* Reduced for mobile */
        }

        @media (min-width: 768px) { /* md */
            .footer-promo-title {
                font-size: 1.2rem; /* Reduced for desktop */
            }
        }

        .footer-promo-subtitle {
            color: #1e40af;
            font-size: 0.8rem; /* Reduced for mobile */
        }

        @media (min-width: 768px) { /* md */
            .footer-promo-subtitle {
                font-size: 0.9rem; /* Reduced for desktop */
            }
        }

        .footer-contact-details {
            display: flex;
            flex-direction: column; /* Stack vertically on mobile */
            align-items: center;
            row-gap: 0;
        }

        @media (min-width: 640px) { /* sm */
            .footer-contact-details {
                flex-direction: row; /* Side-by-side on small screens */
                row-gap: 0;
                column-gap: 1.5rem;
            }
        }

        .contact-item {
            display: flex;
            align-items: center;
            column-gap: 0.5rem;
            font-size: 0.8rem; /* Reduced for mobile */
        }

        @media (min-width: 768px) { /* md */
            .contact-item {
                font-size: 0.9rem; /* Reduced for desktop */
            }
        }

        .contact-item .material-icons {
            font-size: 1.1rem; /* Reduced for mobile */
        }

        @media (min-width: 768px) { /* md */
            .contact-item .material-icons {
                font-size: 1.25rem; /* Reduced for desktop */
            }
        }

        .contact-number,
        .contact-email {
            font-weight: 600;
        }

        .contact-separator {
            font-size: 0.9rem; /* Reduced for mobile */
            font-weight: 700;
        }

        @media (min-width: 768px) { /* md */
            .contact-separator {
                font-size: 1rem; /* Reduced for desktop */
            }
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr; /* Single column on mobile */
            gap: 1.5rem; /* Adjusted for mobile */
            padding-left: 1rem; /* Adjusted for mobile */
            padding-right: 1rem; /* Adjusted for mobile */
        }

        /* Responsive adjustments for footer grid */
        @media (min-width: 640px) { /* sm */
            .footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)); /* Two columns on small screens */
                gap: 2rem;
            }
        }

        @media (min-width: 1024px) { /* lg */
            .footer-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr)); /* Four columns on large screens */
            }
        }

        .footer-logo {
            font-weight: 700;
            font-size: 1rem; /* Reduced for mobile */
            margin-bottom: 0.75rem; /* Adjusted for mobile */
        }

        /* Responsive adjustments for footer logo */
        @media (min-width: 768px) { /* md */
            .footer-logo {
                font-size: 1.1rem; /* Reduced for desktop */
                margin-bottom: 1rem;
            }
        }

        .footer-description {
            color: #bfdbfe;
            font-size: 0.75rem; /* Reduced for mobile */
        }

        /* Responsive adjustments for footer description */
        @media (min-width: 768px) { /* md */
            .footer-description {
                font-size: 0.8rem; /* Reduced for desktop */
            }
        }

        .footer-links-title {
            font-weight: 600;
            font-size: 1.25rem; /* Reduced for mobile */
            margin-bottom: 0.75rem; /* Adjusted for mobile */
        }

        .footer-address {
            margin-top: 0.5rem; /* Adjusted for mobile */
        }

        /* Responsive adjustments for footer links title */
        @media (min-width: 768px) { /* md */
            .footer-links-title {
                font-size: 1.5rem; /* Reduced for desktop */
                margin-bottom: 1rem;
            }
        }

        .footer-link-list {
            list-style: none;
            padding: 0;
            margin: 0;
            row-gap: 0.4rem; /* Adjusted for mobile */
        }
        .footer-link-list li {
            margin-bottom: 0.4rem; /* Adjusted for mobile */
        }

        /* Responsive adjustments for footer link list */
        @media (min-width: 768px) { /* md */
            .footer-link-list {
                row-gap: 0.5rem;
            }
            .footer-link-list li {
                margin-bottom: 0.5rem;
            }
        }

        .footer-link {
            color: #bfdbfe;
            font-size: 0.95rem; /* Reduced for mobile */
            text-decoration: none;
            transition-property: color;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }

        .footer-map{
            width: 90%;
            height: 60%; /* Adjusted for mobile */
            border-radius: 0.75rem;
            margin-top: 1rem; /* Adjusted for mobile */
        }

        /* Responsive adjustments for footer link */
        @media (min-width: 768px) { /* md */
            .footer-link {
                font-size: 1.1rem; /* Reduced for desktop */
            }
        }

        .footer-link:hover {
            color: #ffffff;
        }

        .footer-social-links {
            display: flex;
            column-gap: 0.75rem; /* Adjusted for mobile */
        }

        /* Responsive adjustments for footer social links */
        @media (min-width: 768px) { /* md */
            .footer-social-links {
                column-gap: 1rem;
            }
        }

        .footer-social-icon {
            color: #bfdbfe;
            transition-property: color;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
            font-size: 1rem; /* Reduced for mobile */
        }

        /* Responsive adjustments for footer social icon */
        @media (min-width: 768px) { /* md */
            .footer-social-icon {
                font-size: 1.2rem; /* Reduced for desktop */
            }
        }

        .footer-social-icon:hover {
            color: #ffffff;
        }

        .footer-copyright {
            /* margin-top: 2rem; Adjusted for mobile */
            border-top: 1px solid #1e40af;
            padding-top: 1rem; /* Adjusted for mobile */
            text-align: center;
            font-size: 0.7rem; /* Reduced for mobile */

            color: #93c5fd;
        }

        /* Responsive adjustments for footer copyright */
        @media (min-width: 768px) { /* md */
            .footer-copyright {
                /* margin-top: 3rem; */
                padding-top: 1.5rem;
                font-size: 0.9rem; /* Reduced for desktop */

            }
        }

        /* New About Us Section Styles */
        .about-us-hero {
            background-color: #1e40af; /* bg-blue-800 */
            color: #ffffff;
            padding-top: 4rem; /* py-20 */
            padding-bottom: 5rem; /* py-20 */
            text-align: center;
            margin-bottom: 3rem; /* Added margin-bottom for spacing */
        }

        .about-us-hero h1 {
            font-size: 3rem; /* text-5xl */
            font-weight: 700; /* font-bold */
        }

        .about-us-hero p {
            margin-top: 0.75rem; /* mt-3 */
            font-size: 1.25rem; /* text-lg */
            opacity: 0.9; /* opacity-90 */
        }

        .about-us-hero .breadcrumb {
            margin-top: 1.5rem; /* mt-6 */
            font-size: 1rem; /* text-base */
        }

        .about-us-hero .breadcrumb a {
            color: #ffffff;
            text-decoration: none;
            opacity: 0.7; /* opacity-70 */
        }

        .about-us-hero .breadcrumb span {
            margin-left: 0.5rem; /* ml-2 */
            margin-right: 0.5rem; /* mr-2 */
            opacity: 0.7; /* opacity-70 */
        }
    </style>
    <footer class="main-footer">
        <div class="containerf">
            <div class="footer-grid">
                
                <div class="footer-links">
                    <h4 class="footer-links-title">Quick Links</h4>
                    <ul class="footer-link-list">
                        <li><a class="footer-link" href="about.php">About Us</a></li>
                        <li><a class="footer-link" href="events.php">Events</a></li>
                        <li><a class="footer-link" href="membership.php">Membership</a></li>
                        <li><a class="footer-link" href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4 class="footer-links-title">Legal</h4>
                    <ul class="footer-link-list">
                        <li><a class="footer-link" href="#">Privacy Policy</a></li>
                        <li><a class="footer-link" href="#">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4 class="footer-links-title">Follow Us</h4>
                    <div class="footer-social-links">
                        <a class="footer-social-icon" href="#"><svg aria-hidden="true" class="icon-size" fill="currentColor" viewBox="0 0 24 24"><path clip-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" fill-rule="evenodd"></path></svg></a>
                        <a class="footer-social-icon" href="#"><svg aria-hidden="true" class="icon-size" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.71v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg></a>
                        <a class="footer-social-icon" href="#"><svg aria-hidden="true" class="icon-size" fill="currentColor" viewBox="0 0 24 24"><path clip-rule="evenodd" d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H6.332C3.943 1 2 2.943 2 5.332v13.336C2 21.058 3.943 23 6.332 23h11.336C20.058 23 22 21.058 22 18.668V5.332C22 2.943 20.058 1 17.668 1z" fill-rule="evenodd"></path></svg></a>
                    </div>
                </div>
                <div class="footer-address">
                    <h3 class="footer-links-title">Address</h3>
                    <p class="footer-description">1/4, VOC, Padur, Chennai - 603 103, Tamil Nadu, India</p>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3889.0426999095844!2d80.1938595!3d12.9049759!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a525c05b02fd991%3A0x4fc30245c19585ba!2sSociety%20for%20Aerospace%20and%20Mechanical%20Professionals!5e0!3m2!1sen!2sin!4v1756818680424!5m2!1sen!2sin" width="300" height="200" style="border:2px solid white; border-radius:20px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>              </div>
            </div>
            
            <div class="footer-copyright">
                <p>© 2025 SAMP. All Rights Reserved. Powered by <a href="https://benxsolutions.in/" style="color: white; font-size: 14px;"><i>BENX SOLUTIONS</i></a></p>
            </div>
        </div>
    </footer>