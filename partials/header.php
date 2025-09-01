<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Virtual Liberation Museum</title>
  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

<!-- Navbar -->
<header class="bg-white shadow-md sticky top-0 z-40">
  <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
    <div class="flex items-center gap-2">
      <span class="bg-slate-900 text-white px-3 py-1 rounded-xl font-bold">VL</span>
      <h1 class="text-lg font-semibold">Virtual Liberation Museum</h1>
    </div>
    <nav class="space-x-4">
      <a href="index.php?page=dashboard" class="hover:underline">Dashboard</a>
      <a href="index.php?page=logbook" class="hover:underline">Logbook</a>
      <a href="index.php?page=archive" class="hover:underline">Archive</a>
      <a href="index.php?page=rooms" class="hover:underline">Rooms</a>
      <a href="index.php?page=reports" class="hover:underline">Reports</a>
      <a href="index.php?page=users" class="hover:underline">Users</a>
    </nav>
  </div>
</header>

<!-- Main Content -->
<main class="max-w-6xl mx-auto p-6">
