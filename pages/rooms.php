<div class="grid lg:grid-cols-3 gap-6">

  <!-- Rooms List -->
  <div class="lg:col-span-2 bg-white shadow rounded-2xl p-6">
    <h2 class="text-xl font-semibold mb-4">Museum Rooms & Galleries</h2>
    <ul id="roomList" class="grid sm:grid-cols-2 gap-4 text-sm text-slate-700">
      <li>No rooms created yet.</li>
    </ul>
  </div>

  <!-- Add Room Form -->
  <div class="bg-white shadow rounded-2xl p-6">
    <h2 class="text-lg font-semibold mb-4">Add New Room</h2>
    <form id="roomForm" class="grid gap-3">
      <input type="text" id="roomName" placeholder="Room / Gallery Name" class="border rounded-lg px-3 py-2" required>
      <input type="text" id="roomFloor" placeholder="Floor (e.g., 1)" class="border rounded-lg px-3 py-2">
      <input type="text" id="roomSection" placeholder="Section (e.g., East Wing)" class="border rounded-lg px-3 py-2">
      <input type="text" id="roomNote" placeholder="Note / Description" class="border rounded-lg px-3 py-2">
      <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded-lg">Add Room</button>
    </form>
  </div>
</div>

<script>
// Load Rooms
function loadRooms() {
  let rooms = JSON.parse(localStorage.getItem("rooms") || "[]");
  let list = document.getElementById("roomList");
  list.innerHTML = "";

  if (rooms.length === 0) {
    list.innerHTML = "<li>No rooms created yet.</li>";
    return;
  }

  rooms.forEach(r => {
    let li = document.createElement("li");
    li.className = "border rounded-xl p-4 bg-slate-50";
    li.innerHTML = `
      <div class="font-semibold">${r.name}</div>
      <div class="text-xs text-slate-500">Floor: ${r.floor || "-"}, Section: ${r.section || "-"}</div>
      ${r.note ? `<div class="text-xs text-slate-600 mt-1">${r.note}</div>` : ""}
      <button onclick="deleteRoom(${r.id})" class="mt-2 bg-red-500 text-white text-xs px-3 py-1 rounded-lg">Delete</button>
    `;
    list.appendChild(li);
  });
}

// Add Room
document.getElementById("roomForm").addEventListener("submit", function(e) {
  e.preventDefault();
  let rooms = JSON.parse(localStorage.getItem("rooms") || "[]");

  let newRoom = {
    id: Date.now(),
    name: document.getElementById("roomName").value,
    floor: document.getElementById("roomFloor").value,
    section: document.getElementById("roomSection").value,
    note: document.getElementById("roomNote").value
  };

  rooms.push(newRoom);
  localStorage.setItem("rooms", JSON.stringify(rooms));

  // Save activity
  let activity = JSON.parse(localStorage.getItem("activity") || "[]");
  activity.push({ type: "Room Added", note: `Created ${newRoom.name}`, time: new Date().toLocaleString() });
  localStorage.setItem("activity", JSON.stringify(activity));

  alert("Room added successfully!");
  document.getElementById("roomForm").reset();
  loadRooms();
});

// Delete Room
function deleteRoom(id) {
  if (!confirm("Are you sure you want to delete this room?")) return;
  let rooms = JSON.parse(localStorage.getItem("rooms") || "[]");
  rooms = rooms.filter(r => r.id != id);
  localStorage.setItem("rooms", JSON.stringify(rooms));

  // Save activity
  let activity = JSON.parse(localStorage.getItem("activity") || "[]");
  activity.push({ type: "Room Deleted", note: `Deleted room ${id}`, time: new Date().toLocaleString() });
  localStorage.setItem("activity", JSON.stringify(activity));

  loadRooms();
}

// Initial Load
loadRooms();
</script>

<!-- Footer -->
<footer class="bg-white border-t py-4 mt-6 text-center text-sm text-slate-500">
  © All Rights Reserved by Jawhar Galib Milkan
</footer>
