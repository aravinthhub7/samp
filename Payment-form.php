<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Payment Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
    <style>
        /* General Body and Container Styling */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #1c3d7e; /* A deep blue to match the image */
            color: white;
            padding: 1.5rem; /* Reduced */
            position: relative;
        }
        
        .header h1 {
            font-size: 1.875rem; /* Reduced for mobile */
            font-weight: 700;
            margin-right: 1.25rem; /* Slightly more space on mobile */
        }

        @media (min-width: 640px) {
            .header h1 {
                font-size: 2.5rem; /* Slightly reduced on desktop */
                margin-right: 2rem; /* Increase space on desktop */
            }
        }

        .header .company-logo {
            font-size: 1rem; /* Further reduced for mobile */
            font-weight: 700;
            display: flex;
            align-items: center;
        }

        @media (min-width: 768px) {
            .header .company-logo {
                font-size: 1.2rem; /* Reduced Desktop */
            }
        }
        
        /* Mobile-specific header adjustments */
        @media (max-width: 639px) {
            /* Hide PAYMENT FORM title on mobile */
            .header h1 {
                display: none;
            }
            /* Hide the description under SAMP on mobile */
            .header .company-logo .text-sm {
                display: none;
            }
            /* Make SAMP bigger and ensure it sits to the right of the logo, centered in its small column */
            .header .company-logo {
                font-size: 1.5rem; /* Even larger SAMP on mobile */
                justify-content: flex-start; /* Keep left-aligned row-wise */
            }
            .header .company-logo > div {
                display: flex;
                flex-direction: column;
                justify-content: center; /* Center SAMP text vertically within its column */
                text-align: left; /* keep left text alignment */
            }
        }
        
        .header {
            height: 80px; /* Restore taller height for better vertical centering */
            width: 100%; /* Ensure background reaches the right edge */
            margin-right: 0; /* Remove side margin to cover right end */
        }

        .company-logo img{
            height: 64px; /* Reduced */
            margin-right: 1rem;
        }

        /* Diagonal line effect from the invoice image */
        .header::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 50%;
            height: 100%;
            background-color: #3b82f6; /* A lighter blue */
            clip-path: polygon(100% 0, 0 100%, 100% 100%);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center; /* keep items vertically centered within header-content */
            position: relative;
            z-index: 10;
            height: 100%; /* ensure it uses full header height for vertical centering */
        }

        .container {
            max-width: 75%; /* Reduced */
            margin: 4% auto; /* Reduced */
            /* padding: 48px 16px; */
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            background-color: white;

        }

        .container1{
            max-width: 90%;
            margin:5%;
            
        }


        .online-title {
            font-size: 1.1rem; /* Further reduced */
            margin-bottom: 1.5rem;
        }

        .offline-payment{
            font-size: 1.1rem; /* Further reduced */
            /* margin-bottom: 2rem; */
            margin-left: 2px;
        }



        .online-div{
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        @media (min-width: 768px) {
            .online-div{
                flex-direction: row;
                align-items: center;
            }
        }

        /* Typography and Spacing */
        .text-3xl { font-size: 1.5rem; line-height: 2.25rem; } /* Reduced */
        .text-xl { font-size: 1.125rem; line-height: 1.75rem; } /* Reduced and fixed comma */
        .text-lg { font-size: 1rem; line-height: 1.75rem; } /* Reduced */
        .text-sm { font-size: 0.875rem; line-height: 1.25rem; } /* Reduced */
        
        .font-bold { font-weight: 700; }
        .font-semibold { font-weight: 600; }
        .font-medium { font-weight: 500; }
        .text-center { text-align: center; }
        .text-gray-700 { color: #374151; }
        .text-gray-500 { color: #6b7280; }
        .text-blue-600 { color: #2563eb; }
        .mb-10 { margin-bottom: 40px; }
        .mb-6 { margin-bottom: 24px; }
        .my-8 { margin-top: 32px; margin-bottom: 32px; }
        .mt-8 { margin-top: 32px; }
        .ml-3 { margin-left: 12px; }
        .ml-4 { margin-left: 16px; }
        .p-6 { padding: 24px; }
        .p-8 { padding: 32px; }
        .pr-8 { padding-right: 32px; }
        .pr-10 { padding-right: 40px; }
        .py-2 { padding-top: 8px; padding-bottom: 8px; }
        .px-6 { padding-left: 24px; padding-right: 24px; }

        /* Layout and Form Elements */
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-center { justify-content: center; }
        .justify-between { justify-content: space-between; }
        .w-full { width: 100%; }
        .h-5 { height: 20px; }
        .w-5 { width: 20px; }
        .relative { position: relative; }
        .hidden { display: none; }
        
        /* New form-specific classes */
        .form-grid { display: grid; }
        .form-grid-cols-1 { grid-template-columns: repeat(1, minmax(0, 1fr)); }
        .form-gap-6 { gap: 32px; } /* Reduced */
        .form-row-span-2 { grid-row: span 2 / span 2; }
        @media (min-width: 768px) {
            .md\:form-grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
            .md\:form-col-span-1 { grid-column: span 1 / span 1; }
            .md\:form-col-span-2 { grid-column: span 2 / span 2; }
            .text-3xl { font-size: 2rem; line-height: 2.5rem; } /* Reduced */
            .text-xl { font-size: 1.25rem; line-height: 1.75rem; } /* Reduced */
            .text-lg { font-size: 1.125rem; line-height: 1.75rem; } /* Reduced */
            .text-sm { font-size: 1rem; line-height: 1.25rem; } /* Reduced */
        }

        /* Form-specific Styling */
        .form-border { border-width: 1px; }
        .form-border-gray-300 { border-color: #d1d5db; }
        .form-rounded-lg { border-radius: 8px; }
        .rounded-md { border-radius: 6px; }
        .rounded { border-radius: 4px; }
        .form-label {
            display: block;
            font-weight: 500;
            font-size: 0.9rem; /* Further reduced for mobile */
            line-height: 1.25rem;
            color: #374151;
            margin-bottom: 16px; /* Reduced */
        }

        .form-input {
            border-color: #d1d5db;
            border-radius: 6px;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            width: 80%;
            padding: 8px 12px;
            font-size: 0.9rem; /* Further reduced for mobile */
        }

        @media (min-width: 768px) {
            .form-label{
                font-size: 1.05rem; /* Further reduced for desktop */
            }

            .form-input{
                font-size: 0.95rem; /* Further reduced for desktop */
                width: 100%;
            }

        }
        .form-select { padding-right: 40px; }

        /* Buttons and Images */
        .form-btn {
            font-weight: 700;
            border-radius: 8px;
            transition: background-color 0.3s ease;
          
        }

        .form-pay-blue {
            background-color: #edededff;
            color: #717171ff;
            padding: 10px 24px; Reduced
            margin-top: 24px; /* Reduced */
            margin-right: 16px; /* Reduced */
            font-size: 0.7rem;
        }

        @media (min-width: 768px) {
            .form-pay-blue {
            background-color: #edededff;
            color: #717171ff;
            padding: 10px 24px; /* Reduced */
            margin-top: 32px; /* Reduced */
            margin-right: 36px; /* Reduced */
            font-size: 0.8rem;
            }
        }

        .form-btn-blue {
            background-color: #2563eb;
            color: #fff;
            padding: 10px 24px; /* Reduced */
            margin-top: 32px; /* Reduced */
        }
        .form-btn-blue:hover { background-color: #1d4ed8; }
        /* .form-pay-blue:hover { background-color: #1d4ed8; } */
        .form-btn-white {
            background-color: #fff;
            border: 1px solid #d1d5db;
            color: #374151;
            padding: 8px 24px;
        }
        .form-btn-white:hover { background-color: #f9fafb; }

        .pay-div {
            display: flex;
            align-items: start;
            justify-content: space-between;
            max-width: 550px;
        }

        .razorpay-logo { 
            height: 40px; /* Reduced */
            /* margin-top: 10%; */
            /* margin-left: 20%; */
        }

        .image-container {
                position: relative;
                display: none;
                width: auto;
                height: 100%;
            }
        .image-container img {
            width: auto;
            height: 100%;
            object-fit: cover;
            align-items: center;
        }
        .cancel-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid white;
            font-weight: bold;
            font-size: 14px;
            line-height: 1;
            z-index: 10;
        }

                .upload{
            display: flex;
            align-items: center;
            justify-content: center;
            width: auto;
            height: 24vh; /* Reduced */
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            background-color: #f9fafb;
            transition: background-color 0.2s ease-in-out;
            overflow: hidden;
        }

        .upload-label {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            background-color: #f9fafb;
            transition: background-color 0.2s ease-in-out;
            overflow: hidden;
        }
        .upload-label:hover { background-color: #f3f4f6; }



        .upload-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            width: 60%; /* Reduced */
            height: 60%; /* Reduced */
        }

        @media (min-width: 768px) {
            .razorpay-logo {
            height: 56px; /* Reduced */
            margin-top: 10%;
            }
        }

        /* Upload area and image preview */
        @media (min-width: 768px) {
            .image-container {
                position: relative;
                display: none;
                width: auto;
                height: 100%;
            }
        .image-container img {
            width: auto;
            height: 100%;
            object-fit: cover;
            align-items: center;
        }
        .cancel-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid white;
            font-weight: bold;
            font-size: 14px;
            line-height: 1;
            z-index: 10;
        }

                .upload{
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60%;
            height: 80%; /* Reduced */
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            background-color: #f9fafb;
            transition: background-color 0.2s ease-in-out;
            overflow: hidden;
        }

        .upload-label {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            background-color: #f9fafb;
            transition: background-color 0.2s ease-in-out;
            overflow: hidden;
        }
        .upload-label:hover { background-color: #f3f4f6; }



        .upload-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            /* width: 70%;
            height: 70%; */
        }
    }

        .error-message {
            color: #ef4444;
            font-size: 0.75rem;
            line-height: 1rem;
            margin-top: 4px;
            display: none;
        }
        
        .success-message {
            color: #10b981; /* Green color for success */
            font-weight: 500;
            margin-top: 1rem;
            display: none;
        }

        .card{
            /* border: 1px solid #acacacff; */
            border-radius: 8px;
            /* padding: 24px; */
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            margin-top: 5%;
            background-color: #f7f7f7ff;
        }

        @media (min-width: 1020px) {
            .card{
                border-radius: 8px;
                padding: 24px;
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
                margin-top: 5%;
                background-color: #f7f7f7ff;

            }
        }

        .off-disc{
            font-size: 0.85rem; /* Further reduced for mobile */
            margin-left: 2px;
            color: #374151;
            line-height: 1.5rem;
            padding-top: 0%;
            margin-top: 0.5%;
        }

        .icon{
            font-size: 1rem; /* Further reduced for mobile */
            /* margin-right: 8px; */
            margin-top: 0;
            margin-left: 0;
        }

        .download{
            margin: 0;
        }

        @media (min-width: 768px) {
            .off-disc{
                font-size: 1rem; /* Further reduced for desktop */
                margin-left: 12px;
                color: #374151;
                line-height: 1.75rem;
                padding-top: 0%;
                margin-top: 0.5%;
            }

            .icon{
                font-size: 1.2rem; /* Further reduced for desktop */
            /* margin-right: 8px; */
                margin-top: 0;
            }
        }

        .pay{
            /* color: #2563eb; */
        }
    </style>
    <!-- <php include 'header.php'; ?> -->
</head>
<body class="bg-gray-50">
        <div class="container">
        <!-- Header from the invoice image -->
        <div class="header">
            <div class="header-content">
                <div class="company-logo">
                    <img src="img/logo.png" alt="Company Logo"/>
                    <div>
                        SAMP<br/>
                        <span class="font-normal text-sm">SOCIETY FOR AEROSPACE & MECHANICAL PROFESSIONALS</span>
                    </div>
                </div>
                <h1>PAYMENT FORM</h1>
            </div>
        </div>

        <form class="container1" onsubmit="return validateForm();"> 
        <!-- //onsubmit="return validateForm();" -->
        <!-- <h1 class="pay text-3xl font-bold text-center mb-10">Payment</h1> -->
        
        <div class="online-div">
            <div class="md:form-col-span-1">
            <input class="h-5 w-5 text-blue-600 border-gray-300 rounded-md" id="online-payment-radio" name="payment-method" onchange="showPayment('online')" type="radio"/>
            <label class="online-title" for="online-payment-radio">Online Payment</label>
            </div>
            <div class="relative ml-4">
                <select class="form-input form-select bg-gray-200" id="membership-type-select" onchange="updateTotal()" data-required="true">
                    <option value="" selected>-</option>
                    <option value="student">Student</option>
                    <option value="professional">Professional member</option>
                    <option value="fellow">Fellow member</option>
                    <option value="institutional">Institutional member</option>
                </select>
                <span class="error-message" id="membership-type-select-error">This field is mandatory.</span>
            </div>
        </div>
        
        <div id="online-payment-section" style="display: none;" class="card">
            <div class="form-border form-border-gray-300 form-rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-6">Personal Details</h2>
                <div class="form-grid form-grid-cols-1 md:form-grid-cols-4 form-gap-6">
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="initial">Initial</label>
                        <input class="form-input" id="initial" placeholder="only capital" type="text" data-required="true" name="Initial"/>
                        <span class="error-message" id="initial-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="full-name">Full Name</label>
                        <input class="form-input" id="full-name" placeholder="EX:X.X.X.X.X" type="text" data-required="true" name="Full name"/>
                        <span class="error-message" id="full-name-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="father-name">Father Name</label>
                        <input class="form-input" id="father-name" placeholder="EX:X.X.X.X.X" type="text" data-required="true" name="Father name"/>
                        <span class="error-message" id="father-name-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="mother-name">Mother name</label>
                        <input class="form-input" id="mother-name" placeholder="EX:X.X.X.X.X" type="text" data-required="true" name="Mother name"/>
                        <span class="error-message" id="mother-name-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-2">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-input" id="email" placeholder="EX: axxxx@gmail.com" type="email" data-required="true" name="Email"/>
                        <span class="error-message" id="email-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-2">
                        <label class="form-label" for="mobile-number" >Mobile Number</label>
                        <input class="form-input" id="mobile-number" placeholder="EX: 96.x.x.x.x" type="number" data-required="true" name="Mobile number"/>
                        <span class="error-message" id="mobile-number-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-2">
                        <label class="form-label" for="address" >Address</label>
                        <textarea class="form-input" id="address" placeholder="EX:X.X.X.X" rows="5" data-required="true" name="Address"></textarea>
                        <span class="error-message" id="address-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-2 form-row-span-2">
                        <label class="form-label" for="photo-upload">Upload Photograph</label>
                        <div class="upload">
                            <label class="upload-label" id="upload-area" for="photo-upload">
                                <div id="upload-content" class="upload-content">
                                    <p class="mb-2 text-sm text-gray-500" id="upload-instruction"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                    <div id="image-container" class="image-container">
                                        <img id="image-preview" src="" alt="Uploaded photo"/>
                                        <span id="cancel-btn" class="cancel-btn">X</span>
                                    </div>
                                </div>
                                <input id="photo-upload" type="file" accept="image/*" class="hidden" data-required="true" name="Photo"/>
                            </label>
                        </div>
                        <span class="error-message" id="photo-upload-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="dob">Date of Birth</label>
                        <div class="relative">
                            <input class="form-input" id="dob" type="date" data-required="true" name="Date of Birth"/>
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <!-- <i class="material-icons text-gray-400">calendar_today</i> -->
                            </span>
                        </div>
                        <span class="error-message" id="dob-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="gender">Gender</label>
                        <select class="form-input form-select" id="gender" data-required="true" name="Gender">
                            <option value="">Select Gender</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                        <span class="error-message" id="gender-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="state">State</label>
                        <select class="form-input form-select" id="state" data-required="true" name="State">
                            <option value="">Select State</option>
                            <option value="Andhra Pradesh">Andhra Pradesh</option>
                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                            <option value="Assam">Assam</option>
                            <option value="Bihar">Bihar</option>
                            <option value="Chhattisgarh">Chhattisgarh</option>
                            <option value="Goa">Goa</option>
                            <option value="Gujarat">Gujarat</option>
                            <option value="Haryana">Haryana</option>
                            <option value="Himachal Pradesh">Himachal Pradesh</option>
                            <option value="Jharkhand">Jharkhand</option>
                            <option value="Karnataka">Karnataka</option>
                            <option value="Kerala">Kerala</option>
                            <option value="Madhya Pradesh">Madhya Pradesh</option>
                            <option value="Maharashtra">Maharashtra</option>
                            <option value="Manipur">Manipur</option>
                            <option value="Meghalaya">Meghalaya</option>
                            <option value="Mizoram">Mizoram</option>
                            <option value="Nagaland">Nagaland</option>
                            <option value="Odisha">Odisha</option>
                            <option value="Punjab">Punjab</option>
                            <option value="Rajasthan">Rajasthan</option>
                            <option value="Sikkim">Sikkim</option>
                            <option value="Tamil Nadu">Tamil Nadu</option>
                            <option value="Telangana">Telangana</option>
                            <option value="Tripura">Tripura</option>
                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                            <option value="Uttarakhand">Uttarakhand</option>
                            <option value="West Bengal">West Bengal</option>
                        </select>
                        <span class="error-message" id="state-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="nationality">Nationality</label>
                        <input class="form-input" id="nationality" placeholder="Ex: Indian" type="text" data-required="true" name="Nationality"/>
                        <span class="error-message" id="nationality-error">This field is mandatory.</span>
                    </div>
                </div>
                <h2 class="text-xl font-semibold mt-8 mb-6">Education Details</h2>
                <div class="form-grid form-grid-cols-1 md:form-grid-cols-4 form-gap-6">
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="college-name">College Name</label>
                        <input class="form-input" id="college-name" placeholder="Ex: Ful College Name" type="text" data-required="true" name="College name"/>
                        <span class="error-message" id="college-name-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="college-location">College Location</label>
                        <input class="form-input" id="college-location" placeholder="Ex: Namakkal" type="text" data-required="true" name="College location"/>
                        <span class="error-message" id="college-location-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="branch">Branch</label>
                        <input class="form-input" id="branch" placeholder="Ex: BE" type="text" data-required="true" name="Branch"/>
                        <span class="error-message" id="branch-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="course">Course</label>
                        <input class="form-input" id="course" placeholder="Ex: Computer Science and E" type="text" data-required="true" name="Course"/>
                        <span class="error-message" id="course-error">This field is mandatory.</span>
                    </div>
                    <div class="md:form-col-span-1">
                        <label class="form-label" for="studying">Studying (UG/PG, SEM)</label>
                        <input class="form-input" id="studying" placeholder="Select" type="text" data-required="true" name="Studying"/>
                        <span class="error-message" id="studying-error">This field is mandatory.</span>
                    </div>
                    <!-- <div class="md:form-col-span-1">
                        <label class="form-label" for="duration">Duration Membership</label>
                        <input class="form-input" id="duration" placeholder="Select" type="text" data-required="true" name="Duration Membership"/>
                        <span class="error-message" id="duration-error">This field is mandatory.</span>
                    </div> -->
                    <div class="md:form-col-span-2">
                        <label class="form-label" for="recommendation">Recommendation from staff / Hod</label>
                        <input class="form-input" id="recommendation" placeholder="Enter Name" type="text" name="Recommendation"/>
                    </div>
                </div>
                <div class="mt-8">
                    <div class="flex items-start justify-between ">
                        <div>
                            <div style="display:flex; flex-direction: row;" class="text-2xl font-bold" ><p class="text-2xl font-bold" >Total : ₹</p><p id="total-amount" ></p>   </div>
                            <div class="pay-div">
                                <button class="form-btn form-pay-blue" id="rzp-button1" onclick="return validateForm2();" disabled>Pay Now</button>
                                <img alt="Razorpay logo" class="razorpay-logo" src="img/razor.png"/>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 text-center">
                        <button class="form-btn form-btn-blue" type="submit" id="submit-button">Submit</button>
                        <p>(Click on Submit to Pay)</p>
                        <p id="success-message" class="success-message">The email is sent to the organization ✓</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center my-8 text-gray-500 font-medium">(OR)</div>
        
        <div class="flex items-center mb-6">
            <input checked="" class="h-5 w-5 text-blue-600 border-gray-300 rounded-md" id="offline-payment-radio" name="payment-method" onchange="showPayment('offline')" type="radio"/>
            <label class="offline-payment" for="offline-payment-radio">Offline Payment</label>
        </div>
        
        <div id="offline-payment-section" >
            <div class="bg-gray-100 p-8 rounded-lg card">
                <div class="flex items-start mb-6">
                    <p class="icon">📧</p>
                    <p class="off-disc">Download the application form and send it to the mail <a class="text-blue-600 font-medium" href="mailto:membershipsamp@gmail.com">membershipsamp@gmail.com</a></p>
                </div>
                <div class="flex items-start">
                    <p class="icon">📬</p>
                    <p class="off-disc">Download the application form and send the hard copy to the address <span class="font-medium">1/A, VOC, Padur, Chennai - 603 103, Tamil Nadu, India</span></p>
                </div>
                <div class="download">
                    <button class="form-btn form-btn-blue" id="download-button">Download</button>
                </div>
            </div>
        </div>
    </form>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<!-- <php include 'footer.php'; ?> -->
    <!-- jspdf library for PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        // Function to handle the visibility of online/offline payment sections
        function showPayment(type) {
            if (type === 'online') {
                document.getElementById('online-payment-section').style.display = 'block';
                document.getElementById('offline-payment-section').style.display = 'none';
            } else {
                document.getElementById('online-payment-section').style.display = 'none';
                document.getElementById('offline-payment-section').style.display = 'block';
            }
        }

        // Function to handle image preview for the upload area
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                displayImage(file);
                // Hide any previous error message for the photo upload
                document.getElementById('photo-upload-error').style.display = 'none';
            }
        }

        // Function to handle the image cancel button
        function cancelImage(event) {
            // Prevent the label's click event from re-triggering the file input
            event.stopPropagation();
            event.preventDefault();
            
            const output = document.getElementById('image-preview');
            const container = document.getElementById('image-container');
            const instruction = document.getElementById('upload-instruction');
            const fileInput = document.getElementById('photo-upload');

            // Reset the file input value to allow the same file to be selected again
            fileInput.value = '';
            
            // Hide the image and show the instruction
            output.src = '';
            container.style.display = 'none';
            instruction.style.display = 'block';
        }

        // Function to display the image preview
        function displayImage(file) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('image-preview');
                const container = document.getElementById('image-container');
                const instruction = document.getElementById('upload-instruction');
                
                output.src = reader.result;
                container.style.display = 'block';
                instruction.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        // Function to handle drag-and-drop events
        function setupDragAndDrop() {
            const uploadArea = document.getElementById('upload-area');

            // Prevent default behavior for all drag events
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, preventDefaults, false);
            });

            // Add hover effect
            ['dragenter', 'dragover'].forEach(eventName => {
                uploadArea.addEventListener(eventName, () => uploadArea.style.backgroundColor = '#f3f4f6', false);
            });

            // Remove hover effect
            ['dragleave', 'drop'].forEach(eventName => {
                uploadArea.addEventListener(eventName, () => uploadArea.style.backgroundColor = '#f9fafb', false);
            });

            // Handle the drop event
            uploadArea.addEventListener('drop', handleDrop, false);

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;

                if (files.length > 0) {
                    const file = files[0];
                    if (file.type.startsWith('image/')) {
                        // Display the dropped image
                        displayImage(file);
                        // Also set the file to the hidden input
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(file);
                        document.getElementById('photo-upload').files = dataTransfer.files;
                        // Hide any previous error message
                        document.getElementById('photo-upload-error').style.display = 'none';
                    }
                }
            }
        }
        
        // Function to update the total based on membership type
        function updateTotal() {
            const selectElement = document.getElementById('membership-type-select');
            const totalElement = document.getElementById('total-amount');
            const selectedValue = selectElement.value;

            // Define the prices for each membership type
            const prices = {
                'student': '300',
                'professional': '2000',
                'fellow': '3000',
                'institutional': '15000'
            };

            // Get the price, defaulting to '-' if no membership is selected
            const price = prices[selectedValue] || '-';
            
            if (price === '-') {
                totalElement.textContent = `-${price}`;
            } else {
                totalElement.textContent = `${price}`;
            }
        }

        function startPayment(order_id, amount, name, email) {
            const contact = document.getElementById('mobile-number').value;
            var options = {
                key: "rzp_test_RBAanpXD67sutR", // Enter the Key ID generated from the Dashboard
                amount: amount, // Amount is in currency subunits. 
                currency: "INR",
                name: "SAMP",
                description: "Test transaction",
                            image: "img/logo.png",
                            order_id: order_id, // This is a sample Order ID. Pass the `id` obtained in the response of Step 1
                            prefill: {
                                name: name,
                                email: email,
                                contact: contact
                            },
                            theme: {
                                "color": "#3399cc"
                            }
                        };
                    var rzp = new Razorpay(options);
                    rzp.open();
                       
                }

        

        // New function to validate the form
        function validateForm() {
            // Get all required input elements
            const requiredFields = document.querySelectorAll('[data-required="true"]');
            let formIsValid = true;
            
            // First, clear all previous error messages and success message
            document.querySelectorAll('.error-message').forEach(el => {
                el.style.display = 'none';
            });
            document.getElementById('success-message').style.display = 'none';
            
            // Loop through each required field and check for a value
            requiredFields.forEach(field => {
                let isFieldValid = true;

                // Special check for photo upload
                if (field.id === 'photo-upload') {
                    if (field.files.length === 0) {
                        isFieldValid = false;
                    }
                } else if (field.tagName === 'SELECT') {
                    if (field.value === '') {
                        isFieldValid = false;
                    }
                } else {
                    if (field.value.trim() === '') {
                        isFieldValid = false;
                    }
                }
                
                // If the field is not valid, show the error message and set the flag
                if (!isFieldValid) {
                    const errorElementId = field.id + '-error';
                    const errorElement = document.getElementById(errorElementId);
                    if (errorElement) {
                        errorElement.style.display = 'block';
                    }
                    formIsValid = false;
                }
            });

            if (formIsValid) {
                k = true;
                const submitButton = document.getElementById('submit-button');
                submitButton.disabled = true;
                const payButton = document.getElementById('rzp-button1');
                payButton.style.backgroundColor = '#2563eb';
                payButton.style.color = 'white';
                payButton.disabled = false;

                // document.getElementById('success-message').style.display = 'block';
                // generatePDF();

                handleFormSubmit(event);
                return false;
            }
            
            // If the form is not valid, prevent submission
            return false;
        }

        function validateForm2() {
            // Get all required input elements
            const requiredFields = document.querySelectorAll('[data-required="true"]');
            let formIsValid = true;
            
            // First, clear all previous error messages and success message
            document.querySelectorAll('.error-message').forEach(el => {
                el.style.display = 'none';
            });
            document.getElementById('success-message').style.display = 'none';
            
            // Loop through each required field and check for a value
            requiredFields.forEach(field => {
                let isFieldValid = true;

                // Special check for photo upload
                if (field.id === 'photo-upload') {
                    if (field.files.length === 0) {
                        isFieldValid = false;
                    }
                } else if (field.tagName === 'SELECT') {
                    if (field.value === '') {
                        isFieldValid = false;
                    }
                } else {
                    if (field.value.trim() === '') {
                        isFieldValid = false;
                    }
                }
                
                // If the field is not valid, show the error message and set the flag
                if (!isFieldValid) {
                    const errorElementId = field.id + '-error';
                    const errorElement = document.getElementById(errorElementId);
                    if (errorElement) {
                        errorElement.style.display = 'block';
                    }
                    formIsValid = false;
                }
            });

        //     document.getElementById('submit-button').onclick = function(e){
        //     if(formIsValid) {
        //         e.preventDefault();
        //         const submitButton = document.getElementById('submit-button');
        //         submitButton.disabled = true;
        //         document.getElementById('success-message').style.display = 'block';

        //         return false;
        //     }
        // };
            
            // If the form is valid, proceed with the submission logic
            if (formIsValid) {
                // Change the button text and disable it
            
                // Call the PDF generation function

                $(document).ready(function(){
                    // $("#rzp-button1").click(function(){
                        $.ajax({
                            type:"POST",
                            url: "order.php",
                            data: {
                                plan : "Student"
                            },
                            success: function(response){
                                var order_id = JSON.parse(response).order_id;
                                // var contact = JSON.parse(response).contact;
                                var amount = JSON.parse(response).amount;
                                // var amount = document.getElementById('total-amount').value;
                                var name = document.getElementById('full-name').value;
                                var email = document.getElementById('email').value;
                                startPayment(order_id, amount, name, email);
                            }
                        })
                    // })
                })

                return false;
            }
            
            // If the form is not valid, prevent submission
            return false;
        }

        let k = true;
        // Function to generate the PDF from form data
        function generatePDF() {
            // Check if the online payment section is visible
            if (k==true) {
                // Get all the form data
                const initial = document.getElementById('initial').value;
                const fullName = document.getElementById('full-name').value;
                const fatherName = document.getElementById('father-name').value;
                const motherName = document.getElementById('mother-name').value;
                const email = document.getElementById('email').value;
                const mobileNumber = document.getElementById('mobile-number').value;
                const dob = document.getElementById('dob').value;
                const gender = document.getElementById('gender').value;
                const address = document.getElementById('address').value;
                const state = document.getElementById('state').value;
                const nationality = document.getElementById('nationality').value;
                const collegeName = document.getElementById('college-name').value;
                const collegeLocation = document.getElementById('college-location').value;
                const branch = document.getElementById('branch').value;
                const course = document.getElementById('course').value;
                const studying = document.getElementById('studying').value;
                const duration = document.getElementById('duration').value;
                const recommendation = document.getElementById('recommendation').value;

                // Create a new jsPDF instance
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();
                
                let yPos = 20;
                const addText = (label, value) => {
                    doc.setFontSize(10);
                    doc.text(label, 20, yPos);
                    doc.setFontSize(12);
                    doc.text(value, 20, yPos + 6);
                    yPos += 15;
                };

                doc.setFontSize(18);
                doc.text("Payment Application Form", 20, 10);
                yPos = 30;

                doc.setFontSize(14);
                doc.text("Personal Details", 20, yPos);
                yPos += 10;
                addText("Initial:", initial);
                addText("Full Name:", fullName);
                addText("Father Name:", fatherName);
                addText("Mother Name:", motherName);
                addText("Email:", email);
                addText("Mobile Number:", mobileNumber);
                addText("Address:", address);
                addText("Date of Birth:", dob);
                addText("Gender:", gender);
                addText("State:", state);
                addText("Nationality:", nationality);

                yPos += 15;
                doc.setFontSize(14);
                doc.text("Education Details", 20, yPos);
                yPos += 10;
                addText("College Name:", collegeName);
                addText("College Location:", collegeLocation);
                addText("Branch:", branch);
                addText("Course:", course);
                addText("Studying:", studying);
                addText("Duration Membership:", duration);
                addText("Recommendation:", recommendation);

                // Save the PDF
                doc.save('payment_form.pdf');

                // Alert the user that the PDF is ready
                // Note: We use a custom function to avoid the browser's native alert
                // since it can block the UI.
                displayCustomAlert('PDF has been generated and downloaded.');

            } else {
                displayCustomAlert('Please switch to Online Payment section to generate the PDF.');
            }
        }
        
        // Function to create and download an empty Word document
        function downloadWordDoc() {
            // Content for the Word document (simple HTML or a blank string)
            const content = ' ';
            const filename = 'application_form.doc';

            // Create a Blob from the content with the correct MIME type for a Word document
            const blob = new Blob(['\ufeff', content], {
                type: 'application/msword'
            });

            // Create a temporary link element
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = filename;

            // Append the link to the body, click it, and remove it
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            displayCustomAlert('Word document has been downloaded.');
        }

        // Custom alert function to display a message without blocking the UI
        function displayCustomAlert(message) {
            // Create a simple modal or message box
            const alertBox = document.createElement('div');
            alertBox.style.cssText = `
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background-color: white;
                padding: 20px 40px;
                border: 1px solid #d1d5db;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                text-align: center;
                z-index: 1000;
            `;
            alertBox.innerHTML = `
                <p>${message}</p>
                <button onclick="this.parentNode.remove()" style="margin-top: 15px; padding: 8px 16px; background-color: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer;">OK</button>
            `;
            document.body.appendChild(alertBox);
        }
        
        // Use a DOMContentLoaded listener to ensure the page is fully loaded
        document.addEventListener('DOMContentLoaded', () => {
            setupDragAndDrop();
            updateTotal();
            
            // Programmatically attach event listeners to replace inline attributes
            document.getElementById('photo-upload').addEventListener('change', previewImage);
            document.getElementById('cancel-btn').addEventListener('click', cancelImage);
            document.getElementById('download-button').addEventListener('click', downloadWordDoc);
        });

        const numberInput = document.getElementById('mobile-number');

  numberInput.addEventListener('input', function(event) {
    // Remove any non-numeric characters
    this.value = this.value.replace(/[^0-9]/g, '');

    // Limit to 10 digits
    if (this.value.length > 10) {
      this.value = this.value.slice(0, 10);
    }
  });

  // Optional: Prevent non-numeric key presses
  numberInput.addEventListener('keypress', function(event) {
    const charCode = (event.which) ? event.which : event.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
      event.preventDefault(); // Prevent non-numeric characters
    }
  });
    </script>

<script>
    function handleFormSubmit(e) {
    e.preventDefault();
    const membershipType = document.getElementById('membership-type-select');
    const initial = document.getElementById('initial');
    const fullName = document.getElementById('full-name');
    const fatherName = document.getElementById('father-name');
    const motherName = document.getElementById('mother-name');
    const email = document.getElementById('email');
    const mobileNumber = document.getElementById('mobile-number');
    const address = document.getElementById('address');
    const dob = document.getElementById('dob');
    const gender = document.getElementById('gender');
    const state = document.getElementById('state');
    const nationality = document.getElementById('nationality');
    const collegeName = document.getElementById('college-name');
    const collegeLocation = document.getElementById('college-location');
    const branch = document.getElementById('branch');
    const course = document.getElementById('course');
    const studying = document.getElementById('studying');
    const duration = document.getElementById('duration');
    const recommendation = document.getElementById('recommendation');
    
    // The photo upload field requires a different approach for file handling.
    // For simplicity, we are not including it in the URL-encoded body.
    // Handling file uploads to Google Apps Script requires a separate process.

    const url = "https://script.google.com/macros/s/AKfycbwizZWIjsDPRJMc-iBueZVxOjWjP_4vHD10Z-DQYVvjYq0jPZlvUgifKVrUyBevw1WrEg/exec";
    
    fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: (`Membership Type=${membershipType.value}&Initial=${initial.value}&Full name=${fullName.value}&Father name=${fatherName.value}&Mother name=${motherName.value}&Email=${email.value}&Mobile number=${mobileNumber.value}&Address=${address.value}&Date of Birth=${dob.value}&Gender=${gender.value}&State=${state.value}&Nationality=${nationality.value}&College name=${collegeName.value}&College location=${collegeLocation.value}&Branch=${branch.value}&Course=${course.value}&Studying=${studying.value}&Recommendation=${recommendation.value}`)
    }).then(res => res.text()).then(data => {
        alert(data);
    }).catch(error => console.log(error));
}
</script>
</body>
</html>