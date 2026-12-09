<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Course extends Model
{
// NOTE: 'user_id' is deliberately NOT fillable.
// The owner is always set from the logged-in user in CourseController@store.
protected $fillable = [
'name',
'description',
'duration',
'fee',
'difficulty',
'is_active',
];
protected function casts(): array
{
return [
'is_active' => 'boolean',
'fee' => 'decimal:2',
];
}
/**
* A course belongs to the user who created it.
*/
public function user(): BelongsTo
{
return $this->belongsTo(User::class);
}
// If your Workshop 2 Course model had a students() relationship, keep it here too.
}