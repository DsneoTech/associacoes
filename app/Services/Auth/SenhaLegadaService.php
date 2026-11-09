<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Log;
use phpseclib3\Crypt\Rijndael;
use Throwable;

/**
 * Confere senhas gravadas pelo sistema antigo.
 *
 * O CodeIgniter 3 (biblioteca Encrypt) não fazia hash: cifrava a senha com
 * Rijndael-256 em modo CBC, usando md5(encryption_key) como chave e um
 * "ruído" baseado em sha1 da chave. O mcrypt não existe mais no PHP 8,
 * por isso a decifragem usa a phpseclib (pacote phpseclib/phpseclib).
 */
class SenhaLegadaService
{
    /**
     * A senha gravada é do formato antigo (não é um hash do Laravel)?
     */
    public function isLegacy(?string $stored): bool
    {
        if (!$stored) {
            return false;
        }

        return password_get_info($stored)['algo'] === null;
    }

    /**
     * Confere a senha digitada com a senha gravada no formato antigo.
     */
    public function check(string $password, string $stored): bool
    {
        $plain = $this->decode($stored);

        return $plain !== null
            && $plain !== ''
            && hash_equals($plain, $password);
    }

    /**
     * Está tudo pronto para conferir senhas antigas?
     */
    public function isAvailable(): bool
    {
        return class_exists(Rijndael::class)
            && filled(config('services.legacy_passwords.key'));
    }

    private function decode(string $encoded): ?string
    {
        if (!$this->isAvailable()) {
            Log::warning('Senha no formato antigo, mas a conferência não está configurada (phpseclib ou LEGACY_ENCRYPTION_KEY).');

            return null;
        }

        // CI_Encrypt::decode
        if (
            preg_match('/[^a-zA-Z0-9\/\+=]/', $encoded) ||
            base64_encode(base64_decode($encoded)) !== $encoded
        ) {
            return null;
        }

        $key = md5((string) config('services.legacy_passwords.key'));
        $data = $this->removeCipherNoise(base64_decode($encoded), $key);

        // IV de 32 bytes + blocos de 32 bytes (Rijndael-256)
        if (strlen($data) < 64 || (strlen($data) - 32) % 32 !== 0) {
            return null;
        }

        try {
            $cipher = new Rijndael('cbc');
            $cipher->setBlockLength(256);
            $cipher->setKeyLength(256);
            $cipher->setKey($key);
            $cipher->setIV(substr($data, 0, 32));
            $cipher->disablePadding();

            return rtrim($cipher->decrypt(substr($data, 32)), "\0");
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * CI_Encrypt::_remove_cipher_noise (hash sha1 da chave).
     */
    private function removeCipherNoise(string $data, string $key): string
    {
        $noise = sha1($key);
        $result = '';

        for ($i = 0, $j = 0, $ld = strlen($data), $lk = strlen($noise); $i < $ld; ++$i, ++$j) {
            if ($j >= $lk) {
                $j = 0;
            }

            $temp = ord($data[$i]) - ord($noise[$j]);

            if ($temp < 0) {
                $temp += 256;
            }

            $result .= chr($temp);
        }

        return $result;
    }
}
