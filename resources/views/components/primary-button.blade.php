<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-primary fw-semibold px-4']) }}>
    {{ $slot }}
</button>