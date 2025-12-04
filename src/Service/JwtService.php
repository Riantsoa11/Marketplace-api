<?php

namespace App\Service;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Entity\User;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class JwtService
{
    private string $secret;
    private int $accessTtl;
    private int $refreshTtl;

    public function __construct(ParameterBagInterface $params)
    {
        $this->secret = $params->get('jwt_secret');
        $this->accessTtl = (int) $params->get('jwt_ttl');
        $this->refreshTtl = (int) $params->get('refresh_ttl');
    }

    /**
     * Génère un access token (durée courte)
     */
    public function generateAccessToken(User $user): string
    {
        $payload = [
            'sub' => $user->getId(),
            'email' => $user->getEmail(),
            'roles' => $user->getRoles(),
            'exp' => time() + $this->accessTtl,
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }

    /**
     * Génère un refresh token (durée longue)
     */
    public function generateRefreshToken(): string
    {
        // Le refresh token n’a PAS besoin d’être un JWT → token aléatoire
        return bin2hex(random_bytes(64));
    }

    /**
     * Vérifie et décode un access token
     */
    public function validateToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));
            return (array) $decoded;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Vérifie si un token est expiré
     */
    public function isExpired(string $token): bool
    {
        $data = $this->validateToken($token);

        if (!$data || !isset($data['exp'])) {
            return true;
        }

        return $data['exp'] < time();
    }
}
