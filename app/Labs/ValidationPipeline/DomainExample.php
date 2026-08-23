<?php
namespace App\Labs\ValidationPipeline;
final readonly class Violation { public function __construct(public string $field,public string $rule,public string $reason) {} }
interface Specification { public function violations(array $data): array; }
final class EmailRequiredSpec implements Specification { public function violations(array $data): array { $email=$data['email']??''; if($email==='')return [new Violation('email','required','missing_email')]; if(!filter_var($email,FILTER_VALIDATE_EMAIL))return [new Violation('email','email','invalid_email')]; return []; } }
final class ValidationPipeline { public function __construct(private array $specs) {} public function validate(array $data): array { $out=[];foreach($this->specs as $s)$out=[...$out,...$s->violations($data)];return $out;} }
