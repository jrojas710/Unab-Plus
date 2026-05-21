@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'bg-gray-50 border-gray-200 text-gray-900 text-sm rounded-2xl focus:ring-[#ff6b00] focus:border-[#ff6b00] block w-full p-4 transition-all duration-300 placeholder:text-gray-300 font-medium']) !!}>