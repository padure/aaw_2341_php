<?php

namespace App\Controllers;

use App\Services\EquipmentReportGeneratorInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class EquipmentReportController
{
    private EquipmentReportGeneratorInterface $reportGenerator;

    public function __construct(EquipmentReportGeneratorInterface $reportGenerator)
    {
        $this->reportGenerator = $reportGenerator;
    }

    public function report(Request $request, Response $response, $args)
    {
        $response->getBody()->write($this->reportGenerator->generate());

        return $response
            ->withHeader('Content-Type', 'application/pdf')
            ->withHeader('Content-Disposition', 'attachment; filename="raport-echipamente.pdf"');
    }
}
