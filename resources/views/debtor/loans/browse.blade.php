<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@extends('layouts.app')

@section('title', 'Browse Loans')

@section('content')
    <div class="space-y-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold">Browse Available Loans</h1>
            <p class="text-gray-600 mt-1">Find the perfect loan for your needs</p>
        </div>

        @if(isset($moneyLoans) && $moneyLoans->count() > 0)
            <div>
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <i class="fas fa-money-bill-wave text-blue-500 mr-2"></i>
                    Money Loans
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($moneyLoans as $loan)
                        <div class="bg-white rounded-lg shadow hover:shadow-lg transition-all duration-300">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-lg font-bold text-gray-800">{{ $loan->creditor->name }}</h3>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Money</span>
                                </div>
                                <div class="space-y-2 mb-4">
                                    <p class="text-2xl font-bold text-purple-600">
                                        TZS {{ number_format($loan->min_amount, 0) }} - {{ number_format($loan->max_amount, 0) }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-percent mr-1"></i> Interest: {{ $loan->interest_rate }}%
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-calendar-alt mr-1"></i> Repayment: {{ $loan->repayment_period_days }} days
                                    </p>
                                </div>
                                <a href="{{ route('debtor.loans.apply.form', $loan) }}"
                                    class="block text-center gradient-bg text-white py-2 rounded-lg hover:opacity-90 transition">
                                    Apply Now
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if(isset($goodsLoans) && $goodsLoans->count() > 0)
            <div>
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <i class="fas fa-box text-green-500 mr-2"></i>
                    Goods Loans
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($goodsLoans as $loan)
                        <div class="bg-white rounded-lg shadow hover:shadow-lg transition-all duration-300">
                            <div class="p-6">

                                @if($loan->goods_image && Storage::disk('public')->exists($loan->goods_image))
                                    <img src="{{ asset('storage/' . $loan->goods_image) }}" alt="{{ $loan->goods_name }}"
                                        class="w-full h-48 object-cover rounded-lg mb-4">
                                @else
                                    <div class="w-full h-48 bg-gray-100 rounded-lg flex items-center justify-center mb-4">
                                        <i class="fas fa-image text-5xl text-gray-400"></i>
                                    </div>
                                @endif

                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">{{ $loan->goods_name }}</h3>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Goods</span>
                                </div>

                                <p class="text-sm text-gray-600 mb-2">
                                    {{ Str::limit($loan->goods_description, 80) }}
                                </p>

                                <p class="text-2xl font-bold text-purple-600 mb-2">
                                    TZS {{ number_format($loan->goods_price, 0) }}
                                </p>

                                <p class="text-sm text-gray-600 mb-2">
                                    <i class="fas fa-building mr-1"></i>
                                    From: {{ $loan->creditor->name }}
                                </p>

                                <p class="text-sm text-gray-600 mb-4 flex items-center cursor-pointer"
                                    onclick="openMap('{{ addslashes($loan->location) }}')">
                                    <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                    <span class="hover:underline text-blue-600">
                                        {{ $loan->location ?? 'Location not specified' }}
                                    </span>
                                </p>

                                <a href="{{ route('debtor.loans.apply.form', $loan) }}"
                                    class="block text-center gradient-bg text-white py-2 rounded-lg hover:opacity-90 transition">
                                    Apply for this Item
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if((isset($moneyLoans) && $moneyLoans->count() == 0) && (isset($goodsLoans) && $goodsLoans->count() == 0))
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <i class="fas fa-inbox text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-600">No Loans Available</h3>
                <p class="text-gray-500 mt-2">Check back later for new loan offers</p>
            </div>
        @endif
    </div>
@endsection

<!-- Map Modal -->
<div id="mapModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg w-11/12 md:w-2/3 h-[500px] relative">
        <button onclick="closeMap()" class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded z-10">
            ✕
        </button>
        <div id="map" class="w-full h-full rounded-lg"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let map = null;

        window.openMap = function(locationText) {
            if (!locationText || locationText.trim() === '') {
                alert('Location not specified for this loan.');
                return;
            }

            const modal = document.getElementById('mapModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // Encode location for URL
            const encodedLocation = encodeURIComponent(locationText);

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodedLocation}`)
                .then(response => response.json())
                .then(data => {
                    if (!data || data.length === 0) {
                        alert('Location "' + locationText + '" not found on map.');
                        return;
                    }

                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);

                    // Destroy existing map instance if any
                    if (map) {
                        map.remove();
                        map = null;
                    }

                    // Small delay to ensure modal is fully rendered
                    setTimeout(() => {
                        const mapContainer = document.getElementById('map');
                        // Ensure container has dimensions
                        if (mapContainer.offsetWidth === 0 || mapContainer.offsetHeight === 0) {
                            mapContainer.style.width = '100%';
                            mapContainer.style.height = '100%';
                        }

                        map = L.map('map').setView([lat, lon], 13);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(map);

                        L.marker([lat, lon])
                            .addTo(map)
                            .bindPopup(locationText)
                            .openPopup();

                        // Fix map size after render
                        setTimeout(() => {
                            if (map) {
                                map.invalidateSize();
                            }
                        }, 300);
                    }, 150);
                })
                .catch(error => {
                    console.error('Error fetching location:', error);
                    alert('Error loading map. Please try again.');
                });
        };

        window.closeMap = function() {
            const modal = document.getElementById('mapModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (map) {
                map.remove();
                map = null;
            }
        };
    });
</script>