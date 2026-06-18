<h3>Fornecedor</h3>

@php
 
@endphp

{{--@dd($fornecedores)--}}

@isset($fornecedores)
    @forelse($fornecedores as $key => $value)
        Fornecedor: {{$fornecedores[$key]['nome'] ?? 'Dado não preenchido'}}
        <br>
        Status: {{$fornecedores[$key]['status'] ?? 'Dado não preenchido'}}
        <br>
        CNPJ: {{ $fornecedores[$key]['cnpj'] ?? 'Dado não preenchido' }}
        <br>
        Telefone: {{ $fornecedores[$key]['ddd'] ?? '' }} {{ $fornecedores[$key]['telefone'] ?? '' }}
        <br>
        @if($loop->first)
            Primeira iteração
        @endif
        @if($loop->last)
            Última iteração
        @endif
        <hr>
    @empty
        Nenhum dado cadastrado
    @endforelse
@endisset