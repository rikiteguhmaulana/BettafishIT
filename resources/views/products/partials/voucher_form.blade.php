<div class="bg-ocean-50 border border-ocean-100 rounded-xl p-4 mb-4" x-data="{ voucherCode: '', message: '', isValid: null, isLoading: false }">
    <label class="block text-sm font-medium text-ocean-900 mb-2">Punya Kode Voucher?</label>
    <div class="flex gap-2">
        <input type="text" x-model="voucherCode" 
            @input="$dispatch('voucher-applied', voucherCode)"
            placeholder="Masukkan Kode" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 uppercase font-mono">
        <button type="button" 
            @click="
                if(!voucherCode) return;
                isLoading = true;
                fetch('{{ route('products.checkVoucher') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ voucher_code: voucherCode, product_id: {{ $product->id }} })
                })
                .then(res => res.json())
                .then(data => {
                    isValid = data.valid;
                    message = data.message;
                    isLoading = false;
                })
                .catch(err => {
                    isValid = false;
                    message = 'Terjadi kesalahan.';
                    isLoading = false;
                })
            "
            class="px-4 py-2 bg-ocean-600 hover:bg-ocean-700 text-white rounded-lg text-sm font-semibold transition disabled:opacity-50"
            :disabled="isLoading || !voucherCode">
            <span x-show="!isLoading">Cek</span>
            <span x-show="isLoading">...</span>
        </button>
    </div>
    <div x-show="message" x-transition class="mt-2 text-sm" :class="isValid ? 'text-green-600 font-medium' : 'text-red-500'">
        <span x-text="message"></span>
    </div>
</div>
