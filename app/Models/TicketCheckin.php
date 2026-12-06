<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TicketCheckin extends Model {
    protected $fillable = ['ticket_id','wristband_id','direction','scanned_by'];
    public function ticket() { return $this->belongsTo(Ticket::class); }
    public function wristband() { return $this->belongsTo(Wristband::class); }
    public function scanner() { return $this->belongsTo(User::class, 'scanned_by'); }
}
