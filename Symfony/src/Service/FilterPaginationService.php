<?php

namespace App\Service;

use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class FilterPaginationService
{
    public function paginate(
        EntityRepository $repository,
        Request $request,
        array $filters
    ): array {
        $qb = $repository->createQueryBuilder('e');

        foreach ($filters as $parameter => $config) {
            $value = $request->query->get($parameter);

            if ($value === null || $value === '') {
                continue;
            }

            $field = $config['field'];
            $type = $config['type'];

            if (in_array($type, ['integer', 'relation'], true)) {
                if (filter_var($value, FILTER_VALIDATE_INT) === false) {
                    throw new BadRequestHttpException(
                        "$parameter must be an integer"
                    );
                }
            }

            if ($type === 'decimal' && !is_numeric($value)) {
                throw new BadRequestHttpException(
                    "$parameter must be a number"
                );
            }

            if ($type === 'string') {
                $qb->andWhere("e.$field LIKE :$parameter")
                    ->setParameter($parameter, '%' . $value . '%');

            } elseif ($type === 'relation') {
                $qb->andWhere("IDENTITY(e.$field) = :$parameter")
                    ->setParameter($parameter, $value);

            } elseif ($type === 'date') {
                $normalized = str_replace('T', ' ', $value);

                $date = \DateTimeImmutable::createFromFormat(
                    '!Y-m-d H:i:s',
                    $normalized
                );

                if (!$date || $date->format('Y-m-d H:i:s') !== $normalized) {
                    throw new BadRequestHttpException(
                        "$parameter must have format YYYY-MM-DD HH:MM:SS"
                    );
                }

                $qb->andWhere("e.$field = :$parameter")
                    ->setParameter($parameter, $date);

            } else {
                $qb->andWhere("e.$field = :$parameter")
                    ->setParameter($parameter, $value);
            }
        }

        $page = max(1, $request->query->getInt('page', 1));

        $itemsPerPage = max(
            1,
            min(100, $request->query->getInt('itemsPerPage', 10))
        );

        if ($page > intdiv(PHP_INT_MAX, $itemsPerPage)) {
            throw new BadRequestHttpException('Page is too large');
        }

        $qb->orderBy('e.id', 'ASC')
            ->setFirstResult(($page - 1) * $itemsPerPage)
            ->setMaxResults($itemsPerPage);

        $paginator = new Paginator($qb->getQuery());
        $totalItems = count($paginator);

        return [
            'data' => iterator_to_array($paginator, false),
            'pagination' => [
                'page' => $page,
                'itemsPerPage' => $itemsPerPage,
                'totalItems' => $totalItems,
                'totalPages' => (int) ceil(
                    $totalItems / $itemsPerPage
                ),
            ],
        ];
    }
}