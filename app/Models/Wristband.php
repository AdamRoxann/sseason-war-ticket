<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Wristband extends Model {
    protected $fillable = ['qr_code','ticket_id','user_id','linked_at'];
    protected $casts = ['linked_at' => 'datetime'];
    public function ticket() { return $this->belongsTo(Ticket::class); }
    public function user() { return $this->belongsTo(User::class); }
}
