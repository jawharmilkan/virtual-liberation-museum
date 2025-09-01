<div class="max-w-md mx-auto bg-white shadow-md rounded-xl p-6">
  <h2 class="text-xl font-semibold mb-4">Login</h2>
  <form id="loginForm" class="space-y-3">
    <input type="email" id="loginEmail" placeholder="Email" class="w-full border rounded-lg px-3 py-2" required>
    <button type="submit" class="w-full bg-slate-900 text-white px-4 py-2 rounded-lg">Login</button>
  </form>
  <p class="text-sm text-slate-600 mt-3">* Login using an existing user email (added from Users page)</p>
</div>

<script>
// Login function
document.getElementById("loginForm").addEventListener("submit", function(e) {
  e.preventDefault();
  let email = document.getElementById("loginEmail").value;
  let users = JSON.parse(localStorage.getItem("users") || "[]");
  let user = users.find(u => u.email === email);

  if (!user) {
    alert("User not found! Please add a user first in Users page.");
    return;
  }

  localStorage.setItem("activeUser", JSON.stringify(user));
  alert("Welcome " + user.name);
  window.location.href = "index.php?page=dashboard";
});
</script>

<!-- Footer -->
<footer class="bg-white border-t py-4 mt-6 text-center text-sm text-slate-500">
  © All Rights Reserved by Jawhar Galib Milkan
</footer>
