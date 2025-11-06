<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>SAMP - Office Bearers</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <style>
        /* Color Variables */
        :root {
            --samp-blue: #0D47A1;
            --samp-light-blue: #1976D2;
            --samp-accent-blue: #42A5F5;
            --samp-yellow: #FFC107;

            /* From previous SAMP webpage (stitch-design-pure-css) for consistency */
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

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafb; /* bg-gray-50 */
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            color: #1f2937; /* text-gray-900 from previous SAMP webpage */
        }

        /* Header */
            .section-padding {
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
    /* @media (max-width: 640px) { 
        .section-padding, .containerf {
            width: 90%;
            margin-top: 8vh;
            animation-range: entry 0;
            animation: appearmobile linear;
            animation-timeline: view();
        }
    } */

    @media (min-width: 768px) { /* md */
        .container, .containerf {
            width: 90%;
            /* margin-top: 10vh; */
        }
    }

        @keyframes ani {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg)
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

    @keyframes appearmobile {
        from {
            opacity: 0.6;
            scale: 0.8;
        }
        to {
            opacity: 1;
            scale: 1;
        }
    }

    @keyframes zoom {
        from {
            transform: scale(0);
        }
        to {
            transform: scale(1.5);
        }
    }
        

        /* New Hero Section Styles (matching about-us-hero) */
        .page-hero {
            background-color: #1e40af; /* bg-blue-800 */
            color: #ffffff;
            padding-top: 2rem; /* Adjusted padding */
            padding-bottom: 2rem;
            padding-right: 1rem; 
            text-align: center;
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

        @media (min-width: 640px) {
            .page-hero h1 {
                font-size: 3rem; /* Desktop consistent */
            }
        }

        @media (min-width: 1024px) { /* desktop */
            .page-hero h1 {
                font-size: 5rem;
            }
        }

        .breadcrumb-item {
            font-size: 0.9rem; /* Reduced for mobile */
        }

        @media (min-width: 768px) {
            .breadcrumb-item {
                font-size: 1rem; /* Desktop */
            }
        }

        .page-hero p {
            margin-top: 0.75rem; /* mt-3 */
            font-size: 1rem; /* Reduced */
            opacity: 0.9; /* opacity-90 */
        }

        .page-hero .breadcrumb {
            margin-top: 1.5rem; /* mt-6 */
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

        .hero-bottom{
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

        .title-underline {
            width: 6rem; /* w-24 */
            height: 0.25rem; /* h-1 */
            background-color: var(--samp-accent-blue); /* bg-[var(--samp-accent-blue)] */
            margin-left: auto; /* mx-auto */
            margin-right: auto; /* mx-auto */
            margin-bottom: 3rem; /* mb-12 */
        }

        .grid-container {
            display: grid; /* grid */
            grid-template-columns: repeat(1, minmax(0, 1fr)); /* grid-cols-1 */
            gap: 2rem; /* gap-8 */
            justify-content: center; /* justify-center */
        }

        @media (min-width: 640px) { /* sm */
            .grid-container.advisory {
                grid-template-columns: repeat(2, minmax(0, 1fr)); /* sm:grid-cols-2 */
            }
            .grid-container.governing {
                grid-template-columns: repeat(2, minmax(0, 1fr)); /* sm:grid-cols-2 */
            }
        }

        @media (min-width: 768px) { /* md */
            .grid-container.advisory {
                grid-template-columns: repeat(3, minmax(0, 1fr)); /* md:grid-cols-3 */
            }
            .grid-container.governing {
                grid-template-columns: repeat(3, minmax(0, 1fr)); /* md:grid-cols-3 */
            }
        }

        @media (min-width: 1024px) { /* lg */
            .grid-container.advisory {
                grid-template-columns: repeat(4, minmax(0, 1fr)); /* lg:grid-cols-5 */
            }
            .grid-container.governing {
                grid-template-columns: repeat(4, minmax(0, 1fr)); /* lg:grid-cols-4 */
            }
        }

        .card {
            background-color: #ffffff; /* bg-white */
            padding: 1.8rem; /* p-6 */
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-lg */
            text-align: center; /* text-center */
            transform: scale(1); /* transform */
            transition-property: transform; /* transition-transform */
            transition-duration: 300ms; /* duration-300 */
            display: flex; /* Added flex display */
            flex-direction: column; /* Stack children vertically */
            justify-content: flex-end; /* Push content to the bottom */
            align-items: center; /* Center horizontally */
        }

        .card:hover {
            transform: scale(1.05); /* hover:scale-105 */
        }

        .card-img {
            width: 10rem; /* w-32 */
            height: 10rem; /* h-32 */
            border-radius: 9999px; /* rounded-full */
            border: 3px solid var(--primary-50);
            margin-left: auto; /* mx-auto */
            margin-right: auto; /* mx-auto */
            margin-bottom: 1rem; /* mb-4 */
            object-fit: cover; /* object-cover */
            /* text-align: inherit; */
            /* margin-top: 10px; */
        }

        .card-title {
            font-size: 1.2rem; /* text-lg */
            font-weight: 600; /* font-semibold */
            color: var(--samp-blue); /* text-[var(--samp-blue)] */
            margin-bottom: 0.5rem; /* Adjusted margin-bottom */
        }

        @media (min-width: 1020px) { /* md */
            .card-title {
                font-size: 1.5255rem; /* md:text-xl */
            }
        }

        .card-description {
            color: #4b5563; /* text-gray-600 */
            margin-bottom: 0; /* Ensure no extra margin at the bottom */
            font-size: 1rem; /* Reduced */
        }

        /* Governing Council Section specific */
        .governing-council-section {
            background-color: #f3f4f6; /* bg-gray-100 */
        }
        
    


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
<?php include 'header.php'; ?>
<section class="page-hero">
                <h1>Office Bearers</h1>
                <div class="breadcrumb">
                    <a href="index.php" class="breadcrumb-item">Home</a>
                    <span class="breadcrumb-item">/ Office Bearers</span>
                </div>
            </section>
            <div class="hero-bottom"></div>
<body>
   
    <main>
            
            <section class="section-padding">
                <div class="section-container">
                    <h2 class="section-title">Advisory Committee</h2>
                    <div class="title-underline"></div>
                    <div class="grid-container advisory">
                        <div class="card">
                            <img alt="No Image" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title">Prof. R. R. Elangovan</h3>
                            <p class="card-description">Rtd. Scientist - ISRO</p>
                        </div>
                        <div class="card">
                            <img alt="No image" class="card-img" src="img/no-image6.png" />
                            <h3 class="card-title"><pre>Dr. Manish Kotari</pre></h3>
                            <p class="card-description">Designation</p>
                        </div>
                        <div class="card">
                            <img alt="Mr. Sivasubramanian" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title">Mr. Sivasubramanian</h3>
                            <p class="card-description">Designation</p>
                        </div>
                        <div class="card">
                            <img alt="Mr. Dinesh Biswas" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title"><pre>Mr. Dinesh Biswas</pre></h3>
                            <p class="card-description">Designation</p>
                        </div>
                        <div class="card">
                            <img alt="Mr. Sudakar" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title"><pre>Mr. Sudakar</pre></h3>
                            <p class="card-description">Designation</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="section-padding governing-council-section">
                <div class="section-container">
                    <h2 class="section-title">Governing Council</h2>
                    <div class="title-underline"></div>
                    <div class="grid-container governing">
                        <div class="card">
                            <img alt="Dr. J. Arivudainambi" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title">Dr. J. Arivudainambi</h3>
                            <p class="card-description">President</p>
                        </div>
                        <div class="card">
                            <img alt="Dr. Ganesan" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title">Dr. Ganesan</h3>
                            <p class="card-description">Vice President</p>
                        </div>
                        <div class="card">
                            <img alt="Dr. Jensin Joshua" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title">Dr. Jensin Joshua</h3>
                            <p class="card-description">General Secretary</p>
                        </div>
                        <div class="card">
                            <img alt="Dr. Manivasagam" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title">Dr. Manivasagam</h3>
                            <p class="card-description">Head - Memberships</p>
                        </div>
                        <div class="card">
                            <img alt="Treasurer placeholder" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title">To be decided</h3>
                            <p class="card-description">Treasurer</p>
                        </div>
                        <div class="card">
                            <img alt="Joint Secretary placeholder" class="card-img" src="img/no-image6.png"/>
                            <h3 class="card-title">To be decided</h3>
                            <p class="card-description">Joint Secretary</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        <?php include 'footer.php'; ?>
</body>
</html>