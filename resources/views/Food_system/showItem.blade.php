<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $item_show->name_items }} Details</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h2 class="card-title mb-0">{{ $item_show->name_items }}</h2>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <img src="{{ Storage::url($item_show->image_items) }}" 
                                 alt="{{ $item_show->name_items }}" 
                                 class="img-fluid rounded" 
                                 style="max-height: 400px;">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Price:</h4>
                            <span class="badge bg-success fs-5">₹{{ number_format($item_show->price_items, 2) }}</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white text-end">
                        {{-- <a href="#" class="btn btn-primary me-2">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a> --}}
                        <a href="{{ route('show.item')}}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>