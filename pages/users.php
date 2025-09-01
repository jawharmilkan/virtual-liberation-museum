<div class="bg-white shadow rounded-2xl p-6">

  <!-- LOGIN/REGISTER -->
  <div id="authSection" class="hidden">
    <h2 class="text-xl font-semibold mb-4">User Login / Register</h2>
    <form id="loginForm" class="grid gap-3">
      <input type="email" id="loginEmail" placeholder="Email" class="border rounded-lg px-3 py-2" required>
      <input type="text" id="loginName" placeholder="Full Name" class="border rounded-lg px-3 py-2" required>
      <select id="loginRole" class="border rounded-lg px-3 py-2" required>
        <option value="">Select Role</option>
        <option value="Admin">Admin</option>
        <option value="Staff">Staff</option>
        <option value="Viewer">Viewer</option>
      </select>
      <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded-lg">Login / Register</button>
    </form>
  </div>

  <!-- USER DASHBOARD -->
  <div id="userDashboard" class="hidden space-y-6">

    <!-- Profile Section -->
    <div class="bg-slate-50 p-4 rounded-xl">
      <h2 class="text-lg font-semibold mb-3">My Profile</h2>
      <form id="profileForm" class="grid gap-3">
        <input type="text" id="profileName" class="border rounded-lg px-3 py-2">
        <input type="email" id="profileEmail" class="border rounded-lg px-3 py-2" disabled>
        <select id="profileRole" class="border rounded-lg px-3 py-2">
          <option>Admin</option>
          <option>Staff</option>
          <option>Viewer</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Update Profile</button>
      </form>
    </div>

    <!-- Contact Museum -->
    <div class="bg-slate-50 p-4 rounded-xl">
      <h2 class="text-lg font-semibold mb-3">Contact Museum Authority</h2>
      <form id="contactForm" class="grid gap-3">
        <input type="text" id="contactSubject" placeholder="Subject (e.g., Artifact Donation)" class="border rounded-lg px-3 py-2" required>
        <textarea id="contactMessage" placeholder="Write your message here..." class="border rounded-lg px-3 py-2" required></textarea>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg">Send Message</button>
      </form>
    </div>

    <!-- Admin Only: User Management -->
    <div id="adminPanel" class="bg-slate-50 p-4 rounded-xl hidden">
      <h2 class="text-lg font-semibold mb-3">Admin Panel – Manage Users</h2>
      <table class="w-full text-sm border">
        <thead class="bg-slate-100">
          <tr>
            <th class="border px-3 py-2">Name</th>
            <th class="border px-3 py-2">Email</th>
            <th class="border px-3 py-2">Role</th>
            <th class="border px-3 py-2">Actions</th>
          </tr>
        </thead>
        <tbody id="userTable"></tbody>
      </table>
    </div>

    <!-- Logout -->
    <div>
      <button onclick="logoutUser()" class="bg-red-600 text-white px-4 py-2 rounded-lg">Logout</button>
    </div>
  </div>
</div>

<script>
// Check Login
let currentUser = JSON.parse(localStorage.getItem("currentUser") || "null");

function showUserPage() {
  if (currentUser) {
    document.getElementById("authSection").classList.add("hidden");
    document.getElementById("userDashboard").classList.remove("hidden");

    // Fill profile
    document.getElementById("profileName").value = currentUser.name;
    document.getElementById("profileEmail").value = currentUser.email;
    document.getElementById("profileRole").value = currentUser.role;

    // Show admin panel if admin
    if (currentUser.role === "Admin") {
      document.getElementById("adminPanel").classList.remove("hidden");
      loadAllUsers();
    }
  } else {
    document.getElementById("authSection").classList.remove("hidden");
    document.getElementById("userDashboard").classList.add("hidden");
  }
}

// Login/Register
document.getElementById("loginForm").addEventListener("submit", e => {
  e.preventDefault();
  let users = JSON.parse(localStorage.getItem("users") || "[]");

  let newUser = {
    id: Date.now(),
    email: document.getElementById("loginEmail").value,
    name: document.getElementById("loginName").value,
    role: document.getElementById("loginRole").value
  };

  // Save user if not exist
  if (!users.find(u => u.email === newUser.email)) {
    users.push(newUser);
    localStorage.setItem("users", JSON.stringify(users));
  }

  localStorage.setItem("currentUser", JSON.stringify(newUser));
  currentUser = newUser;
  alert("Login Successful!");
  showUserPage();
});

// Update Profile
document.getElementById("profileForm").addEventListener("submit", e => {
  e.preventDefault();
  let users = JSON.parse(localStorage.getItem("users") || "[]");
  let idx = users.findIndex(u => u.email === currentUser.email);
  if (idx >= 0) {
    users[idx].name = document.getElementById("profileName").value;
    users[idx].role = document.getElementById("profileRole").value;
    currentUser = users[idx];
    localStorage.setItem("users", JSON.stringify(users));
    localStorage.setItem("currentUser", JSON.stringify(currentUser));
    alert("Profile updated!");
    showUserPage();
  }
});

// Contact Form
document.getElementById("contactForm").addEventListener("submit", e => {
  e.preventDefault();
  let subject = document.getElementById("contactSubject").value;
  let message = document.getElementById("contactMessage").value;

  let contacts = JSON.parse(localStorage.getItem("contacts") || "[]");
  contacts.push({ by: currentUser.email, subject, message, time: new Date().toLocaleString() });
  localStorage.setItem("contacts", JSON.stringify(contacts));

  alert("Message sent to museum authority!");
  document.getElementById("contactForm").reset();
});

// Admin Panel: Load Users
function loadAllUsers() {
  let users = JSON.parse(localStorage.getItem("users") || "[]");
  let tbody = document.getElementById("userTable");
  tbody.innerHTML = "";
  users.forEach(u => {
    let tr = document.createElement("tr");
    tr.innerHTML = `
      <td class="border px-3 py-2">${u.name}</td>
      <td class="border px-3 py-2">${u.email}</td>
      <td class="border px-3 py-2">${u.role}</td>
      <td class="border px-3 py-2"><button onclick="deleteUser(${u.id})" class="bg-red-500 text-white text-xs px-3 py-1 rounded-lg">Delete</button></td>
    `;
    tbody.appendChild(tr);
  });
}

// Delete User
function deleteUser(id) {
  let users = JSON.parse(localStorage.getItem("users") || "[]");
  users = users.filter(u => u.id != id);
  localStorage.setItem("users", JSON.stringify(users));
  loadAllUsers();
}

// Logout
function logoutUser() {
  localStorage.removeItem("currentUser");
  currentUser = null;
  showUserPage();
}

showUserPage();
</script>

<!-- Footer -->
<footer class="bg-white border-t py-4 mt-6 text-center text-sm text-slate-500">
  © All Rights Reserved by Jawhar Galib Milkan
</footer>
