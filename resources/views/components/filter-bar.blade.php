@props(['filters' => [], 'action' => ''])

<form action="{{ $action }}" method="GET" class="bg-white p-5 lg:p-6 rounded-2xl lg:rounded-[24px] border border-slate-200/60 mb-6 lg:mb-8 shadow-lg shadow-slate-200/50">
    <div class="flex flex-col lg:flex-row flex-wrap items-stretch lg:items-end gap-4 lg:gap-6">
        @foreach($filters as $filter)
            <div class="flex-1 min-w-0 lg:min-w-[200px]">
                <label for="{{ $filter['name'] }}" class="block text-[10px] font-black text-text/40 mb-2 uppercase tracking-widest ml-1">
                    {{ $filter['label'] }}
                </label>
                
                @if($filter['type'] === 'select')
                    <div class="relative group">
                        <select name="{{ $filter['name'] }}" id="{{ $filter['name'] }}" 
                            class="w-full pl-4 pr-10 py-2.5 bg-slate-50/50 border border-primary/10 rounded-xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all appearance-none">
                            <option value="">Semua {{ $filter['label'] }}</option>
                            @foreach($filter['options'] as $value => $label)
                                <option value="{{ $value }}" {{ request($filter['name']) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-text/30">
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </div>
                    </div>
                @elseif($filter['type'] === 'date')
                    <div class="relative group">
                        <input type="date" name="{{ $filter['name'] }}" id="{{ $filter['name'] }}" 
                            value="{{ request($filter['name']) }}"
                            class="w-full px-4 py-2 bg-slate-50/50 border border-primary/10 rounded-xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all">
                    </div>
                @else
                    <div class="relative group">
                        <input type="text" name="{{ $filter['name'] }}" id="{{ $filter['name'] }}" 
                            value="{{ request($filter['name']) }}"
                            placeholder="{{ $filter['placeholder'] ?? 'Cari...' }}"
                            class="w-full px-4 py-2 bg-slate-50/50 border border-primary/10 rounded-xl text-sm font-bold text-primary-dark focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all">
                    </div>
                @endif
            </div>
        @endforeach

        <div class="flex flex-col sm:flex-row gap-3 mt-2 lg:mt-0">
            <button type="submit" class="flex-1 lg:flex-none px-6 lg:px-8 py-2.5 bg-primary text-white rounded-xl text-xs font-black uppercase tracking-widest hover:bg-primary-dark transition-all shadow-lg shadow-primary/20 active:scale-95 flex items-center justify-center gap-2">
                <i data-lucide="filter" class="w-4 h-4"></i> Filter
            </button>
            <a href="{{ $action }}" class="flex-1 lg:flex-none px-6 lg:px-8 py-2.5 bg-slate-50 text-text/40 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-red-50 hover:text-red-500 transition-all active:scale-95 flex items-center justify-center gap-2 border border-primary/5">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i> Reset
            </a>
        </div>
    </div>
</form>

<script>
    lucide.createIcons();
</script>
