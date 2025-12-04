<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Entity\RefreshToken;
use App\Service\JwtService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/auth')]
class AuthController extends AbstractController
{
    /**
     * LOGIN
     */
    #[Route('/login', methods: ['POST'])]
    public function login(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher,
        JwtService $jwt
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['email'], $data['password'])) {
            return $this->json(['error' => 'Email and password required'], 400);
        }

        // 1) Vérifier utilisateur
        $user = $em->getRepository(User::class)->findOneBy(['email' => $data['email']]);

        if (!$user || !$hasher->isPasswordValid($user, $data['password'])) {
            return $this->json(['error' => 'Invalid credentials'], 401);
        }

        // 2) Créer access token
        $accessToken = $jwt->generateAccessToken($user);

        // 3) Créer refresh token (avec date d'expiration)
        $refreshTokenValue = $jwt->generateRefreshToken();

        $refreshToken = new RefreshToken();
        $refreshToken->setToken($refreshTokenValue);
        $refreshToken->setUser($user);
        $refreshToken->setCreatedAt(new \DateTimeImmutable());
        $refreshToken->setExpiresAt(new \DateTimeImmutable('+30 days'));

        $em->persist($refreshToken);
        $em->flush();

        return $this->json([
            'access_token'  => $accessToken,
            'expires_in'    => 300,
            'refresh_token' => $refreshTokenValue,
        ]);
    }

    /**
     * PROFIL UTILISATEUR (route protégée)
     */
    #[Route('/me', methods: ['GET'])]
    public function me(
        Request $request,
        JwtService $jwt,
        EntityManagerInterface $em
    ): JsonResponse {
        $auth = $request->headers->get('Authorization');

        if (!$auth || !str_starts_with($auth, 'Bearer ')) {
            return $this->json(['error' => 'Missing token'], 401);
        }

        $token = substr($auth, 7);
        $data  = $jwt->validateToken($token);

        if (!$data || $jwt->isExpired($token)) {
            return $this->json(['error' => 'Invalid or expired token'], 401);
        }

        $user = $em->getRepository(User::class)->find($data['sub']);

        return $this->json([
            'id'    => $user->getId(),
            'email' => $user->getEmail(),
            'roles' => $user->getRoles(),
            'createdAt' => $user->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * REFRESH TOKEN (rotation obligatoire)
     */
    #[Route('/refresh', methods: ['POST'])]
    public function refresh(
        Request $request,
        EntityManagerInterface $em,
        JwtService $jwt
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['refresh_token'])) {
            return $this->json(['error' => 'Refresh token required'], 400);
        }

        $oldToken = $em->getRepository(RefreshToken::class)->findOneBy([
            'token' => $data['refresh_token']
        ]);

        if (!$oldToken) {
            return $this->json(['error' => 'Invalid refresh token'], 401);
        }

        if ($oldToken->getExpiresAt() < new \DateTimeImmutable()) {
            return $this->json(['error' => 'Refresh token expired'], 401);
        }

        $user = $oldToken->getUser();

        // 1) Créer un nouveau refresh token
        $newRefreshValue = $jwt->generateRefreshToken();

        $newToken = new RefreshToken();
        $newToken->setToken($newRefreshValue);
        $newToken->setUser($user);
        $newToken->setCreatedAt(new \DateTimeImmutable());
        $newToken->setExpiresAt(new \DateTimeImmutable('+30 days'));

        // 2) Rotation : supprimer l’ancien token
        $em->remove($oldToken);
        $em->persist($newToken);

        // 3) Nouveau access token
        $newAccessToken = $jwt->generateAccessToken($user);

        $em->flush();

        return $this->json([
            'access_token'  => $newAccessToken,
            'expires_in'    => 300,
            'refresh_token' => $newRefreshValue,
        ]);
    }

    /**
     * LOGOUT (invalidation refresh token)
     */
    #[Route('/logout', methods: ['POST'])]
    public function logout(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['refresh_token'])) {
            return $this->json(['error' => 'Refresh token required'], 400);
        }

        $token = $em->getRepository(RefreshToken::class)->findOneBy([
            'token' => $data['refresh_token']
        ]);

        if ($token) {
            $em->remove($token);
            $em->flush();
        }

        return $this->json(['message' => 'Logged out successfully']);
    }
}
