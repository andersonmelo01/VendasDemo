<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Exibir lista de clientes
     */
    public function index()
    {
        $clients = Client::latest()->get();
        return view('clients.index', compact('clients'));
    }

    /**
     * Exibir formulário de criação
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Armazenar novo cliente
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cpf_cnpj' => 'nullable|string|max:18',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Client::create($validated);
        return redirect()->route('clients.index')->with('success', 'Cliente cadastrado com sucesso!');
    }

    /**
     * Exibir formulário de edição
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    /**
     * Atualizar cliente
     */
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cpf_cnpj' => 'nullable|string|max:18',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $client->update($validated);
        return redirect()->route('clients.index')->with('success', 'Cliente atualizado com sucesso!');
    }

    /**
     * Deletar cliente
     */
    public function destroy(Client $client)
    {
        if ($client->sales()->exists()) {
            $client->update(['is_active' => false]);

            return redirect()
                ->route('clients.index')
                ->with('success', 'Cliente possui vendas vinculadas e foi desativado.');
        }

        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Cliente deletado com sucesso!');
    }
}
