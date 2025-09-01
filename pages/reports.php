<div class="space-y-6">

  <!-- Report Controls -->
  <div class="bg-white shadow rounded-2xl p-6">
    <h2 class="text-xl font-semibold mb-4">Artifact Reports</h2>
    <div class="flex flex-wrap gap-3 items-center">
      <input type="text" id="reportSearch" placeholder="Search by title, type, contributor..." class="border rounded-lg px-3 py-2 flex-1">
      <select id="reportType" class="border rounded-lg px-3 py-2">
        <option value="">Filter by Type</option>
        <option value="Weapon">Weapon</option>
        <option value="Document">Document</option>
        <option value="Communication">Communication</option>
        <option value="Clothing">Clothing</option>
        <option value="Other">Other</option>
      </select>
      <select id="reportStatus" class="border rounded-lg px-3 py-2">
        <option value="">Filter by Status</option>
        <option value="registered">Registered</option>
        <option value="displayed">Displayed</option>
      </select>
      <button onclick="resetReports()" class="bg-slate-200 px-4 py-2 rounded-lg">Reset</button>
    </div>
  </div>

  <!-- Report Table -->
  <div class="bg-white shadow rounded-2xl p-6 overflow-x-auto">
    <table class="w-full text-sm border" id="reportTable">
      <thead class="bg-slate-100 text-left">
        <tr>
          <th class="border px-3 py-2">Collection No</th>
          <th class="border px-3 py-2">Accession No</th>
          <th class="border px-3 py-2">Title</th>
          <th class="border px-3 py-2">Type</th>
          <th class="border px-3 py-2">Contributor</th>
          <th class="border px-3 py-2">Status</th>
          <th class="border px-3 py-2">Room</th>
          <th class="border px-3 py-2">Registered</th>
        </tr>
      </thead>
      <tbody id="reportBody"></tbody>
    </table>
  </div>

  <!-- Export Buttons -->
  <div class="flex gap-3">
    <button onclick="printReport()" class="bg-slate-900 text-white px-4 py-2 rounded-lg">Print Report</button>
    <button onclick="downloadCSV()" class="bg-green-600 text-white px-4 py-2 rounded-lg">Download CSV</button>
  </div>
</div>

<script>
function loadReports() {
  let artifacts = JSON.parse(localStorage.getItem("artifacts") || "[]");
  let rooms = JSON.parse(localStorage.getItem("rooms") || "[]");

  let search = document.getElementById("reportSearch").value.toLowerCase();
  let typeFilter = document.getElementById("reportType").value;
  let statusFilter = document.getElementById("reportStatus").value;

  let body = document.getElementById("reportBody");
  body.innerHTML = "";

  let filtered = artifacts.filter(a => {
    let matchSearch = !search || (a.objectHead + " " + a.objectType + " " + a.contributor).toLowerCase().includes(search);
    let matchType = !typeFilter || a.objectType === typeFilter;
    let matchStatus = !statusFilter || a.status === statusFilter;
    return matchSearch && matchType && matchStatus;
  });

  if (filtered.length === 0) {
    body.innerHTML = `<tr><td colspan="8" class="text-center text-slate-500 py-4">No records found.</td></tr>`;
    return;
  }

  filtered.forEach(a => {
    let row = document.createElement("tr");
    row.innerHTML = `
      <td class="border px-3 py-2">${a.collectionNo}</td>
      <td class="border px-3 py-2">${a.accessionNo}</td>
      <td class="border px-3 py-2">${a.objectHead || a.objectType}</td>
      <td class="border px-3 py-2">${a.objectType}</td>
      <td class="border px-3 py-2">${a.contributor || "-"}</td>
      <td class="border px-3 py-2">${a.status}</td>
      <td class="border px-3 py-2">${a.roomId ? getRoomName(a.roomId, rooms) : "-"}</td>
      <td class="border px-3 py-2">${a.dateRegistered}</td>
    `;
    body.appendChild(row);
  });
}

function getRoomName(id, rooms) {
  let r = rooms.find(r => r.id == id);
  return r ? r.name : "Unknown";
}

function resetReports() {
  document.getElementById("reportSearch").value = "";
  document.getElementById("reportType").value = "";
  document.getElementById("reportStatus").value = "";
  loadReports();
}

// Print Report
function printReport() {
  let content = document.getElementById("reportTable").outerHTML;
  let win = window.open("", "", "width=900,height=700");
  win.document.write("<html><head><title>Artifact Report</title>");
  win.document.write("<style>table{width:100%;border-collapse:collapse}th,td{border:1px solid #ccc;padding:8px}</style>");
  win.document.write("</head><body>");
  win.document.write("<h2>Virtual Liberation Museum – Artifact Report</h2>");
  win.document.write(content);
  win.document.write("</body></html>");
  win.document.close();
  win.print();
}

// Download CSV
function downloadCSV() {
  let artifacts = JSON.parse(localStorage.getItem("artifacts") || "[]");
  let csv = "Collection No,Accession No,Title,Type,Contributor,Status,Room,Registered\\n";
  let rooms = JSON.parse(localStorage.getItem("rooms") || "[]");

  artifacts.forEach(a => {
    let row = [
      a.collectionNo, a.accessionNo, a.objectHead || a.objectType, a.objectType,
      a.contributor || "-", a.status, a.roomId ? getRoomName(a.roomId, rooms) : "-", a.dateRegistered
    ].map(v => `"${v}"`).join(",");
    csv += row + "\\n";
  });

  let blob = new Blob([csv], { type: "text/csv" });
  let url = URL.createObjectURL(blob);
  let a = document.createElement("a");
  a.href = url;
  a.download = "artifact_report.csv";
  a.click();
  URL.revokeObjectURL(url);
}

// Initial load
loadReports();
document.getElementById("reportSearch").addEventListener("input", loadReports);
document.getElementById("reportType").addEventListener("change", loadReports);
document.getElementById("reportStatus").addEventListener("change", loadReports);
</script>

<!-- Footer -->
<footer class="bg-white border-t py-4 mt-6 text-center text-sm text-slate-500">
  © All Rights Reserved by Jawhar Galib Milkan
</footer>
