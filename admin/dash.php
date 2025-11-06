<?php include("../db_conn.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>SAMP - Society for Aerospace and Mechanical Professionals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link rel="stylesheet" href="../css/side-bar.css">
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
            animation-range: entry 0;
            animation: appearmobile linear;
            animation-timeline: view();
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
        font-size: 0.75rem; /* Default for mobile */
        padding-top: 0.55rem;
        padding-bottom: 0.55rem;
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
            font-size: 0.6rem; /* Smaller font for very small screens */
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
        padding-top: 0.75rem; /* Adjusted for mobile */
        /* padding-bottom: 0.75rem; Adjusted for mobile */
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-left: 1rem; /* Adjusted for mobile */
        padding-right: 1rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for main nav */
    @media (min-width: 768px) { /* md */
        .main-nav-content {
            padding-top: 1rem;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    }

    .logo-area {
        display: flex;
        align-items: center;
        column-gap: 0.5rem; /* space-x-2 */
        gap: 1rem; /* space-x-2 */
    }

    .logo-image{
        width: 5rem;
        height: 5rem;
    }

    .logo-text {

        color: #1e40af;
        font-weight: 700;
        font-size: 2.25rem; 
        letter-spacing: 0.05em;
    }

    /* Responsive adjustments for logo text */

    .logo-samp {
        position: relative;
        font-size: 3rem; /* Adjusted for mobile */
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

    .logo-dot {
        position: absolute;
        top: -0.25rem;
        right: -0.5rem;
        height: 0.5rem;
        width: 0.5rem;
        background-color: #facc15;
        border-radius: 9999px;
    }

    @media (max-width: 400px) {
        .logo-dot {
            top: 3rem;
            right: 11rem;
        }
    }

    .nav-links {
        display: none; /* hidden by default (mobile-first) */
        align-items: center;
        column-gap: 1rem; /* Adjusted for mobile */
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        margin-top: -12px;
    }

    /* Responsive adjustments for nav links */
    @media (min-width: 768px) { /* md */
        .nav-links {
            display: flex; /* Show on desktop */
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
        white-space: normal;
        /* border-bottom: 1px  solid #cbcacaff; */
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
    @media (min-width: 768px) { /* md */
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
            background-color: rgba(0, 0, 0, 0.5); /* bg-black bg-opacity-50 */
            z-index: 40; /* z-40 */
            display: none; /* hidden by default */
        }

        /* Mobile Menu Content */
        #mobile-menu-content {
            position: absolute;
            top: 100%; /* top-full */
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
            align-items: baseline;
            width: 100%;
            text-align: left;
            padding-right: 0.75rem;
            padding-left: 0.5rem; /* px-4 py-3 */
            padding-top: 1rem; /* px-4 py-3 */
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
        @media (min-width: 768px) {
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

        * {
	padding: 0;
	margin: 0;
	box-sizing: border-box;
	font-family: arial, sans-serif;
}

.header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 15px 30px;
	background: #23242b;
	color: #fff;
}
.u-name {
	font-size: 20px;
	padding-left: 17px;
}
.u-name b {
	color: #127b8e;
}
.header i {
	font-size: 30px;
	cursor: pointer;
	color: #fff;
}
.header i:hover {
	color: #127b8e;
}
.user-p {
	text-align: center;
	padding-top: 25px;
}
.user-p img {
	width: 200px;
	border-radius: 50%;
    
}
.user-p h4 {
	color: #ffffffff;
	padding: 5px 0;
    font-size: 4rem;

}

.side-bar {
	width: 20%;
	background: #1e40af;
	min-height: 100vh;
	transition: 500ms width;
}

@media (max-width: 768px) {
    .side-bar {
        display: none; /* Hide sidebar on small screens */
    }
}

.body {
	display: flex;
    
}

body{
    background-color: #1e40af;
}
/* .section-1 {
	width: 100%;
	background-size: cover;
	background-position: center;
	display: flex;
	justify-content: center;
	align-items: center;
	flex-direction: column;
}
.section-1 h1 {
	color: #fff;
	font-size: 60px;
}
.section-1 p {
	color: #127b8e;
	font-size: 20px;
	background: #fff;
	padding: 7px;
	border-radius: 5px; 
}*/

.section-1{
    font-family: 'Roboto', sans-serif;
            background-color: #f3f4f6;
            padding: 2rem;
            margin: 0;
            width: 100%;
}

.side-bar ul {
	margin-top: 20px;
	list-style: none;
}
.side-bar ul li {
	font-size: 16px;
	padding: 15px 0px;
	padding-left: 20px;
	transition: 500ms background;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.side-bar ul li:hover {
	background: #127b8e;
}
.side-bar ul li a {
	text-decoration: none;
	color: #eee;
	cursor: pointer;
	letter-spacing: 1px;
}
.side-bar ul li a i {
	display: inline-block;
	padding-right: 10px;
	font-size: 23px;
}
#navbtn {
	display: inline-block;
	margin-left: 70px;
	font-size: 20px;
	transition: 500ms color;
}
#checkbox {
	display: none;
}
#checkbox:checked ~ .body .side-bar {
	width: 60px;
}
#checkbox:checked ~ .body .side-bar .user-p{
	visibility: hidden;
}
#checkbox:checked ~ .body .side-bar a span{
	display: none;
}

/*main content*/
.main-container {
            max-width: 80rem; /* Corresponds to max-w-7xl */
            margin: 0 auto;
            padding: 2rem 1rem; /* Responsive padding for mobile */
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        /* Card styles for each section, with responsive margins and padding */
        .card {
            background-color: white;
            padding: 1.5rem; /* Default padding for mobile */
            border-radius: 0.5rem; /* Corresponds to rounded-lg */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* Corresponds to shadow-md */
            margin: 0.5rem; /* Default margin for mobile */
        }

        /* Section headings, with responsive font size */
        .section-title, .previous-list-title {
            font-size: 1.5rem; /* Base font size for mobile */
            font-weight: 700;
            margin-bottom: 1rem;
        }

        /* Form spacing */
        .form-section {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* Form labels */
        .form-label {
            display: block;
            font-size: 1rem;
            font-weight: 500;
            color: #4b5563; /* Corresponds to text-gray-700 */
        }

        /* Form inputs and textareas, now full width on mobile */
        .form-input, .form-textarea {
            margin-top: 0.25rem;
            display: block;
            width: 100%; /* Full width for mobile responsiveness */
            padding: 0.5rem 0.75rem;
            background-color: white;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            font-size: 1rem;
            outline: none;
        }

        .form-input:focus, .form-textarea:focus {
            outline: 2px solid #6366f1;
            outline-offset: 2px;
            border-color: #6366f1;
        }

        @media (min-width: 768px) {
            .form-label {
                font-size: 1.8rem;
            }

            .form-input, .form-textarea {
                font-size: 1.2rem;
            }
        }

        /* Action buttons, now full width on mobile */
        .btn-primary, .btn-secondary {
            color: white;
            font-size: 1rem;
            font-weight: 700;
            padding: 0.75rem 1.5rem; /* Increased padding for better touch targets */
            border-radius: 0.375rem;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s;
            width: 50%; /* Full width for mobile */
        }

        .btn-primary {
            background-color: #3b82f6;
        }

        .btn-secondary {
            background-color: #6b7280;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
        }

        /* Lists of previous items */
        .previous-list {
            margin-top: 2rem;
        }

        .previous-list-title {
            font-size: 1.25rem;
            font-weight: 500;
            color: #111827;
            margin-bottom: 1rem;
            margin-top: 2rem;
        }

        

        .list-items-container {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .list-item1, .list-item2, .list-item3{
            background-color: #f3f4f6;
            padding: 1rem;
            border-radius: 0.375rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            word-break: break-word; /* Prevents overflow on long titles */
        }

        @media (min-width: 768px) {
            .list-item1 span, .list-item2 span, .list-item3 span {
                font-size: 1.5rem; /* Larger font size for desktop */
            }
            
        }

        /* @media (max-width: 640px) {
            .list-item {
                flex-direction: column;
                align-items: flex-start;
            }
        } */

        .list-item1 span {
            flex-grow: 1; /* Allows the text to grow and fill space */
            margin-right: 1rem; /* Adds space before buttons */
        }

        /* Icon buttons (edit/delete) */
        .icon-btn {
            color: #6b7280;
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.2s;
            padding: 0.5rem;
            display: flex;
            align-items: center;
        }
        
        .icon-btn:hover {
            color: #4b5563;
        }
        
        .icon-btn i {
            font-size: 1.2rem;
        }

        .btn-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .edit-form-container {
            background-color: #ffffff;
            padding: 1rem;
            border-radius: 0.375rem;
            margin-top: 0.5rem;
            border: 1px dashed #d1d5db;
        }
        
        .edit-form-container1 .form-section1, .edit-form-container2 .form-section2, .edit-form-container3 .form-section3 {
            gap: 0.5rem;
        }

        /* Recent events grid layout, starts as a column on mobile */
        .recent-events-grid {
            display: flex;
            flex-direction: column; /* Stacks items vertically on small screens */
            gap: 2rem;
        }

        /* Image upload box, starts as a column on mobile */
        .image-upload-box {
            border: 2px dashed #d1d5db;
            padding: 1rem;
            border-radius: 0.5rem;
            display: flex;
            flex-direction: column; /* Stacks images vertically on mobile */
            gap: 1rem;
        }
        
        .image-upload-section {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 15rem;
            width: 100%; /* Full width for mobile */
            border-left: none;
            border-right: none;
            border-bottom: 3px solid #e5e7eb; /* Adds a separator for each image section */
        }

        .image-upload-section:last-child {
            border-bottom: none; /* Removes the border from the last item */
        }

        .image-upload-box hr {
            display: none; /* Hide horizontal rules on mobile layout */
        }
        
        .upload-icon {
            font-size: 1.875rem;
            color: #3b82f6;
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .upload-icon:hover {
            color: #2563eb;
        }
        
        .hidden-input {
            display: none;
        }

        /* PDF upload section */
        .pdf-upload-container {
            margin-top: 0.25rem;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1.25rem 1.5rem;
            border: 2px dashed #d1d5db;
            border-radius: 0.375rem;
        }

        .pdf-upload-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.25rem;
        }
        
        .pdf-upload-content .material-icons {
            font-size: 2.5rem;
            color: #9ca3af;
        }

        .pdf-upload-text {
            display: flex;
            font-size: 0.875rem;
            color: #4b5563;
        }

        @media (min-width: 768px) {
            .pdf-upload-text {
                font-size: 1.5rem;
            }
        }

        .pdf-upload-text label {
            position: relative;
            cursor: pointer;
            background-color: white;
            border-radius: 0.375rem;
            font-weight: 500;
            color: #4f46e5;
            transition: color 0.2s;
        }

        .pdf-upload-text label:hover {
            color: #4338ca;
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
        
        /* Tablet and Desktop Styles (min-width: 768px) */
        @media (min-width: 768px) {
            .main-container {
                gap: 3rem;
            }

            .card {
                padding: 6rem; /* Restores padding on larger screens */
                margin-left: 6rem;
                margin-right: 6rem;
                margin-bottom: 6rem;
            }

            .section-title, .previous-list-title {
                font-size: 2.5rem; /* Larger font size for desktop */
                margin-bottom: 1.5rem;
            }

            .form-input, .form-textarea {
                width: 70%; /* Restores original width for desktop */
            }

            .btn-primary, .btn-secondary {
                width: 15%;
                padding: 0.5rem 1rem;
            }
            
            .recent-events-grid {
                display: flex;
                flex-direction: column; /* Stacks items vertically on small screens */
                grid-template-columns: repeat(2, 1fr); /* Two columns on desktop */
                gap: 2rem;
            }

            .image-upload-box {
                flex-direction: row; /* Row layout for desktop */
            }

            /* .image-upload-section {
                width: 100%; 
                border-left: 3px solid #e5e7eb;
                border-right: 3px solid #e5e7eb;
                border-bottom: none; 
                height: 15rem; 
            } */
        }

                .image-upload-section {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            height: 40rem;  
            /* border: 5px dashed #e5e7eb; */
        }

        .pdf-upload-section {
             margin-top: 2rem;
            padding: 1.5rem;
            background-color: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            height: 25rem; 
        }


        .image-upload-section h4, .pdf-upload-section h4 {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .image-upload-grid, .pdf-upload-grid {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 100%;
            height: 100%;
        }

        @media (min-width: 768px) {
            .image-upload-grid, .pdf-upload-grid {
                flex-direction: row;
                width: 100%;
                height: 150px;
                gap: 5%;
            }

            .image-upload-section {
                width: 100%; 
                border-left: 3px solid #e5e7eb;
                border-right: 3px solid #e5e7eb;
                border-bottom: none; 
                height: 15rem; 
            }

            .pdf-upload-section {
                width: 100%; 
                border-left: 3px solid #e5e7eb;
                border-right: 3px solid #e5e7eb;
                border-bottom: none; 
                height: 20rem; 
            }
        }

        .drop-zone {
            position: relative;
            border: 2px dashed #ccc;
            border-radius: 10px;
            text-align: center;
            font-family: sans-serif;
            color: #555;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%; 
            height: 200px;
            overflow: hidden;
            padding: 20px;
            gap: 20px;

        }

        @media (min-width: 768px) {
            .drop-zone {
                height: 100%; /* Fixed height for desktop */
                width: 100%;
            }
        }

        .drop-zone.dragover {
            background-color: #f0f0f0;
            border-color: #337ab7;
        }

        .drop-zone-text {
            margin: 0;
            font-size: 1rem;
            display: block;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            white-space: nowrap;
        }

        .image-preview-container {
            position: relative;
            width: 100%;
            height: 100%;
            display: none;
            /* Hidden by default */
        }
        
        .pdf-preview-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            width: 100%;
            height: 100%;
            padding: 1rem;
            box-sizing: border-box;
            display: none; /* Hidden by default */
        }

        .image-preview-container img {
            width: 100%;
            height: 100%;
            border-radius: 0.5rem;
            object-fit: contain; /* Scale image to fit within the container */
        }
        
        .pdf-preview-container .pdf-icon {
            font-size: 3rem;
            color: #dc3545;
            margin-bottom: 0.5rem;
        }
        
        .pdf-preview-container .pdf-name {
            font-size: 0.8rem;
            word-break: break-all;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .image-preview-container .cancel-btn, .pdf-preview-container .cancel-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            font-size: 1.2rem;
            color: #dc3545;
            font-weight: bold;
            text-decoration: none;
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
            mobileDropdownMenu.classList.toggle('hidden-input');
            // Optionally rotate the arrow icon
            const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
            if (icon) {
                icon.style.transform = mobileDropdownMenu.classList.contains('hidden-input') ? '' : 'rotate(180deg)';
            }
        });
        // Optional: close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!mobileDropdownMenu.classList.contains('hidden-input')) {
                if (!mobileDropdownMenu.contains(e.target) && !mobileDropdownToggle.contains(e.target)) {
                    mobileDropdownMenu.classList.add('hidden-input');
                    const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
                    if (icon) icon.style.transform = '';
                }
            }
        });
    }
    });

        document.addEventListener('DOMContentLoaded', () => {

            // Image upload and preview functionality for multiple slots
            const dropZones = document.querySelectorAll('.drop-zone');

            dropZones.forEach(dropZone => {
                const imageUpload = dropZone.querySelector('input[type="file"]');
                const dropZoneText = dropZone.querySelector('.drop-zone-text');
                const imagePreviewContainer = dropZone.querySelector('.image-preview-container');
                const imagePreview = dropZone.querySelector('.image-preview-container img');
                const cancelPreviewBtn = dropZone.querySelector('.cancel-btn');

                // Function to handle file processing
                const handleFile = (file) => {
                    if (file && file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            imagePreview.src = e.target.result;
                            imagePreviewContainer.style.display = 'block'; // Show the container
                            dropZoneText.style.display = 'none'; // Hide the text
                        }
                        reader.readAsDataURL(file);
                    }
                };

                // Event listener for clicking the drop zone
                dropZone.addEventListener('click', (e) => {
                    if (e.target === dropZone || e.target === dropZoneText) {
                        imageUpload.click();
                    }
                });

                // Event listener for file input change (for clicking to upload)
                imageUpload.addEventListener('change', function() {
                    handleFile(this.files[0]);
                });

                // Event listeners for drag and drop
                dropZone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dropZone.classList.add('dragover');
                });

                dropZone.addEventListener('dragleave', () => {
                    dropZone.classList.remove('dragover');
                });

                dropZone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dropZone.classList.remove('dragover');
                    const file = e.dataTransfer.files[0];
                    handleFile(file);
                });
            
                // Event listener for the cancel button
                cancelPreviewBtn.addEventListener('click', (e) => {
                    e.preventDefault(); // Prevent default link behavior
                    e.stopPropagation(); // Prevent the click from bubbling up to the drop zone
                    imagePreview.src = '#';
                    imagePreviewContainer.style.display = 'none';
                    dropZoneText.style.display = 'block';
                    imageUpload.value = ''; // Clear the file input
                });
            });
            const pdfDropZone = document.getElementById('pdf-drop-zone');
            const pdfUploadInput = document.getElementById('file-upload');
            const pdfDropZoneText = document.getElementById('pdf-drop-zone-text');
            const pdfPreviewContainer = document.getElementById('pdf-preview-container');
            const pdfNameSpan = document.getElementById('pdf-name');
            const pdfCancelBtn = document.getElementById('pdf-cancel-btn');
            
            // Function to handle PDF file processing
            const handlePdfFile = (file) => {
                if (file && file.type === 'application/pdf') {
                    pdfNameSpan.textContent = file.name;
                    pdfPreviewContainer.style.display = 'flex';
                    pdfDropZoneText.style.display = 'none';
                }
            };
            
            // Event listener for clicking the PDF drop zone
            pdfDropZone.addEventListener('click', (e) => {
                if (e.target === pdfDropZone || e.target === pdfDropZoneText) {
                    pdfUploadInput.click();
                }
            });
            
            // Event listener for PDF file input change
            pdfUploadInput.addEventListener('change', function() {
                handlePdfFile(this.files[0]);
            });
            
            // Event listeners for PDF drag and drop
            pdfDropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                pdfDropZone.classList.add('dragover');
            });
            
            pdfDropZone.addEventListener('dragleave', () => {
                pdfDropZone.classList.remove('dragover');
            });
            
            pdfDropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                pdfDropZone.classList.remove('dragover');
                const file = e.dataTransfer.files[0];
                handlePdfFile(file);
            });
            
            // Event listener for PDF cancel button
            pdfCancelBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                pdfNameSpan.textContent = '';
                pdfPreviewContainer.style.display = 'none';
                pdfDropZoneText.style.display = 'block';
                pdfUploadInput.value = '';
            });
        });
    </script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const editButtons1 = document.querySelectorAll('#upcoming-events-list .edit-btn1');
    editButtons1.forEach(button1 => {
        button1.addEventListener('click', (e1) => {
            const listItem1 = e1.target.closest('.list-item1');
            if (!listItem1) return;

            document.querySelectorAll('.edit-form-container1').forEach(form1 => form1.remove());

            const id1 = listItem1.dataset.id || '';
            const title1 = listItem1.dataset.title || '';
            const description1 = listItem1.dataset.description || '';
            const link1 = listItem1.dataset.link || '';

            const formContent1 = `
                <form id="edit-form1" action="update_event.php" method="POST">
                    <input type="hidden" name="id1" value="${id1}">
                    <div>
                        <label class="form-label" for="edit-title1">Title</label>
                        <input class="form-input" id="edit-title1" name="title1" type="text" value="${title1}" required/>
                    </div>
                    <div>
                        <label class="form-label" for="edit-description1">Description</label>
                        <textarea class="form-textarea" id="edit-description1" name="description1" rows="4" required>${description1}</textarea>
                    </div>
                    <div>
                        <label class="form-label" for="edit-link1">Link</label>
                        <input class="form-input" id="edit-link1" name="link1" type="text" value="${link1}" placeholder="https://example.com" required/>
                    </div>
                    <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                        <button type="submit" class="btn-primary edit-btn">Update</button>
                        <button type="button" class="btn-secondary cancel-edit-btn">Cancel</button>
                    </div>
                </form>
            `;
            
            const wrapperHTML1 = `
                <div class="edit-form-container1">
                    <div class="form-section1">
                        ${formContent1}
                    </div>
                </div>
            `;
            
            listItem1.insertAdjacentHTML('afterend', wrapperHTML1);

            const cancelButton1 = listItem1.nextElementSibling.querySelector('.cancel-edit-btn1');
            cancelButton1.addEventListener('click', (e2) => {
                e2.preventDefault();
                cancelButton1.closest('.edit-form-container1').remove();
            });
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const editButtons2 = document.querySelectorAll('#recent-events-list .edit-btn');
    editButtons2.forEach(button2 => {
        button2.addEventListener('click', (e2) => {
            const listItem2 = e2.target.closest('.list-item2');
            if (!listItem2) return;

            document.querySelectorAll('.edit-form-container2').forEach(form2 => form2.remove());

            const id2 = listItem2.dataset.id || '';
            const title2 = listItem2.dataset.title || '';
            const description2 = listItem2.dataset.description || '';

            const formContent2 = `
                <div class="recent-events-grid2">
                    <div class="form-section2">
                        <div class="image-upload-grid2">
                            <div class="drop-zone2"><input type="file" id="image-upload-12" accept="image/*" class="hidden-input2"><p class="drop-zone-text2">Drag or click to upload</p><div class="image-preview-container2"><img src="#" alt="Image Preview"><a href="#" class="cancel-btn2">&times;</a></div></div>
                            <div class="drop-zone2"><input type="file" id="image-upload-22" accept="image/*" class="hidden-input2"><p class="drop-zone-text2">Drag or click to upload</p><div class="image-preview-container2"><img src="#" alt="Image Preview"><a href="#" class="cancel-btn2">&times;</a></div></div>
                            <div class="drop-zone2"><input type="file" id="image-upload-32" accept="image/*" class="hidden-input2"><p class="drop-zone-text2">Drag or click to upload</p><div class="image-preview-container2"><img src="#" alt="Image Preview"><a href="#" class="cancel-btn2">&times;</a></div></div>
                            <div class="drop-zone2"><input type="file" id="image-upload-42" accept="image/*" class="hidden-input2"><p class="drop-zone-text2">Drag or click to upload</p><div class="image-preview-container2"><img src="#" alt="Image Preview"><a href="#" class="cancel-btn2">&times;</a></div></div>
                        </div>
                    </div>
                    <div class="form-section2">
                        <div>
                            <label class="form-label" for="edit-recent-event-title2">Title</label>
                            <input class="form-input" id="edit-recent-event-title2" type="text" value="${title2}"/>
                        </div>
                        <div>
                            <label class="form-label" for="edit-recent-event-description2">Description</label>
                            <textarea class="form-textarea" id="edit-recent-event-description2" rows="14">${description2}</textarea>
                        </div>
                    </div>
                </div>
            `;
            
            const wrapperHTML2 = `
                <div class="edit-form-container2">
                    <div class="form-section2">
                        ${formContent2}
                        <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                            <button class="btn-primary2 save-edit-btn2">Save</button>
                            <button class="btn-secondary2 cancel-edit-btn2">Cancel</button>
                        </div>
                    </div>
                </div>
            `;
            
            listItem2.insertAdjacentHTML('afterend', wrapperHTML2);

            const cancelButton2 = listItem2.nextElementSibling.querySelector('.cancel-edit-btn2');
            cancelButton2.addEventListener('click', (e3) => {
                e3.preventDefault();
                cancelButton2.closest('.edit-form-container2').remove();
            });
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const editButtons3 = document.querySelectorAll('#annual-reports-list .edit-btn');
    editButtons3.forEach(button3 => {
        button3.addEventListener('click', (e3) => {
            const listItem3 = e3.target.closest('.list-item3');
            if (!listItem3) return;

            document.querySelectorAll('.edit-form-container3').forEach(form3 => form3.remove());

            const id3 = listItem3.dataset.id || '';
            const title3 = listItem3.dataset.title || '';
            const description3 = listItem3.dataset.description || '';
            
            const formContent3 = `
                <div class="pdf-upload-section">
                    <h4>Upload and Preview PDF</h4>
                    <div class="pdf-upload-grid">
                        <div class="drop-zone" id="pdf-drop-zone3">
                            <input type="file" id="file-upload3" name="pdf3" accept="application/pdf" class="sr-only" required/>
                            <span class="drop-zone-text" id="pdf-drop-zone-text3">Drag or click to upload</span>
                            <div class="pdf-preview-container" id="pdf-preview-container3">
                                <i class="fa fa-file-pdf pdf-icon3"></i>
                                <span class="pdf-name3" id="pdf-name3"></span>
                                <a href="#" class="cancel-btn" id="pdf-cancel-btn3">&times;</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="form-label" for="edit-report-title3">Title</label>
                    <input class="form-input" id="edit-report-title3" type="text" value="${title3}"/>
                </div>
                <div>
                    <label class="form-label" for="edit-report-description3">Description</label>
                    <textarea class="form-textarea" id="edit-report-description3" rows="4">${description3}</textarea>
                </div>
            `;
            
            const wrapperHTML3 = `
                <div class="edit-form-container3">
                    <div class="form-section3">
                        ${formContent3}
                        <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                            <button class="btn-primary save-edit-btn3">Save</button>
                            <button class="btn-secondary cancel-edit-btn3">Cancel</button>
                        </div>
                    </div>
                </div>
            `;
            
            listItem3.insertAdjacentHTML('afterend', wrapperHTML3);

            const cancelButton3 = listItem3.nextElementSibling.querySelector('.cancel-edit-btn3');
            cancelButton3.addEventListener('click', (e4) => {
                e4.preventDefault();
                cancelButton3.closest('.edit-form-container3').remove();
            });
        });
    });
});
</script>
</head>
<body>
    <div id="popup-message" style="display:none; position:fixed; top:20px; right:20px; background:#4caf50; color:white; padding:10px; border-radius:5px; z-index:1000;"></div>

<header class="main-header">
        <div class="header-top-bar">
            <div class="header-top-content">
                
            </div>
        </div>
<nav class="main-nav-content">
        <div class="logo-area">
            
            <div class="logo-text">
                <span class="logo-samp"><pre>ADMIN PANEL</pre>
                    <span class="logo-dot"></span>
                </span>
            </div>
            <div class="logo-text2">
                <span class="logo-samp2"><p class="logo-title2"><pre>ADMIN PANEL</pre>
                    <span class="logo-dot"></span>
                </span>
            </div>
        </div>

        <div class="nav-links">
            <a href="../index.php"><button class="nav-item">Home</button></a>
            <a href="../about.php"><button class="nav-item">About Us</button></a>
            <a href="../office-bearers.php"><button class="nav-item">Office Bearers</button></a>


            <div class="relative group">
                <button class="nav-item">
                    Membership &#9207;
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="../membership.php#benefits">Benefits</a>
                    <a class="dropdown-item" href="../membership.php#membership-types">Types of Membership</a>
                    <a class="dropdown-item" href="../membership.php#cta">Become a Member</a>
                    <a class="dropdown-item" href="../membership.php#cta">Become a Corporate Member</a>
                </div>
            </div>
            <a href="../activities.php"><button class="nav-item">Activities</button></a>
            <a href="../contact.php"><button class="nav-item">Contact Us</button></a>
        </div>


        <button id="mobile-menu-button" class="mobile-menu-button" onclick="toggleMobileMenu()">
            <span class="material-icons" id="material-icons" onclick="toggleMobileMenu()">menu</span>
        </button>

        <div id="mobile-menu-overlay"></div>

        <div id="mobile-menu-content" >
            <a class="block" href="../index.php"><button class="nav-item">Home</button></a>
            <a class="block" href="../about.php"><button class="nav-item">About Us</button></a>
            <a class="block" href="../office-bearers.php"><button class="nav-item">Office Bearers</button></a>

            <div class="relative">
                <button id="mobile-dropdown-toggle" class="nav-item">
                    <pre> <b class="nav-item">Membership</b></pre><span class="material-icons dropdown-icon">expand_more</span>
                </button>
                <div id="mobile-dropdown-menu" class="hidden">
                    <a class="dropdown-item" href="../membership.php#benefits">Benefits</a>
                    <a class="dropdown-item" href="../membership.php#membership-types">Types of Membership</a>
                    <a class="dropdown-item" href="../membership.php#cta">Become a Member</a>
                    <a class="dropdown-item" href="../membership.php#cta">Become a Corporate Member</a>
                </div>
            </div>
            <a class="block" href="../activities.php"><button class="nav-item">Activities</button></a>
            <a class="block" href="../contact.php"><button class="nav-item">Contact Us</button></a>
            <a class="block" href="../settings.php"><button class="nav-item">Settings</button></a>
            <a class="block" href="../logout.php"><button class="nav-item">Logout</button></a>
        </div>
    </nav>
    </header>
    <main>
        <input type="checkbox" id="checkbox">
    <div class="body">
        <nav class="side-bar">
            <div class="user-p">
                <img class="user-img" src="../img/user3.png">
                <h4>SAMP</h4>
            </div>
            <ul>
                <li>
                    <a href="#">
                        <i class="fa fa-cog" aria-hidden="true"></i>
                        <span>Setting</span>
                    </a>
                </li>
                <li>
                    <a href="../logout.php">
                        <i class="fa fa-power-off" aria-hidden="true"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
        <section class="section-1">
            <div class="card">
        <h2 class="section-title">Upcoming Events</h2>
        <div class="form-section">
            <form action = "insert-upcoming-events.php" method="POST" class="form-section">
                <div>
                    <label class="form-label" for="event-title">Title</label>
                    <input class="form-input" id="event-title" name="title" type="text" required/>
                </div>
                <div>
                    <label class="form-label" for="event-description">Description</label>
                    <textarea class="form-textarea" id="event-description" name="description" rows="4" required></textarea>
                </div>
                <div>
                    <label class="form-label" for="event-link">Link</label>
                    <input class="form-input" id="event-link" name="link" type="text" required/>
                </div>
                <button class="btn-primary" type="submit">
                    Publish
                </button>
            </form>
            <div id="message-box" style="margin-top:10px;font-weight:bold;"></div>
        </div>
        <div class="previous-list">
            <h3 class="previous-list-title">Previous Events</h3>
            <ul class="list-items-container" id="upcoming-events-list">
                <?php
                    include("../db_conn.php");

                    try {
                        // Fetch all upcoming events, newest first
                        $stmt = $conn->query("SELECT * FROM upcoming_events ORDER BY id DESC");
                        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (count($events) > 0) {
                            foreach ($events as $row) {
                                $id = htmlspecialchars($row['id']);
                                $title = htmlspecialchars($row['title']);
                                $description = htmlspecialchars($row['description']);
                                $link = htmlspecialchars($row['link']);

                                echo '<li class="list-item1" data-title="'.$title.'" data-description="'.$description.'" data-link="'.$link.'">
                                        <span>'.$title.'</span>
                                        <div class="btn-group">
                                            <button class="icon-btn edit-btn1" data-id="'.$id.'">
                                                <i class="material-icons">edit</i>
                                            </button>
                                            <button class="icon-btn delete-upcoming-btn" data-id="'.$id.'">
                                                <i class="material-icons">delete</i>
                                            </button>
                                        </div>
                                    </li>';
                            }
                        } else {
                            echo '<li class="list-item1">No events found</li>';
                        }
                    } catch (PDOException $e) {
                        echo '<li class="list-item1">Database error</li>';
                    }
                ?>
                    
            </ul>
        </div>
    </div>

    <div class="card">
        <h2 class="section-title">Recent Events</h2>
        <div class="recent-events-grid">
            <div class="form-section">
                <div class="image-upload-grid">
                            <div class="drop-zone">
                                <input type="file" id="image-upload-1" accept="image/*" class="hidden-input">
                                <p class="drop-zone-text">Drag or click to upload</p>
                                <div class="image-preview-container">
                                    <img src="#" alt="Image Preview">
                                    <a href="#" class="cancel-btn">&times;</a>
                                </div>
                            </div>
                            <div class="drop-zone">
                                <input type="file" id="image-upload-2" accept="image/*" class="hidden-input">
                                <p class="drop-zone-text">Drag or click to upload</p>
                                <div class="image-preview-container">
                                    <img src="#" alt="Image Preview">
                                    <a href="#" class="cancel-btn">&times;</a>
                                </div>
                            </div>
                            <div class="drop-zone">
                                <input type="file" id="image-upload-3" accept="image/*" class="hidden-input">
                                <p class="drop-zone-text">Drag or click to upload</p>
                                <div class="image-preview-container">
                                    <img src="#" alt="Image Preview">
                                    <a href="#" class="cancel-btn">&times;</a>
                                </div>
                            </div>
                            <div class="drop-zone">
                                <input type="file" id="image-upload-4" accept="image/*" class="hidden-input">
                                <p class="drop-zone-text">Drag or click to upload</p>
                                <div class="image-preview-container">
                                    <img src="#" alt="Image Preview">
                                    <a href="#" class="cancel-btn">&times;</a>
                                </div>
                            </div>
                </div>
            <div class="form-section">
                <div>
                    <label class="form-label" for="recent-event-title">Title</label>
                    <input class="form-input" id="recent-event-title" type="text"/>
                </div>
                <div>
                    <label class="form-label" for="recent-event-description">Description</label>
                    <textarea class="form-textarea" id="recent-event-description" rows="14"></textarea>
                </div>
            </div>
        </div>
        <button class="btn-primary" style="margin-top: 1.5rem;">
            Publish
        </button>
        <div class="previous-list">
            <h3 class="previous-list-title">Previous Events</h3>
            <ul class="list-items-container" id="recent-events-list">
                <li class="list-item2" data-title="Gallery Launch" data-description="A beautiful launch of the new art gallery.">
                    <span>Gallery Launch</span>
                    <div class="btn-group">
                        <button class="icon-btn edit-btn">
                            <i class="material-icons">edit</i>
                        </button>
                        <button class="icon-btn delete-btn">
                            <i class="material-icons">delete</i>
                        </button>
                    </div>
                </li>
                <li class="list-item2" data-title="Summer Festival" data-description="A fun summer festival with music and food.">
                    <span>Summer Festival</span>
                    <div class="btn-group">
                        <button class="icon-btn edit-btn">
                            <i class="material-icons">edit</i>
                        </button>
                        <button class="icon-btn delete-btn">
                            <i class="material-icons">delete</i>
                        </button>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>

    <div class="card">
        <h2 class="section-title">Annual Report</h2>
        <form action="insert.php" method="POST" enctype="multipart/form-data">
            <div class="form-section">
                    <div class="pdf-upload-section">
                        <h4>Upload and Preview PDF</h4>
                        <div class="pdf-upload-grid">
                            <div class="drop-zone" id="pdf-drop-zone">
                                <input type="file" id="file-upload" name="pdf" accept="application/pdf" class="sr-only" required/>
                                <span class="drop-zone-text" id="pdf-drop-zone-text">Drag or click to upload</span>
                                <div class="pdf-preview-container" id="pdf-preview-container">
                                    <i class="fa fa-file-pdf pdf-icon"></i>
                                    <span class="pdf-name" id="pdf-name"></span>
                                    <a href="#" class="cancel-btn" id="pdf-cancel-btn">&times;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <div>
                    <label class="form-label" for="report-title">Title</label>
                    <input class="form-input" id="report-title" name="title" type="text" required />
                </div>
                <div>
                    <label class="form-label" for="report-description">Description</label>
                    <textarea class="form-textarea" id="report-description" name="description" rows="4"required></textarea>
                </div>
                <button class="btn-primary" type="submit" name="Upload">
                    Publish
                </button>
            </div>
        </form>
        <div class="previous-list">
            <h3 class="previous-list-title">Uploaded Reports</h3>
            <ul class="list-items-container" id="annual-reports-list">
                <?php
                $stmt = $conn->query("SELECT * FROM annual_reports ORDER BY id DESC"); // PDOStatement
                $reports = $stmt->fetchAll(PDO::FETCH_ASSOC); // fetch all rows as array

                if (count($reports) > 0) {
                    foreach ($reports as $row) {
                        $id = htmlspecialchars($row['id']);
                        $title = htmlspecialchars($row['title']);
                        $description = htmlspecialchars($row['description']);
                        $file = htmlspecialchars($row['file_name']);

                        echo '
                        <li class="list-item3" data-title="' . htmlspecialchars($title) . '" data-description="' . htmlspecialchars($description) . '">
                            <span>' . htmlspecialchars($title) . '</span>
                            <div class="btn-group">
                                <a href="../uploads/' . htmlspecialchars($file) . '" target="_blank" class="icon-btn view-btn" title="View PDF">
                                    <i class="material-icons">visibility</i>
                                </a>
                                <button type="button" class="icon-btn edit-btn" title="Edit Report">
                                    <i class="material-icons">edit</i>
                                </button>
                                <button type="button" class="icon-btn delete-btn" data-id="' . $id . '" title="Delete Report">
                                    <i class="material-icons">delete</i>
                                </button>
                            </div>
                        </li>';
                    }
                } else {
                    echo '<li class="list-item3">No reports found</li>';
                }
                ?>
                
            </ul>
        </div>
    </div>
</div>
        </section>
  
	</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="delete.js"></script>
    <script src="delete-upcoming.js"></script>
    </main>

    <!-- Upcoming Events Section -->
    

</body>
</html>