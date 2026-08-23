<?php
namespace App\Labs\ApiVersioning;
final class UserResponseTransformer { public function transform(array $user,string $version): array { return match($version){ 'v1'=>['id'=>$user['id'],'name'=>$user['name']], 'v2'=>['data'=>['id'=>$user['id'],'display_name'=>$user['name']]], default=>throw new \InvalidArgumentException('Unsupported API version.')}; } }
