<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class BazaarCode extends Model {
    protected $fillable = ['event_id','code','assigned_name','assigned_email','user_id','ticket_id'];
    public function event(): BelongsTo { return $this->belongsTo(Event::class); }
    public function ticket(): BelongsTo { return $this->belongsTo(Ticket::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
