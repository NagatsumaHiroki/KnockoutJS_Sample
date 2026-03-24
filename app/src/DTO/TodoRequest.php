<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class TodoRequest
{
    #[Assert\NotBlank(message: 'タイトルは必須です')]
    #[Assert\Length(
        min: 1,
        max: 255,
        minMessage: 'タイトルは1文字以上で入力してください',
        maxMessage: 'タイトルは255文字以下で入力してください'
    )]
    public readonly string $title;

    public function __construct(string $title)
    {
        $this->title = $title;
    }

    public static function fromArray(array $data): self
    {
        return new self($data['title'] ?? '');
    }
}
