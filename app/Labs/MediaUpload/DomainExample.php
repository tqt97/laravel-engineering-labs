<?php
namespace App\Labs\MediaUpload;
interface MediaStorage { public function put(string $path,string $contents): string; }
final class InMemoryStorage implements MediaStorage { public array $objects=[]; public function put(string $path,string $contents): string { $this->objects[$path]=$contents; return 'memory://'.$path; } }
interface MediaStep { public function handle(MediaFile $file): MediaFile; }
final readonly class MediaFile { public function __construct(public string $name,public string $mime,public string $contents) {} }
final class MimeGuard implements MediaStep { public function handle(MediaFile $file): MediaFile { if (!in_array($file->mime,['image/jpeg','image/png','application/pdf'],true)) throw new \DomainException('mime_not_allowed'); return $file; } }
final class MediaPipeline { public function __construct(private array $steps,private MediaStorage $storage) {} public function upload(MediaFile $file): string { foreach($this->steps as $step) $file=$step->handle($file); return $this->storage->put('uploads/'.$file->name,$file->contents); } }
