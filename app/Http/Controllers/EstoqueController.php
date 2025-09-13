<?php

namespace App\Http\Controllers;

use App\Models\Estoque;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class EstoqueController extends Controller
{
    /**
     * Listar todos os Estoque
     */
    public function index()
    {
        $registros = Estoque::all();
        $contador = $registros->count();

        if ($contador > 0) {
            return response()->json([
                'success' => true,
                'message' => 'Produtos encontrados com sucesso!',
                'data' => $registros,
                'total' => $contador
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Nenhum produto encontrado.'
        ], 404);
    }

    /**
     * Cadastrar novo produto
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome_prod'  => 'required',
            'marca_prod' => 'required',
            'desc_prod' => 'required',
            'qtd_prod' => 'required|integer ',
            'data_ent_prod' => 'required|date',
            'data_saida_prod' => 'required|date',
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Registros inválidos',
                'errors'  => $validator->errors()
            ], 400);
        }

        $estoque = Estoque::create($request->all());

        if ($estoque) {
            return response()->json([
                'success' => true,
                'message' => 'Produto cadastrado com sucesso!',
                'data'    => $estoque
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erro ao cadastrar o produto'
        ], 500);
    }

    /**
     * Mostrar produto pelo ID
     */
    public function show($id)
    {
        $estoque = Estoque::find($id);

        if ($estoque) {
            return response()->json([
                'success' => true,
                'message' => 'Produto localizado com sucesso!',
                'data'    => $estoque
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Produto não encontrado'
        ], 404);
    }

    /**
     * Atualizar produto
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nome_prod'  => 'required',
            'marca_prod' => 'required',
            'desc_prod' => 'required',
            'qtd_prod' => 'required|integer',
            'data_ent_prod' => 'required|date',
            'data_saida_prod' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Registros inválidos',
                'errors'  => $validator->errors()
            ], 400);
        }

        $estoque = Estoque::find($id);

        if (!$estoque) {
            return response()->json([
                'success' => false,
                'message' => 'Produto não encontrado'
            ], 404);
        }

        $estoque->nome  = $request->nome;
        $estoque->marca = $request->marca;
        $estoque->preco = $request->preco;
        $estoque->ano = $request->ano;

        if ($estoque->save()) {
            return response()->json([
                'success' => true,
                'message' => 'Produto atualizado com sucesso!',
                'data'    => $estoque
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erro ao atualizar o produto'
        ], 500);
    }

    /**
     * Deletar produto
     */
    public function destroy($id)
    {
        $estoque = Estoque::find($id);

        if (!$estoque) {
            return response()->json([
                'success' => false,
                'message' => 'Produto não encontrado'
            ], 404);
        }

        if ($estoque->delete()) {
            return response()->json([
                'success' => true,
                'message' => 'Produto deletado com sucesso'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erro ao deletar o produto'
        ], 500);
    }
}
