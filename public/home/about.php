<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>National Cybercrime Training Centre (CyTrain)</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/NCRBLogo_favicon.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Space+Grotesk&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
     <div class="topbar">
<!-- Bootstrap 5 Navbar -->
<nav class="navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid pl-0">
    

   
    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <div class="col-md-6 col-sm-6 common-left clearfix">
                                <ul>
                                    <li class="gov-india">
                                        <a target="_blank" href="https://india.gov.in/hi" title="भारत सरकार ( बाहरी वेबसाइट जो एक नई विंडो में खुलती है)" role="link"><span class="responsive_go_hindi" lang="hi">भारत सरकार</span></a>
                                        <a target="_blank" href="https://india.gov.in/" title="Government of india,External Link that opens in a new window" role="link"><span class="li_eng responsive_go_eng">Government of india</span></a>
                                    </li>
                                    <li class="ministry">
                                        <a href="https://www.mha.gov.in/" target="_blank" alt="MHA"><span class="responsive_minis_hi">गृह मंत्रालय</span></a>
                                        <a href="https://www.mha.gov.in/" target="_blank" alt="MHA"><span class="li_eng responsive_minis_eng">Ministry of Home Affairs</span></a>
                                    </li>
                                </ul>
                            </div>
      
      <!-- Left Side (optional hidden menu) -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item dropdown d-none">
          <a class="nav-link dropdown-toggle" href="#" id="hiddenMenuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-ellipsis-h"></i>
          </a>
          <ul class="dropdown-menu" aria-labelledby="hiddenMenuDropdown">
            <!-- Add items if needed -->
          </ul>
        </li>
      </ul>

      <!-- Right Side -->
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

        <!-- Language Selector -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 16px; font-weight: 500;">
            English (en)
          </a>
          <ul class="dropdown-menu" aria-labelledby="languageDropdown">
            <li><a class="dropdown-item" href="https://cytrain.ncrb.gov.in/?lang=en">English (en)</a></li>
            <li><a class="dropdown-item" href="https://cytrain.ncrb.gov.in/?lang=hi">हिंदी (hi)</a></li>
          </ul>
        </li>

        <!-- Login Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-user"></i> Log in
          </a>
          <div class="dropdown-menu dropdown-menu-end p-3" aria-labelledby="loginDropdown" style="min-width: 350px; z-index: 9999;background: aliceblue;">
            <form action="https://cytrain.ncrb.gov.in/login/index.php" method="post" id="login">
              <div class="mb-3">
                <label for="username" class="form-label visually-hidden">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Username / email">
              </div>
              <div class="mb-3">
                <label for="password" class="form-label visually-hidden">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Password">
              </div>
              <input type="hidden" name="logintoken" value="VVYeudtHdH6Irda4Ie82t09vhHUDUDdj">

              <div class="mb-3 d-flex justify-content-between align-items-center">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="rememberusername" name="rememberusername" value="1">
                  <label class="form-check-label" for="rememberusername">Remember username</label>
                </div>
                <a href="https://cytrain.ncrb.gov.in/login/forgot_password.php">Forgot Password?</a>
              </div>

              <button type="submit" class="btn btn-primary w-100">Log in</button>
            </form>
          </div>
        </li>

        <!-- Create New Account -->
        <li class="nav-item">
          <a class="nav-link" href="https://cytrain.ncrb.gov.in/login/signup.php">
            <i class="fa fa-user-plus"></i> Create new account
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>

     </div>
    <div class="container-fluid sticky-top">
        
        <div class="header"> 
            <div class="row sub_body">
              <div class="col-md-3"> <a href="index.html" class="navbar-brand">
                    <img src="img/cytnlogo1.png" width="300" height="100">
                </a></div>
                 <div class="col-md-6 nctc_heading">राष्ट्रीय साइबर अपराध प्रशिक्षण केंद्र<br>National Cybercrime Training Centre </div>
                    <div class="col-md-3 i4c_logo"><img class="float-end" src="img/i4cpng.png" width="250" height="90"/></div>

            </div> 
           
            </div>
                
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light border-bottom border-2 border-white">
                <!-- <a href="index.html" class="navbar-brand">
                    <img src="/img/cytnlogo.png" width="250" height="70">
                </a> -->
                <button type="button" class="navbar-toggler ms-auto me-0" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto">
                        <a href="index.php" class="nav-item nav-link active">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="service.php" class="nav-item nav-link">Services</a>
                        <a href="project.php" class="nav-item nav-link">Projects</a>
                        <div class="nav-item dropdown">
                            <a href="#!" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu bg-light mt-2">
                                <a href="feature.html" class="dropdown-item">Features</a>
                                <a href="team.html" class="dropdown-item">Our Team</a>
                                <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                                <a href="404.html" class="dropdown-item">404 Page</a>
                            </div>
                        </div>
                        <a href="contact.html" class="nav-item nav-link">Contact</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Hero Start -->
    <div class="container-fluid pb-5 bg-primary hero-header">
        <div class="container py-5">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="display-1 mb-0 animated slideInLeft">About</h1>
                </div>
                <div class="col-lg-6 animated slideInRight">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center justify-content-lg-end mb-0">
                            <li class="breadcrumb-item"><a class="text-primary" href="#!">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-primary" href="#!">Pages</a></li>
                            <li class="breadcrumb-item text-secondary active" aria-current="page">About</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

   <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 ">
                    <div class="row">
                        <div class="col-6 wow fadeIn border border-primary" data-wow-delay="0.1s">
                            <img class="img-fluid" src="img/about-1.jpg" alt="">
                        </div>
                        <div class="col-md-6 wow fadeIn" data-wow-delay="0.3s">
                            <img class="img-fluid h-75 border border-primary" src="img/about-2.jpg" alt="">
                            <div class="h-25 d-flex align-items-center text-center bg-primary px-4">
                                <h4 class="text-white lh-base mb-0">CYTRAIN</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    
                    <h1 class="mb-5"><span class="text-uppercase text-primary bg-light px-2">Welcome</span> to CyTrain</h1>
                    <p class="mb-4">Welcome to the National Cybercrime Training Centre (CyTrain). Aim of the project is capacity building focused on combating cybercrimes, impact containment and investigations.

</p>
                    <p class="mb-5">Objectives of CyTrain are Focusing on standardization of course curriculum,</p>
           
                    <div class="d-flex align-items-center mt-5">
                        <a class="btn btn-primary px-4 me-2" href="https://cytrain.ncrb.gov.in/local/staticpage/view.php?page=CyTrain" target="_blank">Read More</a>
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-instagram"></i></a>
                        <a class="btn btn-outline-primary btn-square border-2" href="#!"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->




 <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                    <a href="index.html" class="d-inline-block mb-3">
                        <img src="img/cytnlogo1.png" width="250" height="70">
                    </a>
                    <p class="mb-3">The CyTrain portal is a Massive Open Online Course (MOOC) platform developed by the National Cybercrime Training Centre (NCTC) under India's Indian Cybercrime Coordination Centre (I4C) initiative. </p>
                <p><i class="fa fa-phone-alt me-3"></i>Telephone: (011) 26735450</p>
                <p><i class="fa fa-fax me-3"></i>Fax: (011) 26782257</p>
                    <p><i class="fa fa-envelope me-3"></i>E-mail: nctc[at]ncrb[dot]gov[dot]in

</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-instagram"></i></a>
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                    <h5 class="text-white mb-4">Reach Us</h5>

                    <p class="d-flex"><i class="fa fa-map-marker-alt me-3"></i>Cyber and Information Security (C&IS) Division, <br>Ministry of Home Affairs, <br>
North Block, Central Secretariat <br>
New Delhi - 110001 <br>
</p>
<p class="d-flex"><i class="fa fa-map-marker-alt me-3"></i>
National Crime Records Bureau (NCRB)  <br>
National Highway-8, <br>
Near SSB, Mahipalpur <br>
New Delhi - 110037</p>
                    
                </div>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.5s">
                    <h5 class="text-white mb-4">Quick Link</h5>
                    <a class="btn btn-link" href="#!">About Cytrain</a>
                    <a class="btn btn-link" href="#!">Ministry of Home Affairs(MHA)</a>
                    <a class="btn btn-link" href="#!">Computer Emergency Response Team (CERT-In)</a>
                    <a class="btn btn-link" href="#!">CBI Academy (CHCIT)</a>
                    <a class="btn btn-link" href="#!">Interpol (Cybercrime)</a>
                </div>
                <div class="col-md-6 col-lg-2 wow fadeIn" data-wow-delay="0.7s">
                    <h5 class="text-white mb-4">Need Help?</h5>
                    <a class="btn btn-link" href="#!">FAQs</a>
                    <a class="btn btn-link" href="#!">Handbook</a>
                    <a class="btn btn-link" href="#!">Workshops Conducted</a>
                </div>
            </div>
        </div>
        <div class="container wow fadeIn" data-wow-delay="0.1s">
            <hr>
            <div class="row">
              
                    
              

<div class="footr"> 
    
    <div class="firstfobox">
                <a href="https://cytrain.ncrb.gov.in">cytrain.ncrb.gov.in</a>
            </div>
    		
     
     <div class="secondfobox">
                <a href="https://cytrain.ncrb.gov.in/staticpage/cytrain_app_download.php"><b>Get the mobile app</b> <i class="fa fa-android" aria-hidden="true"></i><img src="img/new-blink.gif"></a>
                </div>
    					
     
     <div class="thirdfobox" style="color: #a0a0a0;">
    						  <a href="https://ncrb.gov.in/en/website-policies" target="_blank">Website Policies</a>&nbsp; |&nbsp; <a href="https://ncrb.gov.in/hi/terms-conditions" target="_blank"> Terms &amp; Conditions</a> 
    				</div> 
                    
     
     <div class="fourthfobox">
                        <div class="row float-end">

		 		<div class="views-counter-text">Views </div>
		<div class="views-counter-box"><div class="counter-right-border">0</div><div class="counter-right-border">8</div><div class="counter-right-border">3</div><div class="counter-right-border">8</div><div class="counter-right-border">8</div><div class="counter-right-border">1</div><div class="counter-right-border">3</div></div></div>
                    </div>
     
     </div>

                </div>
           
              <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#!">CyTrain</a>, All Right Reserved.

                        Website Content Managed by<a class="border-bottom" href="https://htmlcodex.com"> NCRB</a>. Distributed by
                       
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="#!">Home</a>
                            <a href="#!">Cookies</a>
                            <a href="#!">FAQs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->



    <!-- Back to Top -->
    <a href="#!" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>