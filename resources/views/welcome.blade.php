<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test All-in-One</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; height: 100vh; display: flex; align-items: center; }
        .card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-5 text-center bg-white">
                <h2 class="text-primary mb-4">Laravel Test Center</h2>

                <div class="alert alert-info mb-3">
                    <strong>PHP Version:</strong> {{ phpversion() }}
                </div>

                @php
                    $dbStatus = false;
                    $dbError = '';
                    try {
                        \DB::connection()->getPdo();
                        $dbStatus = true;
                    } catch (\Exception $e) {
                        $dbError = $e->getMessage();
                    }
                @endphp

                @if($dbStatus)
                    <div class="alert alert-success">
                        ✅ <strong>Database Terhubung!</strong><br>
                        Koneksi ke MySQL XAMPP berhasil.
                    </div>
                @else
                    <div class="alert alert-danger">
                        ❌ <strong>Database Gagal!</strong><br>
                        <small>{{ $dbError }}</small>
                    </div>
                @endif

                <button class="btn btn-dark w-100 mt-3" onclick="alert('JavaScript & Bootstrap JS Berhasil!')">
                    Klik Test JavaScript
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
