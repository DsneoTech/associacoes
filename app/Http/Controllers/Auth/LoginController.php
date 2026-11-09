<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Services\Auth\SenhaLegadaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Throwable;

class LoginController extends Controller
{
    /* Senha padrão usada no cadastro e no "resetar senha" */
    private const DEFAULT_PASSWORD = '123456';

    /* Tempo para criar a nova senha depois de conferir a antiga */
    private const PASSWORD_CHANGE_MINUTES = 15;

    public function __construct(
        private SenhaLegadaService $legacyPasswords
    ) {
    }

    public function index()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $login = preg_replace('/[^0-9]/', '', $request->login);

        $user = Usuario::where('Email', $request->login)
                        ->orWhere('Cpfcnpj', $login)
                        ->first();

        if (!$user) {
            return $this->invalidCredentials();
        }

        /*
         * Senha do sistema antigo: confere e obriga a criar uma nova.
         */
        if ($this->legacyPasswords->isLegacy($user->Senha)) {
            if (!$this->legacyPasswords->isAvailable()) {
                return back()
                    ->withInput($request->only('login'))
                    ->withErrors([
                        'login' => 'Sua senha precisa ser atualizada, mas a conferência ainda não está configurada. Procure o administrador do sistema.',
                    ]);
            }

            if (!$this->legacyPasswords->check($request->password, $user->Senha)) {
                return $this->invalidCredentials();
            }

            return $this->requirePasswordChange($request, $user);
        }

        if (!$this->checkPassword($request->password, (string) $user->Senha)) {
            return $this->invalidCredentials();
        }

        /*
         * Senha padrão (cadastro/reset): obriga a criar uma nova.
         */
        if ($request->password === self::DEFAULT_PASSWORD) {
            return $this->requirePasswordChange($request, $user);
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    /**
     * Tela "Criar nova senha" (só depois de conferir a senha atual).
     */
    public function createPassword(Request $request)
    {
        if (!$this->pendingUser($request)) {
            return redirect()
                ->route('login')
                ->withErrors(['login' => 'Faça o login novamente para criar a nova senha.']);
        }

        return view('auth.new-password');
    }

    public function storePassword(Request $request)
    {
        $user = $this->pendingUser($request);

        if (!$user) {
            return redirect()
                ->route('login')
                ->withErrors(['login' => 'Faça o login novamente para criar a nova senha.']);
        }

        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'min:6',
                'max:100',
                'confirmed',
                'not_in:' . self::DEFAULT_PASSWORD,
            ],
        ], [
            'password.required' => 'Informe a nova senha.',
            'password.min' => 'A senha deve conter no mínimo 6 dígitos.',
            'password.confirmed' => 'As senhas nova e confirmar não coincidem.',
            'password.not_in' => 'Escolha uma senha diferente da senha padrão.',
        ]);

        Usuario::where('idPessoa', $user->idPessoa)->update([
            'Senha' => Hash::make($validated['password']),
        ]);

        $request->session()->forget('password_change');

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('success', 'Senha criada com sucesso.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function requirePasswordChange(Request $request, Usuario $user)
    {
        $request->session()->regenerate();

        $request->session()->put('password_change', [
            'idperson' => $user->idPessoa,
            'expires' => now()->addMinutes(self::PASSWORD_CHANGE_MINUTES)->timestamp,
        ]);

        return redirect()->route('password.create');
    }

    private function pendingUser(Request $request): ?Usuario
    {
        $pending = $request->session()->get('password_change');

        if (!$pending || ($pending['expires'] ?? 0) < now()->timestamp) {
            $request->session()->forget('password_change');

            return null;
        }

        return Usuario::where('idPessoa', $pending['idperson'])->first();
    }

    /**
     * Hash::check lança exceção quando o formato não é bcrypt;
     * aqui isso vira apenas "senha não confere".
     */
    private function checkPassword(string $password, string $stored): bool
    {
        if ($stored === '') {
            return false;
        }

        try {
            return Hash::check($password, $stored);
        } catch (Throwable) {
            return false;
        }
    }

    private function invalidCredentials()
    {
        return back()
            ->withInput(request()->only('login'))
            ->withErrors([
                'login' => 'Credenciais inválidas.',
            ]);
    }
}
