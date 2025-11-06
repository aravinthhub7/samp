<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Login</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	
<style>
	body {
		background-color: #f0f2f5;
		margin: 0;
		font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: space-between;
		height: 100vh;

	}

	.login-container {
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
		height: auto;
		width: 80%;
		border: 1px solid #ced4da;
		border-radius: 5px;
		/* padding: 2rem; */
		background-color: white;
		border-radius: 20px;
		box-shadow: 0 15px 20px rgba(0, 0, 0, 0.3);
	}

    @media (min-width: 768px) {
        .login-container {
            width: 25%;
            padding: 2rem;
        }
    }

	.login-card h4 {
			font-size: 1.5rem;
			margin-bottom: 1.5rem;
			font-weight: bold;
		}

	.login-card .link-secondary {
			display: inline-block;
			text-decoration: none;
			color: #007bff;
			white-space: nowrap;
		}
		
		.login-card {
			text-align: left;
			display: block;
			font-weight: 500;
			margin-bottom: 0.5rem;
			font-size: 1rem;
		}

        .form-label {
			text-align: left;
			display: block;
			font-weight: 500;
			margin-bottom: 0.5rem;
			font-size: 1rem;
		}

        @media (min-width: 768px) {
        .form-label {
            font-size: 1.2rem;
            font-weight: bold;
        }
    }

	.form-group {
			margin-bottom: 1rem;
			width: 45vh;
		}

		.form-control {
			border: 1px solid #ced4da;
			border-radius: 5px;
			padding: 0.75rem 1rem;
			width: 100%; /* Changed to 100% to fill the new container */
			box-sizing: border-box; 
			font-size: 0.8rem;
		}

        @media (min-width: 768px) {
            .form-control {
                font-size: 1.2rem;
            }
        }

        .login-card {
            width: 80%;
        }

        @media (min-width: 768px) {
            .login-card {
                width: 100%;
                font-size: 1.2rem;
        }
    }

		.btn-primary {
			padding-left: 0.7rem;
            padding-right: 0.7rem;
            padding-bottom: 0.2rem;
			border-radius: 7px;
			font-size: 1rem;
			font-weight: 500;
			background-color: #007bff;
			border: 1px solid #007bff;
			color: white;
			cursor: pointer;
			flex: 1;
			text-decoration: none;
			width:10vh;
		}

        @media (min-width: 768px) {
            .btn-primary {
                font-size: 1.2rem;
                font-weight: bold;
                padding: 0.75rem;
                border-radius: 15px;
            }
        }
		.alert-danger {
			background-color: #f8d7da;
			color: #721c24;
			border: 1px solid #f5c6cb;
			padding: 0.75rem 1.25rem;
			margin-bottom: 1rem;
			border-radius: 0.25rem;
			text-align: left;
		}
		
		.form-group-flex {
			display: flex;
			justify-content: space-between;
			align-items: center;
            gap: 30%;
			margin-top: 1rem;
		}

        @media (min-width: 768px) {
            .form-group-flex {
                gap: 50%;
                margin-top: 3rem;
            }
        }

	.footer-wave {
			position: fixed;
			bottom: 0;
			left: 0;
			width: 100%;
			height: auto;
			z-index: 5;
		}

	/*header*/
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
		width: 100%;
    }

    .main-nav-content {
        padding-top: 0.75rem; /* Adjusted for mobile */
        padding-bottom: 0.75rem; /* Adjusted for mobile */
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
        font-size: 1.5rem; /* Adjusted for mobile */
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
            top: 8rem;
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

	.footer{
		background-color: #1e40af;
		width: 100%;
		height: 5%;	
		padding: 1rem 0;
		text-align: center;
	}

    .password-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .form-control.password-input {
        padding-right: 2.5rem; /* Make space for the icon */
    }
    .password-toggle {
        position: absolute;
        right: 0.75rem;
        cursor: pointer;
        color: #6c757d;
        top: 50%;
        transform: translateY(-50%);
    }

</style>
</head>
	
<body>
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
            <img class="logo-image" src="logo-image.png"/>
            <div class="logo-text">
                <span class="logo-samp"><p class="logo-title1"><pre>SOCIETY FOR AEROSPACE & MECHANICAL PROFESSIONALS</pre></p>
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
        </div>

    </nav>
    </header>
    <div class="login-container">
		<h4 class="fs-1">ADMIN LOGIN</h4><br>
    	<form class="login-card" 
    	      action="admin/admin-login.php" 
    	      method="post">

    		
    		<p>Only for Administrator</p>

    		<!-- Password -->
    		<!-- <?php
    		$pass="admin@samp01";
    		$pass=password_hash($pass, PASSWORD_DEFAULT);
    		echo $pass;
    		?> -->
    		
    		<?php if(isset($_GET['error'])){ ?>
    		<div class="alert alert-danger" role="alert">
			  <?php echo htmlspecialchars($_GET['error']); ?>
			</div>
		    <?php } ?>

		  <div class="form-group">
		    <label class="form-label">User name</label>
		    <input type="text" 
		           class="form-control"
		           name="uname"
		           value="<?php echo (isset($_GET['uname']))? htmlspecialchars($_GET['uname']):"" ?>">
		  </div>

		  <div class="form-group">
		    <label class="form-label">Password</label>
            <!-- Wrap input and toggle in a container for correct positioning -->
            <div class="password-container">
                <input type="password" 
                       class="form-control password-input"
                       name="pass"
                       id="password">
                <span class="password-toggle" id="togglePassword">
                    <!-- Initial icon for hidden password -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash-fill" viewBox="0 0 16 16"><path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.936 6.572 1.454 6.9 2 8a9.123 9.123 0 0 0 5.878 3.246l-1.528 1.528A.5.5 0 0 0 7.414 14l2.586-2.586a.5.5 0 0 0-.04-.62z"/><path d="M4.685 5.434a.5.5 0 0 1 .14-.6l1.815-1.815a3.5 3.5 0 0 1 4.908 4.908L13.11 11.29a9.125 9.125 0 0 1-5.787 2.223.5.5 0 0 1-.22-.056.5.5 0 0 1-.41-.758l1.528-1.528zm2.494-2.822a1.5 1.5 0 0 0-1.815 1.815l1.657-1.657a.5.5 0 0 1-.22-.248z"/><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM8 5.5a2.5 2.5 0 0 0-2.062 4.02L8 8.438l2.062 2.063a2.5 2.5 0 0 0-2.062-4.02z"/></svg>
                </span>
            </div>
		  </div>
		  <div class="form-group-flex">
		  <button type="submit"  class="btn-primary">Login</button>
		  <a href="index.php" class="link-secondary">HomePage</a>
		  </div>
		</form>
    </div>
	<div class="footer"></div>
	<!-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#0099ff" fill-opacity="1" d="M0,96L40,106.7C80,117,160,139,240,128C320,117,400,75,480,96C560,117,640,203,720,224C800,245,880,203,960,165.3C1040,128,1120,96,1200,106.7C1280,117,1360,171,1400,197.3L1440,224L1440,320L1400,320C1360,320,1280,320,1200,320C1120,320,1040,320,960,320C880,320,800,320,720,320C640,320,560,320,480,320C400,320,320,320,240,320C160,320,80,320,40,320L0,320Z"></path></svg>
	 -->
</body>
<script>
    // JavaScript for the password toggle functionality
const togglePassword = document.querySelector('#togglePassword');
const password = document.querySelector('#password');

togglePassword.addEventListener('click', function (e) {
	const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
	password.setAttribute('type', type);
	
	const eyeSlashSVG = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash-fill" viewBox="0 0 16 16"><path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.936 6.572 1.454 6.9 2 8a9.123 9.123 0 0 0 5.878 3.246l-1.528 1.528A.5.5 0 0 0 7.414 14l2.586-2.586a.5.5 0 0 0-.04-.62z"/><path d="M4.685 5.434a.5.5 0 0 1 .14-.6l1.815-1.815a3.5 3.5 0 0 1 4.908 4.908L13.11 11.29a9.125 9.125 0 0 1-5.787 2.223.5.5 0 0 1-.22-.056.5.5 0 0 1-.41-.758l1.528-1.528zm2.494-2.822a1.5 1.5 0 0 0-1.815 1.815l1.657-1.657a.5.5 0 0 1-.22-.248z"/><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM8 5.5a2.5 2.5 0 0 0-2.062 4.02L8 8.438l2.062 2.063a2.5 2.5 0 0 0-2.062-4.02z"/></svg>';
	const eyeOpenSVG = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16"><path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/><path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/></svg>';
	
	if (type === 'text') {
		this.innerHTML = eyeOpenSVG;
	} else {
		this.innerHTML = eyeSlashSVG;
	}
});
</script>
</html>
