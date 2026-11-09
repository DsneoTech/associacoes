<?php

namespace App\Http\Controllers;

use App\Services\PerfilService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PerfilController extends Controller
{
    public function __construct(
        private PerfilService $service
    ) {
    }

    public function show()
    {
        $profile = $this->service->find((int) Auth::user()->idPessoa);

        if (!$profile) {
            return redirect()
                ->route('home')
                ->with('error', 'Perfil não encontrado.');
        }

        return view('profile.show', compact('profile'));
    }

    /**
     * Alterar senha: confere a atual, grava a nova e,
     * como no antigo, manda para o login novamente.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('password', [
            'current_password' => [
                'required',
                'string',
            ],
            'password' => [
                'required',
                'string',
                'min:6',
                'max:100',
                'confirmed',
            ],
        ], [
            'current_password.required' => 'Informe a senha atual.',
            'password.required' => 'Informe a nova senha.',
            'password.min' => 'A senha deve conter no mínimo 6 dígitos.',
            'password.confirmed' => 'As senhas nova e confirmar não coincidem.',
        ]);

        $idPessoa = (int) Auth::user()->idPessoa;

        if (!$this->service->checkPassword($idPessoa, $validated['current_password'])) {
            throw ValidationException::withMessages([
                'current_password' => 'A senha digitada não corresponde à senha atual. Tente novamente.',
            ])->errorBag('password');
        }

        $this->service->changePassword($idPessoa, $validated['password']);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Senha alterada. Faça o login novamente.');
    }
}
