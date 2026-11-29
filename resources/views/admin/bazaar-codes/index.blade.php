@extends('layouts.app')
@section('content')
<div class="py-10">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gold">← Admin dashboard</a>
    <h1 class="mt-3 font-display text-5xl">Bazaar Access Codes</h1>

    @if(!$event)
        <div class="mt-6 rounded-2xl border border-gold/20 bg-black/20 p-5 text-cream/70">
            No active event found. Activate an event to manage its bazaar codes.
        </div>
    @else

    @if(session('success'))
        <p class="mt-4 rounded-xl bg-green-900/40 px-4 py-3 text-sm text-green-300">{{ session('success') }}</p>
    @endif
    @if($errors->has('code'))
        <p class="mt-4 rounded-xl bg-red-900/40 px-4 py-3 text-sm text-red-300">{{ $errors->first('code') }}</p>
    @endif

    {{-- Generate codes form --}}
    <form method="POST" action="{{ route('admin.bazaar-codes.store') }}" class="mt-8 rounded-2xl border border-gold/20 p-6" style="background:rgba(0,0,0,0.55)">
        @csrf
        <h2 class="mb-4 text-lg font-semibold">Generate new codes</h2>
        <div class="grid gap-4 md:grid-cols-3">
            <div>
                <label class="mb-1 block text-xs text-cream/60">Assigned name <span class="text-gold">*</span></label>
                <input class="form-input w-full" name="assigned_name" value="{{ old('assigned_name') }}" required maxlength="255" placeholder="e.g. VIP Guest">
                @error('assigned_name')<p class="mt-1 text-xs text-red-300">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1 block text-xs text-cream/60">Assigned email <span class="text-cream/40">(optional)</span></label>
                <input class="form-input w-full" name="assigned_email" type="email" value="{{ old('assigned_email') }}" maxlength="255" placeholder="guest@example.com">
                @error('assigned_email')<p class="mt-1 text-xs text-red-300">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1 block text-xs text-cream/60">Quantity <span class="text-gold">*</span></label>
                <input class="form-input w-full" name="quantity" type="number" min="1" max="100" value="{{ old('quantity', 1) }}" required>
                @error('quantity')<p class="mt-1 text-xs text-red-300">{{ $message }}</p>@enderror
            </div>
        </div>
        <button class="mt-4 rounded-full bg-gold px-7 py-3 font-semibold text-olive">Generate codes</button>
    </form>

    {{-- Filter bar --}}
    <form method="GET" action="{{ route('admin.bazaar-codes.index') }}" class="mt-8 flex flex-wrap gap-3">
        <input class="form-input w-56" name="q" value="{{ request('q') }}" placeholder="Search code / name / email">
        <select class="form-input" name="status">
            <option value="">All statuses</option>
            <option value="available" @selected(request('status') === 'available')>Available</option>
            <option value="linked" @selected(request('status') === 'linked')>Linked</option>
            <option value="unlinked" @selected(request('status') === 'unlinked')>Unlinked (not used)</option>
            <option value="used" @selected(request('status') === 'used')>Used</option>
        </select>
        <button class="rounded-full border border-gold/50 px-5 py-2 text-sm text-gold">Filter</button>
        @if(request('q') || request('status'))
            <a href="{{ route('admin.bazaar-codes.index') }}" class="rounded-full border border-cream/20 px-5 py-2 text-sm text-cream/60">Clear</a>
        @endif
    </form>

    {{-- Codes table --}}
    <div class="mt-5 overflow-x-auto rounded-2xl border border-cream/10">
        <table class="w-full text-left text-sm">
            <thead class="text-cream/60" style="background:rgba(0,0,0,0.65)">
                <tr>
                    <th class="p-4">Code</th>
                    <th class="p-4">Assigned to</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Linked account</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Used by</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($codes as $code)
                    <tr class="border-t border-cream/10">
                        <td class="p-4 font-mono font-bold tracking-widest">{{ $code->code }}</td>
                        <td class="p-4">{{ $code->assigned_name }}</td>
                        <td class="p-4 text-cream/60">{{ $code->assigned_email ?? '—' }}</td>
                        <td class="p-4">
                            @if($code->user)
                                <div class="text-cream/90">{{ $code->user->name }}</div>
                                <div class="text-xs text-cream/50">{{ $code->user->email }}</div>
                            @else
                                <span class="text-cream/40">—</span>
                            @endif
                        </td>
                        <td class="p-4">
                            @if($code->ticket_id)
                                <span class="rounded-full bg-amber-600/25 px-3 py-1 text-xs font-semibold text-amber-300">Used</span>
                            @elseif($code->user_id)
                                <span class="rounded-full bg-blue-600/25 px-3 py-1 text-xs font-semibold text-blue-300">Linked</span>
                            @else
                                <span class="rounded-full bg-green-600/25 px-3 py-1 text-xs font-semibold text-green-300">Available</span>
                            @endif
                        </td>
                        <td class="p-4 text-cream/60">{{ $code->ticket?->user?->name ?? '—' }}</td>
                        <td class="p-4">
                            @if($errors->has('link_'.$code->id))
                                <p class="mb-2 text-xs text-red-300">{{ $errors->first('link_'.$code->id) }}</p>
                            @endif
                            @if(!$code->ticket_id)
                                <div class="flex flex-col gap-2">
                                    @if(!$code->user_id)
                                        <form method="POST" action="{{ route('admin.bazaar-codes.link', $code) }}" class="flex gap-2">
                                            @csrf
                                            <input class="form-input w-44 py-1 text-xs" type="email" name="email_{{ $code->id }}" placeholder="user@email.com" required>
                                            <button class="rounded-full bg-gold/20 px-3 py-1 text-xs font-semibold text-gold">Link</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.bazaar-codes.unlink', $code) }}">
                                            @csrf
                                            <button class="text-xs text-blue-300 underline">Unlink user</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.bazaar-codes.destroy', $code) }}" onsubmit="return confirm('Delete code {{ $code->code }}?')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs text-red-300 underline">Delete</button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-cream/30">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4 text-cream/50">No codes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $codes->links() }}</div>

    @endif
</div>
@push('scripts')
<script>
(function () {
    const searchUrl = '{{ route('admin.users.search') }}';
    let activeBox = null;

    function closeDropdown() {
        if (activeBox) { activeBox.remove(); activeBox = null; }
    }

    function positionBox(box, input) {
        const r = input.getBoundingClientRect();
        box.style.top  = (r.bottom + window.scrollY + 4) + 'px';
        box.style.left = (r.left  + window.scrollX) + 'px';
        box.style.width = Math.max(r.width, 260) + 'px';
    }

    function initAc(input) {
        let currentFetch = null;

        input.addEventListener('input', function () {
            const q = this.value.trim();
            if (q.length < 2) { closeDropdown(); return; }
            if (currentFetch) currentFetch.abort();
            const ctrl = new AbortController();
            currentFetch = ctrl;
            fetch(searchUrl + '?q=' + encodeURIComponent(q), { signal: ctrl.signal })
                .then(r => r.json())
                .then(users => {
                    closeDropdown();
                    if (!users.length) return;

                    const box = document.createElement('div');
                    activeBox = box;
                    box.style.cssText = 'position:absolute;z-index:9999;max-height:220px;overflow-y:auto;border:1px solid rgba(255,255,255,0.15);border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,0.7)';
                    positionBox(box, input);
                    document.body.appendChild(box);

                    users.forEach(u => {
                        const item = document.createElement('div');
                        item.style.cssText = 'padding:8px 12px;cursor:pointer;background:rgba(10,10,10,0.95);transition:background .12s';
                        item.innerHTML = '<span style="color:#d7bd72;font-size:0.85rem">' + u.name + '</span>' +
                                         '<br><span style="color:rgba(255,255,255,0.5);font-size:0.75rem">' + u.email + '</span>';
                        item.addEventListener('mouseenter', () => item.style.background = 'rgba(215,189,114,0.15)');
                        item.addEventListener('mouseleave', () => item.style.background = 'rgba(10,10,10,0.95)');
                        item.addEventListener('mousedown', e => {
                            e.preventDefault();
                            input.value = u.email;
                            closeDropdown();
                        });
                        box.appendChild(item);
                    });
                })
                .catch(() => {});
        });

        input.addEventListener('blur', () => setTimeout(closeDropdown, 150));
        input.addEventListener('keydown', e => { if (e.key === 'Escape') closeDropdown(); });
        window.addEventListener('scroll', () => { if (activeBox) positionBox(activeBox, input); }, { passive: true });
    }

    document.querySelectorAll('input[name^="email_"]').forEach(initAc);
    document.addEventListener('click', e => { if (activeBox && !activeBox.contains(e.target)) closeDropdown(); });
})();
</script>
@endpush

@endsection
