<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DpointGroup</title>

    <!--- CSS file --->
    <link rel="stylesheet" type="text/css" href="css/style1.css">

    <!--- icons --->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <!--- fonts --->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts-googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

</head>
<body>
<!--- Header section --->
<header>
    <a href="#" class="logo1"><img src="images/logoDp.png"  class="logo-img"></i></a>
    <ul class="Main-navlist">
        <li><a href="#home" class="active">Home</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="#Services">Our Services</a></li>
        <li><a href="#Reviews">Our Customer</a></li>
        <li><a href="#Contact">Contact Us</a></li>
        <li><a href="#mapping"></a></li>
    </ul>
    <div class="navlist-icon"> 
        <a href="regirstration.php" class="cc"><i class='bx bxs-contact' ></i></i></a>
      <!---- <a href="#"><i class="bx bx-cart"></i></a> --->
        <div class="bx bx-menu" id="menuIcon"></div>
    </div>
      
</header>

<!---Home section-->
<section class="home" id="home">
    <div class="home-text"> 
        <h1><br>Elevate Your Digital Journey with <span class="orange-text">DpointGroup</span></h1>
        <a href="#Services" class="sev-btn">Explore Our Services<i class="bx bxs-right-arservice-row"></i></a>
    </div>

    <div class="Img-Home">
        <img src="images/concept4.png">
    </div>

</section>

<!---Container section-->
<section class="Cont">
    <div class="ContBox">
        <img src="images/clock.png">
        <h3>9:00 am - 18:00</h3>
        <a href="#">Working Hours</a>
    </div>

    <div class="ContBox">
        <img src="images/location.png">
        <h3>Office 3 : 08018 Barcelona</h3>
        <a href="#mapping">Get Directions</a>
    </div>

    <div class="ContBox">
        <img src="images/phone.png">
        <h3>(+34) 902 010 716</h3>
        <a href="#">Call Now</a>
    </div>
</section>


<!--Aboout Us-->
<section class="about" id="about">
    <div class="aboutImg">
        <img src="images/dpologo.png">
    </div>

    <div class="aboutText">
        <h2>Welcome to Dpointgroup <br> </h2>
        <p>Pioneering force in the realm of digital solutions since its inception in 2002 by the visionary entrepreneur Daniel Gustavo Bukin. With a firm foothold in Online Marketing, Communications, and Resourcing & Education.<br>We offer a comprehensive suite of services tailored to meet the diverse needs of our clients. Committed to delivering a seamless one-stop-shop experience, we aim to redefine industry standards and lead the way in Advertising, 
            Marketing, Business Solutions, and Related Products, driven by innovation and a relentless pursuit of excellence.<br><br>
        <a href="#Services" class="sev-btn">Explore Our Services<i class="bx bxs-right-arservice-row"></i></a></p>
    </div>
</section>


<!--Our Services-->
<section class="Services" id="Services">
    <div class="m-text">
        <h4><br>. . . . . Our Services . . . . .</h4>
    </div>
    

    <div class="Service-content">
        <div class="service-row">
            <img src="images/wd.png">
            <h3>Web Development</h3>
            <p>Crafting tailored websites for businesses, encompassing a range from portals to startups</p>
            <div class="flesh-icon"> 
                <a href="webd.html"><i class='bx bxs-label'></i></a>
        
            </div>
        </div>
    

    
        <div class="service-row">
            <img src="images/marketing.png">
            <h3>Online marketing</h3>
            <p>Entails multifaceted SEO strategies like email marketing, blogging, and backlinks</p>
            <div class="flesh-icon"> 
                <a href="Onlinema.html"><i class='bx bxs-label'></i></a>
        
            </div>
        </div>
    

   
        <div class="service-row">
            <img src="images/events.png">
            <h3>Events</h3>
            <p>Professional gatherings, public flyers, and merchandising design, alongside event execution services </p>
            <div class="flesh-icon"> 
                <a href="events.html"><i class='bx bxs-label'></i></a>
        
            </div>
        </div>

        <div class="service-row">
            <img src="images/DNSb.png">
            <h3>Domaining</h3>
            <p>Expert in sourcing ideal domain names for projects and offering premium one-word domains</p>
            <div class="flesh-icon"> 
                <a href="domaining.html"><i class='bx bxs-label'></i></a>
        
            </div>
        </div>

        <div class="service-row">
            <img src="images/ADsupport.png">
            <h3>Advertising support</h3>
            <p>Involves a partner factory near Barcelona producing various products </p>
            <div class="flesh-icon"> 
                <a href="Adsup.html"><i class='bx bxs-label'></i></a>
        
            </div>
        </div>

        <div class="service-row">
            <img src="images/Training.png">
            <h3>Training</h3>
            <p>Encompasses comprehensive learning programs tailored to individual and corporate needs</p>
            <div class="flesh-icon"> 
                <a href="Training.html"><i class='bx bxs-label'></i></a>
        
            </div>
        </div>
    

  </div>
</section>

<!--- Reviews --->
<section class="Reviews" id="Reviews" >
    <div class="middle-title">
        <h3><br>Our Customer</h3>
        <h2>Clients Review About Our Services</h2>
    </div>
    <div class="customer-content">
        <div class="reviewBox">
            <p>Our team enrolled in Dpointgroup’s training programs, and the experience has been highly beneficial. The courses were tailored to our needs, enhancing our staff’s skills and overall productivity. Dpointgroup’s commitment to providing comprehensive learning solutions is commendable.</p>
            <div class="in-reviewBox">
                <div class="customer-img">
                    <img src="images/p100.png">
                </div>
                <div class="c-info">
                    <h4>Mark Thompson</h4>
                    <h5>Director of Education</h5>
                    <div class="ratings">
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="reviewBox">
            <p>We approached Dpointgroup for web development and online marketing services. They built an intuitive and sleek website for our startup and implemented a robust SEO strategy that has significantly improved our online presence. Their expertise and dedication to our project were evident from day one.</p>
            <div class="in-reviewBox">
                <div class="customer-img">
                    <img src="images/p200.png">
                </div>
                <div class="c-info">
                    <h4>Wissal Annan</h4>
                    <h5>Chief Executive Officer (CEO)</h5>
                    <div class="ratings">
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="reviewBox">
            <p>Dpointgroup helped us secure a premium, one-word domain that perfectly aligns with our brand identity. Their expertise in domaining is unparalleled, and the process was smooth and efficient. This new domain has significantly boosted our brand's online visibility and credibility.</p>
            <div class="in-reviewBox">
                <div class="customer3-img" >
                    <img src="images/p300.png">
                </div>
                <div class="c-info">
                    <h4>Mr.Michael </h4>
                    <h5>Marketing Director</h5>
                    <div class="ratings" >
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                        <a href="#"><i class='bx bxs-star'></i></a>
                        
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>


<!--- Contact --->

<section class="Contact" id="Contact">
    <h1 class="heading-contact">Contact US<br><br></h1>

    <form action="userinformation.php" method="post">
        
        <input type="text" name="user" placeholder="Enter your Full Name" class="box">
        
        <input type="email" name="email" placeholder="Enter your Email" class="box">
        
        <textarea name="message" placeholder="Type Your Message Here..........."></textarea>
        
        <button class="contact-btn" type="submit" >Submit </button>
    </form>

</section>

<!--- Location map --->

<section class="mapping" id="mapping">    

    <div class="mapping-map">
        <h1><br><br></h1>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2992.994128689988!2d2.1888526109557715!3d41.39593387117903!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12a4a3ca828ba157%3A0x320e0500bc3c389f!2sDpointgroup!5e0!3m2!1sfr!2sma!4v1719921141402!5m2!1sfr!2sma" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

    </div>
    
    
</section>




<footer>
    <div class="footer-content">
        <h3><br><br><br><br><br><br>DpointGroup</h3>
        <p>The company's goal is to satisfy every different need of its customers so that they would contact only Dpointgroup for any request. <br><br><br><br></p>

        <ul class="socials">
            <li><a href="https://www.instagram.com/dpoint_group/" ><i class='bx bxl-instagram-alt'></i></a></li>
            <li><a href="https://www.facebook.com/dpointgroupespana/"><i class='bx bxl-facebook'></i></a></li>
            <li><a href="https://x.com/danielbukin"><i class='bx bxl-twitter'></i></a></li>
            <li><a href="https://www.linkedin.com/company/dpointgroup"><i class='bx bxl-linkedin-square'></i></a></li>
            <li><a href="https://www.youtube.com/user/artisticservices"><i class='bx bxl-youtube'></i></a></li>
        </ul>
 
    </div>
    <div class="footer-bottom">
        <p>Copyright &copy;2002-2022 Dpointgroup All rights reserved.</p>
    </div>
</footer>

<!--- Scroll top --->
<a href="#" class="scroll">
    <i class='bx bx-up-arrow-alt' ></i>

</a>

<script src="https://unpkg.com/scrollreveal"></script>



<!--- JS file --->
<script src="js/script.js"></script>
    
</body>
</html>