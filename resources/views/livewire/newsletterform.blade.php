<div class="max-w-md mx-auto p-6 bg-gray-50 rounded-xl shadow-md">
    <!-- Container sa form, gi-center gamit Tailwind classes-->

    <!-- Newsletter Form -->
    <!--kung mo-submit ang form, tawagon ang subscribe() sa component
         ug dili i-refresh ang page (prevent default). -->
    <form wire:submit.prevent="subscribe" class="space-y-5">

    {{-- Name Input --}}
<div class="space-y-1">
    <label for="name" class="block text-sm font-semibold text-gray-800 tracking-wide">
        👤 Full Name
    </label>
    <input type="text" id="name" wire:model.live="name"
           placeholder="Enter your full name"
           class="w-full p-3 border border-gray-300 rounded-xl shadow-sm
                  focus:outline-none focus:ring-2 focus:ring-indigo-400
                  focus:border-indigo-400 transition duration-200 ease-in-out
                  placeholder-gray-400 text-gray-800">
    @error('name')
        <span class="block text-red-600 text-sm font-medium bg-red-50 px-3 py-1.5 rounded-lg">
            ⚠️ {{ $message }}
        </span>
    @enderror
</div>

{{-- Email Input --}}
<div class="space-y-1">
    <label for="email" class="block text-sm font-semibold text-gray-800 tracking-wide">
        📧 Email Address
    </label>
    <input type="email" id="email" wire:model.live="email"
           placeholder="example@email.com"
           class="w-full p-3 border border-gray-300 rounded-xl shadow-sm
                  focus:outline-none focus:ring-2 focus:ring-pink-400
                  focus:border-pink-400 transition duration-200 ease-in-out
                  placeholder-gray-400 text-gray-800">
    @error('email')
        <span class="block text-red-600 text-sm font-medium bg-red-50 px-3 py-1.5 rounded-lg">
            ⚠️ {{ $message }}
        </span>
    @enderror
</div>


        {{-- Submit Button --}}
        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-indigo-700 hover:to-blue-700 text-white font-semibold px-4 py-3 rounded-lg shadow transition duration-300">
            🚀 Subscribe sa chuy
        </button>
    </form>

    {{-- Success Message (disappears after 5s) --}}
    @if ($successMessage)
        <div x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 5000)"
             x-show="show"
             class="mt-4 p-3 bg-green-500 text-white text-center font-medium rounded-lg shadow">
            {{ $successMessage }}
        </div>
    @endif
</div>
