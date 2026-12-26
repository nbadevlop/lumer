<div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100">
    <h2 class="text-2xl font-bold text-gray-800">Selamat Datang, {{ auth()->user()->email }}!</h2>
    <p class="text-gray-600 mt-2">Ini adalah pusat kendali SIAKAD LUMINAR. Anda masuk sebagai <strong class="text-blue-600">{{ auth()->user()->role }}</strong>.</p>
</div>