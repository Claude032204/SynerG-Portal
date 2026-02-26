<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syner G Portal - Sign In</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="page-bg">

    <div class="login-layout">

        <!-- LEFT PANEL (Carousel) -->
        <div class="left-panel">
            <div class="carousel-container">
                <div class="carousel-track" id="carouselTrack">
                    <img src="{{ asset('images/login-image.jpg') }}" alt="">
                    <img src="{{ asset('images/imgbg1.jpg') }}" alt="">
                    <img src="{{ asset('images/imgbg2.jpg') }}" alt="">
                    <!-- clone first image for seamless loop -->
                    <img src="{{ asset('images/login-image.jpg') }}" alt="">
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="right-panel">
            <h1 class="title">Sign In</h1>

            <div class="login-card">
                <div class="logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo">
                </div>

                <form>
                    <label>Employee ID</label>
                    <input type="text" placeholder="first.last.sg@gmail.com">

                    <label>Password</label>

                    <div class="password-wrapper">
                        <input type="password" id="passwordInput" placeholder="Enter password">

                        <span class="toggle-password" id="togglePassword">
                            👁
                        </span>
                    </div>

                    <a href="#" class="forgot">Forgot Password</a>

                    <button type="submit">Next</button>
                </form>
            </div>
        </div>

    </div>

</body>

</html>