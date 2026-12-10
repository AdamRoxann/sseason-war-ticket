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
            <option value="hold" @selected(request('status') === 'hold')>Hold</option>
        </select>
        <select name="ktp_status" class="form-input w-auto">
            <option value="">All KTP statuses</option>
            <option value="verified"   @selected(request('ktp_status') === 'verified')>Verified</option>
            <option value="adjusted"   @selected(request('ktp_status') === 'adjusted')>Adjusted</option>
            <option value="unverified" @selected(request('ktp_status') === 'unverified')>Unverified</option>
            <option value="pending"    @selected(request('ktp_status') === 'pending')>Pending</option>
        </select>
        <select name="sort" class="form-input w-auto">
            <option value="newest"             @selected(request('sort','newest') === 'newest')>Newest first</option>
            <option value="oldest"             @selected(request('sort') === 'oldest')>Oldest first</option>
            <option value="updated"            @selected(request('sort') === 'updated')>Recently changed</option>
            <option value="wristband_linked"   @selected(request('sort') === 'wristband_linked')>Wristband linked first</option>
            <option value="wristband_unlinked" @selected(request('sort') === 'wristband_unlinked')>Wristband not linked first</option>
        </select>
        <button class="rounded-xl bg-gold px-5 font-semibold text-olive">Search</button>
        <span class="self-center text-sm text-cream/50">{{ number_format($tickets->total()) }} result{{ $tickets->total() === 1 ? '' : 's' }}</span>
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
                    <th class="p-4">KTP Status</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Wristband</th>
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
                                <img src="{{ Storage::disk('public')->url($ticket->proof_path) }}"
                                     alt="Proof"
                                     class="h-16 w-16 rounded-lg object-cover ring-1 ring-cream/20 hover:ring-gold cursor-pointer proof-img-btn"
                                     data-src="{{ Storage::disk('public')->url($ticket->proof_path) }}"
                                     data-title="Bukti Pembayaran — {{ $ticket->user?->name }}"
                                     data-status="{{ $ticket->status }}"
                                     data-ktp-status="{{ $ticket->user?->ktp_status ?? '' }}"
                                     data-ktp-src="{{ $ticket->user?->id_proof_path ? Storage::disk('public')->url($ticket->user->id_proof_path) : '' }}"
                                     data-ktp-is-pdf="{{ $ticket->user?->id_proof_path && strtolower(pathinfo($ticket->user->id_proof_path, PATHINFO_EXTENSION)) === 'pdf' ? '1' : '0' }}"
                                     data-nik="{{ $ticket->user?->nik ?? '' }}"
                                     data-user-id="{{ $ticket->user?->id ?? '' }}"
                                     data-validate-url="{{ route('admin.tickets.validate', $ticket) }}"
                                     data-reupload-url="{{ route('admin.tickets.decline-reupload', $ticket) }}"
                                     data-reject-url="{{ route('admin.tickets.reject', $ticket) }}"
                                     data-hold-url="{{ route('admin.tickets.hold', $ticket) }}"
                                     data-status-url="{{ route('admin.tickets.status', $ticket) }}">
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
                                <img src="{{ Storage::disk('public')->url($ticket->user->id_proof_path) }}"
                                     alt="ID"
                                     class="h-16 w-16 rounded-lg object-cover ring-1 ring-cream/20 hover:ring-gold cursor-pointer ktp-img-btn"
                                     data-src="{{ Storage::disk('public')->url($ticket->user->id_proof_path) }}"
                                     data-name="{{ $ticket->user?->name }}"
                                     data-nik="{{ $ticket->user?->nik ?? '' }}"
                                     data-user-id="{{ $ticket->user?->id }}"
                                     data-ktp-status="{{ $ticket->user?->ktp_status ?? '' }}">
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
                            $ktpStatus = $ticket->user?->ktp_status;
                            [$ktpBg, $ktpColor, $ktpLabel] = match($ktpStatus) {
                                'verified'   => ['#166534', '#86efac', 'Verified'],
                                'adjusted'   => ['#1e3a5f', '#93c5fd', 'Adjusted'],
                                'unverified' => ['#7f1d1d', '#fca5a5', 'Unverified'],
                                default      => ['rgba(255,255,255,0.06)', 'rgba(244,236,215,0.3)', 'Pending'],
                            };
                        @endphp
                        <span style="display:inline-block;padding:0.2rem 0.6rem;border-radius:9999px;font-size:0.7rem;font-weight:600;background:{{ $ktpBg }};color:{{ $ktpColor }}">{{ $ktpLabel }}</span>
                    </td>
                    <td class="p-4">
                        @php
                            $badgeClass = match($ticket->status) {
                                'pending_validation' => 'bg-amber-500/20 text-amber-300',
                                'issued'             => 'bg-green-500/20 text-green-300',
                                'rejected'           => 'bg-red-500/20 text-red-300',
                                'checked_in'         => 'bg-blue-500/20 text-blue-300',
                                'hold'             => 'bg-purple-500/20 text-purple-300',
                                default              => 'bg-cream/10 text-cream/60',
                            };
                        @endphp
                        @php $statusLabel = ['pending_validation'=>'pending validation','issued'=>'issued','rejected'=>'rejected','checked_in'=>'checked in','hold'=>'Hold'][$ticket->status] ?? str_replace('_',' ',$ticket->status); @endphp
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $badgeClass }}">{{ $statusLabel }}</span>
                    </td>
                    <td class="p-4">
                        @if($ticket->wristband)
                            <span style="display:inline-block;padding:0.2rem 0.6rem;border-radius:9999px;font-size:0.7rem;font-weight:600;background:#14532d;color:#86efac">✓ Linked</span>
                            <p class="mt-1 text-xs font-mono" style="color:rgba(244,236,215,0.75)">{{ $ticket->wristband->qr_code }}</p>
                            <form method="POST" action="{{ route('admin.tickets.unlink-wristband', $ticket) }}" style="margin-top:0.35rem">
                                @csrf
                                <button type="submit" onclick="return confirm('Unlink wristband {{ $ticket->wristband->qr_code }} from this ticket?')"
                                    style="padding:0.15rem 0.55rem;border-radius:0.4rem;font-size:0.65rem;font-weight:600;background:rgba(185,28,28,0.3);color:#fca5a5;border:1px solid rgba(185,28,28,0.5);cursor:pointer">Unlink</button>
                            </form>
                        @else
                            <span class="text-xs text-cream/30">—</span>
                        @endif
                    </td>
                    <td class="p-4 text-xs">{{ $ticket->created_at->format('d M Y H:i') }}</td>
                    <td class="p-4">
                        <div style="display:flex;flex-direction:column;gap:0.4rem;min-width:120px">
                        <form method="POST" action="{{ route('admin.tickets.unlink', $ticket) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Unlink ticket {{ $ticket->public_code }} from {{ addslashes($ticket->user?->name) }}?\n\nThis will permanently delete the ticket and free up their slot.')"
                                style="width:100%;padding:0.35rem 0.75rem;border-radius:0.5rem;background:rgba(185,28,28,0.25);color:#fca5a5;font-size:0.7rem;font-weight:600;border:1px solid rgba(185,28,28,0.4);cursor:pointer;white-space:nowrap"
                                onmouseover="this.style.background='rgba(185,28,28,0.5)'" onmouseout="this.style.background='rgba(185,28,28,0.25)'">✕ Unlink Ticket</button>
                        </form>
                        @if(in_array($ticket->status, ['pending_validation', 'hold', 'rejected']))
                            <form method="POST" action="{{ route('admin.tickets.validate', $ticket) }}">
                                @csrf
                                <button style="width:100%;padding:0.35rem 0.75rem;border-radius:0.5rem;background:#16a34a;color:#fff;font-size:0.7rem;font-weight:600;border:none;cursor:pointer;white-space:nowrap" onmouseover="this.style.background='#15803d'" onmouseout="this.style.background='#16a34a'">✓ Validate</button>
                            </form>
                            <button type="button"
                                style="width:100%;padding:0.35rem 0.75rem;border-radius:0.5rem;background:#d97706;color:#fff;font-size:0.7rem;font-weight:600;border:none;cursor:pointer;white-space:nowrap"
                                onmouseover="this.style.background='#b45309'" onmouseout="this.style.background='#d97706'"
                                onclick="openReuploadModal('{{ route('admin.tickets.decline-reupload', $ticket) }}')">↩ Reupload</button>
                            @if($ticket->status !== 'hold')
                            <form method="POST" action="{{ route('admin.tickets.hold', $ticket) }}">
                                @csrf
                                <button style="width:100%;padding:0.35rem 0.75rem;border-radius:0.5rem;background:#7c3aed;color:#fff;font-size:0.7rem;font-weight:600;border:none;cursor:pointer;white-space:nowrap" onmouseover="this.style.background='#6d28d9'" onmouseout="this.style.background='#7c3aed'">Hold</button>
                            </form>
                            @endif
                            @if($ticket->status !== 'rejected')
                            <form method="POST" action="{{ route('admin.tickets.reject', $ticket) }}">
                                @csrf
                                <button style="width:100%;padding:0.35rem 0.75rem;border-radius:0.5rem;background:#b91c1c;color:#fff;font-size:0.7rem;font-weight:600;border:none;cursor:pointer;white-space:nowrap" onmouseover="this.style.background='#991b1b'" onmouseout="this.style.background='#b91c1c'" onclick="return confirm('Reject this ticket permanently?')">✕ Reject</button>
                            </form>
                            @endif
                        @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="11" class="p-4 text-cream/50">No tickets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $tickets->links() }}</div>
</div>

{{-- Image lightbox (proof / generic) with prev/next --}}
<div id="img-modal" onclick="closeImgModal()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.88);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:1rem">
    {{-- Prev button --}}
    <button id="img-modal-prev" onclick="event.stopPropagation();proofNav(-1)" style="position:absolute;left:1rem;top:50%;transform:translateY(-50%);background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#f4ecd7;font-size:1.5rem;cursor:pointer;padding:0.5rem 0.9rem;border-radius:0.75rem;z-index:1">‹</button>
    {{-- Next button --}}
    <button id="img-modal-next" onclick="event.stopPropagation();proofNav(1)"  style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#f4ecd7;font-size:1.5rem;cursor:pointer;padding:0.5rem 0.9rem;border-radius:0.75rem;z-index:1">›</button>

    <div onclick="event.stopPropagation()" style="max-width:1100px;width:100%;background:rgba(20,20,10,0.98);border:1px solid rgba(215,189,114,0.2);border-radius:1.25rem;overflow:hidden">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,0.08)">
            <div>
                <p id="img-modal-title" style="font-size:0.875rem;font-weight:600;color:#f4ecd7;margin:0"></p>
                <div style="display:flex;align-items:center;gap:0.5rem;margin-top:4px;flex-wrap:wrap">
                    <span id="img-modal-nik" style="font-size:0.72rem;font-family:monospace;color:#d7bd72"></span>
                    <span id="img-modal-ktp-badge" style="display:none;padding:0.15rem 0.55rem;border-radius:9999px;font-size:0.65rem;font-weight:600"></span>
                    <span id="img-modal-counter" style="font-size:0.7rem;color:rgba(244,236,215,0.4)"></span>
                </div>
            </div>
            <div style="display:flex;gap:0.5rem;align-items:center">
                <span style="font-size:0.65rem;color:rgba(244,236,215,0.3);margin-right:0.25rem">Resi</span>
                <button onclick="rotateImg(-90)" style="background:rgba(255,255,255,0.07);border:none;color:rgba(244,236,215,0.6);font-size:1rem;cursor:pointer;padding:0.3rem 0.6rem;border-radius:0.5rem">↺</button>
                <button onclick="rotateImg(90)"  style="background:rgba(255,255,255,0.07);border:none;color:rgba(244,236,215,0.6);font-size:1rem;cursor:pointer;padding:0.3rem 0.6rem;border-radius:0.5rem">↻</button>
                <span style="font-size:0.65rem;color:rgba(244,236,215,0.3);margin-left:0.5rem;margin-right:0.25rem">KTP</span>
                <button onclick="rotateKtpSide(-90)" style="background:rgba(255,255,255,0.07);border:none;color:rgba(244,236,215,0.6);font-size:1rem;cursor:pointer;padding:0.3rem 0.6rem;border-radius:0.5rem">↺</button>
                <button onclick="rotateKtpSide(90)"  style="background:rgba(255,255,255,0.07);border:none;color:rgba(244,236,215,0.6);font-size:1rem;cursor:pointer;padding:0.3rem 0.6rem;border-radius:0.5rem">↻</button>
                <button onclick="closeImgModal()" style="background:none;border:none;color:rgba(244,236,215,0.5);font-size:1.5rem;cursor:pointer;line-height:1;margin-left:0.5rem">&times;</button>
            </div>
        </div>
        <div style="padding:1.25rem">
            <div style="display:flex;gap:1rem;align-items:flex-start">
                {{-- Resi panel --}}
                <div style="flex:1;min-width:0;display:flex;flex-direction:column;gap:0.75rem">
                    <p style="margin:0;font-size:0.7rem;font-weight:600;color:rgba(244,236,215,0.4);text-transform:uppercase;letter-spacing:0.08em">Bukti Resi</p>
                    <img id="img-modal-src" src="" alt="" style="width:100%;border-radius:0.75rem;object-fit:contain;max-height:55vh;transition:transform 0.3s ease">
                    <div id="img-modal-actions" style="display:none;flex-direction:column;gap:0.5rem">
                        <div style="display:flex;gap:0.5rem">
                            <button type="button" onclick="event.stopPropagation();proofValidate()"
                                style="flex:1;padding:0.5rem 0.75rem;border-radius:0.6rem;background:#16a34a;color:#fff;font-size:0.75rem;font-weight:600;border:none;cursor:pointer">✓ Validate</button>
                            <button id="proof-btn-reupload" type="button" onclick="event.stopPropagation();proofReupload()"
                                style="flex:1;padding:0.5rem 0.75rem;border-radius:0.6rem;background:#d97706;color:#fff;font-size:0.75rem;font-weight:600;border:none;cursor:pointer">↩ Reupload</button>
                            <button id="proof-btn-hold" type="button" onclick="event.stopPropagation();proofHold()"
                                style="flex:1;padding:0.5rem 0.75rem;border-radius:0.6rem;background:#7c3aed;color:#fff;font-size:0.75rem;font-weight:600;border:none;cursor:pointer">Hold</button>
                            <button type="button" onclick="event.stopPropagation();proofReject()"
                                style="flex:1;padding:0.5rem 0.75rem;border-radius:0.6rem;background:#b91c1c;color:#fff;font-size:0.75rem;font-weight:600;border:none;cursor:pointer">✕ Reject</button>
                        </div>
                        <p id="img-modal-action-msg" style="margin:0;font-size:0.72rem;color:#d7bd72;min-height:1em"></p>
                    </div>
                </div>
                {{-- KTP panel --}}
                <div style="flex:1;min-width:0;display:flex;flex-direction:column;gap:0.75rem">
                    <p style="margin:0;font-size:0.7rem;font-weight:600;color:rgba(244,236,215,0.4);text-transform:uppercase;letter-spacing:0.08em">KTP</p>
                    <img id="img-modal-ktp-src" src="" alt="KTP" style="width:100%;border-radius:0.75rem;object-fit:contain;max-height:55vh;transition:transform 0.3s ease">
                    <div id="img-modal-ktp-pdf" style="display:none;padding:2rem 0;text-align:center">
                        <a id="img-modal-ktp-pdf-link" href="#" target="_blank"
                            style="display:inline-block;padding:0.6rem 1.5rem;border-radius:0.75rem;border:1px solid rgba(215,189,114,0.4);background:rgba(215,189,114,0.08);color:#d7bd72;font-size:0.85rem;font-weight:600;text-decoration:none">
                            ↗ Lihat PDF KTP
                        </a>
                    </div>
                    <p id="img-modal-ktp-none" style="display:none;font-size:0.8rem;color:rgba(244,236,215,0.3);text-align:center;padding:2rem 0">Tidak ada KTP</p>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;flex-wrap:wrap">
                        <div style="display:flex;gap:0.5rem;align-items:center">
                            <button type="button" onclick="event.stopPropagation();proofKtpSetStatus('verified')"
                                style="padding:0.4rem 0.9rem;border-radius:0.6rem;border:none;background:#16a34a;color:#fff;font-size:0.72rem;font-weight:600;cursor:pointer">✓ Verify KTP</button>
                            <button type="button" onclick="event.stopPropagation();proofKtpSetStatus('unverified')"
                                style="padding:0.4rem 0.9rem;border-radius:0.6rem;border:none;background:#b91c1c;color:#fff;font-size:0.72rem;font-weight:600;cursor:pointer">✕ Unverify KTP</button>
                            <span id="proof-ktp-status-msg" style="font-size:0.7rem;color:#d7bd72"></span>
                        </div>
                        <a id="proof-modal-edit" href="#" style="font-size:0.75rem;font-weight:600;color:#d7bd72;text-decoration:none;border:1px solid rgba(215,189,114,0.3);padding:0.35rem 0.85rem;border-radius:0.6rem;background:rgba(215,189,114,0.08);white-space:nowrap">✎ Edit User</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- KTP lightbox (with name, NIK, edit link) --}}
<div id="ktp-modal" onclick="closeKtpModal()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.88);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:1rem">
    <div onclick="event.stopPropagation()" style="max-width:700px;width:100%;background:rgba(20,20,10,0.98);border:1px solid rgba(215,189,114,0.2);border-radius:1.25rem;overflow:hidden">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,0.08)">
            <div>
                <p id="ktp-modal-name" style="font-size:0.875rem;font-weight:600;color:#f4ecd7;margin:0"></p>
                <p id="ktp-modal-nik"  style="font-size:0.75rem;font-family:monospace;color:#d7bd72;margin-top:2px"></p>
            </div>
            <div style="display:flex;gap:0.5rem;align-items:center">
                <button onclick="rotateKtpImg(-90)" style="background:rgba(255,255,255,0.07);border:none;color:rgba(244,236,215,0.6);font-size:1rem;cursor:pointer;padding:0.3rem 0.6rem;border-radius:0.5rem">↺</button>
                <button onclick="rotateKtpImg(90)"  style="background:rgba(255,255,255,0.07);border:none;color:rgba(244,236,215,0.6);font-size:1rem;cursor:pointer;padding:0.3rem 0.6rem;border-radius:0.5rem">↻</button>
                <button onclick="closeKtpModal()" style="background:none;border:none;color:rgba(244,236,215,0.5);font-size:1.5rem;cursor:pointer;line-height:1;margin-left:0.25rem">&times;</button>
            </div>
        </div>
        <div style="padding:1.25rem">
            <img id="ktp-modal-src" src="" alt="KTP" style="width:100%;border-radius:0.75rem;object-fit:contain;max-height:60vh;transition:transform 0.3s ease">
            <div style="margin-top:1rem;display:flex;align-items:center;justify-content:space-between;gap:0.75rem;flex-wrap:wrap">
                <div style="display:flex;gap:0.5rem">
                    <button id="ktp-verify-btn" onclick="ktpSetStatus('verified')"
                        style="padding:0.4rem 1rem;border-radius:0.6rem;border:none;background:#16a34a;color:#fff;font-size:0.75rem;font-weight:600;cursor:pointer">✓ Verify</button>
                    <button id="ktp-unverify-btn" onclick="ktpSetStatus('unverified')"
                        style="padding:0.4rem 1rem;border-radius:0.6rem;border:none;background:#b91c1c;color:#fff;font-size:0.75rem;font-weight:600;cursor:pointer">✕ Unverify</button>
                    <span id="ktp-status-msg" style="font-size:0.72rem;color:#d7bd72;align-self:center"></span>
                </div>
                <a id="ktp-modal-edit" href="#" style="font-size:0.8rem;font-weight:600;color:#d7bd72;text-decoration:none;border:1px solid rgba(215,189,114,0.3);padding:0.4rem 1rem;border-radius:0.6rem;background:rgba(215,189,114,0.08);white-space:nowrap">✎ Edit User</a>
            </div>
        </div>
    </div>
</div>

<script>
let _imgRotation     = 0;
let _ktpRotation     = 0;
let _ktpSideRotation = 0;
let _proofItems  = [];
let _proofIndex  = 0;

// Build proof items list from all thumbnails on this page
const _proofBtns = Array.from(document.querySelectorAll('.proof-img-btn'));
_proofItems = _proofBtns.map(function (btn) {
    return {
        src:         btn.dataset.src,
        title:       btn.dataset.title,
        status:      btn.dataset.status,
        ktpStatus:   btn.dataset.ktpStatus,
        ktpSrc:      btn.dataset.ktpSrc,
        ktpIsPdf:    btn.dataset.ktpIsPdf === '1',
        nik:         btn.dataset.nik,
        userId:      btn.dataset.userId,
        validateUrl: btn.dataset.validateUrl,
        reuploadUrl: btn.dataset.reuploadUrl,
        rejectUrl:   btn.dataset.rejectUrl,
        holdUrl:     btn.dataset.holdUrl,
        statusUrl:   btn.dataset.statusUrl,
    };
});

_proofBtns.forEach(function (btn, idx) {
    btn.addEventListener('click', function () {
        openProofModal(idx);
    });
});

function openProofModal(idx) {
    _proofIndex      = idx;
    _imgRotation     = 0;
    _ktpSideRotation = 0;
    const item = _proofItems[idx];
    document.getElementById('img-modal-src').src = item.src;
    document.getElementById('img-modal-src').style.transform = 'rotate(0deg)';

    // KTP side panel
    var ktpImg  = document.getElementById('img-modal-ktp-src');
    var ktpPdf  = document.getElementById('img-modal-ktp-pdf');
    var ktpNone = document.getElementById('img-modal-ktp-none');
    ktpImg.style.transform = 'rotate(0deg)';
    if (item.ktpSrc && item.ktpIsPdf) {
        ktpImg.src  = '';
        ktpImg.style.display  = 'none';
        ktpPdf.style.display  = 'block';
        ktpNone.style.display = 'none';
        document.getElementById('img-modal-ktp-pdf-link').href = item.ktpSrc;
    } else if (item.ktpSrc) {
        ktpImg.src = item.ktpSrc;
        ktpImg.style.display  = 'block';
        ktpPdf.style.display  = 'none';
        ktpNone.style.display = 'none';
    } else {
        ktpImg.src = '';
        ktpImg.style.display  = 'none';
        ktpPdf.style.display  = 'none';
        ktpNone.style.display = 'block';
    }
    document.getElementById('img-modal-title').textContent   = item.title;
    document.getElementById('img-modal-nik').textContent     = item.nik ? 'NIK: ' + item.nik : '';
    document.getElementById('img-modal-counter').textContent = (_proofItems.length > 1) ? (_proofIndex + 1) + ' / ' + _proofItems.length : '';
    var _fromUrl = encodeURIComponent(window.location.pathname + window.location.search);
    document.getElementById('proof-modal-edit').href         = item.userId ? '/admin/users/' + item.userId + '/edit?from=' + _fromUrl : '#';
    document.getElementById('proof-ktp-status-msg').textContent = '';

    // KTP status badge in header
    var ktpBadge = document.getElementById('img-modal-ktp-badge');
    var ktpMap = { verified: ['#166534','#86efac','Verified'], adjusted: ['#1e3a5f','#93c5fd','Adjusted'], unverified: ['#7f1d1d','#fca5a5','Unverified'] };
    var ktp = ktpMap[item.ktpStatus];
    if (ktp) {
        ktpBadge.style.background = ktp[0];
        ktpBadge.style.color      = ktp[1];
        ktpBadge.textContent      = ktp[2];
    } else {
        ktpBadge.style.background = 'rgba(255,255,255,0.06)';
        ktpBadge.style.color      = 'rgba(244,236,215,0.3)';
        ktpBadge.textContent      = 'Pending';
    }
    ktpBadge.style.display = 'inline-block';

    document.getElementById('img-modal-prev').style.display  = (_proofItems.length > 1) ? 'block' : 'none';
    document.getElementById('img-modal-next').style.display  = (_proofItems.length > 1) ? 'block' : 'none';

    // Resi action buttons — for pending_validation, hold, and rejected tickets
    const actions = document.getElementById('img-modal-actions');
    document.getElementById('img-modal-action-msg').textContent = '';
    if (item.status === 'pending_validation' || item.status === 'hold' || item.status === 'rejected') {
        actions.style.display = 'flex';
        document.getElementById('proof-btn-hold').style.display    = item.status === 'hold'     ? 'none' : '';
        document.getElementById('proof-btn-reupload').style.display = '';
        // Reject button: hide if already rejected
        var rejectBtn = actions.querySelector('button[onclick*="proofReject"]');
        if (rejectBtn) rejectBtn.style.display = item.status === 'rejected' ? 'none' : '';
    } else {
        actions.style.display = 'none';
    }

    document.getElementById('img-modal').style.display = 'flex';
}

function proofNav(dir) {
    _proofIndex = (_proofIndex + dir + _proofItems.length) % _proofItems.length;
    openProofModal(_proofIndex);
    var idx = _proofIndex;
    var url = _proofItems[idx].statusUrl;
    if (!url) return;
    fetch(url, { headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (idx !== _proofIndex) return; // user navigated again, discard
            var liveStatus = data.status;
            if (liveStatus === _proofItems[idx].status) return; // no change
            _proofItems[idx].status = liveStatus;
            _proofBtns[idx].dataset.status = liveStatus;
            var actions = document.getElementById('img-modal-actions');
            var msg = document.getElementById('img-modal-action-msg');
            if (liveStatus === 'pending_validation' || liveStatus === 'hold' || liveStatus === 'rejected') {
                actions.style.display = 'flex';
                document.getElementById('proof-btn-hold').style.display    = liveStatus === 'hold'     ? 'none' : '';
                document.getElementById('proof-btn-reupload').style.display = '';
                var rejectBtn = actions.querySelector('button[onclick*="proofReject"]');
                if (rejectBtn) rejectBtn.style.display = liveStatus === 'rejected' ? 'none' : '';
                msg.textContent = '';
            } else {
                actions.style.display = 'none';
                msg.textContent = '';
            }
        })
        .catch(function () {});
}

function _proofAction(url, newStatus, confirmMsg) {
    if (confirmMsg && !confirm(confirmMsg)) return;
    var msg = document.getElementById('img-modal-action-msg');
    msg.textContent = 'Saving…';
    fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(function (r) { return r.json().catch(function () { return { success: false, message: 'Server error (' + r.status + ')' }; }); })
    .then(function (data) {
        if (data.success) {
            msg.textContent = '✓ ' + data.message;
            _proofItems[_proofIndex].status = newStatus;
            _proofBtns[_proofIndex].dataset.status = newStatus;
            // Update status badge in table row
            var btn = _proofBtns[_proofIndex];
            var row = btn.closest('tr');
            if (row) {
                var statusBadgeMap = { issued: ['bg-green-500/20 text-green-300','issued'], rejected: ['bg-red-500/20 text-red-300','rejected'], hold: ['bg-purple-500/20 text-purple-300','Hold'] };
                var info = statusBadgeMap[newStatus];
                var badge = row.querySelector('td:nth-child(9) span');
                if (badge && info) { badge.className = 'rounded-full px-2 py-0.5 text-xs font-medium ' + info[0]; badge.textContent = info[1]; }
            }
            // Hide action buttons if no longer actionable
            if (newStatus !== 'pending_validation' && newStatus !== 'hold') {
                document.getElementById('img-modal-actions').style.display = 'none';
            }
        } else {
            msg.textContent = '⚠ ' + (data.message || 'Error — please refresh.');
        }
    })
    .catch(function () { msg.textContent = '⚠ Error — please refresh.'; });
}

function proofValidate() { _proofAction(_proofItems[_proofIndex].validateUrl, 'issued', null); }
function proofHold()     { _proofAction(_proofItems[_proofIndex].holdUrl, 'hold', null); }
function proofReject()   { _proofAction(_proofItems[_proofIndex].rejectUrl, 'rejected', 'Reject this ticket permanently?'); }

function proofReupload() {
    openReuploadModal(_proofItems[_proofIndex].reuploadUrl);
}

function closeImgModal() {
    document.getElementById('img-modal').style.display = 'none';
    document.getElementById('img-modal-src').src = '';
    document.getElementById('img-modal-ktp-src').src = '';
    _imgRotation     = 0;
    _ktpSideRotation = 0;
}

function rotateImg(deg) {
    _imgRotation = (_imgRotation + deg + 360) % 360;
    document.getElementById('img-modal-src').style.transform = 'rotate(' + _imgRotation + 'deg)';
}

function rotateKtpSide(deg) {
    _ktpSideRotation = (_ktpSideRotation + deg + 360) % 360;
    document.getElementById('img-modal-ktp-src').style.transform = 'rotate(' + _ktpSideRotation + 'deg)';
}

function proofKtpSetStatus(status) {
    var userId = _proofItems[_proofIndex] ? _proofItems[_proofIndex].userId : null;
    if (!userId) return;
    var msg = document.getElementById('proof-ktp-status-msg');
    msg.textContent = 'Saving…';
    fetch('/admin/users/' + userId + '/ktp-status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ status: status })
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (data.success) {
            msg.textContent = 'Saved: ' + status;
            // Update badge in header
            var ktpMap = { verified: ['#166534','#86efac','Verified'], adjusted: ['#1e3a5f','#93c5fd','Adjusted'], unverified: ['#7f1d1d','#fca5a5','Unverified'] };
            var ktp = ktpMap[status];
            var badge = document.getElementById('img-modal-ktp-badge');
            if (ktp) { badge.style.background = ktp[0]; badge.style.color = ktp[1]; badge.textContent = ktp[2]; }
            _proofItems[_proofIndex].ktpStatus = status;
        } else {
            msg.textContent = 'Failed';
        }
    })
    .catch(function () { msg.textContent = 'Error'; });
}

// KTP modal
let _ktpUserId = null;

document.querySelectorAll('.ktp-img-btn').forEach(function (img) {
    img.addEventListener('click', function () {
        _ktpRotation = 0;
        _ktpUserId   = img.dataset.userId;
        document.getElementById('ktp-modal-src').src = img.dataset.src;
        document.getElementById('ktp-modal-src').style.transform = 'rotate(0deg)';
        document.getElementById('ktp-modal-name').textContent = 'KTP — ' + img.dataset.name;
        document.getElementById('ktp-modal-nik').textContent  = img.dataset.nik ? 'NIK: ' + img.dataset.nik : '';
        var _from = encodeURIComponent(window.location.pathname + window.location.search);
        document.getElementById('ktp-modal-edit').href        = '/admin/users/' + img.dataset.userId + '/edit?from=' + _from;
        document.getElementById('ktp-status-msg').textContent = '';
        document.getElementById('ktp-modal').style.display = 'flex';
    });
});

function ktpSetStatus(status) {
    if (!_ktpUserId) return;
    const msg = document.getElementById('ktp-status-msg');
    msg.textContent = 'Saving…';
    fetch('/admin/users/' + _ktpUserId + '/ktp-status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ status: status })
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        msg.textContent = data.success ? 'Saved: ' + status : 'Failed';
    })
    .catch(function () { msg.textContent = 'Error'; });
}

function closeKtpModal() {
    document.getElementById('ktp-modal').style.display = 'none';
    document.getElementById('ktp-modal-src').src = '';
    _ktpRotation = 0;
}

function rotateKtpImg(deg) {
    _ktpRotation = (_ktpRotation + deg + 360) % 360;
    document.getElementById('ktp-modal-src').style.transform = 'rotate(' + _ktpRotation + 'deg)';
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeImgModal(); closeKtpModal(); closeReuploadModal(); }
    if (document.getElementById('img-modal').style.display === 'flex') {
        if (e.key === 'ArrowLeft')  proofNav(-1);
        if (e.key === 'ArrowRight') proofNav(1);
    }
});
</script>

{{-- Reupload notes modal --}}
<div id="reupload-modal" onclick="closeReuploadModal()" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.85);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:1rem">
    <div onclick="event.stopPropagation()" style="max-width:480px;width:100%;background:rgba(20,20,10,0.98);border:1px solid rgba(215,189,114,0.2);border-radius:1.25rem;overflow:hidden">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,0.08)">
            <div>
                <p style="margin:0;font-size:0.875rem;font-weight:600;color:#f4ecd7">↩ Decline & Reupload</p>
                <p style="margin:2px 0 0;font-size:0.7rem;color:rgba(244,236,215,0.4)">Email akan dikirim ke user untuk upload ulang resi</p>
            </div>
            <button onclick="closeReuploadModal()" style="background:none;border:none;color:rgba(244,236,215,0.5);font-size:1.5rem;cursor:pointer;line-height:1">&times;</button>
        </div>
        <div style="padding:1.25rem">
            <label style="display:block;font-size:0.8rem;font-weight:600;color:rgba(244,236,215,0.6);margin-bottom:0.5rem">
                Catatan untuk user <span style="color:rgba(244,236,215,0.3);font-weight:400">(opsional)</span>
            </label>
            <textarea id="reupload-note" rows="3" placeholder="cth: Harap upload ulang dengan tanggal pembuatan pemesanan terlihat"
                style="width:100%;padding:0.65rem 0.75rem;border-radius:0.6rem;border:1px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.05);color:#f4ecd7;font-size:0.875rem;resize:vertical;box-sizing:border-box;font-family:inherit"></textarea>
            <p style="margin:0.4rem 0 1.25rem;font-size:0.7rem;color:rgba(244,236,215,0.3)">Jika diisi, catatan ini akan muncul di email sebagai "Catatan dari Admin".</p>
            <div style="display:flex;gap:0.75rem">
                <button onclick="closeReuploadModal()" style="flex:1;padding:0.6rem 1rem;border-radius:0.75rem;border:1px solid rgba(255,255,255,0.12);background:transparent;color:rgba(244,236,215,0.5);font-size:0.85rem;cursor:pointer">Batal</button>
                <button onclick="submitReupload()" style="flex:2;padding:0.6rem 1rem;border-radius:0.75rem;border:none;background:#d97706;color:#fff;font-size:0.85rem;font-weight:600;cursor:pointer" id="reupload-confirm-btn">Kirim & Decline</button>
            </div>
        </div>
    </div>
</div>

<script>
let _reuploadAction = '';

function openReuploadModal(action) {
    _reuploadAction = action;
    document.getElementById('reupload-note').value = '';
    document.getElementById('reupload-confirm-btn').textContent = 'Kirim & Decline';
    document.getElementById('reupload-confirm-btn').disabled = false;
    document.getElementById('reupload-modal').style.display = 'flex';
    setTimeout(function () { document.getElementById('reupload-note').focus(); }, 100);
}

function closeReuploadModal() {
    document.getElementById('reupload-modal').style.display = 'none';
}

function submitReupload() {
    const note = document.getElementById('reupload-note').value.trim();
    const btn  = document.getElementById('reupload-confirm-btn');
    btn.textContent = 'Memproses…';
    btn.disabled    = true;
    fetch(_reuploadAction, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ admin_note: note })
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        closeReuploadModal();
        if (data.success) {
            var msg = document.getElementById('img-modal-action-msg');
            if (msg) { msg.textContent = '✓ ' + data.message; }
            var idx = _proofIndex;
            _proofItems[idx].status = 'rejected';
            _proofBtns[idx].dataset.status = 'rejected';
            var row = _proofBtns[idx].closest('tr');
            if (row) {
                var badge = row.querySelector('td:nth-child(9) span');
                if (badge) { badge.className = 'rounded-full px-2 py-0.5 text-xs font-medium bg-red-500/20 text-red-300'; badge.textContent = 'rejected'; }
            }
            document.getElementById('img-modal-actions').style.display = 'none';
        }
    })
    .catch(function () { btn.textContent = 'Kirim & Decline'; btn.disabled = false; });
}
</script>
@endsection
