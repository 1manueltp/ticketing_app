<input type="text" name="harga" inputmode="numeric" data-rupiah placeholder="Contoh: 1.000.000"
       aria-label="Harga dalam rupiah" {{ $attributes->class('input input-bordered w-full') }}>

@once
    @push('scripts')
        <script>
            document.querySelectorAll('[data-rupiah]').forEach(field => {
                function formatPrice() {
                    const before = field.value.slice(0, field.selectionStart).replace(/\D/g, '').length;
                    const digits = field.value.replace(/\D/g, '').replace(/^0+(?=\d)/, '');
                    field.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    let position = 0, count = 0;
                    while (position < field.value.length && count < before) {
                        if (field.value[position++] !== '.') count++;
                    }
                    field.setSelectionRange(position, position);
                }
                field.addEventListener('input', formatPrice);
                formatPrice();
                field.form.addEventListener('formdata', event => {
                    event.formData.set(field.name, field.value.replaceAll('.', ''));
                });
            });
        </script>
    @endpush
@endonce
