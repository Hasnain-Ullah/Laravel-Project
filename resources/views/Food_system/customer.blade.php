<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Order Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .form-container { max-width: 600px; margin: 0 auto; }
        .form-header { background: linear-gradient(135deg, #6c5ce7, #a29bfe); }
        .required-field::after { content: "*"; color: #dc3545; margin-left: 4px; }
        .error-message { font-size: 0.875rem; margin-top: 0.25rem; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="form-container">
            <div class="card shadow">
                <div class="card-header form-header text-white">
                    <h3 class="mb-0"><i class="bi bi-cart-plus me-2"></i> New Customer Order</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('save.customer')}}" method="POST">
                        @csrf
                        <!-- Customer Name -->
                        <div class="mb-3">
                            <label for="customer_name" class="form-label required-field">Customer Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                       id="customer_name" name="customer_name" value="{{ old('customer_name') }}">
                            </div>
                            @error('customer_name')
                                <div class="error-message text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Phone Number -->
                        <div class="mb-3">
                            <label for="phone" class="form-label required-field">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone')}}">
                            </div>
                            @error('phone')
                                <div class="error-message text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Item Selection -->
                        <div class="mb-3">
                            <label for="item_id" class="form-label required-field">Select Item</label>
                            <select class="form-select @error('item_id') is-invalid @enderror" 
                                    id="item_id" name="item_id">
                                <option value="" disabled>-- Select an item --</option>
                                @foreach ($items as $item)
                                <option value="{{ $item->id }}" data-price="{{ $item->price_items }}"
                                        {{ (old('item_id') ?? ($preselectedItemId ?? '')) == $item->id ? 'selected' : '' }}>
                                    {{ $item->name_items }} {{--(₹{{ number_format($item->price_items, 2) }}) --}}
                                </option>
                                @endforeach
                            </select>
                            @error('item_id')
                                <div class="error-message text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Quantity -->
                        <div class="mb-3">
                            <label for="quantity" class="form-label required-field">Quantity</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-123"></i></span>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" min="1" value="{{ old('quantity') }}">
                            </div>
                            @error('quantity')
                                <div class="error-message text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Amount -->
                        <div class="mb-4">
                            <label for="amount" class="form-label required-field">Total Amount (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-currency-rupee"></i></span>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount') }}" step="0.01" readonly>
                            </div>
                            @error('amount')
                                <div class="error-message text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-outline-secondary me-md-2" id="resetBtn">
                                <i class="bi bi-x-circle me-1"></i> Clear
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i> Submit Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    const itemSelect = document.getElementById('item_id');
    const quantity = document.getElementById('quantity');
    const amount = document.getElementById('amount');

    function calculate() {
        const selectedOption = itemSelect.options[itemSelect.selectedIndex];
        const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
        const qty = parseInt(quantity.value) || 0;
        const total = price * qty;

        amount.value = total.toFixed(2);
    }

    itemSelect.addEventListener('change', calculate);
    quantity.addEventListener('input', calculate);

    // Trigger calculation on page load (in case there's old input)
    window.addEventListener('DOMContentLoaded', calculate);
</script>

</body>
</html>