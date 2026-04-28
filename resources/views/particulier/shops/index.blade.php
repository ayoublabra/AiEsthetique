@extends('layouts.app')
{{-- @section('titre','Mettre à jour une catégorie') --}}
@section('content')
 <div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
                <div class="iq-card">
                    <div class="iq-card-header d-flex justify-content-between">
                    <div class="iq-header-title">
                        <h4 class="card-title">Shops List</h4>
                    </div>
                    </div>
                    <div class="iq-card-body">
                        <div>
                            <a href="{{ route('particulier.shops.create') }}" class="btn dark-icon btn-primary" >Ajouter nouveau shop</a>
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
                            <table id="user-list-table" class="table table-striped table-borderless mt-4" role="grid" aria-describedby="user-list-page-info">
                                <thead>
                                    <tr>
                                    <th>Profile</th>
                                    <th>Nom du salon</th>
                                    <th>Déscription</th>
                                    <th>Ice</th>
                                    <th>Telephone</th>
                                    <th>Email</th>
                                    <th>Adresse</th>
                                    <th>Site web</th>
                                    <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach($shops as $shop)
                                            <tr>
                                                <td class="text-center">
                                                    @if($shop->profilePhoto)
                                                        <img class="rounded-circle img-fluid avatar-40"
                                                            src="{{ asset($shop->profilePhoto->path) }}"
                                                            alt="profile">
                                                    @else
                                                        <img class="rounded-circle img-fluid avatar-40"
                                                            src="{{ asset('images/default.png') }}"
                                                            alt="default">
                                                    @endif
                                                </td>
                                                <td>{{$shop->nom_salon}}</td>
                                                <td>{{$shop->description}}</td>
                                                <td>{{$shop->ice}}</td>
                                                <td>{{$shop->telephone}}</td>
                                                <td>{{$shop->email}}</td>
                                                <td>{{$shop->adresse}}</td>
                                                <td>{{$shop->site_web}}</td>
                                                <td>
                                                        <div class="flex align-items-center list-user-action">
                                                            <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add" href="#"><i class="ri-user-add-line"></i></a>
                                                            <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit" href="#"><i class="ri-pencil-line"></i></a>
                                                            <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete" href="#"><i class="ri-delete-bin-line"></i></a>
                                                        </div>
                                                    {{-- <div class="button-container">
                                                        <form action="{{route('users.destroy',$user->id)}}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-icon btn-outline-danger">
                                                                <span class="tf-icons bx bx-trash-alt"></span>
                                                            </button>
                                                        </form>
                                                        <a class="btn btn-icon btn-outline-warning">
                                                            <i class="tf-icons bx bx-block"></i>
                                                        </a>

                                                        <a href="{{ route('users.edit',$user->id) }}" class="btn btn-icon btn-outline-secondary">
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
        let table = new DataTable('#user-list-table');
    });
</script>
@endsection
