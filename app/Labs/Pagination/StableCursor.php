<?php
namespace App\Labs\Pagination;
final readonly class StableCursor
{
    public function __construct(public string $publishedAt, public int $id) {}
    public function encode(): string { return rtrim(strtr(base64_encode($this->publishedAt.'|'.$this->id), '+/', '-_'), '='); }
    public static function decode(string $cursor): self { $raw=base64_decode(strtr($cursor,'-_','+/'), true); if ($raw===false || !str_contains($raw,'|')) throw new \InvalidArgumentException('Invalid cursor.'); [$ts,$id]=explode('|',$raw,2); return new self($ts,(int)$id); }
}
