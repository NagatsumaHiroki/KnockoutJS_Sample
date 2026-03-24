<?php

namespace App\Controller;

use App\DTO\TodoRequest;
use App\Entity\Todo;
use App\Repository\TodoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api')]
class TodoController extends AbstractController
{
    public function __construct(
        private readonly TodoRepository $todoRepository,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route('/todos', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $todos = $this->todoRepository->findAllOrderedByCreatedAt();

        return $this->successResponse(array_map(
            fn (Todo $todo) => $this->serializeTodo($todo),
            $todos
        ));
    }

    #[Route('/todos', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        $todoRequest = TodoRequest::fromArray($data);

        $violations = $this->validator->validate($todoRequest);
        if (count($violations) > 0) {
            $errors = [];
            foreach ($violations as $violation) {
                $errors[] = $violation->getMessage();
            }

            return $this->errorResponse(
                implode(', ', $errors),
                'VALIDATION_ERROR',
                Response::HTTP_BAD_REQUEST
            );
        }

        $todo = new Todo($todoRequest->title);
        $this->todoRepository->save($todo);

        return $this->successResponse(
            $this->serializeTodo($todo),
            Response::HTTP_CREATED
        );
    }

    #[Route('/todos/{id}/toggle', methods: ['PATCH'])]
    public function toggle(int $id): JsonResponse
    {
        $todo = $this->todoRepository->find($id);
        if ($todo === null) {
            return $this->errorResponse(
                '指定された TODO が見つかりません',
                'NOT_FOUND',
                Response::HTTP_NOT_FOUND
            );
        }

        $todo->toggleCompleted();
        $this->todoRepository->save($todo);

        return $this->successResponse($this->serializeTodo($todo));
    }

    #[Route('/todos/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $todo = $this->todoRepository->find($id);
        if ($todo === null) {
            return $this->errorResponse(
                '指定された TODO が見つかりません',
                'NOT_FOUND',
                Response::HTTP_NOT_FOUND
            );
        }

        $this->todoRepository->remove($todo);

        return $this->successResponse(null, Response::HTTP_NO_CONTENT);
    }

    private function serializeTodo(Todo $todo): array
    {
        return [
            'id' => $todo->getId(),
            'title' => $todo->getTitle(),
            'completed' => $todo->isCompleted(),
            'createdAt' => $todo->getCreatedAt()->format(\DateTimeInterface::ATOM),
            'updatedAt' => $todo->getUpdatedAt()->format(\DateTimeInterface::ATOM),
        ];
    }

    private function successResponse(mixed $data, int $status = Response::HTTP_OK): JsonResponse
    {
        return new JsonResponse([
            'success' => true,
            'data' => $data,
            'error' => null,
        ], $status);
    }

    private function errorResponse(string $message, string $code, int $status): JsonResponse
    {
        return new JsonResponse([
            'success' => false,
            'data' => null,
            'error' => [
                'message' => $message,
                'code' => $code,
            ],
        ], $status);
    }


}
