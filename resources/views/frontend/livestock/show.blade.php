@extends('frontend.layout.app')

@section('content')
<section class="py-6 bg-gray-50">
    <div class="container mx-auto px-4">

        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
            <ol class="list-reset flex">
                <li><a href="/" class="hover:underline">Home</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-700 font-medium">{{ $animal->title ?? optional($animal->breed)->name ?? 'Livestock' }}</li>
            </ol>
        </nav>

        <!-- Success Message -->
        @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
        @endif



        <div class="flex flex-col lg:flex-row gap-8">

            <!-- Left: Gallery + Details -->
            <div class="lg:w-2/3 space-y-6">

                <!-- Gallery Card -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm p-4">

                    <!-- Main Image -->
                    <div class="relative w-full h-72 sm:h-96 mb-3">
                        <img id="mainImage" src="{{ asset('storage/' . ($animal->cover_image ?? 'livestocks/default.jpg')) }}"
                            alt="Main Image"
                            class="w-full h-full object-cover rounded-2xl">
                        <!-- Navigation arrows -->
                        <button onclick="prevImage()" class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black/30 text-white p-2 rounded-full hover:bg-black/50 transition">
                            &#10094;
                        </button>
                        <button onclick="nextImage()" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black/30 text-white p-2 rounded-full hover:bg-black/50 transition">
                            &#10095;
                        </button>
                    </div>

                    <!-- Thumbnails -->
                    @if($animal->gallery_images)
                    <div class="flex gap-2 overflow-x-auto hide-scrollbar pb-2">
                        @foreach(json_decode($animal->gallery_images, true) as $index => $image)
                        <img src="{{ asset('storage/' . $image) }}"
                            onclick="showImage({{ $index }})"
                            class="w-20 h-20 object-cover rounded-lg cursor-pointer border-2 border-transparent hover:border-green-500 transition"
                            data-index="{{ $index }}">
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Animal Details -->
                <div class="bg-white rounded-3xl overflow-hidden p-6 space-y-4 shadow-sm">

                    <h1 class="text-3xl font-bold text-gray-800">{{ $animal->title ?? optional($animal->breed)->name ?? 'Unknown Breed' }}</h1>

                    <div class="flex flex-wrap items-center gap-4 text-gray-600">
                        <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">
                            Category: {{ optional($animal->category)->name ?? 'Uncategorized' }}
                        </span>
                        <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">
                            Vaccines: {{ $animal->main_vaccines ?? 'Not specified' }}
                        </span>
                        <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">
                            Age: {{ $animal->age ?? 'N/A' }}
                        </span>
                        <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">
                            Weight: {{ $animal->weight ?? 'N/A' }} kg
                        </span>
                        <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">
                            Location: {{ $animal->location ?? 'N/A' }}
                        </span>
                        <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">
                            Gender: {{ $animal->gender ?? 'N/A' }}
                        </span>
                    </div>

                    <!-- Price & Listing Info -->
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="text-sm text-gray-500">Price</div>
                            <div class="text-2xl font-extrabold text-green-700">
                                KSh {{ number_format($animal->price ?? 0, 2) }}
                                @if($animal->negotiable)
                                <span class="text-sm text-gray-500 font-medium ml-2">(Negotiable)</span>
                                @endif
                            </div>
                            @if($animal->discount_price)
                            <div class="text-sm text-yellow-600">Discount: KSh {{ number_format($animal->discount_price, 2) }}</div>
                            @endif
                        </div>
                        <div class="text-right text-sm text-gray-500">
                            <div>Listed: {{ $animal->created_at ? $animal->created_at->diffForHumans() : 'N/A' }}</div>
                            <div>Views: {{ $animal->views ?? 0 }}</div>
                        </div>
                    </div>

                    <p class="text-gray-700 leading-relaxed">{{ $animal->description ?? 'No description available.' }}</p>

                    <!-- Gallery Images Scroll -->
                    @if($animal->gallery_images)
                    <div class="mt-4 overflow-x-auto hide-scrollbar flex gap-3 pb-2">
                        @foreach(json_decode($animal->gallery_images, true) as $image)
                        <div class="flex-shrink-0 w-40 h-28 rounded-xl overflow-hidden transition duration-300">
                            <img src="{{ asset('storage/' . $image) }}"
                                alt="Gallery Image"
                                class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <!-- Similar Livestock -->
                    @if(isset($similarLivestocks) && $similarLivestocks->count())
                    <div class="bg-white rounded-3xl p-6 shadow-sm mt-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">You May Also Like</h2>
                        <div class="flex overflow-x-auto hide-scrollbar gap-4">
                            @foreach($similarLivestocks as $similar)
                            <a href="{{ route('livestock.show', $similar->id) }}" class="flex-shrink-0 w-48 bg-gray-50 rounded-xl overflow-hidden shadow hover:shadow-lg transition duration-300">
                                <div class="relative w-full h-32">
                                    <img src="{{ asset('storage/' . ($similar->cover_image ?? 'livestocks/default.jpg')) }}"
                                        alt="{{ $similar->title ?? optional($similar->breed)->name }}"
                                        class="w-full h-full object-cover">
                                </div>
                                <div class="p-3">
                                    <h3 class="text-gray-800 font-medium text-sm line-clamp-1">{{ $similar->title ?? optional($similar->breed)->name }}</h3>
                                    <p class="text-green-700 font-bold text-sm mt-1">KSh {{ number_format($similar->price ?? 0, 2) }}</p>
                                    @if($similar->negotiable)
                                    <span class="text-xs text-gray-500">(Negotiable)</span>
                                    @endif
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            <!-- Right Sidebar: Seller, Transporters, Safety Tips -->
            <div class="lg:w-1/3 space-y-6">

                <!-- Seller Card -->
                <div class="bg-white rounded-3xl p-6 shadow-sm space-y-4">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Seller</h2>

                    <div class="flex items-center gap-4">
                        <!-- Profile Picture -->
                        <div class="w-16 h-16 rounded-full bg-gray-100 overflow-hidden flex items-center justify-center text-xl font-semibold text-gray-700">
                            @if($animal->user->profile_image)
                            <img src="{{ asset('storage/' . $animal->user->profile_image) }}" alt="Seller Image" class="w-full h-full object-cover">
                            @else
                            {{ strtoupper(substr($animal->user->name ?? 'F', 0, 1)) }}
                            @endif
                        </div>

                        <div class="flex-1 space-y-1">
                            <div class="font-medium text-gray-800 text-lg">{{ $animal->user->name ?? 'Unknown Seller' }}</div>
                            <div class="text-sm text-gray-500">{{ $animal->user->email ?? 'Not provided' }}</div>
                            <div class="text-sm text-gray-500">Phone: {{ $animal->user->phone ?? 'Not provided' }}</div>
                            @if($animal->user->location)
                            <div class="text-sm text-gray-500">Location: {{ $animal->user->location }}</div>
                            @endif
                            @if($animal->user->created_at)
                            <div class="text-sm text-gray-500">Member since: {{ $animal->user->created_at->format('M Y') }}</div>
                            @endif
                            @if(isset($totalListings))
                            <div class="text-sm text-gray-500">Total listings: {{ $totalListings }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 space-y-2">
                        <!-- Call -->
                        <a href="tel:{{ $animal->user->phone ?? '' }}"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl transition">
                            <i class="fas fa-phone"></i> Contact Seller
                        </a>

                        <!-- Email (optional) -->
                        @if($animal->user->email)
                        <a href="mailto:{{ $animal->user->email }}" target="_blank" rel="noopener noreferrer"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 transition">
                            <i class="fas fa-envelope"></i> Message Seller
                        </a>
                        @endif


                        <!-- WhatsApp (using same phone number) -->
                        @if($animal->user->phone)
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $animal->user->phone) }}" target="_blank"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-xl transition">
                            <i class="fab fa-whatsapp"></i> WhatsApp Seller
                        </a>
                        @endif
                    </div>

                </div>


                <!-- Transporter Selection -->
                <div class="bg-white rounded-3xl p-6 shadow-md">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Select Transporter</h2>

                    <form action="{{ route('interests.store') }}" method="POST" class="space-y-5" x-data="{ selectedTransporterId: '', showModal: false }">
                        @csrf
                        <input type="hidden" name="animal_id" value="{{ $animal->id }}">
                        <input type="hidden" name="seller_id" value="{{ $animal->user->id }}">

                        <!-- Success Message -->
                        @if(session('success'))
                        <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                        @endif

                        <!-- Transporter Selection -->
                        <div>
                            <label for="transporter_id" class="block text-gray-700 font-semibold mb-2">Choose a transporter</label>
                            <select id="transporter_id" name="transporter_id" required
                                x-model="selectedTransporterId"
                                class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500 focus:outline-none transition">
                                <option value="">Select a transporter</option>
                                @foreach($transporters as $transporter)
                                <option value="{{ $transporter->id }}">
                                    {{ $transporter->name }} @if($transporter->vehicle_type) — {{ $transporter->vehicle_type }} @endif
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Optional Notes -->
                        <div>
                            <label for="notes" class="block text-gray-700 font-semibold mb-2">Additional Notes</label>
                            <textarea id="notes" name="notes" rows="3"
                                class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500 focus:outline-none transition"
                                placeholder="Add any instructions or preferences..."></textarea>
                        </div>

                        <!-- View Transporter Details Button -->
                        <div x-show="selectedTransporterId" class="mt-3">
                            <button type="button" @click="showModal = true"
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition">
                                View Transporter Details
                            </button>
                        </div>

                        <!-- Modal -->
                        <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                            <div class="bg-white rounded-2xl p-6 w-11/12 max-w-md relative" @click.away="showModal = false">
                                <h2 class="text-xl font-semibold mb-4">Transporter Details</h2>

                                <template x-for="transporter in {{ Js::from($transporters) }}" :key="transporter.id">
                                    <div x-show="transporter.id == selectedTransporterId" class="space-y-2">
                                        <p><strong>Name:</strong> <span x-text="transporter.name"></span></p>
                                        <p x-show="transporter.vehicle_type"><strong>Vehicle:</strong> <span x-text="transporter.vehicle_type"></span></p>
                                        <p x-show="transporter.license_number"><strong>License:</strong> <span x-text="transporter.license_number"></span></p>
                                        <p x-show="transporter.experience"><strong>Experience:</strong> <span x-text="transporter.experience + ' years'"></span></p>
                                        <p x-show="transporter.phone"><strong>Phone:</strong> <span x-text="transporter.phone"></span></p>
                                        <p x-show="transporter.whatsapp"><strong>WhatsApp:</strong> <span x-text="transporter.whatsapp"></span></p>
                                        <p x-show="transporter.notes"><strong>Notes:</strong> <span x-text="transporter.notes"></span></p>
                                    </div>
                                </template>

                                <button type="button" @click="showModal = false"
                                    class="mt-4 px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded-xl">Close</button>
                            </div>
                        </div>
                        <!-- Quantity Selection -->
                        <div>
                            <label for="quantity" class="block text-gray-700 font-semibold mb-2">
                                How many?
                            </label>
                            <input type="number" id="quantity" name="quantity" min="1" value="1" required
                                class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500 focus:outline-none transition"
                                placeholder="Enter quantity">
                        </div>


                        <!-- Action Buttons -->
                        <div class="grid gap-3 mt-4">
                            <button type="submit" name="interest_type" value="visit"
                                class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition duration-300">
                                <i class="fas fa-eye mr-2"></i> Interested to See Physically
                            </button>

                            <button
                                onclick="openMpesaModal()"
                                class="bg-green-600 text-white font-semibold px-6 py-3 rounded-xl hover:bg-green-700 shadow-md transition">
                                Buy via M-Pesa
                            </button>




                        </div>
                    </form>
                </div>



                <!-- Safety Tips -->
                <div class="bg-white rounded-3xl p-6 shadow-sm mt-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-shield-alt text-green-600"></i> Safety Tips
                    </h2>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 text-sm">
                        @foreach($safetyTips as $tip)
                        <li>{{ $tip->tip }}</li>
                        @endforeach
                    </ul>
                </div>


                <!-- Back Button -->
                <div class="flex justify-end">
                    <a href="{{ route('home') }}" class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-xl transition duration-300">
                        Back to Listings
                    </a>
                </div>

            </div>

        </div>
    </div>

    <!-- Mpesa Modal Background -->
    <div id="mpesaModal"
        class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

        <div class="bg-white w-11/12 max-w-md rounded-2xl shadow-lg p-6 relative">

            <!-- Close Button -->
            <button onclick="closeMpesaModal()"
                class="absolute top-3 right-3 text-gray-600 hover:text-black text-xl">
                ✕
            </button>

            <h2 class="text-xl font-bold text-gray-800 mb-4">Confirm Purchase</h2>

            <p class="text-gray-600 text-sm mb-2">You're buying:</p>

            <!-- Livestock Summary -->
            <div class="bg-gray-100 p-4 rounded-xl mb-4">
                <div class="flex justify-between font-semibold text-gray-700">
                    <span>{{ $animal->title ?? optional($animal->breed)->name }}</span>
                    <span>KSh {{ number_format($animal->price) }}</span>
                </div>
            </div>

            <!-- Mpesa Form -->
            <form id="mpesaForm" action="{{ route('mpesa.stk.push') }}" method="POST">
                @csrf

                <input type="hidden" name="amount" value="{{ intval($animal->price) }}">

                <input type="hidden" name="livestock_id" value="{{ $animal->id }}">

                <!-- Phone Input -->
                <label class="block text-gray-700 font-medium mb-1">Phone Number</label>
                <input type="text"
                    name="phone"
                    placeholder="e.g. 07xxxxxxxx"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 mb-4 
                          focus:ring-2 focus:ring-green-600 focus:outline-none">

                <!-- Pay Button -->
                <button type="submit"
                    class="w-full bg-green-600 text-white font-semibold py-3 rounded-xl 
                           hover:bg-green-700 transition shadow">
                    Pay Now via M-Pesa
                </button>
            </form>

            <p class="text-xs text-gray-500 mt-3">
                You will receive an STK push on your phone to complete the payment.
            </p>
        </div>
    </div>

    <!-- Modal JS -->
    <script>
        function openMpesaModal() {
            const modal = document.getElementById('mpesaModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeMpesaModal() {
            const modal = document.getElementById('mpesaModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>


</section>

<style>
    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .hide-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<!-- format me not -->
<script>
    let galleryImages = [
        @foreach(json_decode($animal -> gallery_images ?? '[]', true) as $image)
        "{{ asset('storage/' . $image) }}",
        @endforeach
    ];
    let currentIndex = 0;

    function showImage(index) {
        const mainImage = document.getElementById('mainImage');
        mainImage.src = galleryImages[index];
        currentIndex = index;
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
        showImage(currentIndex);
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % galleryImages.length;
        showImage(currentIndex);
    }
</script>


@endsection