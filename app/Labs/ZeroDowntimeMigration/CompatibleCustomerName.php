<?php
namespace App\Labs\ZeroDowntimeMigration;
final class CompatibleCustomerName { public function read(array $row): string { if (($row['first_name']??null)!==null || ($row['last_name']??null)!==null) return trim(($row['first_name']??'').' '.($row['last_name']??'')); return (string)($row['full_name']??''); } public function dualWrite(string $fullName): array { $parts=preg_split('/\s+/',trim($fullName),2); return ['full_name'=>$fullName,'first_name'=>$parts[0]??'','last_name'=>$parts[1]??'']; } }
