<?php

namespace App\Controllers;

use App\Services\EmailSenderInterface;
use App\Services\EquipmentReportGeneratorInterface;
use App\Controllers\Controller;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use RuntimeException;

class EquipmentReportEmailController extends Controller
{
    private EquipmentReportGeneratorInterface $reportGenerator;
    private EmailSenderInterface $emailSender;

    public function __construct(
        EquipmentReportGeneratorInterface $reportGenerator,
        EmailSenderInterface $emailSender
    ) {
        $this->reportGenerator = $reportGenerator;
        $this->emailSender = $emailSender;
    }

    public function send(Request $request, Response $response, $args)
    {
        $body = $request->getParsedBody();
        $email = is_array($body) && isset($body['email']) && is_string($body['email'])
            ? trim($body['email'])
            : '';

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $response->getBody()->write('Adresa de email introdusă nu este validă.');

            return $response
                ->withStatus(400)
                ->withHeader('Content-Type', 'text/plain; charset=UTF-8');
        }

        $pdf = $this->reportGenerator->generate();
        $htmlBody = $this->view('emails/equipment-report.view.php');

        try {
            $this->emailSender->send(
                $email,
                'Raport echipamente',
                $htmlBody,
                'Bună ziua,' . "\n\n"
                    . 'Atașat găsești raportul PDF cu toate echipamentele din inventar.' . "\n\n"
                    . 'Cu stimă,' . "\n"
                    . 'Echipa Atelier',
                'raport-echipamente.pdf',
                $pdf
            );
        } catch (RuntimeException $exception) {
            $details = $exception->getPrevious()
                ? ' ' . $exception->getPrevious()->getMessage()
                : '';
            error_log('Trimiterea raportului de echipamente a eșuat: ' . $exception->getMessage() . $details);
            $response->getBody()->write(
                'Raportul nu a putut fi trimis. Verifică setările SMTP și încearcă din nou.'
            );

            return $response
                ->withStatus(502)
                ->withHeader('Content-Type', 'text/plain; charset=UTF-8');
        }

        return $response
            ->withStatus(303)
            ->withHeader('Location', '/equipments?report_email=sent');
    }
}
