<?php

namespace App\Controller\Api;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\JwtService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/products')]
final class ProductController extends AbstractController
{
    private function requireValidToken(
        Request $request,
        JwtService $jwt
    ): ?JsonResponse {
        $auth = $request->headers->get('Authorization');

        if (!$auth || !str_starts_with($auth, 'Bearer ')) {
            return new JsonResponse(['error' => 'Missing token'], 401);
        }

        $accessToken = substr($auth, 7);
        $data = $jwt->validateToken($accessToken);

        if (!$data || $jwt->isExpired($accessToken)) {
            return new JsonResponse(['error' => 'Invalid or expired token'], 401);
        }

        return null; // OK
    }


    #[Route('', name: 'api_products_index', methods: ['GET'])]
    public function index(
        Request $request,
        ProductRepository $repo,
        JwtService $jwt
    ): JsonResponse {

        // 🔒 SECURITÉ
        if ($resp = $this->requireValidToken($request, $jwt)) {
            return $resp;
        }

        // --- 1. QueryBuilder ---
        $qb = $repo->createQueryBuilder('p')
            ->leftJoin('p.category', 'c');

        // 🟦 Pagination
        $page = max(1, (int) $request->query->get('page', 1));
        $limit = max(1, (int) $request->query->get('limit', 10));
        $offset = ($page - 1) * $limit;

        // 🟧 Filtrage
        $filters = $request->query->all('filter');

        if (!empty($filters)) {
            if (isset($filters['category'])) {
                $qb->andWhere('c.name = :cat')
                    ->setParameter('cat', $filters['category']);
            }

            if (isset($filters['price_gt'])) {
                $qb->andWhere('p.price > :min')
                    ->setParameter('min', $filters['price_gt']);
            }

            if (isset($filters['price_lt'])) {
                $qb->andWhere('p.price < :max')
                    ->setParameter('max', $filters['price_lt']);
            }
        }

        // 🟩 Tri
        $sort = $request->query->get('sort', 'name');
        $direction = str_starts_with($sort, '-') ? 'DESC' : 'ASC';
        $field = ltrim($sort, '-');

        $allowedSorts = ['name', 'price', 'createdAt'];

        if (!in_array($field, $allowedSorts)) {
            return $this->json(['error' => "Invalid sort field '$field'"], 400);
        }

        $qb->orderBy("p.$field", $direction);

        // 🟪 Total avant pagination
        $total = count($qb->getQuery()->getResult());

        // 🟫 Récup produits paginés
        $products = $qb->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        // 🟥 Projection
        $fields = $request->query->get('fields');
        $fields = $fields ? explode(',', $fields) : null;

        // 🟨 Include Category
        $includeCategory = $request->query->getBoolean('includeCategory', false);

        $result = array_map(function (Product $p) use ($fields, $includeCategory) {
            $item = [
                'id' => $p->getId(),
                'name' => $p->getName(),
                'price' => $p->getPrice(),
                'stock' => $p->getStock(),
                'createdAt' => $p->getCreatedAt()->format('Y-m-d'),
            ];

            if ($includeCategory) {
                $item['category'] = [
                    'id' => $p->getCategory()->getId(),
                    'name' => $p->getCategory()->getName(),
                    'description' => $p->getCategory()->getDescription(),
                ];
            }

            return $fields
                ? array_intersect_key($item, array_flip($fields))
                : $item;

        }, $products);

        return $this->json([
            'page' => $page,
            'limit' => $limit,
            'totalItems' => $total,
            'totalPages' => ceil($total / $limit),
            'items' => $result,
        ]);
    }
}
