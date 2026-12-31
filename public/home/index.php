<?php
$allowedhosts = [
    '10.25.205.87',
    'www.10.25.205.87'
];

if (
    empty($_SERVER['HTTP_HOST']) ||
    !in_array($_SERVER['HTTP_HOST'], $allowedhosts, true)
) {
    http_response_code(400);
    exit('Invalid Host header');
}
require_once('../config.php');

/* Cache control */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* Security headers */
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: geolocation=(), camera=(), microphone=()");
header(
  "Content-Security-Policy:
   default-src 'self';
   style-src 'self' 'unsafe-inline' https://fonts.googleapis.com;
   font-src 'self' https://fonts.gstatic.com;
   script-src 'self' 'unsafe-inline';
   img-src 'self' data:;
  "
);

global $CFG;
if (isloggedin() && !isguestuser()) {
    redirect(new moodle_url('/my/')); // or your custom page
}
?>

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
  <nav class="navbar-expand-lg navbar-dark bg-dark topbar">
    <div class="container-fluid">
      <div class="topbar-inner">
        <!-- Navbar Links -->
        <div class="common-left clearfix">
          <ul class="m-0 p-0">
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
        <!-- Right Side -->
        <ul class="navbar-nav">
          <!-- Language Selector -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="javascript:void(0)" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 16px; font-weight: 500;">
              English (en)
            </a>
            <ul class="dropdown-menu" aria-labelledby="languageDropdown">
              <li><a class="dropdown-item" href="<?php echo $CFG->wwwroot; ?>/home/?lang=en">English (en)</a></li>
              <li><a class="dropdown-item" href="<?php echo $CFG->wwwroot; ?>/home/?lang=hi">हिंदी (hi)</a></li>
            </ul>
          </li>
          <?php
          $PAGE->set_url(new moodle_url('/local/customlogin/index.php'));
          $logintoken = \core\session\manager::get_login_token();
          ?>
          <!-- Login Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link" href="<?php echo $CFG->wwwroot; ?>/login/index.php" id="loginn" role="button" aria-expanded="false">
              <i class="fa fa-user"></i> Log in
            </a>

            <div class="dropdown-menu dropdown-menu-end p-3" aria-labelledby="loginDropdown" style="min-width: 350px; z-index: 9999;background: aliceblue;">
              <form action="<?php echo $CFG->wwwroot; ?>/login/index.php" method="post" id="login">
                <div class="mb-3">
                  <label for="username" class="form-label visually-hidden">Username</label>
                  <input type="text" class="form-control" id="username" name="username" placeholder="Username / email">
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label visually-hidden">Password</label>
                  <input type="password" class="form-control" id="password" name="password" placeholder="Password">
                </div>
                <input type="hidden" name="logintoken" value="">

                <div class="mb-3 d-flex justify-content-between align-items-center">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberusername" name="rememberusername" value="1">
                    <label class="form-check-label" for="rememberusername">Remember username</label>
                  </div>
                  <a href="<?php echo $CFG->wwwroot; ?>/login/forgot_password.php">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-primary w-100">Log in</button>
              </form>
            </div>
          </li>

          <!-- Create New Account -->
          <li class="nav-item">
            <a class="nav-link" href="<?php echo $CFG->wwwroot; ?>/login/signup.php">
              <i class="fa fa-user-plus"></i> Create new account
            </a>
          </li>

        </ul>
      </div>
    </div>
  </nav>
  <div class="main-header sticky-top">
    <div class="container-fluid">
      <div class="main-header-inner">
        <div class="site-logo">
          <a href="index.php" class="d-block">
            <img src="img/cytnlogo1.png" width="200">
          </a>
        </div>
        <div class="main-header-right">
          <div class="nctc_heading">राष्ट्रीय साइबर अपराध प्रशिक्षण केंद्र<br>National Cybercrime Training Centre </div>
          <div class="i4c_logo"><img class="float-end" src="img/i4cpng.png" width="250" height="90" /></div>
          <div class="i4c_logo"><img class="float-end" src="img/home-ministry-logo.png" width="250" height="90" /></div>
        </div>
      </div>
    </div>
  </div>
  </div>
  <!-- Navbar End -->


  <!-- Hero Start -->
  <div class="container-fluid pb-2 pb-lg-5 hero-header bg-light mb-2 mb-lg-5">
    <div class="container py-2 py-lg-5">
      <div class="row g-5 align-items-center mb-5">
        <div class="col-lg-6">

          <h1 class="display-1 mb-4 animated slideInRight">Working together <span class="text-primary">with</span>
            vigour</h1>
          <h5 class="d-inline-block border border-2 border-white py-3 px-5 mb-0 animated slideInRight">
            Welcome to CyTrain</h5>
        </div>
        <div class="col-lg-6">
          <div class="owl-carousel header-carousel animated fadeIn">
            <img class="img-fluid" src="img/CB-slider-1.jpg" alt="">
            <img class="img-fluid" src="img/CB-slider-2.jpg" alt="">
            <img class="img-fluid" src="img/CB-slider-3.jpg" alt="">
          </div>
        </div>
      </div>
      <div class="row g-3 g-lg-5 animated fadeIn main-banner-points">
        <div class="col-md-6 col-lg-3">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0 btn-square border border-2 border-white me-3">             
			  <img src="img/icon-online-training.png" width="32" />
            </div>
            <h5 class="lh-base mb-0">ONLINE LEARNING CUM TRAINING PORTAL </h5>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0 btn-square border border-2 border-white me-3">
              <img src="img/icon-certification.png" width="32" />
            </div>
            <h5 class="lh-base mb-0">CERTIFICATION & ACCREDITATION</h5>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0 btn-square border border-2 border-white me-3">
              <img src="img/icon-collaboration.png" width="32" />

            </div>
            <h5 class="lh-base mb-0">COLLABORATION & PARTNERSHIP</h5>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0 btn-square border border-2 border-white me-3">
              <img src="img/icon-upgrade.png" width="32" />
            </div>
            <h5 class="lh-base mb-0">CONTINUOUS UPGRADING OF COURSE CURRICULUM </h5>
          </div>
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
            <div class="col-md-6 fadeIn mb-3" data-wow-delay="0.1s">
              <div class="border border-primary">
                <img class="img-fluid w-100" src="img/about-1.jpg" alt="">
              </div>
            </div>
            <div class="col-md-6 fadeIn mb-3" data-wow-delay="0.3s">
              <img class="img-fluid h-75 border border-primary w-100" src="img/about-2.jpg" alt="">
              <div class="h-25 d-flex align-items-center text-center bg-primary px-4 justify-content-center">
                <h4 class="text-white lh-base mb-0">CYTRAIN</h4>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12 col-lg-6 fadeIn" data-wow-delay="0.5s">
          <h1 class="mb-5"><span class="text-uppercase text-primary bg-light px-2">Welcome</span> to CyTrain</h1>
          <p class="mb-4">Welcome to the National Cybercrime Training Centre (CyTrain). Aim of the project is capacity building focused on combating cybercrimes, impact containment and investigations.

          </p>
          <p class="mb-5">Objectives of CyTrain are Focusing on standardization of course curriculum,</p>

          <div class="d-flex align-items-center mt-5">
            <a class="btn btn-primary px-4 me-2" href="<?php echo $CFG->wwwroot; ?>/local/staticpage/view.php?page=CyTrain" target="_blank">Read More</a>
            <a class="btn btn-outline-primary btn-square border-2 me-2" target="_blank" href="https://www.facebook.com/CyberDostI4C"><i
                class="fab fa-facebook-f"></i></a>
            <a class="btn btn-outline-primary btn-square border-2 me-2 x-twitter" target="_blank" href="https://x.com/Cyberdost">
              <img class="x-twitter-icon" src="img/x-twitter.svg" width="20" />
              <img class="x-twitter-white-icon" src="img/x-twitter-white.svg" width="20" />
            </a>
            <!--    <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-instagram"></i></a> 
                        <a class="btn btn-outline-primary btn-square border-2" href="#!"><i
                                class="fab fa-linkedin-in"></i></a> -->
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- About End -->


  <!-- Feature Start -->
  <div class="feature py-5 pist_col">
    <div class="container ">
      <div class="row ">
        <div class="col-md-8">
          <div class="row mb-4">
            <div class="col-md-6 col-lg-6 fadeIn" data-wow-delay="0.1s">
              <div class="card border border-primary mb-4">
                <div class="card-header text-center">
                  <div class="f-header-img">
                    <img class="markicon" src="img/online.png" width="70" height="70" />
                  </div>
                  <h4 class="card_head">ONLINE LEARNING CUM TRAINING PORTAL</h4>
                </div>
                <div class="card-body">
                  <p class="mb-0">Online personalised,interactive or virtual education, enabling dissemination of information and provide knowledge as tool for capacity building and optimizing resources.</p>
                </div>
              </div>

            </div>

            <div class="col-md-6 col-lg-6 fadeIn" data-wow-delay="0.1s">
              <div class="card border border-primary mb-4">
                <div class="card-header text-center">
                  <div class="f-header-img">
                    <img class="markicon" src="img/COLLABORATION.png" width="60" height="60" />
                  </div>
                  <h4 class="card_head">COLLABORATION AND PARTNERSHIP</h4>
                </div>
                <div class="card-body">
                  <p class="mb-0">In order to stay abreast with the latest developments, it is important to forge partnerships with domestic as well as International entities like UNODC, INTERPOL, CEPOL, FBI, EC3 of Europol etc.</p>
                </div>
              </div>

            </div>

          </div>
          <div class="row">
            <div class="col-md-6 col-lg-6 wow fadeIn" data-wow-delay="0.1s">
              <div class="card border border-primary mb-4">
                <div class="card-header text-center">
                  <div class="f-header-img">
                    <img class="markicon" src="img/certification.png" width="70" height="60" />
                  </div>
                  <h4 class="card_head">CERTIFICATION AND ACCREDITATION</h4>
                </div>
                <div class="card-body">
                  <p class="mb-0">This training curriculum will provide law enforcement officers with two certifications i.e. I4C Certified Specialist & I4C Certified Expert. Standardized certification can be nationally accepted, recognized and which can be presented in courts.</p>
                </div>
              </div>

            </div>

            <div class="col-md-6 col-lg-6 wow fadeIn" data-wow-delay="0.1s">
              <div class="card border border-primary mb-4">
                <div class="card-header text-center">
                  <div class="f-header-img">
                    <img class="markicon" src="img/improment.png" width="60" height="60" />
                  </div>
                  <h4 class="card_head">CONTINUOUS UPGRADING OF COURSE CURRICULUM</h4>
                </div>
                <div class="card-body">
                  <p class="mb-0">In cyberspace, criminals keep on adopting new modus operandi every day and therefore, simulation-based training methodology has to be contemporary. Training courses are more reflective of real-world cases and incidents.</p>
                </div>
              </div>

            </div>

          </div>

        </div>
        <div class="col-md-4">
          <div class="card bg_lightblue">
            <div class="card-header bg-primary text-white">
              <h4> Events</h4>
            </div>


            <div class="col-md-12 col-sm-12">
              <div class="card-body">
                <div>
                  <marquee direction="up" onmouseover="this.stop();" onmouseout="this.start();" scrollamount="2">
                    <div class="upcomlist btglm">
                      <ul>
                        <!--    -->
                        <li class="al">
                          <p style="line-height: 1.3; color: #62a8ea;"><span
                              style="color: #62a8ea; font-size: 12px;"><strong><i>3rd National Conference has been
                                  held on 14th September 2023 at NCRB</i></strong></span></p>
                        </li>

                        <li class="al">
                          <p style="line-height: 1.3; color: #62a8ea;"><span
                              style="color: #62a8ea; font-size: 12px;"><strong><i><a
                                    href=#"<?php //echo $CFG->wwwroot; 
                                            ?>/staticpage/cytrain_app_download.php/">CyTrain
                                    Mobile App (Android version) has been launched by Hon'ble Union Home
                                    Minister Shri Amit Shah on 11th March 2022. </a></i></strong></span></p>
                        </li>

                        <li class="al">

                          [[upcomincourses]]
                        </li>
                        <li class="al">
                          <p style="line-height: 1.3;"><span><b>New Courses launched:</b><br></span><span class="c"
                              style="color:#62a8ea; font-size: 13px;">* Case studies on Sexual Offences/Social
                              Media<br>* Case studies on IPDR<br>* Case studies on Hacking / Unauthorized
                              Access<br>* Case studies on Financial Fraud<br>* Case studies on
                              Darknet/Crypto-based<br><i><a class="lonch2"
                                  href="<?php echo $CFG->wwwroot; ?>/previewcoursevideo.php/"
                                  target="_blank">To preview the courses click here</a></i></span></p>
                        </li>

                      </ul>
                    </div>
                  </marquee>
                </div>

                <div class="upcomlist upcol" style="border-top: 2px solid;">
                  <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                      <div class="carousel-item active">
                        <span class="slide__text"><a
                            href="#" <?php //echo $CFG->wwwroot; 
                                      ?>/staticpage/cytrain_app_download.php"><img
                              class="d-block w-100" src="img/appdb.png" alt="Download the app"></a></span>
                        <!-- <img src="..." class="d-block w-100" alt="..."> -->
                      </div>
                      <div class="carousel-item">
                        <span class="slide__text"><img class="d-block w-100" id="img_awards" src="img/7.jpg"
                            alt="CyTrain Awards"></span>

                      </div>

                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                      data-bs-slide="prev">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                      data-bs-slide="next">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Next</span>
                    </button>
                  </div>



                </div>
              </div>
            </div>

          </div>



        </div>
      </div>
    </div>
    <!-- Feature End -->
  </div>

  <!-- Project Start -->
  <div class="bg-primary pb-4 pt-4 available-courses">
    <div class="container">
      <div class="">
        <h1 class="text-white text-center mb-4">Our Available Courses</h1>
        <div
          id="cardCarousel"
          class="carousel slide"
          data-bs-ride="carousel">
          <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
              <div class="row">
                <div class="col-sm-6 col-lg-3">
                  <div class="card">
                    <img
                      src="img/ci3.jpg"
                      class="card-img-top"
                      alt="Card 1" />
                    <div class="card-body">
                      <h5 class="card-title">
                        <a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=5"
                          class="font-weight-400 blue-grey-600 font-size-18"
                          tabindex="0">
                          Investigation Track
                        </a>
                      </h5>
                      <p class="card-text m-10">
                        General Investigator is the police officer that
                        handles criminal cases in a wide variety of police
                        o...<a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=5"
                          tabindex="0">Read</a>
                      </p>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                  <div class="card">
                    <img
                      src="img/ci4.jpg"
                      class="card-img-top"
                      alt="Card 2" />
                    <div class="card-body">
                      <h5 class="card-title">
                        <a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=6"
                          class="font-weight-400 blue-grey-600 font-size-18"
                          tabindex="0">
                          Intelligence Track
                        </a>
                      </h5>
                      <p class="card-text m-10">
                        Cybercrime Intelligence Officers/Analysts are
                        identifying and producing intelligence on ...<a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=6"
                          tabindex="0">Read</a>
                      </p>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                  <div class="card">
                    <img
                      src="img/ci5.jpg"
                      class="card-img-top"
                      alt="Card 3" />
                    <div class="card-body">
                      <h5 class="card-title">
                        <a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=7"
                          class="font-weight-400 blue-grey-600 font-size-18"
                          tabindex="0">Management Track</a>
                      </h5>
                      <p class="card-text m-10">
                        Cybercrime / Digital Forensics Head of Unit (SP /
                        DCP): These professionals deal directly...<a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=7"
                          tabindex="0">Read</a>
                      </p>
                    </div>
                  </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                  <div class="card">
                    <img
                      src="img/ci6.jpg"
                      class="card-img-top"
                      alt="Card 4" />
                    <div class="card-body">
                      <h5 class="card-title">
                        <a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=8"
                          class="font-weight-400 blue-grey-600 font-size-18"
                          tabindex="0">
                          Judiciary / Prosecution Track
                        </a>
                      </h5>
                      <p class="card-text m-10">
                        Judges / Prosecutors handle a wide variety of
                        criminal cases. They should get an awareness of how
                        cr...<a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=8"
                          tabindex="0">Read</a>
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
              <div class="row">
                <div class="col-sm-6 col-lg-3">
                  <div class="card">
                    <img
                      src="img/ci1.jpg"
                      class="card-img-top"
                      alt="Card 5" />
                    <div class="card-body">
                      <h5 class="card-title">
                        <a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=3"
                          class="font-weight-400 blue-grey-600 font-size-18"
                          tabindex="0">
                          Responder Track
                        </a>
                      </h5>
                      <p class="card-text m-10">
                        First Responder Officer can be a PCR Van officer or
                        the Emergency Officer of the Jurisdictional Po...<a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=3"
                          tabindex="0">Read</a>
                      </p>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                  <div class="card">
                    <img
                      src="img/ci2.jpg"
                      class="card-img-top"
                      alt="Card 6" />
                    <div class="card-body">
                      <h5 class="card-title">
                        <a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=4"
                          class="font-weight-400 blue-grey-600 font-size-18"
                          tabindex="0">
                          Forensic Track
                        </a>
                      </h5>
                      <p class="card-text m-10">
                        The main job of a Digital Forensics Specialist is to
                        perform recovery and investigation...<a
                          href="<?php echo $CFG->wwwroot; ?>/course/index.php?categoryid=4"
                          tabindex="0">Read</a>
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Controls -->
          <div class="slide-navigation">
            <button
              class="carousel-control-prev"
              type="button"
              data-bs-target="#cardCarousel"
              data-bs-slide="prev">
              <span
                class="carousel-control-prev-icon"
                aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button
              class="carousel-control-next"
              type="button"
              data-bs-target="#cardCarousel"
              data-bs-slide="next">
              <span
                class="carousel-control-next-icon"
                aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
      <div class="view-all-course"><a href="<?php echo $CFG->wwwroot; ?>/course" class="btn btn-primary">View All Courses</a></div>
    </div>
  </div>

  <!-- Project End -->



  <div class="container-fluid mb-5" style="
    background: #aee1ff;
">
    <div class="container">

      <div class="row pb-5 pt-5">
        <div class="col-md-6">
          <h1 class="text-dark">Sample Course Content</h1>

          <video width="90%" controls="" controlslist="nodownload" oncontextmenu="return false;" poster="img/video1.png">
            <source src="<?php echo $CFG->wwwroot; ?>/Curtain_Opening_Video.mp4" type="video/mp4">
          </video>
        </div>

        <div class="col-md-6">
          <h1 class="text-dark">Video of CyTrain Portal</h1>
          <video width="90%" controls="" controlslist="nodownload" oncontextmenu="return false;" poster="img/video2.png">
            <source src="<?php echo $CFG->wwwroot; ?>/mycytrain.mov" type="video/mp4">
          </video>
        </div>
      </div>
    </div>

  </div>
  <div class="our-resources mt-5 mb-5">
    <div class="sel_satictcourse">
      <div class="container " style="  margin-bottom: 2%;">
        <div class="header">
          <div class="title" id="yui_3_17_2_1_1605769224947_52">
            <h1 class="mb-5"><span class="text-uppercase text-primary bg-light px-2">Our</span> Resources</h1>
            <h2 id="instance-47-header"></h2>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <div class="resource-card">
              <img class="img-fluid reps" src="img/r0.png" style="width: 100%; height: 62%;">
              <div class="theme-boxcontent-inner3">
                <a href="<?php echo $CFG->wwwroot; ?>/staticpage/r0.php">
                  <p class="text1 tpp" style="font-size: 1rem;">Cyber Crime Awareness<span class="after-title"></span></p>
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="resource-card">
              <img class="img-fluid reps" src="img/r1.png" style="width: 100%; height: 62%;">
              <div class="theme-boxcontent-inner3">
                <a href="<?php echo $CFG->wwwroot; ?>/staticpage//gallery.php">
                  <p class="text1 tpp" style="font-size: 1rem;">Image Gallery<span class="after-title"></span></p>
                </a>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="resource-card">
              <img class="img-fluid reps" src="img/r2.png" style="width: 100%; height: 62%;">
              <div class="theme-boxcontent-inner3">
                <a href="<?php echo $CFG->wwwroot; ?>/staticpage/r2.php">
                  <p class="text1 tpp" style="font-size: 1rem;">Offline Registrations<span class="after-title"></span></p>
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="resource-card">
              <img class="img-fluid reps" src="img/r3.png" style="width: 100%; height: 62%;">
              <div class="theme-boxcontent-inner3">
                <a href="<?php echo $CFG->wwwroot; ?>/staticpage/media_highlights.php">
                  <p class="text1 tpp" style="font-size: 1rem;">Media Highlights<span class="after-title"></span></p>
                </a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
  <div class="container-fluid mt-5 p-3 bg-bluedark">
    <div class="stats-blocks">
      <div class="container mb-40">
        <div class="row">
          <div class="text-center">
            <h2 class="yellow_status_text1 roboto_font">CyTrain Statistics</h2>
            <p class="stat_title1">As on 11th of September 2025 </p>
          </div>
        </div>
        <div class="row">

          <div class="col-sm-3 number">
            <span class="fa fa-user-circle fa-4x"></span>
            <h2 style="color: #e8c782;">138786</h2>
            <hr>
            <p>Registered Users</p>
          </div>

          <div class="col-sm-3 number">
            <span class="fa fa-graduation-cap fa-4x"></span>
            <h2 style="color: #e8c782;">17</h2>
            <hr>
            <p>Available Courses</p>
          </div>

          <div class="col-sm-3 number">
            <span class="fa fa-puzzle-piece fa-4x"></span>
            <h2 style="color: #e8c782;">2099</h2>
            <hr>
            <p>Learning Materials</p>
          </div>

          <div class="col-sm-3 number">
            <span class="fa fa-trophy fa-4x"></span>
            <h2 style="color: #e8c782;">104168</h2>
            <hr>
            <p>Certificates Issued</p>
          </div>
        </div>
      </div>
    </div>

  </div>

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
            <a class="btn btn-outline-primary btn-square border-2 me-2 x-twitter" href="https://x.com/Cyberdost">
              <img class="x-twitter-icon" src="img/x-twitter.svg" width="20" />
              <img class="x-twitter-white-icon" src="img/x-twitter-white.svg" width="20" />
            </a>
            <a class="btn btn-outline-primary btn-square border-2 me-2" href="https://www.facebook.com/CyberDostI4C"><i
                class="fab fa-facebook-f"></i></a>
            <!-- <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-instagram"></i></a>
                        <a class="btn btn-outline-primary btn-square border-2 me-2" href="#!"><i
                                class="fab fa-linkedin-in"></i></a> -->
          </div>
        </div>
        <div class="col-md-6 col-lg-4 fadeIn" data-wow-delay="0.3s">
          <h5 class="text-white mb-4">Reach Us</h5>

          <p class="d-flex"><i class="fa fa-map-marker-alt me-3"></i>Cyber and Information Security (C&IS) Division, <br>Ministry of Home Affairs, <br>
            North Block, Central Secretariat <br>
            New Delhi - 110001 <br>
          </p>
          <p class="d-flex"><i class="fa fa-map-marker-alt me-3"></i>
            National Crime Records Bureau (NCRB) <br>
            National Highway-8, <br>
            Near SSB, Mahipalpur <br>
            New Delhi - 110037</p>

        </div>
        <div class="col-md-6 col-lg-3 fadeIn" data-wow-delay="0.5s">
          <h5 class="text-white mb-4">Quick Link</h5>
          <a class="btn btn-link" target="_blank" href="<?php echo $CFG->wwwroot; ?>/local/staticpage/view.php?page=CyTrain">About Cytrain</a>
          <a class="btn btn-link" target="_blank" href="https://mha.gov.in/">Ministry of Home Affairs(MHA)</a>
          <a class="btn btn-link" target="_blank" href="http://ncrb.gov.in/">National Crime Records Bureau (NCRB)</a>
          <a class="btn btn-link" target="_blank" href="https://www.cert-in.org.in/">Computer Emergency Response Team (CERT-In)</a>
          <a class="btn btn-link" target="_blank" href="http://cbiacademy.gov.in/chcit.php">CBI Academy (CHCIT)</a>
          <a class="btn btn-link" target="_blank" href="https://www.interpol.int/en/Crimes/Cybercrime">Interpol (Cybercrime)</a>
        </div>
        <div class="col-md-6 col-lg-2 wow fadeIn" data-wow-delay="0.7s">
          <h5 class="text-white mb-4">Need Help?</h5>
          <a class="btn btn-link" target="_blank" href="<?php echo $CFG->wwwroot; ?>/staticpage/faqs.php">FAQs</a>
          <a class="btn btn-link" target="_blank" href="<?php echo $CFG->wwwroot; ?>/staticpage/pdf/NCTC-Trainees-UserManual.pdf">Handbook</a>
          <a class="btn btn-link" target="_blank" href="<?php echo $CFG->wwwroot; ?>/local/staticpage/view.php?page=recentworkshop">Workshops Conducted</a>
        </div>
      </div>
    </div>
    <div class="container wow fadeIn" data-wow-delay="0.1s">
      <hr>
      <div class="row">
			<div class="col-sm-3">
        <div class="firstfobox">
          <a href="<?php echo $CFG->wwwroot; ?>">cytrain.ncrb.gov.in</a>
        </div>
      </div>
      <div class="col-sm-3">          
        <div class="secondfobox">
          <a href="<?php echo $CFG->wwwroot; ?>/staticpage/cytrain_app_download.php"><b>Get the mobile app</b> <i class="fa fa-android" aria-hidden="true"></i><img src="img/new-blink.gif"></a>
        </div>
      </div>
      <div class="col-sm-3">
        <div class="thirdfobox" style="color: #a0a0a0;">
          <a href="https://ncrb.gov.in/website-policies" target="_blank">Website Policies</a>&nbsp; |&nbsp; <a href="https://ncrb.gov.in/terms-conditions" target="_blank"> Terms &amp; Conditions</a>
        </div>
      </div>
      <div class="col-sm-3">
        <div class="fourthfobox">
          <div class="d-flex">
            <div class="views-counter-text">Views &nbsp;</div>
            <div class="views-counter-box">
              <div class="counter-right-border">0</div>
              <div class="counter-right-border">8</div>
              <div class="counter-right-border">3</div>
              <div class="counter-right-border">8</div>
              <div class="counter-right-border">8</div>
              <div class="counter-right-border">1</div>
              <div class="counter-right-border">3</div>
            </div>
          </div>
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
              <a href="<?php echo $CFG->wwwroot; ?>">Home</a>
              <a href="#!">Cookies</a>
              <a href="<?php echo $CFG->wwwroot; ?>/staticpage/faqs.php">FAQs</a>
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