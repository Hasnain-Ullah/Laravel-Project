<div class="dropdown-container">
    @if($label)
        <label for="{{ $name }}" class="dropdown-label">{{ $label }}</label>
    @endif
    <select 
        name="{{ $name }}" 
        id="{{ $name }}"
        class="dropdown-select"
        {{ $required ? 'required' : '' }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $value => $text)
            <option 
                value="{{ $value }}" 
                {{ old($name, $selected) == $value ? 'selected' : '' }}
            >
                {{ $text }}
            </option>
        @endforeach
    </select>
    @error($name)
        <span class="dropdown-error">{{ $message }}</span>
    @enderror
</div>

<style>
    .dropdown-container {
        margin-bottom: 1.5rem;
        width: 35%;
    }

    .dropdown-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
        font-size: 0.95rem;
    }

    .dropdown-select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid black;
        border-radius: 4px;
        background-color: white;
        font-size: 1rem;
        color: #333;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23333' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px;
    }

    .dropdown-select:focus {
        outline: none;
        border-color: #4a90e2;
        box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.2);
    }

    .dropdown-select option {
        padding: 0.5rem;
    }

    .dropdown-error {
        display: block;
        margin-top: 0.5rem;
        color: #e74c3c;
        font-size: 0.875rem;
    }
</style>