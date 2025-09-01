<div class="grid lg:grid-cols-3 gap-6">

  <!-- Register New Artifact Form -->
  <div class="lg:col-span-2 bg-white shadow rounded-2xl p-6">
    <h2 class="text-xl font-semibold mb-4">Register Artifact (Logbook)</h2>
    <p class="text-sm text-slate-600 mb-4">
      All artifacts must be registered here before they can be displayed in the museum.
    </p>

    <form id="artifactForm" class="grid md:grid-cols-2 gap-4">
      <input type="text" placeholder="Collection Number" id="collectionNo" class="border rounded-lg px-3 py-2" required>
      <input type="text" placeholder="Accession Number" id="accessionNo" class="border rounded-lg px-3 py-2" required>

      <input type="date" id="collectionDate" class="border rounded-lg px-3 py-2" required>
      <input type="text" placeholder="Contributor Name" id="contributor" class="border rounded-lg px-3 py-2">

      <input type="text" placeholder="Object Type (Weapon, Document...)" id="objectType" class="border rounded-lg px-3 py-2" required>
      <input type="text" placeholder="Object Head / Title" id="objectHead" class="border rounded-lg px-3 py-2">

      <input type="text" placeholder="Measurement (cm)" id="measurement" class="border rounded-lg px-3 py-2">
      <input type="text" placeholder="Gallery Number" id="galleryNo" class="border rounded-lg px-3 py-2">

      <input type="text" placeholder="Found Place" id="foundPlace" class="border rounded-lg px-3 py-2">
      <input type="text" placeholder="Experiment Formula" id="formula" class="border rounded-lg px-3 py-2">

      <textarea placeholder="Significance Comment" id="significance" class="border rounded-lg px-3 py-2 md:col-span-2"></textarea>
      <textarea placeholder="Correction / Notes" id="correction" class="border rounded-lg px-3 py-2 md:col-span-2"></textarea>

      <input type="url" placeholder="Artifact Image URL" id="artifactImage" class="border rounded-lg px-3 py-2 md:col-span-2">

      <div class="md:col-span-2 flex justify-end">
        <button type="submit" class="bg-slate-900 text-white px-6 py-2 rounded-xl">Register</button>
      </div>
    </form>
  </div>

  <!-- Pending Artifacts -->
  <div class="bg-white shadow rounded-2xl p-6">
    <h2 class="text-lg font-semibold mb-4">Pending Artifacts (Not Displayed Yet)</h2>
    <ul id="pendingList" class="space-y-3 text-sm text-slate-600">
      <li>No artifacts yet.</li>
    </ul>
  </div>
</div>

<!-- Script -->
<script>
function loadPending() {
  let artifacts = JSON.parse(localStorage.getItem("artifacts") || "[]");
  let pending = artifacts.filter(a => a.status === "registered");

  let list = document.getElementById("pendingList");
  list.innerHTML = "";

  if (pending.length === 0) {
    list.innerHTML = "<li>No artifacts yet.</li>";
  } else {
    pending.forEach(a => {
      let li = document.createElement("li");
      li.className = "border rounded-lg p-3";
      li.innerHTML = `<strong>${a.objectHead || a.objectType}</strong> 
        <div class="text-xs text-slate-500">Collection No: ${a.collectionNo}</div>
        <div class="text-xs text-slate-500">Accession No: ${a.accessionNo}</div>
        <div class="text-xs text-slate-500">Contributor: ${a.contributor || '-'}</div>
        <div class="text-xs text-slate-500">Registered: ${a.dateRegistered}</div>`;
      list.appendChild(li);
    });
  }
}

document.getElementById("artifactForm").addEventListener("submit", function(e) {
  e.preventDefault();

  let artifacts = JSON.parse(localStorage.getItem("artifacts") || "[]");

  let newArtifact = {
    id: Date.now(),
    collectionNo: document.getElementById("collectionNo").value,
    accessionNo: document.getElementById("accessionNo").value,
    collectionDate: document.getElementById("collectionDate").value,
    contributor: document.getElementById("contributor").value,
    objectType: document.getElementById("objectType").value,
    objectHead: document.getElementById("objectHead").value,
    measurement: document.getElementById("measurement").value,
    galleryNo: document.getElementById("galleryNo").value,
    foundPlace: document.getElementById("foundPlace").value,
    formula: document.getElementById("formula").value,
    significance: document.getElementById("significance").value,
    correction: document.getElementById("correction").value,
    image: document.getElementById("artifactImage").value,
    status: "registered",
    dateRegistered: new Date().toLocaleString()
  };

  artifacts.push(newArtifact);
  localStorage.setItem("artifacts", JSON.stringify(artifacts));

  // Save activity
  let activity = JSON.parse(localStorage.getItem("activity") || "[]");
  activity.push({ type: "Registered", note: `Added ${newArtifact.objectHead || newArtifact.objectType}`, time: new Date().toLocaleString() });
  localStorage.setItem("activity", JSON.stringify(activity));

  alert("Artifact Registered Successfully!");
  document.getElementById("artifactForm").reset();
  loadPending();
});

loadPending();
</script>

<!-- Footer -->
<footer class="bg-white border-t py-4 mt-6 text-center text-sm text-slate-500">
  © All Rights Reserved by Jawhar Galib Milkan
</footer>
