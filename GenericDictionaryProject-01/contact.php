<?php
// contact.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generics Dictionary</title>
<style>

/* Body & Base */
body { margin:0; font-family:"Segoe UI",sans-serif; background:#fff; color:#333; display:flex; flex-direction:column; min-height:100vh; }
.logo{text-decoration:none;}

/* Navbar */
.navbar {
  background:#165a9e;
  padding:12px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  position: sticky;
  top: 0;
  z-index: 1000;
  flex-wrap:wrap;
}
.navbar h2 { color:#fff; margin:0; font-size:1.3rem; }

/* Nav links */
.nav-links {
  display:flex;
  gap:20px;
  flex-wrap:wrap;
  margin-top:8px;
}
.nav-links a {
  color:#fff; text-decoration:none;
  font-weight:500; position:relative;
  padding:4px 0; transition: color 0.2s;
}
.nav-links a:hover { color:#fff; }
.nav-links a::after {
  content:''; position:absolute;
  left:0; bottom:-2px; height:2px; width:0;
  background:#fff; transition: width 0.3s ease;
}
.nav-links a:hover::after { width:100%; }

/* Burger for mobile */
.burger {
  display:none;
  font-size:1.6rem;
  color:#fff;
  cursor:pointer;
  user-select:none;
}

/* Container */
.container { flex:1; max-width:1000px; margin:0px auto; padding:20px; background:#fff; border-radius:12px; }

/* Headings */
h1 {font-size:20px; margin-top:40px; margin-bottom:25px; color:#165a9e; }
strong{background:#fff; color:#165a9e; border-radius:30%; padding:0 4px}

.contact-container p { font-size:16px; line-height:1.5; margin-bottom:40px; }

.content-columns { display:flex; gap:30px; flex-wrap:wrap; }
.left-column, .right-column { flex:1 1 300px; }

.subscribe { font-size:20px; margin-bottom:20px; }

.contact-block, .subscription-block {
  margin-bottom:10px;
  line-height:1.6;
  font-size:15px;
}

a .email { color: #2f62ff; text-decoration:none; }
a .email:hover { text-decoration:underline; }

/* Footer */
.footer { background:#165a9e; color:#fff; text-align:center; padding:20px 15px; margin-top:40px; font-size:14px; }
.footer a { color:#fff; text-decoration:none; font-weight:500; }
.footer a:hover { text-decoration:underline; }
.footer .footer-links { margin-bottom:10px; }
.footer .footer-links a { margin:0 10px; }

/* Responsive */
@media(max-width:768px){
  .burger { display:block; }
  .nav-links { display:none; flex-direction:column; width:100%; gap:10px; margin-top:10px; }
  .nav-links.show { display:flex; }
  .content-columns { flex-direction:column; gap:10px; }
  .contact-block {margin-bottom: 5px}
}

img { max-width:100%; height:auto; display:block; margin:15px 0; }
.mims { max-width:50%; height:auto; display:block; margin:15px 0; }

</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <a class="logo" href="index.php"><h2><strong>GD</strong> Generics Dictionary</h2></a>

  <div class="burger" id="burger">☰</div>

  <div class="nav-links" id="navLinks">
    <a href="manufacturerlist.php">Manufacturer List</a>
    <a href="howto.php">How To</a>
    <a href="contact.php">Contact</a>
  </div>
</div>

<div class="container">
  <!-- Banner Ad -->
  <a href="https://generic.co.za/users/sign_in">
    <img src="banner_ad_GD-Website-strip-ad-hyper-970x250.png" alt="Banner Ad"/>
  </a>

  <div class="contact-container">
    <h1>Contact & Subscription Details</h1>
    <p>Please feel free to contact us for any more information or if you have an enquiry about your subscription. We look forward to hearing from you.</p>

    <div class="content-columns">
      <div class="left-column">
        <h2 class="subscribe">Contacts</h2>
        <div class="contact-block">
          <strong>Business Manager</strong><br>
          Silke Friedrich<br>
          Tel: (011) 280-5858<br>
          Email: <a class="email" href="mailto:friedrichs@mims.co.za">friedrichs@mims.co.za</a>
        </div>
        <div class="contact-block">
          <strong>Editorial</strong><br>
          Pam McIver<br>
          Email: <a class="email" href="mailto:pmciver11@yahoo.com">pmciver11@yahoo.com</a>
        </div>
        <div class="contact-block">
          <strong>Subscriptions Manager</strong><br>
          Riette van der Merwe<br>
          Tel: (011) 280-5856<br>
          Email: <a class="email" href="mailto:vandermerwer@mims.co.za">vandermerwer@mims.co.za</a>
        </div>
        <div class="contact-block">
          <strong>Advertising Executives</strong><br>
          Loren Chimes<br>
          Mobile: 083 489-5558<br>
          Email: <a class="email" href="mailto:chimesl@mims.co.za">chimesl@mims.co.za</a><br><br>
          Barbara Milroy<br>
          Mobile: 082 770-7757<br>
          Email: <a class="email" href="mailto:bmilroy@iafrica.com">bmilroy@iafrica.com</a>
        </div>
        <div class="contact-block">
          <strong>Production Manager</strong><br>
          Mercy Baloyi<br>
          Tel: (011) 280-5873<br>
          Email: <a class="email" href="mailto:baloyim@mims.co.za">baloyim@mims.co.za</a>
        </div>
        <div class="contact-block">
          <strong>Publishers</strong><br>
          MIMS (Arena Holdings (Pty) Ltd)<br>
          PO Box 1741, Saxonwold 2132<br>
          Tel: (011) 280-3403<br>
          Fax: (011) 328-2560
        </div>
        <div>
          <img class="mims" src="arena-mims_logo.png" alt="Arena Holdings - MIMS" style="width:350px;"/>
        </div>
      </div>

      <div class="right-column">
        <h2 class="subscribe">Subscriptions</h2>
        <div class="subscription-block">
          <strong>Order for only R344,50 VAT inclusive excluding delivery</strong><br>
          Contact Riëtte or Sean<br>
          Tel: (011) 280-5533/5856<br>
          Fax: (086) 675-7910 or (086) 670 2434<br>
          Email: <a class="email" href="mailto:vandermerwer@mims.co.za">vandermerwer@mims.co.za</a>
        </div>
        <div class="subscription-block">
          <strong>MIMS Subscription Department</strong><br>
          Hill on Empire, 16 Empire Road (cnr Hillside Road), Parktown,<br>
          Johannesburg, 2193
        </div>
        <div class="subscription-block">
          <strong>MIMS Website</strong><br>
          Or order online at: <a class="email" href="http://www.mims.co.za">www.mims.co.za</a>
        </div>
      </div>
      <div class="contact-block">
        <h1>Copyright</h1>
        <p>Copyright 2020 MIMS (Arena Holdings (Pty) Ltd). All rights reserved. This website content is copyright. Apart from any fair dealings for the purposes of private study, research, criticism or review as permitted under the Copyright Act, no part may be reproduced by any process without permission. Enquiries should be made to the publisher. Copyright in this work including its layout is reverved and the making of copies is prohibited.</p>
        <p>The Generics Dictionary is an index of information and reference supplied by various sources. Every effort has been made to ensure the accuracy of the information published. The publisher and their employees, agents or editors, however, cannot accept responsibility for the currency of the information or for any errors (in copyright or printing) or for omissions, changes etc, which may have occurred before, during or after publication. The publisher shall furthermore not be liable, under any circumstances whatsoever, for any damages suffered as the result of any such errors, omissions or changes.</p>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<div class="footer">
  <div class="footer-links">
    <a href="index.php">Home</a> | 
    <a href="manufacturerlist.php">Manufacturer List</a> | 
    <a href="howto.php">How To</a> | 
    <a href="contact.php">Contact</a>
  </div>
  <p>&copy; <?php echo date("Y"); ?> MIMS (Arena Holdings Pty Ltd). All rights reserved.</p>
</div>

<script>
// Burger toggle
document.getElementById("burger").addEventListener("click", () => {
  document.getElementById("navLinks").classList.toggle("show");
});
</script>

</body>
</html>