<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\{Database\Eloquent\Model,
    Http\JsonResponse,
    Pipeline\Pipeline,
    Support\Arr,
    Support\Facades\Hash,
    Support\Facades\Storage};

class UserService extends BaseService
{
    public function __construct(UserRepository $repository)
    {
        parent::__construct($repository);
    }

    public function create(array $data): Model
    {
        return $this->repository->create(data: $this->excludeItem(data: $this->checkPassword(data: $data)));
    }

    public function update(array $data, int $id): Model
    {
        return $this->repository->update(data: $this->excludeItem(data: $this->checkPassword(data: $data)), id: $id);
    }

    private function checkPassword(array $data): array
    {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            $data = $this->excludeItem(data: $data, key: 'password');
        }
        return $data;
    }

    private function excludeItem(array $data, array|string $key = 'role'): array
    {
        return Arr::except(array: $data, keys: $key);
    }

    public function revokeAndCreateToken(User $user): string
    {
        $this->revokeTokens(user: $user);
        return $this->createToken(user: $user);
    }

    public function revokeTokens(User $user): void
    {
        $user->tokens->each(function ($token, $key) {
            $token->delete();
        });
    }

    public function createToken(User $user): string
    {
        return $user->createToken(name: User::TokenName)->plainTextToken;
    }
}
