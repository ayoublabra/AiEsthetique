@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="iq-card">
                <div class="iq-card-header">
                    <h4 class="card-title">Ajouter un Shop</h4>
                </div>

                <div class="iq-card-body">
                    <form action="{{ route('shops.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nom du salon</label>
                                    <input type="text" name="nom_salon" class="form-control">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Téléphone</label>
                                    <input type="text" name="telephone" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ice</label>
                                    <input type="ice" name="ice" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Site web</label>
                                    <input type="text" name="site_web" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control"></textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Adresse</label>
                                    <input type="text" name="adresse" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Gender:</label>
                                   <select class="form-control" id="gender" name="gender">
                                        <option value="">-- Choisir --</option>
                                        <option value="MALE">Homme</option>
                                        <option value="FEMALE">Femme</option>
                                        <option value="MIXTE">Mixte</option>
                                    </select>
                                </div>
                            </div>




                            <!-- Upload multiple photos -->

                            <div class="form-group">
                                <div class="add-img-user profile-img-edit">
                                    {{-- <img class="profile-pic img-fluid" src="{{ asset('images/user/11.png') }}" alt="profile-pic"> --}}
                                    <div class="p-image">
                                        <a href="javascript:void();" class="upload-button btn iq-bg-primary">File Upload</a>
                                        <input class="file-upload" name="photos[]" multiple  type="file" accept="image/*">
                                    </div>
                                </div>

                                <div class="img-extension mt-3">
                                    <div class="d-inline-block align-items-center">
                                        <span>Only</span>
                                        <a href="#">.jpg</a>
                                        <a href="#">.png</a>
                                        <a href="#">.jpeg</a>
                                        <span>allowed</span>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                     <div class="p-image">
                                        <a href="javascript:void();" class="upload-button btn iq-bg-primary">File Upload</a>
                                        <input class="file-upload" name="photos[]" type="file" multiple accept="image/*"  id="photoInput">
                                    </div>
                                </div>
                            </div> --}}

                            <!-- Preview -->
                            <div class="col-md-12">
                                <div id="preview" class="row"></div>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Preview -->
<script>
document.getElementById('photoInput').addEventListener('change', function(e) {
    let preview = document.getElementById('preview');
    preview.innerHTML = "";

    Array.from(e.target.files).forEach(file => {
        let reader = new FileReader();

        reader.onload = function(e) {
            let col = document.createElement('div');
            col.classList.add('col-md-3');

            col.innerHTML = `
                <div class="card mt-2">
                    <img src="${e.target.result}" class="img-fluid" style="height:150px; object-fit:cover;">
                </div>
            `;

            preview.appendChild(col);
        }

        reader.readAsDataURL(file);
    });
});
</script>
@endsection
