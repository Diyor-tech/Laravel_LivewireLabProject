<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class AuthComponent extends Component
{
    public $tab = 'login';
    public $name;
    public $email;
    public $password;
    public $message = '';

    // ОБЯЗАТЕЛЬНО — метод render!
    public function render()
    {
        return view('livewire.auth-component');
    }

    // Переключение вкладок
    public function switchTab($tab)
    {
        $this->reset(['name', 'email', 'password', 'message']);
        $this->tab = $tab;
    }

    // Регистрация
    public function registerUser()
    {
        $this->validate([
            'name' => 'required|min:3|max:50|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        $this->message = '✅ Успешная регистрация! Теперь вы можете войти.';
        $this->reset(['name', 'email', 'password']);
        $this->tab = 'login';
    }

    // Вход
    public function loginUser()
    {
        $this->validate([
            'name' => 'required',
            'password' => 'required|min:8',
        ]);

        $user = User::where('name', $this->name)->first();

        if (!$user || !Hash::check($this->password, $user->password)) {
            $this->message = '❌ Неверно введено имя или пароль.';
            return;
        }

        $this->message = '✅ Успешная авторизация! Добро пожаловать, ' . $user->name . '!';
        $this->reset(['name', 'password']);
    }
}
