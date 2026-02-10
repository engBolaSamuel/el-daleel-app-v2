<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.guest')]
class Login extends Component
{
    #[Validate('required|email')]
    public string $email = '';
    
    #[Validate('required|min:6')]
    public string $password = '';
    
    public bool $remember = false;

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            request()->session()->regenerate();
            
            // Redirect based on role
            // For now, let's assume if email is admin@admin.com -> Admin
            // In real app, check $user->role or is_admin
            if (Auth::user()->email === 'admin@admin.com') {
                return $this->redirect('/admin', navigate: true);
            }
            
            return $this->redirect(route('home'), navigate: true);
        }

        $this->addError('email', 'The provided credentials do not match our records.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
