<?php

namespace App\Livewire\Admin\Teachers;

use App\Models\Teacher;
use App\Models\User;
use App\Traits\RequiresSchool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Teacher · TMERC')]
class ManageForm extends Component
{
    use RequiresSchool;

    public ?int $teacherId = null;

    // User fields
    public string $name = '';
    public string $email = '';
    public ?string $password = null; // for create (or reset on edit)
    public ?string $password_confirmation = null;

    // Teacher fields
    public string $employee_id = '';
    public ?string $date_hired = null;
    public ?string $qualification = null;
    public ?string $specialty = null;
    public ?string $phone = null;
    public bool $is_active = true;
    public bool $resetPassword = false;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $teacher = Teacher::with('user')
                ->where('school_id', $this->school->id)
                ->findOrFail($id);

            $this->teacherId     = $teacher->id;
            $this->name          = $teacher->user->name;
            $this->email         = $teacher->user->email;
            $this->employee_id   = $teacher->employee_id;
            $this->date_hired    = $teacher->date_hired?->format('Y-m-d');
            $this->qualification = $teacher->qualification;
            $this->specialty     = $teacher->specialty;
            $this->phone         = $teacher->phone;
            $this->is_active     = $teacher->is_active;
        } else {
            $this->date_hired = now()->format('Y-m-d');
        }
    }

    public function rules(): array
    {
        $rules = [
            'name'  => ['required', 'string', 'max:120'],
            'email' => [
                'required', 'email', 'max:160',
                Rule::unique('users', 'email')
                    ->ignore($this->teacherId ? Teacher::find($this->teacherId)?->user_id : null),
            ],
            'employee_id' => [
                'required', 'string', 'max:40',
                Rule::unique('teachers', 'employee_id')
                    ->where('school_id', $this->school->id)
                    ->whereNull('deleted_at')
                    ->ignore($this->teacherId),
            ],
            'date_hired'    => ['nullable', 'date', 'before_or_equal:today'],
            'qualification' => ['nullable', 'string', 'max:160'],
            'specialty'     => ['nullable', 'string', 'max:160'],
            'phone'         => ['nullable', 'string', 'max:40', 'regex:/^[\d\s\+\-]+$/'],
            'is_active'     => ['boolean'],
        ];

        if (! $this->teacherId) {
            // Create — password required
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        } elseif ($this->resetPassword) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        return $rules;
    }

    public function save(): void
    {
        $data = $this->validate();

        DB::transaction(function () use ($data) {
            if ($this->teacherId) {
                // EDIT
                $teacher = Teacher::with('user')->findOrFail($this->teacherId);
                $userPayload = [
                    'name'      => $data['name'],
                    'email'     => $data['email'],
                    'is_active' => $data['is_active'], // mirror state
                ];
                if ($this->resetPassword && ! empty($data['password'])) {
                    $userPayload['password'] = Hash::make($data['password']);
                }
                $teacher->user->update($userPayload);

                $teacher->update([
                    'employee_id'   => $data['employee_id'],
                    'date_hired'    => $data['date_hired'],
                    'qualification' => $data['qualification'],
                    'specialty'     => $data['specialty'],
                    'phone'         => $data['phone'],
                    'is_active'     => $data['is_active'],
                ]);
            } else {
                // CREATE — User row first, then Teacher
                $user = User::create([
                    'name'      => $data['name'],
                    'email'     => $data['email'],
                    'password'  => Hash::make($data['password']),
                    'is_active' => $data['is_active'],
                ]);
                $user->assignRole('teacher');

                Teacher::create([
                    'school_id'     => $this->school->id,
                    'user_id'       => $user->id,
                    'employee_id'   => $data['employee_id'],
                    'date_hired'    => $data['date_hired'],
                    'qualification' => $data['qualification'],
                    'specialty'     => $data['specialty'],
                    'phone'         => $data['phone'],
                    'is_active'     => $data['is_active'],
                ]);
            }
        });

        $msg = $this->teacherId ? 'Teacher updated.' : "Teacher {$this->name} created. They can log in with the email and password you set.";
        session()->flash('toast', ['type' => 'success', 'message' => $msg]);
        $this->redirect('/admin/teachers', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.teachers.manage-form');
    }
}
