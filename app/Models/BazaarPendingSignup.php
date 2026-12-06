<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BazaarPendingSignup extends Model {
    protected $fillable = ['code','name','nik','email','resi_path','ktp_path','ticket_category_id','ticket_id','used_at'];
    protected $casts = ['used_at' => 'datetime'];
    public function category() { return $this->belongsTo(TicketCategory::class, 'ticket_category_id'); }
    public function ticket() { return $this->belongsTo(Ticket::class); }
}
