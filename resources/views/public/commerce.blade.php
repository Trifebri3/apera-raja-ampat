@extends('layouts.public')

@section('title', session('locale', 'id') == 'en' ? 'Papuan Fair-Trade & Craft - Dayan Dive Homestay' : 'Kerajinan Adat & UMKM Lokal - Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'id') == 'en' ? 'Support indigenous Papuan artisans: Authentic hand-woven Noken bags, wild virgin coconut oil, and sustainably harvested coastal honey directly from Dayan Island families.' : 'Dukung perajin masyarakat adat Papua: Tas rajut noken khas Batanta, minyak kelapa murni (VCO), dan madu hutan pesisir alami langsung dari keluarga perajin Pulau Dayan.')

@section('content')
@php
    $lang = session('locale', 'id');
    $commerceBg = !empty($settings['commerce_image']) ? $settings['commerce_image'] : 'https://images.unsplash.com/photo-1607344645866-009c320b63e0?auto=format&fit=crop&w=1920&q=80';
    if ($commerceBg && !str_starts_with($commerceBg, 'http')) {
        $commerceBg = asset('storage/' . $commerceBg);
    }
@endphp

<!-- 1. Header Banner with Rich Photographic Background -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('{{ $commerceBg }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull; 
            <span>KERAJINAN ADAT PAPUA</span> &bull; 
            <span class="text-emerald-400">FAIR TRADE</span>
        </div>
        
        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'en' ? 'LOCAL MARKET & INDIGENOUS CRAFT' : 'PASAR LOKAL & KARYA WARGA DAYAN' }}
        </h1>
        
        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'en'
                ? '100% of proceeds directly support island families and artisan mothers on Dayan Island. Hand-woven Noken bags from natural tree bark, raw coastal forest honey, and organic cold-pressed virgin coconut oil.'
                : '100% hasil penjualan disalurkan langsung kepada keluarga perajin dan mama-mama di Pulau Dayan. Noken anyaman serat kayu alami, madu hutan liar murni Batanta, dan minyak kelapa dara (VCO) tanpa bahan kimia.' }}
        </p>
    </div>
</section>

<!-- 2. Products Grid & Direct Cart Ordering -->
<section class="py-16 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Products Grid (Col-Span-8) -->
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="bg-[#FAF8F5] border border-slate-200 overflow-hidden flex flex-col justify-between h-full group">
                    <div class="h-44 bg-slate-200 relative overflow-hidden">
                        @php
                            $prodImg = $product->image;
                            if ($prodImg) {
                                if (str_starts_with($prodImg, 'http')) {
                                    // Direct URL
                                } elseif (file_exists(storage_path('app/public/' . $prodImg))) {
                                    $prodImg = asset('storage/' . $prodImg);
                                } else {
                                    $prodImg = 'https://images.unsplash.com/photo-' . ($loop->first ? '1607344645866-009c320b63e0' : ($loop->iteration == 2 ? '1610970881699-44a5587cabec' : '1602810318383-e386cc2a3ccf')) . '?auto=format&fit=crop&w=400&q=80';
                                }
                            } else {
                                $prodImg = 'https://images.unsplash.com/photo-' . ($loop->first ? '1607344645866-009c320b63e0' : ($loop->iteration == 2 ? '1610970881699-44a5587cabec' : '1602810318383-e386cc2a3ccf')) . '?auto=format&fit=crop&w=400&q=80';
                            }
                        @endphp
                        <img 
                            src="{{ $prodImg }}" 
                            alt="{{ $product->name }}" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                        <div class="absolute bottom-2 left-2 bg-[#0A192F] text-white px-2 py-0.5 text-[8px] font-bold uppercase tracking-wider">
                            {{ $product->merchant_name }}
                        </div>
                    </div>

                    <div class="p-4 flex-grow flex flex-col justify-between space-y-3">
                        <div class="space-y-1">
                            <h4 class="font-editorial text-sm text-[#0A192F] uppercase tracking-wide font-medium leading-snug">{{ $product->name }}</h4>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                                {{ $product->description }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                            <div>
                                <span class="text-[8px] text-slate-400 font-bold uppercase block">PRICE</span>
                                <div class="font-editorial text-sm font-bold text-[#0A192F]">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </div>
                            </div>

                            <button 
                                onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ addslashes($product->merchant_name) }}')"
                                class="btn-editorial-dark px-3 py-1.5 text-[9px] uppercase tracking-wider cursor-pointer">
                                + Add
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Cart Sidebar (Col-Span-4) -->
            <div class="lg:col-span-4 sticky top-24">
                <div class="p-6 bg-[#FAF8F5] border border-slate-200 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                        <h3 class="font-editorial text-base text-[#0A192F] uppercase tracking-wide font-medium flex items-center gap-2">
                            <i class="fa-solid fa-bag-shopping text-[#3B7A7A]"></i> {{ $lang == 'en' ? 'Craft Order' : 'Keranjang Pesanan' }}
                        </h3>
                        <span id="cart-count" class="h-5 w-5 bg-[#0A192F] text-white text-[10px] font-bold flex items-center justify-center">0</span>
                    </div>

                    <div id="cart-items" class="space-y-3 max-h-60 overflow-y-auto text-xs pr-1">
                        <div id="cart-empty-state" class="text-center py-8 text-slate-400 space-y-2">
                            <i class="fa-solid fa-basket-shopping text-2xl text-slate-300"></i>
                            <p class="text-xs">{{ $lang == 'en' ? 'Your cart is currently empty.' : 'Keranjang Anda masih kosong.' }}</p>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>{{ $lang == 'en' ? 'Total Order:' : 'Total Nilai Pesanan:' }}</span>
                            <strong id="cart-total-price" class="font-editorial text-base text-[#0A192F] font-bold">Rp 0</strong>
                        </div>
                        <p class="text-[10px] text-slate-400 leading-tight">
                            {{ $lang == 'en' ? '*Inquiry will be forwarded directly to Dayan local artisans via WhatsApp.' : '*Pesanan diteruskan langsung ke perajin lokal Pulau Dayan via WhatsApp.' }}
                        </p>
                    </div>

                    <button 
                        id="checkout-whatsapp-btn"
                        onclick="checkoutWhatsApp()"
                        disabled
                        class="btn-editorial-dark w-full py-3.5 text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fa-brands fa-whatsapp text-emerald-400"></i> {{ $lang == 'en' ? 'Send Order via WhatsApp' : 'Kirim Pesanan ke WhatsApp' }}
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    let cart = [];

    function addToCart(id, name, price, merchant) {
        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ id, name, price, merchant, qty: 1 });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const item = cart.find(i => i.id === id);
        if (!item) return;
        item.qty += delta;
        if (item.qty <= 0) {
            cart = cart.filter(i => i.id !== id);
        }
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cart-items');
        const countBadge = document.getElementById('cart-count');
        const totalPriceEl = document.getElementById('cart-total-price');
        const checkoutBtn = document.getElementById('checkout-whatsapp-btn');

        const totalQty = cart.reduce((acc, i) => acc + i.qty, 0);
        const totalPrice = cart.reduce((acc, i) => acc + (i.price * i.qty), 0);

        countBadge.innerText = totalQty;
        totalPriceEl.innerText = 'Rp ' + totalPrice.toLocaleString('id-ID');

        if (cart.length === 0) {
            container.innerHTML = `
                <div id="cart-empty-state" class="text-center py-8 text-slate-400 space-y-2">
                    <i class="fa-solid fa-basket-shopping text-2xl text-slate-300"></i>
                    <p class="text-xs">{{ $lang == 'en' ? 'Your cart is currently empty.' : 'Keranjang Anda masih kosong.' }}</p>
                </div>
            `;
            checkoutBtn.disabled = true;
            return;
        }

        checkoutBtn.disabled = false;
        container.innerHTML = '';

        cart.forEach(item => {
            const itemRow = document.createElement('div');
            itemRow.className = 'flex items-center justify-between p-2.5 bg-white border border-slate-200';
            itemRow.innerHTML = `
                <div class="space-y-0.5">
                    <h5 class="font-bold text-[#0A192F] text-xs leading-tight">${item.name}</h5>
                    <span class="text-[9px] text-slate-400 block">${item.merchant}</span>
                    <span class="text-[10px] font-bold text-[#3B7A7A]">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</span>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="updateQty(${item.id}, -1)" class="h-6 w-6 bg-slate-100 border border-slate-300 text-slate-600 flex items-center justify-center text-xs hover:bg-slate-200">-</button>
                    <span class="font-bold text-xs">${item.qty}</span>
                    <button onclick="updateQty(${item.id}, 1)" class="h-6 w-6 bg-slate-100 border border-slate-300 text-slate-600 flex items-center justify-center text-xs hover:bg-slate-200">+</button>
                </div>
            `;
            container.appendChild(itemRow);
        });
    }

    function checkoutWhatsApp() {
        if (cart.length === 0) return;

        let message = "Halo Dayan Dive Homestay, saya ingin memesan kerajinan khas lokal berikut:\n\n";
        let grandTotal = 0;

        cart.forEach((item, index) => {
            const subtotal = item.price * item.qty;
            grandTotal += subtotal;
            message += `${index + 1}. ${item.name} (${item.qty}x) - Rp ${subtotal.toLocaleString('id-ID')} [Perajin: ${item.merchant}]\n`;
        });

        message += `\n*Total Pesanan: Rp ${grandTotal.toLocaleString('id-ID')}*`;
        message += `\n\nMohon konfirmasi ketersediaan barang dan pengambilan saat kunjungan. Terima kasih!`;

        const waUrl = `https://wa.me/6281240124494?text=${encodeURIComponent(message)}`;
        window.open(waUrl, '_blank');
    }
</script>
@endsection
