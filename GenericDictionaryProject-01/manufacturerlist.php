<?php 
// manufacturerlist.php

$csvFile = __DIR__ . "/Generics Dictionary - November 2024 uploaded.csv";
$manufacturers = [];
$dataByManufacturer = [];
$headers = [];

if (file_exists($csvFile)) {
    $rows = array_map("str_getcsv", file($csvFile));
    $headers = array_shift($rows);

    // Build header map only up to "MRP Incl", excluding "Sep Excl"
    $headerMap = [];
    foreach ($headers as $i => $h) {
        $key = strtolower(trim($h));
        if ($key === "sep excl") continue;
        $headerMap[$key] = $i;
        if ($key === "mrp incl") break;
    }

    foreach ($rows as $row) {
        $manufacturer = trim($row[$headerMap["manufacturer"]] ?? "");
        $ingredient   = trim($row[$headerMap["active ingredient"]] ?? "");

        if ($manufacturer !== "") {
            $manufacturers[] = $manufacturer;

            if (!isset($dataByManufacturer[$manufacturer])) {
                $dataByManufacturer[$manufacturer] = [];
            }
            if (!isset($dataByManufacturer[$manufacturer][$ingredient])) {
                $dataByManufacturer[$manufacturer][$ingredient] = [];
            }

            $filteredRow = [];
            foreach ($headerMap as $col => $idx) {
                $filteredRow[$col] = $row[$idx] ?? "";
            }
            $dataByManufacturer[$manufacturer][$ingredient][] = $filteredRow;
        }
    }

    $manufacturers = array_values(array_unique($manufacturers));
    sort($manufacturers, SORT_STRING);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generics Dictionary</title>

<style>
/* Reset & Base */
* { box-sizing: border-box; }
body { margin:0; font-family:"Segoe UI",sans-serif; background:#fff; color:#333; }

/* Navbar */
.navbar {
  background:#165a9e;
  padding:12px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  position: sticky;
  top:0;
  z-index: 1000;
}
.navbar h2 { color:#fff; margin:0; font-size:1.3rem; }
.logo{text-decoration:none;}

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
}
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
.container { max-width:1000px; margin:20px auto; padding:15px; background:#fff; border-radius:12px; }

/* Headings */
h1 { text-align:center; font-size:1.8rem; margin:20px 0 20px 0; color:#165a9e; position:sticky; top:60px; background:#fff; padding:10px 0; z-index:999; }
strong{background:#fff; color:#165a9e; border-radius:30%; padding:0 4px;}

/* Alphabet letters */
.letters { display:flex; flex-wrap:wrap; gap:6px; margin:10px 0; justify-content:center; position:sticky; top:120px; background:#fff; padding:8px 0; z-index:998; border-bottom:1px solid #eee; }
.letters span { background:#eaf1fb; padding:8px 12px; border-radius:6px; cursor:pointer; transition:0.3s; font-weight:bold; color:#165a9e; }
.letters span:hover, .letters span.active { background:#165a9e; color:#fff; }

/* Manufacturer columns */
.results-columns { display:flex; gap:20px; flex-wrap:wrap; }
.results-columns ul { flex:1; list-style:none; padding:0; }
.results-columns ul li { padding:6px 10px; border-bottom:1px solid #ddd; cursor:pointer; color:#165a9e; font-weight:500; }
.results-columns ul li:hover { background:#165a9e; color:#fff; }

/* Modal */
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:2000; justify-content:center; align-items:flex-start; overflow:auto; }
.modal-content { background:#fff; margin:80px auto; padding:0 20px 20px 20px; border-radius:12px; max-width:90%; width:90%; max-height:72vh; overflow-y:auto; }
.modal h2 { position: sticky; padding:10px 0; top:0; background:#fff; margin:0; z-index:1001; border-bottom:1px solid #ddd; }
.close { float:right; font-size:24px; font-weight:bold; cursor:pointer; color:#165a9e; }
.close:hover { color:#000; }

/* Table */
table { width:100%; border-collapse:collapse; margin-bottom:55px; font-size:0.9rem; }
th, td { border:1px solid #ccc; padding:6px 8px; text-align:left; }
th { background:#165a9e; color:#fff; }

/* Footer */
.footer { background:#165a9e; color:#fff; text-align:center; padding:20px 15px; margin-top:40px; font-size:14px; }
.footer a { color:#fff; text-decoration:none; font-weight:500; }
.footer a:hover { text-decoration:underline; }
.footer .footer-links a { margin:0 10px; }

/* Responsive */
@media(max-width:768px){
  .burger { display:block; }
  .nav-links { display:none; flex-direction:column; width:100%; gap:10px; margin-top:10px; }
  .nav-links.show { display:flex; }
  .results-columns { flex-direction:column; }
  h1 { font-size:1.5rem; }
  .letters { gap:4px; padding:6px 0; }
}

/* Container */
.container { max-width:1000px; margin:0px auto; padding:20px; background:#fff; border-radius:12px; }

/* Banner & images */
img { max-width:100%; height:auto; display:block; margin:15px auto 20px auto; }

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

<div class="container">
  <h1>Manufacturers List</h1>

  <!-- Alphabet nav -->
  <div class="letters">
    <span data-letter="0-9">0-9</span>
    <?php foreach(range('A','Z') as $letter): ?>
      <span data-letter="<?= $letter ?>"><?= $letter ?></span>
    <?php endforeach; ?>
  </div>

  <!-- Results -->
  <div id="results" class="results">
    <p style="text-align:center;">Select a letter above to see manufacturers.</p>
  </div>
</div>

<!-- Modal -->
<div id="manufacturerModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeModal">&times;</span>
    <div id="modalBody"></div>
  </div>
</div>
    </div>

<script>
const manufacturers = <?php echo json_encode($manufacturers); ?>;
const dataByManufacturer = <?php echo json_encode($dataByManufacturer); ?>;
const headers = <?php echo json_encode(array_keys($headerMap)); ?>;

// Burger toggle
document.getElementById("burger").addEventListener("click", () => {
  document.getElementById("navLinks").classList.toggle("show");
});

// Alphabet filtering
document.querySelectorAll(".letters span").forEach(el => {
  el.addEventListener("click", () => {
    document.querySelectorAll(".letters span").forEach(s => s.classList.remove("active"));
    el.classList.add("active");

    const letter = el.getAttribute("data-letter");
    let filtered = letter === "0-9"
      ? manufacturers.filter(m => /^[0-9]/.test(m))
      : manufacturers.filter(m => m.toUpperCase().startsWith(letter));

    const resultsDiv = document.getElementById("results");
    if(filtered.length===0){
      resultsDiv.innerHTML = `<p>No manufacturers found for "${letter}"</p>`;
      return;
    }

    const chunkSize = 13;
    let columns = [];
    for(let i=0;i<filtered.length;i+=chunkSize) columns.push(filtered.slice(i,i+chunkSize));

    let html = `<div class="results-columns">`;
    columns.forEach(col=>{
      html+=`<ul>`;
      col.forEach(m=>{ html+=`<li data-manufacturer="${m}">${m}</li>`; });
      html+=`</ul>`;
    });
    html+=`</div>`;
    resultsDiv.innerHTML = html;
  });
});

// Manufacturer modal
document.getElementById("results").addEventListener("click",(e)=>{
  if(e.target && e.target.matches("li[data-manufacturer]")){
    const manufacturer = e.target.getAttribute("data-manufacturer");
    openModal(manufacturer);
  }
});

const modal = document.getElementById("manufacturerModal");
const closeModal = document.getElementById("closeModal");

function openModal(manufacturer){
  const modalBody = document.getElementById("modalBody");
  modalBody.innerHTML = `<h2>${manufacturer}</h2>`;
  const ingredients = dataByManufacturer[manufacturer];
  if(ingredients){
    Object.keys(ingredients).forEach(ingredient=>{
      modalBody.innerHTML += `<h3>Active Ingredient: <span style="color:#165a9e;">${ingredient}</span></h3>`;
      const rows = ingredients[ingredient];
      if(rows.length>0){
        let tableHTML = `<table><tr>`;
        headers.forEach(h=>{ tableHTML += `<th>${h}</th>`; });
        tableHTML += `</tr>`;
        rows.forEach(r=>{
          tableHTML += `<tr>`;
          headers.forEach(h=>{ tableHTML += `<td>${r[h]??""}</td>`; });
          tableHTML += `</tr>`;
        });
        tableHTML += `</table>`;
        modalBody.innerHTML += tableHTML;
      }else modalBody.innerHTML += `<p>No data listed.</p>`;
    });
  } else modalBody.innerHTML += `<p>No data found.</p>`;
  modal.style.display="flex";
}

closeModal.onclick = () => { modal.style.display="none"; };
window.onclick = e => { if(e.target==modal) modal.style.display="none"; };
</script>

</body>
</html>
