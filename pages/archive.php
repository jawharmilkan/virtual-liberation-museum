<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Virtual Liberation Museum</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="space-y-6">

  <!-- Search & Filters -->
  <div class="bg-white shadow rounded-2xl p-5">
    <h2 class="text-lg font-semibold mb-3">Artifact Archive</h2>
    <div class="flex flex-wrap gap-3 items-center">
      <input type="text" id="searchInput" placeholder="Search by title, type, contributor..." class="border rounded-lg px-3 py-2 flex-1">
      
      <select id="filterStatus" class="border rounded-lg px-3 py-2">
        <option value="">Status: All</option>
        <option value="registered">Registered</option>
        <option value="displayed">Displayed</option>
      </select>

      <select id="filterType" class="border rounded-lg px-3 py-2">
        <option value="">Type: All</option>
        <option value="Weapon">Weapon</option>
        <option value="Document">Document</option>
        <option value="Communication">Communication</option>
        <option value="Clothing">Clothing</option>
        <option value="Other">Other</option>
      </select>

      <button onclick="resetFilters()" class="bg-slate-200 px-4 py-2 rounded-lg">Reset</button>
    </div>
  </div>

  <!-- Artifact List -->
  <div id="artifactList" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>
</div>

<script>
// 🌟 DEMO ARTIFACTS — overwrite every time
function seedDemoArtifacts() {
  let artifacts = [
    {
      id: Date.now() + 1,
      collectionNo: "C-001",
      accessionNo: "A-101",
      collectionDate: "1971-03-25",
      contributor: "Dhaka University",
      objectType: "Document",
      objectHead: "Proclamation of Independence",
      measurement: "A4 Paper",
      galleryNo: "Gallery A",
      foundPlace: "Mujibnagar",
      significance: "The historic declaration of independence of Bangladesh.",
      image: "public/images/proclamation.jpg",   // ✅ fixed path
      status: "displayed",
      roomId: "demoRoom1",
      dateRegistered: new Date().toLocaleString(),
      dateDisplayed: new Date().toLocaleString()
    },
    {
      id: Date.now() + 2,
      collectionNo: "C-002",
      accessionNo: "A-102",
      collectionDate: "1971-04-10",
      contributor: "Freedom Fighters",
      objectType: "Weapon",
      objectHead: "Type-56 Rifle",
      measurement: "88cm",
      galleryNo: "Gallery B",
      foundPlace: "Sylhet",
      significance: "Rifle captured and used by Mukti Bahini during the Liberation War.",
      image: "public/images/rifle.jpg",   // 👈 put rifle.jpg here later
      status: "registered",
      dateRegistered: new Date().toLocaleString()
    },
    {
      id: Date.now() + 3,
      collectionNo: "C-003",
      accessionNo: "A-103",
      collectionDate: "1971-06-15",
      contributor: "Radio Station",
      objectType: "Communication",
      objectHead: "Swadhin Bangla Betar Kendra Radio",
      measurement: "35x20cm",
      galleryNo: "Gallery C",
      foundPlace: "Chittagong Hill Tracts",
      significance: "Radio used for broadcasting patriotic songs and war updates.",
      image: "public/images/radio.jpg",   // 👈 put radio.jpg here later
      status: "displayed",
      roomId: "demoRoom2",
      dateRegistered: new Date().toLocaleString(),
      dateDisplayed: new Date().toLocaleString()
    }
  ];

  localStorage.setItem("artifacts", JSON.stringify(artifacts));

  let rooms = [
    { id: "demoRoom1", name: "Gallery A – Documents", floor: "1", section: "East Wing" },
    { id: "demoRoom2", name: "Gallery B – Weapons & Equipment", floor: "2", section: "North Wing" }
  ];
  localStorage.setItem("rooms", JSON.stringify(rooms));
}

// Load Archive
function loadArchive() {
  let artifacts = JSON.parse(localStorage.getItem("artifacts") || "[]");
  let search = document.getElementById("searchInput").value.toLowerCase();
  let statusFilter = document.getElementById("filterStatus").value;
  let typeFilter = document.getElementById("filterType").value;
  let rooms = JSON.parse(localStorage.getItem("rooms") || "[]");

  let container = document.getElementById("artifactList");
  container.innerHTML = "";

  let filtered = artifacts.filter(a => {
    let matchesSearch = !search || (a.objectHead + " " + a.objectType + " " + a.contributor).toLowerCase().includes(search);
    let matchesStatus = !statusFilter || a.status === statusFilter;
    let matchesType = !typeFilter || a.objectType === typeFilter;
    return matchesSearch && matchesStatus && matchesType;
  });

  if (filtered.length === 0) {
    container.innerHTML = "<div class='text-slate-500 col-span-full'>No artifacts found.</div>";
    return;
  }

  filtered.forEach(a => {
    let card = document.createElement("div");
    card.className = "bg-white shadow rounded-2xl overflow-hidden border";

    card.innerHTML = `
      <div class="aspect-video bg-slate-100">
        <img src="${a.image}" class="w-full h-full object-cover">
      </div>
      <div class="p-4">
        <h3 class="font-semibold">${a.objectHead || a.objectType}</h3>
        <p class="text-xs text-slate-500">Collection: ${a.collectionNo} | Accession: ${a.accessionNo}</p>
        <p class="text-sm mt-1 text-slate-600">${a.significance || "No description"}</p>
        <p class="text-xs mt-1 text-slate-500">Status: <span class="font-medium">${a.status}</span></p>
        <p class="text-xs text-slate-500">Contributor: ${a.contributor || "-"}</p>
        <p class="text-xs text-slate-500">Gallery: ${a.galleryNo || "-"}</p>
        <p class="text-xs text-slate-500">Found at: ${a.foundPlace || "-"}</p>
        <div class="mt-3 flex gap-2">
          ${a.status === "registered" ? `
            <select id="roomSelect-${a.id}" class="border rounded-lg px-2 py-1 flex-1">
              <option value="">Assign to Room</option>
              ${rooms.map(r => `<option value="${r.id}">${r.name}</option>`).join("")}
            </select>
            <button onclick="assignRoom(${a.id})" class="bg-slate-900 text-white px-3 py-1 rounded-lg text-sm">Assign</button>
          ` : `<span class="text-xs text-green-600">Displayed in: ${getRoomName(a.roomId)}</span>`}
        </div>
      </div>
    `;

    container.appendChild(card);
  });
}

function getRoomName(id) {
  let rooms = JSON.parse(localStorage.getItem("rooms") || "[]");
  let r = rooms.find(r => r.id == id);
  return r ? r.name : "Unknown";
}

function assignRoom(id) {
  let artifacts = JSON.parse(localStorage.getItem("artifacts") || "[]");
  let rooms = JSON.parse(localStorage.getItem("rooms") || "[]");
  let select = document.getElementById("roomSelect-" + id);
  let roomId = select.value;

  if (!roomId) {
    alert("Please select a room first!");
    return;
  }

  artifacts = artifacts.map(a => {
    if (a.id == id) {
      a.status = "displayed";
      a.roomId = roomId;
      a.dateDisplayed = new Date().toLocaleString();
    }
    return a;
  });

  localStorage.setItem("artifacts", JSON.stringify(artifacts));

  let activity = JSON.parse(localStorage.getItem("activity") || "[]");
  let room = rooms.find(r => r.id == roomId);
  activity.push({ type: "Displayed", note: `Assigned to room ${room ? room.name : roomId}`, time: new Date().toLocaleString() });
  localStorage.setItem("activity", JSON.stringify(activity));

  alert("Artifact assigned to room!");
  loadArchive();
}

function resetFilters() {
  document.getElementById("searchInput").value = "";
  document.getElementById("filterStatus").value = "";
  document.getElementById("filterType").value = "";
  loadArchive();
}

// Seed demo + load
seedDemoArtifacts();
loadArchive();

// Add event listeners
document.getElementById("searchInput").addEventListener("input", loadArchive);
document.getElementById("filterStatus").addEventListener("change", loadArchive);
document.getElementById("filterType").addEventListener("change", loadArchive);
</script>

<!-- Footer -->
<footer class="bg-white border-t py-4 mt-6 text-center text-sm text-slate-500">
  © All Rights Reserved by Jawhar Galib Milkan
</footer>

</body>
</html>
