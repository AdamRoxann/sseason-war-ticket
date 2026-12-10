<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Ticket extends Model {
    protected $fillable = ['event_id','ticket_category_id','user_id','waiting_room_entry_id','public_code','qr_path','proof_path','id_proof_path','nik','status','registration_type','bazaar_code_id','checked_in_at'];
    protected $casts = ['checked_in_at'=>'datetime'];
    public function event(): BelongsTo { return $this->belongsTo(Event::class); }
    public function category(): BelongsTo { return $this->belongsTo(TicketCategory::class, 'ticket_category_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function queueEntry(): BelongsTo { return $this->belongsTo(WaitingRoomEntry::class, 'waiting_room_entry_id'); }
    public function bazaarCode(): BelongsTo { return $this->belongsTo(BazaarCode::class); }
    public function wristband() { return $this->hasOne(\App\Models\Wristband::class); }
}
