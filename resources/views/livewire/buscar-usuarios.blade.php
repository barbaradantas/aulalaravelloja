<div> 
    <input type="text" wire:model="search" placeholder="Buscar usuarios..." class="form-control mb-3">

    <div class="d-flex justify-content-end mb-3">
        <a href="{{route('criar-usuario')}}" class="btn btn-success"> Cadastro de Usuário</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>

                <td>
                    <button class="bi bi-pencil btn btn-primary"> </button>
                    <button class="bi bi-trash btn btn-danger"> </button>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    <div>
        {{ $users->links() }}
    </div>

</div>

   