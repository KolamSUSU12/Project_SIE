<?php

namespace App\Http\Livewire\Superadmin\User;

use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Index extends Component
{
    public $selectedUserId;
    public $nama;
    public $email;
    public $role;
    public $password = '';
    public $showEdit = false;
    public $successMessage = '';

    protected function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->selectedUserId),
            ],
            'role' => ['required', 'in:owner,superadmin,admin,pimpinan'],
        ];
    }

    protected function createRules(): array
    {
        return [
            ...$this->rules(),
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    protected function loadUsers(): array
    {
        return User::query()
            ->select(['id', 'nama', 'email', 'role'])
            ->orderBy('nama')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'nama' => $user->nama,
                'email' => $user->email,
                'role' => $user->role,
            ])
            ->all();
    }

    public function create(): void
    {
        $this->validate($this->createRules());

        User::create([
            'nama' => $this->nama,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'role' => $this->role,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data user berhasil ditambahkan.';
    }

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);

        $this->selectedUserId = $user->id;
        $this->nama = $user->nama;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->password = '';
        $this->showEdit = true;
        $this->successMessage = null;
    }

    public function update(): void
    {
        $this->validate();

        $user = User::findOrFail($this->selectedUserId);
        $user->update([
            'nama' => $this->nama,
            'email' => $this->email,
            'role' => $this->role,
        ]);

        $this->resetForm();
        $this->successMessage = 'Data user berhasil diperbarui.';
    }

    public function delete(int $id): void
    {
        $user = User::findOrFail($id);
        $user->delete();

        $this->successMessage = 'Data user berhasil dihapus.';

        if ($this->selectedUserId === $id) {
            $this->resetForm();
        }
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->selectedUserId = null;
        $this->nama = null;
        $this->email = null;
        $this->role = null;
        $this->password = '';
        $this->showEdit = false;
    }

    public function render()
    {
        return view('livewire.superadmin.user.index', [
            'users' => $this->loadUsers(),
        ]);
    }
}
