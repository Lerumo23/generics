<?php
// index.php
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
  z-index: 100;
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
.container {
  max-width:1000px;
  margin:30px auto;
  padding:20px;
  background:#fff;
  border-radius:12px;
}

/* Heading overlapping strip */
h1 {
  text-align:center;
  font-size:1.8rem;
  margin-top:-40px;
  margin-bottom:25px;
  color:#165a9e;
  position:relative;
  z-index:2;
}

/* MIMS Section */
.mims-section { margin-top:0; }
.mims-container {
  width:100%; max-width:600px;
  height:300px; margin:0 auto;
  position:relative; perspective:800px;
  z-index:1;
}
.mims-container .strip {
  width:100%; height:4px;
  overflow:hidden; position:absolute;
  left:0; animation:rotateMIMS 20s infinite;
  backface-visibility:hidden;
}
.mims-container .strip img {
  width:100%; height:auto;
  display:block; transform:translateY(0);
}
@keyframes rotateMIMS {
  0%, 10%, 100% { transform: rotateY(0deg); }
  50%, 60% { transform: rotateY(360deg); }
}

/* Dropdowns */
.dropdown-row {
  display:flex;
  gap:15px;
  justify-content:center;
  margin-bottom:25px;
  flex-wrap:wrap;
}
.dropdown {
  position:relative;
  width:300px; max-width:100%;
  height:40px;
  cursor:pointer; user-select:none;
  margin-bottom:20px;
}
.dropdown .selected {
  background:#fff;
  padding:10px 14px;
  border:1px solid #165a9e;
  border-radius:8px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  height:100%;
  overflow:hidden;
  white-space:nowrap;
  text-overflow:ellipsis;
}
.dropdown .arrow {
  border:solid #555;
  border-width:0 2px 2px 0;
  display:inline-block;
  padding:4px;
  transform:rotate(45deg);
  margin-left:8px;
}
.dropdown .options {
  position:absolute;
  top:110%; left:0; right:0;
  background:#fff;
  border:1px solid #165a9e;
  border-radius:8px;
  max-height:220px;
  overflow-y:auto;
  box-shadow:0 6px 15px rgba(0,0,0,0.12);
  display:none; z-index:100;
}
.dropdown.active .options { display:block; }
.dropdown .options div {
  padding:5px 14px;
  font-size:15px;
  transition:background 0.2s;
}
.dropdown .options div:hover {
  background:#165a9e; color:#fff;
  cursor:pointer;
}
.error-msg {
  color:red;
  font-size:0.85rem;
  margin-top:4px;
  min-height:18px;
}

/* Button */
button#searchBtn {
  display:inline-block;
  margin:10px 0;
  padding:12px 26px;
  font-size:1rem;
  border:none;
  border-radius:8px;
  background:#165a9e;
  color:#fff;
  cursor:pointer;
}

/* Button */
button#searchBtn {
  display: block;       /* make it block so margin auto works */
  margin: 20px auto;    /* center horizontally and add vertical spacing */
  padding: 12px 26px;
  font-size: 1rem;
  border: none;
  border-radius: 8px;
  background: #165a9e;
  color: #fff;
  cursor: pointer;
}
button#searchBtn:hover { background: #0f4275; }

strong{background:#fff; color:#165a9e; border-radius:30%; padding:0 4px}
.logo{text-decoration:none;}

/* Modal */
.modal {
  display:none;
  position:fixed;
  z-index:999;
  left:0; top:0;
  width:100%; height:100%;
  overflow:auto;
  background:rgba(0,0,0,0.5);
}
.modal-content {
  background:#fff;
  margin:5% auto;
  padding:20px;
  border-radius:12px;
  max-width:95%;
  max-height:85%;
  overflow:auto;
  position:relative;
}
.modal-close-btn {
  position:absolute;
  top:10px; right:15px;
  background:#165a9e;
  color:#fff;
  border:none;
  border-radius:50%;
  width:30px; height:30px;
  font-size:1.2rem;
  cursor:pointer;
}

/* Table */
#results { overflow-x:auto; }
#results table {
  width:100%;
  border-collapse:collapse;
  margin-top:15px;
  min-width:600px;
}
#results th, #results td {
  border:1px solid #ddd;
  padding:10px;
  text-align:left;
  font-size:0.9rem;
}
#results th {
  background:#165a9e;
  color:#fff;
  text-transform:capitalize;
}
#results tr:nth-child(even) { background:#f3f7fb; }
#results tr:hover { background:#eaf2fb; }

/* Floating voice search button */
.voice-float {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background: #165a9e;
  border: none;
  border-radius: 50%;
  width: 55px;
  height: 55px;
  font-size: 1.4rem;
  color: #fff;
  cursor: pointer;
  box-shadow: 0 4px 8px rgba(0,0,0,0.25);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}
.voice-float:hover { background: #165a9e; }
.voice-float.listening {
  background: #e76f51;
  animation: pulse 1s infinite;
}
@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(231,111,81, 0.7); }
  70% { box-shadow: 0 0 0 12px rgba(231,111,81, 0); }
  100% { box-shadow: 0 0 0 0 rgba(231,111,81, 0); }
}

/* Voice status tooltip */
.voice-status {
  position: fixed;
  bottom: 85px;
  right: 25px;
  background: rgba(22, 90, 158, 0.9);
  color: #fff;
  padding: 6px 12px;
  border-radius: 12px;
  font-size: 0.9rem;
  display: none;
  z-index: 1000;
}
.voice-status.active { display: block; }

/* Mobile adjustments */
@media(max-width:768px){
  .burger { display:block; }
  .nav-links {
    display:none;
    flex-direction:column;
    width:100%;
    gap:10px;
    margin-top:10px;
  }
  .mims-container{height: 225px;}
  .mims-container .strip{height: 3,6px;}
  .nav-links.show { display:flex; }
  .dropdown-row { flex-direction:column; align-items:stretch; }
  .dropdown { width:100%; }
  h1 { font-size:1.4rem; }
  button#searchBtn { width:100%; }
}
</style>
</head>
<body>

<div class="navbar">
  <a class="logo" href="index.php"><h2><strong>GD</strong> Generics Dictionary</h2></a>
  
  <!-- Burger button -->
  <div class="burger" id="burger">☰</div>

  <!-- Nav links -->
  <div class="nav-links" id="navLinks">
    <a href="manufacturerlist.php">Manufacturer List</a>
    <a href="howto.php">How To</a>
    <a href="contact.php">Contact</a>
  </div>
</div>

<div class="container">

  <!-- MIMS Strip -->
  <section class="mims-section">
    <div class="mims-container" id="mims-strip-container"></div>
  </section>

  <h1>Search Medicines</h1>

  <!-- Dropdowns -->
  <div class="dropdown-row">
    <div class="dropdown" id="activeDropdown">
      <div class="selected">Select Active Ingredient <span class="arrow"></span></div>
      <div class="options"></div>
      <div class="error-msg" id="activeError"></div>
    </div>
    <div class="dropdown" id="manufacturerDropdown">
      <div class="selected">Select Manufacturer <span class="arrow"></span></div>
      <div class="options"></div>
      <div class="error-msg" id="manufacturerError"></div>
    </div>
    <div class="dropdown" id="brandDropdown">
      <div class="selected">Select Brand <span class="arrow"></span></div>
      <div class="options"></div>
      <div class="error-msg" id="brandError"></div>
    </div>
  </div>

  <button id="searchBtn">Search</button>
</div>


<!-- Floating voice search -->
<button id="voiceBtn" class="voice-float">🎤</button>
<div id="voiceStatus" class="voice-status"></div>

<!-- Modal -->
<div id="resultsModal" class="modal">
  <div class="modal-content">
    <button id="modalCloseBtn" class="modal-close-btn">&times;</button>
    <h2 style="text-align:center; color:#165a9e; margin-bottom:15px;">Search Results</h2>
    <div id="results"></div>
  </div>
</div>

<script>
// Burger toggle
document.getElementById("burger").addEventListener("click", () => {
  document.getElementById("navLinks").classList.toggle("show");
});

// Dropdown functions with error clearing
function initDropdown(dropdown, onChange) {
  const selected = dropdown.querySelector(".selected");
  const options = dropdown.querySelector(".options");
  const errorDiv = dropdown.querySelector(".error-msg");

  selected.addEventListener("click", () => dropdown.classList.toggle("active"));

  options.addEventListener("click", e => {
    if (e.target.tagName === "DIV") {
      selected.firstChild.textContent = e.target.textContent;
      dropdown.classList.remove("active");
      if (errorDiv) errorDiv.textContent = ""; // Clear error on selection
      if (onChange) onChange(e.target.textContent);
    }
  });
}

// Load options via fetch
async function loadOptions(type, params = {}, targetDropdown) {
  const query = new URLSearchParams(params).toString();
  const res = await fetch("filter.php?type=" + type + "&" + query);
  const data = await res.json();
  const optionsDiv = targetDropdown.querySelector(".options");
  optionsDiv.innerHTML = "";
  data.forEach(item => {
    const div = document.createElement("div");
    div.textContent = item;
    optionsDiv.appendChild(div);
  });
}

// Initialize dropdowns
const activeDropdown = document.getElementById("activeDropdown");
const manufacturerDropdown = document.getElementById("manufacturerDropdown");
const brandDropdown = document.getElementById("brandDropdown");

initDropdown(activeDropdown, val => {
  loadOptions("manufacturer", { active: val }, manufacturerDropdown);
  brandDropdown.querySelector(".options").innerHTML = "";
  brandDropdown.querySelector(".selected").firstChild.textContent = "Select Brand";
});

initDropdown(manufacturerDropdown, val => {
  const active = activeDropdown.querySelector(".selected").textContent.replace("Select Active Ingredient", "").trim();
  loadOptions("brand", { active: active, manufacturer: val }, brandDropdown);
});

initDropdown(brandDropdown);
loadOptions("active", {}, activeDropdown);

// Modal
const modal = document.getElementById("resultsModal");
function closeModal() {
  modal.style.display = "none";
  resetDropdowns();
}
document.getElementById("modalCloseBtn").onclick = closeModal;
window.onclick = e => { if (e.target === modal) closeModal(); };

// Render search results
function renderResults(data) {
  const resultsDiv = document.getElementById("results");
  resultsDiv.innerHTML = "";
  if (!data.rows || data.rows.length === 0) {
    resultsDiv.innerHTML = "<p style='text-align:center; color:#555;'>No results found</p>";
    return;
  }

  const mrpIndex = data.header.findIndex(h => h.toLowerCase() === "mrp incl");
  const lastIndex = mrpIndex !== -1 ? mrpIndex : data.header.length - 1;

  const table = document.createElement("table");
  const thead = document.createElement("thead");
  const tr = document.createElement("tr");
  for (let i = 0; i <= lastIndex; i++) {
    const th = document.createElement("th");
    th.textContent = data.header[i];
    tr.appendChild(th);
  }
  thead.appendChild(tr);
  table.appendChild(thead);

  const tbody = document.createElement("tbody");
  data.rows.forEach(row => {
    const tr = document.createElement("tr");
    for (let i = 0; i <= lastIndex; i++) {
      const td = document.createElement("td");
      td.textContent = row[i];
      tr.appendChild(td);
    }
    tbody.appendChild(tr);
  });
  table.appendChild(tbody);
  resultsDiv.appendChild(table);
}

// Reset dropdowns
function resetDropdowns() {
  activeDropdown.querySelector(".selected").firstChild.textContent = "Select Active Ingredient";
  manufacturerDropdown.querySelector(".selected").firstChild.textContent = "Select Manufacturer";
  brandDropdown.querySelector(".selected").firstChild.textContent = "Select Brand";

  manufacturerDropdown.querySelector(".options").innerHTML = "";
  brandDropdown.querySelector(".options").innerHTML = "";

  // Clear error messages
  document.getElementById("activeError").textContent = "";
  document.getElementById("manufacturerError").textContent = "";
  document.getElementById("brandError").textContent = "";

  loadOptions("active", {}, activeDropdown);
}

// Search with validation
document.getElementById("searchBtn").addEventListener("click", async () => {
  const active = activeDropdown.querySelector(".selected").textContent.replace("Select Active Ingredient", "").trim();
  const manufacturer = manufacturerDropdown.querySelector(".selected").textContent.replace("Select Manufacturer", "").trim();
  const brand = brandDropdown.querySelector(".selected").textContent.replace("Select Brand", "").trim();

  let isValid = true;

  // Clear previous errors
  document.getElementById("activeError").textContent = "";
  document.getElementById("manufacturerError").textContent = "";
  document.getElementById("brandError").textContent = "";

  if (!active) {
    document.getElementById("activeError").textContent = "Please select an Active Ingredient";
    isValid = false;
  }
  if (!manufacturer) {
    document.getElementById("manufacturerError").textContent = "Please select a Manufacturer";
    isValid = false;
  }
  if (!brand) {
    document.getElementById("brandError").textContent = "Please select a Brand";
    isValid = false;
  }

  if (!isValid) return;

  const params = new URLSearchParams({ active, manufacturer, brand }).toString();
  const res = await fetch("filter.php?type=search&" + params);
  const data = await res.json();
  renderResults(data);
  modal.style.display = "block";
});

// Voice recognition
const voiceBtn = document.getElementById("voiceBtn");
const voiceStatus = document.getElementById("voiceStatus");
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

// Utility: stop any ongoing speech
function stopSpeaking() {
  if (window.speechSynthesis.speaking) {
    window.speechSynthesis.cancel();
    voiceStatus.textContent = "🛑 Voice stopped";
    setTimeout(() => { voiceStatus.textContent = ""; }, 1500);
  }
}

if (SpeechRecognition) {
  const recognition = new SpeechRecognition();
  recognition.lang = "en-US";
  recognition.interimResults = false;
  recognition.maxAlternatives = 1;

  voiceBtn.addEventListener("click", () => {
    if (window.speechSynthesis.speaking) {
      stopSpeaking(); // interrupt speech if already speaking
      return;
    }

    voiceBtn.disabled = true;
    voiceStatus.textContent = "🎙️ Speaking...";

    const greeting = new SpeechSynthesisUtterance("Hello, Welcome to the Mims Generic Dictionary. How can I assist you?");
    greeting.lang = "en-US";

    greeting.onend = () => {
      voiceStatus.textContent = "🎙️ Listening... please speak";
      voiceBtn.classList.add("listening");
      recognition.start();
      voiceBtn.disabled = false;
    };

    window.speechSynthesis.speak(greeting);
  });

  recognition.onresult = async (event) => {
    const transcript = event.results[0][0].transcript;
    voiceStatus.textContent = "✅ You said: " + transcript;
    voiceBtn.classList.remove("listening");

    const res = await fetch("filter.php?type=search&voice=" + encodeURIComponent(transcript));
    const data = await res.json();
    renderResults(data);
    modal.style.display = "block";
    setTimeout(() => { voiceStatus.textContent = ""; }, 2000);

    // 🔇 Do NOT speak results anymore
  };

  recognition.onerror = event => {
    voiceStatus.textContent = "❌ Error: " + event.error;
    voiceBtn.classList.remove("listening");
    voiceBtn.disabled = false;
  };

  recognition.onend = () => { voiceBtn.classList.remove("listening"); };
} else {
  voiceBtn.style.display = "none";
  voiceStatus.textContent = "❌ Speech recognition not supported in this browser.";
}

// MIMS Strip
const container = document.getElementById("mims-strip-container");
const stripHeight = 4;
const totalStrips = 50;
const imgSrc = "mims_logo3.png";

for (let i = 0; i < totalStrips; i++) {
  const strip = document.createElement("div");
  strip.className = "strip";
  strip.style.top = `${i * stripHeight}px`;
  strip.style.animationDelay = `${i * 0.04}s`;
  const img = document.createElement("img");
  img.src = imgSrc;
  img.style.transform = `translateY(-${i * stripHeight}px)`;
  strip.appendChild(img);
  container.appendChild(strip);
}
</script>

</body>
</html>
