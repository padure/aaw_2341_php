<?php

namespace App\Controllers;

use App\Models\Equipment;
use Dompdf\Dompdf;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class EquipmentReportController
{
    public function report(Request $request, Response $response, $args)
    {
        $equipments = Equipment::all();
        $escape = static function ($value): string {
            return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };

        $rows = '';
        foreach ($equipments as $equipment) {
            $rows .= '<tr>'
                . '<td>' . $escape($equipment->inventory_code) . '</td>'
                . '<td>' . $escape($equipment->name) . '</td>'
                . '<td>' . $escape($equipment->category) . '</td>'
                . '<td class="number">' . (int) $equipment->quantity . '</td>'
                . '<td class="number">' . ($equipment->unit_price !== null && $equipment->unit_price !== ''
                    ? $escape(number_format((float) $equipment->unit_price, 2, ',', '.') . ' lei')
                    : '—') . '</td>'
                . '<td>' . $escape($equipment->purchase_date ? substr((string) $equipment->purchase_date, 0, 10) : '—') . '</td>'
                . '<td>' . $escape($equipment->status ?: 'Nespecificată') . '</td>'
                . '</tr>';
        }

        if ($rows === '') {
            $rows = '<tr><td class="empty" colspan="7">Nu există echipamente în inventar.</td></tr>';
        }

        $html = '<!doctype html><html lang="ro"><head><meta charset="UTF-8">'
            . '<style>
                @page { margin: 28px; }
                body { font-family: DejaVu Sans, sans-serif; color: #292a27; font-size: 9px; }
                h1 { margin: 0 0 6px; font-size: 18px; }
                p { margin: 0 0 18px; color: #686a64; }
                table { width: 100%; border-collapse: collapse; }
                th { background: #f3eee7; text-align: left; font-size: 8px; }
                th, td { border: 1px solid #d9d2c5; padding: 7px 6px; }
                .number { text-align: right; white-space: nowrap; }
                .empty { text-align: center; color: #686a64; padding: 16px; }
            </style></head><body>'
            . '<h1>Raport echipamente</h1>'
            . '<p>Inventarul complet · ' . date('d.m.Y H:i') . '</p>'
            . '<table><thead><tr>'
            . '<th>Cod inventar</th><th>Denumire</th><th>Categorie</th><th>Cantitate</th>'
            . '<th>Preț unitar</th><th>Data achiziției</th><th>Stare</th>'
            . '</tr></thead><tbody>' . $rows . '</tbody></table>'
            . '</body></html>';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $response->getBody()->write($dompdf->output());
        return $response
            ->withHeader('Content-Type', 'application/pdf')
            ->withHeader('Content-Disposition', 'attachment; filename="raport-echipamente.pdf"');
    }
}
