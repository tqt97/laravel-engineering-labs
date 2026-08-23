<?php
namespace App\Labs\OrderNumber;
final class OrderNumberFormatter { public function format(string $scope,int $sequence,\DateTimeImmutable $at): string { return sprintf('%s-%s-%08d',strtoupper($scope),$at->format('Ym'),$sequence); } }
