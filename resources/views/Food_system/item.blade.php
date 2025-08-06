<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Item</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #6c5ce7;
      --secondary-color: #a29bfe;
      --accent-color: #fd79a8;
      --dark-color: #2d3436;
      --light-color: #f8f9fa;
      --success-color: #00b894;
    }
    
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-image: radial-gradient(circle at 10% 20%, rgba(166, 226, 240, 0.2) 0%, rgba(166, 226, 240, 0.1) 90%);
    }

    .form-section {
      max-width: 650px;
      margin: 30px auto;
      animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card {
      border: none;
      border-radius: 18px;
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
    }

    .card-header {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: 25px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .card-header::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%);
      transform: rotate(30deg);
      animation: shine 6s infinite linear;
    }

    @keyframes shine {
      0% { transform: rotate(30deg) translate(-30%, -30%); }
      100% { transform: rotate(30deg) translate(30%, 30%); }
    }

    .card-header h4 {
      font-weight: 700;
      position: relative;
      margin-bottom: 0;
      font-size: 1.8rem;
      text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .card-body {
      padding: 30px;
      background-color: white;
    }

    .form-label {
      font-weight: 600;
      color: var(--dark-color);
      margin-bottom: 8px;
      display: flex;
      align-items: center;
    }

    .form-label i {
      margin-right: 10px;
      color: var(--primary-color);
    }

    .form-control, .form-select {
      height: 50px;
      border-radius: 10px;
      border: 2px solid #e0e0e0;
      padding-left: 15px;
      transition: all 0.3s ease;
      font-size: 1rem;
    }

    .form-control:focus, .form-select:focus {
      box-shadow: 0 0 0 0.25rem rgba(108, 92, 231, 0.25);
      border-color: var(--primary-color);
    }

    .input-group-text {
      background-color: var(--primary-color);
      color: white;
      border: none;
      border-radius: 10px 0 0 10px !important;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      border: none;
      border-radius: 10px;
      padding: 12px 30px;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(108, 92, 231, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(108, 92, 231, 0.4);
    }

    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: 0.5s;
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .image-upload-container {
      border: 2px dashed #ced4da;
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
      background-color: #f8f9fa;
      margin-bottom: 15px;
    }

    .image-upload-container:hover {
      border-color: var(--primary-color);
      background-color: rgba(108, 92, 231, 0.05);
    }

    .image-upload-container i {
      font-size: 3.5rem;
      color: var(--primary-color);
      margin-bottom: 10px;
    }

    .image-upload-container p {
      margin-bottom: 5px;
      color: #6c757d;
    }

    .image-upload-container h5 {
      color: var(--dark-color);
      font-weight: 600;
    }

    .image-preview-container {
      position: relative;
      margin-top: 15px;
    }

    .image-preview {
      max-width: 100%;
      max-height: 250px;
      border-radius: 10px;
      display: block;
      margin: 0 auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }

    .image-preview:hover {
      transform: scale(1.02);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .remove-image {
      position: absolute;
      top: 10px;
      right: 10px;
      background-color: rgba(255, 255, 255, 0.8);
      border-radius: 50%;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #dc3545;
      font-size: 1rem;
      transition: all 0.3s ease;
      border: none;
    }

    .remove-image:hover {
      background-color: rgba(220, 53, 69, 0.9);
      color: white;
    }

    .alert-success {
      background-color: var(--success-color);
      color: white;
      border: none;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 184, 148, 0.3);
    }

    .error-message {
      color: #dc3545;
      font-size: 0.85rem;
      margin-top: 5px;
      animation: shake 0.5s;
    }

    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      20%, 60% { transform: translateX(-5px); }
      40%, 80% { transform: translateX(5px); }
    }

    .floating-label {
      position: relative;
      margin-bottom: 1.5rem;
    }

    .floating-label .form-control, .floating-label .form-select {
      padding-top: 1.5rem;
    }

    .floating-label label {
      position: absolute;
      top: 0.5rem;
      left: 1rem;
      color: #6c757d;
      transition: all 0.2s;
      pointer-events: none;
      font-size: 0.85rem;
    }

    .floating-label .form-control:focus ~ label,
    .floating-label .form-control:not(:placeholder-shown) ~ label,
    .floating-label .form-select:focus ~ label,
    .floating-label .form-select:not([value=""]):valid ~ label {
      top: 0.2rem;
      left: 0.8rem;
      font-size: 0.7rem;
      color: var(--primary-color);
      background-color: white;
      padding: 0 0.3rem;
    }
  </style>
</head>
<body>
{{-- <div class="container mt-4">
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session()->get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div> --}}

<div class="container form-section">
  <div class="card">
    <div class="card-header">
      <h4><i class="fas fa-plus-circle me-2"></i>Add New Menu Item</h4>
    </div>
    <div class="card-body">
      <form action="{{ route('save.item') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Item Name -->
        <div class="floating-label mb-4">
          <label for="itemName">Items Name:</label>
          <input type="text" class="form-control" id="itemName" name="name_items" value="{{ old('name_items') }}">
          @error('name_items')
              <div class="error-message">{{ $message }}</div>
          @enderror
        </div>

        <!-- Price -->
        <div class="floating-label mb-4">
          <label for="itemPrice"><i class="fas fa-dollar-sign me-2"></i>Price:</label>
          <input type="number" class="form-control" id="itemPrice" name="price_items" value="{{ old('price_items') }}">
          @error('price_items')
              <div class="error-message">{{ $message }}</div>
          @enderror
        </div>

        <!-- Image Upload -->
        <div class="mb-4">
          <label class="form-label d-none">Item Image</label>
          <div class="image-upload-container" onclick="document.getElementById('itemImage').click()">
            <i class="fas fa-cloud-upload-alt"></i>
            <h5>Upload Item Image</h5>
            <p>Click to browse or drag and drop</p>
            <p class="small">PNG, JPG, or JPEG (Max. 5MB)</p>
          </div>
          <input type="file" class="d-none" id="itemImage" name="image_items" accept="image/*" onchange="previewImage(this)">
          
          <div class="image-preview-container" id="imagePreviewContainer" style="display: none;">
            <button type="button" class="remove-image" onclick="removeImage()">
              <i class="fas fa-times"></i>
            </button>
            <img id="imagePreview" class="image-preview" alt="Image Preview">
          </div>
          
          @error('image_items')
              <div class="error-message">{{ $message }}</div>
          @enderror
        </div>

        <!-- Submit -->
        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary px-5 py-3">
            <i class="fas fa-save me-2"></i>Save Menu Item
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function previewImage(input) {
        const file = input.files[0];
        const previewContainer = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');
        
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.style.display = 'block';
            }
            
            reader.readAsDataURL(file);
        }
    }
    
    function removeImage() {
        const input = document.getElementById('itemImage');
        const previewContainer = document.getElementById('imagePreviewContainer');
        
        input.value = '';
        previewContainer.style.display = 'none';
    }
    
    // Add animation to form elements when page loads
    document.addEventListener('DOMContentLoaded', function() {
        const formElements = document.querySelectorAll('.floating-label, .image-upload-container');
        formElements.forEach((element, index) => {
            element.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s forwards`;
            element.style.opacity = '0';
        });
        
        // Add a style tag with the animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
    });
</script>
</body>
</html>