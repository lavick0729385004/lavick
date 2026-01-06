<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Services\Auth\PasswordPolicyService;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class UserCreate extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $password = '';
    public string $passwordConfirmation = '';
    public string $designation = '';
    public $departmentId = null;
    public array $selectedRoles = [];
    public int $step = 1;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'required|string|max:20|unique:users,phone',
        'password' => 'required|string|min:12',
        'passwordConfirmation' => 'required|same:password',
        'designation' => 'required|string|max:100',
        'departmentId' => 'required|exists:departments,id',
        'selectedRoles' => 'required|array|min:1',
    ];

    private PasswordPolicyService $passwordPolicy;

    public function mount()
    {
        $this->passwordPolicy = app(PasswordPolicyService::class);
    }

    public function validatePassword()
    {
        $errors = $this->passwordPolicy->validate($this->password);
        if (!empty($errors)) {
            $this->addError('password', implode(', ', $errors));
            return false;
        }
        return true;
    }

    public function nextStep()
    {
        $this->validateOnly(['name', 'email', 'phone', 'designation', 'departmentId']);
        if ($this->getErrorBag()->count() === 0) {
            $this->step = 2;
        }
    }

    public function previousStep()
    {
        $this->step = 1;
    }

    public function createUser()
    {
        if (!$this->validatePassword()) {
            return;
        }

        $this->validateOnly(['password', 'passwordConfirmation', 'selectedRoles']);

        if ($this->getErrorBag()->count() === 0) {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'password' => Hash::make($this->password),
                'designation' => $this->designation,
                'department_id' => $this->departmentId,
                'employment_status' => 'active',
            ]);

            // Assign roles
            $user->syncRoles($this->selectedRoles);

            session()->flash('message', 'User created successfully');
            $this->redirect(route('admin.users.show', $user));
        }
    }

    public function render()
    {
        return view('livewire.admin.users.user-create', [
            'roles' => \Spatie\Permission\Models\Role::all(),
        ]);
    }
}
