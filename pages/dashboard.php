<div class="space-y-6">

  <!-- Hero Banner with Museum Background -->
  <div id="dashboardHero" class="rounded-2xl p-6 text-white relative overflow-hidden"
       style="background-image: url('public/images/museum.jpg'); background-size: cover; background-position: center; height: 300px;">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10">
      <h1 class="text-2xl font-semibold">Welcome to the Digital Liberation Museum Bangladesh</h1>
      <p class="text-sm text-slate-200 mt-2">
        Track artifacts, manage rooms, users, and monitor activity – all in one place.
      </p>
      <div class="mt-3 flex flex-wrap gap-2">
        <span class="bg-white/20 px-3 py-1 rounded-xl text-xs">#ArchiveSystem</span>
        <span class="bg-white/20 px-3 py-1 rounded-xl text-xs">#LogbookFirst</span>
        <span class="bg-white/20 px-3 py-1 rounded-xl text-xs">#RoomAssignment</span>
        <span class="bg-white/20 px-3 py-1 rounded-xl text-xs">#UserControl</span>
      </div>

      <!-- Ticket Button -->
      <div class="mt-5">
        <a href="#ticketSection" 
           class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-medium shadow-lg">
          🎟 Buy Physical Entry Ticket
        </a>
      </div>
    </div>
  </div>

  <!-- Stats Cards -->
  <div class="grid md:grid-cols-5 gap-5">
    <div class="rounded-2xl bg-white shadow p-5 text-center">
      <div class="text-3xl font-bold" id="totalArtifacts">0</div>
      <div class="text-sm text-slate-600">Total Artifacts</div>
    </div>

    <div class="rounded-2xl bg-white shadow p-5 text-center">
      <div class="text-3xl font-bold" id="registeredArtifacts">0</div>
      <div class="text-sm text-slate-600">Registered</div>
    </div>

    <div class="rounded-2xl bg-white shadow p-5 text-center">
      <div class="text-3xl font-bold" id="displayedArtifacts">0</div>
      <div class="text-sm text-slate-600">Displayed</div>
    </div>

    <div class="rounded-2xl bg-white shadow p-5 text-center">
      <div class="text-3xl font-bold" id="totalRooms">0</div>
      <div class="text-sm text-slate-600">Rooms</div>
    </div>

    <div class="rounded-2xl bg-white shadow p-5 text-center">
      <div class="text-3xl font-bold" id="totalUsers">0</div>
      <div class="text-sm text-slate-600">Users</div>
    </div>
  </div>

  <!-- Ticket Section -->
  <div id="ticketSection" class="bg-white shadow rounded-2xl p-6">
    <h2 class="text-xl font-semibold mb-3">🎟 Physical Entry Tickets</h2>
    <p class="text-slate-600 mb-4">Book your tickets for visiting the Liberation War Museum physically.</p>

    <form class="space-y-4">
      <div>
        <label class="block text-sm font-medium">Full Name</label>
        <input type="text" class="w-full border rounded-lg px-3 py-2" placeholder="Enter your name">
      </div>
      <div>
        <label class="block text-sm font-medium">Email</label>
        <input type="email" class="w-full border rounded-lg px-3 py-2" placeholder="Enter your email">
      </div>
      <div>
        <label class="block text-sm font-medium">Number of Tickets</label>
        <input type="number" class="w-full border rounded-lg px-3 py-2" min="1" max="10" value="1">
      </div>
      <div>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
          Confirm Booking
        </button>
      </div>
    </form>
  </div>

  <!-- Activity + Latest Data -->
  <div class="grid lg:grid-cols-3 gap-6">

    <!-- Recent Activity -->
    <div class="bg-white shadow rounded-2xl p-5 lg:col-span-2">
      <h2 class="text-lg font-semibold mb-3">Recent Activity</h2>
      <ul id="recentActivity" class="space-y-2 text-sm text-slate-600">
        <li>No activity yet.</li>
      </ul>
    </div>

    <!-- Latest Data -->
    <div class="space-y-4">

      <div class="bg-white shadow rounded-2xl p-4">
        <h3 class="font-semibold mb-2">Latest Artifacts</h3>
        <ul id="latestArtifacts" class="text-sm text-slate-600 space-y-1"></ul>
      </div>

      <div class="bg-white shadow rounded-2xl p-4">
        <h3 class="font-semibold mb-2">Latest Rooms</h3>
        <ul id="latestRooms" class="text-sm text-slate-600 space-y-1"></ul>
      </div>

      <div class="bg-white shadow rounded-2xl p-4">
        <h3 class="font-semibold mb-2">Latest Users</h3>
        <ul id="latestUsers" class="text-sm text-slate-600 space-y-1"></ul>
      </div>

    </div>
  </div>
</div>

<script>
// Load from localStorage
function loadDashboard() {
  let artifacts = JSON.parse(localStorage.getItem("artifacts") || "[]");
  let rooms = JSON.parse(localStorage.getItem("rooms") || "[]");
  let users = JSON.parse(localStorage.getItem("users") || "[]");
  let activity = JSON.parse(localStorage.getItem("activity") || "[]");

  // Stats
  document.getElementById("totalArtifacts").textContent = artifacts.length;
  document.getElementById("registeredArtifacts").textContent = artifacts.filter(a => a.status === "registered").length;
  document.getElementById("displayedArtifacts").textContent = artifacts.filter(a => a.status === "displayed").length;
  document.getElementById("totalRooms").textContent = rooms.length;
  document.getElementById("totalUsers").textContent = users.length;

  // Recent Activity
  let list = document.getElementById("recentActivity");
  list.innerHTML = "";
  if (activity.length === 0) {
    list.innerHTML = "<li>No activity yet.</li>";
  } else {
    activity.slice().reverse().slice(0, 6).forEach(act => {
      let li = document.createElement("li");
      li.innerHTML = `<span class="font-medium">${act.type}</span> → ${act.note} 
                      <span class="text-xs text-slate-400">(${act.time})</span>`;
      list.appendChild(li);
    });
  }

  // Latest Artifacts
  let latestArtifacts = document.getElementById("latestArtifacts");
  latestArtifacts.innerHTML = artifacts.length ? "" : "<li>No artifacts yet.</li>";
  artifacts.slice().reverse().slice(0, 3).forEach(a => {
    let li = document.createElement("li");
    li.textContent = `${a.objectHead || a.objectType} (${a.status})`;
    latestArtifacts.appendChild(li);
  });

  // Latest Rooms
  let latestRooms = document.getElementById("latestRooms");
  latestRooms.innerHTML = rooms.length ? "" : "<li>No rooms yet.</li>";
  rooms.slice().reverse().slice(0, 3).forEach(r => {
    let li = document.createElement("li");
    li.textContent = `${r.name} (Floor ${r.floor || "-"})`;
    latestRooms.appendChild(li);
  });

  // Latest Users
  let latestUsers = document.getElementById("latestUsers");
  latestUsers.innerHTML = users.length ? "" : "<li>No users yet.</li>";
  users.slice().reverse().slice(0, 3).forEach(u => {
    let li = document.createElement("li");
    li.textContent = `${u.name} – ${u.role}`;
    latestUsers.appendChild(li);
  });
}

// Run when page loads
loadDashboard();
</script>

<!-- Footer -->
<footer class="bg-white border-t py-4 mt-6 text-center text-sm text-slate-500">
  © All Rights Reserved by Jawhar Galib Milkan
</footer>
