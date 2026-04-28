@extends('layouts.app')
{{-- @section('titre','Mettre à jour une catégorie') --}}
@section('content')
<style>
    #gridView, #listView {
        background:#eee;
        cursor:pointer;
    }
    #gridView.active, #listView.active {
        background:#4f6ef7 !important;
        color:white !important;
    }
</style>
 <div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
                <div class="iq-card">
                    <div class="iq-card-header d-flex justify-content-between">
                    <div class="iq-header-title">
                        <h4 class="card-title">User List</h4>
                    </div>
                    </div>
                    <div class="iq-card-body">
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                                <div style="display:flex; gap:10px;">
                                    <button id="gridView" style="padding:10px;border:none;border-radius:8px;">☷</button>
                                    <button id="listView" class="active" style="padding:10px;border:none;border-radius:8px;background:#4f6ef7;color:white;">☰</button>
                                </div>
                            </div>
                            <a href="{{ route('admin.users.create') }}" class="btn dark-icon btn-primary" >Ajouter nouveau utilisateur</a>
                        </div>
                        <div class="table-responsive" id="tableContainer">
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
                                    <th>Nom</th>
                                    <th>Prenom</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach($users as $user)
                                            <tr>
                                                <td class="text-center"><img class="rounded-circle img-fluid avatar-40" src="{{ asset($user->path) }}" alt="profile"></td>
                                                <td>{{$user->nom}}</td>
                                                <td>{{$user->prenom}}</td>
                                                <td>{{$user->username}}</td>
                                                <td>{{$user->email}}</td>
                                                <td>{{$user->telephone}}</td>
                                                <td>{{$user->role->nom_role}}</td>

                                                <td>
                                                        <div class="flex align-items-center list-user-action">
                                                            <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Voir" href="{{ route('admin.users.show',$user->id) }}"><i class="icon" data-icon="&#xe037"></i></a>
                                                            <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier" href="#"><i class="ri-pencil-line"></i></a>
                                                            <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="supprimer" href="#"><i class="ri-delete-bin-line"></i></a>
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
                        <!-- GRID VIEW -->
                        <div id="gridContainer" style="display:none; margin-top:20px;">
                            <div class="row">
                                @foreach($users as $user)
                                <div class="col-md-4 mb-4">
                                    <div style="background:white; border-radius:15px; padding:25px; text-align:center; box-shadow:0 2px 10px rgba(0,0,0,0.05);">

                                        <!-- IMAGE -->
                                        <img src="{{ asset($user->path) }}"
                                            style="width:80px; height:80px; border-radius:50%; object-fit:cover; margin-top:-60px; border:4px solid white;">

                                        <!-- NAME -->
                                        <h5 style="margin-top:15px;">{{ $user->nom }} {{ $user->prenom }}</h5>
                                        <p style="color:gray; font-size:14px;">{{ $user->email }}</p>

                                        <!-- ICONS -->
                                        <div style="display:flex; justify-content:center; gap:15px; margin:15px 0;">
                                            <span style="background:#ffe5d9; padding:10px; border-radius:50%;">📧</span>
                                            <span style="background:#dbeafe; padding:10px; border-radius:50%;">💬</span>
                                            <span style="background:#d1fae5; padding:10px; border-radius:50%;">📞</span>
                                        </div>

                                        <hr>

                                        <!-- BUTTON -->
                                        <a href="{{ route('admin.users.show',$user->id) }}"
                                        class="btn btn-primary btn-sm">
                                        Message
                                        </a>

                                    </div>
                                </div>
                                @endforeach
                            </div>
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

    // PAR DÉFAUT → LIST VIEW
    $('#gridContainer').hide();
    $('#tableContainer').show();

    $('#listView').addClass('active');
    $('#gridView').removeClass('active');

    // GRID VIEW
    $('#gridView').click(function () {
        $('#tableContainer').hide();
        $('#gridContainer').fadeIn(200);

        $('#gridView').addClass('active');
        $('#listView').removeClass('active');
    });

    // LIST VIEW
    $('#listView').click(function () {
        $('#gridContainer').hide();
        $('#tableContainer').fadeIn(200);

        $('#listView').addClass('active');
        $('#gridView').removeClass('active');
    });

});
</script>
@endsection
