<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    public function index() {
        $fornecedores = [
            0 => [
                'nome' => 'Funcionario 1',
                'status' => 'S',
                'cnpj' => '00909092389',
                'ddd' => '31',
                'telefone' => '87653243'
            ],
            1 => [
                'nome' => 'Funcionario 2',
                'status' => 'N',
                'cnpj' => null,
                'ddd' => '33',
                'telefone' => '674323845'
            ],
        ];
        return view('app.fornecedor.index', ['fornecedores' => $fornecedores]);
    }
}
