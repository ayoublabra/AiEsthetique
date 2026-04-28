@extends('layouts.app')
{{-- @section('titre','Mettre à jour une catégorie') --}}
@section('content')
 <div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
                <div class="iq-card">
                    <div class="iq-card-header d-flex justify-content-between">
                    <div class="iq-header-title">
                        <h4 class="card-title">Menus List</h4>
                    </div>
                    </div>
                    <div class="iq-card-body">
                        <div>
                            <a href="{{ route('particulier.menus.create') }}" class="btn dark-icon btn-primary" >Ajouter nouveau menu</a>
                        </div>
                        <div class="table-responsive">
                            <table id="user-list-table" class="table table-striped table-borderless mt-4" role="grid" aria-describedby="user-list-page-info">
                                <thead>
                                    <tr>
                                        {{-- <th>Profile</th> --}}
                                        <th>Nom menu</th>
                                        <th>Description</th>
                                        <th>Prix</th>
                                        <th>Durée</th>
                                        <th>Prestation</th>
                                        <th>Shop</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach($menus as $menu)
                                        <tr>
                                            {{-- <td class="text-center"><img class="rounded-circle img-fluid avatar-40" src="{{ asset($menu->path) }}" alt="profile"></td> --}}
                                            <td>{{$menu->nom_menu}}</td>
                                            <td>{{$menu->description}}</td>
                                            <td>{{$menu->prix}}</td>
                                            <td>{{$menu->duree}}</td>
                                            <td>{{$menu->prestation->nom_prestation}}</td>
                                            <td>{{$menu->prestation->shop->nom_salon}}</td>
                                            <td>
                                                <div class="flex align-items-center list-user-action">
                                                    {{-- <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add" href="#"><i class="ri-user-add-line"></i></a> --}}
                                                    <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit" href="#"><i class="ri-pencil-line"></i></a>
                                                    {{-- <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete" href="#"><i class="ri-delete-bin-line"></i></a>
                                                        <form action="{{route('categories.destroy',$categorie->id)}}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-icon btn-outline-danger">
                                                                <span class="tf-icons bx bx-trash-alt"></span>
                                                            </button>
                                                        </form> --}}
                                                        <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button
                                                                type="submit"
                                                                class="iq-bg-primary border-0"
                                                                data-toggle="tooltip"
                                                                data-placement="top"
                                                                title="Delete"
                                                            >
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                    </div>
                </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function () {
        let table = new DataTable('#user-list-table');
    });
</script>
@endsection
