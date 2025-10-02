<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserEdit extends Component
{
    public User $user;
    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    public $roles = ['admin', 'user'];
    public $selectedRole;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;

        $this->selectedRole = $user->role ?? 'user';
    }

    public function render()
    {
        return view('livewire.users.user-edit');
    }

    public function submit()
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($this->user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'selectedRole' => ['required', 'string', Rule::in($this->roles)],
        ]);

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password ? Hash::make($this->password) : $this->user->password,
            'role' => $this->selectedRole,
        ]);

        session()->flash('message', 'User updated successfully.');

        return redirect()->route('users.index');
    }

    public function delete()
    {
        $this->user->delete();

        session()->flash('message', 'User deleted successfully.');

        return redirect()->route('users.index');
    }
}
