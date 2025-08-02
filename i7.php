<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/3c24fcf1cf.js" crossorigin="anonymous"></script>
 
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/svg+xml" href="images/logo-bmw.SVG">
 
    <title>BMW Indonesia</title>

</head>
<body>
    <section id="i7nav" style="background-color: #fff;">
        <nav class="navbar navbar-expand-lg navbar-dark bg-transparent">
            <div class="container">
                <div class="collapse navbar-collapse border-bottom border-light" id="navbarNavAltMarkup">
                    <div class="navbar">
                        <a class="logo" aria-current="page" href="index.php"><img src="images/logo_bmw.png" style="width: 53px; height: 53px;" alt=""></a>
                        <a class="nav-link" href="#">Models</a>
                        <a class="nav-link" href="#">Electric</a>
                        <a class="nav-link" href="#">Find used BMW</a>
                        <a class="nav-link" href="#">Shop Online</a>
                        <a class="nav-link" href="#">More BMW</a>
                    </div>
                    <div class="navbar ms-auto">
                        <a class="nav-link" href="#"><i class="fa-solid fa-location-dot"></i></a>
                        <a class="nav-link" href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
                    </div>
                </div>
            </div>
        </nav>          
    </section>

    <main>
        <!-- The new  -->
        <section id="i7head">
            <img src="images/i7.jpg" alt="">
            <div class="">
                <h1>The 7 & The i7</h1>
                <button class="btn btn-primary">Keep me informed</button>
            </div>
        </section>

        <!-- Accessories -->
        <section id="i7desc">
            <div class="container">
                <div class="row">
                    <div class="col acc-content">
                        <p class="p1">The new BMW i7 combines a groundbreaking design language, powerful driving dynamics and the latest generation of technological innovations. The VIP lounge experience in the spacious interior fascinates the driver as well as the passengers with details such as the BMW Interaction Bar or the 31.3'' BMW Theatre Screen with Theatre Mode. As the world's first fully electric luxury sedan, the BMW i7 brings innovative driving pleasure to the road with more than 600 km range.</p>
                        <p class="p2">BMW i7:</p>
                        <p class="p2">Power consumption in kWh/100 km: 19.7 - 18.9 (WLTP)*</p>
                        <p class="p2">Electric range (WLTP) in km: 580 - 610*.</p>
                        <p class="p2">*Forecast values based on the development status of the vehicle.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="i7vid">
            <div class="container">
                <h1>DISCOVER THE BMW i7: THE FULLY ELECTRIC LUXURY SEDAN.</h1>
            </div>
            <div class="section d-flex justify-content-center embed-responsive embed-responsive-21by9">
                <video class="embed-responsive-item" controls>
                    <source src="videos/bmwi7.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
              </div>
        </section>

        <section id="i7card">
            <div class="container">
                <div class="row">
                    <div class="col-6"><img src="images/c1.jpg" alt=""></div>
                    <div class="col-6">
                        <h1>BMW 'ICONIC GLOW'.</h1>
                        <p>Luxurious crystal headlights and illuminated kidney.</p>
                        <p>The expressive BMW crystal headlights 'Iconic Glow' with light elements made of the most exclusive crystal glass make a special luxury statement. In combination with the illuminated contours of the BMW kidney, they create a unique lighting concept that impressively sets the scene for the new BMW i7, especially at night.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <h1>BMW INTERACTION BAR.</h1>
                        <p>Touch operation with a fascinating look.</p>
                        <p>A groundbreaking innovation in the interior of the new BMW i7 is the BMW Interaction Bar, which extends horizontally across the entire cockpit. The multifunctional haptic control element comes in a faceted, transparent look and lets you, for example, control the ventilation or open the glove compartment.</p>
                    </div>
                    <div class="col-6"><img src="images/c2.jpg" alt=""></div>
                </div>
                <div class="row">
                    <div class="col-6"><img src="images/c3.jpg" alt=""></div>
                    <div class="col-6">
                        <h1>BMW THEATRE SCREEN.</h1>
                        <p>Brilliant 8K panoramic display.</p>
                        <p>The BMW Theatre Screen is a 31.3'' panoramic display that extends horizontally over almost the entire interior. In Theatre Mode, functions such as lowering the screen, lighting and blackout blinds are orchestrated to optimally set the passengers in the mood for the immersive entertainment experience in a class of its own.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <h1>EXECUTIVE LOUNGE SEATINGS.</h1>
                        <p>Executive Lounge Seatings.</p>
                        <p>Lean back and enjoy:  Feel the maximum comfort and luxurious treatment on every drive. The Executive Lounge Seating offers you a comfortable and restful position as a rear-seat passenger behind the driver with continuous leg rest.</p>
                    </div>
                    <div class="col-6"><img src="images/c4.jpg" alt=""></div>
                </div>
            </div>
        </section>

        <?php include 'footer.php'; ?>

    </main>
</body>
</html>