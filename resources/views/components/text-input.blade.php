@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-[#111111] border border-[#2a2a2a] text-[#f0f0f0] rounded-md px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 transition w-full']) }}>
