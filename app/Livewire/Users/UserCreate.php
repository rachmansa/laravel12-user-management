<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserCreate extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    public array $roles = [
        'admin' => 'Admin',
        'user'  => 'User',
    ];

    public string $selectedRole = '';

    public function render()
    {
        return view('livewire.users.user-create');
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'selectedRole' => 'required|string|in:admin,user',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->selectedRole,
        ]);

        session()->flash('message', 'User created successfully.');

        return redirect()->route('users.index');
    }
}
