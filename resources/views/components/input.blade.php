<div class="input-container">
    @if($label)
        <label for="{{ $name }}" class="input-label">{{ $label }}</label>
    @endif
    <input 
        type="{{ $type }}" 
        name="{{ $name }}" 
        id="{{ $name }}"
        class="input-field"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
    >
    @error($name)
        <span class="input-error">{{ $message }}</span>
    @enderror
</div>

<style>
    .input-container {
        margin-bottom: 1rem;
        width: 35%;
    }

    .input-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
    }

    .input-field {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid black;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }

    .input-field:focus {
        outline: none;
        border-color: #4a90e2;
        box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.2);
    }

    .input-field::placeholder {
        color: #999;
    }

    .input-error {
        display: block;
        margin-top: 0.5rem;
        color: #e74c3c;
        font-size: 0.875rem;
    }

    /* Required field indicator */
    .input-field:required + .input-error::after {
        content: " *";
        color: #e74c3c;
    }
</style>