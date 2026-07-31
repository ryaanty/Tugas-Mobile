<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Kuliah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Tambah Mata Kuliah</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('store-mata-kuliah') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label>Kode Mata Kuliah</label>
                    <input type="text" name="kode_mk" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk" class="form-control">
                </div>

                <div class="mb-3">
                    <label>SKS</label>
                    <input type="number" name="sks" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Semester</label>
                    <input type="number" name="semester" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan
                </button>

                <a href="/mata-kuliah" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>