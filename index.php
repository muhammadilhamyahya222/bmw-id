<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/3c24fcf1cf.js" crossorigin="anonymous"></script>
 
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/svg+xml" href="images/logo-bmw.SVG">
    <script src="index.js"></script>
 
    <title>BMW Indonesia</title>

</head>
<body>
    <section id="video">
        <div class="overlay"></div>
          <video src="videos/bg-video.mp4" loop muted autoplay></video>     
    </section>
    
    <section>
        <nav class="navbar navbar-expand-lg navbar-dark bg-transparent">
            <div class="container">
                <div class="collapse navbar-collapse border-bottom border-light" id="navbarNavAltMarkup">
                    <div class="navbar">
                        <a class="logo" aria-current="page" href="#"><img src="images/logo_bmw.svg" alt=""></a>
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

    <section id="header" class="my-4">
        <div class="content-head">
            <h5>Sheer driving <b>pleasure</b></h5>
            <p class="judul"><b>The New</b></p>
            <h1>X7</h1>
            <p class="sub-judul">Next level of luxury</p>
            <div class="mx-auto d-flex">
                <button id="explore" class="btn btn-primary">Find out more</button>
                <button id="test-drive" class="btn btn-primary">Request for test drive</button>
            </div>
        </div>        
    </section> 

    <main>
        <section id="shop">
            <div class="container text-center">
                <div class="row">
                    <div class="col">
                        <h5>Shopping tools</h5>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <h1>Find your bmw.</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="card">
                            <img src="images/car.webp" class="card-img-top" alt="">
                            <div class="card-body">
                                <p class="card-text">Download a Pricelist</p>
                                <button class="btn btn-card">Download Now</button>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <img src="images/book.webp" class="card-img-top" alt="">
                            <div class="card-body">
                                <p class="card-text">Book a Test Drive</p>
                                <button class="btn btn-card">Book Now</button>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <img src="images/req.webp" class="card-img-top" alt="">
                            <div class="card-body">
                                <p class="card-text">Request an Offer</p>
                                <button class="btn btn-card">Request Now</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="thenew">
            <img src="images/bmwi7.png" alt="">
            <div class="container">
                <h5>The New</h5>
                <h1>7 & i7</h1>
                <button onclick="move('i7.php')" class="btn btn-card">Keep me informed</button>
            </div>
        </section>

        <section id="accessories">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <img src="images/wallbox.webp" alt="">
                    </div>
                    <div class="col acc-content">
                        <h5>BMW Accessories</h5>
                        <h1>BMW Wallbox</h1>
                        <p>The BMW Wallbox is the ultimate in electric convenience - a Level 2 charger that installs in your garage for rapid charging whenever you need it.</p>
                        <button class="btn btn-card">Learn More</button>
                    </div>
                </div>
            </div>
        </section>

        <?php include 'footer.php'; ?>

    </main>
</body>
</html>