<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Activities - Society for Aerospace &amp; Mechanical Professionals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f3f4f6; /* bg-gray-100 */
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem; /* px-4 */
            padding-right: 1rem; /* px-4 */
        }

        

        @media (min-width: 1024px) { /* lg */
            .container {
                max-width: 90%;
            }
        }

       

        /* Header Styles from index.php */
        


        /* Page hero (copied from about.php) */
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

        .hero-bottom{
            height: 3rem; /* Adjust height as needed for spacing */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-md */
            margin-bottom: 3rem;
            background-color: white;
        }

        /* Activities Section */
        .activities-section {
            padding-top: 4rem; /* py-16 */
            padding-bottom: 4rem; /* py-16 */
        }

        .activities-grid {
            padding-left: 1rem; /* px-4 */
            padding-right: 1rem; /* px-4 */
            gap: 1.5rem; /* space-y-6 */
        }

        .activity-card-wrapper {
            background-color: #ffffff; /* bg-white */
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3), 0 4px 6px -2px rgba(0, 0, 0, 0.3); /* shadow-lg */
            overflow: hidden; /* overflow-hidden */
            margin-bottom: 2rem; /* mb-6 */
        }

        .activity-toggle-button {
            width: 100%; /* w-full */
            display: flex; /* flex */
            justify-content: space-between; /* justify-between */
            align-items: center; /* items-center */
            padding: 1.5rem; /* p-6 */
            background-color: #f1f1f1ff; /* bg-gray-50 */
            text-align: left; /* text-left */
            border: none;
            cursor: pointer;
            font-size: 1.25rem; /* Reduced */
            font-weight: 600; /* font-semibold */
            color: #1e40af; /* text-blue-800 */
        }

        /* Styles for the Material Icon next to the title */
        .activity-toggle-button .flex.items-center .material-icons {
            font-size: 2rem; /* Reduced */
            margin-right: 0.5rem; /* Decreased from 0.75rem */
            color: #1e40af; /* text-blue-800 */
            transition: none; /* Ensure no rotation */
        }

        /* Responsive adjustments for section titles and icons */
        @media (max-width: 767px) {
            .activity-toggle-button {
                font-size: 1.05rem; /* Smaller font for titles on mobile */
                padding: 1rem; /* Adjust padding */
            }
            .activity-toggle-button .flex.items-center .material-icons {
                font-size: 1rem; /* Smaller icon size on mobile */
                margin-right: 0.25rem; /* Adjust margin */
            }
        }

        /* Ensure only the expand-icon rotates */
        .activity-toggle-button .expand-icon {
            transition: transform 0.3s ease; /* Smooth rotation for the expand icon */
        }

        .activity-toggle-button.collapsed .expand-icon {
            transform: rotate(180deg);
        }

        .activity-content {
            padding: 1.5rem; /* p-6 */
            display: block; /* Default to block for content */
            font-size: 1rem; /* Default font size */
        }

        @media (min-width: 1020px) { /* Desktop */
            .activity-content {
                font-size: 1.2rem; /* Reduced */
                padding: 1rem; /* Adjust padding */
            }
        }

        .activity-content.hidden {
            display: none;
        }

        .activity-content p {
            color: #4b5563; /* text-gray-600 */
            margin-bottom: 1.5rem; /* mb-6 */
        }

        .activity-card-scrollbar {
            overflow-y: auto; /* overflow-y-auto */
            height: 24rem; /* h-96 */
            padding-right: 1rem; /* pr-4 */
            gap: 1.5rem; /* space-y-6 */
        }

        .activity-card-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        .activity-card-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .activity-card-scrollbar::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        .activity-card-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .activity-item {
            display: flex; /* flex */
            background-color: #f9fafb; /* bg-gray-50 */
            border-radius: 0.5rem; /* rounded-lg */
            overflow: hidden; /* overflow-hidden */
            box-shadow: 3px 3px 6px 0 rgba(0, 0, 0, 0.2), 3px 3px 6px 0 rgba(0, 0, 0, 0.2); /* shadow */
            align-items: flex-start; /* Top-align children so content starts at the top */
            margin-bottom: 1.5rem; /* mb-6 */
        }

        .activity-item .image-grid-container {
            flex-shrink: 0; /* flex-shrink-0 */
            width: 40%; /* Adjusted width */
            display: grid; /* grid */
            grid-template-columns: repeat(2, minmax(0, 1fr)); /* grid-cols-2 */
            /* grid-template-rows: repeat(2, minmax(0, 1fr)); grid-rows-2 */
            gap: 0.5rem; /* Added gap between images */
            padding: 0.5rem; /* Added padding inside the image container */
            height: 20rem; /* Fixed height for the image grid */
            box-sizing: border-box; /* Include padding in width/height */
        }

        .activity-item .image-grid-container img {
            width: 100%; /* w-full */
            height: 100%; /* h-full */
            object-fit: cover; /* object-cover */
        }

        .activity-item .content-area {
            padding: 1.5rem; /* p-6 */
            display: flex; /* flex */
            flex-direction: column; /* flex-col */
            justify-content: flex-start; /* Start from the top of the card */
            flex-grow: 1; /* flex-grow */
        }

        /* Responsive adjustments for .activity-item */
        @media (max-width: 767px) { /* For screens smaller than md (768px) */
            .activity-item {
                flex-direction: column; /* Stack content and image vertically */
                align-items: flex-start; /* Align content to the start */
            }

            .activity-item .image-grid-container {
                width: 100%; /* Full width for image container */
                height: auto; /* Auto height to accommodate stacked images */
                grid-template-columns: 1fr; /* Single column for images */
                grid-template-rows: auto; /* Auto rows for images */
                padding: 1rem; /* Adjust padding */
            }

            .activity-item .image-grid-container img {
                height: 10rem; /* Fixed height for individual images on mobile */
            }

            .activity-item .content-area {
                width: 90%; /* Full width for content area */
                padding: 1rem; /* Adjust padding */
            }
        }

        .activity-item h3 {
            font-size: 1.5rem; /* text-xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-800 */
        }

        @media (min-width: 768px) {
            .activity-item h3 {
                font-size: 1.85rem; /* Increased from 2xl */
            }
        }

        .section-title{
            font-size: 1rem; /* Increased from 1.5rem */
            font-weight: 700; /* font-bold */
            display: flex;
            align-items: center; /* Center the title */
        }

        @media (min-width: 768px) { /* md */
            .section-title {
                font-size: 1.5rem; /* Reduced */
            }
        }

        .activity-item .date {
            font-size: 1.2rem; /* text-sm */
            color: #6b7280; /* text-gray-500 */
            margin-bottom: 0.5rem; /* mb-2 */
            margin-top: 0;
        }

        @media (min-width: 768px) {
            .activity-item .date {
                font-size: 1.2rem; /* Reduced */
            }
        }

        .activity-item p {
            color: #4b5563; /* text-gray-600 */
        }

        .internship-item {
            display: flex; /* flex */
            background-color: #f9fafb; /* bg-gray-50 */
            padding: 1.5rem; /* p-6 */
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 3px 3px 6px 0 rgba(0, 0, 0, 0.2), 3px 3px 6px 0 rgba(0, 0, 0, 0.2); /* shadow */
            align-items: flex-start; /* items-start */
            margin-bottom: 1.5rem; /* mb-6 */
        }

        .internship-item .icon-container {
            flex-shrink: 0; /* flex-shrink-0 */
            margin-right: 1.5rem; /* mr-6 */
            width: 4rem; /* w-16 */
            height: 4rem; /* h-16 */
            background-color: #dbeafe; /* bg-blue-100 */
            border-radius: 9999px; /* rounded-full */
            display: flex; /* flex */
            align-items: center; /* items-center */
            justify-content: center; /* justify-center */
        }

        .internship-item .icon-container .material-icons {
            font-size: 2rem; /* Decreased from 2.5rem */
            color: #1e40af; /* text-blue-800 */
        }

        

        .internship-item .details-area {
            flex-grow: 1; /* flex-grow */
        }

        .internship-item .details-area h3 {
            font-size: 1.5rem; /* text-xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-800 */
        }

        @media (min-width: 768px) {
            .internship-item .details-area h3 {
                font-size: 1.85rem; /* Increased from 2xl */
            }
        }

        .internship-item .company-info {
            display: flex; /* flex */
            align-items: center; /* items-center */
            color: #4b5563; /* text-gray-600 */
            margin-top: 0.5rem; /* my-2 */
            margin-bottom: 0.5rem; /* my-2 */
        }

        .internship-item .company-info .material-icons {
            font-size: 1.2rem; /* Decreased from 1rem */
            margin-right: 0.4rem; /* Decreased from 0.5rem */
        }

        .internship-item .location-date {
            display: flex; /* flex */
            justify-content: space-between; /* justify-between */
            align-items: center; /* items-center */
            color: #4b5563; /* text-gray-600 */
            font-size: 1rem; /* text-sm */
        }

        .internship-item .location-date div {
            display: flex; /* flex */
            align-items: center; /* items-center */
        }

        .internship-item .location-date .material-icons {
            font-size: 0.9rem; /* Decreased from 1rem */
            margin-right: 0.4rem; /* Decreased from 0.5rem */
        }

        .internship-item .description {
            color: #4b5563; /* text-gray-600 */
            margin-top: 0.75rem; /* mt-3 */
        }

        .internship-item button {
            margin-top: 1rem; /* mt-4 */
            background-color: #1e40af; /* bg-blue-800 */
            color: #ffffff; /* text-white */
            padding-top: 0.5rem; /* py-2 */
            padding-bottom: 0.5rem; /* py-2 */
            padding-left: 1rem; /* px-4 */
            padding-right: 1rem; /* px-4 */
            border-radius: 0.375rem; /* rounded-md */
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease; /* transition duration-300 */
        }

        .internship-item button:hover {
            background-color: #1e3a8a; /* hover:bg-blue-900 */
        }

        /* Responsive adjustments for .internship-item */
        @media (max-width: 767px) { /* For screens smaller than md (768px) */
            .internship-item {
                flex-direction: column; /* Stack content and icon vertically */
                align-items: flex-start; /* Align items to the start */
                text-align: left; /* Justify content left */
            }

            .internship-item .icon-container {
                margin-right: 0; /* Remove right margin */
                margin-bottom: 1rem; /* Add bottom margin for spacing */
                align-self: flex-start; /* Align icon to the start */
            }

            .internship-item .details-area {
                width: 100%; /* Full width for details area */
                text-align: left; /* Ensure text is left-aligned */
            }

            .internship-item .company-info,
            .internship-item .location-date {
                justify-content: flex-start; /* Justify content to the left */
            }
        }

        .study-tour-item {
            display: flex; /* flex */
            align-items: flex-start; /* Top-align children */
            background-color: #f9fafb; /* bg-gray-50 */
            padding: 1rem; /* p-4 */
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 3px 3px 6px 0 rgba(0, 0, 0, 0.2), 3px 3px 6px 0 rgba(0, 0, 0, 0.2); /* shadow */
            margin-bottom: 1.5rem; /* mb-6 */
        }

        .study-tour-item .content-area {
            flex-grow: 1; /* flex-grow */
        }

        .study-tour-item h3 {
            font-size: 1.5rem; /* text-xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-800 */
        }

        @media (min-width: 768px) {
            .study-tour-item h3 {
                font-size: 1.85rem; /* Increased from 2xl */
            }
        }

        .study-tour-item p {
            color: #4b5563; /* text-gray-600 */
            margin-top: 0.5rem; /* mt-2 */
        }

        .study-tour-item img {
            width: 15rem; /* w-40 */
            height: 10rem; /* h-24 */
            object-fit: cover; /* object-cover */
            border-radius: 0.375rem; /* rounded-md */
            margin-left: 1.5rem; /* ml-6 */
        }

        /* Responsive adjustments for .study-tour-item */
        @media (max-width: 767px) { /* For screens smaller than md (768px) */
            .study-tour-item {
                flex-direction: column; /* Stack content and image vertically */
                align-items: flex-start; /* Align content to the start */
            }

            .study-tour-item .content-area {
                width: 100%; /* Full width for content area */
                padding-bottom: 1rem; /* Add padding below content */
            }

            .study-tour-item img {
                width: 100%; /* Full width for image */
                height: 10rem; /* Fixed height for image */
                margin-left: 0; /* Remove left margin */
                margin-top: 1rem; /* Add top margin */
            }
        }

        .conference-workshop-item {
            display: flex; /* flex */
            align-items: flex-start; /* Top-align children */
            background-color: #f9fafb; /* bg-gray-50 */
            padding: 1rem; /* p-4 */
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 3px 3px 6px 0 rgba(0, 0, 0, 0.2), 3px 3px 6px 0 rgba(0, 0, 0, 0.2); /* shadow */
            margin-bottom: 1.5rem; /* mb-6 */
        }

        .conference-workshop-item .content-area {
            flex-grow: 1; /* flex-grow */
        }

        .conference-workshop-item h3 {
            font-size: 1.5rem; /* text-xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-800 */
        }

        @media (min-width: 768px) {
            .conference-workshop-item h3 {
                font-size: 1.85rem; /* Increased from 2xl */
            }
        }

        .conference-workshop-item p {
            color: #4b5563; /* text-gray-600 */
            margin-top: 0.5rem; /* mt-2 */
        }

        .conference-workshop-item img {
            width: 15rem; /* w-40 */
            height: 10rem; /* h-24 */
            object-fit: cover; /* object-cover */
            border-radius: 0.375rem; /* rounded-md */
            margin-left: 1.5rem; /* ml-6 */
        }

        /* Responsive adjustments for .conference-workshop-item */
        @media (max-width: 767px) { /* For screens smaller than md (768px) */
            .conference-workshop-item {
                flex-direction: column-reverse; /* Stack content and image vertically, image above content */
                align-items: flex-start; /* Align content to the start */
            }

            .conference-workshop-item .content-area {
                width: 100%; /* Full width for content area */
                padding-top: 1rem; /* Add padding above content */
            }

            .conference-workshop-item img {
                width: 100%; /* Full width for image */
                height: 10rem; /* Fixed height for image */
                margin-left: 0; /* Remove left margin */
                margin-bottom: 1rem; /* Add bottom margin */
            }
        }

        /* Annual Report PDF download style */
.annual-report-item {
    display: flex;
    background-color: #f9fafb; /* bg-gray-50 */
    padding: 1rem; /* p-4 */
    border-radius: 0.5rem; /* rounded-lg */
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06); /* shadow */
    align-items: center; /* Center items vertically */
    margin-bottom: 2rem; /* p-4 */
}

.annual-report-item .details-grow {
    flex-grow: 1; /* flex-grow */
}

.annual-report-item h3 {
    font-size: 1.2rem; /* text-xl */
    font-weight: 700; /* font-bold */
    color: #1f2937; /* text-gray-800 */
    margin: 0;
}

@media (min-width: 768px) {
    .annual-report-item h3 {
        font-size: 1.5rem; /* Reduced */
    }
}

.annual-report-item .date {
    font-size: 1rem; /* text-sm */
    color: #6b7280; /* text-gray-500 */
    margin-top: 0.25rem;
}

@media (min-width: 768px) {
    .annual-report-item .date {
        font-size: 1.125rem; /* Reduced */
    }
}

.pdf-download :hover{
    cursor: pointer;
}


.annual-report-item .pdf-download {
    flex-shrink: 0;
    margin-left: 1rem;
}

.annual-report-item .pdf-download a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 4rem;
    height: 4rem;
    background-color: #ef4444; /* bg-red-500 */
    color: #ffffff; /* text-white */
    border-radius: 0.5rem;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.annual-report-item .pdf-download a:hover {
    background-color: #b91c1c; /* hover:bg-red-700 */
}

.annual-report-item .pdf-download i {
    font-size: 2.5rem; /* text-4xl */
}

.hero-bottom{
            height: 3rem; /* Adjust height as needed for spacing */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-md */
            margin-bottom: 3rem;
            background-color: white;
        }

    </style>
    <script>
    function toggleMobileMenu() {
        const mobileMenuContent = document.getElementById('mobile-menu-content');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        
        // Toggle 'mobile-menu-open' class on the content
        mobileMenuContent.classList.toggle('mobile-menu-open');
        // Toggle 'overlay-visible' class on the overlay
        mobileMenuOverlay.classList.toggle('overlay-visible');
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Attach click listener to the mobile menu button
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', toggleMobileMenu);
        }

        // Attach click listener to the material icon within the mobile menu button
        const materialIcon = document.getElementById('material-icons');
        if (materialIcon) {
            materialIcon.addEventListener('click', toggleMobileMenu);
        }

        // Attach click listener to the mobile menu overlay to close the menu
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        if (mobileMenuOverlay) {
            mobileMenuOverlay.addEventListener('click', toggleMobileMenu);
        }

        const mobileDropdownToggle = document.getElementById('mobile-dropdown-toggle');
        const mobileDropdownMenu = document.getElementById('mobile-dropdown-menu');
        if (mobileDropdownToggle && mobileDropdownMenu) {
            mobileDropdownToggle.addEventListener('click', function (e) {
                e.stopPropagation();
                mobileDropdownMenu.classList.toggle('mobile-dropdown-open'); // Toggle new class
                // Optionally rotate the arrow icon
                const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
                if (icon) {
                    icon.style.transform = mobileDropdownMenu.classList.contains('mobile-dropdown-open') ? 'rotate(180deg)' : '';
                }
            });
            // Optional: close dropdown when clicking outside
            document.addEventListener('click', function (e) {
                if (mobileDropdownMenu.classList.contains('mobile-dropdown-open')) {
                    if (!mobileDropdownMenu.contains(e.target) && !mobileDropdownToggle.contains(e.target)) {
                        mobileDropdownMenu.classList.remove('mobile-dropdown-open');
                        const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
                        if (icon) icon.style.transform = '';
                    }
                }
            });
        }

        const toggleButtons = document.querySelectorAll('.activity-toggle-button');

        toggleButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.dataset.target;
                const targetContent = document.getElementById(targetId);
                const expandIcon = button.querySelector('.expand-icon'); // Correctly targets the expand icon

                if (targetContent) {
                    targetContent.classList.toggle('hidden');
                    // Toggle the 'collapsed' class on the button, which will now only affect .expand-icon
                    button.classList.toggle('collapsed');
                }
            });
        });
    });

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

    // document.addEventListener('DOMContentLoaded', function () {
    // const mobileDropdownToggle = document.getElementById('mobile-dropdown-toggle');
    // const mobileDropdownMenu = document.getElementById('mobile-dropdown-menu');
    // if (mobileDropdownToggle && mobileDropdownMenu) {
    //     mobileDropdownToggle.addEventListener('click', function (e) {
    //         e.stopPropagation();
    //         mobileDropdownMenu.classList.toggle('hidden');
    //         // Optionally rotate the arrow icon
    //         const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
    //         if (icon) {
    //             icon.style.transform = mobileDropdownMenu.classList.contains('hidden') ? '' : 'rotate(180deg)';
    //         }
    //     });
    //     // Optional: close dropdown when clicking outside
    //     document.addEventListener('click', function (e) {
    //         if (!mobileDropdownMenu.classList.contains('hidden')) {
    //             if (!mobileDropdownMenu.contains(e.target) && !mobileDropdownToggle.contains(e.target)) {
    //                 mobileDropdownMenu.classList.add('hidden');
    //                 const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
    //                 if (icon) icon.style.transform = '';
    //             }
    //         }
    //     });
    // }
    // });

    function pdf(){
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        doc.save('img/Annual-Celestial-Event-Calendar-2025_Final.pdf')
    }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body class="bg-gray-100">
    <?php include 'header.php'; ?>
<main>
    <section class="page-hero">
        <h1>Activities</h1>
        <div class="breadcrumb">
            <a href="index.php" class="breadcrumb-item">Home</a>
            <span class="breadcrumb-item">/ Activities</span>
        </div>
    </section>
    <div class="hero-bottom"></div>
    <section class="activities-section">
        <div class="container activities-grid">
            <div class="activity-card-wrapper">
                <button class="activity-toggle-button collapsed" data-target="recent-events-content">
                    <div class="flex items-center">
                         <!-- This icon should not rotate -->
                        <h2 class="section-title"><i class="material-icons">event</i>Recent Events</h2>
                    </div>
                    <i class="material-icons expand-icon">expand_less</i> <!-- This icon should rotate -->
                </button>
                <div id="recent-events-content" class="activity-content hidden">
                    <p>SAMP organizes a variety of technical and non-technical events such as project expos, paper presentations, quizzes, and innovation challenges to encourage creative thinking and hands-on learning among members.</p>
                    <div class="activity-card-scrollbar">
                        <div class="activity-item">
                            <div class="image-grid-container">
                                <img alt="Project Expo Image 1" src="img/event1.png"/>
                                <img alt="Project Expo Image 2" src="img/event2.png"/>
                                <!-- <img alt="Project Expo Image 3" src="img/event3.png"/>
                                <img alt="Project Expo Image 4" src="img/event4.png"/> -->
                            </div>
                            <div class="content-area">
                                <h3>Project Expo 2023</h3>
                                <p class="date">October 28, 2023</p>
                                <p>An exhibition of innovative projects from students across various engineering disciplines, fostering a spirit of competition and learning.</p>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="image-grid-container">
                                <img alt="Innovation Challenge Image 1" src="img/event5.png"/>
                                <img alt="Innovation Challenge Image 2" src="img/event6.png"/>
                                <!-- <img alt="Innovation Challenge Image 3" src="img/event7.png"/>
                                <img alt="Innovation Challenge Image 4" src="img/event8.png"/> -->
                            </div>
                            <div class="content-area">
                                <h3>Innovation Challenge</h3>
                                <p class="date">November 15, 2023</p>
                                <p>A platform for students to present novel ideas and solutions to real-world problems, judged by a panel of industry experts.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="activity-card-wrapper">
                <button class="activity-toggle-button collapsed" data-target="internships-content">
                    <div class="flex items-center">
                        
                        <h2 class="section-title"><i class="material-icons">work</i>Internships</h2>
                    </div>
                    <i class="material-icons expand-icon">expand_less</i>
                </button>
                <div id="internships-content" class="activity-content hidden">
                    <p>The society collaborates with reputed industries and research centers to provide internship opportunities, helping students gain practical exposure and real-world engineering experience.</p>
                    <div class="activity-card-scrollbar">
                        <div class="internship-item">
                            <div class="icon-container">
                                <i class="material-icons">engineering</i>
                            </div>
                            <div class="details-area">
                                <h3>Mechanical Engineering Intern</h3>
                                <div class="company-info">
                                    <i class="material-icons">business</i>
                                    <span>Major Tech Corp</span>
                                </div>
                                <div class="location-date">
                                    <div>
                                        <i class="material-icons">location_on</i>
                                        <span>Bengaluru, India</span>
                                    </div>
                                    <div>
                                        <i class="material-icons">calendar_today</i>
                                        <span>June 2024 - Aug 2024</span>
                                    </div>
                                </div>
                                <p class="description">Assist in the design and development of mechanical components for next-generation products. Gain hands-on experience with CAD software and prototyping.</p>
                                <button>Contact Us</button>
                            </div>
                        </div>
                        <div class="internship-item">
                            <div class="icon-container">
                                <i class="material-icons">flight</i>
                            </div>
                            <div class="details-area">
                                <h3>Aerospace Research Intern</h3>
                                <div class="company-info">
                                    <i class="material-icons">business</i>
                                    <span>National Aerospace Laboratories</span>
                                </div>
                                <div class="location-date">
                                    <div>
                                        <i class="material-icons">location_on</i>
                                        <span>Hyderabad, India</span>
                                    </div>
                                    <div>
                                        <i class="material-icons">calendar_today</i>
                                        <span>May 2024 - July 2024</span>
                                    </div>
                                </div>
                                <p class="description">Work with leading scientists on cutting-edge aerospace projects, including aerodynamics, propulsion systems, and materials science.</p>
                                <button>Contact Us</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="activity-card-wrapper">
                <button class="activity-toggle-button collapsed" data-target="study-tour-content">
                    <div class="flex items-center">
                        
                        <h2 class="section-title"><i class="material-icons">map</i>Study Tour</h2>
                    </div>
                    <i class="material-icons expand-icon">expand_less</i>
                </button>
                <div id="study-tour-content" class="activity-content hidden">
                    <p>SAMP facilitates educational visits to the following areas:</p>
                    <div class="activity-card-scrollbar">
                        <div class="study-tour-item">
                            <div class="content-area">
                                <h3>Aerospace Industries</h3>
                                <p>Explore the manufacturing and assembly lines of leading aircraft and spacecraft companies.</p>
                            </div>
                            <img alt="Aerospace industry" src="img/aero.jpg"/>
                        </div>
                        <div class="study-tour-item">
                            <div class="content-area">
                                <h3>Mechanical Plants</h3>
                                <p>Witness heavy machinery in action and learn about industrial automation and quality control processes.</p>
                            </div>
                            <img alt="Mechanical plant" src="img/mech.jpg"/>
                        </div>
                        <div class="study-tour-item">
                            <div class="content-area">
                                <h3>Research Labs</h3>
                                <p>Visit state-of-the-art facilities where the future of engineering is being shaped.</p>
                            </div>
                            <img alt="Research lab" src="img/lab.jpg"/>
                        </div>
                        <div class="study-tour-item">
                            <div class="content-area">
                                <h3>Space Centers</h3>
                                <p>Get a behind-the-scenes look at launch facilities, mission control, and astronaut training centers.</p>
                            </div>
                            <img alt="Space center" src="img/centre.png"/>
                        </div>
                    </div>
                    <p class="text-gray-600 mt-6">offering members firsthand insight into industrial operations and advancements.</p>
                </div>
            </div>

            <!-- <div class="activity-card-wrapper">
                <button class="activity-toggle-button collapsed" data-target="conferences-workshops-content">
                    <div class="flex items-center">
                        
                        <h2 class="section-title"><i class="material-icons">groups</i>Conferences &amp; Workshops</h2>
                    </div>
                    <i class="material-icons expand-icon">expand_less</i>
                </button>
                <div id="conferences-workshops-content" class="activity-content hidden">
                    <p>SAMP supports the organization of national-level conferences and hands-on workshops on trending topics like robotics, propulsion systems, CAD/CAM, UAVs, and more, enhancing member knowledge and skills.</p>
                    <div class="activity-card-scrollbar">
                        <div class="conference-workshop-item">
                            <div class="content-area">
                                <h3>Robotics Workshop</h3>
                                <p>A hands-on workshop covering the fundamentals of robot design, construction, and programming.</p>
                            </div>
                            <img alt="Robotics workshop" src="img/robo.png"/>
                        </div>
                        <div class="conference-workshop-item">
                            <div class="content-area">
                                <h3>UAV Conference</h3>
                                <p>Leading experts discuss the latest advancements in Unmanned Aerial Vehicle technology and applications.</p>
                            </div>
                            <img alt="UAV conference" src="img/uav.jpg"/>
                        </div>
                        <div class="conference-workshop-item">
                            <div class="content-area">
                                <h3>CAD/CAM Seminar</h3>
                                <p>Learn advanced techniques in Computer-Aided Design and Manufacturing from industry professionals.</p>
                            </div>
                            <img alt="CAD/CAM seminar" src="img/cad.png"/>
                        </div>
                    </div>
                </div>

                
            </div> -->


            <div class="activity-card-wrapper">
                    <button class="activity-toggle-button collapsed" data-target="annual-content">
                        <div class="flex items-center">
                            
                            <h2 class="section-title"><i class="material-icons">insert_drive_file</i>Annual Reports</h2>
                        </div>
                        <i class="material-icons expand-icon">expand_less</i>
                    </button>
                    <div id="annual-content" class="activity-content hidden">
                        <p>Our annual reports provide a comprehensive overview of the society's activities, financial performance, and future plans. They are an essential resource for members and stakeholders to stay informed about our progress and achievements.</p>
                        <div class="activity-card-scrollbar">
                            <div class="annual-report-item">
                                <div class="details-grow">
                                    <h3>Annual Report 2023-2024</h3>
                                    <p class="date">Published: October 2024</p>
                                </div>
                                <div class="pdf-download">
                                    <a onclick="return pdf()" target="_blank" aria-label="Download 2023-2024 Annual Report">
                                        <i class="material-icons">description</i>
                                    </a>
                                </div>
                            </div>
                            <div class="annual-report-item">
                                <div class="details-grow">
                                    <h3>Annual Report 2022-2023</h3>
                                    <p class="date">Published: October 2023</p>
                                </div>
                                <div class="pdf-download">
                                    <a onclick="return pdf()" target="_blank" aria-label="Download 2022-2023 Annual Report">
                                        <i class="material-icons">description</i>
                                    </a>
                                </div>
                            </div>
                            <div class="annual-report-item">
                                <div class="details-grow">
                                    <h3>Annual Report 2021-2022</h3>
                                    <p class="date">Published: October 2022</p>
                                </div>
                                <div class="pdf-download">
                                    <a onclick="return pdf()" target="_blank" aria-label="Download 2021-2022 Annual Report">
                                        <i class="material-icons">description</i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </section>
</main>
    <?php include 'footer.php'; ?>
</body>
</html>
