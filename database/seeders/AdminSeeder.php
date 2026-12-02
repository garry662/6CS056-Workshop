<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class AdminSeeder extends Seeder
{
/**
* Create (or update) the administrator account.
*/
public function run(): void
{
// Search by email only, so running the seeder twice doesn't create a duplicate
$admin = User::updateOrCreate(
['email' => 'admin@example.com'],
[
'name' => 'Admin',
'password' => Hash::make('Admin@123'),
]
);
// 'role' is not fillable (for security), so set it directly
$admin->forceFill(['role' => 'admin'])->save();
}
}

