@props(['headers' => []])

<div class="overflow-x-auto custom-scrollbar">
    <table {{ $attributes->merge(['class' => 'w-full text-left border-separate border-spacing-0 min-w-max']) }}>
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th class="pb-3 lg:pb-5 font-black text-[10px] lg:text-xs uppercase tracking-widest text-text/40 px-4 lg:px-6 border-b border-primary/5">{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="text-xs lg:text-sm">
            {{ $slot }}
        </tbody>
    </table>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(21, 128, 61, 0.1);
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(21, 128, 61, 0.2);
    }
</style>
