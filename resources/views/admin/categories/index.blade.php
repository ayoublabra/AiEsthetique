@extends('layouts.app')
{{-- @section('titre','Mettre à jour une catégorie') --}}
@section('content')
 <div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
                <div class="iq-card">
                    <div class="iq-card-header d-flex justify-content-between">
                    <div class="iq-header-title">
                        <h4 class="card-title">Listes des categories</h4>
                    </div>
                    </div>
                    <div class="iq-card-body">
                        <div>
                            <a href="{{ route('admin.categories.create') }}" class="btn dark-icon btn-primary" >Ajouter une nouvelle categorie</a>
                        </div>
                        <div class="table-responsive">
                            {{-- <div class="row justify-content-between">
                                <div class="col-sm-12 col-md-6">
                                    <div class="user-list-files d-flex float-right">
                                    <a class="iq-bg-primary" href="javascript:void();" >
                                        Print
                                        </a>
                                    <a class="iq-bg-primary" href="javascript:void();">
                                        Excel
                                        </a>
                                        <a class="iq-bg-primary" href="javascript:void();">
                                        Pdf
                                        </a>
                                    </div>
                                </div>
                            </div> --}}
                            <table class="table" id="MyTable">
                              <thead>
                                 <tr>
                                    <th scope="col">Nom Categorie</th>
                                    <th scope="col">Gender</th>
                                    <th scope="col">Categrorie Parant</th>
                                    <th scope="col">Sous Categorie</th>
                                    <th scope="col">Actions</th>
                                 </tr>
                              </thead>

                               <tbody>
                                    @foreach($categories as $categorie)
                                        <tr>
                                            <td>{{$categorie->nom_categorie}}</td>
                                            <td>{{$categorie->gender}}</td>
                                            <td>
                                                @if($categorie->parent)
                                                    {{ $categorie->parent->nom_categorie }}
                                                @else
                                                    Aucun parent
                                                @endif
                                            </td>
                                            <td>
                                                @if($categorie->children->count() > 0)
                                                    <ul>
                                                        @foreach($categorie->children as $child)
                                                            <li>{{ $child->nom_categorie }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </td>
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
                                                        <form action="{{ route('admin.categories.destroy', $categorie->id) }}" method="POST" style="display:inline;">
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
                                                {{-- <div class="button-container">


                                                    <a href="{{ route('categories.edit',$categorie->id) }}" class="btn btn-icon btn-outline-secondary">
                                                        <i class="tf-icons bx bx-edit-alt"></i>
                                                    </a>
                                                </div> --}}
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
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function () {
        let table = new DataTable('#MyTable');
    });
</script>
@endsection
