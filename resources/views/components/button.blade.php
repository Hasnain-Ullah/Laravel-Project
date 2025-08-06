<button 
    type="{{ $type }}" 
    class="custom-button {{ $disabled ? 'disabled' : '' }}"
    {{ $disabled ? 'disabled' : '' }}>
    {{ $slot }}
</button>

<style>
    .custom-button {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 4px;
        background-color: #4a90e2;
        color: white;
        font-size: 1rem;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        line-height: 1.5;
    }

    
</style>