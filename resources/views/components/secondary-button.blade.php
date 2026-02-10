<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-secondary fw-semibold px-4']) }}>
    {{ $slot }}
</button>