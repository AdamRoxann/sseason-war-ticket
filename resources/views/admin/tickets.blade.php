@extends('layouts.app')
@section('content')
<div class="py-10">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gold">← Admin dashboard</a>
    <h1 class="mt-3 font-display text-5xl">Tickets & QR codes</h1>

    <form class="mt-6 flex flex-wrap gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Search ticket code, attendee or email" class="form-input">
        <select name="status" class="form-input w-auto">
            <option value="">All statuses</option>
            <option value="pending_validation" @selected(request('status') === 'pending_validation')>Pending validation</option>
            <option value="issued" @selected(request('status') === 'issued')>Issued</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
            <option value="checked_in" @selected(request('status') === 'checked_in')>Checked in</option>
        </select>
        <button class="rounded-xl bg-gold px-5 font-semibold text-olive">Search</button>
    </form>

    @if(session('success'))
        <p class="mt-4 rounded-xl bg-green-900/40 px-4 py-3 text-sm text-green-300">{{ session('success') }}</p>
    @endif

    <div class="mt-6 overflow-x-auto rounded-2xl border border-cream/10">
        <table class="w-full text-left text-sm">
            <thead class="text-cream/60" style="background:rgba(0,0,0,0.65)">
                <tr>
                    <th class="p-4">Attendee</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Tier</th>
                    <th class="p-4">Ticket code</th>
                    <th class="p-4">Purchase proof</th>
                    <th class="p-4">ID document</th>
                    <th class="p-4">NIK</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Issued</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                <tr class="border-t border-cream/10 align-middle">
                    <td class="p-4">{{ $ticket->user?->name }}</td>
                    <td class="p-4">{{ $ticket->user?->email }}</td>
                    <td class="p-4">{{ $ticket->category?->name }}</td>
                    <td class="p-4">
                        <div class="font-mono text-xs">{{ $ticket->public_code }}</div>
                        @if($ticket->qr_path)
                            <a class="mt-1 inline-block text-xs text-gold underline" target="_blank" href="{{ Storage::disk('public')->url($ticket->qr_path) }}">Open QR</a>
                        @endif
                    </td>
                    <td class="p-4">
                        @if($ticket->proof_path)
                            @php $ext = strtolower(pathinfo($ticket->proof_path, PATHINFO_EXTENSION)); @endphp
                            @if(in_array($ext, ['jpg','jpeg','png','webp']))
                                <a href="{{ Storage::disk('public')->url($ticket->proof_path) }}" target="_blank">
                                    <img src="{{ Storage::disk('public')->url($ticket->proof_path) }}" alt="Proof" class="h-16 w-16 rounded-lg object-cover ring-1 ring-cream/20 hover:ring-gold">
                                </a>
                            @else
                                <a class="text-xs text-gold underline" target="_blank" href="{{ Storage::disk('public')->url($ticket->proof_path) }}">View PDF</a>
                            @endif
                        @else
                            <span class="text-xs text-cream/30">—</span>
                        @endif
                    </td>
                    <td class="p-4">
                        @if($ticket->user?->id_proof_path)
                            @php $idExt = strtolower(pathinfo($ticket->user->id_proof_path, PATHINFO_EXTENSION)); @endphp
                            @if(in_array($idExt, ['jpg','jpeg','png','webp']))
                                <a href="{{ Storage::disk('public')->url($ticket->user->id_proof_path) }}" target="_blank">
                                    <img src="{{ Storage::disk('public')->url($ticket->user->id_proof_path) }}" alt="ID" class="h-16 w-16 rounded-lg object-cover ring-1 ring-cream/20 hover:ring-gold">
                                </a>
                            @else
                                <a class="text-xs text-gold underline" target="_blank" href="{{ Storage::disk('public')->url($ticket->user->id_proof_path) }}">View PDF</a>
                            @endif
                        @else
                            <span class="text-xs text-cream/30">—</span>
                        @endif
                    </td>
                    <td class="p-4 font-mono text-xs">{{ $ticket->user?->nik ?? '—' }}</td>
                    <td class="p-4">
                        @php
                            $badgeClass = match($ticket->status) {
                                'pending_validation' => 'bg-amber-500/20 text-amber-300',
                                'issued'             => 'bg-green-500/20 text-green-300',
                                'rejected'           => 'bg-red-500/20 text-red-300',
                                'checked_in'         => 'bg-blue-500/20 text-blue-300',
                                default              => 'bg-cream/10 text-cream/60',
                            };
                        @endphp
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $badgeClass }}">{{ str_replace('_', ' ', $ticket->status) }}</span>
                    </td>
                    <td class="p-4 text-xs">{{ $ticket->created_at->format('d M Y H:i') }}</td>
                    <td class="p-4">
                        @if($ticket->status === 'pending_validation')
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.tickets.validate', $ticket) }}">
                                    @csrf
                                    <button class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-500">Validate</button>
                                </form>
                                <form method="POST" action="{{ route('admin.tickets.reject', $ticket) }}">
                                    @csrf
                                    <button class="rounded-lg bg-red-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-600" onclick="return confirm('Reject this proof? The user will need to re-enter the ticket war.')">Reject</button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs text-cream/30">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="p-4 text-cream/50">No tickets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $tickets->links() }}</div>
</div>
@endsection
