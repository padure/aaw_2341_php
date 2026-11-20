<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\Controller;
use App\Models\Equipment;

class EquipmentController extends Controller{
    public function index(Request $request, Response $response, $args){
        $equipments = Equipment::all();
        $reportEmailSent = ($request->getQueryParams()['report_email'] ?? '') === 'sent';
        $response->getBody()->write($this->view('equipments/index.view.php', [
            'equipments' => $equipments,
            'reportEmailSent' => $reportEmailSent
        ]));
        return $response;
    }

    public function create(Request $request, Response $response, $args){
        $response->getBody()->write($this->view('equipments/create.view.php'));
        return $response;
    }
    
    public function store(Request $request, Response $response, $args){
        $data = $request->getParsedBody();
        Equipment::create($data);
        return $response
            ->withStatus(302)
            ->withHeader('Location', '/equipments');
    }

    public function show(Request $request, Response $response, $args){
        $equipment = Equipment::find($args['equipment']);
        $response->getBody()->write($this->view('equipments/show.view.php', [
            'equipment' => $equipment
        ]));
        return $response;
    }
    
    public function edit(Request $request, Response $response, $args){
        $equipment = Equipment::find($args['equipment']);
        $response->getBody()->write($this->view('equipments/edit.view.php', [
            'equipment' => $equipment
        ]));
        return $response;
    }
    
    public function update(Request $request, Response $response, $args){
        $equipment = Equipment::find($args['equipment']);
        $data = $request->getParsedBody();
        $equipment->fill($data);
        $equipment->save();
        return $response
            ->withStatus(302)
            ->withHeader('Location', '/equipments');
    }

    public function delete(Request $request, Response $response, $args){
        $equipment = Equipment::find($args['equipment']);
        $equipment->delete();
        return $response
            ->withStatus(302)
            ->withHeader('Location', '/equipments');
    }
}