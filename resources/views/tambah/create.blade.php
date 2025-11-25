<!-- resources/views/tambah/create.blade.php -->
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Anggota</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-10">
  <div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-8">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Form Tambah Anggota</h1>
    <form action="#" method="POST" class="space-y-4">
      @csrf
      <div>
        <label class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
        <input type="text" name="nama" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-gray-700 font-medium mb-2">Email</label>
        <input type="email" name="email" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
      </div>
      <div>
        <label class="block text-gray-700 font-medium mb-2">Nomor Telepon</label>
        <input type="text" name="telepon" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
      </div>
      <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-full font-medium hover:from-blue-700 hover:to-indigo-700 transition-all duration-300">
        Simpan
      </button>
    </form>
  </div>
</body>
</html>
