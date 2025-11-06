<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>SAMP - Society for Aerospace and Mechanical Professionals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <link href="about.php" rel="prefetch"/>
    <style>
    body {
        font-family: 'Poppins', sans-serif; /* Changed to Poppins as per provided code */
        background-color: #f9fafb;
        margin: 0;
        padding: 0;
        line-height: 1.5;
        color: #374151; /* Default text-gray-700 */
    }

    .app-body{
        margin: 0;
    }

    /* Utility class for hiding elements */
    

    /* Main Content - Hero Section */
    .hero-section {
        background-color: #BFDBFE;
        color: #1e40af;
        padding-top: 2rem;
        padding-right: 1rem; /* Adjusted for mobile */
        padding-bottom: 2rem; /* Adjusted for mobile */
        overflow: hidden;
        position: relative;
    }

    /* Responsive adjustments for hero section */
    @media (min-width: 768px) { /* md */
        .hero-section {
            padding-top: 4rem;
            padding-right: 6rem;
            padding-bottom: 6rem;
        }
    }

    /* Custom Clip-Path for Hero Section */
    .hero-clip {
        clip-path: polygon(0 0, 100% 0, 100% 60%, 0 100%);
        background-image: url('img/space9.png');
        background-size: cover;
        background-repeat: no-repeat;
    }

    @media (max-width: 640px) { /* sm */
        .hero-content {
            clip-path: polygon(0 0, 100% 0, 100% 80%, 0 100%); /* Side-by-side on small screens */
        }

        .hero-section {
            padding-bottom: 5rem;
        }
    }

    .hero-content {
        display: flex;
        flex-direction: column; /* Stack vertically on mobile */
        align-items: center;
        position: relative;
        z-index: 10;
        padding-left: 1rem; /* Adjusted for mobile */
        padding-right: 1rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for hero content */
    @media (min-width: 768px) { /* md */
        .hero-content {
            flex-direction: row; /* Side-by-side on desktop */
            /* padding-top: 8rem; */
            align-items: baseline;
            padding-bottom: 8rem;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    }

    /* @media (min-width: 400px && max-width: 1025px) { 
        .hero-content {
            flex-direction: row; 
            padding-top: 4rem;
            padding-bottom: 8rem; 
            padding-left: 1rem;
            padding-right: 1.5rem; 
        }
    } */

    .hero-text-area {
        text-align: center;
        margin-bottom: 2rem; /* Adjusted for mobile */
        width: 100%; /* Default to full width */
        margin-left: 0; /* Reset margin for mobile */
    }

    /* Responsive adjustments for hero text area */
    @media (min-width: 768px) { /* md */
        .hero-text-area {
            width: 50%;
            text-align: left;
            margin-bottom: 0;
            margin-left: 10%;
        }
    }

    .hero-title {
        font-size: 2rem; /* Adjusted for mobile */
        font-weight: 700;
        line-height: 1.25;
        margin-bottom: 1rem;
    }

    /* Responsive adjustments for hero title */
    @media (min-width: 640px) { /* sm */
        .hero-title {
            font-size: 2.75rem;
        }
    }

    @media (min-width: 768px) { /* md */
        .hero-title {
            font-size: 3.75rem;
        }
    }

    .hero-subtitle {
        font-size: 1rem; /* Adjusted for mobile */
        color: #000000ff;
        margin-bottom: 1.5rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for hero subtitle */
    @media (min-width: 768px) { /* md */
        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
        }
    }

    .button {
        background-color: #facc15;
        color: #1e3a8a;
        font-weight: 700;
        padding: 0.6rem 1.5rem; /* Adjusted for mobile */
        border-radius: 9999px;
        transition-property: background-color;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        font-size: 1rem; /* Adjusted for mobile */
    }

    .button:hover {
        background-color: #eab308;
    }

    /* Responsive adjustments for button */
    @media (min-width: 768px) { /* md */
        .button {
            padding: 0.75rem 2rem;
            font-size: 1.125rem;
        }
    }

    .button-icon {
        margin-left: 0.5rem;
    }

    .hero-image-area {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%; /* Default to full width */
        padding-top: 2rem; /* Add some space above image on mobile */
        /* display: none; */
    }

    /* Responsive adjustments for hero image area */
    @media (min-width: 768px) { /* md */
        .hero-image-area {
            width: 50%;
            padding-top: 0;
        }
    }

    .hero-shape-one {
        position: absolute;
        width: 10rem; /* Adjusted for mobile */
        height: 10rem; /* Adjusted for mobile */
        background-color: #facc15;
        border-radius: 9999px;
        opacity: 0.7;
        top: -1rem; /* Adjusted for mobile */
        left: -1rem; /* Adjusted for mobile */
        display: none;
    }

    /* Responsive adjustments for hero shapes */
    @media (min-width: 768px) { /* md */
        .hero-shape-one {
            width: 16rem;
            height: 16rem;
            top: -2.5rem;
            left: -0rem;
        }
    }

    .hero-shape-two {
        position: absolute;
        width: 14rem; /* Adjusted for mobile */
        height: 14rem; /* Adjusted for mobile */
        border: 4px dashed #2563eb;
        border-radius: 9999px;
        bottom: -2rem; /* Adjusted for mobile */
        right: -1.5rem; /* Adjusted for mobile */
        display: none;
    }

    @media (min-width: 768px) { /* md */
        .hero-shape-two {
            width: 20rem;
            height: 20rem;
            bottom: -4rem;
            right: -2.5rem;
        }
    }

    .hero-image {
        width: 90%; /* Adjusted for mobile to fit better */
        max-width: 28rem;
        border-radius: 0.5rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        position: relative;
        z-index: 10;
    }

    /* Responsive adjustments for hero image */
    @media (min-width: 768px) { /* md */
        .hero-image {
            width: 100%;
        }
    }

    /* Events Section */
    .events-section {
        width: 100%;
        padding-top: 3rem; /* Adjusted for mobile */
        padding-bottom: 3rem; /* Adjusted for mobile */
        background-color: #ffffff;
        margin-top: -5rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for events section */
    @media (min-width: 768px) { /* md */
        .events-section {
            padding-top: 5rem;
            padding-bottom: 5rem;
            margin-top: -10rem;
        }
    }

    .events-content-wrapper {
        display: flex;
        flex-direction: column; /* Stack vertically on mobile */
        align-items: center;
        gap: 2rem; /* Adjusted for mobile */
        padding-left: 1rem; /* Adjusted for mobile */
        padding-right: 1rem; Adjusted for mobile
        margin-top: 2rem; Adjusted for mobile
        margin-left: 0; /* Reset margin for mobile */
    }

    /* Responsive adjustments for events content wrapper */
    @media (min-width: 1024px) { /* md */
        .events-content-wrapper {
            flex-direction: row; /* Side-by-side on desktop */
            gap: 3rem;
            /* padding-left: 1.5rem;
            padding-right: 1.5rem; */
            margin-top: 4rem;
            /* margin-left: 12rem; */
        }
    }

    .events-text-area {
        width: 100%; /* Default to full width */
    }

    /* Responsive adjustments for events text area */
    @media (min-width: 1200px) { /* md */
        .events-text-area {
            width: 50%;
            /* margin-top: 10%; */
        }
    }

    /* Define the keyframes for the rotation animation */
    @keyframes rotate360 {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }

    .section-tagline {
        font-size: 1rem; /* Adjusted for mobile */
        font-weight: 600; /* font-semibold */
        color: #facc15; /* text-gray-600 */
        cursor: pointer;
        transition: color 0.2s ease-in-out;
        padding: 0.2rem 0.4rem; /* Adjusted for mobile */
        border-radius: 0.375rem; /* rounded-md */
    }

    /* Responsive adjustments for section tagline */
    @media (min-width: 768px) { /* md */
        .section-tagline {
            font-size: 1rem;
            padding: 0.25rem 0.5rem;
        }
    }

    .section-tagline:hover {
        color: #374151; /* hover:text-gray-800 */
    }

    .section-tagline.active-tab {
        color: #2563eb; /* text-blue-600 */
        border-bottom: 2px solid #2563eb; /* Active tab indicator */
    }
    .section-title {
        font-size: 3rem; /* Adjusted for mobile */
        font-weight: 700;
        color: #2563eb;
        margin-bottom: 1rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for section title */
    @media (max-width: 768px) { 
        .section-title {
            font-size: 1.875rem;
            margin-bottom: 1.5rem;
        }
    }

    .event-list {
        display: flex;
        flex-direction: column;
        row-gap: 1rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for event list */
    @media (min-width: 768px) { /* md */
        .event-list {
            row-gap: 1.5rem;
        }
    }

    .event-card {
        background-color: #f9fafb;
        padding: 1rem; /* Adjusted for mobile */
        border-radius: 0.5rem;
        border-left: 4px solid #1e40af;
        transition-property: box-shadow;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
    }

    /* Responsive adjustments for event card */
    @media (min-width: 768px) { /* md */
        .event-card {
            padding: 1.5rem;
        }
    }

    .event-card:hover {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .event-date {
        font-size: 1.2rem; /* Adjusted for mobile */
        color: #000000ff;
        font-weight: 700;
    }

    /* Responsive adjustments for event date */
    @media (min-width: 768px) { /* md */
        .event-date {
            font-size: 1.2rem;
        }
    }

    .event-title-card {
        font-weight: 200;
        color: #1f293783;
        margin-top: 0.25rem;
        font-size: 1rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for event title card */
    @media (min-width: 768px) { /* md */
        .event-title-card {
            font-size: 1.1rem;
        }
    }

    .event-link {
        color: #2563eb;
        font-size: 0.8rem;
        text-decoration: none;
        margin-top: 0.5rem;
        display: inline-block;
    }

    .event-link:hover {
        text-decoration: underline;
    }

    .events-image-area {
        width: 100%; /* Default to full width */
        position: relative;
        padding-top: 2rem; /* Add some space above image on mobile */
    }

    /* Nudge image column down on desktop to align top with first event card */
    @media (min-width: 1024px) {
        .events-image-area {
            margin-top: 8rem;
        }
    }

    /* Responsive adjustments for events image area */
    @media (min-width: 1200px) { 
        .events-image-area {
            width: 50%;
            padding-top: 0;
            margin-top: 8rem; /* Further down at wider screens */
        }
    }

    /* Wrapper around the events image and its attached shapes,
       so shapes remain positioned relative to the image even when it resizes */
    .events-figure {
        position: relative;
        width: 70%; /* Reduced size on mobile */
        margin: 0 auto; /* Center the image wrapper */
        z-index: 10;
    }

    @media (min-width: 768px) { /* md */
        .events-figure {
            width: 50%; /* Reduced size on desktop */
        }
    }

    .events-shape-one {
        position: absolute;
        top: -2.25rem; /* Center at corner (half of 4rem = 2rem) + 0.25rem extra up */
        right: -2.25rem; /* Center at corner (half of 4rem = 2rem) + 0.25rem extra right */
        width: 4rem; /* Adjusted for mobile */
        height: 4rem; /* Adjusted for mobile */
        background-color: transparent;
        border-radius: 9999px;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        border: 6px solid #ffea00fe;
    }

    /* Responsive adjustments for events shapes */
    @media (min-width: 768px) { /* md */
        .events-shape-one {
            top: -3.25rem; /* Center at corner (half of 6rem = 3rem) + 0.25rem extra up */
            right: -3.25rem; /* Center at corner (half of 6rem = 3rem) + 0.25rem extra right */
            width: 6rem;
            height: 6rem;
        }
    }

    .events-shape1 {
        position: absolute;
        width: 100%;
        height: 100%;
        background-color: #ffea006e;
        border-radius: 9999px;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }

    .events-shape-two {
        position: absolute;
        width: 33%; /* Reduced by 5% */
        height: 33%;
        bottom: -16.5%; /* Keep half of the shape below the image */
        left: -28%; /* Maintain previous left offset */
        background-color: #dbeafe;
        clip-path: polygon(75% 0%, 100% 50%, 75% 100%, 0% 100%, 25% 50%, 0% 0%);
    }

    /* Responsive adjustments for events shapes */
    @media (min-width: 768px) { /* md */
        .events-shape-two {
            width: 33%;
            height: 33%;
            bottom: -16.5%;
            left: -28%;
        }
    }

    .events-image {
        border-radius: 0.75rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        position: relative;
        z-index: 10;
        width: 100%; /* Fill the wrapper width */
    }

    /* Responsive adjustments for events image */
    @media (min-width: 768px) { /* md */
        .events-image {
            width: 100%; /* Keep filling the wrapper on desktop */
        }
    }

    /* About Section */
    .about-section {
        padding-top: 3rem; /* Adjusted for mobile */
        padding-bottom: 3rem; /* Adjusted for mobile */
        background-color: #f9fafb;
    }

    /* Responsive adjustments for about section */
    @media (min-width: 768px) { /* md */
        .about-section {
            padding-top: 5rem;
            padding-bottom: 8rem;
        }
    }

    .about-content-wrapper {
        display: flex;
        flex-direction: column; /* Stack vertically on mobile */
        align-items: center;
        gap: 1rem; /* Adjusted for mobile */
        padding-left: 1rem; /* Adjusted for mobile */
        padding-right: 1rem; /* Adjusted for mobile */
        margin-left: 0; /* Reset margin for mobile */
        margin-top: 2rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for about content wrapper */
    @media (min-width: 1020px) { /* md */
        .about-content-wrapper {
            flex-direction: row; /* Side-by-side on desktop */
            gap: 0rem;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            margin-left: -4rem;
        }
    }

    .about-image-area {
        width: 100%; /* Default to full width */
        position: relative;
        margin-left: 0; /* Reset margin for mobile */
        padding-top: 2rem; /* Add some space above image on mobile */
    }

    /* Responsive adjustments for about image area */
    @media (min-width: 1020px) { /* md */
        .about-image-area {
            width: 50%;
            margin-left: 10%;
            padding-top: 0;
        }
    }


    .about-shape-one {
        position: absolute;
        top: -0.75rem; /* Slight overlap at top-left */
        left: -0.75rem; /* Anchor to image corner */
        width: 6rem; /* Adjusted for mobile */
        height: 6rem; /* Adjusted for mobile */
        background-color: #dbeafe;
        border-radius: 9999px;
    }

    /* Responsive adjustments for about shapes */
    @media (min-width: 768px) { /* md */
        .about-shape-one {
            top: 5rem; /* Slightly more overlap on desktop */
            left: -4rem;
            width: 8rem;
            height: 8rem;
        }
    }

    .about-shape-two {
        position: absolute;
        bottom: -0.75rem; /* Slight overlap at bottom-right */
        right: -0.75rem; /* Anchor to image corner */
        width: 6rem; /* Reduced size on mobile */
        height: 6rem; /* Reduced size on mobile */
        background-color: #fff696ff;
        border-radius: 1rem;
        transform: rotate(12deg);
    }

    @media (min-width: 768px) { /* md */
        .about-shape-two {
            bottom: -3rem; /* Slightly more overlap on desktop */
            right: 8rem; /* Anchor to corner on desktop */
            width: 10rem; /* Reduced size on desktop */
            height: 10rem; /* Reduced size on desktop */
        }
    }

    .about-image {
        border-radius: 0.75rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        position: relative;
        z-index: 10;
        width: 80%; /* Adjusted for mobile */
    }

    /* Responsive adjustments for about image */
    @media (min-width: 768px) { /* md */
        .about-image {
            width: 60%; /* Reduce overall image size on desktop */
            margin-top: 24%; /* Move image even further down to align with 'Learn More' */
        }
    }

    .about-header {
        display: flex;
        flex-direction: row;
        gap: 0.5rem; /* Adjusted for mobile */
        margin-bottom: 1.5rem; /* Adjusted for mobile */
        justify-content: center; /* Center tabs on mobile */
    }

    /* Responsive adjustments for about header */
    @media (min-width: 768px) { /* md */
        .about-header {
            gap: 1rem;
            margin-bottom: 2rem;
            justify-content: flex-start; /* Align to start on desktop */
        }
    }

    .section-symbol {
        font-size: 1rem; /* Adjusted for mobile */
        margin-top: 1rem; /* Adjusted for mobile */
        color: #9a9a9aff;
    }

    /* Responsive adjustments for section symbol */
    @media (min-width: 768px) { /* md */
        .section-symbol {
            font-size: 1.2rem;
            margin-top: 1rem;
        }
    }

    .about-text-area {
        width: 100%; /* Default to full width */
        margin-top: 10%;
        margin-right: 0; /* Reset margin for mobile */
    }

    /* Responsive adjustments for about text area */
    @media (min-width: 1020px) { /* md */
        .about-text-area {
            width: 50%;
            margin-right: 5%;
        }
    }

    .about-description, .vision-description {
        font-size: 0.95rem; /* Adjusted for mobile */
        color: #4b5563; /* text-gray-700 */
        line-height: 1.625; /* leading-relaxed */
        margin-bottom: 1rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for descriptions */
    @media (min-width: 768px) { /* md */
        .about-description, .vision-description {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }
    }

    .content-slider-wrapper {
        overflow: hidden; /* Hide content that slides out of view */
        position: relative; /* Needed for absolute positioning of inner content if desired, or for containing the inner slider */
    }

    /* Inner container that holds all content blocks and performs the slide */
    .content-slider-inner {
        display: flex; /* Arrange content blocks horizontally */
        width: 200%; /* Two content blocks, each taking 100% of the wrapper's width */
        transition: transform 0.5s ease-in-out; /* Smooth sliding animation */
    }

    .content-block {
        width: 50%; /* Each content block takes 50% of the inner slider's width (which is 200% of wrapper) */
        flex-shrink: 0; /* Prevent content blocks from shrinking */
        padding: 0 0.5rem; /* Adjusted for mobile */
        box-sizing: border-box; /* Include padding in width calculation */
    }

    /* Responsive adjustments for content blocks */
    @media (min-width: 768px) { /* md */
        .content-block {
            padding: 0 1rem;
        }
    }

    .secondary-button {
        color: #1e40af;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        transition-property: transform;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
        font-size: 0.9rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for secondary button */
    @media (min-width: 768px) { /* md */
        .secondary-button {
            font-size: 0.7rem;
        }
    }

    .button-icon-right {
        margin-left: 0.25rem;
        transition-property: transform;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
    }

    .secondary-button:hover .button-icon-right {
        transform: translateX(0.25rem);
    }

    /* Membership Section */
    .membership-section {
        padding-top: 3rem; /* Adjusted for mobile */
        padding-bottom: 3rem; /* Adjusted for mobile */
        background-color: #ffffff;
    }

    /* Responsive adjustments for membership section */
    @media (min-width: 768px) { /* md */
        .membership-section {
            padding-top: 5rem;
            padding-bottom: 5rem;
        }
    }

    .section-header {
        text-align: center;
        margin-bottom: 2rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for section header */
    @media (min-width: 768px) { /* md */
        .section-header {
            margin-bottom: 3rem;
        }
    }

    .section-description {
        color: #4b5563;
        margin-top: 0.5rem;
        max-width: 100%; /* Default to full width on mobile */
        margin-left: auto;
        margin-right: auto;
        font-size: 0.9rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for section description */
    @media (min-width: 768px) {
        .section-description {
            max-width: 52rem;
            font-size: 1rem;
        }
    }

    .membership-cards-grid {
        display: grid;
        grid-template-columns: 1fr; /* Single column on mobile */
        gap: 1.5rem; /* Adjusted for mobile */
        padding-left: 1rem; /* Adjusted for mobile */
        padding-right: 1rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for membership cards grid */
    @media (min-width: 640px) { /* sm */
        .membership-cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)); /* Two columns on small screens */
            gap: 2rem;
        }
    }

    @media (min-width: 1024px) { /* lg */
        .membership-cards-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr)); /* Four columns on large screens */
        }
    }

    .membership-card {
        background-color: #ffffff;
        padding: 1.5rem; /* Adjusted for mobile */
        border-radius: 0.75rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        text-align: center;
        border-top: 4px solid #facc15;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;            /* Make card a flex container */
        flex-direction: column;   /* Stack contents vertically */
    }

    /* Responsive adjustments for membership card */
    @media (min-width: 768px) { /* md */
        .membership-card {
            padding: 2rem;
        }
    }

    .membership-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Fellow Membership special content */
    .circle-badge {
        width: 6rem;
        height: 6rem;
        border-radius: 9999px;
        background-color: #1e40af;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 2.25rem; /* text-4xl */
        margin: 0.25rem auto 0.75rem; /* center and space below */
    }

    @media (min-width: 768px) { /* md */
        .circle-badge {
            width: 7rem;
            height: 7rem;
            font-size: 2.5rem;
        }
    }

    .more-options {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1f2937;
    }

    .card-icon {
        margin-bottom: 0.75rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for card icon */
    @media (min-width: 768px) { /* md */
        .card-icon {
            margin-bottom: 1rem;
        }
    }

    .card-icon .material-icons {
        font-size: 2.5rem; /* Adjusted for mobile */
        color: #1e40af;
    }

    /* Responsive adjustments for card icon size */
    @media (min-width: 768px) { /* md */
        .card-icon .material-icons {
            font-size: 3rem;
        }
    }

    .card-title {
        font-size: 1.5rem; /* Adjusted for mobile */
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    /* Responsive adjustments for card title */
    @media (min-width: 768px) { /* md */
        .card-title {
            font-size: 1rem;
        }
    }

    .card-description {
        color: #4b5563;
        margin-bottom: 1rem; /* Adjusted for mobile */
        font-size: 0.8rem; /* Adjusted for mobile */
    }

    /* Responsive adjustments for card description */
    @media (min-width: 768px) { /* md */
        .card-description {
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }
    }

    .card-button {
        background-color: #1e40af;
        color: #ffffff;
        font-weight: 700;
        padding: 0.4rem 1rem; /* Adjusted for mobile */
        border-radius: 9999px;
        transition-property: background-color;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
        text-decoration: none;
        font-size: 0.8rem; /* Adjusted for mobile */
        display: inline-flex;
        align-items: center;
        margin-top: auto;         /* Push button to the bottom */
        align-self: center;       /* Center button horizontally */
    }

    /* Responsive adjustments for card button */
    @media (min-width: 768px) { /* md */
        .card-button {
            padding: 0.5rem 1.5rem;
            font-size: 0.6rem;
        }
    }

    .card-button:hover {
        background-color: #1e3a8a;
    }

    /* Footer */
    

    /* Animation Keyframes (no changes needed here for responsiveness, they scale automatically) */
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



    @keyframes zoom {
        from {
            transform: scale(0);
        }
        to {
            transform: scale(1.5);
        }
    }
    </style>
    <script>
    //     document.addEventListener('events-shape-one', (e) => {
    //     const shape = document.getElementById('events-shape-one');
    //     const sensitivity = 0.02; // Adjust for more or less movement

    //     // Calculate movement based on cursor position relative to screen center
    //     const mouseX = e.clientX - window.innerWidth / 2;
    //     const mouseY = e.clientY - window.innerHeight / 2;

    //     // Apply a subtle translation to the shape
    //     shape.style.transform = `translate(calc(-50% + ${mouseX * sensitivity}px), calc(-50% + ${mouseY * sensitivity}px))`;
    // });
    function enlargeSmiley() {
  const smileyImage = document.getElementById("events-shape-one");
  const shape1 = document.getElementById("events-shape1");
  if (smileyImage) { // Check if the image element exists
    // smileyImage.style.padding = "5rem";
    smileyImage.style.height = "10rem";
    smileyImage.style.width = "10rem";
    smileyImage.style.margin = "-2rem";
    smileyImage.style.animation = "ani 4s infinite linear";
    shape1.style.width = "3rem";
    shape1.style.height = "3rem";

    // smileyImage.style.display = "flex";
    // smileyImage.style.align-item = "center";
    // shape1.style.margin = "1rem";


  }
}

// Function to normalize the smiley image when moving out of text
function normalizeSmiley() {
  const smileyImage = document.getElementById("events-shape-one");
  if (smileyImage) { // Check if the image element exists
    smileyImage.style.height = "1rem";
    smileyImage.style.width = "1rem";
    smileyImage.style.animation = "none";
    shape1.style.width = "3rem";
    shape1.style.height = "3rem";
  }
}

    // function toggleMobileMenu() {
    //     const menu = document.getElementById('mobile-menu-button');
    //     const icon = document.getElementById('material-icons');
    //     const mobileMenuContent = document.getElementById('mobile-menu-content');
    //     const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
    //     let menuopen = false;
        
    //     menu.addEventListener('click',()=>{
    //         if (menuopen == false){
    //             mobileMenuContent.style.display = "flex";
    //             mobileMenuOverlay.style.display = "flex";
    //             // mobileMenuContent.style.flex-direction = "row";
    //             // mobileMenuOverlay.style.flex-direction = "row";
    //             menuopen = true;

    //         }

    //         else if(menuopen == true){
    //             mobileMenuContent.style.display = "none";
    //             mobileMenuOverlay.style.display = "none";
    //             menuopen = false;
    //         }
    //         })
        

    //     icon.addEventListener('click',()=>{
    //             if (menuopen == false){
    //                 mobileMenuContent.style.display = "flex";
    //                 mobileMenuOverlay.style.display = "flex";
    //                 // mobileMenuContent.style.flex-wrap = "wrap";
    //                 // mobileMenuOverlay.style.flex-direction = "row";
    //                 menuopen = true;

    //             }

    //             else if(menuopen == true){
    //                 mobileMenuContent.style.display = "none";
    //                 mobileMenuOverlay.style.display = "none";
    //                 menuopen = false;
    //             }
    //         })
        

    //     mobileMenuOverlay.addEventListener('click',()=>{
    //             if(menuopen == true){
    //                 mobileMenuContent.style.display = "none";
    //                 mobileMenuOverlay.style.display = "none";
    //                 menuopen = false;
    //             }
    //         })
    //     }

    //         document.addEventListener('DOMContentLoaded', function () {
    //         const mobileDropdownToggle = document.getElementById('mobile-dropdown-toggle');
    //         const mobileDropdownMenu = document.getElementById('mobile-dropdown-menu');
    //         if (mobileDropdownToggle && mobileDropdownMenu) {
    //             mobileDropdownToggle.addEventListener('click', function (e) {
    //                 e.stopPropagation();
    //                 mobileDropdownMenu.classList.toggle('hidden');
    //                 // Optionally rotate the arrow icon
    //                 const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
    //                 if (icon) {
    //                     icon.style.transform = mobileDropdownMenu.classList.contains('hidden') ? '' : 'rotate(180deg)';
    //                 }
    //             });
    //             // Optional: close dropdown when clicking outside
    //             document.addEventListener('click', function (e) {
    //                 if (!mobileDropdownMenu.classList.contains('hidden')) {
    //                     if (!mobileDropdownMenu.contains(e.target) && !mobileDropdownToggle.contains(e.target)) {
    //                         mobileDropdownMenu.classList.add('hidden');
    //                         const icon = mobileDropdownToggle.querySelector('.dropdown-icon');
    //                         if (icon) icon.style.transform = '';
    //                     }
    //                 }
    //             });
    //         }

            document.addEventListener('DOMContentLoaded', function () {
            const aboutUsTab = document.getElementById('about-us-tab');
            const visionTab = document.getElementById('vision-tab');
            const contentSliderInner = document.querySelector('.content-slider-inner');

            // Function to show the About Us content
            aboutUsTab.addEventListener('click', function() {
                contentSliderInner.style.transform = 'translateX(0)'; // Slide to show About Us
                aboutUsTab.classList.add('active-tab');
                visionTab.classList.remove('active-tab');
            });

            // Function to show the Vision content
            visionTab.addEventListener('click', function() {
                contentSliderInner.style.transform = 'translateX(-50%)'; // Slide to show Vision
                visionTab.classList.add('active-tab');
                aboutUsTab.classList.remove('active-tab');
            });
        });
    </script>
</head>
<body class="app-body">
    <?php include 'header.php'; ?>
    
    <main>
        <section class="hero-section hero-clip">
            <div class="hero-content">
                <div class="hero-text-area">
                    <h1 class="hero-title">Join the Future of Engineering &amp; Aerospace</h1>
                    <p class="hero-subtitle">Become a member of SAMP today and take the next step in advancing your career while contributing to the future of engineering.</p>
                    <a class="button primary-button" href="membership.php#membership-types">
                        Register Now <span class="material-icons button-icon">arrow_forward</span>
                    </a>
                </div>
                <div class="hero-image-area">
                    <div class="hero-shape-one"></div>
                    <div class="hero-shape-two"></div>
                    <img class="hero-image" src=""/>
                </div>
            </div>
        </section>
        <section class="events-section" id="events">

            <!-- <div class="container">
                <div class="loop">
                <div class="a1">
                    <div class="a2">
                        <div class="a3">
                            <div class="a4"></div>
                        </div>
                    </div>
                </div>
                </div> -->
                <div class="container">
                <div class="events-content-wrapper">
                    
                        <div class="events-text-area">
                            <h2 class="section-tagline">Stay Connected</h2>
                            <h3 class="section-title">Upcoming Events</h3>
                            <div class="event-list">
                                <div class="event-card" onmouseover="enlargeSmiley()" onmouseout="normalizeSmiley()">
                                    <p class="event-date">9th Annual National Level Connection | 2025-04-01</p>
                                    <h4 class="event-title-card">"The Society for Technocracy Engineering Professionals is proud to announce the successful organization of its 9th Annual National Level Convention, which took place on April 1st, 2025."</h4>
                                    <a class="event-link" onclick="window.open('img/Annual-Celestial-Event-Calendar-2025_Final.pdf', '_blank')" href="#">https://sampinfo.org/PROSP.pdf</a>
                                </div>
                                <div class="event-card" onmouseover="enlargeSmiley()" onmouseout="normalizeSmiley()">
                                    <p class="event-date">1000+ Students Membership | 2024-11-28</p>
                                    <h4 class="event-title-card">SOCIETY FOR AEROSPACE AND MECHANICAL PROFESSIONALS 1000+ Students Membership</h4>
                                    <a class="event-link" onclick="window.open('img/Annual-Celestial-Event-Calendar-2025_Final.pdf', '_blank')" href="#">https://sampinfo.org/member.php</a>
                                </div>
                            </div>
                        </div>
                        <div class="events-image-area">
                            <div class="events-figure">
                                <div id="events-shape-one" class="events-shape-one"><div id="events-shape1" class="events-shape1"></div></div>
                                <div class="events-shape-two"></div>
                                <img alt="A photo of a conference room with a presentation on a screen." class="events-image" onmouseover="enlargeSmiley()" onmouseout="normalizeSmiley()" src="img/event.png"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="about-section" id="about">
            <div class="container">
                <div class="about-content-wrapper">
                    <div class="about-image-area">
                        <div class="about-shape-one"></div>
                        <div class="about-shape-two"></div>
                        <img alt="A group of diverse students collaborating around a table with laptops" class="about-image" src="img/about.png"/>
                    </div>
                    <div class="about-text-area">
                        <div class="about-header">
                        <h2 id="about-us-tab" class="section-tagline active-tab">About Us </h2>
                        <h3 class="section-symbol">|</h3>
                        <h2 id="vision-tab" class="section-tagline">Vision</h2>
                        </div>
                        <h3 class="section-title">Shaping Tomorrow's Innovators</h3>
                        <div class="content-slider-wrapper">
                            <div class="content-slider-inner">
                                <div id="about-description-content" class="content-block">
                                    <p class="about-description">The Society for Aerospace and Mechanical Professionals (SAMP) is a dynamic platform that unites students, researchers, and industry experts in the fields of aerospace and mechanical engineering. It aims to promote innovation, knowledge sharing, and professional growth through technical events, workshops, industrial visits, and collaborative projects.</p>
                                    <a class="button secondary-button" href="about.php">
                                        Learn More <span class="material-icons button-icon-right">arrow_forward</span>
                                    </a>
                                </div>
                                <div id="vision-description-content" class="content-block">
                                    <p class="vision-description">To be a premier society advancing aerospace and mechanical engineering for the benefit of humanity, we are dedicated to fostering innovation, education, and collaboration. Our mission is to solve complex challenges and create a sustainable future through groundbreaking research and the development of cutting-edge technologies.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="membership-section" id="membership">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-tagline">Unlock Your Potential</h2>
                    <h3 class="section-title">Choose Your Membership</h3>
                    <p class="section-description">We offer a range of membership options tailored for every stage of your professional journey.</p>
                </div>
                <div class="membership-cards-grid">
                    <div class="membership-card student-membership-card">
                        <div class="card-icon">
                            <span class="material-icons">school</span>
                        </div>
                        <h4 class="card-title">Student Membership</h4>
                        <p class="card-description">For aspiring engineers currently enrolled in academic programs.</p>
                        <a class="button card-button" href="membership.php#membership-types">
                            Apply Now <span class="material-icons button-icon-right">east</span>
                        </a>
                    </div>
                    <div class="membership-card life-membership-card">
                        <div class="card-icon">
                            <span class="material-icons">workspace_premium</span>
                        </div>
                        <h4 class="card-title">Professional Membership</h4>
                        <p class="card-description">A lifelong commitment to excellence and innovation in the field.</p>
                        <a class="button card-button" href="membership.php#membership-types">
                            Apply Now <span class="material-icons button-icon-right">east</span>
                        </a>
                    </div>
                    <div class="membership-card institutional-membership-card">
                        <div class="card-icon">
                            <span class="material-icons">business_center</span>
                        </div>
                        <h4 class="card-title">Institutional Membership</h4>
                        <p class="card-description">For organizations and institutions dedicated to engineering.</p>
                        <a class="button card-button" href="membership.php#membership-types">
                            Apply Now <span class="material-icons button-icon-right">east</span>
                        </a>
                    </div>
                    <div class="membership-card industrial-membership-card">
                        <div class="circle-badge">2+</div>
                        <div class="more-options">More Options</div>
                        <p class="more-options-sub">Explore Fellow pathways and benefits tailored for senior professionals.</p>
                        <a class="button card-button" href="membership.php#membership-types">Explore Options <span class="material-icons button-icon-right">east</span></a>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php include 'footer.php'; ?>
</body>
</html>