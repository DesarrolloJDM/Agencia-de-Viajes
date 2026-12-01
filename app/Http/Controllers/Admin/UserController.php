<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);
        $actor = $request->user();
        $users = User::query()->when(
            $actor->role !== UserRole::Admin,
            fn ($query) => $query->whereKey($actor->getKey())
        )->latest()->paginate(5);

        return view('admin.users', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);
        $this->saveUser($request, new User());

        return to_route('admin.users.index')->with('suceess', 'Usuario creado correctamente');
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);
        $this->saveUser($request, $user);

        return to_route('admin.users.index')->with('suceess', 'Usuario actualizado correctamente');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);
        $avatarPath = $user->avatar_path;
        abort_unless($user->delete(), 500);
        
        if($avatarPath){
            Storage::disk('public')->delete($avatarPath);
        }

        return to_route('admin.users.index')->with('success', 'Usuario eliminado correctamente');
    }

    private function saveUser(Request $request, User $user): void
    {
        $actor = $request->user();
        $editing = $user->exists;
        $ownAccount = $editing && $actor->is($user);

        $canManageAccess = $actor->role === UserRole::Admin && ! $ownAccount;
        $bag = $editing ? 'modal-edit-user-'.$user->getKey(): 'modal-add-user';
        $uniqueEmail = Rule::unique('users', 'email');

        if($editing){
            $uniqueEmail->ignore($user);
        }

        $verifyCurrentPassword = $ownAccount && (
            $request->filled('password') || ($request->filled('email') && $request->input('email') !== $user->email)
        );

        $data = $request->validateWithBag($bag, [
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $uniqueEmail],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => [$editing ? 'nullable' : 'required', 'string', 'min:12', 'confirmed'],
            'current_password' => $ownAccount
                ? [$verifyCurrentPassword ? 'required' : 'nullable', 'string', 'current_password']
                : ['prohibited'],
            'role' => $canManageAccess
                ? ['required', Rule::enum(UserRole::class)]
                : ['prohibited'],
            'status' => $canManageAccess
                ? ['required', Rule::enum(UserStatus::class)]
                : ['prohibited'],
        ], [
                'required' => 'El campo :attribute es obligatorio.',
                'email.email' => 'Escribe un correo electrónico válido.',
                'email.unique' => 'Ese correo electrónico ya está registrado.',
                'current_password.required' => 'Escribe tu contraseña actual para cambiar tu correo o contraseña.',
                'current_password.current_password' => 'La contraseña actual no es correcta.',
                'password.min' => 'La contraseña debe tener al menos :min caracteres.',
                'password.confirmed' => 'Las contraseñas no coinciden.',
                'avatar.image' => 'Selecciona una imagen válida.',
                'avatar.mimes' => 'La foto debe ser JPG, JPEG, PNG o WebP.',
                'avatar.max' => 'La foto no debe pesar más de 2 MB.',
                'avatar.uploaded' => 'No se pudo cargar la foto. Intenta con un archivo más pequeño.',
        ], [
            'name' => 'nombre',
            'last_name' => 'apellido',
            'email' => 'correo electrónico',
            'role' => 'rol',
            'status' => 'estatus',
            'avatar' => 'foto de perfil',
            'password' => 'contraseña',
            'current_password' => 'contraseña actual',
        ]);

        $user->name = $data['name'];
        $user->last_name = $data['last_name'];
        $user->email = $data['email'];

        if($editing && $user->isDirty('email')){
            $user->email_verified_at = null;
        }

        if(filled($data['password'] ?? null)){
            $user->password = Hash::make($data['password']);
        }

        if($canManageAccess){
            $user->role = $data['role'];
            $user->status = $data['status'];
        }

        $previousAvatar = $user->avatar_path;
        $newAvatar = null;

        if($request->hasFile('avatar')){
            $newAvatar = $request->file('avatar')->store('users/avatars', 'public');

            if($newAvatar === false){
                throw ValidationException::withMessages([
                    'avatar' => 'No se pudo guardar la foto',
                ])->errorBag($bag);
            }

            $user->avatar_path = $newAvatar;
        }

        try{
            abort_unless($user->save(), 500);
        }catch(\Throwable $exception){
            if($newAvatar !== null){
                Storage::disk('public')->delete($newAvatar);
            }

            throw $exception;
        }

        if($newAvatar !== null && $previousAvatar){
            Storage::disk('public')->delete($previousAvatar);
        }






    }
}
