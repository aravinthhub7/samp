<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Admin Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
<style type="text/tailwindcss">
        body {
            font-family: 'Roboto', sans-serif;
        }
        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background-size: 1000px 100px;
        }
        .wave.layer1 {
            background-image: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1000 100" xmlns="http://www.w3.org/2000/svg"><path d="M0,50 C150,100 350,0 500,50 C650,100 850,0 1000,50 L1000,100 L0,100 Z" fill="%231976D2" opacity="0.6"></path></svg>');
            z-index: 10;
        }
        .wave.layer2 {
            background-image: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1000 100" xmlns="http://www.w3.org/2000/svg"><path d="M0,50 C250,0 350,100 500,50 C750,0 850,100 1000,50 L1000,100 L0,100 Z" fill="%231976D2" opacity="0.4"></path></svg>');
            z-index: 9;
        }
    </style>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">
<header class="bg-[#1976D2] shadow-md">
<nav class="container mx-auto px-6 py-3 flex justify-between items-center">
<div class="flex items-center">
<img alt="Company Logo" class="h-10 w-auto bg-white rounded-full p-1" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCD2QONHRgUJFgQ2nK1XsI--Tqf2HVVGiZEPaKZE9L8Odqn6_lybphyVkc4i8svj1Nrtlo1x9P0Oi1Tjp5tBngiOKpl5AWX0frd8mklbLE7Tv0lWhUyjmKHCdy_uR6HdS8hegeDVJZS2QIAng7viKf5ikWNGcsrLCllTzTsDMKSV6ykLhYC2I3eo_kPu-0wLS6mzL04FPeh2H6PoTnYzfteIxHkUuoeOpxzVTokQgAyO4f7HXWq8A89xka02y0UKIVSyXjd5SZTqbM"/>
<span class="ml-3 font-bold text-xl text-white">SAMP</span>
</div>
<div>
<a class="text-white hover:text-gray-200" href="#">Home</a>
</div>
</nav>
</header>
<main class="flex-grow flex items-center justify-center">
<form action="admin/admin-login.php" class="shadow-2xl w-[400px] p-8 bg-white rounded-xl" method="post">
<h4 class="text-3xl font-bold text-center text-gray-800 mb-8">ADMIN LOGIN</h4>
<div class="mb-6">
<label class="block text-gray-700 text-sm font-bold mb-2" for="uname">User name</label>
<input class="shadow-sm appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-400" id="uname" name="uname" placeholder="Enter your username" type="text"/>
</div>
<div class="mb-8">
<label class="block text-gray-700 text-sm font-bold mb-2" for="pass">Password</label>
<input class="shadow-sm appearance-none border rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-400" id="pass" name="pass" placeholder="Enter your password" type="password"/>
</div>
<div class="flex items-center justify-between">
<button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 ease-in-out" type="submit">Login</button>
<a class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800" href="#">
                Forgot Password?
            </a>
</div>
</form>
</main>
<footer class="relative h-[100px] w-full overflow-hidden">
<div class="wave layer1" style="background-size: 1000px 100px;"></div>
<div class="wave layer2" style="background-size: 1000px 100px;"></div>
</footer>

</body></html>