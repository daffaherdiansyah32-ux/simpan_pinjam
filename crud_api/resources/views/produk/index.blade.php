
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data Produk</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="text-center mb-4">Aplikasi CRUD Data Produk</h2>

    <!-- FORM PRODUK -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Form Data Produk
        </div>

        <div class="card-body">

            <form id="formProduk">
                <input type="hidden" id="id">

                <div class="mb-3">
                    <label for="nama_produk" class="form-label">Nama Produk</label>
                    <input type="text" id="nama_produk" class="form-control" maxlength="255" required>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" id="harga" class="form-control" min="0" step="1" required>
                </div>

                <div class="mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" id="stok" class="form-control" min="0" step="1" required>
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" id="kategori" class="form-control" maxlength="255" required>
                </div>

                <button type="submit" id="btnSimpan" class="btn btn-primary">
                    Tambah Produk
                </button>

                <button type="button" id="btnBatal" class="btn btn-secondary">
                    Batal
                </button>
            </form>

        </div>
    </div>

    <!-- TABEL PRODUK -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            Daftar Data Produk
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelProduk"></tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

const API = @json(url('/api/produk'));

// READ: MENAMPILKAN DATA
function tampilData() {

    $.ajax({
        url: API,
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        },

        success: function(data) {

            $('#tabelProduk').empty();

            if (data.data.length === 0) {
                $('#tabelProduk').append(
                    '<tr><td colspan="6" class="text-center">Belum ada data</td></tr>'
                );
                return;
            }

            data.data.forEach(function(item, index) {

                let baris = $('<tr>');

                $('<td>').text(index + 1).appendTo(baris);
                $('<td>').text(item.nama_produk).appendTo(baris);

                $('<td>').text(
                    'Rp ' + Number(item.harga).toLocaleString('id-ID')
                ).appendTo(baris);

                $('<td>').text(item.stok).appendTo(baris);
                $('<td>').text(item.kategori).appendTo(baris);

                let aksi = $('<td>');

                $('<button>')
                    .text('Edit')
                    .addClass('btn btn-warning btn-sm me-2')
                    .on('click', function() {
                        editData(item);
                    })
                    .appendTo(aksi);

                $('<button>')
                    .text('Hapus')
                    .addClass('btn btn-danger btn-sm')
                    .on('click', function() {
                        hapusData(item.id);
                    })
                    .appendTo(aksi);

                aksi.appendTo(baris);

                $('#tabelProduk').append(baris);

            });

        },

        error: function(xhr) {
            const pesan = xhr.responseJSON?.message || 'Data tidak dapat dimuat.';
            Swal.fire('Gagal', pesan, 'error');
        }
    });

}


// CREATE DAN UPDATE
$('#formProduk').submit(function(e) {

    e.preventDefault();

    let id = $('#id').val();

    let data = {
        nama_produk: $('#nama_produk').val().trim(),
        harga: $('#harga').val(),
        stok: $('#stok').val(),
        kategori: $('#kategori').val().trim()
    };

    if (!data.nama_produk || !data.kategori ||
        data.harga === '' || data.stok === '' ||
        !Number.isInteger(Number(data.harga)) ||
        !Number.isInteger(Number(data.stok)) ||
        Number(data.harga) < 0 ||
        Number(data.stok) < 0) {

        Swal.fire('Peringatan', 'Periksa kembali formulir!', 'warning');
        return;
    }

    data.harga = Number(data.harga);
    data.stok = Number(data.stok);

    $.ajax({

        url: id ? API + '/' + id : API,
        method: id ? 'PUT' : 'POST',

        headers: {
            'Accept': 'application/json'
        },

        data: data,

        success: function(response) {

            Swal.fire('Berhasil', response.message, 'success');

            resetForm();
            tampilData();

        },

        error: function(xhr) {

            let pesan = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan produk.';

            if (xhr.status === 422) {
                pesan = Object.values(xhr.responseJSON.errors).flat().join('\n');
            }

            Swal.fire({
                title: 'Gagal',
                text: pesan,
                icon: 'error'
            });

        }

    });

});


// EDIT DATA
function editData(item) {

    $('#id').val(item.id);
    $('#nama_produk').val(item.nama_produk);
    $('#harga').val(item.harga);
    $('#stok').val(item.stok);
    $('#kategori').val(item.kategori);
    $('#btnSimpan').text('Perbarui Produk');

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

}


// DELETE: HAPUS DATA
function hapusData(id) {

    Swal.fire({
        title: 'Hapus Produk?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: API + '/' + id,
                method: 'DELETE',

                headers: {
                    'Accept': 'application/json'
                },

                success: function(response) {

                    Swal.fire(
                        'Berhasil',
                        response.message,
                        'success'
                    );

                    tampilData();

                },

                error: function(xhr) {
                    const pesan = xhr.responseJSON?.message || 'Data gagal dihapus.';
                    Swal.fire('Gagal', pesan, 'error');
                }

            });

        }

    });

}


// RESET FORM
function resetForm() {
    $('#formProduk')[0].reset();
    $('#id').val('');
    $('#btnSimpan').text('Tambah Produk');
}

$('#btnBatal').click(function() {
    resetForm();
});


// LOAD DATA PERTAMA KALI
$(document).ready(function() {
    tampilData();
});

</script>

</body>
</html>
