<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🍕 Foodpanda Dashboard
            </h2>
            <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
                🟢 Online
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Card with SSO Status -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    Welcome back, {{ Auth::user()->name }}! 👋
                                </h3>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="bg-green-100 text-green-700 text-xs font-medium px-2 py-0.5 rounded-full">
                                        SSO Active
                                    </span>
                                    <span class="text-gray-500 text-sm">
                                        {{ Auth::user()->email }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-2 rounded-lg">
                            <span class="text-sm text-gray-600">Balance:</span>
                            <span class="text-xl font-bold text-gray-800 ml-2">$24.50</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SSO Success Banner (Green Version) -->
            <div class="bg-gradient-to-r from-green-500 via-emerald-500 to-teal-500 rounded-xl shadow-md overflow-hidden mb-6">
                <div class="p-6 text-white">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="bg-white bg-opacity-30 p-2 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold">SSO Login Successful! 🎉</h3>
                    </div>
                    <p class="opacity-90 ml-12">You were automatically logged in from Ecommerce App without entering your password! Enjoy your meal 🍕</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <div class="text-green-600 text-2xl mb-1">🛵</div>
                    <div class="text-sm text-gray-500">Active Orders</div>
                    <div class="text-xl font-bold text-gray-800">2</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <div class="text-emerald-600 text-2xl mb-1">⭐</div>
                    <div class="text-sm text-gray-500">Favorites</div>
                    <div class="text-xl font-bold text-gray-800">12</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <div class="text-green-500 text-2xl mb-1">🏷️</div>
                    <div class="text-sm text-gray-500">Vouchers</div>
                    <div class="text-xl font-bold text-gray-800">5</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <div class="text-teal-600 text-2xl mb-1">⌛</div>
                    <div class="text-sm text-gray-500">Avg. Delivery</div>
                    <div class="text-xl font-bold text-gray-800">25 min</div>
                </div>
            </div>

            <!-- Search & Filter -->
            <div class="mb-6 flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" 
                               placeholder="Search for restaurants or dishes..." 
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition flex items-center gap-2 text-gray-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filter
                    </button>
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Sort
                    </button>
                </div>
            </div>

            <!-- Section Header -->
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Popular Near You 🔥</h3>
                <a href="#" class="text-green-600 text-sm hover:text-green-700 flex items-center gap-1">
                    View All
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <!-- Food Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['name' => 'Burger King', 'item' => 'Whopper Burger', 'price' => 8.99, 'emoji' => '🍔', 'time' => '20-30 min', 'rating' => 4.5, 'reviews' => 234],
                    ['name' => 'Pizza Hut', 'item' => 'Pepperoni Pizza', 'price' => 12.99, 'emoji' => '🍕', 'time' => '30-40 min', 'rating' => 4.3, 'reviews' => 567],
                    ['name' => 'KFC', 'item' => 'Fried Chicken', 'price' => 7.99, 'emoji' => '🍗', 'time' => '15-25 min', 'rating' => 4.4, 'reviews' => 432],
                ] as $food)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow group">
                    <div class="relative h-32 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <div class="text-6xl transform group-hover:scale-110 transition-transform duration-300">
                            {{ $food['emoji'] }}
                        </div>
                        <div class="absolute top-2 right-2 bg-white px-2 py-1 rounded-full text-xs font-semibold shadow">
                            ⏱ {{ $food['time'] }}
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="font-bold text-gray-800">{{ $food['name'] }}</h4>
                            <div class="flex items-center bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs">
                                <span class="mr-1">⭐</span>
                                {{ $food['rating'] }}
                            </div>
                        </div>
                        <p class="text-gray-500 text-sm mb-2">{{ $food['item'] }}</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xl font-bold text-gray-800">${{ number_format($food['price'], 2) }}</span>
                                <span class="text-xs text-gray-400 ml-1">+ delivery</span>
                            </div>
                            <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm font-medium flex items-center gap-1">
                                <span>Order</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="mt-2 text-xs text-gray-400">
                            🛵 {{ $food['reviews'] }}+ reviews
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Promo Banner (Green Version) -->
            <div class="mt-6 bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl shadow-md overflow-hidden">
                <div class="p-6 text-white flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h4 class="text-xl font-bold mb-1">🍕 First Order Special!</h4>
                        <p class="opacity-90">Get 30% off on your first order + Free delivery</p>
                    </div>
                    <button class="bg-white text-green-600 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                        Order Now
                    </button>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>