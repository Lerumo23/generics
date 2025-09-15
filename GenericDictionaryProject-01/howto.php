<?php
// howto.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generics Dictionary</title>
<style>
/* Reset & Base */
body { margin:0; font-family:"Segoe UI",sans-serif; background:#fff; color:#333; }
.logo{text-decoration:none;}

/* Navbar */
.navbar {
  background:#165a9e;
  padding:12px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  position: sticky; top: 0; z-index: 1000;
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
  padding:4px 0;
  transition: color 0.2s;
}
.nav-links a:hover { color:#fff; }
.nav-links a::after {
  content:''; position:absolute;
  left:0; bottom:-2px;
  height:2px; width:0;
  background:#fff;
  transition: width 0.3s ease;
}
.nav-links a:hover::after { width:100%; }

/* Burger */
.burger {
  display:none;
  font-size:1.6rem;
  color:#fff;
  cursor:pointer;
  user-select:none;
}

/* Container */
.container { max-width:1000px; margin:0px auto; padding:20px; background:#fff; border-radius:12px; }

/* Headings */
h1 { text-align:center; font-size:1.8rem; margin-top:40px; margin-bottom:25px; color:#165a9e; position:relative; z-index:2; }
strong{background: #fff; color:#165a9e; border-radius: 30%; padding: 0 4px}

/* Images */
img { max-width:100%; height:auto; display:block; margin:15px 0; }

/* Footer */
.footer {
  background:#165a9e;
  color:#fff;
  text-align:center;
  padding:20px 15px;
  margin-top:40px;
  font-size:14px;
}
.footer a {
  color:#fff;
  text-decoration:none;
  font-weight:500;
}
.footer a:hover { text-decoration:underline; }
.footer .footer-links { margin-bottom:10px; }
.footer .footer-links a { margin:0 10px; }

/* Responsive */
@media(max-width:768px){
  .burger { display:block; }
  .nav-links { display:none; flex-direction:column; width:100%; gap:10px; margin-top:10px; }
  .nav-links.show { display:flex; }
  h1 { font-size:1.4rem; }
}
</style>
</head>
<body>

<div class="navbar">
  <a class="logo" href="index.php"><h2><strong>GD</strong> Generics Dictionary</h2></a>
  
  <!-- Burger button -->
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
 
  <div>
    <h1>How to Use The Generics Dictionary</h1>
    <p>Active ingredients are listed alphabetically. Under each active ingredient, trade names together with their strengths and dosage forms are listed alphabetically. For each product, trade prices, single exit prices, MPL, MMAP and MRP prices where applicable are stated. Prescribers and dispensers are advised to consult alternate references for prescribing information on warnings, drug interactions, special precautions, side-effects and contra-indications.</p> 
    
    <img src="Table.png" alt="Table Illustration">

    <h1>Standard Editorial Notes</h1>
    <p>Entries are arranged alphabetically by active ingredient printed in CAPS. In the case of combination products the product has a designated active ingredient under which it is listed followed by the other active ingredients. The suffix indication of the specific salt has been dropped from the active ingredient for practical grouping purposes.</p>
    <p>Trade name(s) (ie proprietary name registered by SAHPRA) of a product(s) containing the specified active ingredient are arranged alphabetically below each active ingredient.</p>
    <p>Further product information in the form of nappi code, manufacturer, scheduling status, presentation, strengths and pack sizes are given alongside in tabular form.</p>
    <p>Prices (all inclusive of VAT) are quoted by strength and pack size, and are current at the time of going to press. The price excludes any professional fee that may be applicable and will not necessarily be what the patient will pay.</p>
    
    <ul>
      <li><strong>SEP</strong>: Single Exit Price. That is the price of a single unit to any authorised purchaser of a pharmaceutical product in the private sector. (Government Notice, Gazette No 26304 of April 2004.)</li>
      <li><strong>MPL</strong>: The Medscheme maximum allowable reimbursement SEP</li>
      <li><strong>MMAP</strong>: The Medikredit maximum allowable reimbursement SEP</li>
      <li><strong>MRP</strong>: The Mediscor reference price is a generic reference price (maximum price paid) fixed for the period of one month, for pharmaceutical products with the same active ingredient.</li>
    </ul>
    
    <br>
    <p>Active ingredient(s) are only listed where generic equivalents to the originator have been launched on the South African market. The list is then inclusive of the originator. Where no generic equivalent to an original active ingredient is available in South Africa, the originator is not listed.</p>
    <p>Consult the Alphabetical Index when the trade name/proprietary name is known but prescribers may be unaware or uncertain of the active ingredient(s).</p>
    <p>NAPPI codes are unique, nine or ten-digit-long product codes introduced to facilitate electronic transactions. Each code is unique for product name, pack size, strength and manufacturer etc.</p>
    <p>Prescribers and dispensers are advised to consult alternate reference sources, the relevant manufacturer or product literature for the relevant safety profiles and for further prescribing information when required.</p>
    <p>Certain products, amino acids, vitamins, tonics, diagnostics, intravenous fluids, dialysis solutions and parenteral nutrition products have been omitted.</p>
    <p>The <italics>Generics Dictionary</italics> is an index of information and reference, and not an assessment of the various preparations. The <italics>Generics Dictionary</italics>, a quarterly publication, has been made as complete as possible in its product listings and any omissions are due to the necessary information not reaching the publishers.</p>

    <br>
    <h1>Copyright</h1>
    <p>This product and all data contained within is Copyright 2020 MIMS (Arena Holdings (Pty) Ltd), Registration No 2012/074397/07). By using this website, you (meaning any person who accesses this website) signify that you agree that you will not (nor will you allow any third party) to:</p>
    
    <ul>
      <li>copy, modify, adapt, translate, distribute, republish, sell or exploit, or reverse-engineer any portion in whole or in part of this website, its contents or materials for any commercial gain or purpose whatsoever,</li>
      <li>remove any copyright, trademark or other proprietary rights notices contained in or on this website or in or on any content obtained via this website,</li>
      <li>use any robot, spider, site search/retrieval application, or other automated device, process or means to access, retrieve or index any portion of this website</li>
    </ul>

    <br>
    <h1>Intellectual Property</h1>
    <p>All of the content available on or through this website, including without limitation, text, photographs, graphics and video content, is owned by MIMS and is protected by copyright, trademark, patent, and trade secret laws, other proprietary rights and international treaties. By using this website you acknowledge that this website and any underlying technology contain our proprietary information. Your permitted use of this website is for personal and non-commercial purposes only and does not result in any transfer of any intellectual property rights to you. All rights in the website not expressly granted by MIMS to you are retained by MIMS.</p>

    <br>
    <h1>General Disclaimer</h1>
    <p>Every effort has been made to ensure the accuracy of the information published in this product. The publisher and their employees, agents or editors, however, cannot accept responsibility for the currency of the information or for any errors in copy or printing, omissions or for changes, etc., which may have occurred before, during or after publication. In no event shall MIMS be liable to you (or to any third party claiming under or through you) for any direct, indirect, special, incidental, consequential or exemplary damages arising from your use of, or inability to use, this website.</p>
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
