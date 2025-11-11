<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Form + Table</title>
  </head>
  <body>
    <x-navbar></x-navbar>
    <div class="container mt-4">
      <h1>Form dan Table</h1>

      <div class="row">
        <div class="col-md-6">
          <form>
            <div class="mb-3">
              <label for="nama" class="form-label">Nama</label>
              <input type="text" class="form-control" id="nama" placeholder="Masukkan nama">
            </div>
            <div class="mb-3">
              <label for="umur" class="form-label">Umur</label>
              <input type="number" class="form-control" id="umur" placeholder="Masukkan umur">
            </div>
            <div class="mb-3">
              <label for="alamat" class="form-label">Alamat</label>
              <input type="text" class="form-control" id="alamat" placeholder="Masukkan alamat">
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
          </form>
        </div>

        <div class="col-md-6">
          <table class="table table-bordered">
            <thead class="table-dark">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Alamat</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>Puja Widyasti</td>
                <td>19</td>
                <td>Tangerang</td>
              </tr>
              <tr>
                <td>2</td>
                <td>Amelia Nurpuspita Dewi</td>
                <td>19</td>
                <td>Cilegon</td>
              </tr>
              <tr>
                <td>3</td>
                <td>Dyah Ayu Sri Wulandhari</td>
                <td>20</td>
                <td>Tangerang</td>
              </tr>
              <tr>
                <td>4</td>
                <td>Isabella</td>
                <td>19</td>
                <td>Rangkasbitung</td>
              </tr>
              <tr>
                <td>5</td>
                <td>Anggun Ramadayanti</td>
                <td>20</td>
                <td>Cilegon</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
