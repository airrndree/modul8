<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Aku & Kamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Manage Crowdfunding</h1>
            <a href="<?= base_url('dashboard/logout') ?>" class="text-red-500">Logout</a>
        </div>

        <form action="<?= base_url('dashboard/save') ?>" method="post" enctype="multipart/form-data" class="mb-8 p-4 border rounded">
            <input type="hidden" name="id" id="id">
            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="judul" id="judul" placeholder="Judul Donasi" class="border p-2" required>
                <input type="number" name="target_dana" id="target_dana" placeholder="Target Dana" class="border p-2" required>
                <textarea name="deskripsi" id="deskripsi" placeholder="Deskripsi" class="border p-2 col-span-2"></textarea>
                <input type="file" name="gambar" class="border p-2">
            </div>
            <button type="submit" class="mt-4 bg-green-500 text-white px-4 py-2 rounded">Simpan Data & Upload</button>
        </form>

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Gambar</th>
                    <th class="border p-2">Judul</th>
                    <th class="border p-2">Target</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($donations as $d): ?>
                <tr>
                    <td class="border p-2"><img src="<?= base_url('uploads/'.$d['gambar']) ?>" width="50"></td>
                    <td class="border p-2"><?= $d['judul'] ?></td>
                    <td class="border p-2"><?= number_format($d['target_dana']) ?></td>
                    <td class="border p-2">
                        <button onclick="editData(<?= htmlspecialchars(json_encode($d)) ?>)" class="text-blue-500">Edit</button> |
                        <a href="<?= base_url('dashboard/delete/'.$d['id']) ?>" class="text-red-500" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        function editData(data) {
            document.getElementById('id').value = data.id;
            document.getElementById('judul').value = data.judul;
            document.getElementById('target_dana').value = data.target_dana;
            document.getElementById('deskripsi').value = data.deskripsi;
        }
    </script>
</body>
</html>