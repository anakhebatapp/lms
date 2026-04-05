@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
    class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 animate-fade-in-down">
    <span class="text-2xl">🎉</span>
    <div>
        <h4 class="font-bold">Berhasil!</h4>
        <p class="text-sm opacity-90">{{ session('success') }}</p>
    </div>
    <button @click="show = false" class="text-white hover:text-green-200">✕</button>
</div>
@endif

@if(session('error'))
<div x-data="{ show: true }" x-show="show" 
    class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 animate-shake">
    <span class="text-2xl">⚠️</span>
    <div>
        <h4 class="font-bold">Terjadi Kesalahan</h4>
        <p class="text-sm opacity-90">{{ session('error') }}</p>
    </div>
    <button @click="show = false" class="text-white hover:text-red-200">✕</button>
</div>
@endif

@if(session('info'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
    class="fixed top-4 right-4 z-50 bg-blue-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 animate-fade-in-down">
    <span class="text-2xl">ℹ️</span>
    <div>
        <h4 class="font-bold">Informasi</h4>
        <p class="text-sm opacity-90">{{ session('info') }}</p>
    </div>
    <button @click="show = false" class="text-white hover:text-blue-200">✕</button>
</div>
@endif

<style>
    @keyframes fade-in-down {
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down {
        animation: fade-in-down 0.5s ease-out;
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }
</style>
